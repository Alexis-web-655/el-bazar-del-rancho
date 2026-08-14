<?php

namespace App\Services;

use App\Models\Product;
use Google\Client;
use Google\Service\Drive;
use Google\Service\Drive\DriveFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleDriveService
{
    private const TOKEN_PATH = 'google-drive/token.json';

    public function isConfigured(): bool
    {
        return filled(config('services.google_drive.client_id'))
            && filled(config('services.google_drive.client_secret'))
            && filled(config('services.google_drive.redirect_uri'));
    }

    public function isConnected(): bool
    {
        return $this->isConfigured() && Storage::disk('local')->exists(self::TOKEN_PATH);
    }

    public function authorizationUrl(string $state): string
    {
        $client = $this->baseClient();
        $client->setState($state);
        $client->setAccessType('offline');
        $client->setPrompt('consent');
        $client->setIncludeGrantedScopes(true);

        return $client->createAuthUrl();
    }

    public function connect(string $code): void
    {
        $client = $this->baseClient();
        $token = $client->fetchAccessTokenWithAuthCode($code);

        if (isset($token['error'])) {
            throw new RuntimeException($token['error_description'] ?? 'Google no pudo autorizar la cuenta.');
        }

        $this->saveToken($token);
        $this->ensureRootFolder();
    }

    /** @param array<int, UploadedFile> $images */
    public function uploadProductImages(Product $product, array $images): void
    {
        if ($images === []) {
            return;
        }

        $uploadedImages = $this->uploadFiles($product, $images);

        try {
            DB::transaction(fn () => $this->storeReferences($product, $uploadedImages));
        } catch (\Throwable $exception) {
            $this->deleteDriveFiles(array_column($uploadedImages, 'drive_file_id'));

            throw $exception;
        }
    }

    public function replaceProductImages(Product $product, array $images): void
    {
        if ($images === []) {
            return;
        }

        $previousImages = $product->images()->get();
        $uploadedImages = $this->uploadFiles($product, $images);

        try {
            DB::transaction(function () use ($product, $previousImages, $uploadedImages): void {
                $product->images()->whereKey($previousImages->modelKeys())->delete();
                $this->storeReferences($product, $uploadedImages);
            });
        } catch (\Throwable $exception) {
            $this->deleteDriveFiles(array_column($uploadedImages, 'drive_file_id'));

            throw $exception;
        }

        $this->deleteDriveFiles($previousImages->pluck('drive_file_id')->all());
    }

    /** @return array{content: string, mimeType: string} */
    public function download(string $fileId): array
    {
        $drive = $this->drive();
        $metadata = $drive->files->get($fileId, ['fields' => 'mimeType']);
        $mimeType = $metadata->mimeType ?: 'application/octet-stream';

        if (! in_array($mimeType, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            throw new RuntimeException('El archivo solicitado no tiene un formato de imagen permitido.');
        }

        $response = $drive->files->get($fileId, ['alt' => 'media']);

        return [
            'content' => (string) $response->getBody(),
            'mimeType' => $mimeType,
        ];
    }

    public function rootFolderId(): ?string
    {
        if (! $this->isConnected()) {
            return null;
        }

        return $this->token()['root_folder_id'] ?? null;
    }

    private function categoryFolder(string $category): string
    {
        $drive = $this->drive();
        $parentId = $this->ensureRootFolder();
        $folderName = Str::slug($category) ?: 'otros';
        $escaped = str_replace("'", "\\'", $folderName);
        $result = $drive->files->listFiles([
            'q' => "name = '{$escaped}' and '{$parentId}' in parents and mimeType = 'application/vnd.google-apps.folder' and trashed = false",
            'fields' => 'files(id)',
            'pageSize' => 1,
        ]);

        if ($result->files !== []) {
            return $result->files[0]->id;
        }

        return $drive->files->create(new DriveFile([
            'name' => $folderName,
            'mimeType' => 'application/vnd.google-apps.folder',
            'parents' => [$parentId],
        ]), ['fields' => 'id'])->id;
    }

    private function ensureRootFolder(): string
    {
        $token = $this->token();
        if (! empty($token['root_folder_id'])) {
            return $token['root_folder_id'];
        }

        $folder = $this->drive()->files->create(new DriveFile([
            'name' => config('services.google_drive.root_folder'),
            'mimeType' => 'application/vnd.google-apps.folder',
        ]), ['fields' => 'id']);

        $token['root_folder_id'] = $folder->id;
        $this->saveToken($token);

        return $folder->id;
    }

    private function drive(): Drive
    {
        return new Drive($this->authorizedClient());
    }

    private function authorizedClient(): Client
    {
        if (! $this->isConnected()) {
            throw new RuntimeException('Google Drive no está conectado con la cuenta institucional.');
        }

        $client = $this->baseClient();
        $token = $this->token();
        $client->setAccessToken($token);

        if ($client->isAccessTokenExpired()) {
            $refreshToken = $client->getRefreshToken() ?: ($token['refresh_token'] ?? null);
            if (! $refreshToken) {
                throw new RuntimeException('La autorización de Google Drive expiró. Vuelve a conectar la cuenta.');
            }

            $freshToken = $client->fetchAccessTokenWithRefreshToken($refreshToken);
            if (isset($freshToken['error'])) {
                throw new RuntimeException('Google Drive rechazó la renovación de la autorización.');
            }
            $this->saveToken([...$token, ...$freshToken, 'refresh_token' => $refreshToken]);
        }

        return $client;
    }

    private function baseClient(): Client
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Faltan las credenciales OAuth de Google Drive en el archivo .env.');
        }

        $client = new Client;
        $client->setClientId(config('services.google_drive.client_id'));
        $client->setClientSecret(config('services.google_drive.client_secret'));
        $client->setRedirectUri(config('services.google_drive.redirect_uri'));
        $client->setApplicationName(config('app.name'));
        $client->setScopes([Drive::DRIVE_FILE]);

        return $client;
    }

    private function token(): array
    {
        $storedToken = Storage::disk('local')->get(self::TOKEN_PATH);

        try {
            $decodedToken = Crypt::decryptString($storedToken);
        } catch (\Throwable) {
            // Tokens created before encryption are migrated transparently.
            $decodedToken = $storedToken;
        }

        $token = json_decode($decodedToken, true, flags: JSON_THROW_ON_ERROR);

        if ($decodedToken === $storedToken) {
            $this->saveToken($token);
        }

        return $token;
    }

    private function saveToken(array $token): void
    {
        $json = json_encode($token, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        Storage::disk('local')->put(self::TOKEN_PATH, Crypt::encryptString($json));
    }

    /**
     * @param  array<int, UploadedFile>  $images
     * @return array<int, array{drive_file_id: string, position: int}>
     */
    protected function uploadFiles(Product $product, array $images): array
    {
        $drive = $this->drive();
        $folderId = $this->categoryFolder($product->category->name);
        $uploadedImages = [];

        try {
            foreach ($images as $position => $image) {
                $extension = strtolower($image->getClientOriginalExtension());
                $name = Str::slug($product->name).'-'.($position + 1).'-'.Str::lower(Str::random(8)).'.'.$extension;
                $file = $drive->files->create(new DriveFile([
                    'name' => $name,
                    'parents' => [$folderId],
                ]), [
                    'data' => file_get_contents($image->getRealPath()),
                    'mimeType' => $image->getMimeType(),
                    'uploadType' => 'multipart',
                    'fields' => 'id',
                ]);

                $uploadedImages[] = [
                    'drive_file_id' => $file->id,
                    'position' => $position,
                ];
            }
        } catch (\Throwable $exception) {
            $this->deleteDriveFiles(array_column($uploadedImages, 'drive_file_id'));

            throw $exception;
        }

        return $uploadedImages;
    }

    /** @param array<int, array{drive_file_id: string, position: int}> $uploadedImages */
    private function storeReferences(Product $product, array $uploadedImages): void
    {
        foreach ($uploadedImages as $uploadedImage) {
            $product->images()->create([
                'drive_file_id' => $uploadedImage['drive_file_id'],
                'url' => route('product-images.show', $uploadedImage['drive_file_id']),
                'alt_text' => $product->name,
                'position' => $uploadedImage['position'],
                'is_primary' => $uploadedImage['position'] === 0,
            ]);
        }
    }

    /** @param array<int, string> $fileIds */
    protected function deleteDriveFiles(array $fileIds): void
    {
        foreach ($fileIds as $fileId) {
            try {
                $this->drive()->files->delete($fileId);
            } catch (\Throwable $exception) {
                report($exception);
            }
        }
    }
}
