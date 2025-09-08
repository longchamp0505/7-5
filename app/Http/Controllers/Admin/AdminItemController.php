<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class AdminItemController extends Controller
{
    // 登録商品一覧画面の表示
    public function index()
    {
        $products = Product::all();
        return view('admin', compact('products'));
    }

    // 新規商品登録画面の表示
    public function create()
    {
        return view('adminitemedit');
    }

    // 商品編集画面の表示
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('adminitemedit', compact('product'));
    }

    // 商品登録
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'val' => 'required|numeric',
            'explanation' => 'required',
        ], [
            'name.required' => '商品名を入力してください',
            'val.required' => '税抜き価格を入力してください',
            'val.numeric' => '半角数字を入力してください',
            'explanation.required' => '説明を入力してください',
        ]);

        $data = $request->only(['name', 'val', 'explanation', 'genre']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $originalName = $image->getClientOriginalName();
            $imageName = $originalName;
            $storagePath = storage_path('app/public/products');

            // 同名ファイルがあれば回避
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

        return redirect()->route('admin.items.index')->with('success', '商品を登録しました');
    }

    // 商品更新
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'val' => 'required|numeric',
            'explanation' => 'required',
        ], [
            'name.required' => '商品名を入力してください',
            'val.required' => '税抜き価格を入力してください',
            'val.numeric' => '半角数字を入力してください',
            'explanation.required' => '説明を入力してください',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->only(['name', 'val', 'explanation', 'genre']);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $originalName = $image->getClientOriginalName();
            $imageName = $originalName;
            $storagePath = storage_path('app/public/products');

            // 同名ファイルがあれば回避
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

        return redirect()->route('admin.items.index')->with('success', '商品を更新しました');
    }
}
