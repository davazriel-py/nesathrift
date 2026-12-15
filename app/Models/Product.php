<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    public const STATUS_AVAILABLE = 'available';
    public const STATUS_SOLD      = 'sold';

    public const CONDITIONS = [
        'baru'         => 'Baru',
        'seperti_baru' => 'Seperti Baru',
        'layak_pakai'  => 'Layak Pakai',
    ];

    public const USAGE_DURATIONS = [
        'Belum pernah dipakai (Baru)' => 'Belum pernah dipakai (Baru)',
        'Kurang dari 1 bulan'         => 'Kurang dari 1 bulan',
        '1 - 3 bulan'                 => '1 - 3 bulan',
        '3 - 6 bulan'                 => '3 - 6 bulan',
        '6 - 12 bulan'                => '6 - 12 bulan',
        'Lebih dari 1 tahun'          => 'Lebih dari 1 tahun',
    ];

    public const LOCATIONS = [
        'ketintang'   => 'Kampus Ketintang',
        'lidah_wetan' => 'Kampus Lidah Wetan',
        'lainnya'     => 'Sekitar Kos / Lainnya',
    ];

    protected $fillable = [
        'user_id', 'category_id', 'title', 'description', 'price',
        'condition', 'usage_duration', 'campus_location', 'image_path',
        'status', 'buyer_id', 'sold_price', 'sold_at', 'boosted_until',
    ];

    protected function casts(): array
    {
        return [
            'price'         => 'integer',
            'sold_price'    => 'integer',
            'sold_at'       => 'datetime',
            'boosted_until' => 'datetime',
        ];
    }

    /* ---------- Relasi ---------- */

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function buyer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function wishlistedBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists')->withTimestamps();
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function whatsappClicks(): HasMany
    {
        return $this->hasMany(ProductWhatsappClick::class);
    }

    /**
     * Gabungkan daftar calon pembeli dari Chat Web & Klik Link WhatsApp tanpa duplikat.
     */
    public function potentialBuyers(): Collection
    {
        $entries = [];

        $conversations = $this->relationLoaded('conversations')
            ? $this->conversations
            : $this->conversations()->with('buyer')->get();

        foreach ($conversations as $conv) {
            $buyer = $conv->buyer;
            if (! $buyer || $buyer->id === $this->user_id) {
                continue;
            }

            $entries[$buyer->id] = [
                'user'          => $buyer,
                'has_chat'      => true,
                'has_wa'        => false,
                'last_activity' => $conv->last_message_at ?? $conv->updated_at ?? $conv->created_at,
            ];
        }

        $clicks = $this->relationLoaded('whatsappClicks')
            ? $this->whatsappClicks
            : $this->whatsappClicks()->with('user')->get();

        foreach ($clicks as $click) {
            $user = $click->user;
            if (! $user || $user->id === $this->user_id) {
                continue;
            }

            $clickTime = $click->clicked_at ?? $click->updated_at ?? $click->created_at;

            if (isset($entries[$user->id])) {
                $entries[$user->id]['has_wa'] = true;
                if ($clickTime && (! $entries[$user->id]['last_activity'] || $clickTime->gt($entries[$user->id]['last_activity']))) {
                    $entries[$user->id]['last_activity'] = $clickTime;
                }
            } else {
                $entries[$user->id] = [
                    'user'          => $user,
                    'has_chat'      => false,
                    'has_wa'        => true,
                    'last_activity' => $clickTime,
                ];
            }
        }

        return collect($entries)
            ->map(function (array $item) {
                $sources = [];
                if ($item['has_chat']) {
                    $sources[] = 'Chat Web';
                }
                if ($item['has_wa']) {
                    $sources[] = 'Klik WA';
                }
                $item['source_label'] = implode(' & ', $sources);

                return $item;
            })
            ->sortByDesc(fn (array $item) => $item['last_activity']?->timestamp ?? 0)
            ->values();
    }

    /* ---------- Scopes ---------- */

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function scopeSold(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_SOLD);
    }

    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn ($q) => $q->where(function ($q) use ($keyword) {
            $q->where('title', 'like', "%{$keyword}%")
              ->orWhere('description', 'like', "%{$keyword}%");
        }));
    }

    public function scopeFilterCategory(Builder $query, ?string $categorySlug): Builder
    {
        return $query->when($categorySlug, fn ($q) =>
            $q->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)));
    }

    public function scopeFilterLocation(Builder $query, ?string $location): Builder
    {
        return $query->when($location, fn ($q) => $q->where('campus_location', $location));
    }

    public function scopePriceBetween(Builder $query, ?int $min, ?int $max): Builder
    {
        return $query
            ->when($min, fn ($q) => $q->where('price', '>=', $min))
            ->when($max, fn ($q) => $q->where('price', '<=', $max));
    }

    /* ---------- Helper & Accessor ---------- */

    public function isSold(): bool
    {
        return $this->status === self::STATUS_SOLD;
    }

    public function isOwnedBy(User $user): bool
    {
        return $this->user_id === $user->id;
    }

    public function boostTransactions(): HasMany
    {
        return $this->hasMany(BoostTransaction::class);
    }

    public function scopeBoostedFirst(Builder $query): Builder
    {
        return $query->orderByRaw(
            'CASE WHEN boosted_until IS NOT NULL AND boosted_until > ? THEN 0 ELSE 1 END',
            [now()]
        );
    }

    public function isBoosted(): bool
    {
        return $this->boosted_until !== null && $this->boosted_until->isFuture();
    }

    protected function formattedPrice(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format($this->price, 0, ',', '.'));
    }

    protected function formattedSoldPrice(): Attribute
    {
        return Attribute::get(fn () => $this->sold_price
            ? 'Rp ' . number_format($this->sold_price, 0, ',', '.')
            : null);
    }

    protected function conditionLabel(): Attribute
    {
        return Attribute::get(fn () => self::CONDITIONS[$this->condition] ?? $this->condition);
    }

    protected function usageDurationLabel(): Attribute
    {
        return Attribute::get(fn () => self::USAGE_DURATIONS[$this->usage_duration] ?? $this->usage_duration);
    }

    protected function locationLabel(): Attribute
    {
        return Attribute::get(fn () => self::LOCATIONS[$this->campus_location] ?? $this->campus_location);
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            $path = $this->image_path
                ?? ($this->relationLoaded('images') ? $this->images->first()?->image_path : null);

            if (! $path) {
                return null;
            }

            if (str_starts_with($path, 'http')) {
                return $path;
            }

            return Storage::disk('public')->url($path);
        });
    }

    protected function whatsappChatUrl(): Attribute
    {
        return Attribute::get(function () {
            $number = $this->seller?->whatsapp;
            if (! $number) {
                return null;
            }
            $text = "Halo, saya tertarik dengan barang \"{$this->title}\" ({$this->formatted_price}) "
                  . 'di NesaThrift. Apakah masih tersedia?';

            return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
        });
    }

    protected function soldInfo(): Attribute
    {
        return Attribute::get(function () {
            if (! $this->isSold()) {
                return null;
            }

            $dateText = $this->sold_at ? ' pada ' . $this->sold_at->translatedFormat('d F Y') : '';

            if ($this->buyer) {
                $handle = $this->buyer->username ? " (@{$this->buyer->username})" : '';
                return "Terjual kepada: {$this->buyer->name}{$handle}{$dateText}";
            }

            return "Barang ini sudah terjual{$dateText}.";
        });
    }

    public function comments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductComment::class);
    }

    public function rootComments(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(ProductComment::class)
            ->whereNull('parent_id')
            ->latest();
    }
}