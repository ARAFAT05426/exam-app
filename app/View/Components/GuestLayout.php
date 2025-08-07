<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestLayout extends Component
{
    public $meta;

    /**
     * Create a new component instance.
     */
    public function __construct($meta = null)
    {
        $this->meta = $meta;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View
    {
        return view('layouts.guest');
    }
}
