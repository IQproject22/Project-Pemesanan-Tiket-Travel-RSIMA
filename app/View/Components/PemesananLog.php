<?php

namespace App\View\Components;

use Illuminate\View\Component;

class PemesananLog extends Component
{
    public $logs;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($logs)
    {
        $this->logs = $logs;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.pemesanan-log');
    }
}
