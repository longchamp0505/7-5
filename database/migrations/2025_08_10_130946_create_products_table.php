<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id(); // id 商品ID 主キー
            $table->string('name', 50); // 商品名
            $table->string('val'); // 税抜き値段（文字列指定ですが、数値でも良いかも）
            $table->text('explanation'); // 説明
            $table->string('picture', 255)->nullable(); // 商品画像（nullableにしておくのが無難）
            $table->string('genre', 15); // ジャンル
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at （論理削除用）
        });
    }

    public function down()
    {
        Schema::dropIfExists('products');
    }
}
