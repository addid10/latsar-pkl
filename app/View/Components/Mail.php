<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Mail extends Component
{
    public string $student, $title, $footer;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($student, $title, $footer)
    {
        $this->student = $student;
        $this->title = $title;
        $this->footer = $footer;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.mail');
    }
}
