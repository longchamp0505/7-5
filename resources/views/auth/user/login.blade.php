@extends('layouts.app')
@section('content') 
<div class="w-layout-blockcontainer container-33 w-container">
    <div class="w-form">

        <form action="{{ route('login') }}" method="post">
            @csrf

            {{-- メールアドレス --}}
            <label>メールアドレス</label>
            @if ($errors->has('email'))
                <div style="color: red; margin-bottom: 0.5em;">
                    {{ $errors->first('email') }}
                </div>
            @endif
            <input class="w-input" maxlength="256" name="email" value="{{ old('email') }}">

            {{-- パスワード --}}
            <label>パスワード</label>
            @if ($errors->has('password'))
                <div style="color: red; margin-bottom: 0.5em;">
                    {{ $errors->first('password') }}
                </div>
            @endif
            <input class="w-input" maxlength="256" name="password" type="password">

            <div class="div-block-5">
                <input type="submit" class="submit-button-4 w-button" value="login">
            </div>
        </form> 

    </div>
    <div class="div-block-6">
        <a href="{{ route('register') }}" class="link-14">ユーザー登録はこちら</a>
    </div>
</div>
@endsection
