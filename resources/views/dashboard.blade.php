<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="flex min-h-[calc(100vh-65px)]">
        <!-- Sidebar Navigation -->
        <aside class="w-64 border-r border-slate-200 bg-white flex flex-col fixed h-[calc(100vh-65px)] overflow-y-auto hidden lg:flex">
            <div class="px-4 py-4">
                <div class="flex items-center gap-3 p-3 rounded-xl bg-primary/10 border border-primary/20">
                    <div class="size-10 rounded-full bg-primary/20 flex items-center justify-center">
                        <span class="text-primary font-bold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    <div class="flex flex-col">
                        <h2 class="text-sm font-semibold text-slate-900">{{ auth()->user()->name }}</h2>
                        <p class="text-xs text-slate-500">{{ auth()->user()->role === 'admin' ? 'Admin' : 'Member' }}</p>
                    </div>
                </div>
            </div>
            <nav class="flex-1 px-4 py-6 space-y-1">
                <a class="flex items-center gap-3 px-3 py-2 rounded-xl bg-primary text-white" href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined text-[20px]">dashboard</span>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors" href="{{ route('my-books.index') }}">
                    <span class="material-symbols-outlined text-[20px]">auto_stories</span>
                    <span class="text-sm font-medium">My Bookshelf</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors" href="{{ route('swap-requests.index') }}">
                    <span class="material-symbols-outlined text-[20px]">sync_alt</span>
                    <span class="text-sm font-medium">Active Swaps</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors" href="{{ route('wishlist.index') }}">
                    <span class="material-symbols-outlined text-[20px]">favorite</span>
                    <span class="text-sm font-medium">Wishlist</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-xl text-slate-600 hover:bg-slate-100 transition-colors" href="{{ route('profile.edit') }}">
                    <span class="material-symbols-outlined text-[20px]">settings</span>
                    <span class="text-sm font-medium">Settings</span>
                </a>
            </nav>
            <div class="p-4 border-t border-slate-200">
                <a href="{{ route('my-books.create') }}" class="w-full bg-primary text-white py-2.5 rounded-xl text-sm font-bold shadow-sm shadow-primary/20 flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">add</span>
                    List a New Book
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-64 p-8">
            <header class="mb-8">
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Welcome back, {{ auth()->user()->name }}!</h1>
                <p class="text-slate-500 mt-1">You have {{ $stats['active_swaps'] }} active swaps in progress today.</p>
            </header>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-slate-500">Books Listed</span>
                        <div class="size-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">import_export</span>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-slate-900">{{ $stats['total_books'] }}</p>
                    <div class="mt-2 text-xs font-medium text-emerald-500 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">trending_up</span>
                        Active listings
                    </div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-slate-500">Wishlist Items</span>
                        <div class="size-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">favorite</span>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-slate-900">{{ $stats['wishlist_count'] }}</p>
                    <div class="mt-2 text-xs font-medium text-slate-500">Books saved for later</div>
                </div>
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm font-medium text-slate-500">Completed Swaps</span>
                        <div class="size-8 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
                        </div>
                    </div>
                    <p class="text-3xl font-bold text-slate-900">{{ $stats['completed_swaps'] }}</p>
                    <div class="mt-2 text-xs font-medium text-emerald-500 flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px]">trending_up</span>
                        Successful trades
                    </div>
                </div>
            </div>

            <!-- Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Active Swaps Table -->
                <div class="lg:col-span-2">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-slate-900">Active Swaps</h2>
                        <a class="text-primary text-sm font-semibold hover:underline" href="{{ route('swap-requests.index') }}">View all</a>
                    </div>
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Book Title</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Partner</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($recentSwaps as $swap)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="size-10 rounded bg-slate-100 overflow-hidden flex-shrink-0">
                                                    @if($swap->requestedBook->cover_image)
                                                        <img class="w-full h-full object-cover" src="{{ Storage::url($swap->requestedBook->cover_image) }}" alt="{{ $swap->requestedBook->title }}">
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center bg-primary/10">
                                                            <span class="material-symbols-outlined text-primary text-sm">menu_book</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <span class="text-sm font-semibold text-slate-900">{{ $swap->requestedBook->title }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                {{ $swap->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                                {{ $swap->status === 'accepted' || $swap->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                                {{ $swap->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}
                                                {{ $swap->status === 'cancelled' ? 'bg-slate-100 text-slate-600' : '' }}">
                                                {{ ucfirst($swap->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-600">
                                            {{ $swap->requester_user_id === auth()->id() ? $swap->owner->name : $swap->requester->name }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            @if($swap->status === 'pending' && $swap->owner_user_id === auth()->id())
                                                <form action="{{ route('swap-requests.accept', $swap) }}" method="POST" class="inline">
                                                    @csrf @method('PATCH')
                                                    <button class="bg-primary text-white text-xs font-bold px-3 py-1.5 rounded-lg">Approve</button>
                                                </form>
                                            @elseif($swap->status === 'completed')
                                                <a href="{{ route('swap-requests.completed', $swap) }}" class="text-primary text-xs font-bold hover:underline">View Details</a>
                                            @else
                                                <span class="text-slate-400 text-xs font-bold">{{ ucfirst($swap->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-slate-400">No active swaps yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Recently Added / Trending -->
                <div class="lg:col-span-1">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-slate-900">My Recent Books</h2>
                    </div>
                    <div class="space-y-4">
                        @forelse($recentBooks as $book)
                            <a href="{{ route('books.show', $book) }}" class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex gap-4 hover:shadow-md transition-shadow">
                                <div class="w-16 h-20 rounded bg-slate-100 overflow-hidden flex-shrink-0">
                                    @if($book->cover_image)
                                        <img class="w-full h-full object-cover" src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-primary/10">
                                            <span class="material-symbols-outlined text-primary text-sm">menu_book</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col justify-between py-1">
                                    <div>
                                        <h3 class="text-sm font-bold text-slate-900 leading-tight">{{ $book->title }}</h3>
                                        <p class="text-xs text-slate-500">{{ $book->author->name }}</p>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <span class="material-symbols-outlined text-[14px] text-primary">{{ $book->is_available ? 'check_circle' : 'pending' }}</span>
                                        <span class="text-[10px] font-medium text-slate-500">{{ $book->is_available ? 'Available' : 'In Transaction' }}</span>
                                    </div>
                                </div>
                                <div class="ml-auto flex items-center justify-center size-8 rounded-full hover:bg-slate-100 text-primary">
                                    <span class="material-symbols-outlined text-[20px]">swap_horiz</span>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-8 text-slate-400">
                                <p>No books listed yet.</p>
                            </div>
                        @endforelse
                        <a href="{{ route('books.index') }}" class="w-full py-3 rounded-2xl border-2 border-dashed border-slate-200 text-slate-400 font-semibold text-sm hover:border-primary hover:text-primary transition-all block text-center">
                            Browse More Books
                        </a>
                    </div>
                </div>
            </div>

            <!-- Promotion / Community Section -->
            <div class="mt-10 bg-primary rounded-3xl p-8 relative overflow-hidden">
                <div class="relative z-10 max-w-lg">
                    <h2 class="text-white text-2xl font-black mb-2">Invite friends and earn Points</h2>
                    <p class="text-white/80 mb-6">Earn 50 swap points for every friend who lists their first book. Points can be used for premium shipping labels.</p>
                    <a href="{{ route('books.index') }}" class="bg-white text-primary px-6 py-3 rounded-xl font-bold text-sm hover:bg-slate-100 transition-colors inline-block">Browse Books</a>
                </div>
                <div class="absolute right-0 top-0 h-full w-1/3 opacity-20 pointer-events-none flex items-center justify-center">
                    <span class="material-symbols-outlined text-[180px] text-white rotate-12">group</span>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
