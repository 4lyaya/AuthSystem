@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 mb-2">
                            Welcome back, {{ Auth::user()->name }}! 👋
                        </h1>
                        <p class="text-gray-600">
                            Here's what's happening with your account today.
                        </p>
                    </div>
                    <div class="hidden sm:block">
                        <div class="px-4 py-2 bg-green-100 border border-green-200 rounded-lg">
                            <span class="text-green-700 font-semibold">
                                <i class="fas fa-check-circle mr-2"></i>Verified Account
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                <!-- Total Logins Card -->
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-blue-100 mr-4">
                            <i class="fas fa-calendar-check text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Total Logins</p>
                            <p class="text-2xl font-bold text-gray-900">42</p>
                        </div>
                    </div>
                </div>

                <!-- Account Security Card -->
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-green-100 mr-4">
                            <i class="fas fa-shield-alt text-green-600 text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Account Security</p>
                            <p class="text-2xl font-bold text-gray-900">100%</p>
                        </div>
                    </div>
                </div>

                <!-- Member Since Card -->
                <div class="bg-white rounded-lg border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="p-3 rounded-lg bg-blue-100 mr-4">
                            <i class="fas fa-clock text-blue-600 text-2xl"></i>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-500">Member Since</p>
                            <p class="text-2xl font-bold text-gray-900">{{ Auth::user()->created_at->format('M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg border border-gray-200 p-6 mb-8">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Recent Activity</h2>
                    <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-500">View all</a>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0 mr-4">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-sign-in-alt text-blue-600"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Successful Login</p>
                            <p class="text-sm text-gray-500">Just now • From {{ request()->ip() }}</p>
                        </div>
                    </div>

                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0 mr-4">
                            <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                <i class="fas fa-user-check text-green-600"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Profile Updated</p>
                            <p class="text-sm text-gray-500">2 days ago</p>
                        </div>
                    </div>

                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <div class="flex-shrink-0 mr-4">
                            <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                <i class="fas fa-envelope text-blue-600"></i>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-900">Email Verified</p>
                            <p class="text-sm text-gray-500">{{ Auth::user()->created_at->format('M d, Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-lg border border-gray-200 p-6">
                <h2 class="text-xl font-bold text-gray-900 mb-6">Quick Actions</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Edit Profile -->
                    <a href="{{ route('profile') }}"
                        class="flex flex-col items-center justify-center p-6 border border-blue-200 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-user-edit text-blue-600 text-xl"></i>
                        </div>
                        <p class="text-blue-700 font-semibold">Edit Profile</p>
                    </a>

                    <!-- Change Password -->
                    <a href="{{ route('forgot-password') }}"
                        class="flex flex-col items-center justify-center p-6 border border-green-200 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-3">
                            <i class="fas fa-key text-green-600 text-xl"></i>
                        </div>
                        <p class="text-green-700 font-semibold">Change Password</p>
                    </a>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="contents">
                        @csrf
                        <button type="submit"
                            class="flex flex-col items-center justify-center p-6 border border-red-200 bg-red-50 rounded-lg hover:bg-red-100 transition-colors cursor-pointer">
                            <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-3">
                                <i class="fas fa-sign-out-alt text-red-600 text-xl"></i>
                            </div>
                            <p class="text-red-700 font-semibold">Logout</p>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
