@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
    <div class="min-h-[calc(100vh-8rem)] flex items-center justify-center py-8">
        <div class="w-full max-w-md">
            <!-- Logo and Heading -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-key text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Reset Your Password
                </h1>
                <p class="text-gray-600">
                    Enter your email address and we'll send you a link to reset your password
                </p>
            </div>

            <!-- Forgot Password Form -->
            <form class="space-y-6" id="forgotPasswordForm">
                @csrf

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                        Email Address
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                        <input id="email" name="email" type="email" autocomplete="email" required
                            class="pl-10 block w-full px-3 py-2.5 border border-gray-300 rounded-md 
                               bg-white text-gray-900 placeholder-gray-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               transition-colors"
                            placeholder="Enter your email address">
                    </div>
                    <div id="email-error" class="text-red-500 text-xs mt-1"></div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="forgotPasswordBtn"
                        class="w-full flex justify-center items-center py-3 px-4 border border-transparent 
                           text-sm font-medium rounded-md text-white bg-blue-600 
                           hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 
                           transition-colors">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Send Reset Link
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

            <!-- Security Note -->
            <div class="mt-10 pt-8 border-t border-gray-200">
                <div class="text-center">
                    <p class="text-xs text-gray-500">
                        <i class="fas fa-shield-alt mr-1"></i>
                        We'll send you a secure link to reset your password
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('forgotPasswordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const btn = document.getElementById('forgotPasswordBtn');
            const originalBtnText = btn.innerHTML;

            // Reset errors
            document.querySelectorAll('[id$="-error"]').forEach(el => el.textContent = '');

            // Show loading
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Sending...';
            btn.disabled = true;

            try {
                const response = await fetch('{{ route('forgot-password.post') }}', {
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
                        window.location.href = '{{ route('login') }}';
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
                            title: 'Request Failed',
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
        document.querySelectorAll('#forgotPasswordForm input').forEach(input => {
            input.addEventListener('focus', function() {
                const errorElement = document.getElementById(`${this.name}-error`);
                if (errorElement) {
                    errorElement.textContent = '';
                }
            });
        });
    </script>
@endsection
