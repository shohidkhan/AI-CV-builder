<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'price',
        'currency',
        'interval',
        'stripe_plan_id',
        'paypal_plan_id',
        'status',
    ];
    public function features()
    {
        return $this->hasMany(SubscriptionPlanFeature::class,'subscription_plan_id');
    }
}
