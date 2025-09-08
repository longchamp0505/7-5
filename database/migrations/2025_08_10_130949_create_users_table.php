<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // ユーザーID 主キー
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
        Schema::dropIfExists('users');
    }
}
