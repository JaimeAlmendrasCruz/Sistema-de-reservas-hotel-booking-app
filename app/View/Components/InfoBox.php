<?php

namespace App\View\Components;

use Illuminate\View\Component;

class InfoBox extends Component
{
    public $message;
    public $description;
    public $icon;
    public $color;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct(
        ?string $message = null,
        string $description = 'Error inesperado',
        string $icon = 'circle-info',
        string $color = 'blue'
    ) {
        $this->message = $message ?? session('error') ?? 'Error no especificado';
        $this->description = $description;
        $this->icon = $icon;
        $this->color = $color;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.info-box');
    }
}
