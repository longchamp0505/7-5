@props(['product'])

<img src="{{ asset('storage/products/' . $product->picture) }}" alt="{{ $product->name }}" class="image">

<div class="w-layout-vflex">
  <a href="{{ route('item.show', ['id' => $product->id]) }}">
    <h2 class="heading-2">{{ $product->name }}</h2>
  </a>
  <h2 class="heading-2">￥{{ number_format($product->tax_included_price) }} (税込み)</h2>
</div>
