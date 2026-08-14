<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GoogleDriveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class GoogleDriveController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'role:admin'];
    }

    public function index(GoogleDriveService $googleDrive): Response
    {
        return Inertia::render('Admin/GoogleDrive/Index', [
            'configured' => $googleDrive->isConfigured(),
            'connected' => $googleDrive->isConnected(),
            'rootFolderId' => $googleDrive->rootFolderId(),
            'redirectUri' => config('services.google_drive.redirect_uri'),
        ]);
    }

    public function connect(Request $request, GoogleDriveService $googleDrive): RedirectResponse
    {
        if (! $googleDrive->isConfigured()) {
            return to_route('admin.google-drive.index')->with('error', 'Primero agrega las credenciales OAuth al archivo .env.');
        }

        $state = Str::random(64);
        $request->session()->put('google_drive_oauth_state', $state);

        return redirect()->away($googleDrive->authorizationUrl($state));
    }

    public function callback(Request $request, GoogleDriveService $googleDrive): RedirectResponse
    {
        $expectedState = (string) $request->session()->pull('google_drive_oauth_state');
        $receivedState = (string) $request->string('state');

        if ($expectedState === '' || ! hash_equals($expectedState, $receivedState)) {
            return to_route('admin.google-drive.index')->with('error', 'La respuesta de Google no superó la comprobación de seguridad.');
        }

        if ($request->filled('error')) {
            return to_route('admin.google-drive.index')->with('warning', 'La autorización de Google Drive fue cancelada.');
        }

        try {
            $googleDrive->connect($request->string('code')->toString());
        } catch (\Throwable $exception) {
            report($exception);

            return to_route('admin.google-drive.index')->with('error', 'No fue posible conectar la cuenta institucional con Google Drive.');
        }

        return to_route('admin.google-drive.index')->with('success', 'Google Drive quedó conectado correctamente.');
    }
}
