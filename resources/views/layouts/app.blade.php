<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'BookSwap' }} - BookSwap</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
        <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-900">
        <div class="relative flex min-h-screen w-full flex-col overflow-x-hidden">
            <!-- Navigation Bar -->
            <header class="sticky top-0 z-50 w-full border-b border-slate-200 bg-white/80 backdrop-blur-md">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex h-16 items-center justify-between gap-4">
                        <a href="{{ route('home') }}" class="flex items-center gap-2">
                            <div class="flex items-center justify-center size-10 rounded-lg bg-primary text-white">
                                <span class="material-symbols-outlined">auto_stories</span>
                            </div>
                            <h1 class="text-xl font-bold tracking-tight text-primary">BookSwap</h1>
                        </a>
                        <nav class="hidden md:flex items-center gap-8">
                            <a class="text-sm font-semibold hover:text-primary transition-colors {{ request()->routeIs('home') ? 'text-primary' : '' }}" href="{{ route('home') }}">Home</a>
                            <a class="text-sm font-semibold hover:text-primary transition-colors {{ request()->routeIs('books.*') ? 'text-primary' : '' }}" href="{{ route('books.index') }}">Browse</a>
                            @auth
                                <a class="text-sm font-semibold hover:text-primary transition-colors {{ request()->routeIs('dashboard') ? 'text-primary' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                                <a class="text-sm font-semibold hover:text-primary transition-colors {{ request()->routeIs('my-books.*') ? 'text-primary' : '' }}" href="{{ route('my-books.index') }}">My Books</a>
                            @endauth
                        </nav>
                        <div class="flex items-center gap-3">
                            @auth
                                <a href="{{ route('wishlist.index') }}" class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-primary/10 hover:text-primary transition-all">
                                    <span class="material-symbols-outlined">favorite</span>
                                </a>
                                <a href="{{ route('swap-requests.index') }}" class="relative flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 text-slate-600 hover:bg-primary/10 hover:text-primary transition-all">
                                    <span class="material-symbols-outlined">swap_horiz</span>
                                    @if(auth()->user()->receivedSwapRequests()->where('status', 'pending')->count() > 0)
                                        <span class="absolute top-2 right-2 flex h-2 w-2 rounded-full bg-red-500"></span>
                                    @endif
                                </a>
                                <!-- User Dropdown -->
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-slate-100 transition-colors">
                                        <div class="h-8 w-8 overflow-hidden rounded-full border-2 border-primary/20 bg-primary/10 flex items-center justify-center">
                                            @if(auth()->user()->avatar)
                                                <img src="{{ Storage::url(auth()->user()->avatar) }}" alt="Avatar" class="h-full w-full object-cover">
                                            @else
                                                <span class="text-primary text-sm font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                                            @endif
                                        </div>
                                        <span class="hidden sm:block text-sm font-semibold">{{ auth()->user()->name }}</span>
                                        <span class="material-symbols-outlined text-sm">expand_more</span>
                                    </button>
                                    <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 rounded-xl bg-white shadow-xl border border-slate-100 py-2 z-50">
                                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-slate-50"><span class="material-symbols-outlined text-base">person</span> Profile</a>
                                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-slate-50"><span class="material-symbols-outlined text-base">dashboard</span> Dashboard</a>
                                        @if(auth()->user()->isAdmin())
                                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-sm hover:bg-slate-50 text-primary"><span class="material-symbols-outlined text-base">admin_panel_settings</span> Admin</a>
                                        @endif
                                        <hr class="my-1 border-slate-100">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="flex items-center gap-2 w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                                <span class="material-symbols-outlined text-base">logout</span> Log Out
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @else
                                <a href="{{ route('login') }}" class="hidden sm:flex h-10 items-center justify-center rounded-lg px-4 text-sm font-bold text-slate-700 hover:bg-slate-200 transition-colors">Login</a>
                                <a href="{{ route('register') }}" class="flex h-10 items-center justify-center rounded-lg bg-primary px-5 text-sm font-bold text-white shadow-lg shadow-primary/20 hover:bg-primary/90 transition-all">Register</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1">
                @if(session('success'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">check_circle</span> {{ session('success') }}
                        </div>
                    </div>
                @endif
                @if(session('error'))
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm font-medium flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">error</span> {{ session('error') }}
                        </div>
                    </div>
                @endif
                {{ $slot }}
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-slate-100 py-12 mt-12">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-6">
                        <div class="flex items-center gap-2">
                            <div class="flex items-center justify-center size-8 rounded bg-primary text-white">
                                <span class="material-symbols-outlined text-sm">auto_stories</span>
                            </div>
                            <span class="text-lg font-bold text-primary">BookSwap</span>
                        </div>
                        <p class="text-xs text-slate-400">&copy; {{ date('Y') }} BookSwap. Made with ❤️ by Students for Students.</p>
                        <div class="flex gap-6 text-sm text-slate-500">
                            <a class="hover:text-primary" href="#">Privacy</a>
                            <a class="hover:text-primary" href="#">Terms</a>
                            <a class="hover:text-primary" href="#">Support</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
