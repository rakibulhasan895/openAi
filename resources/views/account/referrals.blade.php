<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white/80 leading-tight">
            My Referrals
        </h2>
    </x-slot>

    {{-- local theme hardeners to guarantee exact match --}}
    <style>
        :root {
            --rtx-bg: #080C0E;
            --rtx-text: rgba(255,255,255,0.7);
            --rtx-text-strong: rgba(255,255,255,0.85);
            --rtx-text-soft: rgba(255,255,255,0.6);
            --rtx-border: rgba(255,255,255,0.15);
            --rtx-border-strong: rgba(255,255,255,0.3);
        }
        .rtx-page, .rtx-page * { color: var(--rtx-text) !important; }
        .rtx-card {
            background: var(--rtx-bg) !important;
            border: 1px solid var(--rtx-border) !important;
            border-radius: .5rem;
        }
        .rtx-card-header {
            border-bottom: 1px solid var(--rtx-border);
            color: var(--rtx-text-strong) !important;
        }
        .rtx-link { color: #a5b4fc !important; }
        .rtx-link:hover { color: #c7d2fe !important; }
        .rtx-btn {
            background: transparent;
            border: 1px solid var(--rtx-border-strong);
            color: var(--rtx-text);
            border-radius: .5rem;
            padding: .5rem .9rem;
        }
        .rtx-btn:hover { background: rgba(255,255,255,0.08); }
        .rtx-btn--primary {
            background: #4f46e5; /* indigo-600 */
            border-color: transparent;
            color: #fff !important;
        }
        .rtx-btn--primary:hover { background: #6366f1; } /* indigo-500 */
        .rtx-table thead { color: var(--rtx-text-strong); }
        .rtx-table th, .rtx-table td { border-color: var(--rtx-border) !important; }
        .rtx-table tbody tr:hover { background: rgba(255,255,255,0.05); }
    </style>

    <div class="rtx-page py-6 sm:py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-3">

            {{-- Referral link card --}}
            @php $refUrl = route('register', ['referral_code' => auth()->user()->referral_code]); @endphp
            <div class="rtx-card p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                    <p class="text-sm sm:text-base">
                        <span class="font-medium" style="color: var(--rtx-text-strong) !important;">Your Referral Link:</span>
                        <span id="refLink" class="font-semibold break-all" style="color:#fff !important;">{{ $refUrl }}</span>
                    </p>
                    <button
                        onclick="navigator.clipboard.writeText('{{ $refUrl }}'); this.innerText='Copied!'; setTimeout(()=>this.innerText='Copy',1500)"
                        class="rtx-btn text-sm">
                        Copy
                    </button>
                </div>
            </div>

            {{-- Quick stats --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <div class="rtx-card">
                    <div class="rtx-card-header p-4">
                        <h3 class="font-medium">Referrals</h3>
                    </div>
                    <div class="p-4">
                        <p>Total Referrals:
                            <span class="font-semibold" style="color:#fff !important;">{{ $referrals->count() }}</span>
                        </p>
                    </div>
                </div>

                <div class="rtx-card">
                    <div class="rtx-card-header p-4">
                        <h3 class="font-medium">Earnings</h3>
                    </div>
                    <div class="p-4">
                        <p>Total Earnings:
                            <span class="font-semibold" style="color:#fff !important;">{{ $referrals->sum('referral_bonus') }}</span>
                        </p>
                    </div>
                </div>
            </div>

            {{-- Table --}}
            <div class="rtx-card overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="rtx-table w-full text-left border-collapse">
                        <thead class="text-xs sm:text-sm uppercase tracking-wide border-b">
                            <tr>
                                <th class="px-4 py-3 border-b">ID</th>
                                <th class="px-4 py-3 border-b">Date</th>
                                <th class="px-4 py-3 border-b">Name</th>
                                <th class="px-4 py-3 border-b">Email</th>
                                <th class="px-4 py-3 border-b">Referral Code</th>
                                <th class="px-4 py-3 border-b">Earning Bonus</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y" style="border-color: var(--rtx-border);">
                            @forelse ($referrals as $referral)
                                <tr>
                                    <td class="px-4 py-3 border-b">{{ $referral->id }}</td>
                                    <td class="px-4 py-3 border-b">{{ $referral->created_at->format('d-m-Y') }}</td>
                                    <td class="px-4 py-3 border-b">{{ $referral->name }}</td>
                                    <td class="px-4 py-3 border-b">{{ $referral->email }}</td>
                                    <td class="px-4 py-3 border-b font-mono" style="color: var(--rtx-text-strong) !important;">
                                        {{ $referral->referral_code }}
                                    </td>
                                    <td class="px-4 py-3 border-b">{{ $referral->referral_bonus }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center" style="color: var(--rtx-text-soft) !important;">
                                        No referrals yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- actions row (optional) --}}
                <div class="p-4 border-t" style="border-color: var(--rtx-border);">
                    <a href="{{ route('pricing') }}" class="rtx-btn rtx-btn--primary text-sm">Get More Referrals</a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
