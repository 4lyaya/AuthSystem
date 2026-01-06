@extends('layouts.auth')

@section('title', 'Create Account')

@section('content')
    <div class="min-h-[calc(100vh-8rem)] flex items-center justify-center py-8">
        <div class="w-full max-w-md">
            <!-- Logo and Heading -->
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-user-plus text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">
                    Create Your Account
                </h1>
                <p class="text-gray-600">
                    Join AuthSystem and get started today
                </p>
            </div>

            <!-- Register Form -->
            <form class="space-y-6" id="registerForm">
                @csrf

                <!-- Name Input -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                        Full Name
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                        <input id="name" name="name" type="text" autocomplete="name" required
                            class="pl-10 block w-full px-3 py-2.5 border border-gray-300 rounded-md 
                               bg-white text-gray-900 placeholder-gray-400
                               focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500
                               transition-colors"
                            placeholder="Enter your full name">
                    </div>
                    <div id="name-error" class="text-red-500 text-xs mt-1"></div>
                </div>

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

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">
                        Password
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
                            placeholder="Create a password">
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
                        Confirm Password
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
                            placeholder="Confirm your password">
                    </div>
                    <div id="password_confirmation-error" class="text-red-500 text-xs mt-1"></div>
                </div>

                <!-- Terms Agreement -->
                <div class="space-y-3">
                    <div class="flex items-start">
                        <div class="flex items-center h-5">
                            <input id="terms" name="terms" type="checkbox" required
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        </div>
                        <div class="ml-3 text-sm">
                            <label for="terms" class="font-medium text-gray-700">
                                I agree to the
                                <a href="#" class="text-blue-600 hover:text-blue-500 transition-colors">Terms of
                                    Service</a>
                                and
                                <a href="#" class="text-blue-600 hover:text-blue-500 transition-colors">Privacy
                                    Policy</a>
                            </label>
                        </div>
                    </div>
                    <div id="terms-error" class="text-red-500 text-xs mt-1 ml-7"></div>
                </div>

                <!-- Submit Button -->
                <div>
                    <button type="submit" id="registerBtn"
                        class="w-full flex justify-center items-center py-3 px-4 border border-transparent 
                           text-sm font-medium rounded-md text-white bg-blue-600 
                           hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 
                           transition-colors">
                        <i class="fas fa-user-plus mr-2"></i>
                        Create Account
                    </button>
                </div>
            </form>

            <!-- Divider -->
            <div class="mt-8">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500">
                            Or sign up with
                        </span>
                    </div>
                </div>

                <!-- Social Sign Up -->
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <button type="button"
                        class="w-full inline-flex justify-center items-center py-2.5 px-4 border border-gray-300 
                           rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 
                           hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 
                           transition-colors">
                        <i class="fab fa-google text-red-500 mr-2"></i>
                        Google
                    </button>
                    <button type="button"
                        class="w-full inline-flex justify-center items-center py-2.5 px-4 border border-gray-300 
                           rounded-md shadow-sm bg-white text-sm font-medium text-gray-700 
                           hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 
                           transition-colors">
                        <i class="fab fa-github text-gray-900 mr-2"></i>
                        GitHub
                    </button>
                </div>
            </div>

            <!-- Sign In Link -->
            <div class="mt-8 text-center">
                <p class="text-sm text-gray-600">
                    Already have an account?
                    <a href="{{ route('login') }}"
                        class="font-medium text-blue-600 hover:text-blue-500 transition-colors ml-1">
                        Sign in here
                    </a>
                </p>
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

        // Password strength indicator
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const strengthIndicator = document.getElementById('password-strength');

            if (!strengthIndicator) {
                const indicator = document.createElement('div');
                indicator.id = 'password-strength';
                indicator.className = 'text-xs mt-1';
                e.target.parentElement.parentElement.appendChild(indicator);
            }

            let strength = 0;
            let message = '';
            let color = 'text-gray-500';

            if (password.length >= 6) strength++;
            if (/[A-Z]/.test(password)) strength++;
            if (/[0-9]/.test(password)) strength++;
            if (/[^A-Za-z0-9]/.test(password)) strength++;

            switch (strength) {
                case 0:
                    message = 'Very weak';
                    color = 'text-red-500';
                    break;
                case 1:
                    message = 'Weak';
                    color = 'text-red-400';
                    break;
                case 2:
                    message = 'Fair';
                    color = 'text-yellow-500';
                    break;
                case 3:
                    message = 'Good';
                    color = 'text-blue-500';
                    break;
                case 4:
                    message = 'Strong';
                    color = 'text-green-500';
                    break;
            }

            strengthIndicator.innerHTML =
                `<i class="fas fa-shield-alt mr-1"></i> Strength: <span class="${color} font-medium">${message}</span>`;
        });

        // Form submission
        document.getElementById('registerForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const btn = document.getElementById('registerBtn');
            const originalBtnText = btn.innerHTML;

            // Reset errors
            document.querySelectorAll('[id$="-error"]').forEach(el => el.textContent = '');

            // Show loading
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Creating account...';
            btn.disabled = true;

            try {
                const response = await fetch('{{ route('register.post') }}', {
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
                        timer: 2000,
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
                            title: 'Registration Failed',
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
        document.querySelectorAll('#registerForm input').forEach(input => {
            input.addEventListener('focus', function() {
                const errorElement = document.getElementById(`${this.name}-error`);
                if (errorElement) {
                    errorElement.textContent = '';
                }
            });
        });
    </script>
@endsection
