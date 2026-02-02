<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $settings['site_title'] ?? 'PT. Morasha Inti Shabira' }}</title>
    <meta name="description" content="{{ $settings['site_description'] ?? 'Company Profile PT. Morasha Inti Shabira' }}">

    <!-- Favicon -->
    @if(isset($settings['logo']))
        <link rel="icon" href="{{ Storage::url($settings['logo']) }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="antialiased text-gray-800 bg-gray-50">
    
    <x-navbar :settings="$settings ?? []" />

    <main>
        {{ $slot }}
    </main>

    <x-footer :footer="$footer ?? null" :settings="$settings ?? []" />
    
    <x-whatsapp-button :phone="$footer->phone ?? ''" />

</body>
</html>
