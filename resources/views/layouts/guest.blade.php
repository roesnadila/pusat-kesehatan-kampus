<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') — Portal Pusat Kesehatan Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-medical-50 via-white to-health-50 text-slate-900 flex items-center justify-center p-4 antialiased">
    <div class="w-full max-w-md">
        <div class="mb-6 flex justify-center">
            <a href="{{ route('home') }}">
                <x-brand-logo />
            </a>
        </div>
        @yield('content')
        <p class="mt-6 text-center text-xs text-slate-500">
            <a href="{{ route('home') }}" class="font-semibold text-medical-700 hover:underline">← Kembali ke Beranda Portal</a>
        </p>
    </div>
</body>
</html>
