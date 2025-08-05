<?php

namespace App\Livewire\Dashboard\User;

use Livewire\Component;

class UsersIndex extends Component
{
    public function render()
    {
        return view('livewire.dashboard.user.users-index')->layout('backend.app');
    }
}
