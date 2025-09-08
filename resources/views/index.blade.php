@extends('layouts.app')
@section('content')
<h1 class="heading">Welcome to Educure apparel shop</h1>
<section class="section-2">
  <div class="w-layout-blockcontainer w-container">
    <h1 class="heading-5">■新規商品</h1>
  </div>
  <div class="w-layout-blockcontainer container-3 w-container top-product-grid">
    @foreach($products as $product)
      <div class="w-layout-blockcontainer container-9 w-container">
        <x-item_component :product="$product" />
      </div>
    @endforeach
  </div>
  <div class="w-layout-blockcontainer w-container">
    <a href="{{ route('item.list') }}" class="link">&lt;他の商品を見る</a>
  </div>
</section>
  <div class="w-layout-blockcontainer container-4 w-container">
    <h1 class="heading-6">■ジャンル</h1>
  </div>
  <div class="w-layout-blockcontainer container-3 w-container">
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/t-shirt.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 1]) }}" class="link-2">Tシャツ</a>
      </div>
    </div>
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/y-shirt.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 2]) }}" class="link-2">Yシャツ</a>
      </div>
    </div>
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/shirt.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 3]) }}" class="link-2">セーター</a>
      </div>
    </div>
  </div>

  <div class="w-layout-blockcontainer container-3 w-container">
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/long-t-shirt.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 4]) }}" class="link-2">ロング</a>
      </div>
    </div>
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/coat.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 5]) }}" class="link-2">コート</a>
      </div>
    </div>
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/jacket.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 6]) }}" class="link-2">ジャケット</a>
      </div>
    </div>
  </div>

  <div class="w-layout-blockcontainer container-3 w-container">
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/pants.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 7]) }}" class="link-2">パンツ</a>
      </div>
    </div>
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/shoes.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 8]) }}" class="link-2">シューズ</a>
      </div>
    </div>
    <div class="w-layout-blockcontainer container1 w-container">
      <div class="div-block">
        <img src="images/accessory.png" class="image-2">
        <a href="{{ route('item.list', ['field' => 9]) }}" class="link-2">アクセサリー</a>
      </div>
    </div>
  </div>
</section>
@endsection