@extends('layouts.app_login')
@section('content')
<div class="w-layout-blockcontainer container-34 w-container">
    <h1>■商品登録</h1>
</div>
<div class="w-layout-blockcontainer w-container">
    <div class="w-form">
      <form action="{{ isset($product) ? route('admin.items.update', $product->id) : route('admin.items.store') }}" 
            method="post" enctype="multipart/form-data">
          @csrf
          @if(isset($product))
              @method('PUT')
          @endif

          {{-- 商品名 --}}
          @error('name')
              <div style="color:red;">{{ $message }}</div>
          @enderror
          <label>商品名</label>
          <input class="w-input" maxlength="256" name="name" 
                value="{{ old('name', $product->name ?? '') }}">

          {{-- 税抜き値段 --}}
          @error('val')
              <div style="color:red;">{{ $message }}</div>
          @enderror
          <label>税抜き値段</label>
          <input class="w-input" maxlength="256" name="val" 
                value="{{ old('val', $product->val ?? '') }}">

          {{-- 説明 --}}
          @error('explanation')
              <div style="color:red;">{{ $message }}</div>
          @enderror
          <label>説明</label>
          <textarea maxlength="5000" name="explanation" class="w-input">{{ old('explanation', $product->explanation ?? '') }}</textarea>

          {{-- ジャンル --}}
          <label>ジャンル</label>
          <select name="genre" class="w-select">
              @foreach([
                  'Tシャツ', 'Yシャツ', 'セーター', 'ロング', 
                  'コート', 'ジャケット', 'パンツ', 'シューズ', 'アクセサリー'
              ] as $label)
                  <option value="{{ $label }}" 
                      {{ old('genre', $product->genre ?? '') == $label ? 'selected' : '' }}>
                      {{ $label }}
                  </option>
              @endforeach
          </select>


          {{-- 商品画像 --}}
          <label>商品画像</label>
          <input type="file" name="image" class="w-input" value="{{ old('image') }}">
          @if(isset($product) && $product->image)
              <input type="text" class="w-input" value="{{ $product->image }}" readonly>
          @endif

          <div class="div-block-10">
              <a href="{{ route('admin.index') }}" class="button-16 w-button">戻る</a>
              <input type="submit" class="submit-button-5 w-button" value="{{ isset($product) ? '更新' : '登録' }}">
          </div>
      </form>
    </div>
</div>
@endsection
