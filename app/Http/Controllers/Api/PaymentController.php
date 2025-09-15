<?php

namespace App\Http\Controllers\Api;

use App\Models\Count;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Notifications\ApplicationDeadlineNotification;
use App\Notifications\NotificationAllTasks;
use App\Services\PaypalPaymentService;
use App\Traits\ApiResponse;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Validator;
use Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Stripe\Stripe;
use Stripe\Checkout\Session as CheckoutSession;
// use Stripe\Stripe;
use Stripe\Webhook;
use Stripe\Subscription as StripeSubscription;

class PaymentController extends Model
{
    use ApiResponse;


    public function subscriptionPlanPayment(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'nullable|string',
            'surname' => 'nullable|string',
            'is_terms_conditions' => 'nullable|boolean',
            'cancel_redirect_url' => 'nullable|url',
            'success_redirect_url' => 'nullable|url',
            'email' => 'nullable|email',
            'payment_method' => 'nullable|string|in:paypal,stripe',
        ]);

        if($validator->fails()){
            return $this->error($validator->errors(),$validator->errors()->first(),422);
        }

        $user = auth()->user();

        if (!$user) return $this->error([], 'User not found', 404);

        $subscriptionPlan = SubscriptionPlan::with('features')->find($id);
        if (!$subscriptionPlan) return $this->error([], 'Subscription plan not found', 404);
        // return $subscriptionPlan;

        if($subscriptionPlan->type == 'trial' && $user->is_trial == true){
            return $this->error([], 'You are already subscribed to a trial plan', 404);
        }

        if($user->is_subscribed == true ){
            $subscription = Subscription::where('user_id', $user->id)->first();
            if($subscription->subscription_type == $subscriptionPlan->type){
                return $this->error([], 'You are already subscribed to this plan', 404);
            }
        }

        if($subscriptionPlan->type == 'trial'){

            $subscription = Subscription::create([
                'user_id'             => $user->id,
                'first_name'          => $request->first_name,
                'surname'             => $request->surname,
                'email'               => $request->email,
                'country'             =>  '',
                'city'                => '',
                'state'               => '',
                'zip_code'            => '',
                'subscription_plan_id'=> $subscriptionPlan->id,
                'subscription_type'   => $subscriptionPlan->type,
                'payment_gateway'     => 'paypal',
                'is_terms_conditions' =>  1,
                'type'                => $subscriptionPlan->interval,
                'price'               => $subscriptionPlan->price,
                'status'              => 'active',
                'start_at'            => Carbon::now(),
                'end_at'              => Carbon::parse( now()->addMonth()),
            ]);
            $user->update([
                'is_trial' => true
            ]);
            if($subscriptionPlan->type == 'trial'){
                Count::create([
                    'user_id' => $user->id,
                    'cover_letter_count' => 0,
                    'resume_count' => 0
                ]);
            }
            return $this->error([], 'subscribed to free plan successfully',  200);
        }
        // return $subscriptionPlan;

        if($request->payment_method == 'paypal'){
            $paypalService = new PaypalPaymentService();
            $url = $paypalService->payment($subscriptionPlan->paypal_plan_id,$request->first_name,$request->surname,$request->email,$user->id,$request->country,$request->city,$request->state,$request->zip_code,$request->cancel_redirect_url,$request->success_redirect_url);
            return $url;
        }else{
            Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            // 1️⃣ Create Checkout Session
            $session = CheckoutSession::create([
                'payment_method_types' => ['card'],
                'mode' => 'subscription',
                'customer_email' => $user->email, // optional if user exists
                'line_items' => [[
                    'price' => $subscriptionPlan->stripe_plan_id,
                    'quantity' => 1,
                ]],
                'success_url' => $request->get('success_redirect_url'),
                'cancel_url' => $request->get('cancel_redirect_url'),
                'metadata' => [
                    'user_id' => $user->id,
                    'subscription_plan_id' => $subscriptionPlan->id,
                    'first_name' => $request->first_name,
                    'surname' => $request->surname,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'country' => $request->country,
                    'city' => $request->city,
                    'state' => $request->state,
                    'zip_code' => $request->zip_code,
                    'subscription_type' => $subscriptionPlan->type,
                    'type' => $subscriptionPlan->interval,
                    'price' => $subscriptionPlan->price
                ],
            ]);
            return $this->success(['url' => $session->url], 'Subscription plan found', 200);
        }


    }

    public function  subscriptionPlan($id){
        $plan = SubscriptionPlan::with('features')->find($id);

        if(!$plan) return $this->error([], 'Subscription plan not found', 200);
        return $this->success($plan, 'Subscription plan found', 200);

    }

    public function paypalPaymentSuccess(Request $request){
        $subscription_id = $request->get('subscription_id');
        $userId = $request->get('user_id');

        if (!$subscription_id) {
            return $this->error([], 'Subscription ID not provided', 400);
        }

        try {
            $this->provider = new PayPalClient();
            $this->provider->setApiCredentials(config('paypal'));
            $this->provider->getAccessToken();

            // Fetch subscription details from PayPal
            $details = $this->provider->showSubscriptionDetails($subscription_id);

            // Find plan from DB by PayPal plan_id
            $plan = SubscriptionPlan::where('paypal_plan_id', $details['plan_id'])->first();

            // return $plan;
            if (!$plan) {
                return $this->error([], 'Plan not found', 404);
            }

            // Get user

            $user = User::find($userId);

            if (!$user) {
                return $this->error([], 'User not found', 404);
            }

            $subscription = Subscription::where('user_id', $user->id)->first();

            if($subscription){
                 if($user->is_notification == true){
                        // return 'notification active';
                        $title  = "You have upgrade to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$plan->price.";
                        $user->notify(new NotificationAllTasks($title,"You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$plan->price.", $user));
                }
                $subscription->delete();
            }else{
                if($user->is_notification == true){
                    // return 'notification active';
                    $title  = "You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$plan->price.";
                    $user->notify(new NotificationAllTasks($title,"You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$plan->price.", $user));
                }
            }

            // Mark user subscribed
            if($plan->type !== 'free'){
                $user->update(['is_subscribed' => true]);
            }



            // Extract subscriber info from PayPal API
            $subscriber = $details['subscriber'] ?? [];
            $name = $subscriber['name']['first_name'] ?? $user->name;
            $surname = $subscriber['name']['surname'] ?? '';
            $email = $subscriber['email_address'] ?? $user->email;

            // Create subscription record
            $subscription = Subscription::create([
                'user_id'             => $userId,
                'first_name'          => $name,
                'surname'             => $surname,
                'email'               => $email,
                'country'             => $subscriber['shipping_address']['address']['country_code'] ?? '',
                'city'                => '',
                'state'               => '',
                'zip_code'            => '',
                'subscription_plan_id'=> $plan->id,
                'subscription_id'     => $subscription_id,
                'subscription_type'   => $plan->type ?? '',
                'payment_gateway'     => 'paypal',
                'is_terms_conditions' =>  1,
                'type'                => $plan->interval ?? '',
                'price'               => $plan->price,
                'status'              => 'active',
                'start_at'            => Carbon::now(),
                'end_at'              => Carbon::parse($details['billing_info']['next_billing_time'] ?? now()->addMonth()),
            ]);
            $subscriptionPlan=  SubscriptionPlan::find($plan->id);

            if($subscriptionPlan->type !== 'free'){
                $user->update(['is_subscribed' => true]);
            }

            return $request->get('success_redirect_url') ? redirect($request->get('success_redirect_url')) : redirect()->
            route('payment.success');

        } catch (\Exception $e) {
            Log::error('PayPal Success Error: ', ['error' => $e->getMessage()]);
            return $this->error([], 'Failed to process subscription: ' . $e->getMessage(), 500);
        }
    }

    // // public function stripeSuccess(Request $request){

    // //     Stripe::setApiKey(env('STRIPE_SECRET_KEY'));
    // //     $sessionId = $request->get('session_id');
    // //     $session = CheckoutSession::retrieve($sessionId, ['expand' => ['subscription']]);



    // //     $user = User::find($session->metadata['user_id']); // Or find user by email in session
    // //     $subscription = $session->subscription;

    // //     $subscription = Subscription::where('user_id', $user->id)->first();
    // //      $metadata = $session->metadata;
    // //      $price =  $metadata['price'];
    // //     if($subscription){
    // //          if($user->is_notification == true){
    // //                 // return 'notification active';
    // //                 $title  = "You have upgrade to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$price.";
    // //                 $user->notify(new NotificationAllTasks($title,"You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$price.", $user));
    // //         }
    // //         $subscription->delete();
    // //     }else{
    // //         if($user->is_notification == true){
    // //             // return 'notification active';
    // //             $title  = "You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$price.";
    // //             $user->notify(new NotificationAllTasks($title,"You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$price.", $user));
    // //         }
    // //     }



    // //     Subscription::create([
    // //         'user_id'             => $metadata['user_id'],
    // //         'first_name'          => $metadata['first_name'],
    // //         'surname'             => $metadata['surname'],
    // //         'email'               => $metadata['email'],
    // //         'country'             => $metadata['country'],
    // //         'city'                => $metadata['city'],
    // //         'state'               => $metadata['state'],
    // //         'zip_code'            => $metadata['zip_code'],
    // //         'subscription_plan_id'=> $metadata['subscription_plan_id'],
    // //         'subscription_type'   => $metadata['subscription_type'],
    // //         'is_terms_conditions' =>  1,
    // //         'payment_gateway'     => 'stripe',
    // //         'type'                => $metadata['type'],
    // //         'price'               => $metadata['price'],
    // //         'start_at'            => Carbon::now(),
    // //         'end_at'              => Carbon::parse(now()->addMonth()),
    // //     ]);


    // //     $subscriptionPlan=  SubscriptionPlan::find($metadata['subscription_plan_id']);

    // //     if($subscriptionPlan->type !== 'free'){
    // //         $user->update(['is_subscribed' => true]);
    // //     }




    // //     return $request->success_redirect_url ? redirect($request->success_redirect_url) : redirect()->route('payment.success');
    // // }
    public function handleWebhook(Request $request){

        // Stripe::setApiKey(config('services.stripe.secret_key'));
        // $sessionId = $request->get('session_id');
        // $session = CheckoutSession::retrieve($sessionId, ['expand' => ['subscription']]);

        $webHookSecret = config('services.stripe.webhook_secret');

        $payload=$request->getContent();
        $signature_header=$request->server('HTTP_STRIPE_SIGNATURE');

     try{
           $event=Webhook::constructEvent($payload,$signature_header,$webHookSecret);
        }catch(\Exception $e){
            Log::error('Stripe Webhook error: ' . $e->getMessage());
            return response('Invalid signature', 400);
        }
        Log::info('Stripe Webhook event received:', ['type' => $event->type, 'payload' => $event]);

        switch ($event->type) {
            case 'checkout.session.completed':

                $session=$event->data->object;
                $stripeSubscriptionId = $session->subscription;
                Log::info('Checkout Session Completed:', ['session' => $session]);

                $metadata = $session->metadata;
                $user = User::find($metadata['user_id']); // Or find user by email in session
                // $subscription = $session->subscription;

                $subscription = Subscription::where('user_id', $user->id)->first();

                $price =  $metadata['price'];
                if($subscription){
                    if($user->is_notification == true){
                            // return 'notification active';
                            $title  = "You have upgrade to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$price.";
                            $user->notify(new NotificationAllTasks($title,"You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$price.", $user));
                    }
                    $subscription->delete();
                }else{
                    if($user->is_notification == true){
                        // return 'notification active';
                        $title  = "You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$price.";
                        $user->notify(new NotificationAllTasks($title,"You have subscribed to a plan at ".Carbon::now()->format('d-M-Y H:i:s A')." with €$price.", $user));
                    }
                }

                Subscription::create([
                    'user_id'             => $metadata['user_id'],
                    'first_name'          => $metadata['first_name'],
                    'surname'             => $metadata['surname'],
                    'email'               => $metadata['email'],
                    'country'             => $metadata['country'],
                    'city'                => $metadata['city'],
                    'state'               => $metadata['state'],
                    'zip_code'            => $metadata['zip_code'],
                    'subscription_plan_id'=> $metadata['subscription_plan_id'],
                    'subscription_type'   => $metadata['subscription_type'],
                    'is_terms_conditions' =>  1,
                    'subscription_id'     => $stripeSubscriptionId,
                    'payment_gateway'     => 'stripe',
                    'type'                => $metadata['type'],
                    'price'               => $metadata['price'],
                    'start_at'            => Carbon::now(),
                    'end_at'              => Carbon::parse(now()->addMonth()),
                ]);


                $subscriptionPlan=  SubscriptionPlan::find($metadata['subscription_plan_id']);

                if($subscriptionPlan->type !== 'free'){
                    $user->update(['is_subscribed' => true]);
                }

            break;

            case 'customer.subscription.deleted':
                $subscription = $event->data->object;
                $subscriptionId = $subscription->id;

                // mark as canceled in DB
                Subscription::where('subscription_id', $subscriptionId)
                    ->update(['status' => 'canceled']);

            break;
        }

        return response('Webhook handled', 200);
    }






    public function paypalPaymentCancel(Request $request){
       return $request->cancel_redirect_url ? redirect($request->cancel_redirect_url) : redirect()->route('payment.cancel');
    }
    public function stripeCancel(Request $request){
        return $request->cancel_redirect_url ? redirect($request->cancel_redirect_url) : redirect()->route('payment.cancel');
    }




    public function cancelSubscription(Request $request){

        $validator =  Validator::make($request->all(), [
           'subscription_plan_id' => 'required|exists:subscription_plans,id',
        ]);


        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $user = auth()->user();
        // return [$request->subscription_plan_id,$user];
        $subscription = Subscription::where('user_id', $user->id)->where('subscription_plan_id', $request->subscription_plan_id)->first();
        if(!$subscription){
            return $this->error([], 'Subscription not found', 404);
        }


        if($subscription->payment_gateway == 'stripe'){
            Stripe::setApiKey(config('services.stripe.secret_key'));
            try {
                // // Cancel immediately
                // $subscription = Subscription::update($subscriptionId, [
                //     'cancel_at_period_end' => false, // cancels instantly
                // ]);

                // If you want to let it run until end of period:
                 if($subscription->cancel_at){
                    return $this->error([], 'Subscription already canceled', 400);
                }
                $StripeSubscription = StripeSubscription::update($subscription->subscription_id, [
                    'cancel_at_period_end' => true,
                ]);


                $subscription->update(
                    [
                        'cancel_at' => $subscription->end_at,
                    ]
                    );

                return $this->success($subscription, 'Subscription canceled', 200);
            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
        }elseif($subscription->payment_gateway == 'paypal'){
            try {
                if($subscription->cancel_at){
                    return $this->error([], 'Subscription already canceled', 400);
                }

                 $paypalService = new PaypalPaymentService();
                 $cancel = $paypalService->cancelSubscription($subscription->subscription_id);


                if($cancel){
                    $subscription->update(
                        [
                            'cancel_at' => $subscription->end_at,
                        ]
                    );
                    return $this->success($subscription, 'Subscription canceled', 200);
                }



            } catch (\Exception $e) {
                return response()->json(['error' => $e->getMessage()], 400);
            }
        }
    }

}
