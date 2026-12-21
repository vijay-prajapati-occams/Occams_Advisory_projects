<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title inertia>{{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%230f172a'/%3E%3Cpath d='M18 42 32 16l14 26-14-7z' fill='%23f59e0b'/%3E%3C/svg%3E">
    @routes
    @vite(['resources/css/admin.css', 'resources/js/admin/app.ts'])
    @inertiaHead
</head>
<body class="h-full">
    @inertia
</body>
</html>
