<?php

namespace App\Http\Controllers;

use App\Http\Requests\Order\StoreAddressRequest;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;

class AddressController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'role:buyer', new Middleware('throttle:marketplace-write')];
    }

    public function store(StoreAddressRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            if ($request->boolean('is_default') || ! $request->user()->addresses()->exists()) {
                $request->user()->addresses()->update(['is_default' => false]);
            }

            $request->user()->addresses()->create([
                ...$request->validated(),
                'is_default' => $request->boolean('is_default') || ! $request->user()->addresses()->exists(),
            ]);
        });

        return back()->with('success', 'Dirección guardada correctamente.');
    }

    public function update(StoreAddressRequest $request, Address $address): RedirectResponse
    {
        $this->ensureOwnership($address);
        DB::transaction(function () use ($request, $address): void {
            if ($request->boolean('is_default')) {
                $request->user()->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
            }
            $address->update([...$request->validated(), 'is_default' => $request->boolean('is_default')]);
        });

        return back()->with('success', 'Dirección actualizada correctamente.');
    }

    public function destroy(Address $address): RedirectResponse
    {
        $this->ensureOwnership($address);
        $address->delete();

        return back()->with('success', 'Dirección enviada a la papelera.');
    }

    private function ensureOwnership(Address $address): void
    {
        abort_unless($address->user_id === request()->user()->id, 403);
    }
}
