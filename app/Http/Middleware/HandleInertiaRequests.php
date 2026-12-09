<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        $user = $request->user();

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user?->only('id', 'name', 'email', 'role'),
            ],
            'flash' => fn () => ($pesan = $request->session()->get('error') ?? $request->session()->get('success'))
                ? [
                    'type' => $request->session()->has('error') ? 'error' : 'success',
                    'message' => $pesan,
                    'id' => Str::random(8),
                ]
                : null,
        ];
    }
}
