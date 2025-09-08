<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSalesTable extends Migration
{
    public function up()
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->id(); // 売上ID 主キー
            $table->unsignedBigInteger('product_id'); // 商品ID
            $table->unsignedBigInteger('user_id'); // ユーザーID
            $table->string('credit_number', 16);
            $table->timestamp('purchase_at');
            $table->timestamps();

            // 外部キー設定（必要なら）
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('sales');
    }
}
