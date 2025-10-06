<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white/80 leading-tight">
            My Subscription
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($subscription)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
                <div class="bg-[#080C0E] border border-white/15 sm:rounded-lg">
                    <div class="p-4 border-b border-white/10">
                        <h1 class="font-medium text-white/85">{{ $subscription->package?->name }}</h1>
                    </div>

                    <div class="p-4 text-white/70">
                        <p>Price: <span class="text-white/90 font-semibold">{{ $subscription->package?->price }}</span></p>
                        <p>Start Date: <span class="text-white/90 font-semibold">{{ $subscription->start_date }}</span></p>
                        <p>End Date: <span class="text-white/90 font-semibold">{{ $subscription->end_date }}</span></p>
                        <p>Status: <span class="text-white/90 font-semibold">{{ $subscription->status }}</span></p>
                    </div>

                    <div class="p-4 flex gap-3">
                        <x-secondary-button x-data
                            x-on:click.prevent="$dispatch('open-modal', 'Cancel')"
                            class="border-white/30 text-white/80 hover:bg-white/10">
                            Cancel
                        </x-secondary-button>

                        <x-primary-button>
                            <a href="{{ route('pricing') }}">Upgrade</a>
                        </x-primary-button>
                    </div>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-3">
                <div class="bg-[#080C0E] border border-white/15 sm:rounded-lg">
                    <div class="p-4 border-b border-white/10">
                        <h1 class="font-medium text-white/85">No Subscription Found</h1>
                    </div>
                    <div class="p-4 text-white/70">
                        <p>You don’t have an active subscription yet.</p>
                        <div class="mt-4">
                            <x-primary-button>
                                <a href="{{ route('pricing') }}">View Plans</a>
                            </x-primary-button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Cancel Modal --}}
        <x-modal name="Cancel">
            <div class="px-4 py-4 bg-[#080C0E] text-white/80">
                <h2 class="text-lg font-medium text-white/85">Cancel Subscription</h2>
                <p class="py-2 text-white/70">Are you sure you want to cancel your subscription?</p>

                <div class="mt-4 flex items-center gap-3">
                    <x-secondary-button x-on:click="$dispatch('close')" class="border-white/30 text-white/80 hover:bg-white/10">
                        {{ __('Close') }}
                    </x-secondary-button>

                    <form method="POST" action="{{ route('cancel-subscription') }}" class="inline-block">
                        @csrf
                        <x-danger-button class="ml-0">
                            {{ __('Cancel Subscription') }}
                        </x-danger-button>
                    </form>
                </div>
            </div>
        </x-modal>
    </div>
</x-app-layout>
