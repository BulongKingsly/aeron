@props(['title' => 'Aeron', 'fullBleed' => false])

@php
    // Replace this URL with your official Instagram link when ready
    $instagramUrl = 'https://instagram.com/aeron.shop';
@endphp

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — Aeron</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#09090b] text-zinc-100 antialiased flex flex-col selection:bg-white selection:text-black">
    <header class="{{ $fullBleed ? 'fixed inset-x-0 top-0 z-50 bg-black/60 backdrop-blur-xl border-b border-white/10' : 'sticky top-0 z-40 border-b border-zinc-800/80 bg-[#09090b]/90 backdrop-blur-xl' }}">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-16 items-center justify-between gap-4">
                <div class="flex items-center gap-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 font-bold tracking-tight text-white">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-white text-sm font-black text-black">A</span>
                        <span class="text-lg tracking-[0.2em]" style="font-family: 'Syne', sans-serif;">AERON</span>
                    </a>

                    <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                        @auth
                            <a href="{{ route('home') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('home') ? 'bg-white text-black font-semibold' : 'text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                                Storefront
                            </a>
                            <a href="{{ route('dashboard') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('dashboard') ? 'bg-white text-black font-semibold' : 'text-emerald-400 hover:bg-emerald-500/15 font-semibold' }}">
                                Stock Manager
                            </a>
                            <a href="{{ route('products.index') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('products.*') ? 'bg-white text-black font-semibold' : 'text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                                Products
                            </a>
                            <a href="{{ route('orders.index') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('orders.*') ? 'bg-white text-black font-semibold' : 'text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                                Orders
                            </a>
                            <a href="{{ route('categories.index') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('categories.*') ? 'bg-white text-black font-semibold' : 'text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                                Lines
                            </a>
                            <a href="{{ route('suppliers.index') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('suppliers.*') ? 'bg-white text-black font-semibold' : 'text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                                Suppliers
                            </a>
                        @else
                            <a href="{{ route('home') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('home') ? 'bg-white text-black font-semibold' : 'text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                                Home
                            </a>
                            <a href="{{ route('home') }}#about" class="rounded-full px-3.5 py-1.5 transition text-zinc-400 hover:bg-white/10 hover:text-white">
                                About
                            </a>
                            <a href="{{ route('products.index') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('products.*') ? 'bg-white text-black font-semibold' : 'text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                                Products
                            </a>
                            <a href="{{ route('categories.index') }}" class="rounded-full px-3.5 py-1.5 transition {{ request()->routeIs('categories.*') ? 'bg-white text-black font-semibold' : 'text-zinc-400 hover:bg-white/10 hover:text-white' }}">
                                Pod Lines
                            </a>
                        @endauth
                    </nav>
                </div>

                <div class="hidden md:flex items-center gap-3">
                    @auth
                        <div class="flex items-center gap-2 text-sm text-zinc-400">
                            <span class="font-medium text-white">{{ auth()->user()->name }}</span>
                            @can('admin')
                                <span class="rounded-full border border-white/20 bg-white/10 px-2.5 py-0.5 text-[11px] font-semibold uppercase tracking-wider text-white">Admin</span>
                            @endcan
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-full border border-zinc-700 bg-zinc-900 px-3.5 py-1.5 text-sm font-medium text-zinc-200 hover:border-white hover:text-white transition cursor-pointer">
                                Sign out
                            </button>
                        </form>
                    @else
                        <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" aria-label="Aeron Instagram" class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/5 text-zinc-300 hover:border-white hover:text-white transition">
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="{{ route('login') }}" class="rounded-full border border-white/20 bg-white/10 px-4 py-1.5 text-sm font-semibold text-white hover:bg-white hover:text-black transition">
                            Stock Manager
                        </a>
                    @endauth
                </div>

                <details class="relative md:hidden">
                    <summary class="list-none rounded-full border border-white/20 bg-white/5 px-3.5 py-1.5 text-sm font-medium text-white cursor-pointer">
                        Menu
                    </summary>
                    <div class="absolute right-0 mt-2 w-64 rounded-2xl border border-zinc-800 bg-zinc-950 p-2 text-zinc-100 shadow-2xl">
                        <div class="flex flex-col gap-1 text-sm">
                            <a href="{{ route('home') }}" class="rounded-xl px-3 py-2 hover:bg-zinc-900">Home</a>
                            <a href="{{ route('home') }}#about" class="rounded-xl px-3 py-2 hover:bg-zinc-900">About Aeron</a>
                            <a href="{{ route('products.index') }}" class="rounded-xl px-3 py-2 hover:bg-zinc-900">Products</a>
                            <a href="{{ route('categories.index') }}" class="rounded-xl px-3 py-2 hover:bg-zinc-900">Pod Lines</a>
                            @auth
                                <div class="my-1 border-t border-zinc-800"></div>
                                <a href="{{ route('dashboard') }}" class="rounded-xl px-3 py-2 font-semibold text-emerald-400 hover:bg-zinc-900">Stock Manager</a>
                                <a href="{{ route('orders.index') }}" class="rounded-xl px-3 py-2 hover:bg-zinc-900">Orders</a>
                                <a href="{{ route('suppliers.index') }}" class="rounded-xl px-3 py-2 hover:bg-zinc-900">Suppliers</a>
                                <div class="my-1 border-t border-zinc-800"></div>
                                <div class="px-3 py-1 text-xs text-zinc-400">
                                    Signed in as <span class="font-semibold text-white">{{ auth()->user()->name }}</span>
                                    @can('admin') (Admin) @endcan
                                </div>
                                <form method="POST" action="{{ route('logout') }}" class="px-1 pt-1">
                                    @csrf
                                    <button type="submit" class="w-full rounded-xl border border-zinc-700 px-3 py-1.5 text-left text-sm font-medium text-zinc-200 hover:bg-zinc-900">
                                        Sign out
                                    </button>
                                </form>
                            @else
                                <div class="my-1 border-t border-zinc-800"></div>
                                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-xl px-3 py-2 text-zinc-300 hover:bg-zinc-900">Instagram (@aeron.shop)</a>
                                <a href="{{ route('login') }}" class="rounded-xl bg-white px-3 py-2 text-center font-semibold text-black hover:bg-zinc-200">Stock Manager Login</a>
                                <a href="{{ route('register') }}" class="rounded-xl px-3 py-2 text-center font-medium text-zinc-400 hover:bg-zinc-900">Register Staff Account</a>
                            @endauth
                        </div>
                    </div>
                </details>
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (! $fullBleed)
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6">
                <x-flash-message />
            </div>
        @endif
        {{ $slot }}
    </main>

    <footer class="mt-20 border-t border-zinc-800/80 bg-black">
        <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
                <div class="space-y-1">
                    <div class="flex items-center gap-2.5">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-md bg-white text-xs font-black text-black">A</span>
                        <span class="font-bold tracking-[0.2em] text-white" style="font-family: 'Syne', sans-serif;">AERON</span>
                    </div>
                    <p class="text-xs text-zinc-500">Established October 2026 &bull; Dark Minimalism. Bold Flavor.</p>
                </div>

                <div class="flex flex-wrap items-center gap-5 text-sm text-zinc-400">
                    <a href="{{ route('products.index') }}" class="hover:text-white transition">Products</a>
                    <a href="{{ route('categories.index') }}" class="hover:text-white transition">Pod Lines</a>
                    <a href="{{ route('suppliers.index') }}" class="hover:text-white transition">Suppliers</a>
                    <a href="{{ route('orders.index') }}" class="hover:text-white transition">Orders</a>
                    <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer" class="hover:text-white transition">Instagram</a>
                    @guest
                        <a href="{{ route('login') }}" class="font-semibold text-white hover:text-zinc-300 transition">Stock Manager</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="font-semibold text-emerald-400 hover:underline">Stock Manager</a>
                    @endguest
                </div>
            </div>

            <div class="border-t border-zinc-900 pt-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 text-xs text-zinc-600">
                <p>&copy; {{ date('Y') }} Aeron. All rights reserved.</p>
                <p>21+ Adult Use Only. Products contain nicotine, an addictive chemical. Not for sale to minors.</p>
            </div>
        </div>
    </footer>
</body>
</html>
