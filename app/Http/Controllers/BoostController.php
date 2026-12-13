<?php

namespace App\Http\Controllers;

use App\Models\BoostTransaction;
use App\Models\Product;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Throwable;

class BoostController extends Controller
{
    public const PACKAGES = [
        3  => ['days' => 3,  'price' => 5000,  'label' => '3 Hari'],
        7  => ['days' => 7,  'price' => 10000, 'label' => '7 Hari'],
        14 => ['days' => 14, 'price' => 18000, 'label' => '14 Hari'],
    ];

    /**
     * Membuat transaksi Boost & mengembalikan Snap Token.
     */
    public function checkout(Request $request, Product $product, MidtransService $midtrans): JsonResponse
    {
        Gate::authorize('update', $product);

        if ($product->isSold()) {
            return response()->json([
                'message' => 'Barang yang sudah terjual tidak bisa di-boost.',
            ], 422);
        }

        $validated = $request->validate([
            'package' => ['required', 'integer', 'in:3,7,14'],
        ]);

        $package = self::PACKAGES[(int) $validated['package']];
        $orderId = 'BOOST-' . $product->id . '-' . time() . '-' . Str::upper(Str::random(4));

        $transaction = BoostTransaction::create([
            'order_id'      => $orderId,
            'user_id'       => $request->user()->id,
            'product_id'    => $product->id,
            'duration_days' => $package['days'],
            'amount'        => $package['price'],
            'status'        => 'pending',
        ]);

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $package['price'],
            ],
            'item_details' => [
                [
                    'id'       => 'BOOST-' . $package['days'] . 'D',
                    'price'    => $package['price'],
                    'quantity' => 1,
                    'name'     => Str::limit("Boost {$package['label']} - {$product->title}", 50, ''),
                ],
            ],
            'customer_details' => [
                'first_name' => $request->user()->name,
                'email'      => $request->user()->email,
            ],
        ];

        try {
            $snapToken = $midtrans->createSnapToken($payload);
            $transaction->update(['snap_token' => $snapToken]);

            return response()->json([
                'snap_token' => $snapToken,
                'order_id'   => $orderId,
            ]);
        } catch (Throwable $e) {
            $transaction->update(['status' => 'failed']);
            \Illuminate\Support\Facades\Log::error('Midtrans Checkout Error: ' . $e->getMessage());

            return response()->json([
                'message' => config('app.debug')
                    ? $e->getMessage()
                    : 'Gagal menghubungkan ke Midtrans. Coba lagi beberapa saat.',
            ], 500);
        }
    }

    /**
     * Webhook resmi dari Midtrans (untuk server hosting).
     */
    public function callback(Request $request, MidtransService $midtrans): JsonResponse
    {
        $orderId      = (string) $request->input('order_id');
        $statusCode   = (string) $request->input('status_code');
        $grossAmount  = (string) $request->input('gross_amount');
        $signatureKey = (string) $request->input('signature_key');

        if (! $midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transaction = BoostTransaction::where('order_id', $orderId)->first();
        if (! $transaction) {
            return response()->json(['message' => 'Transaction not found'], 404);
        }

        $this->applyMidtransStatus(
            $transaction,
            (string) $request->input('transaction_status'),
            (string) $request->input('fraud_status', ''),
            $request->input('payment_type')
        );

        return response()->json(['message' => 'OK']);
    }

    /**
     * Sinkronisasi status langsung ke API Midtrans setelah pembayaran selesai di pop-up.
     */
    public function sync(Request $request, string $orderId, MidtransService $midtrans): JsonResponse
    {
        $transaction = BoostTransaction::where('order_id', $orderId)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        if ($transaction->status === 'paid') {
            return response()->json(['status' => 'paid']);
        }

        $midtransData = $midtrans->getTransactionStatus($orderId);

        $this->applyMidtransStatus(
            $transaction,
            (string) ($midtransData['transaction_status'] ?? ''),
            (string) ($midtransData['fraud_status'] ?? ''),
            $midtransData['payment_type'] ?? null
        );

        return response()->json([
            'status' => $transaction->fresh()->status,
        ]);
    }

    /**
     * Mengubah status transaksi dan memperpanjang durasi boost produk secara aman.
     */
    private function applyMidtransStatus(
        BoostTransaction $transaction,
        string $transactionStatus,
        string $fraudStatus,
        ?string $paymentType
    ): void {
        DB::transaction(function () use ($transaction, $transactionStatus, $fraudStatus, $paymentType) {
            $locked = BoostTransaction::whereKey($transaction->id)->lockForUpdate()->first();

            if (! $locked || $locked->status === 'paid') {
                return;
            }

            $isPaid = $transactionStatus === 'settlement'
                || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

            if ($isPaid) {
                $locked->update([
                    'status'       => 'paid',
                    'payment_type' => $paymentType,
                    'paid_at'      => now(),
                ]);

                $product = $locked->product;
                $baseTime = ($product->boosted_until && $product->boosted_until->isFuture())
                    ? $product->boosted_until
                    : now();

                $product->update([
                    'boosted_until' => $baseTime->copy()->addDays($locked->duration_days),
                ]);
            } elseif ($transactionStatus === 'expire') {
                $locked->update(['status' => 'expired', 'payment_type' => $paymentType]);
            } elseif (in_array($transactionStatus, ['deny', 'cancel'], true)) {
                $locked->update(['status' => 'failed', 'payment_type' => $paymentType]);
            }
        });
    }
}