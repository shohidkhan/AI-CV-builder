<?php

namespace App\Livewire\Dashboard\SubscriptionPlan;

use Livewire\Component;
use Livewire\WithFileUploads;

class SubscriptionPlanCreateEdit extends Component
{
    use WithFileUploads;
    public $primaryName = 'Subscription Plan', $primaryKeyLowercase = 'subscription-plan', $primaryKeyPlural = 'Subscription Plan';

    public $feature_name,$interval,$currency,$price,$description,$name,$dataId;
    public function render()
    {
        return view('livewire.dashboard.subscription-plan.subscription-plan-create-edit');
    }
}
