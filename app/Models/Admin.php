<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $guard = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'tel',
        'post',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // タイムスタンプ自動管理を無効化
    public $timestamps = false;
}
