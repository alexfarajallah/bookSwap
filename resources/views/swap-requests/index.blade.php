<x-app-layout>
    <x-slot name="title">Swap Requests</x-slot>

    <main class="flex-1 px-6 lg:px-40 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Sidebar Navigation -->
            <aside class="w-full lg:w-64 flex flex-col gap-6">
                <div class="flex gap-3 items-center p-4 bg-white rounded-xl shadow-sm">
                    <div class="size-12 rounded-full bg-primary/10 flex items-center justify-center border-2 border-primary/10">
                        <span class="text-primary font-bold text-lg">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    <div class="flex flex-col">
                        <h1 class="text-slate-900 text-base font-bold leading-none">{{ auth()->user()->name }}</h1>
                        <p class="text-slate-500 text-xs font-normal mt-1">Avid Reader</p>
                    </div>
                </div>
                <nav class="flex flex-col gap-1">
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-200 transition-colors" href="{{ route('dashboard') }}">
                        <span class="material-symbols-outlined text-slate-500">dashboard</span>
                        <p class="text-slate-700 text-sm font-medium">Dashboard</p>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-200 transition-colors" href="{{ route('my-books.index') }}">
                        <span class="material-symbols-outlined text-slate-500">library_books</span>
                        <p class="text-slate-700 text-sm font-medium">Inventory</p>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl bg-primary/10 text-primary" href="{{ route('swap-requests.index') }}">
                        <span class="material-symbols-outlined">swap_horiz</span>
                        <p class="text-sm font-bold">Swaps</p>
                    </a>
                    <a class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-slate-200 transition-colors" href="{{ route('profile.edit') }}">
                        <span class="material-symbols-outlined text-slate-500">settings</span>
                        <p class="text-slate-700 text-sm font-medium">Settings</p>
                    </a>
                </nav>
            </aside>

            <!-- Content Area -->
            <div class="flex-1 flex flex-col gap-6">
                <div class="flex flex-col gap-2">
                    <h1 class="text-slate-900 text-3xl font-black tracking-tight">Swap Requests</h1>
                    <p class="text-slate-500 text-base">Keep track of your book trades and connect with fellow readers.</p>
                </div>

                <!-- Tab System -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="flex border-b border-slate-100 px-4">
                        <div class="flex items-center justify-center border-b-2 border-primary text-primary px-6 py-4">
                            <span class="text-sm font-bold">Incoming Requests</span>
                            @if($incoming->where('status', 'pending')->count() > 0)
                                <span class="ml-2 bg-primary text-white text-[10px] px-2 py-0.5 rounded-full">{{ $incoming->where('status', 'pending')->count() }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Book Title</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Requester</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($incoming as $swap)
                                    <tr class="hover:bg-slate-50 transition-colors {{ $swap->status === 'rejected' || $swap->status === 'cancelled' ? 'opacity-60' : '' }}">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="h-12 w-9 rounded bg-slate-200 flex-shrink-0 overflow-hidden shadow-sm">
                                                    @if($swap->requestedBook->cover_image)
                                                        <img class="w-full h-full object-cover" src="{{ Storage::url($swap->requestedBook->cover_image) }}">
                                                    @else
                                                        <div class="w-full h-full bg-gradient-to-b from-primary/10 to-primary/30"></div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-slate-900">{{ $swap->requestedBook->title }}</p>
                                                    <p class="text-xs text-slate-500">{{ $swap->requestedBook->author->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-2">
                                                <div class="size-6 rounded-full bg-primary/10 flex items-center justify-center">
                                                    <span class="text-primary text-[10px] font-bold">{{ substr($swap->requester->name, 0, 1) }}</span>
                                                </div>
                                                <p class="text-sm text-slate-700">{{ $swap->requester->name }}</p>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-sm text-slate-500">{{ $swap->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                {{ $swap->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                                {{ $swap->status === 'accepted' || $swap->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                                {{ $swap->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}
                                                {{ $swap->status === 'cancelled' ? 'bg-slate-100 text-slate-600' : '' }}">
                                                {{ ucfirst($swap->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            @if($swap->status === 'pending')
                                                <div class="flex justify-end gap-2">
                                                    <form action="{{ route('swap-requests.accept', $swap) }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <button class="px-3 py-1.5 bg-primary text-white text-xs font-bold rounded hover:bg-primary/90 transition-colors">Accept</button>
                                                    </form>
                                                    <form action="{{ route('swap-requests.reject', $swap) }}" method="POST">
                                                        @csrf @method('PATCH')
                                                        <button class="px-3 py-1.5 bg-slate-100 text-slate-700 text-xs font-bold rounded hover:bg-slate-200 transition-colors">Decline</button>
                                                    </form>
                                                </div>
                                            @elseif($swap->status === 'completed')
                                                <a href="{{ route('swap-requests.completed', $swap) }}" class="flex items-center gap-1 ml-auto text-primary text-xs font-bold hover:underline">
                                                    <span class="material-symbols-outlined text-sm">visibility</span> View Details
                                                </a>
                                            @else
                                                <span class="text-slate-400 text-xs font-bold">{{ ucfirst($swap->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">No incoming swap requests.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Outgoing Requests -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="flex border-b border-slate-100 px-4">
                        <div class="flex items-center justify-center border-b-2 border-primary text-primary px-6 py-4">
                            <span class="text-sm font-bold">Outgoing Requests</span>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-slate-50">
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Book Title</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Owner</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($outgoing as $swap)
                                    <tr class="hover:bg-slate-50 transition-colors {{ $swap->status === 'rejected' || $swap->status === 'cancelled' ? 'opacity-60' : '' }}">
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-3">
                                                <div class="h-12 w-9 rounded bg-slate-200 flex-shrink-0 overflow-hidden shadow-sm">
                                                    @if($swap->requestedBook->cover_image)
                                                        <img class="w-full h-full object-cover" src="{{ Storage::url($swap->requestedBook->cover_image) }}">
                                                    @else
                                                        <div class="w-full h-full bg-gradient-to-b from-primary/10 to-primary/30"></div>
                                                    @endif
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-slate-900">{{ $swap->requestedBook->title }}</p>
                                                    <p class="text-xs text-slate-500">{{ $swap->requestedBook->author->name }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5">
                                            <div class="flex items-center gap-2">
                                                <div class="size-6 rounded-full bg-primary/10 flex items-center justify-center">
                                                    <span class="text-primary text-[10px] font-bold">{{ substr($swap->owner->name, 0, 1) }}</span>
                                                </div>
                                                <p class="text-sm text-slate-700">{{ $swap->owner->name }}</p>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 text-sm text-slate-500">{{ $swap->created_at->format('M d, Y') }}</td>
                                        <td class="px-6 py-5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                {{ $swap->status === 'pending' ? 'bg-amber-100 text-amber-800' : '' }}
                                                {{ $swap->status === 'accepted' || $swap->status === 'completed' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                                {{ $swap->status === 'rejected' ? 'bg-rose-100 text-rose-800' : '' }}
                                                {{ $swap->status === 'cancelled' ? 'bg-slate-100 text-slate-600' : '' }}">
                                                {{ ucfirst($swap->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-5 text-right">
                                            @if($swap->status === 'pending')
                                                <form action="{{ route('swap-requests.cancel', $swap) }}" method="POST">
                                                    @csrf @method('PATCH')
                                                    <button class="flex items-center gap-1 ml-auto text-slate-400 text-xs font-bold hover:text-rose-500 transition-colors">
                                                        <span class="material-symbols-outlined text-sm">close</span> Cancel
                                                    </button>
                                                </form>
                                            @elseif($swap->status === 'completed')
                                                <a href="{{ route('swap-requests.completed', $swap) }}" class="flex items-center gap-1 ml-auto text-primary text-xs font-bold hover:underline">
                                                    <span class="material-symbols-outlined text-sm">visibility</span> View Details
                                                </a>
                                            @else
                                                <span class="text-slate-400 text-xs font-bold">{{ ucfirst($swap->status) }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-8 text-center text-slate-400">No outgoing swap requests.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Stats/Summary section -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-primary">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Swaps</p>
                        <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $incoming->count() + $outgoing->count() }}</h3>
                    </div>
                    <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-emerald-500">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Completed</p>
                        <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $incoming->where('status', 'completed')->count() + $outgoing->where('status', 'completed')->count() }}</h3>
                    </div>
                    <div class="bg-white p-5 rounded-xl shadow-sm border-l-4 border-amber-500">
                        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Pending</p>
                        <h3 class="text-2xl font-black text-slate-900 mt-1">{{ $incoming->where('status', 'pending')->count() + $outgoing->where('status', 'pending')->count() }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>
