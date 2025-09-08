<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminSalesController extends Controller
{
    // 売上管理画面の表示
    public function index()
    {
        // resources/views/adminsales.blade.php を表示
        return view('adminsales');
    }
}
