<style>

/* Container */
.pricing-section {
    padding: 60px 20px;
    color: white;
    text-align: center;
    font-family: 'Poppins', sans-serif;
}

/* Titles */
.pricing-title {
    font-size: 2.5rem;
    font-weight: bold;
    background: linear-gradient(90deg, #e66fff, #ff8d6f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
.pricing-title span {
    color: #fff;
    -webkit-text-fill-color: initial;
}
.pricing-subtitle {
    font-size: 1rem;
    color: #aaa;
    margin-bottom: 40px;
}

/* Grid */
.pricing-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    max-width: 1100px;
    margin: auto;
}

/* Card */
.pricing-card {
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(255, 255, 255, 0.15);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.4);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.pricing-card:hover {
    transform: translateY(-5px);
    transition: 0.3s ease;
}

/* Plan name & price */
.plan-name {
    font-size: 1.5rem;
    margin-bottom: 10px;
}
.plan-desc {
    font-size: 0.9rem;
    color: #bbb;
}
.plan-price {
    margin: 25px 0;
}
.price-amount {
    font-size: 2.5rem;
    font-weight: bold;
}
.price-duration {
    color: #aaa;
    font-size: 1rem;
}

/* Features */
.plan-features {
    list-style: none;
    padding: 0;
    text-align: left;
    margin: 20px 0;
}
.plan-features li {
    margin-bottom: 10px;
    padding-left: 25px;
    position: relative;
}
.plan-features li::before {
    content: '✔';
    color: #4ade80;
    position: absolute;
    left: 0;
}

/* Buttons */
.btn {
    display: inline-block;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 25px;
    font-size: 0.9rem;
    transition: 0.3s;
    text-align: center;
}
.btn-get-started {
    background: #a855f7;
    color: white;
}
.btn-get-started:hover {
    background: #9333ea;
}
.btn-subscribe {
    background: #3b82f6;
    color: white;
}
.btn-subscribe:hover {
    background: #2563eb;
}

/* Special plan highlights */
.premium {
    border: 2px solid #a855f7;
}
.enterprise {
    border: 2px solid #3b82f6;
}


</style>


<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white/80 leading-tight">
            Pricing Plan
        </h2>
    </x-slot>

    <div class="pricing-section">
    <h1 class="pricing-title">Choose <span>your</span> plan</h1>
    <p class="pricing-subtitle">Unlock endless possibilities</p>

    <div class="pricing-grid">
        @foreach($packages as $package)
            <div class="pricing-card {{ strtolower($package->name) }}">
                <h3 class="plan-name">{{ $package->name }}</h3>
                <p class="plan-desc">{{ $package->description }}</p>

                <div class="plan-price">
                    <span class="price-amount">${{ $package->price }}</span>
                    <span class="price-duration">/{{ $package->duration }}</span>
                </div>

                <ul class="plan-features">
                    <li>Individual configuration</li>
                    <li>No setup, or hidden fees</li>
                    <li>Team size: <strong>1 developer</strong></li>
                    <li>Premium support: <strong>6 months</strong></li>
                    <li>Free updates: <strong>6 months</strong></li>
                </ul>

                <div class="plan-buttons">
                    <a href="#" class="btn btn-get-started">Get started</a>

                    @if(empty($activeSubscription))
                        <a href="{{ route('packages.purchase', $package->id) }}" class="btn btn-subscribe">Subscribe</a>
                    @else
                        <a href="{{ route('packages.purchase', ['id' => $package->id, 'upgrade' => 1]) }}" class="btn btn-subscribe">Upgrade</a>
                    @endif
                </div>
            </div>
        @endforeach
    </div>
</div>

</x-app-layout>
