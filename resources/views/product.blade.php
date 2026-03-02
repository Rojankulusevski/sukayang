<div class="card product-card">

    <div class="card-img-top position-relative">
        <span class="badge bg-primary position-absolute m-2">IN STOCK</span>
        <img src="{{ asset('storage/' . $product->image) }}"
             class="img-fluid"
             alt="{{ $product->name }}">
    </div>

    <div class="card-body">

        <small class="text-muted">{{ $product->id }}</small>

        <h5 class="card-title">{{ $product->name }}</h5>

        <h4 class="text-primary">Rp {{ number_format($product->price) }}</h4>

        <hr>

        <div class="d-flex justify-content-between align-items-center">

            <small class="text-success">
                ● {{ $product->stock }} UNIT
            </small>

            {{-- ========================= --}}
            {{-- TOMBOL LOGIN / CART --}}
            {{-- ========================= --}}

            @guest
                {{-- Kalau belum login --}}
                <a href="{{ route('login') }}" class="btn btn-outline-primary">
                    LOGIN
                </a>
            @endguest

            @auth
                @if(auth()->user()->role === 'user')
                    {{-- Kalau login sebagai user --}}
                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            Add to Cart
                        </button>
                    </form>
                @endif
            @endauth

        </div>

        <div class="mt-3">
            <a href="{{ route('products.show', $product->id) }}" class="text-decoration-none">
                👁 Quick View
            </a>
        </div>

    </div>
</div>
