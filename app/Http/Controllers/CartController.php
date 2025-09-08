<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    // カート一覧
    public function index()
    {
        $carts = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        // 合計金額（税抜き）
        $subtotal = $carts->sum(function($cart) {
            return $cart->product->val; // price カラムを使う
        });

        // 税込金額（小数点切り捨て）
        $amount = floor($subtotal * 1.1); // 10% 消費税

        return view('cart', compact('carts', 'amount'));
    }

    // カートに商品追加
    public function store(Request $request)
    {
        $productId = $request->input('product_id');

        Cart::create([
            'user_id'    => Auth::id(),
            'product_id' => $productId,
        ]);

        return redirect()->route('cart.index')->with('success', 'カートに追加しました');
    }

    // カートから削除
    public function destroy($id)
    {
        $cart = Cart::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $cart->delete();

        return redirect()->route('cart.index')->with('success', '削除しました');
    }
}
