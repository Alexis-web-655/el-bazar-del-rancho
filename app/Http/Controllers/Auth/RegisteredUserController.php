<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\Role;
use App\Models\SellerProfile;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('guest'),
            new Middleware('throttle:registration', only: ['store']),
        ];
    }

    public function create(): Response
    {
        return Inertia::render('Auth/Register');
    }

    public function store(RegisterRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $user = DB::transaction(function () use ($data): User {
            $role = Role::query()->where('name', $data['role'])->firstOrFail();

            $user = User::query()->create([
                'role_id' => $role->id,
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'password' => $data['password'],
                'is_active' => true,
            ]);

            if ($data['role'] === RoleName::Seller->value) {
                $user->sellerProfile()->create([
                    'store_name' => $data['store_name'],
                    'slug' => $this->uniqueStoreSlug($data['store_name']),
                    'is_active' => true,
                ]);
            } else {
                $user->cart()->create();
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return to_route('home')->with('success', 'Tu cuenta fue creada correctamente.');
    }

    private function uniqueStoreSlug(string $storeName): string
    {
        $base = Str::slug($storeName) ?: 'tienda';
        $slug = $base;
        $suffix = 2;

        while (SellerProfile::query()->where('slug', $slug)->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
