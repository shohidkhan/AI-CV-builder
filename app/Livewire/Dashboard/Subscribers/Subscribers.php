<?php

namespace App\Livewire\Dashboard\Subscribers;

use Livewire\Component;

class Subscribers extends Component
{
    public function render()
    {
        return view('livewire.dashboard.subscribers.subscribers')->layout('backend.app');
    }
}
