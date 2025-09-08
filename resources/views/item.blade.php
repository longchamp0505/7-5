@extends('layouts.app')

@section('content')
<div id="w-node-_70fc2f60-eebe-06fa-5f10-7db86abd4630-862eed34" class="w-layout-layout wf-layout-layout container-item">
    <div id="w-node-f77c6ce3-7280-b5af-e927-fd62fe027efb-862eed34" class="w-layout-cell">
        @if($product->picture)
            <img src="{{ asset('storage/products/' . $product->picture) }}" alt="{{ $product->name }}" loading="lazy" sizes="100vw" class="image-3">
        @else
            <img src="{{ asset('images/noimage.png') }}" alt="No Image" loading="lazy" sizes="100vw" class="image-3">
        @endif
    </div>

    <div id="w-node-_0effb395-4563-c85e-c5da-528ac83e50ce-862eed34" class="w-layout-cell">
        <div class="w-layout-vflex flex-block">
            <h1 class="heading-13">{{ $product->name }}</h1>
            <div class="text-block">￥{{ number_format($product->tax_included_price) }} (税込み)</div>
            <p class="paragraph">{{ $product->explanation }}</p>
        </div>
    </div>

    <div id="w-node-_661bc7f5-d78e-ac14-d24f-cf1bde5ce7da-862eed34" class="w-layout-cell">
        @if($product->genre === 'アクセサリー')
            <h1 class="heading-12">■アイテムを追加する</h1>
            <form id="cart-form-{{ $product->id }}" action="{{ route('cart.store') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <button type="submit" class="button w-button" onclick="disableButton(this)">
                    カートに追加する
                </button>
            </form>
        @else
            <h1 class="heading-12">■サイズ選択</h1>
            @foreach(['S', 'M', 'L', 'XL'] as $size)
                <div class="w-layout-hflex">
                    <h1 class="heading-{{ ['S'=>11,'M'=>10,'L'=>9,'XL'=>14][$size] }}">{{ $size }}</h1>
                    <form action="{{ route('cart.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <input type="hidden" name="size" value="{{ $size }}">
                        <button type="submit" class="button w-button" onclick="disableButton(this)">
                            カートに追加する
                        </button>
                    </form>
                </div>
            @endforeach
        @endif
    </div>
</div>

<script>
function disableButton(button) {
    button.disabled = true;
    button.innerText = "追加中...";
    button.form.submit();
}
</script>
@endsection
