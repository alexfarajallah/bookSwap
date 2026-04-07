<x-app-layout>
    <x-slot name="title">User Management</x-slot>

    <div class="flex min-h-[calc(100vh-65px)]">
        <!-- Sidebar -->
        <aside class="hidden lg:flex w-64 flex-col border-r border-slate-200 bg-white fixed h-[calc(100vh-65px)]">
            <!-- Top Bar -->
            <header class="flex items-center gap-4 px-6 py-4 border-b border-slate-200">
                <div class="size-8 bg-primary rounded-lg flex items-center justify-center text-white">
                    <span class="material-symbols-outlined text-lg">menu_book</span>
                </div>
                <h2 class="text-slate-900 text-lg font-bold leading-tight tracking-tight">BookSwap Admin</h2>
            </header>
            <div class="px-3 py-4 mb-2">
                <h3 class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Main Menu</h3>
            </div>
            <nav class="flex-1 px-4 flex flex-col gap-1">
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 transition-colors" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    <span class="text-sm font-medium">Dashboard</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg bg-primary text-white shadow-lg shadow-primary/20" href="{{ route('admin.users.index') }}">
                    <span class="material-symbols-outlined">group</span>
                    <span class="text-sm font-medium">User Management</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 transition-colors" href="{{ route('admin.content.index') }}">
                    <span class="material-symbols-outlined">inventory_2</span>
                    <span class="text-sm font-medium">Book Inventory</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 transition-colors" href="{{ route('swap-requests.index') }}">
                    <span class="material-symbols-outlined">swap_horiz</span>
                    <span class="text-sm font-medium">Transactions</span>
                </a>
                <a class="flex items-center gap-3 px-3 py-2 rounded-lg text-slate-700 hover:bg-slate-100 transition-colors" href="#">
                    <span class="material-symbols-outlined">bar_chart</span>
                    <span class="text-sm font-medium">Reports</span>
                </a>
            </nav>
            <div class="mt-auto pt-4 px-4 border-t border-slate-200">
                <div class="bg-slate-50 rounded-xl p-4">
                    <p class="text-xs font-semibold text-slate-500 mb-2">STORAGE USAGE</p>
                    <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-primary h-full w-[65%]"></div>
                    </div>
                    <p class="text-[10px] text-slate-500 mt-2">12.4 GB of 20 GB used</p>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-slate-50 p-6 lg:p-10 lg:ml-64">
            <div class="max-w-6xl mx-auto flex flex-col gap-8">
                <!-- Header Section -->
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                    <div class="flex flex-col gap-1">
                        <h1 class="text-slate-900 text-3xl font-bold tracking-tight">User Management</h1>
                        <p class="text-slate-500">View, filter, and manage all registered BookSwap members and their permissions.</p>
                    </div>
                </div>

                <!-- Filter Bar -->
                <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200 flex flex-col gap-4">
                    <div class="flex flex-wrap gap-3">
                        <div class="flex-1 min-w-[280px]">
                            <form action="{{ route('admin.users.index') }}" method="GET">
                                <div class="relative">
                                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">search</span>
                                    <input name="search" value="{{ request('search') }}" class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border-none rounded-xl focus:ring-2 focus:ring-primary/50 text-sm" placeholder="Search by name, email, or user ID..." type="text"/>
                                </div>
                            </form>
                        </div>
                        <div class="flex gap-2">
                            <button class="flex items-center gap-2 px-4 py-2.5 bg-slate-50 rounded-xl text-sm font-medium hover:bg-slate-100 border border-transparent hover:border-slate-200 transition-all">
                                <span class="material-symbols-outlined text-[20px]">filter_list</span>
                                <span>All Roles</span>
                                <span class="material-symbols-outlined text-[18px]">expand_more</span>
                            </button>
                            <button class="flex items-center gap-2 px-4 py-2.5 bg-slate-50 rounded-xl text-sm font-medium hover:bg-slate-100 border border-transparent hover:border-slate-200 transition-all">
                                <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                                <span>All Time</span>
                                <span class="material-symbols-outlined text-[18px]">expand_more</span>
                            </button>
                            <button class="flex items-center justify-center w-11 h-11 bg-slate-50 rounded-xl text-slate-500 hover:text-primary transition-colors border border-transparent hover:border-slate-200">
                                <span class="material-symbols-outlined">download</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Users Table -->
                <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 bg-slate-50/50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">User Info</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Books Listed</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Joined</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach($users as $user)
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="size-10 rounded-full bg-primary/20 flex items-center justify-center text-primary font-bold overflow-hidden">
                                                    <span>{{ substr($user->name, 0, 1) }}</span>
                                                </div>
                                                <div class="flex flex-col">
                                                    <span class="text-sm font-semibold text-slate-900">{{ $user->name }}</span>
                                                    <span class="text-xs text-slate-500">{{ $user->email }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <form action="{{ route('admin.users.update-role', $user) }}" method="POST" class="inline">
                                                @csrf @method('PATCH')
                                                <select name="role" onchange="this.form.submit()" class="border-none rounded-lg text-xs font-bold py-1 px-2.5
                                                    {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-600' : 'bg-slate-100 text-slate-600' }}">
                                                    <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Standard User</option>
                                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-1.5">
                                                @if($user->is_active)
                                                    <div class="size-2 rounded-full bg-emerald-500"></div>
                                                    <span class="text-sm font-medium text-slate-700">Active</span>
                                                @else
                                                    <div class="size-2 rounded-full bg-red-500"></div>
                                                    <span class="text-sm font-medium text-red-600">Banned</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-sm font-medium text-slate-900">{{ $user->books_count ?? $user->books()->count() }}</span>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-slate-500">{{ $user->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-2">
                                                @if($user->id !== auth()->id())
                                                    <form action="{{ route('admin.users.toggle-ban', $user) }}" method="POST" class="inline">
                                                        @csrf @method('PATCH')
                                                        @if($user->is_active)
                                                            <button class="p-2 text-slate-400 hover:text-red-500 transition-colors" title="Ban User">
                                                                <span class="material-symbols-outlined text-[20px]">block</span>
                                                            </button>
                                                        @else
                                                            <button class="p-2 text-primary hover:text-primary/80 transition-colors" title="Unban User">
                                                                <span class="material-symbols-outlined text-[20px]">undo</span>
                                                            </button>
                                                        @endif
                                                    </form>
                                                    <button class="p-2 text-slate-400 hover:text-slate-900 transition-colors">
                                                        <span class="material-symbols-outlined text-[20px]">more_vert</span>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <!-- Pagination -->
                    <div class="px-6 py-4 bg-slate-50/50 border-t border-slate-200 flex items-center justify-between">
                        <span class="text-sm text-slate-500">Showing {{ $users->firstItem() ?? 0 }} to {{ $users->lastItem() ?? 0 }} of {{ $users->total() }} users</span>
                        <div class="flex gap-2">
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>

                <!-- Statistics Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex items-center gap-4">
                            <div class="size-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600">
                                <span class="material-symbols-outlined">group</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-slate-500 text-sm font-medium">Total Users</span>
                                <span class="text-2xl font-bold text-slate-900">{{ number_format($users->total()) }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex items-center gap-4">
                            <div class="size-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600">
                                <span class="material-symbols-outlined">trending_up</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-slate-500 text-sm font-medium">Active This Week</span>
                                <span class="text-2xl font-bold text-slate-900">{{ $users->where('is_active', true)->count() }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex items-center gap-4">
                            <div class="size-12 rounded-xl bg-red-50 flex items-center justify-center text-red-600">
                                <span class="material-symbols-outlined">person_off</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-slate-500 text-sm font-medium">Banned Users</span>
                                <span class="text-2xl font-bold text-slate-900">{{ \App\Models\User::where('is_active', false)->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>
