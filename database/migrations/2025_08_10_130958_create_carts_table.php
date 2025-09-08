<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCartsTable extends Migration
{
    public function up()
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id(); // カートID 主キー
            $table->unsignedBigInteger('product_id'); // 商品管理ID
            $table->unsignedBigInteger('user_id'); // ユーザーID
            $table->timestamp('cart_at')->useCurrent(); // カート追加日時（カレントタイムスタンプ）
            $table->timestamps();

            // 外部キー設定（必要なら）
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('carts');
    }
}
