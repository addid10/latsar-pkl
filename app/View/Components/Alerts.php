<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Alerts extends Component
{
    public string $type;
    public array $messages;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($type, $messages)
    {
        $this->type = $type;
        $this->messages = $messages;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.alerts');
    }
}
