<?php

declare(strict_types=1);

namespace App\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    /**
     * Renderiza a view principal do dashboard.
     * @return \Illuminate\Contracts\View\View
     */
    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.dashboard');
    }
}
