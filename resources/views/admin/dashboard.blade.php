<x-app-layout>
    <x-slot name="title">Admin Dashboard</x-slot>

    <div class="flex min-h-[calc(100vh-65px)]">
        <!-- Sidebar -->
        <aside class="w-72 bg-white border-r border-slate-200 flex-col fixed h-[calc(100vh-65px)] hidden lg:flex">
            <div class="p-6 flex items-center gap-3">
                <div class="bg-primary rounded-lg p-2 text-white">
                    <span class="material-symbols-outlined text-2xl">auto_stories</span>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-primary tracking-tight">BookSwap</h1>
                    <p class="text-xs text-slate-500 font-medium">ADMIN PORTAL</p>
                </div>
            </div>
            <nav class="flex-1 px-4 py-4 space-y-1">
                <a class="flex items-center gap-3 px-4 py-3 bg-primary/10 text-primary rounded-xl font-medium" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    Dashboard
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors" href="{{ route('admin.users.index') }}">
                    <span class="material-symbols-outlined">group</span>
                    Users
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors" href="{{ route('admin.content.index') }}">
                    <span class="material-symbols-outlined">library_books</span>
                    Book Inventory
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors" href="{{ route('swap-requests.index') }}">
                    <span class="material-symbols-outlined">swap_horizontal_circle</span>
                    Swap Requests
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors" href="#">
                    <span class="material-symbols-outlined">analytics</span>
                    Reports
                </a>
                <a class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors" href="#">
                    <span class="material-symbols-outlined">shield_person</span>
                    Moderation
                </a>
            </nav>
            <div class="p-4 border-t border-slate-200">
                <a class="flex items-center gap-3 px-4 py-3 text-slate-600 hover:bg-slate-100 rounded-xl font-medium transition-colors" href="{{ route('profile.edit') }}">
                    <span class="material-symbols-outlined">settings</span>
                    Settings
                </a>
                <div class="mt-4 flex items-center gap-3 px-4 py-2 bg-slate-100 rounded-xl">
                    <div class="h-8 w-8 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold text-xs">AD</div>
                    <div class="flex-1 overflow-hidden">
                        <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ auth()->user()->email }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-72">
            <!-- Header -->
            <header class="h-20 bg-white/80 backdrop-blur-md border-b border-slate-200 flex items-center justify-between px-8 sticky top-[65px] z-10">
                <div class="flex items-center gap-4 flex-1 max-w-xl">
                    <div class="relative w-full">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                        <input class="w-full bg-slate-100 border-none rounded-xl py-2 pl-10 pr-4 focus:ring-2 focus:ring-primary/50 placeholder:text-slate-500 text-sm" placeholder="Search books, users, or swaps..." type="text"/>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-lg relative">
                        <span class="material-symbols-outlined">notifications</span>
                        <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full border-2 border-white"></span>
                    </button>
                    <button class="p-2 text-slate-500 hover:bg-slate-100 rounded-lg">
                        <span class="material-symbols-outlined">help</span>
                    </button>
                    <div class="h-8 w-px bg-slate-200 mx-2"></div>
                    <a href="{{ route('admin.content.index') }}" class="bg-primary text-white px-4 py-2 rounded-lg font-semibold text-sm flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm">add</span>
                        New Entry
                    </a>
                </div>
            </header>

            <!-- Dashboard Content -->
            <div class="p-8 space-y-8">
                <div>
                    <h2 class="text-3xl font-black tracking-tight mb-2">Dashboard Overview</h2>
                    <p class="text-slate-500">Platform metrics and activity for the last 30 days.</p>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                                <span class="material-symbols-outlined">person_add</span>
                            </div>
                            <span class="text-green-500 text-sm font-bold flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">trending_up</span>
                                +12.5%
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Total Users</p>
                        <h3 class="text-3xl font-bold mt-1">{{ number_format($stats['total_users']) }}</h3>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                                <span class="material-symbols-outlined">sync_alt</span>
                            </div>
                            <span class="text-green-500 text-sm font-bold flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">trending_up</span>
                                +8.2%
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Completed Swaps</p>
                        <h3 class="text-3xl font-bold mt-1">{{ number_format($stats['completed_swaps']) }}</h3>
                    </div>
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-2 bg-amber-50 text-amber-600 rounded-lg">
                                <span class="material-symbols-outlined">menu_book</span>
                            </div>
                            <span class="text-slate-400 text-sm font-bold flex items-center">
                                <span class="material-symbols-outlined text-sm mr-1">trending_flat</span>
                                {{ $stats['active_listings'] }} active
                            </span>
                        </div>
                        <p class="text-slate-500 text-sm font-medium">Total Books Listed</p>
                        <h3 class="text-3xl font-bold mt-1">{{ number_format($stats['total_books']) }}</h3>
                    </div>
                </div>

                <!-- Charts & Activity Feed -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Chart Section -->
                    <div class="lg:col-span-2 bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <div class="flex items-center justify-between mb-8">
                            <h4 class="font-bold text-lg">Swap Growth</h4>
                            <select class="bg-slate-100 border-none rounded-lg text-sm font-medium px-4">
                                <option>Last 7 days</option>
                                <option>Last 30 days</option>
                            </select>
                        </div>
                        <div class="h-64 flex items-end gap-2 px-2">
                            <div class="flex-1 bg-primary/10 hover:bg-primary/30 transition-colors rounded-t-lg h-[40%]" title="Mon: 120"></div>
                            <div class="flex-1 bg-primary/10 hover:bg-primary/30 transition-colors rounded-t-lg h-[65%]" title="Tue: 180"></div>
                            <div class="flex-1 bg-primary/10 hover:bg-primary/30 transition-colors rounded-t-lg h-[55%]" title="Wed: 160"></div>
                            <div class="flex-1 bg-primary/10 hover:bg-primary/30 transition-colors rounded-t-lg h-[90%]" title="Thu: 250"></div>
                            <div class="flex-1 bg-primary/10 hover:bg-primary/30 transition-colors rounded-t-lg h-[75%]" title="Fri: 210"></div>
                            <div class="flex-1 bg-primary/10 hover:bg-primary/30 transition-colors rounded-t-lg h-[45%]" title="Sat: 130"></div>
                            <div class="flex-1 bg-primary/60 rounded-t-lg h-[100%]" title="Sun: 280"></div>
                        </div>
                        <div class="flex justify-between mt-4 text-xs font-bold text-slate-400 uppercase tracking-widest px-2">
                            <span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
                        </div>
                    </div>

                    <!-- Activity Feed -->
                    <div class="bg-white p-6 rounded-xl border border-slate-200 shadow-sm">
                        <h4 class="font-bold text-lg mb-6">Recent Activity</h4>
                        <div class="space-y-6">
                            @foreach($recentSwaps as $swap)
                                <div class="flex gap-4">
                                    <div class="relative">
                                        <div class="h-10 w-10 rounded-full bg-primary/10 flex items-center justify-center">
                                            <span class="text-primary font-bold text-sm">{{ substr($swap->requester->name, 0, 1) }}</span>
                                        </div>
                                        <div class="absolute -bottom-1 -right-1 {{ $swap->status === 'completed' ? 'bg-green-500' : ($swap->status === 'pending' ? 'bg-amber-500' : 'bg-blue-500') }} h-4 w-4 rounded-full border-2 border-white flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[10px] text-white">swap_horiz</span>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <p class="text-sm"><span class="font-bold">{{ $swap->requester->name }}</span> {{ $swap->status === 'completed' ? 'swapped' : 'requested' }} "{{ $swap->requestedBook->title }}" {{ $swap->status === 'completed' ? 'with' : 'from' }} <span class="font-bold">{{ $swap->owner->name }}</span></p>
                                        <p class="text-xs text-slate-400 mt-1">{{ $swap->created_at->diffForHumans() }}</p>
                                    </div>
                                </div>
                            @endforeach
                            @if($recentSwaps->isEmpty())
                                <p class="text-sm text-slate-400 text-center py-4">No recent activity.</p>
                            @endif
                        </div>
                        <a href="{{ route('swap-requests.index') }}" class="w-full mt-6 py-3 border border-slate-200 rounded-xl text-sm font-semibold hover:bg-slate-50 transition-colors block text-center">
                            View All Activity
                        </a>
                    </div>
                </div>

                <!-- Latest Books Table -->
                <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-slate-200 flex items-center justify-between">
                        <h4 class="font-bold text-lg">Recently Listed Books</h4>
                        <a href="{{ route('admin.content.index') }}" class="text-primary text-sm font-bold hover:underline">View All Books</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-widest">
                                    <th class="px-6 py-4">Book Title</th>
                                    <th class="px-6 py-4">Lister</th>
                                    <th class="px-6 py-4">Condition</th>
                                    <th class="px-6 py-4">Date Added</th>
                                    <th class="px-6 py-4">Status</th>
                                    <th class="px-6 py-4">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach(\App\Models\Book::with(['owner', 'author'])->latest()->take(3)->get() as $book)
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="w-8 h-12 bg-slate-200 rounded shadow-sm overflow-hidden flex-shrink-0">
                                                    @if($book->cover_image)
                                                        <img class="w-full h-full object-cover" src="{{ Storage::url($book->cover_image) }}">
                                                    @endif
                                                </div>
                                                <span class="font-medium">{{ $book->title }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm">{{ $book->owner->name }}</td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-1 text-xs font-bold uppercase rounded
                                                {{ $book->condition === 'New' ? 'bg-green-50 text-green-600' : '' }}
                                                {{ $book->condition === 'Like New' ? 'bg-emerald-50 text-emerald-600' : '' }}
                                                {{ $book->condition === 'Good' ? 'bg-amber-50 text-amber-600' : '' }}
                                                {{ $book->condition === 'Fair' ? 'bg-slate-100 text-slate-600' : '' }}">{{ $book->condition }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-slate-500 text-sm">{{ $book->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4">
                                            <span class="flex items-center gap-2 text-sm text-slate-600">
                                                <span class="w-2 h-2 {{ $book->is_available ? 'bg-green-500' : 'bg-blue-500' }} rounded-full"></span>
                                                {{ $book->is_available ? 'Available' : 'Pending Swap' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <button class="p-1 text-slate-400 hover:text-slate-600"><span class="material-symbols-outlined">more_vert</span></button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
