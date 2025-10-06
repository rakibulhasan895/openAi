<x-guest-layout>
    <div class="flex justify-center min-h-screen items-center bg-gray-100 px-4">
        <div class="w-full max-w-sm p-6 rounded-lg shadow-md space-y-6"
             style="background-color: #080C0E; color: rgba(255, 255, 255, 0.7);">

            <style>
                /* Match form inputs, labels, and placeholders */
                input, select, textarea, button {
                    color: rgba(255, 255, 255, 0.7) !important;
                }
                button, .btn {
                    background-color: transparent !important;
                    border: 1px solid rgba(255, 255, 255, 0.3) !important;
                    padding: 8px 14px;
                    border-radius: 6px;
                    transition: background-color 0.2s ease-in-out;
                }
                button:hover, .btn:hover {
                    background-color: rgba(255, 255, 255, 0.1) !important;
                }
                label {
                    color: rgba(255, 255, 255, 0.7) !important;
                }
            </style>

            <!-- Branding -->
            <div class="text-center">
                <img src="{{ asset('public/images/roborotex-white-png.webp') }}" alt="Roborotex" style="width: 100%;">
                <p class="text-sm">Verify your email address</p>
            </div>

            <!-- Info Text -->
            <div class="mb-4 text-sm">
                {{ __('Thanks for signing up! Before getting started, please verify your account by giving the otp on the email body we just emailed to you. If you didn\'t receive the email, we can send you another.') }}
            </div>

            <!-- Status Message -->
            @if (session('status') == 'verification-link-sent')
                <div class="mb-4 font-medium text-sm text-green-400">
                    {{ __('A  OTP has been sent to the email address you provided during registration.') }}
                </div>
            @endif

            <!-- Actions -->
            <div class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-dark">
                <!-- Resend Email -->
                {{-- <form method="POST" action="{{ route('otp.verify') }}">
                    @csrf
                    <x-primary-button>
                        {{ __('Resend Verification Email') }}
                    </x-primary-button>
                </form> --}}

                <!-- Logout -->
                <form method="POST" action="{{ route('otp.verify') }}">
                    @csrf
                      <input type="hidden" name="email" value="{{ $email }}" required >


                    <input class="text-gray-900" style="background-color: #6b7280;" type="text" name="one_time_password" required autofocus>



                    <button type="submit" class="underline text-sm hover:text-indigo-300">
                        {{ __('Verify') }}
                    </button>

                    @if($errors->any())
                        <p style="color: red;">{{ $errors->first() }}</p>
                    @endif

                </form>
            </div>

            <!-- Footer -->
            <div class="text-center text-xs pt-6">
                <a href="#" class="hover:underline">Terms of Use</a> &nbsp;|&nbsp;
                <a href="#" class="hover:underline">Privacy Policy</a>
            </div>
        </div>
    </div>
</x-guest-layout>
