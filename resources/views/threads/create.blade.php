<x-liberum-layout>
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Buat Postingan Baru</h1>
                <p class="text-gray-600 mt-2">Bagikan cerita, review, atau diskusi tentang buku favorit Anda</p>
            </div>

            <form action="{{ route('threads.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Title -->
                <div class="mb-6">
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Judul Postingan</label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}" 
                           class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('title') border-red-500 @enderror"
                           placeholder="Masukkan judul postingan..." required>
                    @error('title')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Category -->
                <div class="mb-6">
                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category_id" id="category_id" 
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('category_id') border-red-500 @enderror" required>
                        <option value="">Pilih kategori...</option>
                        
                        <!-- Fiksi -->
                        <optgroup label="Fiksi">
                            @foreach(\App\Models\Category::where('parent_id', \App\Models\Category::where('slug', 'fiksi')->first()->id ?? 0)->get() as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </optgroup>
                        
                        <!-- Non-Fiksi -->
                        <optgroup label="Non-Fiksi">
                            @foreach(\App\Models\Category::where('parent_id', \App\Models\Category::where('slug', 'non-fiksi')->first()->id ?? 0)->get() as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </optgroup>
                    </select>
                    @error('category_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Content -->
                <div class="mb-6">
                    <label for="body" class="block text-sm font-medium text-gray-700 mb-2">Konten</label>
                    <textarea name="body" id="body" rows="8" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('body') border-red-500 @enderror"
                              placeholder="Tulis cerita, review, atau diskusi Anda di sini..." required>{{ old('body') }}</textarea>
                    @error('body')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Media Type -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Media (Opsional)</label>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <input type="radio" name="media_type" id="media_type_none" value="" 
                                   {{ old('media_type') == '' ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                            <label for="media_type_none" class="ml-3 text-sm text-gray-700">Tidak ada media</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" name="media_type" id="media_type_image" value="image" 
                                   {{ old('media_type') == 'image' ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                            <label for="media_type_image" class="ml-3 text-sm text-gray-700">Gambar</label>
                        </div>
                        <div class="flex items-center">
                            <input type="radio" name="media_type" id="media_type_video" value="video" 
                                   {{ old('media_type') == 'video' ? 'checked' : '' }} class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                            <label for="media_type_video" class="ml-3 text-sm text-gray-700">Video</label>
                        </div>
                    </div>
                </div>

                <!-- Media Upload -->
                <div id="media_upload" class="mb-6 hidden">
                    <label for="media" class="block text-sm font-medium text-gray-700 mb-2">Upload Media</label>
                    <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md">
                        <div class="space-y-1 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="flex text-sm text-gray-600">
                                <label for="media" class="relative cursor-pointer bg-white rounded-md font-medium text-indigo-600 hover:text-indigo-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-indigo-500">
                                    <span>Upload file</span>
                                    <input id="media" name="media" type="file" class="sr-only" accept="image/*,video/*">
                                </label>
                                <p class="pl-1">atau drag and drop</p>
                            </div>
                            <p class="text-xs text-gray-500" id="file_types">PNG, JPG, GIF hingga 10MB</p>
                        </div>
                    </div>
                    @error('media')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('home') }}" class="px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Batal
                    </a>
                    <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Publikasikan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Show/hide media upload based on media type selection
        const mediaTypeInputs = document.querySelectorAll('input[name="media_type"]');
        const mediaUpload = document.getElementById('media_upload');
        const fileTypes = document.getElementById('file_types');

        mediaTypeInputs.forEach(input => {
            input.addEventListener('change', function() {
                if (this.value === 'image') {
                    mediaUpload.classList.remove('hidden');
                    fileTypes.textContent = 'PNG, JPG, GIF hingga 10MB';
                } else if (this.value === 'video') {
                    mediaUpload.classList.remove('hidden');
                    fileTypes.textContent = 'MP4, AVI, MOV hingga 50MB';
                } else {
                    mediaUpload.classList.add('hidden');
                }
            });
        });

        // Show media upload if there's an old value
        const selectedMediaType = document.querySelector('input[name="media_type"]:checked');
        if (selectedMediaType && selectedMediaType.value) {
            mediaUpload.classList.remove('hidden');
            if (selectedMediaType.value === 'image') {
                fileTypes.textContent = 'PNG, JPG, GIF hingga 10MB';
            } else if (selectedMediaType.value === 'video') {
                fileTypes.textContent = 'MP4, AVI, MOV hingga 50MB';
            }
        }
    </script>
</x-liberum-layout> 