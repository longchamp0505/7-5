@extends('layouts.app_login')
@section('content')  
<div class="w-layout-blockcontainer container-36 w-container">
    <h1>■ユーザー登録</h1>
</div>
<div class="w-layout-blockcontainer container-35 w-container">
    <div class="w-form">

        {{-- 新規 or 編集で action と method を切り替え --}}
        <form action="{{ isset($user) ? route('admin.users.update', ['type' => $type, 'id' => $user->id]) : route('admin.users.store') }}" method="POST">
            @csrf
            @if(isset($user))
                @method('PUT')
                {{-- 編集時は種別をhiddenで送る --}}
                <input type="hidden" name="type" value="{{ $type }}">
            @endif

            @error('name')
                <div class="error" style="color:red">{{ $message }}</div>
            @enderror
            <label>ユーザー名</label>
            <input class="w-input" maxlength="256" name="name" value="{{ old('name', $user->name ?? '') }}">

            @error('email')
                <div class="error" style="color:red">{{ $message }}</div>
            @enderror
            <label>メールアドレス</label>
            <input class="w-input" maxlength="256" name="email" value="{{ old('email', $user->email ?? '') }}">

            @error('tel')
                <div class="error" style="color:red">{{ $message }}</div>
            @enderror
            <label>電話番号</label>
            <input class="w-input" maxlength="256" name="tel" value="{{ old('tel', $user->tel ?? '') }}">

            @error('post')
                <div class="error" style="color:red">{{ $message }}</div>
            @enderror
            <label>郵便番号</label>
            <input class="w-input" maxlength="256" name="post" value="{{ old('post', $user->post ?? '') }}">

            @error('address')
                <div class="error" style="color:red">{{ $message }}</div>
            @enderror
            <label>住所</label>
            <input class="w-input" maxlength="256" name="address" value="{{ old('address', $user->address ?? '') }}">

            @error('password')
                <div class="error" style="color:red">{{ $message }}</div>
            @enderror
            <label>パスワード</label>
            <input class="w-input" maxlength="256" type="password" name="password">

            @error('password_confirmation')
                <div class="error" style="color:red">{{ $message }}</div>
            @enderror
            <label>パスワード確認</label>
            <input class="w-input" maxlength="256" type="password" name="password_confirmation">

            @error('type')
                <div class="error" style="color:red">{{ $message }}</div>
            @enderror
            <label>ユーザー種別</label>
            <select id="field" name="type" class="w-select">
                <option value="user" {{ old('type', $type ?? 'user') === 'user' ? 'selected' : '' }}>一般</option>
                <option value="admin" {{ old('type', $type ?? 'user') === 'admin' ? 'selected' : '' }}>管理者</option>
            </select>

            <div class="div-block-11">
                <a href="{{ route('admin.index') }}" class="button-17 w-button">戻る</a>
                <input type="submit" class="submit-button-6 w-button" value="{{ isset($user) ? '更新' : '登録' }}">
            </div>
        </form>

    </div>
</div>
@endsection
