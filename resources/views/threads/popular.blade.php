<x-liberum-layout>
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Postingan Populer</h1>
            <p class="text-gray-600">Postingan dengan likes dan komentar terbanyak</p>
        </div>

        <!-- Popular Posts -->
        <div class="space-y-6">
            @if($threads->count() > 0)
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
                                    
                                    <!-- Popularity Badge -->
                                    <div class="flex items-center space-x-1 text-orange-500">
                                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        <span class="text-xs font-medium">Populer</span>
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
                                
                                <!-- Post Stats -->
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-6">
                                        <div class="flex items-center space-x-1 text-gray-500">
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z" />
                                            </svg>
                                            <span class="text-sm font-medium">{{ $thread->likes_count }}</span>
                                        </div>
                                        
                                        <div class="flex items-center space-x-1 text-gray-500">
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="text-sm font-medium">{{ $thread->replies_count }}</span>
                                        </div>
                                        
                                        <div class="flex items-center space-x-1 text-gray-500">
                                            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                                <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="text-sm">{{ $thread->views_count }}</span>
                                        </div>
                                    </div>
                                    
                                    <!-- Popularity Score -->
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $thread->likes_count + $thread->replies_count }} poin
                                        </div>
                                        <div class="text-xs text-gray-500">popularitas</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <!-- Pagination -->
                <div class="mt-8">
                    {{ $threads->links() }}
                </div>
            @else
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada postingan populer</h3>
                    <p class="mt-1 text-sm text-gray-500">Mulai berbagi dan dapatkan likes serta komentar!</p>
                    @auth
                        <div class="mt-6">
                            <a href="{{ route('threads.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700">
                                Buat Postingan
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</x-liberum-layout> 