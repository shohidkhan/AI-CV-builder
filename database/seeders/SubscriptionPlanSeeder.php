<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use App\Models\SubscriptionPlanFeature;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SubscriptionPlan::insert([
           [
            'id' =>1,
            'name' => 'Free',
            'type' => 'trial',
            'description' => 'Free Plan',
            'interval' => 'monthly',
            'stripe_plan_id' => 'price_1S5HlTCI6KdvKz6XlLiJw9Os',
            'stripe_product_id' => 'prod_T1KQJrK5pFEgD8',
            'paypal_plan_id' => 'P-1FA45622T90198459NC7ZPXA',
            'paypal_product_id' => null,
            'price' => 0,
           ],
           [
            'id' =>2,
            'name' => 'Basic',
            'type' => 'basic',
            'description' => 'Basic Plan',
            'interval' => 'monthly',
            'stripe_plan_id' => 'price_1S5Hq0CI6KdvKz6Xxe0918is',
            'stripe_product_id' => 'prod_T1KVRlW8qhcdrr',
            'paypal_plan_id' => 'P-4CE2034111504233GNC7ZR5Y',
            'paypal_product_id' => null,
            'price' => 2.99,
           ],
           [
            'id' =>3,
            'name' => 'Premium',
            'type' => 'premium',
            'description' => 'Premium Plan',
            'interval' => 'monthly',
            'stripe_plan_id' => 'price_1S5HrZCI6KdvKz6XxdXQBCD5',
            'stripe_product_id' => 'prod_T1KWk3zlr7CAYD',
            'paypal_plan_id' => 'P-4RG52710J9233225GNC7ZSWA',
            'paypal_product_id' => null,
            'price' => 9.99,
           ],
        ]);

        SubscriptionPlanFeature::insert([
            [
                'subscription_plan_id' => 1,
                'feature_name' => '1 Free Cover Letter',
            ],
            [
                'subscription_plan_id' => 1,
                'feature_name' => '1 Free resume',
            ],
            [
                'subscription_plan_id' => 1,
                'feature_name' => '1 Free Interview preparation.',
            ],
            [
                'subscription_plan_id' => 1,
                'feature_name' => '1 Free Job Matching.',
            ],
            [
                'subscription_plan_id' => 1,
                'feature_name' => '1 Free Linkedin Profile optimizer.',
            ],
            [
                'subscription_plan_id' => 2,
                'feature_name' => ' AI-Generated Unlimited Resume or Cover Letter',
            ],
            [
                'subscription_plan_id' => 2,
                'feature_name' => 'LinkedIn Profile optimizer',
            ],
            [
                'subscription_plan_id' => 2,
                'feature_name' => 'Instant Download (PDF/DOCX)',
            ],
            [
                'subscription_plan_id' => 3,
                'feature_name' => ' AI-Generated Unlimited Resume or Cover Letter',
            ],
            [
                'subscription_plan_id' => 3,
                'feature_name' => 'LinkedIn Profile optimizer',
            ],
            [
                'subscription_plan_id' => 3,
                'feature_name' => 'Instant Download (PDF/DOCX)',
            ],
            [
                'subscription_plan_id' => 3,
                'feature_name' => 'AI interview chatbot',
            ],
            [
                'subscription_plan_id' => 3,
                'feature_name' => 'AI interview preparation',
            ],
            [
                'subscription_plan_id' => 3,
                'feature_name' => 'AI Job Matching',
            ],
        ]);
    }
}
