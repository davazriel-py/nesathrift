<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Product;
use App\Models\ProductWhatsappClick;
use App\Models\UserNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $conversations = Conversation::with(['product.images', 'buyer', 'seller', 'latestMessage'])
            ->where(function ($q) use ($user) {
                $q->where('buyer_id', $user->id)
                  ->orWhere('seller_id', $user->id);
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        $activeConversation = null;
        if ($request->filled('c')) {
            $activeConversation = $conversations->firstWhere('id', (int) $request->query('c'));
        }
        if (! $activeConversation && $conversations->isNotEmpty()) {
            $activeConversation = $conversations->first();
        }

        $messages = collect();
        $potentialBuyers = collect();

        if ($activeConversation) {
            $activeConversation->load(['product.images', 'product.buyer', 'buyer', 'seller']);

            // Tandai pesan dari lawan bicara sebagai sudah dibaca
            $activeConversation->messages()
                ->where('sender_id', '!=', $user->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $messages = $activeConversation->messages()->with('sender')->get();

            if ($activeConversation->seller_id === $user->id && $activeConversation->product) {
                $potentialBuyers = $activeConversation->product->potentialBuyers();
            }
        }

        return view('chat.index', [
            'conversations'      => $conversations,
            'activeConversation' => $activeConversation,
            'messages'           => $messages,
            'potentialBuyers'    => $potentialBuyers,
        ]);
    }

    public function start(Request $request, Product $product): RedirectResponse
    {
        $user = $request->user();

        if ($product->user_id === $user->id) {
            return redirect()->route('products.show', $product)
                ->with('status', 'Ini adalah barang jualanmu sendiri.');
        }

        if ($product->seller?->isBanned()) {
            abort(404);
        }

        $conversation = Conversation::firstOrCreate(
            [
                'product_id' => $product->id,
                'buyer_id'   => $user->id,
            ],
            [
                'seller_id'       => $product->user_id,
                'last_message_at' => now(),
            ]
        );

        return redirect()->route('chat.index', ['c' => $conversation->id]);
    }

    public function send(Request $request, Conversation $conversation): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        abort_unless($this->canAccess($user->id, $conversation), 403);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ], [
            'body.required' => 'Pesan tidak boleh kosong.',
            'body.max'      => 'Pesan maksimal 2000 karakter.',
        ]);

        $cleanBody = trim($validated['body']);

        $message = $conversation->messages()->create([
            'sender_id' => $user->id,
            'body'      => $cleanBody,
        ]);

        $conversation->update([
            'last_message_at' => now(),
        ]);

        // Kirim notifikasi chat masuk ke lawan bicara
        $recipientId = $conversation->buyer_id === $user->id
            ? $conversation->seller_id
            : $conversation->buyer_id;

        if ($recipientId && $recipientId !== $user->id) {
            $conversation->loadMissing('product');
            $chatUrl = route('chat.index', ['c' => $conversation->id]);
            $productTitle = $conversation->product?->title ?? 'Barang';
            $preview = Str::limit($cleanBody, 90);
            $notifBody = "Tentang \"{$productTitle}\": \"{$preview}\"";

            $existingUnread = UserNotification::where('user_id', $recipientId)
                ->where('type', 'chat')
                ->where('url', $chatUrl)
                ->whereNull('read_at')
                ->first();

            if ($existingUnread) {
                $existingUnread->update([
                    'actor_id'   => $user->id,
                    'title'      => "Pesan baru dari {$user->name}",
                    'body'       => $notifBody,
                    'created_at' => now(),
                ]);
            } else {
                UserNotification::sendTo(
                    userId: $recipientId,
                    type: 'chat',
                    title: "Pesan baru dari {$user->name}",
                    body: $notifBody,
                    url: $chatUrl,
                    actorId: $user->id
                );
            }
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->formatMessage($message, $user->id),
            ]);
        }

        return redirect()->route('chat.index', ['c' => $conversation->id]);
    }

    public function messages(Request $request, Conversation $conversation): JsonResponse
    {
        $user = $request->user();
        abort_unless($this->canAccess($user->id, $conversation), 403);

        $afterId = (int) $request->query('after_id', 0);

        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $newMessages = $conversation->messages()
            ->where('id', '>', $afterId)
            ->get()
            ->map(fn (Message $m) => $this->formatMessage($m, $user->id))
            ->values();

        return response()->json([
            'messages' => $newMessages,
        ]);
    }

    public function whatsapp(Request $request, Product $product): RedirectResponse
    {
        $user = $request->user();

        if (! $product->whatsapp_chat_url) {
            return back()->with('status', 'Penjual belum mencantumkan nomor WhatsApp.');
        }

        // Catat 1x per user per barang (updateOrCreate mencegah duplikat)
        if ($product->user_id !== $user->id && ! $product->isSold()) {
            ProductWhatsappClick::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'user_id'    => $user->id,
                ],
                [
                    'clicked_at' => now(),
                ]
            );
        }

        return redirect()->away($product->whatsapp_chat_url);
    }

    private function canAccess(int $userId, Conversation $conversation): bool
    {
        return $conversation->buyer_id === $userId || $conversation->seller_id === $userId;
    }

    private function formatMessage(Message $message, int $currentUserId): array
    {
        return [
            'id'         => $message->id,
            'body'       => $message->body,
            'is_mine'    => $message->sender_id === $currentUserId,
            'created_at' => $message->created_at?->format('H:i') ?? '',
            'date_label' => $message->created_at?->translatedFormat('d M Y') ?? '',
        ];
    }
}