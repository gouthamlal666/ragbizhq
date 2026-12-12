<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Page builder' }} | RAG Biz HQ Admin</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:300,400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="!bg-slate-100 text-slate-900">
    {{ $slot }}
    <div x-data="{ show: false, message: '', timer: null }" @toast.window="message = $event.detail.message ?? $event.detail[0]?.message ?? 'Saved'; show = true; clearTimeout(timer); timer = setTimeout(() => show = false, 2600)"
         x-show="show" x-cloak x-transition role="status" class="fixed bottom-6 left-1/2 z-[80] -translate-x-1/2 rounded-xl bg-navy-900 px-5 py-3 text-sm font-semibold text-white shadow-xl"><span x-text="message"></span></div>
</body>
</html>
