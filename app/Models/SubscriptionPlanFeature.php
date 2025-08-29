<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlanFeature extends Model
{
    protected $fillable = [
        'subscription_plan_id',
         'feature_name'
    ];
    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class,'subscription_plan_id');
    }
}
