<x-liberum-layout>
    <div class="max-w-4xl mx-auto">
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg p-8 mb-8 text-white">
            <div class="text-center">
                <h1 class="text-4xl font-bold mb-4">Selamat Datang di Liberum</h1>
                <p class="text-xl mb-6">Forum bebas dan terbuka bagi para pecinta buku dan cerita untuk berbagi pandangan, berdiskusi, dan mengeksplorasi makna di balik lembar demi lembar bacaan.</p>
                @auth
                    <a href="{{ route('threads.create') }}" class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                        Buat Postingan Baru
                    </a>
                @else
                    <a href="{{ route('login') }}" class="bg-white text-indigo-600 px-6 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                        Mulai Berbagi
                    </a>
                @endauth
            </div>
        </div>

        <!-- Recent Posts -->
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Postingan Terbaru</h2>
            
            @if($threads->count() > 0)
                <div class="space-y-6">
                    @foreach($threads as $thread)
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 hover:shadow-md transition-shadow">
                            <div class="flex items-start space-x-4">
                                <!-- Author Avatar -->
                                <div class="flex-shrink-0">
                                    @if($thread->author)
                                        <img class="h-10 w-10 rounded-full" src="{{ $thread->author->profile_photo_url }}" alt="{{ $thread->author->name }}">
                                    @else
                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                            <svg class="h-6 w-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 min-w-0">
                                    <!-- Post Header -->
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-sm font-medium text-gray-900">{{ $thread->author ? $thread->author->name : 'User Deleted' }}</span>
                                            <span class="text-sm text-gray-500">•</span>
                                            <span class="text-sm text-gray-500">{{ $thread->created_at->diffForHumans() }}</span>
                                            @if($thread->category)
                                                <span class="text-sm text-gray-500">•</span>
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                                    {{ $thread->category->name }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    
                                    <!-- Post Title -->
                                    <h3 class="text-lg font-semibold text-gray-900 mb-2">
                                        @if($thread->category)
                                            <a href="{{ route('threads.show', [$thread->category->slug, $thread->slug]) }}" class="hover:text-indigo-600">
                                                {{ $thread->title }}
                                            </a>
                                        @else
                                            <span class="text-gray-900">{{ $thread->title }}</span>
                                        @endif
                                    </h3>
                                    
                                    <!-- Post Content -->
                                    <p class="text-gray-600 mb-4 line-clamp-3">{{ $thread->excerpt() }}</p>
                                    
                                    <!-- Media Preview -->
                                    @if($thread->media_path)
                                        <div class="mb-4">
                                            @if($thread->media_type === 'image')
                                                <img src="{{ asset('storage/' . $thread->media_path) }}" alt="Post image" class="rounded-lg max-h-64 object-cover">
                                            @elseif($thread->media_type === 'video')
                                                <video controls class="rounded-lg max-h-64 w-full">
                                                    <source src="{{ asset('storage/' . $thread->media_path) }}" type="video/mp4">
                                                    Your browser does not support the video tag.
                                                </video>
                                            @endif
                                        </div>
                                    @endif
                                    
                                    <!-- Post Actions -->
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-6">
                                            <button class="flex items-center space-x-1 text-gray-500 hover:text-indigo-600">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z" />
                                                </svg>
                                                <span class="text-sm">{{ $thread->likes_count }}</span>
                                            </button>
                                            
                                            @if($thread->category)
                                                <a href="{{ route('threads.show', [$thread->category->slug, $thread->slug]) }}" class="flex items-center space-x-1 text-gray-500 hover:text-indigo-600">
                                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span class="text-sm">{{ $thread->replies_count }}</span>
                                                </a>
                                            @else
                                                <div class="flex items-center space-x-1 text-gray-500">
                                                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                        <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd" />
                                                    </svg>
                                                    <span class="text-sm">{{ $thread->replies_count }}</span>
                                                </div>
                                            @endif
                                            
                                            <div class="flex items-center space-x-1 text-gray-500">
                                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                                </svg>
                                                <span class="text-sm">{{ $thread->views_count }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                <div class="mt-8">
                    {{ $threads->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada postingan</h3>
                    <p class="mt-1 text-sm text-gray-500">Mulai berbagi cerita dan diskusi tentang buku favorit Anda.</p>
                    @auth
                        <div class="mt-6">
                            <a href="{{ route('threads.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                Buat Postingan Pertama
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-liberum-layout>
