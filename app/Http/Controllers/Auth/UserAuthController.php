<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserAuthController extends Controller
{
    // ログインフォーム表示
    public function showLoginForm()
    {
        return view('auth.user.login');
    }

    // ログイン処理
    public function login(Request $request)
    {
        // 1. 入力バリデーション
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'メールアドレスを入力して下さい',
            'email.email' => 'メールアドレス形式で入力してください（XXXX@XXX.com）',
            'password.required' => 'パスワードを入力して下さい',
        ]);

        $email = $request->input('email');
        $password = $request->input('password');

        // 2. ユーザー存在チェック
        $user = User::where('email', $email)->first();
        if (!$user) {
            return back()->withErrors([
                'email' => '該当ユーザーが見つかりません',
            ])->withInput();
        }

        // 3. パスワードチェック
        if (!Hash::check($password, $user->password)) {
            return back()->withErrors([
                'password' => 'パスワードが違います',
            ])->withInput();
        }

        // 4. 認証成功
        Auth::login($user);

        return redirect()->intended('/');
    }

    // ログアウト処理
    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect('/login');
    }

    // 新規登録フォーム表示
    public function showRegisterForm()
    {
        return view('auth.user.registration');
    }

    // 登録内容確認画面表示（POST or GETでデータ受け取り）
    public function confirm(Request $request)
    {
        // バリデーション（password_confirmationはrequiredではなくnullableにしている場合は追加で調整）
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:15'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'tel' => ['required', 'regex:/^\d{1,12}$/'],
            'post' => ['required', 'regex:/^\d{1,7}$/'],
            'address' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'ユーザー名を入力してください',
            'email.required' => 'メールアドレスを入力してください',
            'email.email' => 'メールアドレス形式で入力してください（XXXX＠XXX.com）',
            'email.unique' => 'そのメールアドレスは既に使用されています',
            'tel.required' => '電話番号を入力してください',
            'tel.regex' => '電話番号は半角数字で入力してください',
            'post.required' => '郵便番号を入力してください',
            'post.regex' => '郵便番号は半角数字で入力してください',
            'address.required' => '住所を入力してください',
            'password.required' => 'パスワードを入力してください',
            'password.min' => 'パスワードは8文字以上入力してください',
            'password.confirmed' => 'パスワードが一致しません',
        ]);

        // 確認画面へデータを渡す（password_confirmationはビューで表示しないため送らなくてOK）
        return view('registrationconfirm', ['data' => $validated]);
    }

    // 登録実行（確認画面のPOSTから）
    public function register(Request $request)
    {
        // 確認画面からのPOSTとしてもう一度バリデーション（必須）
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:15'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'tel' => ['required', 'regex:/^\d{1,12}$/'],
            'post' => ['required', 'regex:/^\d{1,7}$/'],
            'address' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // ユーザー作成
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'tel' => $validated['tel'],
            'post' => $validated['post'],
            'address' => $validated['address'],
            'password' => bcrypt($validated['password']),
        ]);

        // ログイン処理
        Auth::guard('web')->login($user);

        // 登録完了画面を表示
        return view('registrationcomplete');
    }
}
