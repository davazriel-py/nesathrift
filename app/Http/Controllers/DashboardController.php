<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $products = $user->products()
            ->with(['category', 'buyer', 'conversations.buyer', 'whatsappClicks.user'])
            ->latest()
            ->paginate(10);

        return view('dashboard', [
            'products'    => $products,
            'activeCount' => $user->products()->available()->count(),
            'soldCount'   => $user->products()->sold()->count(),
            'revenue'     => (int) $user->products()->sold()->sum('sold_price'),
        ]);
    }

    public function markSold(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->user_id === $request->user()->id, 403);

        if ($request->filled('sold_price')) {
            $cleanSoldPrice = preg_replace('/\D+/', '', (string) $request->input('sold_price'));
            $request->merge([
                'sold_price' => $cleanSoldPrice !== '' ? (int) $cleanSoldPrice : null,
            ]);
        }

        $validated = $request->validate([
            'buyer_id'   => ['nullable', 'integer', 'exists:users,id'],
            'sold_price' => ['nullable', 'integer', 'min:0'],
        ], [
            'buyer_id.exists'    => 'Pembeli yang dipilih tidak ditemukan.',
            'sold_price.integer' => 'Harga terjual harus berupa angka.',
            'sold_price.min'     => 'Harga terjual tidak boleh minus.',
        ]);

        $buyerId = isset($validated['buyer_id']) ? (int) $validated['buyer_id'] : null;
        if ($buyerId === $product->user_id) {
            $buyerId = null;
        }

        $finalSoldPrice = $validated['sold_price'] ?? $product->price;

        $product->update([
            'status'     => Product::STATUS_SOLD,
            'buyer_id'   => $buyerId,
            'sold_price' => $finalSoldPrice,
            'sold_at'    => now(),
        ]);

        $product->load('buyer');

        if ($product->buyer) {
            $formattedPrice = 'Rp ' . number_format($finalSoldPrice, 0, ',', '.');

            UserNotification::sendTo(
                userId: $product->buyer->id,
                type: 'sold',
                title: 'Barang Ditandai Terjual Kepadamu',
                body: "{$request->user()->name} menandai \"{$product->title}\" terjual kepadamu ({$formattedPrice}).",
                url: route('products.show', $product),
                actorId: $request->user()->id
            );
        }

        $message = $product->buyer
            ? "Barang ditandai terjual kepada {$product->buyer->name}."
            : 'Barang ditandai terjual.';

        return back()->with('status', $message);
    }

    public function markAvailable(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->user_id === $request->user()->id, 403);

        $product->update([
            'status'     => Product::STATUS_AVAILABLE,
            'buyer_id'   => null,
            'sold_price' => null,
            'sold_at'    => null,
        ]);

        return back()->with('status', 'Status barang dikembalikan menjadi tersedia.');
    }
}