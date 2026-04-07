<x-app-layout>
    <x-slot name="title">{{ isset($book) ? 'Edit Book' : 'List a New Book' }}</x-slot>

    <main class="flex-1 flex justify-center py-10 px-4">
        <div class="flex flex-col max-w-[800px] w-full gap-8">
            <!-- Header Section -->
            <div class="flex flex-col gap-2">
                <a href="{{ route('my-books.index') }}" class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined text-sm">arrow_back</span>
                    <span class="text-sm font-semibold uppercase tracking-wider">Back to Inventory</span>
                </a>
                <h1 class="text-slate-900 text-3xl font-bold">{{ isset($book) ? 'Edit Book' : 'List a New Book' }}</h1>
                <p class="text-slate-500">{{ isset($book) ? 'Update the details of your book listing.' : 'Enter the details below to share your book with the BookSwap community.' }}</p>
            </div>

            <!-- Main Form -->
            <form action="{{ isset($book) ? route('my-books.update', $book) : route('my-books.store') }}" method="POST" enctype="multipart/form-data" class="flex flex-col gap-8 bg-white p-8 rounded-xl shadow-sm border border-slate-200">
                @csrf
                @if(isset($book)) @method('PUT') @endif

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Book Title -->
                    <div class="flex flex-col gap-2">
                        <label class="text-slate-700 text-sm font-semibold">Book Title</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">title</span>
                            <input name="title" value="{{ old('title', $book->title ?? '') }}" required class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all" placeholder="e.g. The Great Gatsby" type="text">
                        </div>
                        @error('title') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <!-- Author -->
                    <div class="flex flex-col gap-2">
                        <label class="text-slate-700 text-sm font-semibold">Author</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">person_edit</span>
                            <select name="author_id" required class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all appearance-none">
                                <option disabled selected value="">Select an author</option>
                                @foreach($authors as $author)
                                    <option value="{{ $author->id }}" {{ old('author_id', $book->author_id ?? '') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                                @endforeach
                            </select>
                            <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none">expand_more</span>
                        </div>
                        @error('author_id') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>

                    <!-- ISBN -->
                    <div class="flex flex-col gap-2">
                        <label class="text-slate-700 text-sm font-semibold">ISBN-13</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">barcode_scanner</span>
                            <input name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all" placeholder="978-3-16-148410-0" type="text">
                        </div>
                    </div>

                    <!-- Genre Checkboxes -->
                    <div class="flex flex-col gap-2">
                        <label class="text-slate-700 text-sm font-semibold">Genre</label>
                        <div class="relative">
                            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">category</span>
                            <div class="w-full pl-10 pr-4 py-3 rounded-lg border border-slate-200 bg-slate-50">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($genres as $genre)
                                        <label class="flex items-center gap-1 cursor-pointer">
                                            <input type="checkbox" name="genres[]" value="{{ $genre->id }}" class="rounded border-slate-300 text-primary focus:ring-primary"
                                                {{ in_array($genre->id, old('genres', isset($book) ? $book->genres->pluck('id')->toArray() : [])) ? 'checked' : '' }}>
                                            <span class="text-xs">{{ $genre->name }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @error('genres') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Language -->
                    <div class="flex flex-col gap-2">
                        <label class="text-slate-700 text-sm font-semibold">Language</label>
                        <select name="language" class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all">
                            @foreach(['English', 'Arabic', 'French', 'Spanish', 'German', 'Other'] as $lang)
                                <option value="{{ $lang }}" {{ old('language', $book->language ?? 'English') == $lang ? 'selected' : '' }}>{{ $lang }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Publication Date -->
                    <div class="flex flex-col gap-2">
                        <label class="text-slate-700 text-sm font-semibold">Publication Date</label>
                        <input type="date" name="publication_date" value="{{ old('publication_date', isset($book) && $book->publication_date ? $book->publication_date->format('Y-m-d') : '') }}" class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all">
                    </div>
                </div>

                <!-- Condition Radio Buttons -->
                <div class="flex flex-col gap-3">
                    <label class="text-slate-700 text-sm font-semibold">Book Condition</label>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach(['New', 'Like New', 'Good', 'Fair'] as $cond)
                            <label class="cursor-pointer">
                                <input class="peer hidden" name="condition" type="radio" value="{{ $cond }}" {{ old('condition', $book->condition ?? '') == $cond ? 'checked' : '' }} required>
                                <div class="flex items-center justify-center p-3 rounded-lg border border-slate-200 bg-slate-50 peer-checked:bg-primary/10 peer-checked:border-primary peer-checked:text-primary transition-all">
                                    <span class="text-sm font-medium">{{ $cond }}</span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                    @error('condition') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <!-- Description -->
                <div class="flex flex-col gap-2">
                    <label class="text-slate-700 text-sm font-semibold">Description / Notes</label>
                    <textarea name="description" class="w-full px-4 py-3 rounded-lg border border-slate-200 bg-slate-50 focus:ring-2 focus:ring-primary focus:border-transparent outline-none transition-all resize-none" placeholder="Mention any highlights, damage, or why you're swapping this book..." rows="4">{{ old('description', $book->description ?? '') }}</textarea>
                </div>

                <!-- File Upload -->
                <div class="flex flex-col gap-2">
                    <label class="text-slate-700 text-sm font-semibold">Cover Image</label>
                    @if(isset($book) && $book->cover_image)
                        <div class="mb-3 flex items-center gap-4">
                            <img src="{{ Storage::url($book->cover_image) }}" alt="Current cover" class="h-20 rounded-lg object-cover">
                            <p class="text-sm text-slate-500">Current cover image. Upload a new one to replace it.</p>
                        </div>
                    @endif
                    <label class="border-2 border-dashed border-slate-200 rounded-xl p-8 flex flex-col items-center justify-center gap-3 bg-slate-50 hover:bg-slate-100 transition-colors cursor-pointer group">
                        <div class="size-12 rounded-full bg-primary/10 text-primary flex items-center justify-center group-hover:scale-110 transition-transform">
                            <span class="material-symbols-outlined">cloud_upload</span>
                        </div>
                        <div class="text-center">
                            <p class="text-slate-900 font-medium">Click to upload cover</p>
                            <p class="text-slate-500 text-xs">PNG, JPG or WEBP (max. 2MB)</p>
                        </div>
                        <input name="cover_image" accept="image/*" class="hidden" type="file">
                    </label>
                    @error('cover_image') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror
                </div>

                <!-- Hidden fields for city and swap preference -->
                <input type="hidden" name="city" value="{{ old('city', $book->city ?? auth()->user()->city ?? '') }}">
                <input type="hidden" name="swap_preference" value="{{ old('swap_preference', $book->swap_preference ?? 'Any') }}">

                @if(isset($book))
                    <div>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="hidden" name="is_available" value="0">
                            <input type="checkbox" name="is_available" value="1" class="rounded border-slate-300 text-primary focus:ring-primary" {{ old('is_available', $book->is_available) ? 'checked' : '' }}>
                            <span class="text-sm font-bold text-slate-700">Available for swapping</span>
                        </label>
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="flex flex-col md:flex-row gap-4 pt-4 border-t border-slate-100">
                    <button class="flex-1 bg-primary text-white py-3 px-6 rounded-lg font-bold hover:bg-primary/90 transition-all flex items-center justify-center gap-2" type="submit">
                        <span class="material-symbols-outlined">save</span>
                        {{ isset($book) ? 'Update Book' : 'List Book' }}
                    </button>
                    <a href="{{ route('my-books.index') }}" class="flex-1 bg-slate-100 text-slate-700 py-3 px-6 rounded-lg font-bold hover:bg-slate-200 transition-all flex items-center justify-center gap-2">
                        Cancel
                    </a>
                </div>
            </form>

            <!-- Sidebar Info / Guidelines -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex flex-col gap-2 p-4 rounded-lg bg-primary/5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary">verified</span>
                    <h4 class="font-bold text-sm">Authenticity</h4>
                    <p class="text-xs text-slate-600">Ensure the ISBN matches the edition of your book for accurate listings.</p>
                </div>
                <div class="flex flex-col gap-2 p-4 rounded-lg bg-primary/5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary">photo_camera</span>
                    <h4 class="font-bold text-sm">Better Photos</h4>
                    <p class="text-xs text-slate-600">Listings with original cover photos are 3x more likely to be swapped.</p>
                </div>
                <div class="flex flex-col gap-2 p-4 rounded-lg bg-primary/5 border border-primary/10">
                    <span class="material-symbols-outlined text-primary">eco</span>
                    <h4 class="font-bold text-sm">Go Green</h4>
                    <p class="text-xs text-slate-600">By swapping, you've saved approximately 2.5kg of CO2 per book.</p>
                </div>
            </div>
        </div>
    </main>
</x-app-layout>
