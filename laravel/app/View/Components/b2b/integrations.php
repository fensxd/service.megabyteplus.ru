<?php

namespace App\View\Components\b2b;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class integrations extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.b2b.integrations');
    }
}
