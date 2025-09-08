@extends('layouts.app')

@section('content') 
<div class="w-layout-blockcontainer container-25 w-container">
    <div class="w-layout-blockcontainer w-container">
        <h1 class="heading-16">■カート内容</h1>
    </div>

    <ul role="list" class="w-list-unstyled">
        @forelse($carts as $cart)
            <li class="list-item">
                {{-- カートアイテムコンポーネント --}}
                <x-cart_item :product="$cart->product" :cartId="$cart->id" :delete="true" />
            </li>
        @empty
            <li class="list-item">
                <p>カートに商品はありません。</p>
            </li>
        @endforelse
    </ul>
</div>

<div class="w-layout-blockcontainer container-27 w-container">
    <a href="{{ route('index') }}" class="button-4 w-button">戻る</a>

    {{-- Stripe決済フォーム --}}
    <button id="checkout-button" class="button-4 w-button">
        決済する
    </button>

    <script src="https://js.stripe.com/v3/"></script>
    <script>
    const stripe = Stripe("{{ env('STRIPE_KEY') }}");

    document.getElementById('checkout-button').addEventListener('click', function () {
        fetch("{{ route('payment.checkout') }}", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-TOKEN": "{{ csrf_token() }}"
            },
            body: JSON.stringify({ amount: {{ $amount }} })
        })
        .then(response => response.json())
        .then(session => stripe.redirectToCheckout({ sessionId: session.id }))
        .then(result => {
            if (result.error) {
                alert(result.error.message);
            }
        })
        .catch(err => console.error(err));
    });
    </script>
</div>
@endsection
