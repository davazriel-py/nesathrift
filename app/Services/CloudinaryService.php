<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class CloudinaryService
{
    public static function upload(UploadedFile $file, string $folder = 'nesathrift/products'): string
    {
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');
        $timestamp = time();

        // Buat signature sesuai standar keamanan Cloudinary
        $paramsToSign = "folder={$folder}&timestamp={$timestamp}{$apiSecret}";
        $signature = sha1($paramsToSign);

        $response = Http::attach(
            'file',
            file_get_contents($file->getRealPath()),
            $file->getClientOriginalName()
        )->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
            'api_key' => $apiKey,
            'timestamp' => $timestamp,
            'folder' => $folder,
            'signature' => $signature,
        ]);

        if ($response->failed()) {
            throw new \RuntimeException('Gagal upload gambar ke Cloudinary: ' . $response->body());
        }

        return $response->json('secure_url');
    }
}