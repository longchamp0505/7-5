<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Cart;
use App\Models\Sale;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{

    // Stripe Checkout Session 作成
    public function checkout(Request $request)
    {
        // ログインユーザーのカート商品IDを配列で取得
        $productIds = Cart::where('user_id', auth()->id())->pluck('product_id')->toArray();

        if (empty($productIds)) {
            return response()->json(['error' => 'カートに商品がありません'], 400);
        }

        // セッションに保存
        session(['product_ids' => $productIds]);

        // 金額計算（CartController と同じ）
        $subtotal = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get()
            ->sum(fn($cart) => $cart->product->val);

        $amount = floor($subtotal * 1.1);

        // Stripe Checkout セッション作成
        \Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = \Stripe\Checkout\Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'jpy',
                    'product_data' => ['name' => 'カート決済'],
                    'unit_amount' => $amount,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('order.complete') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('cart.index'),
            'metadata' => ['user_id' => auth()->id()]
        ]);

        return response()->json(['id' => $session->id]);
    }

    // 購入完了画面
    public function complete(Request $request)
    {
        $productIds = session('product_ids', []); // 複数商品を配列で取得
        $userId = auth()->id();

        if (!empty($productIds)) {
            foreach ($productIds as $productId) {
                Sale::create([
                    'product_id' => $productId,
                    'user_id' => $userId,
                    'purchase_at' => now(),
                ]);
            }

            // セッションをクリア
            session()->forget('product_ids');
        } else {
            return redirect()->route('cart.index')->with('error', '購入する商品が選択されていません');
        }

        return view('paymentcomplete');
    }


}
