@extends('layouts.app')
@section('content')
<div class="w-layout-blockcontainer container-22 w-container">
    <div class="w-form">
      <form action="{{ route('item.list') }}" method="get">
        <label for="field">ジャンル</label>
        <div class="w-layout-hflex">
            <select id="field" name="field" class="w-select">
              <option value="">全ジャンル</option>
              <option value="1">Tシャツ</option>
              <option value="2">Yシャツ</option>
              <option value="3">セーター</option>
              <option value="4">ロング</option>
              <option value="5">コート</option>
              <option value="6">ジャケット</option>
              <option value="7">パンツ</option>
              <option value="8">シューズ</option>
              <option value="9">アクセサリー</option>
            </select>
            <input type="submit" class="submit-button w-button" value="検索">
        </div>
      </form>
    </div>
</div>

<div class="w-layout-blockcontainer container-3 w-container item-grid">
    @foreach($products as $product)
        <div class="w-layout-blockcontainer container-9 w-container">
            <a href="{{ route('item.show', ['id' => $product->id]) }}">
                <x-item_component :product="$product" />
            </a>
        </div>
    @endforeach
</div>

<div class="w-layout-blockcontainer container-3 w-container paginate">
    {{ $products->links() }} <!-- Laravel ページネーション -->
</div>

@endsection
