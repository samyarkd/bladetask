<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Navigation extends Component
{
    public $showOnMobile;
    /**
     * Create a new component instance.
     * @param bool $showOnMobile
     */
    public function __construct($showOnMobile = false)
    {
        $this->showOnMobile = $showOnMobile;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.navigation');
    }
}
