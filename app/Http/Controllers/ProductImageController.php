<?php

namespace App\Http\Controllers;

use App\Enums\ProductStatus;
use App\Models\ProductImage;
use App\Services\GoogleDriveService;
use Illuminate\Http\Response;

class ProductImageController extends Controller
{
    public function __invoke(ProductImage $productImage, GoogleDriveService $googleDrive): Response
    {
        $productImage->load('product');
        abort_unless($productImage->product && $productImage->product->status === ProductStatus::Published, 404);

        try {
            $file = $googleDrive->download($productImage->drive_file_id);
        } catch (\Throwable $exception) {
            report($exception);

            return response($this->placeholder($productImage->alt_text ?? 'Imagen no disponible'), 200, [
                'Content-Type' => 'image/svg+xml; charset=UTF-8',
                'Cache-Control' => 'no-store',
                'X-Content-Type-Options' => 'nosniff',
                'X-Product-Image-Fallback' => 'true',
            ]);
        }

        return response($file['content'], 200, [
            'Content-Type' => $file['mimeType'],
            'Cache-Control' => 'public, max-age=3600',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function placeholder(string $altText): string
    {
        $label = htmlspecialchars($altText, ENT_QUOTES | ENT_XML1, 'UTF-8');

        return <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" role="img" aria-label="{$label}">
            <rect width="800" height="600" fill="#f4f9fc"/>
            <path d="M300 230h200a30 30 0 0 1 30 30v120a30 30 0 0 1-30 30H300a30 30 0 0 1-30-30V260a30 30 0 0 1 30-30Z" fill="none" stroke="#1abc9c" stroke-width="18"/>
            <circle cx="350" cy="290" r="25" fill="#76d7c4"/>
            <path d="m295 380 75-75 55 55 35-35 45 55" fill="none" stroke="#1abc9c" stroke-width="18" stroke-linecap="round" stroke-linejoin="round"/>
            <text x="400" y="475" text-anchor="middle" font-family="Arial, sans-serif" font-size="28" fill="#5d6d7e">Imagen temporalmente no disponible</text>
        </svg>
        SVG;
    }
}
