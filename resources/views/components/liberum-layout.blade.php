@props(['title' => config('app.name', 'Liberum Forum')])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Styles -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    
    <!-- Heroicons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/heroicons@2.0.18/24/outline/index.css">

    @livewireStyles

    <!-- Scripts -->
    <script src="{{ mix('js/app.js') }}" defer></script>
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen">
        <!-- Top Navigation Bar -->
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <!-- Left side -->
                    <div class="flex items-center">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            <a href="{{ route('home') }}" class="text-2xl font-bold text-indigo-600">
                                Liberum
                            </a>
                        </div>
                    </div>

                    <!-- Center - Search -->
                    <div class="flex-1 flex justify-center px-2 lg:ml-6 lg:justify-end">
                        <div class="max-w-lg w-full lg:max-w-xs">
                            <label for="search" class="sr-only">Search</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <input id="search" name="search" class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm" placeholder="Cari novel atau buku..." type="search">
                            </div>
                        </div>
                    </div>

                    <!-- Right side -->
                    <div class="flex items-center">
                        @auth
                            <!-- User dropdown -->
                            <div class="ml-3 relative">
                                <div>
                                    <button type="button" class="bg-white rounded-full flex text-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" id="user-menu-button" aria-expanded="false" aria-haspopup="true">
                                        <span class="sr-only">Open user menu</span>
                                        <img class="h-8 w-8 rounded-full" src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}">
                                    </button>
                                </div>
                                <!-- Dropdown menu -->
                                <div class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg py-1 bg-white ring-1 ring-black ring-opacity-5 focus:outline-none hidden" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button" tabindex="-1">
                                    <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem" tabindex="-1">Profil</a>
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem" tabindex="-1">Dashboard</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem" tabindex="-1">Keluar</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-500 hover:text-gray-700 px-3 py-2 rounded-md text-sm font-medium">Masuk</a>
                            <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-indigo-700">Daftar</a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>

        <div class="flex">
            <!-- Sidebar -->
            <div class="w-64 bg-white shadow-sm min-h-screen">
                <div class="p-4">
                    <!-- Home -->
                    <div class="mb-6">
                        <a href="{{ route('home') }}" class="flex items-center text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 px-3 py-2 rounded-md text-sm font-medium">
                            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                            </svg>
                            Beranda
                        </a>
                    </div>

                    <!-- Popular -->
                    <div class="mb-6">
                        <a href="{{ route('popular') }}" class="flex items-center text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 px-3 py-2 rounded-md text-sm font-medium">
                            <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                            Populer
                        </a>
                    </div>

                    <!-- Categories -->
                    <div class="mb-6">
                        <div class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Kategori</div>
                        
                        <!-- Fiksi -->
                        <div class="mb-4">
                            <button class="flex items-center justify-between w-full text-left text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 px-3 py-2 rounded-md text-sm font-medium" onclick="toggleCategory('fiksi')">
                                <span class="flex items-center">
                                    <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9 4.804A7.968 7.968 0 005.5 4c-1.255 0-2.443.29-3.5.804v10A7.969 7.969 0 015.5 14c1.669 0 3.218.51 4.5 1.385A7.962 7.962 0 0114.5 14c1.255 0 2.443.29 3.5.804v-10A7.968 7.968 0 0014.5 4c-1.255 0-2.443.29-3.5.804V14.5z" />
                                    </svg>
                                    Fiksi
                                </span>
                                <svg class="h-4 w-4 transform transition-transform" id="fiksi-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div class="ml-6 hidden" id="fiksi-subcategories">
                                <a href="{{ route('category.show', 'novel') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Novel</a>
                                <a href="{{ route('category.show', 'cerpen') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Cerpen</a>
                                <a href="{{ route('category.show', 'puisi') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Puisi</a>
                                <a href="{{ route('category.show', 'dongeng') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Dongeng</a>
                                <a href="{{ route('category.show', 'komik') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Komik</a>
                                <a href="{{ route('category.show', 'drama') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Drama</a>
                                <a href="{{ route('category.show', 'thriller') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Thriller</a>
                                <a href="{{ route('category.show', 'romantis') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Romantis</a>
                                <a href="{{ route('category.show', 'horor') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Horor</a>
                            </div>
                        </div>

                        <!-- Non-Fiksi -->
                        <div class="mb-4">
                            <button class="flex items-center justify-between w-full text-left text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 px-3 py-2 rounded-md text-sm font-medium" onclick="toggleCategory('non-fiksi')">
                                <span class="flex items-center">
                                    <svg class="mr-3 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Non-Fiksi
                                </span>
                                <svg class="h-4 w-4 transform transition-transform" id="non-fiksi-arrow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                            <div class="ml-6 hidden" id="non-fiksi-subcategories">
                                <a href="{{ route('category.show', 'biografi') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Biografi</a>
                                <a href="{{ route('category.show', 'buku-ilmiah') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Buku Ilmiah</a>
                                <a href="{{ route('category.show', 'karya-ilmiah') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Karya Ilmiah</a>
                                <a href="{{ route('category.show', 'ensiklopedia') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Ensiklopedia</a>
                                <a href="{{ route('category.show', 'kamus') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Kamus</a>
                                <a href="{{ route('category.show', 'atlas') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Atlas</a>
                                <a href="{{ route('category.show', 'buku-pendidikan') }}" class="block text-gray-600 hover:text-indigo-600 py-1 text-sm">Buku Pendidikan</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 p-8">
                {{ $slot }}
            </div>
        </div>
    </div>

    <script>
        function toggleCategory(category) {
            const subcategories = document.getElementById(category + '-subcategories');
            const arrow = document.getElementById(category + '-arrow');
            
            if (subcategories.classList.contains('hidden')) {
                subcategories.classList.remove('hidden');
                arrow.style.transform = 'rotate(180deg)';
            } else {
                subcategories.classList.add('hidden');
                arrow.style.transform = 'rotate(0deg)';
            }
        }

        // User dropdown toggle
        document.getElementById('user-menu-button')?.addEventListener('click', function() {
            const dropdown = this.nextElementSibling;
            dropdown.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.querySelector('[role="menu"]');
            const button = document.getElementById('user-menu-button');
            
            if (dropdown && !button.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>

    @livewireScripts
</body>
</html> 