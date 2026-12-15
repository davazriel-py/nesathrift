<?php

namespace App\Http\Controllers;

use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->query('filter', 'all');

        $query = $user->notifications()->with('actor');

        match ($filter) {
            'unread'       => $query->whereNull('read_at'),
            'announcement' => $query->where('type', 'announcement'),
            'moderation'   => $query->whereIn('type', [
                'warning',
                'product_deleted',
                'product_edited',
                'ban',
                'unban',
                'role',
            ]),
            'activity'     => $query->whereIn('type', [
                'comment',
                'reply',
                'chat',
                'sold',
            ]),
            default        => null,
        };

        $notifications = $query->paginate(20)->withQueryString();
        $unreadCount = $user->unreadNotificationsCount();

        return view('notifications.index', [
            'notifications' => $notifications,
            'unreadCount'   => $unreadCount,
            'filter'        => $filter,
        ]);
    }

    public function read(Request $request, UserNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        if ($notification->isUnread()) {
            $notification->update(['read_at' => now()]);
        }

        if (! empty($notification->url)) {
            return redirect($notification->url);
        }

        return back();
    }

    public function readAll(Request $request): RedirectResponse
    {
        $request->user()
            ->notifications()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('status', 'Semua notifikasi ditandai sudah dibaca.');
    }

    public function destroy(Request $request, UserNotification $notification): RedirectResponse
    {
        abort_unless($notification->user_id === $request->user()->id, 403);

        $notification->delete();

        return back()->with('status', 'Notifikasi dihapus dari riwayat.');
    }

    public function clearRead(Request $request): RedirectResponse
    {
        $request->user()
            ->notifications()
            ->whereNotNull('read_at')
            ->delete();

        return back()->with('status', 'Riwayat notifikasi yang sudah dibaca berhasil dibersihkan.');
    }

    /**
     * Kirim pengumuman dari Admin/Owner ke semua user.
     */
    public function storeAnnouncement(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isStaff(), 403);

        $validated = $request->validate([
            'subject' => ['required', 'string', 'max:120'],
            'body'    => ['required', 'string', 'max:2000'],
            'url'     => ['nullable', 'string', 'max:255'],
        ], [
            'subject.required' => 'Subjek pengumuman wajib diisi.',
            'subject.max'      => 'Subjek pengumuman maksimal 120 karakter.',
            'body.required'    => 'Isi pengumuman wajib diisi.',
            'body.max'         => 'Isi pengumuman maksimal 2000 karakter.',
        ]);

        $totalSent = UserNotification::broadcastAnnouncement(
            subject: trim($validated['subject']),
            body: trim($validated['body']),
            url: ! empty($validated['url']) ? trim($validated['url']) : null,
            actorId: $request->user()->id
        );

        return back()->with('status', "Pengumuman berhasil dikirim ke {$totalSent} pengguna.");
    }
}