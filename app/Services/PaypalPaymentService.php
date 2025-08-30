<?php

namespace App\Services;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaypalPaymentService
{
    use ApiResponse;


	public function payment($paypal_plan_id,$first_name,$surname,$email,$user_id,$country,$city,$state,$zip_code){
        $data = [
            'plan_id' => $paypal_plan_id,
            'subscriber' => [
                'name' => [
                    'given_name' => $first_name,
                    'surname' => $surname,
                ],
                'email_address' => $email,
            ],
            'application_context' => [
                'brand_name' => config('app.name'),
                'locale' => 'en-US',
                'shipping_preference' => 'NO_SHIPPING',
                'user_action' => 'SUBSCRIBE_NOW',
                'payment_method' => [
                    'payer_selected' => 'PAYPAL',
                    'payee_preferred' => 'IMMEDIATE_PAYMENT_REQUIRED',
                ],
                'return_url' => route('payments.paypal.success',['user_id' => $user_id,'first_name' => $first_name,'surname' => $surname,'email' => $email,'country' => $country,'city' => $city,'state' => $state,'zip_code' => $zip_code]),
                'cancel_url' => route('payments.cancel'),
            ],
        ];


        try {
            $provider = new PayPalClient;
            $provider->setApiCredentials(config('paypal'));  // Make sure config has correct credentials
            $token = $provider->getAccessToken();
            $provider->setAccessToken($token);

            $response = $provider->createSubscription($data);

            if (isset($response['id'])) {
                // Find the approval URL and redirect user there
                foreach ($response['links'] as $link) {
                    if ($link['rel'] == 'approve') {
                        // return $link['href'];
                        return response()->json([
                            'success' => true,
                            'message' => 'Subscription created successfully',
                            'data' => ['url' => $link['href']],
                        ], 200);
                    }
                }
                return $this->error([], 'Approval link not found', 500);
            }

            return $this->error($response, 'Subscription creation failed', 500);
        } catch (\Exception $e) {
            Log::error('PayPal Subscription Creation Error: ' . $e->getMessage());
            return $this->error([], 'Exception: ' . $e->getMessage(), 500);
        }
    }
}

