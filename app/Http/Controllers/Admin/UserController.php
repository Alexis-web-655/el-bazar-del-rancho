<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserStatusRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'role:admin', new Middleware('throttle:marketplace-write', only: ['update'])];
    }

    public function index(): Response
    {
        $users = User::query()->with('role')->latest()->get()->map(fn (User $user) => [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'role' => $user->role->display_name,
            'isActive' => $user->is_active,
            'createdAt' => $user->created_at->toISOString(),
        ]);

        return Inertia::render('Admin/Users/Index', ['users' => $users]);
    }

    public function update(UpdateUserStatusRequest $request, User $user): RedirectResponse
    {
        abort_if($request->user()->is($user), 422, 'No puedes desactivar tu propia cuenta.');
        $user->update(['is_active' => $request->boolean('is_active')]);

        return back()->with('success', 'Estado del usuario actualizado.');
    }
}
