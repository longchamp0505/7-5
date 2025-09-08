<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Admin;
use App\Models\Sale;

class AdminController extends Controller
{
    // 管理画面トップ
    // 管理画面トップ
    public function index()
    {
        // 商品一覧
        $products = Product::all();

        // ユーザー + 管理者一覧
        $users = DB::table('users')
            ->select('id','name','email','tel','post','address', DB::raw("'一般' as type"))
            ->get();

        $admins = DB::table('admins')
            ->select('id','name','email','tel','post','address', DB::raw("'管理者' as type"))
            ->get();

        $accounts = $users->merge($admins);

        // 売上一覧
        
        $sales = Sale::with('product')->get();

        // ビューに渡す
        return view('admin', compact('products', 'accounts', 'sales'));
    }


    // 商品作成画面
    public function createItem()
    {
        return view('adminitemedit');
    }

    // 商品編集画面
    public function editItem($id)
    {
        $product = Product::findOrFail($id);
        return view('adminitemedit', compact('product'));
    }

    // 商品登録
    public function storeItem(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'val' => 'required|numeric',
            'explanation' => 'required',
        ]);

        $data = $request->only(['name', 'val', 'explanation', 'genre']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $originalName = $image->getClientOriginalName();
            $imageName = $originalName;
            $storagePath = storage_path('app/public/products');

            $i = 1;
            while (file_exists($storagePath . '/' . $imageName)) {
                $imageName = pathinfo($originalName, PATHINFO_FILENAME)
                    . '_' . $i
                    . '.' . $image->getClientOriginalExtension();
                $i++;
            }

            $image->storeAs('products', $imageName, 'public');
            $data['picture'] = $imageName;
        }

        Product::create($data);

        return redirect()->route('admin.index')->with('success', '商品を登録しました');
    }

    // 商品更新
    public function updateItem(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'val' => 'required|numeric',
            'explanation' => 'required',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->only(['name', 'val', 'explanation', 'genre']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $originalName = $image->getClientOriginalName();
            $imageName = $originalName;
            $storagePath = storage_path('app/public/products');

            $i = 1;
            while (file_exists($storagePath . '/' . $imageName)) {
                $imageName = pathinfo($originalName, PATHINFO_FILENAME)
                    . '_' . $i
                    . '.' . $image->getClientOriginalExtension();
                $i++;
            }

            $image->storeAs('products', $imageName, 'public');
            $data['picture'] = $imageName;
        } else {
            $data['picture'] = $product->picture;
        }

        $product->update($data);

        return redirect()->route('admin.index')->with('success', '商品を更新しました');
    }

    public function destroyItem($id)
    {
        $product = Item::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.items.index')->with('success', '削除しました');
    }

    // 売上管理画面（タブ表示用）
    public function sales()
    {
        // salesテーブル + 商品名・価格を取得
        $sales = Sale::with('product')->get();

        return view('admin', compact('sales'));
    }
    // 編集用
    public function editUser($type, $id)
    {
        if ($type === 'admin') {
            $user = Admin::findOrFail($id);
        } else {
            $user = User::findOrFail($id);
        }

        return view('adminuseredit', compact('user', 'type'));
    }


    // 更新用
    public function updateUser(Request $request, $id)
    {
        // フォームから送られる種別
        $requestedType = $request->input('type', 'user'); // user または admin

        // 現在のユーザー取得
        $user = Admin::find($id);
        $currentType = 'admin';
        if (!$user) {
            $user = User::find($id);
            $currentType = 'user';
        }
        if (!$user) abort(404);

        // バリデーション
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:15'],
            'email' => ['required', 'email', 'max:150', 'unique:' . ($requestedType === 'admin' ? 'admins' : 'users') . ',email,' . ($requestedType === $currentType ? $id : '')],
            'tel' => ['required', 'regex:/^\d{1,12}$/'],
            'post' => ['required', 'regex:/^\d{1,7}$/'],
            'address' => ['required', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'type' => ['required', 'in:admin,user'],
        ]);

        // 種別変更があるか
        if ($validated['type'] !== $currentType) {
            // 移行先のテーブルに新規作成
            $data = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'tel' => $validated['tel'],
                'post' => $validated['post'],
                'address' => $validated['address'],
                'password' => !empty($validated['password']) ? Hash::make($validated['password']) : $user->password,
            ];

            if ($currentType === 'admin') {
                $newUser = User::create($data);
            } else {
                $newUser = Admin::create($data);
            }

            // 古いレコード削除
            $user->delete();

            // 移行後の新しい ID でリダイレクト
            return redirect()->route('admin.index')->with('success', 'ユーザー情報を更新しました');
        }

        // 同一種別の場合は更新
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->tel = $validated['tel'];
        $user->post = $validated['post'];
        $user->address = $validated['address'];
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        $user->save();

        return redirect()->route('admin.index')->with('success', 'ユーザー情報を更新しました');
    }



    public function createUser()
    {
        return view('adminuseredit', [
            'user' => null, // 新規なのでユーザー情報なし
            'type' => 'user' // デフォルト種別（必要に応じて admin も選択可能）
        ]);
    }

    // ユーザー新規追加画面

    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:15'],
            'email' => [
                'required',
                'email',
                'max:150',
                'unique:users,email',
                'unique:admins,email',
            ],
            'tel' => ['required', 'regex:/^\d{1,12}$/'],
            'post' => ['required', 'regex:/^\d{1,7}$/'],
            'address' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'type' => ['required', 'in:user,admin'],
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

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'tel' => $validated['tel'],
            'post' => $validated['post'],
            'address' => $validated['address'],
            'password' => Hash::make($validated['password']),
        ];

        if ($validated['type'] === 'admin') {
            Admin::create($data);
        } else {
            User::create($data);
        }

        return redirect()->route('admin.index')->with('success', 'ユーザーを追加しました');
    }


}
