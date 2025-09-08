<?php

// app/View/Components/UserlistAdmin.php
namespace App\View\Components;

use Illuminate\View\Component;

class UserlistAdmin extends Component
{
    public $accounts;

    public function __construct($accounts)
    {
        $this->accounts = $accounts;
    }

    public function render()
    {
        return view('components.userlist_admin');
    }
}
