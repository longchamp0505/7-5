{{-- 商品画像 --}}
@if($product && $product->picture)
    <img src="{{ asset('storage/products/' . $product->picture) }}" sizes="80px" class="image-5">
@else
    <img src="{{ asset('images/noimage.png') }}" sizes="80px" class="image-5">
@endif

<div class="w-layout-vflex flex-block-3">
    {{-- 商品名リンク --}}
    <a href="{{ route('item.show', $product->id) }}" class="link-11">{{ $product->name }}</a>

    {{-- 価格 --}}
    <div class="text-block-5">￥{{ number_format($product->tax_included_price) }} (税込み)</div>

</div>

{{-- ゴミ箱アイコン --}}
@if(isset($delete) && $delete)
    <div class="w-layout-blockcontainer container-24 w-container">
        <form action="{{ route('cart.destroy', $cartId) }}" method="POST" onsubmit="this.querySelector('button').disabled=true;">
            @csrf
            @method('DELETE')
            <button type="submit" style="background:none;border:none;cursor:pointer;">
                <img src="{{ asset('images/gomi.png') }}" class="image-7">
            </button>
        </form>
    </div>
@endif
