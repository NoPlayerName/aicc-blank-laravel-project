<?php

namespace App\Http\Livewire;

use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        // dd(auth()->user()->userPermission);
        return view('livewire.dashboard');
    }
}
