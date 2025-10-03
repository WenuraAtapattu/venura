<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100 font-sans leading-normal">
    <div class="flex h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="hidden md:flex md:flex-shrink-0">
            <div class="flex flex-col w-64">
                <div class="flex flex-col flex-grow pt-5 overflow-y-auto bg-indigo-700 border-r">
                    <div class="flex items-center flex-shrink-0 px-4">
                        <span class="text-xl font-semibold text-white">{{ config('app.name') }} Admin</span>
                    </div>
                    <div class="flex flex-col flex-grow px-4 mt-5">
                        <nav class="flex-1 space-y-2">
                            <x-admin.nav-link href="{{ route('admin.dashboard') }}" :active="request()->routeIs('admin.dashboard')">
                                <x-icons.dashboard class="w-5 h-5" />
                                <span>Dashboard</span>
                            </x-admin.nav-link>
                            
                            <x-admin.nav-link href="{{ route('admin.products.index') }}" :active="request()->routeIs('admin.products.*')">
                                <x-icons.shopping-bag class="w-5 h-5" />
                                <span>Products</span>
                            </x-admin.nav-link>
                            
                            <x-admin.nav-link href="{{ route('admin.orders.index') }}" :active="request()->routeIs('admin.orders.*')">
                                <x-icons.shopping-cart class="w-5 h-5" />
                                <span>Orders</span>
                            </x-admin.nav-link>
                            
                            <x-admin.nav-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')">
                                <x-icons.users class="w-5 h-5" />
                                <span>Users</span>
                            </x-admin.nav-link>
                        </nav>
                    </div>
                    <div class="p-4">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full px-4 py-2 text-sm font-medium text-white rounded-md hover:bg-indigo-600 focus:outline-none focus:bg-indigo-600">
                                <x-icons.logout class="w-5 h-5 mr-3" />
                                <span>Logout</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex flex-col flex-1 overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between px-6 py-4">
                    <div class="flex items-center">
                        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 focus:outline-none lg:hidden">
                            <x-icons.menu class="w-6 h-6" />
                        </button>
                        <h1 class="ml-2 text-xl font-semibold text-gray-800">@yield('header')</h1>
                    </div>
                    <div class="flex items-center">
                        <div class="relative">
                            <button @click="dropdownOpen = !dropdownOpen" class="relative z-10 block w-8 h-8 overflow-hidden rounded-full shadow focus:outline-none">
                                <img class="object-cover w-full h-full" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}">
                            </button>
                            <div x-show="dropdownOpen" @click="dropdownOpen = false" class="fixed inset-0 z-10 w-full h-full" style="display: none;"></div>
                            <div x-show="dropdownOpen" class="absolute right-0 z-20 w-48 mt-2 overflow-hidden bg-white rounded-md shadow-xl" style="display: none;">
                                <a href="{{ route('profile.show') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-500 hover:text-white">Your Profile</a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="block w-full px-4 py-2 text-sm text-left text-gray-700 hover:bg-indigo-500 hover:text-white">
                                        Sign out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50">
                <div class="container px-6 py-8 mx-auto">
                    @if (session('success'))
                        <div class="p-4 mb-4 text-green-700 bg-green-100 border-l-4 border-green-500">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <x-icons.check-circle class="w-5 h-5" />
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="p-4 mb-4 text-red-700 bg-red-100 border-l-4 border-red-500">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <x-icons.exclamation-circle class="w-5 h-5" />
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    @livewireScripts
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('admin', () => ({
                sidebarOpen: false,
                dropdownOpen: false,
                
                closeOnEscape(e) {
                    if (e.key === 'Escape') {
                        this.dropdownOpen = false;
                    }
                },
                
                closeOnClickOutside(e) {
                    if (!this.$el.contains(e.target)) {
                        this.dropdownOpen = false;
                    }
                }
            }));
        });
    </script>
</body>
</html>