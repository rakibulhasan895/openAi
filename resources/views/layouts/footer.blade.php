{{-- resources/views/components/site-footer.blade.php --}}
<style>
 footer.fixed-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background-color: #1E1E1E;
            color: #fff;
            text-align: center;
            padding: 0.75rem 1rem;
            font-weight: 600;
            z-index: 999;
        }
</style>
<footer class="bg-[#1E1E1E] text-white/70 fixed-footer">

    {{-- Bottom bar --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 text-center text-xs relative">
        <p>Copyright © {{ date('Y') }} - RoboRotex</p>

        {{-- Back to top --}}
        <button
            type="button"
            onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
            class="absolute bottom-6 right-6 inline-flex h-9 w-9 items-center justify-center rounded-md bg-white/10 hover:bg-white/20 text-white/80"
            aria-label="Back to top"
        >
            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M5 15l7-7 7 7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>
</footer>
