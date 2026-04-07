<x-app-layout>
    <x-slot name="title">Home</x-slot>

    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 md:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="flex flex-col gap-8">
                <div class="space-y-4">
                    <span class="inline-block px-3 py-1 text-xs font-bold tracking-wider text-primary uppercase bg-primary/10 rounded-full">Community Marketplace</span>
                    <h1 class="text-5xl md:text-6xl font-black leading-tight tracking-tight text-slate-900">
                        Swap Your Books <span class="text-primary">Today.</span>
                    </h1>
                    <p class="text-lg text-slate-600 max-w-lg">
                        Join thousands of students and readers. Give your old books a new home and discover your next favorite read without spending a dime.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    @auth
                        <a href="{{ route('my-books.create') }}" class="flex h-14 items-center justify-center rounded-xl bg-primary px-8 text-base font-bold text-white shadow-xl shadow-primary/30 hover:scale-[1.02] transition-transform">
                            List a Book
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="flex h-14 items-center justify-center rounded-xl bg-primary px-8 text-base font-bold text-white shadow-xl shadow-primary/30 hover:scale-[1.02] transition-transform">
                            Get Started Free
                        </a>
                    @endauth
                    <a href="{{ route('books.index') }}" class="flex h-14 items-center justify-center rounded-xl bg-slate-200 px-8 text-base font-bold transition-colors hover:bg-slate-300">
                        Browse Books
                    </a>
                </div>
            </div>
            <div class="relative">
                <div class="aspect-[4/3] rounded-3xl bg-gradient-to-br from-primary/20 to-primary/5 overflow-hidden shadow-2xl flex items-center justify-center">
                    <div class="text-center p-8">
                        <span class="material-symbols-outlined text-primary" style="font-size: 80px;">auto_stories</span>
                        <p class="text-primary font-bold text-xl mt-4">Share. Discover. Read.</p>
                    </div>
                </div>
                <div class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl shadow-xl flex items-center gap-4 border border-slate-100">
                    <div class="flex -space-x-3">
                        <div class="size-10 rounded-full border-2 border-white bg-slate-300"></div>
                        <div class="size-10 rounded-full border-2 border-white bg-slate-400"></div>
                        <div class="size-10 rounded-full border-2 border-white bg-primary flex items-center justify-center text-[10px] text-white font-bold">+{{ \App\Models\User::count() }}</div>
                    </div>
                    <p class="text-sm font-semibold">Active Swappers</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Search Bar Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
        <form action="{{ route('books.index') }}" method="GET" class="w-full max-w-4xl mx-auto bg-white p-2 rounded-2xl shadow-xl border border-slate-100">
            <div class="flex flex-col md:flex-row gap-2">
                <div class="flex-1 relative flex items-center">
                    <span class="material-symbols-outlined absolute left-4 text-slate-400">search</span>
                    <input name="search" class="w-full h-12 pl-12 pr-4 bg-transparent border-none focus:ring-0 text-slate-900 placeholder:text-slate-400" placeholder="Search by title, author, or ISBN..." type="text">
                </div>
                <div class="h-10 w-px bg-slate-200 hidden md:block self-center"></div>
                <select name="genre" class="h-12 bg-transparent border-none focus:ring-0 text-slate-600 text-sm font-medium px-4">
                    <option value="">All Categories</option>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="h-12 px-8 bg-primary text-white font-bold rounded-xl hover:bg-primary/90 transition-colors">Search</button>
            </div>
        </form>
    </section>

    <!-- Featured Books Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h2 class="text-3xl font-black tracking-tight">Featured Listings</h2>
                <p class="text-slate-500 mt-1">Recently added books ready for swapping</p>
            </div>
            <a class="text-primary font-bold flex items-center gap-1 hover:underline" href="{{ route('books.index') }}">
                View All <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($featuredBooks as $book)
                <a href="{{ route('books.show', $book) }}" class="group bg-white rounded-2xl overflow-hidden border border-slate-100 transition-all hover:shadow-xl hover:-translate-y-1 duration-300">
                    <div class="relative aspect-[3/4] overflow-hidden bg-slate-200">
                        @if($book->cover_image)
                            <img alt="{{ $book->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" src="{{ Storage::url($book->cover_image) }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-primary/5">
                                <span class="material-symbols-outlined text-primary/40" style="font-size: 64px;">menu_book</span>
                            </div>
                        @endif
                        <div class="absolute top-3 right-3 flex flex-col gap-2">
                            <span class="px-2 py-1 {{ $book->is_available ? 'bg-green-500' : 'bg-amber-500' }} text-white text-[10px] font-bold rounded uppercase">
                                {{ $book->is_available ? 'Available' : 'Pending' }}
                            </span>
                        </div>
                    </div>
                    <div class="p-5">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-bold text-slate-900 line-clamp-1">{{ $book->title }}</h3>
                            <span class="text-xs font-medium text-slate-500 bg-slate-100 px-2 py-1 rounded whitespace-nowrap ml-2">{{ $book->condition }}</span>
                        </div>
                        <p class="text-sm text-slate-500 mb-4">By {{ $book->author->name }}</p>
                        <div class="flex items-center justify-between pt-4 border-t border-slate-50">
                            <div class="flex items-center gap-2">
                                <div class="size-6 rounded-full bg-primary/20 flex items-center justify-center">
                                    <span class="material-symbols-outlined text-primary text-[14px]">person</span>
                                </div>
                                <span class="text-xs font-semibold">{{ $book->owner->name }}</span>
                            </div>
                            <div class="p-2 bg-primary/10 text-primary rounded-lg group-hover:bg-primary group-hover:text-white transition-colors">
                                <span class="material-symbols-outlined text-[18px]">swap_horiz</span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
</x-app-layout>
