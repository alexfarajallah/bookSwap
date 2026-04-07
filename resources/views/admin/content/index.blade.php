<x-app-layout>
    <x-slot name="title">Data Management</x-slot>

    <div class="flex min-h-[calc(100vh-65px)]">
        <!-- Sidebar Navigation -->
        <aside class="w-64 border-r border-slate-200 bg-white hidden md:flex flex-col fixed h-[calc(100vh-65px)]">
            <div class="p-6 flex items-center gap-3">
                <div class="bg-primary rounded-lg p-1.5 text-white">
                    <span class="material-symbols-outlined block">auto_stories</span>
                </div>
                <h1 class="text-xl font-bold tracking-tight">BookSwap</h1>
            </div>
            <nav class="flex-1 px-4 space-y-1">
                <a class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined text-xl">dashboard</span>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 bg-primary/10 text-primary rounded-lg transition-colors" href="{{ route('admin.content.index') }}">
                    <span class="material-symbols-outlined text-xl">database</span>
                    <span class="font-medium text-sm">Data Management</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" href="{{ route('admin.users.index') }}">
                    <span class="material-symbols-outlined text-xl">group</span>
                    <span class="font-medium text-sm">Users</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" href="{{ route('swap-requests.index') }}">
                    <span class="material-symbols-outlined text-xl">swap_horiz</span>
                    <span class="font-medium text-sm">Swaps</span>
                </a>
                <div class="pt-4 pb-2 px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">System</div>
                <a class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" href="{{ route('profile.edit') }}">
                    <span class="material-symbols-outlined text-xl">settings</span>
                    <span class="font-medium text-sm">Settings</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition-colors" href="#">
                    <span class="material-symbols-outlined text-xl">bar_chart</span>
                    <span class="font-medium text-sm">Reports</span>
                </a>
            </nav>
            <div class="p-4 border-t border-slate-200">
                <div class="flex items-center gap-3 p-2">
                    <div class="w-10 h-10 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold text-sm">{{ substr(auth()->user()->name, 0, 2) }}</div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 truncate">Super Admin</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content Area -->
        <main class="flex-1 flex flex-col md:ml-64">
            <!-- Top Navigation Bar -->
            <header class="h-16 border-b border-slate-200 bg-white flex items-center justify-between px-8 sticky top-[65px] z-10">
                <div class="flex-1 max-w-xl">
                    <div class="relative group">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-primary transition-colors">search</span>
                        <input class="w-full bg-slate-100 border-none rounded-xl pl-10 pr-4 py-2 text-sm focus:ring-2 focus:ring-primary/20 transition-all" placeholder="Search data points, ISBNs, or authors..." type="text"/>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-slate-100 relative">
                        <span class="material-symbols-outlined text-slate-600">notifications</span>
                        <span class="absolute top-2.5 right-2.5 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <button class="w-10 h-10 flex items-center justify-center rounded-lg hover:bg-slate-100">
                        <span class="material-symbols-outlined text-slate-600">help</span>
                    </button>
                </div>
            </header>

            <!-- Main Scrollable Content -->
            <div class="flex-1 overflow-y-auto p-8">
                <div class="mb-8">
                    <h2 class="text-3xl font-black tracking-tight mb-2">Platform Data Management</h2>
                    <p class="text-slate-500">Maintain the central catalog and taxonomies for the BookSwap ecosystem.</p>
                </div>

                <!-- Tabs -->
                <div class="flex border-b border-slate-200 mb-6">
                    <button class="px-6 py-3 text-sm font-bold border-b-2 border-primary text-primary flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">book</span>
                        Books
                    </button>
                    <button class="px-6 py-3 text-sm font-medium border-b-2 border-transparent text-slate-500 hover:text-slate-700 flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">person</span>
                        Authors
                    </button>
                    <button class="px-6 py-3 text-sm font-medium border-b-2 border-transparent text-slate-500 hover:text-slate-700 flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg">category</span>
                        Genres
                    </button>
                </div>

                <!-- Action Bar -->
                <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                    <div class="flex items-center gap-2">
                        <button class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-semibold hover:bg-slate-50 transition-colors">
                            <span class="material-symbols-outlined text-lg">filter_list</span>
                            Filter
                        </button>
                        <button class="flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-lg text-sm font-semibold hover:bg-slate-50 transition-colors">
                            <span class="material-symbols-outlined text-lg">download</span>
                            Export
                        </button>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Book Info</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">ISBN</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Condition</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-wider text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach(\App\Models\Book::with(['owner', 'author', 'genres'])->latest()->get() as $book)
                                    <tr class="hover:bg-slate-50/50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-4">
                                                <div class="w-10 h-14 bg-slate-200 rounded-md overflow-hidden flex-shrink-0">
                                                    @if($book->cover_image)
                                                        <img alt="Book Cover" class="w-full h-full object-cover" src="{{ Storage::url($book->cover_image) }}"/>
                                                    @else
                                                        <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                            <span class="material-symbols-outlined">image</span>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="font-bold text-sm leading-tight">{{ $book->title }}</p>
                                                    <p class="text-xs text-slate-500 mt-0.5">{{ $book->author->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm font-mono text-slate-600">{{ $book->isbn ?? '—' }}</td>
                                        <td class="px-6 py-4">
                                            @foreach($book->genres->take(1) as $genre)
                                                <span class="px-2.5 py-1 rounded-full bg-blue-100 text-blue-600 text-xs font-bold">{{ $genre->name }}</span>
                                            @endforeach
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-bold uppercase rounded
                                                {{ $book->condition === 'New' ? 'bg-green-50 text-green-600' : '' }}
                                                {{ $book->condition === 'Like New' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                                {{ $book->condition === 'Good' ? 'bg-amber-50 text-amber-600' : '' }}
                                                {{ $book->condition === 'Fair' ? 'bg-slate-100 text-slate-600' : '' }}">{{ $book->condition }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-1.5 {{ $book->is_available ? 'text-emerald-500' : 'text-amber-500' }}">
                                                <span class="w-1.5 h-1.5 rounded-full {{ $book->is_available ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                                                <span class="text-xs font-bold">{{ $book->is_available ? 'Active' : 'Pending' }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex justify-end gap-2">
                                                <a href="{{ route('my-books.edit', $book) }}" class="p-1.5 rounded-lg hover:bg-slate-100 text-slate-500 transition-colors">
                                                    <span class="material-symbols-outlined text-xl">edit</span>
                                                </a>
                                                <form action="{{ route('my-books.destroy', $book) }}" method="POST" onsubmit="return confirm('Delete this book?')">
                                                    @csrf @method('DELETE')
                                                    <button class="p-1.5 rounded-lg hover:bg-red-50 text-slate-500 hover:text-red-500 transition-colors">
                                                        <span class="material-symbols-outlined text-xl">delete</span>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Secondary Management Grid (Genres/Authors Quick Look) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-12">
                    <!-- Authors Card -->
                    <div class="bg-white border border-slate-200 rounded-xl p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-bold text-lg">Top Contributing Authors</h3>
                        </div>

                        <!-- Add Author Form -->
                        <form action="{{ route('admin.authors.store') }}" method="POST" class="mb-4 flex gap-2">
                            @csrf
                            <input type="text" name="name" placeholder="Author name" required class="flex-1 rounded-xl border-slate-200 text-sm focus:border-primary focus:ring-primary py-2">
                            <input type="text" name="country" placeholder="Country" class="w-28 rounded-xl border-slate-200 text-sm focus:border-primary focus:ring-primary py-2 hidden sm:block">
                            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-xl text-sm font-bold hover:bg-primary/90">Add</button>
                        </form>

                        <div class="space-y-4">
                            @foreach($authors as $author)
                                <div class="flex items-center justify-between p-3 rounded-lg hover:bg-slate-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold">{{ strtoupper(substr($author->name, 0, 2)) }}</div>
                                        <div>
                                            <p class="text-sm font-bold">{{ $author->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $author->books_count }} Books cataloged</p>
                                        </div>
                                    </div>
                                    <form action="{{ route('admin.authors.destroy', $author) }}" method="POST" onsubmit="return confirm('Delete this author?')">
                                        @csrf @method('DELETE')
                                        <button class="text-slate-400 hover:text-red-500 transition-colors"><span class="material-symbols-outlined">delete</span></button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Genres Card -->
                    <div class="bg-white border border-slate-200 rounded-xl p-6">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="font-bold text-lg">Active Genres</h3>
                        </div>

                        <!-- Add Genre Form -->
                        <form action="{{ route('admin.genres.store') }}" method="POST" class="mb-4 flex gap-2">
                            @csrf
                            <input type="text" name="name" placeholder="Genre name" required class="flex-1 rounded-xl border-slate-200 text-sm focus:border-primary focus:ring-primary py-2">
                            <input type="text" name="description" placeholder="Description" class="flex-1 rounded-xl border-slate-200 text-sm focus:border-primary focus:ring-primary py-2 hidden sm:block">
                            <button type="submit" class="px-4 py-2 bg-primary text-white rounded-xl text-sm font-bold hover:bg-primary/90">Add</button>
                        </form>

                        @php
                            $genreIcons = [
                                'Fiction' => ['auto_awesome', 'text-blue-500'],
                                'Non-Fiction' => ['menu_book', 'text-indigo-500'],
                                'Sci-Fi & Fantasy' => ['rocket_launch', 'text-purple-500'],
                                'Self-Help' => ['psychology', 'text-pink-500'],
                                'History' => ['history_edu', 'text-amber-500'],
                                'Classic Literature' => ['auto_stories', 'text-teal-500'],
                                'Textbooks' => ['school', 'text-orange-500'],
                                'Philosophy' => ['psychology', 'text-red-500'],
                            ];
                        @endphp

                        <div class="flex flex-wrap gap-2">
                            @foreach($genres as $genre)
                                @php
                                    $icon = $genreIcons[$genre->name] ?? ['category', 'text-slate-500'];
                                @endphp
                                <div class="px-4 py-3 rounded-xl border border-slate-200 flex items-center gap-3 bg-slate-50 group hover:border-primary/50 transition-all relative">
                                    <span class="material-symbols-outlined {{ $icon[1] }}">{{ $icon[0] }}</span>
                                    <div>
                                        <p class="text-xs font-bold">{{ $genre->name }}</p>
                                        <p class="text-[10px] text-slate-400 uppercase">{{ $genre->books_count }} titles</p>
                                    </div>
                                    <form action="{{ route('admin.genres.destroy', $genre) }}" method="POST" onsubmit="return confirm('Delete?')" class="absolute -top-1 -right-1 hidden group-hover:block">
                                        @csrf @method('DELETE')
                                        <button class="bg-red-500 text-white rounded-full w-4 h-4 flex items-center justify-center text-[8px] hover:bg-red-600">✕</button>
                                    </form>
                                </div>
                            @endforeach
                            <div class="px-4 py-3 rounded-xl border border-dashed border-slate-300 flex items-center gap-3 bg-slate-50 cursor-pointer hover:border-primary/50 transition-all">
                                <span class="material-symbols-outlined text-slate-400">add</span>
                                <div>
                                    <p class="text-xs font-bold text-slate-500">Add Genre</p>
                                    <p class="text-[10px] text-slate-400 uppercase">New Category</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
