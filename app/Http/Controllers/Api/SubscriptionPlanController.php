<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class SubscriptionPlanController extends Controller
{
    use ApiResponse;


    public function allSubscriptionPlans(){

        $subscriptionPlans = SubscriptionPlan::with('features')->get();

        if($subscriptionPlans->isEmpty()){
            return $this->error([], 'No subscription plans found', 200);
        }

        return $this->success($subscriptionPlans, 'Subscription plans found', 200);
    }
}
