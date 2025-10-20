@extends('layouts.app')
@section('title', 'Ask OpenAI')

@section('content')
    <div class="page-wrap">



        <!-- Hero Section -->
        <div class="hero text-center py-5">
            <h1 class="hero-title">Ask OpenAI</h1>
        </div>

        
        <!-- Simulation Results -->
        <div id="simulationResults" class="container-fluid px-4 py-2">
            @if (session('result'))
                <div class="row justify-content-center mb-4">
                    <div class="col-md-8">
                        <div class="card card-hover">
                            <div class="card-body">
                                <div class="fc-title">{{ session('result')->query }}</div>
                                <div class="fc-sub">{{ session('result')->response }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            {{-- @elseif(isset($simulations) && $simulations->count())
                <div class="row justify-content-center mb-4">
                    @foreach ($simulations as $simulation)
                        <div class="col-md-8">
                            <div class="card card-hover">
                                <div class="card-body">
                                    <div class="fc-title">{{ $simulation->query }}</div>
                                    <div class="fc-sub">{{ $simulation->response }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div> --}}
            @elseif(request('search'))
                <div class="row justify-content-center mb-4">
                    <div class="col-12 text-center">
                        <p>No simulations found for "<strong>{{ request('search') }}</strong>".</p>
                    </div>
                </div>
            @endif
        </div>

    </div>

    <!-- Bottom Input Bar -->
    <div class="bottom-input-bar">
        <div class="container-fluid">
            {{-- <form id="chatForm" class="row g-3 align-items-center" method="POST" action="{{ route('simulations.ask') }}">
                @csrf
                <div class="col-auto">
                    <button class="btn btn-settings" type="button" id="btnSettings"><i
                            class="fa-solid fa-gear"></i></button>
                </div>
                <div class="col">
                    <input id="chatInput" name="query" class="form-control input-chat"
                        placeholder="Ask Omega Nova anything..." required />
                </div>
                <div class="col-auto">
                    <button class="btn btn-send" type="submit" id="btnSend" disabled><i
                            class="fa-regular fa-paper-plane me-2"></i> Send</button>
                </div>
            </form> --}}
            <form method="POST" action="{{ route('simulations.ask') }}" class="mt-3">
                @csrf

                <div class="row g-3 align-items-center input-group">
                    <div class="col-auto">
                        <button class="btn btn-settings" type="button" id="btnSettings"><i
                                class="fa-solid fa-gear"></i></button>
                    </div>
                    <input type="text" name="query" class="form-control" placeholder="Ask Omega Nova..." required>
                    <div class="col-auto">
                        <button class="btn btn-send" type="submit" id="btnSend" ><i
                                class="fa-regular fa-paper-plane me-2"></i> Send</button>
                    </div>
                </div>
            </form>

        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const chatInput = document.getElementById('chatInput');
            const btnSend = document.getElementById('btnSend');
            const form = document.getElementById('chatForm');
            const resultsContainer = document.getElementById('simulationResults');

            // Enable send button only if typing
            chatInput.addEventListener('input', () => {
                btnSend.disabled = chatInput.value.trim() === '';
            });

            // AJAX submit
            form.addEventListener('submit', function(e) {
                e.preventDefault();

                const query = chatInput.value.trim();
                if (!query) return;

                btnSend.disabled = true;

                fetch("{{ route('simulations.ask') }}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': "{{ csrf_token() }}",
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            query: query
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        // Prepend new result
                        const container = document.createElement('div');
                        container.classList.add('row', 'justify-content-center', 'mb-4');
                        container.innerHTML = `
                <div class="col-md-8">
                    <div class="card card-hover">
                        <div class="card-body">
                            <div class="fc-title">${data.query}</div>
                            <div class="fc-sub">${data.response}</div>
                        </div>
                    </div>
                </div>`;
                        resultsContainer.prepend(container);

                        chatInput.value = '';
                        btnSend.disabled = true;
                    })
                    .catch(err => {
                        console.error(err);
                        btnSend.disabled = false;
                    });
            });
        });
    </script>
@endpush
