<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminsTable extends Migration
{
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id(); // 管理ユーザーID 主キー
            $table->string('name', 15);
            $table->string('email', 150)->unique();
            $table->string('tel', 12);
            $table->string('post', 7);
            $table->string('address', 30);
            $table->string('password', 300);
            $table->timestamps(); // created_at, updated_at
        });
    }

    public function down()
    {
        Schema::dropIfExists('admins');
    }
}
