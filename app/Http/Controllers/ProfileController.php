<?php

namespace App\Http\Controllers;

use App\Models\State;
use Illuminate\Routing\Controllers\HasMiddleware;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth', 'role:buyer'];
    }

    public function show(): Response
    {
        $user = request()->user()->load(['addresses.state']);

        return Inertia::render('Profile/Show', [
            'profile' => ['name' => $user->name, 'email' => $user->email, 'phone' => $user->phone],
            'addresses' => $user->addresses->map(fn ($address) => [
                'id' => $address->id, 'stateId' => $address->state_id, 'label' => $address->label,
                'recipientName' => $address->recipient_name, 'phone' => $address->phone, 'street' => $address->street,
                'exteriorNumber' => $address->exterior_number, 'interiorNumber' => $address->interior_number,
                'neighborhood' => $address->neighborhood, 'postalCode' => $address->postal_code,
                'municipality' => $address->municipality, 'references' => $address->references,
                'state' => $address->state->name, 'isDefault' => $address->is_default,
            ]),
            'states' => State::query()->where('is_active', true)->orderBy('name')->get(['id', 'name']),
        ]);
    }
}
