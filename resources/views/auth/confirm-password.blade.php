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
                <p class="text-sm">Confirm your password</p>
            </div>

            <!-- Info Text -->
            <div class="mb-4 text-sm">
                {{ __('This is a secure area of the application. Please confirm your password before continuing.') }}
            </div>

            <!-- Password Confirmation Form -->
            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
                @csrf

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full"
                                  type="password" name="password" required autocomplete="current-password"
                                  placeholder="Enter your password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Submit -->
                <div class="flex justify-between mt-4">
                    <a href="{{ route('login') }}" class="underline text-sm hover:text-indigo-300">
                        {{ __('Back to Login') }}
                    </a>
                    <x-primary-button>
                        {{ __('Confirm') }}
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
