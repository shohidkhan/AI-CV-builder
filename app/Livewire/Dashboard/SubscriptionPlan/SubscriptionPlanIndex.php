<?php

namespace App\Livewire\Dashboard\SubscriptionPlan;

use Livewire\Component;

class SubscriptionPlanIndex extends Component
{
    public function render()
    {
        return view('livewire.dashboard.subscription-plan.subscription-plan-index')->layout('backend.app');
    }
}
