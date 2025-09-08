<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // ホーム画面（ログイン後に表示）
    public function index()
    {
        // resources/views/index.blade.php を表示
        return view('index');
    }
}
