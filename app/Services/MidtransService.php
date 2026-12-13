<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    private string $serverKey;
    private string $snapBaseUrl;
    private string $apiBaseUrl;

    public function __construct()
    {
        $this->serverKey = (string) config('midtrans.server_key');
        $isProduction = (bool) config('midtrans.is_production', false);

        $this->snapBaseUrl = $isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';

        $this->apiBaseUrl = $isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /**
     * Membuat Snap Token untuk membuka pop-up pembayaran Midtrans.
     */
    public function createSnapToken(array $payload): string
    {
        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->post("{$this->snapBaseUrl}/transactions", $payload);

        if ($response->failed() || ! $response->json('token')) {
            throw new RuntimeException(
                'Gagal membuat transaksi Midtrans: ' . $response->body()
            );
        }

        return $response->json('token');
    }

    /**
     * Memverifikasi keaslian notifikasi webhook dari Midtrans.
     */
    public function verifySignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signatureKey
    ): bool {
        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Mengecek status transaksi langsung ke server Midtrans (aman untuk verifikasi lokal).
     */
    public function getTransactionStatus(string $orderId): array
    {
        $response = Http::withBasicAuth($this->serverKey, '')
            ->acceptJson()
            ->get("{$this->apiBaseUrl}/{$orderId}/status");

        if ($response->failed()) {
            throw new RuntimeException(
                'Gagal mengecek status Midtrans: ' . $response->body()
            );
        }

        return $response->json();
    }
}