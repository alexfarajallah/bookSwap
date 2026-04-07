<x-app-layout>
    <x-slot name="title">My Wishlist</x-slot>

    <main class="flex flex-1 flex-col md:flex-row max-w-7xl mx-auto w-full">
        <!-- Sidebar -->
        <aside class="w-full md:w-64 flex flex-col gap-4 p-6 border-r border-slate-200 bg-white/50">
            <div class="flex items-center gap-3 mb-4">
                <div class="size-12 rounded-full bg-primary/10 flex items-center justify-center border-2 border-primary">
                    <span class="text-primary font-bold text-lg">{{ substr(auth()->user()->name, 0, 1) }}</span>
                </div>
                <div class="flex flex-col">
                    <h3 class="text-slate-900 text-base font-bold">{{ auth()->user()->name }}</h3>
                    <p class="text-slate-500 text-xs font-medium">Top Swapper</p>
                </div>
            </div>
            <div class="flex flex-col gap-1">
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-primary/10 hover:text-primary transition-all" href="{{ route('home') }}">
                    <span class="material-symbols-outlined">home</span>
                    <span class="text-sm font-semibold">Home</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg bg-primary text-white shadow-md shadow-primary/20" href="{{ route('wishlist.index') }}">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1">favorite</span>
                    <span class="text-sm font-semibold">Wishlist</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-primary/10 hover:text-primary transition-all" href="{{ route('swap-requests.index') }}">
                    <span class="material-symbols-outlined">swap_horiz</span>
                    <span class="text-sm font-semibold">Swaps</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-slate-600 hover:bg-primary/10 hover:text-primary transition-all" href="{{ route('profile.edit') }}">
                    <span class="material-symbols-outlined">settings</span>
                    <span class="text-sm font-semibold">Settings</span>
                </a>
            </div>
            <div class="mt-8 pt-6 border-t border-slate-200">
                <p class="text-[10px] uppercase tracking-wider font-bold text-slate-400 mb-3 px-3">Stats</p>
                <div class="space-y-3 px-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs text-slate-500">Books Found</span>
                        <span class="text-xs font-bold text-primary">{{ $books->total() }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 p-4 md:p-8 gap-8 overflow-y-auto">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div class="max-w-xl">
                    <h1 class="text-slate-900 text-4xl font-black leading-tight tracking-[-0.033em]">My Wishlist</h1>
                    <p class="text-slate-500 text-base mt-2">Books you've saved for later. We'll alert you when they become available for swap.</p>
                </div>
                <a href="{{ route('books.index') }}" class="bg-primary hover:bg-primary/90 text-white px-6 py-3 rounded-lg font-bold text-sm flex items-center justify-center gap-2 shadow-lg shadow-primary/25 transition-all">
                    <span class="material-symbols-outlined">add</span>
                    Browse Books
                </a>
            </div>

            <!-- Wishlist Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($books as $book)
                    <div class="flex flex-col bg-white rounded-xl overflow-hidden border border-slate-200 group hover:shadow-xl transition-all">
                        <a href="{{ route('books.show', $book) }}">
                            <div class="relative w-full aspect-[3/4] bg-slate-200 overflow-hidden">
                                @if($book->cover_image)
                                    <div class="absolute inset-0 bg-center bg-cover transition-transform duration-500 group-hover:scale-105" style="background-image: url('{{ Storage::url($book->cover_image) }}')"></div>
                                @else
                                    <div class="absolute inset-0 flex items-center justify-center bg-gradient-to-br from-primary/10 to-primary/5 transition-transform duration-500 group-hover:scale-105">
                                        <span class="material-symbols-outlined text-primary/40" style="font-size: 64px;">menu_book</span>
                                    </div>
                                @endif
                                <div class="absolute top-3 right-3">
                                    <form action="{{ route('wishlist.toggle', $book) }}" method="POST" onclick="event.stopPropagation();">
                                        @csrf
                                        <button type="submit" class="bg-white/90 p-2 rounded-full text-red-500 shadow-sm hover:scale-110 transition-transform">
                                            <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1">favorite</span>
                                        </button>
                                    </form>
                                </div>
                                @if($book->genres->first())
                                    <div class="absolute bottom-3 left-3 flex gap-2">
                                        <span class="bg-primary/90 text-white text-[10px] font-bold px-2 py-1 rounded backdrop-blur-md">{{ $book->genres->first()->name }}</span>
                                    </div>
                                @endif
                            </div>
                        </a>
                        <div class="p-4">
                            <h3 class="text-slate-900 text-lg font-bold truncate">{{ $book->title }}</h3>
                            <p class="text-slate-500 text-sm font-medium">{{ $book->author->name }}</p>
                            <div class="mt-4 flex flex-col gap-3">
                                <div class="flex items-center justify-between text-[10px] text-slate-400">
                                    <span>Added {{ $book->pivot->created_at ? $book->pivot->created_at->diffForHumans() : 'recently' }}</span>
                                    @if($book->is_available)
                                        <span class="flex items-center gap-1"><span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Available</span>
                                    @else
                                        <span class="text-amber-500 font-medium italic">Unavailable</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse

                <!-- Add Another placeholder -->
                <a href="{{ route('books.index') }}" class="flex flex-col items-center justify-center bg-slate-100/50 rounded-xl border-2 border-dashed border-slate-300 p-8 text-center group cursor-pointer hover:border-primary transition-all aspect-[3/4]">
                    <div class="w-12 h-12 rounded-full bg-primary/10 text-primary flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                        <span class="material-symbols-outlined text-3xl">add</span>
                    </div>
                    <p class="text-slate-900 font-bold">Add Another</p>
                    <p class="text-slate-500 text-xs mt-1">Keep track of your reading list</p>
                </a>
            </div>

            <!-- Notification Banner -->
            <div class="mt-12 p-6 bg-primary/5 rounded-xl border border-primary/20 flex flex-col md:flex-row items-center gap-6">
                <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center text-white shrink-0">
                    <span class="material-symbols-outlined text-3xl">mark_email_unread</span>
                </div>
                <div class="flex-1 text-center md:text-left">
                    <h4 class="text-lg font-bold text-slate-900">Never miss a book you love</h4>
                    <p class="text-slate-500 text-sm">We'll send you an instant notification as soon as one of your wishlist books is added to the local inventory.</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="bg-white text-slate-900 border border-slate-200 px-6 py-2 rounded-lg font-bold text-sm hover:bg-slate-50 transition-all">
                    Configure Alerts
                </a>
            </div>

            <div class="mt-4">{{ $books->links() }}</div>
        </div>
    </main>
</x-app-layout>
