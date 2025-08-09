<?php

namespace App\Livewire\Dashboard\DynamicPage;

use Livewire\Component;

class DynamicPageIndex extends Component
{
    public $primaryName = 'Dynamic Page', $primaryKeyLowercase = 'dynamic-page', $primaryKeyPlural = 'Dynamic Pages';

    public function render()
    {
        return view('livewire.dashboard.dynamic-page.dynamic-page-index')->layout('backend.app');
    }
}
