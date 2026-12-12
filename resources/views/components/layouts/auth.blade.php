<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $title ?? 'Sign in' }} | RAG Biz HQ Admin</title>
    <link rel="icon" type="image/png" href="/favicon.png">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=montserrat:300,400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="!bg-navy-950">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden lg:block">
            <img src="/images/space/corridor.jpg" alt="" class="absolute inset-0 size-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/50 to-navy-950/20"></div>
            <div class="absolute inset-x-12 bottom-12 text-white">
                <p class="eyebrow-light">RAG Biz HQ</p>
                <p class="display mt-3 text-4xl leading-tight">Enquiries, content and SEO for ragbizhq.com, in one place.</p>
            </div>
        </div>
        <div class="flex items-center justify-center bg-navy-900 p-6 sm:p-12">{{ $slot }}</div>
    </div>
</body>
</html>
