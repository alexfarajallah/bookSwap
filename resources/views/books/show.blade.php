<x-app-layout>
    <x-slot name="title">{{ $book->title }}</x-slot>

    <div class="max-w-5xl mx-auto py-6 px-4 md:py-10 md:px-10">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-12">
            <!-- Left Column: Book Image -->
            <div class="md:col-span-5 flex flex-col gap-6">
                <div class="aspect-[3/4] w-full rounded-xl overflow-hidden shadow-2xl bg-slate-200">
                    @if($book->cover_image)
                        <img alt="{{ $book->title }}" class="w-full h-full object-cover" src="{{ Storage::url($book->cover_image) }}">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-primary/5">
                            <span class="material-symbols-outlined text-primary/40" style="font-size: 80px;">menu_book</span>
                        </div>
                    @endif
                </div>
                <div class="flex flex-wrap gap-2">
                    <span class="px-3 py-1 rounded-full {{ $book->is_available ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }} text-sm font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">{{ $book->is_available ? 'check_circle' : 'pending' }}</span>
                        {{ $book->is_available ? 'Available Now' : 'Unavailable' }}
                    </span>
                    <span class="px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-semibold flex items-center gap-1">
                        <span class="material-symbols-outlined text-sm">verified_user</span>
                        {{ $book->condition }} Condition
                    </span>
                </div>
            </div>

            <!-- Right Column: Details -->
            <div class="md:col-span-7 flex flex-col">
                <nav class="flex text-sm text-slate-500 mb-4 gap-2 items-center">
                    <a href="{{ route('home') }}" class="hover:text-primary">Home</a>
                    <span class="material-symbols-outlined text-xs">chevron_right</span>
                    <a href="{{ route('books.index') }}" class="hover:text-primary">Books</a>
                    <span class="material-symbols-outlined text-xs">chevron_right</span>
                    <span class="text-primary font-medium">{{ $book->title }}</span>
                </nav>

                <h1 class="text-4xl md:text-5xl font-black leading-tight tracking-tight mb-2">{{ $book->title }}</h1>
                <p class="text-primary text-xl font-semibold mb-6">{{ $book->author->name }}</p>

                <div class="flex flex-wrap gap-3 mb-8">
                    @foreach($book->genres as $genre)
                        <span class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm font-medium">{{ $genre->name }}</span>
                    @endforeach
                </div>

                <div class="space-y-6">
                    @if($book->description)
                        <div>
                            <h3 class="text-lg font-bold mb-2">Description</h3>
                            <p class="text-slate-600 leading-relaxed">{{ $book->description }}</p>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4 border-y border-slate-200 py-6">
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-bold mb-1">Condition</p>
                            <p class="text-slate-900 font-medium">{{ $book->condition }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-bold mb-1">Language</p>
                            <p class="text-slate-900 font-medium">{{ $book->language }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-bold mb-1">ISBN</p>
                            <p class="text-slate-900 font-medium">{{ $book->isbn ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-wider text-slate-500 font-bold mb-1">Listed On</p>
                            <p class="text-slate-900 font-medium">{{ $book->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>

                    <!-- Owner Info Card -->
                    <div class="flex items-center justify-between p-4 rounded-xl bg-slate-50 border border-slate-200">
                        <div class="flex items-center gap-4">
                            <div class="h-12 w-12 rounded-full overflow-hidden bg-primary/20 flex items-center justify-center">
                                <span class="text-primary font-bold text-lg">{{ substr($book->owner->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Owner</p>
                                <p class="text-slate-900 font-bold">{{ $book->owner->name }}</p>
                                <p class="text-xs text-slate-500">{{ $book->city ?? 'Location not set' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    @auth
                        @if($book->owner_user_id !== auth()->id())
                            <div class="flex flex-col sm:flex-row gap-4 pt-4">
                                @if($book->is_available)
                                    <form action="{{ route('swap-requests.store') }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="requested_book_id" value="{{ $book->id }}">
                                        <button type="submit" class="w-full bg-primary hover:bg-primary/90 text-white font-bold py-4 px-6 rounded-xl flex items-center justify-center gap-2 transition-all shadow-lg shadow-primary/25">
                                            <span class="material-symbols-outlined">swap_horizontal_circle</span> Request Swap
                                        </button>
                                    </form>
                                @endif
                                <form action="{{ route('wishlist.toggle', $book) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full bg-slate-200 hover:bg-slate-300 text-slate-900 font-bold py-4 px-6 rounded-xl flex items-center justify-center gap-2 transition-all">
                                        <span class="material-symbols-outlined">favorite</span>
                                        {{ auth()->user()->wishlistedBooks->contains($book->id) ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                                    </button>
                                </form>
                            </div>
                        @endif
                    @else
                        <div class="pt-4">
                            <a href="{{ route('login') }}" class="flex items-center justify-center bg-primary hover:bg-primary/90 text-white font-bold py-4 px-6 rounded-xl gap-2 transition-all shadow-lg shadow-primary/25">
                                <span class="material-symbols-outlined">login</span> Login to Request a Swap
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Related Books -->
        @if($relatedBooks->count() > 0)
            <div class="mt-16">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-2xl font-bold">Similar Books</h3>
                    <a href="{{ route('books.index') }}" class="text-primary font-bold flex items-center gap-1">See all <span class="material-symbols-outlined text-sm">arrow_forward</span></a>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($relatedBooks as $related)
                        <a href="{{ route('books.show', $related) }}" class="group cursor-pointer">
                            <div class="aspect-[2/3] rounded-lg overflow-hidden mb-3 bg-slate-200">
                                @if($related->cover_image)
                                    <img alt="{{ $related->title }}" class="w-full h-full object-cover transition-transform group-hover:scale-105" src="{{ Storage::url($related->cover_image) }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-primary/5">
                                        <span class="material-symbols-outlined text-primary/30" style="font-size: 48px;">menu_book</span>
                                    </div>
                                @endif
                            </div>
                            <h4 class="font-bold text-slate-900 truncate">{{ $related->title }}</h4>
                            <p class="text-slate-500 text-sm">{{ $related->author->name }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
