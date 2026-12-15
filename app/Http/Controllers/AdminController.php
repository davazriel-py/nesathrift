<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use App\Models\UserNotification;
use App\Models\UserWarning;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::withCount(['products', 'warnings'])
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByRaw("CASE WHEN role = 'owner' THEN 1 WHEN role = 'admin' THEN 2 ELSE 3 END")
            ->latest()
            ->paginate(15, ['*'], 'users_page')
            ->withQueryString();

        $products = Product::with(['seller', 'category'])
            ->latest()
            ->paginate(15, ['*'], 'products_page')
            ->withQueryString();

        $stats = [
            'total_users'    => User::count(),
            'total_admins'   => User::where('role', 'admin')->count(),
            'total_products' => Product::count(),
            'total_banned'   => User::whereNotNull('banned_at')->count(),
        ];

        return view('admin.index', compact('users', 'products', 'stats', 'search'));
    }

    // KHUSUS OWNER: Angkat user menjadi admin
    public function promoteAdmin(Request $request, User $user)
    {
        abort_unless($request->user()->isOwner(), 403, 'Hanya Owner yang dapat mengangkat Admin.');

        if ($user->isOwner()) {
            return back()->with('error', 'Role Owner bersifat permanen dan tidak dapat diubah.');
        }

        if ($user->isBanned()) {
            return back()->with('error', 'Buka blokir akun ini terlebih dahulu sebelum menjadikannya Admin.');
        }

        $user->role = 'admin';
        $user->save();

        UserNotification::sendTo(
            userId: $user->id,
            type: 'role',
            title: 'Status Akun Diperbarui: Admin',
            body: "Selamat! Akunmu telah diangkat menjadi Admin NesaThrift oleh {$request->user()->name}.",
            url: route('admin.index'),
            actorId: $request->user()->id
        );

        return back()->with('status', "{$user->name} (@{$user->username}) sekarang menjadi Admin.");
    }

    // KHUSUS OWNER: Berhentikan admin kembali menjadi user biasa
    public function demoteAdmin(Request $request, User $user)
    {
        abort_unless($request->user()->isOwner(), 403, 'Hanya Owner yang dapat memberhentikan Admin.');

        if ($user->isOwner()) {
            return back()->with('error', 'Role Owner bersifat permanen dan tidak dapat diubah.');
        }

        $user->role = 'user';
        $user->save();

        UserNotification::sendTo(
            userId: $user->id,
            type: 'role',
            title: 'Status Admin Dicabut',
            body: "Status Admin pada akunmu telah dicabut oleh {$request->user()->name}.",
            url: route('dashboard'),
            actorId: $request->user()->id
        );

        return back()->with('status', "Status Admin {$user->name} (@{$user->username}) telah dicabut.");
    }

    // OWNER & ADMIN: Blokir user biasa
    public function banUser(Request $request, User $user)
    {
        $actor = $request->user();

        if ($user->isOwner() || $user->isAdmin()) {
            return back()->with('error', 'Owner dan Admin tidak dapat diblokir. Cabut status Admin terlebih dahulu.');
        }

        if ($user->id === $actor->id) {
            return back()->with('error', 'Tidak bisa memblokir akun sendiri.');
        }

        $validated = $request->validate([
            'ban_reason' => ['required', 'string', 'max:255'],
        ]);

        $user->banned_at = now();
        $user->ban_reason = $validated['ban_reason'];
        $user->save();

        UserNotification::sendTo(
            userId: $user->id,
            type: 'ban',
            title: 'Akun Kamu Diblokir',
            body: "Alasan pemblokiran: {$validated['ban_reason']}",
            url: null,
            actorId: $actor->id
        );

        return back()->with('status', "Akun @{$user->username} berhasil diblokir.");
    }

    // OWNER & ADMIN: Buka blokir user
    public function unbanUser(Request $request, User $user)
    {
        $user->banned_at = null;
        $user->ban_reason = null;
        $user->save();

        UserNotification::sendTo(
            userId: $user->id,
            type: 'unban',
            title: 'Blokir Akun Dibuka',
            body: 'Akses akun NesaThrift kamu telah dipulihkan oleh moderator.',
            url: route('home'),
            actorId: $request->user()->id
        );

        return back()->with('status', "Blokir akun @{$user->username} telah dibuka.");
    }

    // OWNER & ADMIN: Kirim peringatan ke user biasa
    public function warnUser(Request $request, User $user)
    {
        if ($user->isOwner() || $user->isAdmin()) {
            return back()->with('error', 'Tidak dapat mengirim peringatan ke Owner atau sesama Admin.');
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        UserWarning::create([
            'user_id'  => $user->id,
            'admin_id' => $request->user()->id,
            'message'  => $validated['message'],
        ]);

        UserNotification::sendTo(
            userId: $user->id,
            type: 'warning',
            title: 'Peringatan dari Moderator',
            body: $validated['message'],
            url: route('dashboard'),
            actorId: $request->user()->id
        );

        return back()->with('status', "Peringatan terkirim ke @{$user->username}.");
    }

    // USER: Tutup banner peringatan setelah dibaca
    public function dismissWarning(Request $request, UserWarning $warning)
    {
        abort_unless($warning->user_id === $request->user()->id, 403);

        $warning->update(['read_at' => now()]);

        return back();
    }
}