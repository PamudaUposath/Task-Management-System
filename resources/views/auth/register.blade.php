@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">Create your account</h2>
        </div>
        <form class="mt-8 space-y-6" method="POST" action="{{ route('register') }}" novalidate>
            @csrf
            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="name" class="sr-only">Name</label>
                    <input id="name" name="name" type="text" autocomplete="name" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-t-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" placeholder="Name" value="{{ old('name') }}">
                </div>
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required class="appearance-none rounded-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" placeholder="Email address" value="{{ old('email') }}">
                </div>
                <div class="relative">
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required class="appearance-none rounded-none relative block w-full px-3 py-2 pr-10 border border-gray-300 placeholder-gray-500 text-gray-900 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" placeholder="Password">
                    <button type="button" onclick="togglePassword('password', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 focus:outline-none" style="z-index: 20;">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            <path class="eye-closed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" style="display: none;" />
                        </svg>
                    </button>
                </div>
                <div class="relative">
                    <label for="password_confirmation" class="sr-only">Confirm Password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required class="appearance-none rounded-none relative block w-full px-3 py-2 pr-10 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-b-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 focus:z-10 sm:text-sm" placeholder="Confirm Password">
                    <button type="button" onclick="togglePassword('password_confirmation', this)" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-500 hover:text-gray-700 focus:outline-none" style="z-index: 20;">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path class="eye-open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            <path class="eye-closed" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" style="display: none;" />
                        </svg>
                    </button>
                </div>
            </div>

            @error('name')
                <div class="text-red-500 text-sm">{{ $message }}</div>
            @enderror
            @error('email')
                <div class="text-red-500 text-sm">{{ $message }}</div>
            @enderror
            @error('password')
                <div class="text-red-500 text-sm">{{ $message }}</div>
            @enderror

            <div>
                <button type="submit" class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Register
                </button>
            </div>

            <div class="text-center">
                <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-500">Already have an account? Login</a>
            </div>
        </form>

        <script>
            function togglePassword(fieldId, button) {
                const field = document.getElementById(fieldId);
                const eyeOpen = button.querySelectorAll('.eye-open');
                const eyeClosed = button.querySelectorAll('.eye-closed');
                
                if (field.type === 'password') {
                    field.type = 'text';
                    eyeOpen.forEach(el => el.style.display = 'none');
                    eyeClosed.forEach(el => el.style.display = 'block');
                } else {
                    field.type = 'password';
                    eyeOpen.forEach(el => el.style.display = 'block');
                    eyeClosed.forEach(el => el.style.display = 'none');
                }
            }

            document.addEventListener('DOMContentLoaded', function() {
                const form = document.querySelector('form');
                const requiredFields = form.querySelectorAll('[required]');
                const emailField = document.getElementById('email');
                const passwordField = document.getElementById('password');
                const passwordConfirmField = document.getElementById('password_confirmation');

                // Remove highlight on input
                requiredFields.forEach(field => {
                    field.addEventListener('input', function() {
                        this.classList.remove('field-error');
                    });
                });

                form.addEventListener('submit', function(e) {
                    let isValid = true;
                    let firstInvalidField = null;
                    let errorMessage = '';

                    requiredFields.forEach(field => {
                        field.classList.remove('field-error');
                        if (!field.value.trim()) {
                            field.classList.add('field-error');
                            if (!firstInvalidField) {
                                firstInvalidField = field;
                                errorMessage = 'Please fill in all required fields.';
                            }
                            isValid = false;
                        }
                    });

                    // Check email format
                    if (emailField.value.trim() && !emailField.checkValidity()) {
                        emailField.classList.add('field-error');
                        if (!firstInvalidField) firstInvalidField = emailField;
                        errorMessage = 'Please enter a valid email address.';
                        isValid = false;
                    }

                    // Check password match
                    if (passwordField.value && passwordConfirmField.value && 
                        passwordField.value !== passwordConfirmField.value) {
                        passwordField.classList.add('field-error');
                        passwordConfirmField.classList.add('field-error');
                        if (!firstInvalidField) firstInvalidField = passwordConfirmField;
                        errorMessage = 'Passwords do not match.';
                        isValid = false;
                    }

                    if (!isValid) {
                        e.preventDefault();
                        showToast(errorMessage, 'error');
                        if (firstInvalidField) firstInvalidField.focus();
                        return false;
                    }
                });
            });
        </script>
    </div>
</div>
@endsection