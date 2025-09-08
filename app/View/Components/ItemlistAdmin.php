<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Product;

class ItemlistAdmin extends Component
{
    public $products;

    public function __construct()
    {
        $this->products = Product::all();
    }

    public function render()
    {
        // Blade に $products を渡す
        return view('components.itemlist_admin', [
            'products' => $this->products
        ]);
    }
}
