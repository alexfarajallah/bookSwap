<x-app-layout>
    <x-slot name="title">My Books</x-slot>

    <main class="flex-1 flex flex-col md:flex-row max-w-7xl mx-auto w-full p-4 gap-6">
        <!-- Sidebar -->
        <aside class="w-full md:w-64 flex flex-col gap-6">
            <div class="flex flex-col gap-2">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-200 rounded-lg cursor-pointer transition-colors">
                    <span class="material-symbols-outlined">home</span>
                    <p class="text-sm font-medium">Home Feed</p>
                </a>
                <div class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary/10 text-primary border border-primary/20">
                    <span class="material-symbols-outlined" style="font-variation-settings: 'FILL' 1">book_2</span>
                    <p class="text-sm font-bold">My Books</p>
                </div>
                <a href="{{ route('wishlist.index') }}" class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-200 rounded-lg cursor-pointer transition-colors">
                    <span class="material-symbols-outlined">favorite</span>
                    <p class="text-sm font-medium">Wishlist</p>
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-200 rounded-lg cursor-pointer transition-colors">
                    <span class="material-symbols-outlined">settings</span>
                    <p class="text-sm font-medium">Account</p>
                </a>
            </div>
            <div class="p-4 bg-primary/5 rounded-xl border border-primary/10">
                <p class="text-xs font-bold text-primary uppercase tracking-wider mb-2">Swap Stats</p>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-600">Total Books</span>
                        <span class="text-sm font-bold">{{ $books->total() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-slate-600">Available</span>
                        <span class="text-sm font-bold">{{ $books->where('is_available', true)->count() }}</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Content Area -->
        <div class="flex-1">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">My Library</h1>
                    <p class="text-slate-500 text-sm">Manage your listed books and swap requests</p>
                </div>
                <a href="{{ route('my-books.create') }}" class="flex items-center justify-center rounded-xl h-10 bg-primary text-white gap-2 text-sm font-bold px-4 hover:bg-primary/90 transition-colors">
                    <span class="material-symbols-outlined">add</span>
                    <span>List Book</span>
                </a>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @forelse($books as $book)
                    <div class="flex flex-col bg-white rounded-xl overflow-hidden border border-slate-200 group shadow-sm hover:shadow-md transition-shadow">
                        <a href="{{ route('books.show', $book) }}">
                            <div class="relative w-full aspect-[3/4] bg-slate-200 overflow-hidden">
                                @if($book->cover_image)
                                    <div class="w-full h-full bg-center bg-no-repeat bg-cover transition-transform duration-300 group-hover:scale-105" style="background-image: url('{{ Storage::url($book->cover_image) }}')"></div>
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-primary/10 to-primary/5 transition-transform duration-300 group-hover:scale-105">
                                        <span class="material-symbols-outlined text-primary/40" style="font-size: 64px;">menu_book</span>
                                    </div>
                                @endif
                                <div class="absolute top-2 right-2">
                                    <span class="{{ $book->is_available ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-amber-100 text-amber-700 border-amber-200' }} text-[10px] font-bold px-2 py-1 rounded-full uppercase border">
                                        {{ $book->is_available ? 'Available' : 'Pending' }}
                                    </span>
                                </div>
                            </div>
                        </a>
                        <div class="p-4 flex flex-col flex-1">
                            <h3 class="text-slate-900 text-base font-bold leading-tight line-clamp-1">{{ $book->title }}</h3>
                            <p class="text-slate-500 text-sm mb-4">{{ $book->author->name }}</p>
                            <div class="mt-auto flex items-center justify-between gap-2 border-t border-slate-100 pt-3">
                                <a href="{{ route('my-books.edit', $book) }}" class="flex-1 flex items-center justify-center gap-1 py-1.5 px-3 rounded-lg text-slate-600 hover:bg-slate-100 transition-colors text-xs font-bold">
                                    <span class="material-symbols-outlined text-lg">edit</span>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('my-books.destroy', $book) }}" method="POST" class="flex-1" onsubmit="return confirm('Delete this book?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full flex items-center justify-center gap-1 py-1.5 px-3 rounded-lg text-red-500 hover:bg-red-50 transition-colors text-xs font-bold">
                                        <span class="material-symbols-outlined text-lg">delete</span>
                                        <span>Delete</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse

                <!-- Empty State / Add New Placeholder -->
                <a href="{{ route('my-books.create') }}" class="flex flex-col items-center justify-center border-2 border-dashed border-slate-300 rounded-xl aspect-[3/4.5] p-6 text-center hover:bg-primary/5 hover:border-primary/40 transition-all cursor-pointer group">
                    <div class="w-16 h-16 rounded-full bg-slate-100 flex items-center justify-center mb-4 group-hover:bg-primary group-hover:text-white transition-colors">
                        <span class="material-symbols-outlined text-4xl">add</span>
                    </div>
                    <h3 class="text-slate-900 font-bold">List another book</h3>
                    <p class="text-slate-500 text-sm mt-2">Add more books to your library to increase your swap chances</p>
                </a>
            </div>

            <!-- Bottom Controls -->
            <div class="mt-12 flex flex-col sm:flex-row items-center justify-between border-t border-slate-200 pt-6 gap-4">
                <div class="flex items-center gap-4">
                    <h3 class="text-lg font-bold">Quick Management</h3>
                    <span class="bg-primary/10 text-primary text-xs font-bold px-2 py-0.5 rounded-full">{{ $books->total() }} Books Total</span>
                </div>
            </div>

            <div class="mt-4">{{ $books->links() }}</div>
        </div>
    </main>
</x-app-layout>
