<?php

namespace App\Livewire\Dashboard\JobRole;

use Livewire\Component;

class JobRoleIndex extends Component
{
    public function render()
    {
        return view('livewire.dashboard.job-role.job-role-index')->layout('backend.app');
    }
}
