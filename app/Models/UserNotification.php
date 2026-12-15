<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserNotification extends Model
{
    protected $fillable = [
        'user_id',
        'actor_id',
        'type',
        'title',
        'body',
        'url',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function isUnread(): bool
    {
        return $this->read_at === null;
    }

    public function typeLabel(): string
    {
        return match ($this->type) {
            'announcement'    => 'Pengumuman',
            'warning'         => 'Peringatan',
            'product_deleted' => 'Barang Dihapus',
            'product_edited'  => 'Barang Diedit',
            'ban'             => 'Akun Diblokir',
            'unban'           => 'Akun Dipulihkan',
            'role'            => 'Status Akun',
            'comment'         => 'Komentar',
            'reply'           => 'Balasan',
            'chat'            => 'Chat Masuk',
            'sold'            => 'Terjual',
            default           => 'Info',
        };
    }

    public function badgeClass(): string
    {
        return match ($this->type) {
            'announcement'    => 'bg-tag text-black font-bold',
            'warning'         => 'bg-amber-500 text-black font-bold',
            'product_deleted',
            'ban'             => 'bg-red-600 text-white font-bold',
            'product_edited',
            'role'            => 'border border-cobalt text-cobalt dark:border-tag dark:text-tag',
            'unban',
            'sold'            => 'bg-emerald-600 text-white font-bold',
            'comment',
            'reply',
            'chat'            => 'border border-neutral-400 text-neutral-700 dark:border-neutral-600 dark:text-neutral-300',
            default           => 'border border-neutral-400 text-neutral-600 dark:border-neutral-700 dark:text-neutral-400',
        };
    }

    /**
     * Kirim notifikasi ke 1 pengguna.
     */
    public static function sendTo(
        int $userId,
        string $type,
        string $title,
        string $body,
        ?string $url = null,
        ?int $actorId = null
    ): ?self {
        // Jangan kirim notifikasi ke diri sendiri (kecuali pengumuman/moderasi)
        if ($actorId !== null && $actorId === $userId && in_array($type, ['comment', 'reply', 'chat'], true)) {
            return null;
        }

        return static::create([
            'user_id'  => $userId,
            'actor_id' => $actorId,
            'type'     => $type,
            'title'    => $title,
            'body'     => $body,
            'url'      => $url,
        ]);
    }

    /**
     * Kirim pengumuman dari Admin/Owner ke seluruh pengguna terdaftar.
     */
    public static function broadcastAnnouncement(
        string $subject,
        string $body,
        ?string $url = null,
        ?int $actorId = null
    ): int {
        $now = now();
        $total = 0;

        User::query()->select('id')->chunkById(500, function ($users) use ($subject, $body, $url, $actorId, $now, &$total) {
            $rows = [];
            foreach ($users as $user) {
                $rows[] = [
                    'user_id'    => $user->id,
                    'actor_id'   => $actorId,
                    'type'       => 'announcement',
                    'title'      => $subject,
                    'body'       => $body,
                    'url'        => $url,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if (! empty($rows)) {
                static::insert($rows);
                $total += count($rows);
            }
        });

        return $total;
    }
}