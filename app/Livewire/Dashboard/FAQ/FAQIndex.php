<?php

namespace App\Livewire\Dashboard\FAQ;

use Livewire\Component;

class FAQIndex extends Component
{
    public $primaryName = 'FAQ', $primaryKeyLowercase = 'faq', $primaryKeyPlural = 'Faqs';

    public function render()
    {
        return view('livewire.dashboard.f-a-q.f-a-q-index')->layout('backend.app');
    }
}
