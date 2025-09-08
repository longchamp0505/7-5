<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = \DB::table('users')
            ->select('id','name','email','tel','post','address', \DB::raw("'user' as type"))
            ->get();

        $admins = \DB::table('admins')
            ->select('id','name','email','tel','post','address', \DB::raw("'admin' as type"))
            ->get();

        $accounts = $users->merge($admins);

        return view('admin', compact('accounts'));
    }


    // 新規ユーザー登録画面の表示
    public function create()
    {
        // resources/views/adminuseredit.blade.php を表示（新規用）
        return view('adminuseredit');
    }

    // ユーザー編集画面の表示
    public function edit($id)
    {
        // resources/views/adminuseredit.blade.php を表示（編集用）
        // ユーザーIDをビューに渡す
        return view('adminuseredit', compact('id'));
    }
}
