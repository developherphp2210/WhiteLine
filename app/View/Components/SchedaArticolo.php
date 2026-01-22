<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class SchedaArticolo extends Component
{
    /**
     * Create a new component instance.
     */
    public $dati = '';
    public function __construct($dati)
    {
        $this->dati = $dati;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.scheda-articolo');
    }
}
