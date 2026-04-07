<x-app-layout>
    <x-slot name="title">Swap Completed</x-slot>

    <main class="flex-1 flex justify-center py-10 px-4">
        <div class="flex flex-col max-w-[700px] w-full gap-8">

            <!-- Success Banner -->
            <div class="bg-emerald-500 rounded-3xl p-8 relative overflow-hidden text-center">
                <div class="relative z-10">
                    <div class="w-20 h-20 rounded-full bg-white/20 mx-auto mb-4 flex items-center justify-center">
                        <span class="material-symbols-outlined text-white text-5xl">check_circle</span>
                    </div>
                    <h1 class="text-white text-3xl font-black mb-2">Swap Completed!</h1>
                    <p class="text-white/80 text-lg">Book ownership has been transferred successfully.</p>
                </div>
                <div class="absolute right-0 top-0 h-full w-1/3 opacity-10 pointer-events-none flex items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[180px] rotate-12">swap_horiz</span>
                </div>
            </div>

            <!-- Swap Details -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-bold text-slate-900">Swap Details</h2>
                    <p class="text-slate-500 text-sm mt-1">Here's a summary of the completed exchange.</p>
                </div>

                <div class="p-6">
                    <!-- Books Exchanged -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                        <!-- Requested Book -->
                        <div class="flex gap-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="w-16 h-20 rounded-lg bg-slate-200 overflow-hidden flex-shrink-0">
                                @if($swapRequest->requestedBook->cover_image)
                                    <img class="w-full h-full object-cover" src="{{ Storage::url($swapRequest->requestedBook->cover_image) }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-primary/10">
                                        <span class="material-symbols-outlined text-primary">menu_book</span>
                                    </div>
                                @endif
                            </div>
                            <div class="flex flex-col justify-center">
                                <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider mb-1">
                                    → Now owned by {{ $swapRequest->requester->name }}
                                </p>
                                <h3 class="text-sm font-bold text-slate-900">{{ $swapRequest->requestedBook->title }}</h3>
                                <p class="text-xs text-slate-500">{{ $swapRequest->requestedBook->author->name }}</p>
                            </div>
                        </div>

                        <!-- Offered Book -->
                        @if($swapRequest->offeredBook)
                            <div class="flex gap-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                                <div class="w-16 h-20 rounded-lg bg-slate-200 overflow-hidden flex-shrink-0">
                                    @if($swapRequest->offeredBook->cover_image)
                                        <img class="w-full h-full object-cover" src="{{ Storage::url($swapRequest->offeredBook->cover_image) }}">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-primary/10">
                                            <span class="material-symbols-outlined text-primary">menu_book</span>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex flex-col justify-center">
                                    <p class="text-[10px] font-bold text-emerald-600 uppercase tracking-wider mb-1">
                                        → Now owned by {{ $swapRequest->owner->name }}
                                    </p>
                                    <h3 class="text-sm font-bold text-slate-900">{{ $swapRequest->offeredBook->title }}</h3>
                                    <p class="text-xs text-slate-500">{{ $swapRequest->offeredBook->author->name }}</p>
                                </div>
                            </div>
                        @else
                            <div class="flex items-center justify-center p-4 rounded-xl bg-slate-50 border border-dashed border-slate-200">
                                <p class="text-sm text-slate-400 italic">No book offered in exchange (gift swap)</p>
                            </div>
                        @endif
                    </div>

                    @if($swapRequest->message)
                        <div class="mb-8 p-4 rounded-xl bg-primary/5 border border-primary/10">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="material-symbols-outlined text-primary text-sm">chat_bubble</span>
                                <span class="text-xs font-bold text-primary uppercase tracking-wider">Message from {{ $swapRequest->requester->name }}</span>
                            </div>
                            <p class="text-sm text-slate-700 italic">"{{ $swapRequest->message }}"</p>
                        </div>
                    @endif

                    <!-- Contact Info Exchange -->
                    <div class="border-t border-slate-100 pt-6">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="material-symbols-outlined text-primary">contact_mail</span>
                            <h3 class="text-lg font-bold text-slate-900">Contact Information</h3>
                        </div>
                        <p class="text-sm text-slate-500 mb-6">Reach out to your swap partner to arrange the book exchange.</p>

                        <div class="bg-primary/5 border border-primary/20 rounded-2xl p-6">
                            <div class="flex items-center gap-4 mb-6">
                                <div class="size-16 rounded-full bg-primary/20 flex items-center justify-center">
                                    <span class="text-primary text-2xl font-black">{{ substr($otherUser->name, 0, 1) }}</span>
                                </div>
                                <div>
                                    <h4 class="text-lg font-bold text-slate-900">{{ $otherUser->name }}</h4>
                                    <p class="text-sm text-slate-500">Swap Partner</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex items-center gap-3 bg-white rounded-xl p-4 border border-slate-100 shadow-sm">
                                    <div class="size-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined">email</span>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email</p>
                                        <a href="mailto:{{ $otherUser->email }}" class="text-sm font-semibold text-primary hover:underline">{{ $otherUser->email }}</a>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 bg-white rounded-xl p-4 border border-slate-100 shadow-sm">
                                    <div class="size-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary">
                                        <span class="material-symbols-outlined">location_on</span>
                                    </div>
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">City</p>
                                        <p class="text-sm font-semibold text-slate-900">{{ $otherUser->city ?? 'Not specified' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 p-3 rounded-lg bg-amber-50 border border-amber-100 flex items-start gap-2">
                                <span class="material-symbols-outlined text-amber-500 text-sm mt-0.5">info</span>
                                <p class="text-xs text-amber-700">Please arrange a safe public meetup location or use a trusted shipping method to complete the physical exchange.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Swap Timeline -->
                    <div class="border-t border-slate-100 pt-6 mt-6">
                        <h3 class="text-sm font-bold text-slate-500 uppercase tracking-wider mb-4">Swap Timeline</h3>
                        <div class="space-y-4">
                            <div class="flex items-center gap-4">
                                <div class="size-8 rounded-full bg-primary/10 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-sm">send</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">Request Sent</p>
                                    <p class="text-xs text-slate-500">{{ $swapRequest->requested_at ? $swapRequest->requested_at->format('M d, Y \a\t g:i A') : $swapRequest->created_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-4">
                                <div class="size-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600">
                                    <span class="material-symbols-outlined text-sm">check</span>
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">Swap Accepted & Completed</p>
                                    <p class="text-xs text-slate-500">{{ $swapRequest->responded_at ? $swapRequest->responded_at->format('M d, Y \a\t g:i A') : 'Just now' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('swap-requests.index') }}" class="flex-1 bg-primary text-white py-3 px-6 rounded-xl font-bold text-center hover:bg-primary/90 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">swap_horiz</span>
                    View All Swaps
                </a>
                <a href="{{ route('my-books.index') }}" class="flex-1 bg-white text-slate-700 py-3 px-6 rounded-xl font-bold text-center border border-slate-200 hover:bg-slate-50 transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">auto_stories</span>
                    My Books
                </a>
            </div>
        </div>
    </main>
</x-app-layout>
