<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // トップページ（最新8件表示）
    public function index()
    {
        $products = Product::latest()->take(8)->get();
        return view('index', compact('products'));
    }

    // 商品一覧ページ（ジャンル別フィルター対応）
    public function list(Request $request)
    {
        $query = Product::query();

        // トップページからのリンク or 検索フォームからの値を統合
        $genreParam = $request->field ?? $request->genre ?? null;

        if ($genreParam) {
            // 数字なら文字列に変換
            $genreMap = [
                1 => 'Tシャツ',
                2 => 'Yシャツ',
                3 => 'セーター',
                4 => 'ロング',
                5 => 'コート',
                6 => 'ジャケット',
                7 => 'パンツ',
                8 => 'シューズ',
                9 => 'アクセサリー',
            ];
            $genre = $genreMap[$genreParam] ?? $genreParam; // 数字なら変換、文字列ならそのまま
            $query->where('genre', $genre);
        }

        $products = $query->latest()->paginate(16);
        return view('itemlist', compact('products'));
    }

    // 商品詳細ページ
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('item', compact('product'));
    }
}
