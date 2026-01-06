@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
    <div class="min-h-[calc(100vh-8rem)] flex items-center justify-center py-8">
        <div class="w-full max-w-md">
            <!-- Logo and Heading -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-lock text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Set New Password
                </h1>
                <p class="text-gray-600">
                    Create a new password for your account
                </p>
            </div>

            <!-- Reset Password Form -->
            <form class="space-y-6" id="resetPasswordForm">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="token" value="{{ $token }}">

                <!-- New Password Input -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        New Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password" name="password" type="password" required
                            class="pl-10 pr-10 block w-full px-3 py-2.5 border border-gray-300 rounded-md 
                               bg-white text-gray-900 placeholder-gray-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               transition-colors"
                            placeholder="Enter new password">
                        <button type="button" onclick="togglePassword('password')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center">
                            <i id="password-toggle-icon"
                                class="fas fa-eye text-gray-400 hover:text-gray-600 cursor-pointer"></i>
                        </button>
                    </div>
                    <div id="password-error" class="text-red-500 text-xs mt-1"></div>
                    <p class="text-xs text-gray-500 mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Must be at least 6 characters long
                    </p>
                </div>

                <!-- Confirm Password Input -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">
                        Confirm New Password
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                            class="pl-10 block w-full px-3 py-2.5 border border-gray-300 rounded-md 
                               bg-white text-gray-900 placeholder-gray-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               transition-colors"
                            placeholder="Confirm new password">
                    </div>
                    <div id="password_confirmation-error" class="text-red-500 text-xs mt-1"></div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="resetPasswordBtn"
                        class="w-full flex justify-center items-center py-3 px-4 border border-transparent 
                           text-sm font-medium rounded-md text-white bg-blue-600 
                           hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 
                           transition-colors">
                        <i class="fas fa-save mr-2"></i>
                        Update Password
                    </button>
                </div>
            </form>

            <!-- Back to Login -->
            <div class="mt-8 text-center">
                <a href="{{ route('login') }}"
                    class="inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-500 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to login
                </a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById('password-toggle-icon');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        document.getElementById('resetPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const btn = document.getElementById('resetPasswordBtn');
            const originalBtnText = btn.innerHTML;

            // Reset errors
            document.querySelectorAll('[id$="-error"]').forEach(el => el.textContent = '');

            // Show loading
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Updating...';
            btn.disabled = true;

            try {
                const response = await fetch('{{ route('reset-password.post') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        background: '#f0f9ff',
                        iconColor: '#10b981'
                    });

                    Toast.fire({
                        icon: 'success',
                        title: data.message
                    }).then(() => {
                        window.location.href = data.redirect;
                    });
                } else {
                    if (data.errors) {
                        Object.keys(data.errors).forEach(key => {
                            const errorElement = document.getElementById(`${key}-error`);
                            if (errorElement) {
                                errorElement.textContent = data.errors[key][0];
                            }
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Reset Failed',
                            text: data.message,
                            confirmButtonColor: '#2563eb'
                        });
                    }
                }
            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Connection Error',
                    text: 'Unable to connect to the server. Please try again.',
                    confirmButtonColor: '#2563eb'
                });
            } finally {
                btn.innerHTML = originalBtnText;
                btn.disabled = false;
            }
        });

        // Remove error on input focus
        document.querySelectorAll('#resetPasswordForm input').forEach(input => {
            input.addEventListener('focus', function() {
                const errorElement = document.getElementById(`${this.name}-error`);
                if (errorElement) {
                    errorElement.textContent = '';
                }
            });
        });
    </script>
@endsection
