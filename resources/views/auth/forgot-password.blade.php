<x-guest-layout>
    <div class="flex justify-center min-h-screen items-center bg-gray-100 px-4">
        <div class="w-full max-w-sm p-6 rounded-lg shadow-md space-y-6" 
             style="background-color: #080C0E; color: rgba(255, 255, 255, 0.7);">

            <style>
                /* Match form inputs, labels, and placeholders */
                input, select, textarea {
                    color: rgba(255, 255, 255, 0.7) !important;
                    background-color: transparent !important;
                    border: 1px solid rgba(255, 255, 255, 0.3) !important;
                }
                input::placeholder, textarea::placeholder {
                    color: rgba(255, 255, 255, 0.5) !important;
                }
                label {
                    color: rgba(255, 255, 255, 0.7) !important;
                }
            </style>

            <!-- Branding -->
            <div class="text-center">
                <img src="{{ asset('public/images/roborotex-white-png.webp') }}" alt="Roborotex" style="width: 100%;">
                <p class="text-sm">Reset your password</p>
            </div>

            <!-- Info Text -->
            <div class="mb-4 text-sm">
                {{ __('Forgot your password? No problem. Just enter your email and we’ll send you a link to reset it.') }}
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Forgot Password Form -->
            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full"
                                  type="email" name="email" :value="old('email')" required autofocus
                                  placeholder="Enter your email" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Submit -->
                <div class="flex items-center justify-between mt-4">
                    <a href="{{ route('login') }}" class="underline text-sm hover:text-indigo-300">
                        {{ __('Back to Login') }}
                    </a>
                    <x-primary-button>
                        {{ __('Email Password Reset Link') }}
                    </x-primary-button>
                </div>
            </form>

            <!-- Footer -->
            <div class="text-center text-xs pt-6">
                <a href="#" class="hover:underline">Terms of Use</a> &nbsp;|&nbsp;
                <a href="#" class="hover:underline">Privacy Policy</a>
            </div>
        </div>
    </div>
</x-guest-layout>
