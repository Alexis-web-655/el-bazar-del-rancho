<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" >
    <meta name="description" content="Compra y publica productos en El Bazar del Rancho." >

    @vite([
        'resources/css/app.css',
        'resources/js/app.ts',
    ])

    <x-inertia::head>
        <title>{{ config('app.name') }}</title>
    </x-inertia::head>
</head>

<body>
    <x-inertia::app />
</body>
</html>
