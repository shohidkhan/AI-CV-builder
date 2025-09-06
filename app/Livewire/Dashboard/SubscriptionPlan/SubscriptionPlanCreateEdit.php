<?php

namespace App\Livewire\Dashboard\SubscriptionPlan;

use App\Models\SubscriptionPlan;
use App\Models\SubscriptionPlanFeature;
use App\Services\PlanService;
use File;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithFileUploads;

class SubscriptionPlanCreateEdit extends Component
{
    use WithFileUploads;
    public $primaryName = 'Subscription Plan', $primaryKeyLowercase = 'subscription-plan', $primaryKeyPlural = 'Subscription Plan';

    public $feature_name,$interval,$price,$description,$name,$dataId,$stripe_plan_id,$paypal_plan_id,$type,$paypal_product_id,$stripe_product_id;


    #[Url]
    public $action = '';
    public $features = [];


public function mount($id = null){
    $this->dataId = $id;
    if ($id) {
        $data = SubscriptionPlan::with('features')->find($id);
        if ($data) {
            $this->interval = $data->interval;
            $this->action   = 'edit';
            $this->price    = $data->price;
            $this->description = $data->description;
            $this->name     = $data->name;
            $this->type     = $data->type;
            $this->stripe_plan_id = $data->stripe_plan_id;
            $this->paypal_plan_id = $data->paypal_plan_id;
            $this->paypal_product_id = $data->paypal_product_id;
            $this->stripe_product_id = $data->stripe_product_id;

            // ✅ load existing features into the correct array
            $this->features = $data->features->map(function ($feature) {
                return ['feature_name' => $feature->feature_name];
            })->toArray();
        } else {
            $this->reset();
        }
    } else {
        $this->action = 'create';
        $this->features = [
            ['feature_name' => '']
        ];
    }
}

public function addFeature(){
    $this->features[] = ['feature_name' => ''];
}

public function removeFeature($index){
        // prevent removing the first default field
        if ($index === 0) {
            return;
        }

        unset($this->features[$index]);
        $this->features = array_values($this->features);
}

public function render(){
    return view('livewire.dashboard.subscription-plan.subscription-plan-create-edit')->layout('backend.app');
}


    public function save(){

        // dd($this->type);
        $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric',
            'interval' => 'required|in:monthly,yearly',
            'description' => 'required|string',
            'features' => 'required|array',
            'type' => 'required|string|max:255',
        ]);



    DB::beginTransaction();



    try {
        if ($this->dataId) {
            // Update existing plan
            $data = SubscriptionPlan::find($this->dataId);

            if ($data) {
                $data->update([
                    'name' => $this->name,
                    'price' => $this->price,
                    'type' => $this->type,
                    'interval' => $this->interval,
                    'description' => $this->description,
                    'stripe_plan_id' => $data->stripe_plan_id,
                    'paypal_plan_id' => $data->paypal_plan_id,
                    'paypal_product_id' => $data->paypal_product_id,
                    'stripe_product_id' => $data->stripe_product_id,
                ]);

                // Delete old features & re-insert
                $data->features()->delete();
                foreach ($this->features as $feature) {
                    if (!empty($feature['feature_name'])) {
                        SubscriptionPlanFeature::create([
                            'subscription_plan_id' => $data->id,
                            'feature_name' => $feature['feature_name'],
                        ]);
                    }
                }
            }
        } else {

            $paypal = new PlanService();
            $product = $paypal->createProduct($this->name, $this->description);

            // dd( $product['id']);
            $interval = $this->interval === 'monthly' ? 'MONTH' : 'YEAR';

            if($this->type === 'trial'){
                $trialPrice =  0;
            }
            // 2. Create plan
            $plan = $paypal->createPlan($product['id'], $this->name, $this->description, $this->price, $interval, $trialPrice??null, 1);

            $strip = new PlanService();

            $stripeProduct = $strip->stripeCreatePlan($this->name, $this->price, $this->interval,$trialPrice??null);

            // Create new plan
            $subscriptionPlan = SubscriptionPlan::create([
                'name' => $this->name,
                'type' => $this->type,
                'price' => $this->price ,
                'interval' => $this->interval,
                'description' => $this->description,
                'stripe_plan_id' => $stripeProduct['stripe_plan_id'],
                'stripe_product_id' => $stripeProduct['stripe_product_id'],
                'paypal_plan_id' => $plan['id'],
                'paypal_product_id' => $product['id'],
            ]);

            // Insert related features
            foreach ($this->features as $feature) {
                if (!empty($feature['feature_name'])) {
                    SubscriptionPlanFeature::create([
                        'subscription_plan_id' => $subscriptionPlan->id,
                        'feature_name' => $feature['feature_name'],
                    ]);
                }
            }
        }

        DB::commit();

        $this->reset();
        $this->dispatch('success', [
            'title' => $this->dataId ? "$this->primaryName Updated" : "$this->primaryName Created",
            'type' => "success",
        ]);

        return redirect()->route('subscription.plan');

    } catch (\Exception $e) {
        DB::rollBack();

        $this->dispatch('error', [
            'title' => "Something went wrong",
            'message' => $e->getMessage(),
        ]);
    }
}
}
