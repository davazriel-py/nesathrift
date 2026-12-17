<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function show(Request $request, User $user)
    {
        // Sembunyikan profil penjual yang diblokir dari publik (kecuali Owner/Admin)
        if ($user->isBanned() && ! auth()->user()?->isStaff()) {
            abort(404);
        }

        $allProducts = $user->products()
            ->with(['category', 'images'])
            ->latest()
            ->get();

        $totalCount = $allProducts->count();
        $availableCount = $allProducts->reject(fn ($p) => $p->isSold())->count();
        $soldCount = $allProducts->filter(fn ($p) => $p->isSold())->count();

        $tab = $request->query('tab', 'tersedia');
        if (! in_array($tab, ['tersedia', 'terjual', 'all'], true)) {
            $tab = 'tersedia';
        }

        $products = match ($tab) {
            'terjual' => $allProducts->filter(fn ($p) => $p->isSold())->values(),
            'all'     => $allProducts->sortBy(fn ($p) => $p->isSold() ? 1 : 0)->values(),
            default   => $allProducts->reject(fn ($p) => $p->isSold())->values(),
        };

        return view('sellers.show', [
            'seller'         => $user,
            'products'       => $products,
            'tab'            => $tab,
            'totalCount'     => $totalCount,
            'availableCount' => $availableCount,
            'soldCount'      => $soldCount,
        ]);
    }
}