<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name',
        'description',
        'price',
        'interval',
        'stripe_plan_id',
        'paypal_plan_id',
        'status',
        'type',
        'product_id',
        'stripe_product_id'
    ];
    public function features()
    {
        return $this->hasMany(SubscriptionPlanFeature::class,'subscription_plan_id');
    }
}
