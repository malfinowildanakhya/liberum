<x-liberum-layout>
    <div class="max-w-4xl mx-auto">
        <!-- Thread Content -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <!-- Thread Header -->
            <div class="flex items-start space-x-4 mb-6">
                <div class="flex-shrink-0">
                    <img class="h-12 w-12 rounded-full" src="{{ $thread->author->profile_photo_url }}" alt="{{ $thread->author->name }}">
                </div>
                
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium text-gray-900">{{ $thread->author->name }}</span>
                            <span class="text-sm text-gray-500">•</span>
                            <span class="text-sm text-gray-500">{{ $thread->created_at->diffForHumans() }}</span>
                            <span class="text-sm text-gray-500">•</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800">
                                {{ $thread->category->name }}
                            </span>
                        </div>
                    </div>
                    
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $thread->title }}</h1>
                    
                    <!-- Thread Content -->
                    <div class="prose max-w-none mb-6">
                        {!! nl2br(e($thread->body)) !!}
                    </div>
                    
                    <!-- Media Display -->
                    @if($thread->media_path)
                        <div class="mb-6">
                            @if($thread->media_type === 'image')
                                <img src="{{ asset('storage/' . $thread->media_path) }}" alt="Post image" class="rounded-lg max-w-full h-auto">
                            @elseif($thread->media_type === 'video')
                                <video controls class="rounded-lg max-w-full h-auto">
                                    <source src="{{ asset('storage/' . $thread->media_path) }}" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            @endif
                        </div>
                    @endif
                    
                    <!-- Thread Actions -->
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center space-x-6">
                            <button class="flex items-center space-x-2 text-gray-500 hover:text-indigo-600 transition-colors" onclick="toggleLike({{ $thread->id }})">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z" />
                                </svg>
                                <span class="text-sm" id="likes-count-{{ $thread->id }}">{{ $thread->likes_count }}</span>
                            </button>
                            
                            <div class="flex items-center space-x-2 text-gray-500">
                                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                                    <path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd" />
                                </svg>
                                <span class="text-sm">{{ $thread->views_count }}</span>
                            </div>
                        </div>
                        
                        @auth
                            @if(auth()->id() === $thread->author_id)
                                <div class="flex items-center space-x-2">
                                    <a href="{{ route('threads.edit', $thread->slug) }}" class="text-gray-500 hover:text-indigo-600">
                                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                        </svg>
                                    </a>
                                </div>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Komentar ({{ $thread->replies_count }})</h2>
            
            @auth
                <!-- Comment Form -->
                <div class="mb-8">
                    <form action="{{ route('replies.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="replyable_id" value="{{ $thread->id }}">
                        <input type="hidden" name="replyable_type" value="App\Models\Thread">
                        
                        <div class="mb-4">
                            <textarea name="body" rows="4" 
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 @error('body') border-red-500 @enderror"
                                      placeholder="Tulis komentar Anda..." required>{{ old('body') }}</textarea>
                            @error('body')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                Kirim Komentar
                            </button>
                        </div>
                    </form>
                </div>
            @else
                <div class="mb-8 p-4 bg-gray-50 rounded-lg text-center">
                    <p class="text-gray-600">Silakan <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500">masuk</a> untuk menambahkan komentar.</p>
                </div>
            @endauth

            <!-- Comments List -->
            <div class="space-y-6">
                @forelse($thread->replies()->with('author')->orderBy('created_at', 'desc')->get() as $reply)
                    <div class="flex space-x-4">
                        <div class="flex-shrink-0">
                            <img class="h-8 w-8 rounded-full" src="{{ $reply->author->profile_photo_url }}" alt="{{ $reply->author->name }}">
                        </div>
                        
                        <div class="flex-1">
                            <div class="flex items-center space-x-2 mb-2">
                                <span class="text-sm font-medium text-gray-900">{{ $reply->author->name }}</span>
                                <span class="text-sm text-gray-500">•</span>
                                <span class="text-sm text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                            </div>
                            
                            <div class="text-gray-700">
                                {!! nl2br(e($reply->body)) !!}
                            </div>
                            
                            <div class="mt-2">
                                <button class="text-sm text-gray-500 hover:text-indigo-600" onclick="toggleReplyLike({{ $reply->id }})">
                                    <span id="reply-likes-count-{{ $reply->id }}">{{ $reply->likes_count }}</span> suka
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">Belum ada komentar</h3>
                        <p class="mt-1 text-sm text-gray-500">Jadilah yang pertama memberikan komentar!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <script>
        function toggleLike(threadId) {
            fetch(`/threads/${threadId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById(`likes-count-${threadId}`).textContent = data.likes_count;
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }

        function toggleReplyLike(replyId) {
            fetch(`/replies/${replyId}/like`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                },
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById(`reply-likes-count-${replyId}`).textContent = data.likes_count;
            })
            .catch(error => {
                console.error('Error:', error);
            });
        }
    </script>
</x-liberum-layout> 