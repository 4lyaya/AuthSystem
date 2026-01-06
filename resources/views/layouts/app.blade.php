<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Authentication System')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="/favicon.ico">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- CSS -->
    @vite(['resources/css/app.css'])

    @yield('styles')
</head>

<body class="bg-gray-50 min-h-screen font-sans">
    <!-- Navigation -->
    @if (!request()->routeIs('login', 'register', 'forgot-password', 'reset-password'))
        <nav class="bg-white border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            <div class="w-8 h-8 bg-blue-600 rounded-md flex items-center justify-center mr-3">
                                <i class="fas fa-shield-alt text-white text-sm"></i>
                            </div>
                            <span class="text-xl font-semibold text-gray-900">AuthSystem</span>
                        </div>

                        <!-- Desktop Navigation -->
                        <div class="hidden sm:ml-8 sm:flex sm:space-x-4">
                            <a href="{{ route('dashboard') }}"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors {{ request()->routeIs('dashboard') ? 'text-blue-600 bg-blue-50' : '' }}">
                                <i class="fas fa-chart-line mr-2 text-sm"></i> Dashboard
                            </a>
                            <a href="{{ route('profile') }}"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors {{ request()->routeIs('profile') ? 'text-blue-600 bg-blue-50' : '' }}">
                                <i class="fas fa-user mr-2 text-sm"></i> Profile
                            </a>
                            <a href="#"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 hover:bg-blue-50 rounded-md transition-colors">
                                <i class="fas fa-cog mr-2 text-sm"></i> Settings
                            </a>
                        </div>
                    </div>

                    <!-- Desktop User Menu -->
                    <div class="hidden sm:flex sm:items-center space-x-4">
                        <!-- Notifications -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open"
                                class="relative p-2 text-gray-500 hover:text-gray-700 focus:outline-none">
                                <i class="fas fa-bell"></i>
                                <span
                                    class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">3</span>
                            </button>
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-10">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <h3 class="text-sm font-semibold text-gray-900">Notifications</h3>
                                </div>
                                <div class="max-h-60 overflow-y-auto">
                                    <a href="#" class="block px-4 py-3 hover:bg-gray-50 border-b border-gray-100">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-user-check text-blue-600 text-sm"></i>
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-gray-900">Profile Updated</p>
                                                <p class="text-xs text-gray-500">Your profile was updated successfully
                                                </p>
                                            </div>
                                        </div>
                                    </a>
                                    <a href="#" class="block px-4 py-3 hover:bg-gray-50">
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div
                                                    class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                                    <i class="fas fa-shield-alt text-green-600 text-sm"></i>
                                                </div>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-gray-900">Security Alert</p>
                                                <p class="text-xs text-gray-500">New login detected from Chrome</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <div class="px-4 py-2 border-t border-gray-100">
                                    <a href="#" class="text-sm text-blue-600 hover:text-blue-500 font-medium">View
                                        all notifications</a>
                                </div>
                            </div>
                        </div>

                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-3 focus:outline-none">
                                <div class="w-9 h-9 rounded-full bg-gray-200 flex items-center justify-center">
                                    <span
                                        class="text-gray-700 font-semibold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                </div>
                                <div class="hidden lg:block text-left">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                                </div>
                                <i class="fas fa-chevron-down text-gray-400 text-xs"></i>
                            </button>

                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-10">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm font-semibold text-gray-900">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                                </div>
                                <a href="{{ route('profile') }}"
                                    class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-user mr-3 text-gray-400"></i> My Profile
                                </a>
                                <a href="#"
                                    class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-cog mr-3 text-gray-400"></i> Account Settings
                                </a>
                                <a href="#"
                                    class="flex items-center px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-bell mr-3 text-gray-400"></i> Notifications
                                </a>
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="flex items-center px-4 py-2.5 text-sm text-red-600 hover:bg-gray-50 w-full text-left transition-colors">
                                        <i class="fas fa-sign-out-alt mr-3"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="flex items-center sm:hidden">
                        <button @click="isOpen = !isOpen"
                            class="p-2 text-gray-500 hover:text-gray-700 focus:outline-none">
                            <i :class="isOpen ? 'fas fa-times' : 'fas fa-bars'" class="text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- Mobile menu -->
                <div x-show="isOpen" class="sm:hidden border-t border-gray-200">
                    <div class="pt-2 pb-3 space-y-1">
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 {{ request()->routeIs('dashboard') ? 'text-blue-600 bg-blue-50' : '' }}">
                            <i class="fas fa-chart-line mr-3 text-gray-400"></i> Dashboard
                        </a>
                        <a href="{{ route('profile') }}"
                            class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50 {{ request()->routeIs('profile') ? 'text-blue-600 bg-blue-50' : '' }}">
                            <i class="fas fa-user mr-3 text-gray-400"></i> Profile
                        </a>
                        <a href="#"
                            class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50">
                            <i class="fas fa-cog mr-3 text-gray-400"></i> Settings
                        </a>
                    </div>
                    <div class="pt-4 pb-3 border-t border-gray-200">
                        <div class="flex items-center px-4">
                            <div class="flex-shrink-0">
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">
                                    <span
                                        class="text-gray-700 font-semibold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                </div>
                            </div>
                            <div class="ml-3">
                                <div class="text-base font-medium text-gray-900">{{ Auth::user()->name }}</div>
                                <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                            </div>
                        </div>
                        <div class="mt-3 space-y-1">
                            <a href="{{ route('profile') }}"
                                class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-user mr-3 text-gray-400"></i> My Profile
                            </a>
                            <a href="#"
                                class="flex items-center px-4 py-3 text-base font-medium text-gray-700 hover:bg-gray-50">
                                <i class="fas fa-cog mr-3 text-gray-400"></i> Settings
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="flex items-center px-4 py-3 text-base font-medium text-red-600 hover:bg-gray-50 w-full text-left">
                                    <i class="fas fa-sign-out-alt mr-3"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    @endif

    <!-- Main Content -->
    <main class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    @if (!request()->routeIs('login', 'register', 'forgot-password', 'reset-password'))
        <footer class="bg-white border-t border-gray-200 mt-12">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-gray-500 text-sm">
                        <i class="far fa-copyright mr-1"></i> {{ date('Y') }} AuthSystem. All rights reserved.
                    </div>
                    <div class="flex items-center space-x-6 mt-4 md:mt-0">
                        <a href="#" class="text-gray-400 hover:text-gray-600">
                            <i class="fab fa-github text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-gray-600">
                            <i class="fab fa-twitter text-lg"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-gray-600">
                            <i class="fab fa-linkedin text-lg"></i>
                        </a>
                        <div class="h-4 w-px bg-gray-300"></div>
                        <a href="#" class="text-sm text-gray-500 hover:text-gray-700">Privacy Policy</a>
                        <a href="#" class="text-sm text-gray-500 hover:text-gray-700">Terms of Service</a>
                        <a href="#" class="text-sm text-gray-500 hover:text-gray-700">Contact Us</a>
                    </div>
                </div>
            </div>
        </footer>
    @endif

    <!-- Scripts -->
    @vite(['resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- SweetAlert Notifications -->
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: false,
                    position: 'top-end',
                    toast: true,
                    background: '#f0f9ff',
                    iconColor: '#10b981'
                });
            });
        </script>
    @endif

    @if (session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: '{{ session('error') }}',
                    timer: 3000,
                    showConfirmButton: false,
                    position: 'top-end',
                    toast: true,
                    background: '#fef2f2',
                    iconColor: '#ef4444'
                });
            });
        </script>
    @endif

    @yield('scripts')
</body>

</html>
