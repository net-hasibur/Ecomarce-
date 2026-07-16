<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ config('app.name', 'Luma') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-stone-50 text-slate-900">
    <header class="border-b bg-white">
        <nav class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5"><a
                class="text-2xl font-black tracking-tight" href="{{ route('home') }}">luma<span
                    class="text-orange-500">.</span></a>
            <div class="flex gap-6 text-sm font-semibold"><a href="{{ route('shop') }}">Shop</a><a
                    href="{{ route('cart.index') }}">Bag ({{ count(session('cart', [])) }})</a><a
                    href="{{ route('admin.coupons.index') }}">Admin</a></div>
        </nav>
    </header>
    @if (session('success'))
        <div class="mx-auto max-w-6xl px-5 pt-4">
            <div class="rounded-xl bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        </div>
    @endif
    <main>@yield('content')</main>
    <footer class="mt-20 bg-slate-950 py-12 text-center text-sm text-slate-400">Thoughtful goods, simple checkout.
    </footer>
</body>

</html>
