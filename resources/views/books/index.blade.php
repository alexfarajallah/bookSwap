<x-app-layout>
    <x-slot name="title">Browse Books</x-slot>

    <div class="max-w-7xl mx-auto flex flex-col lg:flex-row gap-6 p-4 md:p-10">
        <!-- Sidebar Filters -->
        <aside class="w-full shrink-0 lg:w-64">
            <form action="{{ route('books.index') }}" method="GET" class="sticky top-24 flex flex-col gap-6 rounded-2xl bg-white p-6 shadow-sm border border-slate-200">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Filters</h3>
                    <p class="text-xs text-slate-500">Refine your book search</p>
                </div>
                @if(request('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                @endif
                <div class="space-y-4">
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Genre</label>
                        <select name="genre" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm focus:border-primary focus:ring-primary">
                            <option value="">All Genres</option>
                            @foreach($genres as $genre)
                                <option value="{{ $genre->id }}" {{ request('genre') == $genre->id ? 'selected' : '' }}>{{ $genre->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Condition</label>
                        <select name="condition" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm focus:border-primary focus:ring-primary">
                            <option value="">Any Condition</option>
                            @foreach(['New', 'Like New', 'Good', 'Fair'] as $cond)
                                <option value="{{ $cond }}" {{ request('condition') == $cond ? 'selected' : '' }}>{{ $cond }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="available" value="1" {{ request('available') ? 'checked' : '' }} class="rounded border-slate-300 text-primary focus:ring-primary">
                            <span class="text-sm">Available only</span>
                        </label>
                    </div>
                    <div class="space-y-2">
                        <label class="text-xs font-bold uppercase tracking-wider text-slate-400">Sort By</label>
                        <select name="sort" class="w-full rounded-xl border-slate-200 bg-slate-50 text-sm focus:border-primary focus:ring-primary">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest Arrivals</option>
                            <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>Oldest</option>
                            <option value="title_asc" {{ request('sort') == 'title_asc' ? 'selected' : '' }}>Title: A-Z</option>
                            <option value="title_desc" {{ request('sort') == 'title_desc' ? 'selected' : '' }}>Title: Z-A</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full rounded-xl bg-primary py-3 text-sm font-bold text-white shadow-lg shadow-primary/30 transition-all hover:bg-primary/90 active:scale-95">Apply Filters</button>
                <a href="{{ route('books.index') }}" class="w-full text-center text-xs font-medium text-slate-500 hover:text-primary">Clear all filters</a>
            </form>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 space-y-6">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-3xl font-black tracking-tight text-slate-900">Browse Books</h1>
                    <p class="text-slate-500">Discover {{ $books->total() }} books ready for swap</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @forelse($books as $book)
                    <a href="{{ route('books.show', $book) }}" class="group relative flex flex-col overflow-hidden rounded-2xl bg-white shadow-sm border border-slate-100 hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
                        <div class="relative aspect-[3/4] overflow-hidden bg-slate-200">
                            @if($book->cover_image)
                                <img alt="{{ $book->title }}" class="h-full w-full object-cover transition-transform group-hover:scale-110" src="{{ Storage::url($book->cover_image) }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-primary/5">
                                    <span class="material-symbols-outlined text-primary/40" style="font-size: 64px;">menu_book</span>
                                </div>
                            @endif
                            <div class="absolute top-3 left-3 flex gap-1">
                                <span class="rounded-full {{ $book->is_available ? 'bg-white/90 text-primary' : 'bg-slate-900/80 text-slate-100' }} px-3 py-1 text-[10px] font-bold uppercase tracking-wider backdrop-blur">
                                    {{ $book->is_available ? 'Available' : 'Pending' }}
                                </span>
                            </div>
                            @auth
                                <form action="{{ route('wishlist.toggle', $book) }}" method="POST" class="absolute top-3 right-3" onclick="event.stopPropagation();">
                                    @csrf
                                    <button type="submit" class="flex h-10 w-10 items-center justify-center rounded-full {{ auth()->user()->wishlistedBooks->contains($book->id) ? 'bg-primary text-white' : 'bg-white/90 text-slate-400 hover:text-red-500' }} transition-colors backdrop-blur">
                                        <span class="material-symbols-outlined">favorite</span>
                                    </button>
                                </form>
                            @endauth
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="mb-1 flex items-center justify-between">
                                <span class="text-[10px] font-bold uppercase tracking-widest text-slate-400">{{ $book->genres->first()?->name ?? 'General' }}</span>
                            </div>
                            <h3 class="mb-1 text-lg font-bold text-slate-900 line-clamp-1">{{ $book->title }}</h3>
                            <p class="mb-4 text-sm text-slate-500">{{ $book->author->name }}</p>
                            <div class="mt-auto flex items-center justify-between border-t border-slate-50 pt-4">
                                <div class="flex items-center gap-1.5 text-xs font-medium text-slate-600">
                                    <span class="material-symbols-outlined text-base text-primary">verified</span>
                                    <span>{{ $book->condition }}</span>
                                </div>
                                @if($book->is_available)
                                    <span class="rounded-lg bg-primary/10 px-3 py-1.5 text-xs font-bold text-primary group-hover:bg-primary group-hover:text-white transition-colors">Request Swap</span>
                                @else
                                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-400">In Transaction</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-16">
                        <span class="material-symbols-outlined text-slate-300" style="font-size: 64px;">search_off</span>
                        <p class="text-slate-500 mt-4 text-lg font-medium">No books found matching your criteria.</p>
                        <a href="{{ route('books.index') }}" class="inline-block mt-4 text-primary font-bold hover:underline">Clear filters</a>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="pt-8">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
