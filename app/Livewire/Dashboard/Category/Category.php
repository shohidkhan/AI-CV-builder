<?php

namespace App\Livewire\Dashboard\Category;

use Livewire\Component;

class Category extends Component
{
    public function render()
    {
        return view('livewire.dashboard.category.category')->layout('backend.app');
    }
}
