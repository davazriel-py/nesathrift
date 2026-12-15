<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductComment;
use App\Models\UserNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductCommentController extends Controller
{
    public function store(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'body'             => ['required', 'string', 'max:1000'],
            'parent_id'        => ['nullable', 'integer', 'exists:product_comments,id'],
            'reply_to_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ], [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.max'      => 'Komentar maksimal 1000 karakter.',
        ]);

        $actor = $request->user();
        $cleanBody = trim($validated['body']);
        $rootParentId = null;
        $replyToUserId = null;
        $parent = null;

        if (! empty($validated['parent_id'])) {
            $parent = ProductComment::where('product_id', $product->id)
                ->findOrFail($validated['parent_id']);

            // Struktur 2 tingkat ala komentar sosmed
            $rootParentId = $parent->parent_id ?? $parent->id;
            $replyToUserId = $validated['reply_to_user_id'] ?? $parent->user_id;
        }

        $product->comments()->create([
            'user_id'          => $actor->id,
            'parent_id'        => $rootParentId,
            'reply_to_user_id' => $replyToUserId,
            'body'             => $cleanBody,
        ]);

        $commentUrl = route('products.show', $product) . '#komentar';
        $preview = Str::limit($cleanBody, 90);
        $notifiedUserIds = [$actor->id];

        if ($rootParentId) {
            // 1. Notifikasi ke pengguna yang dibalas komentarnya
            if ($replyToUserId && ! in_array($replyToUserId, $notifiedUserIds, true)) {
                UserNotification::sendTo(
                    userId: $replyToUserId,
                    type: 'reply',
                    title: "{$actor->name} membalas komentarmu",
                    body: "Di \"{$product->title}\": \"{$preview}\"",
                    url: $commentUrl,
                    actorId: $actor->id
                );
                $notifiedUserIds[] = $replyToUserId;
            }

            // 2. Jika pemilik barang berbeda dari yang dibalas, beri tahu juga ada balasan baru di lapaknya
            if ($product->user_id && ! in_array($product->user_id, $notifiedUserIds, true)) {
                UserNotification::sendTo(
                    userId: $product->user_id,
                    type: 'reply',
                    title: "Balasan baru di \"{$product->title}\"",
                    body: "{$actor->name}: \"{$preview}\"",
                    url: $commentUrl,
                    actorId: $actor->id
                );
            }
        } else {
            // Komentar utama baru -> beri tahu pemilik barang
            if ($product->user_id && ! in_array($product->user_id, $notifiedUserIds, true)) {
                UserNotification::sendTo(
                    userId: $product->user_id,
                    type: 'comment',
                    title: "{$actor->name} mengomentari barangmu",
                    body: "Di \"{$product->title}\": \"{$preview}\"",
                    url: $commentUrl,
                    actorId: $actor->id
                );
            }
        }

        return redirect()
            ->route('products.show', $product)
            ->withFragment('komentar')
            ->with('status', $rootParentId ? 'Balasan komentar terkirim.' : 'Komentar berhasil ditambahkan.');
    }

    public function destroy(Request $request, Product $product, ProductComment $comment): RedirectResponse
    {
        abort_unless($comment->product_id === $product->id, 404);
        abort_unless($comment->canBeDeletedBy($request->user()), 403);

        $comment->delete();

        return redirect()
            ->route('products.show', $product)
            ->withFragment('komentar')
            ->with('status', 'Komentar dihapus.');
    }
}