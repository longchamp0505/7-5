<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SaleslistAdmin extends Component
{
    public $sales; // Bladeで使えるようにプロパティを追加

    /**
     * Create a new component instance.
     */
    public function __construct($sales)
    {
        $this->sales = $sales; // コンストラクタで受け取ったデータをプロパティに保存
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.saleslist_admin');
    }
}
