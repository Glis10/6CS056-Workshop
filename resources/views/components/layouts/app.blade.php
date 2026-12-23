@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="{{ asset('js/courses.js') }}" defer></script>
    <script src="{{ asset('js/students.js') }}" defer></script>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-900">
    <x-navbar />

    <main class="mx-auto flex w-full max-w-7xl flex-1 flex-col px-4 py-6 sm:px-6 sm:py-10 lg:px-8">
        <x-alert type="success" />
        {{ $slot }}
    </main>

    <x-footer />
</body>
</html>
