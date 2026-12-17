<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Models\UserNotification;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // Halaman beranda & katalog (publik)
    public function index(Request $request)
    {
        $categories = Category::withCount(['products' => function ($q) {
            $q->available()
              ->whereHas('seller', fn ($s) => $s->whereNull('banned_at'));
        }])
            ->orderBy('id')
            ->get();

        $query = Product::with(['category', 'seller', 'images'])
            ->available()
            ->whereHas('seller', fn ($q) => $q->whereNull('banned_at'));

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                  ->orWhereHas('seller', function ($u) use ($keyword) {
                      $u->where('username', 'like', "%{$keyword}%")
                        ->orWhere('name', 'like', "%{$keyword}%");
                  });
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->where('price', '>=', (int) $request->min_price);
        }

        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->where('price', '<=', (int) $request->max_price);
        }

        // Produk yang sedang di-boost selalu tampil di urutan teratas
        $query->boostedFirst();

        match ($request->get('sort', 'newest')) {
            'cheap'     => $query->orderBy('price', 'asc'),
            'expensive' => $query->orderBy('price', 'desc'),
            default     => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        if ($request->ajax() || $request->boolean('ajax')) {
            return response()->json([
                'html'     => view('products._product_cards', ['products' => $products])->render(),
                'next_url' => $products->nextPageUrl(),
                'total'    => $products->total(),
            ]);
        }

        $latestProducts = Product::available()
            ->whereHas('seller', fn ($q) => $q->whereNull('banned_at'))
            ->latest()
            ->take(5)
            ->get();

        $totalProducts = Product::available()
            ->whereHas('seller', fn ($q) => $q->whereNull('banned_at'))
            ->count();

        return view('home', compact('products', 'categories', 'latestProducts', 'totalProducts'));
    }

    // Halaman detail (publik)
    public function show(Product $product)
    {
        $product->load(['seller', 'category', 'buyer', 'images']);

        // Sembunyikan halaman produk jika penjual diblokir (kecuali dilihat oleh Owner/Admin)
        if ($product->seller?->isBanned() && ! auth()->user()?->isStaff()) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }

    public function create()
    {
        return view('products.create', [
            'categories' => Category::orderBy('id')->get(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        unset($data['images'], $data['deleted_images'], $data['delete_legacy_cover']);

        $uploadedPaths = [];
        foreach ($request->file('images', []) as $file) {
            $uploadedPaths[] = CloudinaryService::upload($file);
        }

        $data['image_path'] = $uploadedPaths[0] ?? null;

        // user_id otomatis diisi dari pengguna yang login
        $product = $request->user()->products()->create($data);

        foreach ($uploadedPaths as $index => $path) {
            $product->images()->create([
                'image_path' => $path,
                'sort_order' => $index,
            ]);
        }

        return redirect()->route('dashboard')->with('status', 'Barang berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        Gate::authorize('update', $product);
        $product->load('images');

        return view('products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('id')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        Gate::authorize('update', $product);
        $product->load('images');

        $data = $request->validated();
        unset($data['images'], $data['deleted_images'], $data['delete_legacy_cover']);

        // 1. Hapus foto yang ditandai untuk dihapus
        $deletedIds = $request->input('deleted_images', []);
        if (! empty($deletedIds)) {
            $imagesToDelete = $product->images()->whereIn('id', $deletedIds)->get();
            foreach ($imagesToDelete as $img) {
                if ($img->image_path && ! str_starts_with($img->image_path, 'http')) {
                    Storage::disk('public')->delete($img->image_path);
                }
                $img->delete();
            }
        }

        // 2. Tangani foto sampul lama (produk sebelum fitur multi-foto)
        if ($product->images()->count() === 0 && $product->image_path) {
            if ($request->boolean('delete_legacy_cover')) {
                if (! str_starts_with($product->image_path, 'http')) {
                    Storage::disk('public')->delete($product->image_path);
                }
                $product->image_path = null;
            } else {
                $product->images()->create([
                    'image_path' => $product->image_path,
                    'sort_order' => 0,
                ]);
            }
        }

        // 3. Unggah foto-foto baru hasil pangkas
        $currentMaxOrder = $product->images()->max('sort_order') ?? -1;
        $remainingSlots = max(0, 5 - $product->images()->count());

        foreach (array_slice($request->file('images', []), 0, $remainingSlots) as $file) {
            $path = CloudinaryService::upload($file);
            $product->images()->create([
                'image_path' => $path,
                'sort_order' => ++$currentMaxOrder,
            ]);
        }

        // 4. Sinkronkan foto pertama sebagai sampul utama
        $firstImage = $product->images()->orderBy('sort_order')->orderBy('id')->first();
        $data['image_path'] = $firstImage?->image_path;

        $product->update($data);

        if (auth()->id() !== $product->user_id) {
            UserNotification::sendTo(
                userId: $product->user_id,
                type: 'product_edited',
                title: 'Barangmu Diedit Moderator',
                body: "Listing \"{$product->title}\" telah diperbarui oleh moderator.",
                url: route('products.show', $product),
                actorId: auth()->id()
            );

            return redirect()->route('admin.index')->with('status', 'Barang pengguna berhasil diperbarui.');
        }

        return redirect()->route('dashboard')->with('status', 'Barang berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        Gate::authorize('delete', $product);
        $product->load('images');
        $isModeratorAction = auth()->id() !== $product->user_id;
        $ownerId = $product->user_id;
        $productTitle = $product->title;

        foreach ($product->images as $img) {
            if ($img->image_path && ! str_starts_with($img->image_path, 'http')) {
                Storage::disk('public')->delete($img->image_path);
            }
        }

        if ($product->image_path && ! str_starts_with($product->image_path, 'http')) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        if ($isModeratorAction) {
            if ($ownerId) {
                UserNotification::sendTo(
                    userId: $ownerId,
                    type: 'product_deleted',
                    title: 'Barangmu Dihapus Moderator',
                    body: "Listing \"{$productTitle}\" telah dihapus oleh moderator karena melanggar ketentuan marketplace.",
                    url: route('dashboard'),
                    actorId: auth()->id()
                );
            }

            return redirect()->route('admin.index')->with('status', 'Barang pengguna berhasil dihapus.');
        }

        return redirect()->route('dashboard')->with('status', 'Barang berhasil dihapus.');
    }
}