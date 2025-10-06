<!-- Include Bootstrap 5 CSS & JS (if not included yet) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<style>
/* Your existing styles with minor progress bar styling */
.wizard-wrapper {
    max-width: 900px;
    margin: auto;
}

.wizard-card {
    background: radial-gradient(circle at top left, #1a1a2e, #0f0f1a);
    border-radius: 12px;
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    overflow: hidden;
}

.pricing-section {
    padding: 60px 20px;
    font-family: 'Poppins', sans-serif;
}

.wizard-header {
    background: linear-gradient(90deg, #4f46e5, #3b82f6);
    color: white;
    padding: 20px;
    text-align: center;
    border-bottom: 3px solid rgba(255, 255, 255, 0.1);
}

.wizard-header h2 {
    margin: 0;
    font-size: 1.6rem;
    font-weight: 600;
}

.nav-tabs {
    border-bottom: none;
    margin-top: 15px;
    display: flex;
    justify-content: center;
    gap: 10px;
}

.nav-tabs .nav-link {
    border: none;
    background: rgba(255, 255, 255, 0.15);
    color: white;
    font-weight: 500;
    padding: 12px 20px;
    border-radius: 30px;
    transition: all 0.3s ease;
}

.nav-tabs .nav-link:hover {
    background: rgba(255, 255, 255, 0.3);
}

.nav-tabs .nav-link.active {
    background: linear-gradient(90deg, #4f46e5, #3b82f6);
    color: white;
    font-weight: 600;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.2);
}

.tab-content {
    padding: 25px;
    animation: fadeIn 0.4s ease-in-out;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

input[type="text"],
input[type="email"],
input[type="password"] {
    background: #f9fafb;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 10px;
    font-size: 0.95rem;
    width: 100%;
    transition: 0.3s;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="password"]:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 5px rgba(59, 130, 246, 0.3);
    background: #fff;
}

.x-primary-button {
    background: linear-gradient(90deg, #4f46e5, #3b82f6) !important;
    color: white !important;
    border: none !important;
    border-radius: 8px !important;
    padding: 10px 18px !important;
    transition: 0.3s ease;
}

.x-primary-button:hover {
    background: linear-gradient(90deg, #4338ca, #2563eb) !important;
}

.x-danger-button {
    background: linear-gradient(90deg, #dc2626, #b91c1c) !important;
    color: white !important;
    border-radius: 8px !important;
    padding: 10px 18px !important;
}

.x-danger-button:hover {
    background: linear-gradient(90deg, #b91c1c, #7f1d1d) !important;
}

.x-secondary-button {
    background: #e5e7eb !important;
    color: #111827 !important;
    border-radius: 8px !important;
    padding: 10px 18px !important;
}

.x-secondary-button:hover {
    background: #d1d5db !important;
}

.text-green-400 {
    color: #22c55e !important;
    font-weight: 500;
}

.text-white\/70 {
    color: rgba(255, 255, 255, 0.7) !important;
}

#step3 h2 {
    color: #111827;
    font-weight: 600;
}

#step3 p {
    color: #4b5563;
}

/* Progress Bar Styling */
.progress {
    height: 6px;
    background-color: #d1d5db;
    border-radius: 10px;
    margin-bottom: 20px;
    max-width: 700px;
    margin-left: auto;
    margin-right: auto;
}

.progress-bar {
    background: linear-gradient(90deg, #4f46e5, #3b82f6);
    transition: width 0.4s ease;
}
</style>

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white/80 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

<div class="pricing-section">
    <div class="wizard-card wizard-wrapper">
        <!-- Tabs -->
        <ul class="nav nav-tabs" id="profileTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="step1-tab" data-bs-toggle="tab" data-bs-target="#step1" type="button" role="tab" aria-controls="step1" aria-selected="true">Profile Information</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="step2-tab" data-bs-toggle="tab" data-bs-target="#step2" type="button" role="tab" aria-controls="step2" aria-selected="false">Update Password</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="step3-tab" data-bs-toggle="tab" data-bs-target="#step3" type="button" role="tab" aria-controls="step3" aria-selected="false">Delete Account</button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content" id="profileTabContent">

            <!-- Step 1 -->
            <div class="tab-pane fade show active" id="step1" role="tabpanel" aria-labelledby="step1-tab">
                <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                    @csrf
                </form>

                <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
                    @csrf
                    @method('patch')

                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
                            :value="old('name', $user->name)" required autofocus autocomplete="name" />
                        <x-input-error class="mt-2" :messages="$errors->get('name')" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email')" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
                            :value="old('email', $user->email)" required autocomplete="username" />
                        <x-input-error class="mt-2" :messages="$errors->get('email')" />

                        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                            <div>
                                <p class="text-sm mt-2 text-white/80">
                                    {{ __('Your email address is unverified.') }}
                                    <button form="send-verification"
                                        class="underline text-sm text-indigo-300 hover:text-indigo-200 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-0 focus:ring-indigo-500">
                                        {{ __('Click here to re-send the verification email.') }}
                                    </button>
                                </p>

                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-2 font-medium text-sm text-green-400">
                                        {{ __('A new verification link has been sent to your email address.') }}
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-primary next-step">Save</button>
                    </div>
                </form>
            </div>

            <!-- Step 2 -->
            <div class="tab-pane fade" id="step2" role="tabpanel" aria-labelledby="step2-tab">
                <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
                    @csrf
                    @method('put')

                    <div>
                        <x-input-label for="update_password_current_password" :value="__('Current Password')" />
                        <x-text-input id="update_password_current_password" name="current_password" type="password"
                                      class="mt-1 block w-full" autocomplete="current-password" />
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="update_password_password" :value="__('New Password')" />
                        <x-text-input id="update_password_password" name="password" type="password"
                                      class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
                        <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password"
                                      class="mt-1 block w-full" autocomplete="new-password" />
                        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <button type="submit" class="btn btn-primary next-step">Save</button>
                    </div>
                </form>
            </div>

            <!-- Step 3 -->
            <div class="tab-pane fade" id="step3" role="tabpanel" aria-labelledby="step3-tab">
                <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
                    @csrf
                    @method('delete')

                    <h2 class="text-lg font-medium text-gray-900">
                        {{ __('Are you sure you want to delete your account?') }}
                    </h2>

                    <p class="mt-1 text-sm text-gray-600">
                        {{ __('Once your account is deleted, all of its resources and data will be permanently deleted. Please enter your password to confirm you would like to permanently delete your account.') }}
                    </p>

                    <div class="mt-6">
                        <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />
                        <x-text-input id="password" name="password" type="password" class="mt-1 block w-3/4"
                                      placeholder="{{ __('Password') }}" />
                        <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
                    </div>

                    <div class="d-flex justify-content-between mt-6">
                        <button type="submit" class="btn btn-danger">Delete Account</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
</x-app-layout>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabTriggerList = [].slice.call(document.querySelectorAll('#profileTab button'))
    const tabs = tabTriggerList.map(tabTriggerEl => new bootstrap.Tab(tabTriggerEl))

    function activateTabByIndex(index) {
        if (index < 0 || index >= tabs.length) return
        tabs[index].show()
        updateProgressBar(index)
    }

    function updateProgressBar(index) {
        // There are 3 tabs, so 33%, 66%, 100%
        const percent = ((index + 1) / tabs.length) * 100
        document.getElementById('progressBar').style.width = percent + '%'
    }

    // Next buttons
    document.querySelectorAll('.next-step').forEach(button => {
        button.addEventListener('click', () => {
            // Find current active tab index
            const activeIndex = tabTriggerList.findIndex(tabBtn => tabBtn.classList.contains('active'))
            const nextIndex = activeIndex + 1
            if(nextIndex < tabs.length) {
                activateTabByIndex(nextIndex)
            }
        })
    })

    // Previous buttons
    document.querySelectorAll('.prev-step').forEach(button => {
        button.addEventListener('click', () => {
            const activeIndex = tabTriggerList.findIndex(tabBtn => tabBtn.classList.contains('active'))
            const prevIndex = activeIndex - 1
            if(prevIndex >= 0) {
                activateTabByIndex(prevIndex)
            }
        })
    })

    // Initialize progress bar
    const initialIndex = tabTriggerList.findIndex(tabBtn => tabBtn.classList.contains('active'))
    updateProgressBar(initialIndex)
});
</script>
