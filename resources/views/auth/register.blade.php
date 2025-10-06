<x-guest-layout>
    <div class="flex justify-center min-h-screen items-center bg-gray-100 px-4 login-bg-dark">
        <div class="w-full max-w-sm p-6 rounded-lg shadow-md space-y-6"
             style="background-color: #080C0E; color: rgba(255, 255, 255, 0.7);">

            <style>
                /* Form text, labels, and placeholders */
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
                <p class="text-sm">Create your account</p>
            </div>

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <!-- Name -->
                <div>
                    <x-input-label for="name" :value="__('Name')" />
                    <x-text-input id="name" class="block mt-1 w-full"
                                  type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                                  placeholder="Enter your name" />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input id="email" class="block mt-1 w-full"
                                  type="email" name="email" :value="old('email')" required autocomplete="username"
                                  placeholder="Enter your email" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
                <!-- Phone -->
                <div>
                    <x-input-label for="phone" :value="__('Phone')" />
                    <x-text-input id="phone" class="block mt-1 w-full"
                                  type="text" name="phone" :value="old('phone')" required autocomplete="phone"
                                  placeholder="Enter your phone" />
                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input id="password" class="block mt-1 w-full"
                                  type="password" name="password" required autocomplete="new-password"
                                  placeholder="Enter your password" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                    <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                  type="password" name="password_confirmation" required autocomplete="new-password"
                                  placeholder="Confirm your password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <!-- Hidden Ref -->
                <input type="hidden" name="ref" value="{{ request('ref') }}">

                <!-- Submit -->
                <div class="flex items-center justify-between mt-4">
                    <a class="underline text-sm hover:text-indigo-300" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>

                 {{-- <x-primary-button class="ms-3">
                    <i class="fa fa-user-plus mr-2"></i>
                    {{ __('Register') }}
                </x-primary-button> --}}
                <x-primary-button class="ms-3 flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 12h12" />
                        <path d="M15 8l6 4-6 4" />
                        <path d="M3 12h6" />
                    </svg>
                    {{ __('Register') }}
                </x-primary-button>



                </div>
            </form>

            <!-- OR divider -->
            <div class="flex items-center justify-center gap-2 text-sm mt-6">
                <hr class="w-full border-gray-300"> OR <hr class="w-full border-gray-300">
            </div>

            <!-- Google Register -->
            <a href="{{ route('google.redirect') }}"
               class="flex items-center justify-center w-full border border-gray-300 rounded-md px-4 py-2 text-sm hover:bg-gray-700 font-medium">
               <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google" class="w-5 h-5 mr-3">
                Continue with Google
            </a>

            <!-- Footer -->
            <div class="text-center text-xs pt-6">
                <a href="#" class="hover:underline">Terms of Use</a> &nbsp;|&nbsp;
                <a href="#" class="hover:underline">Privacy Policy</a>
            </div>
        </div>
    </div>
      <style>
        .login-bg-dark{
            background-color:#080C0E;
        }
    </style>
</x-guest-layout>
