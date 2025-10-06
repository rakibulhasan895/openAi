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
                <p class="text-sm">Set your new password</p>
            </div>

            <!-- Reset Password Form -->
            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full"
                                  type="email" name="email"
                                  :value="old('email', $request->email)" required autofocus autocomplete="username"
                                  placeholder="Enter your email" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full"
                                  type="password" name="password" required autocomplete="new-password"
                                  placeholder="Enter new password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                  type="password" name="password_confirmation" required autocomplete="new-password"
                                  placeholder="Confirm new password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Submit -->
                <div class="flex items-center justify-between mt-4">
                    <a href="{{ route('login') }}" class="underline text-sm hover:text-indigo-300">
                        {{ __('Back to Login') }}
                    </a>
                    <x-primary-button>
                        {{ __('Reset Password') }}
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
