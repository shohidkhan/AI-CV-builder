<?php

namespace App\Services;
use App\Traits\ApiResponse;
use Http;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PaypalPaymentService
{
    use ApiResponse;

    protected $baseUrl;
    protected $secret;
    protected $clientId;

    public function __construct(){
        $this->clientId = config('services.paypal.client_id');
        $this->secret = config('services.paypal.client_secret');
        $this->baseUrl = config('services.paypal.mode') === 'live' ? 'https://api-m.paypal.com' : 'https://api-m.sandbox.paypal.com';
    }


	public function payment($paypal_plan_id,$first_name = null,$surname = null,$email=null,$user_id,$country=null,$city=null,$state=null,$zip_code=null,$cancel_redirect_url=null,$success_redirect_url=null){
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
                'return_url' => route('payments.paypal.success',['user_id' => $user_id,'first_name' => $first_name,'surname' => $surname,'email' => $email,'country' => $country,'city' => $city,'state' => $state,'zip_code' => $zip_code,'success_redirect_url' => $success_redirect_url]),
                'cancel_url' => route('payments.cancel',['cancel_redirect_url' => $cancel_redirect_url,]),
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
                        $subscriptionId = $response['id'];
                        $approvalUrl = $link['href'] . '&subscription_id=' . $subscriptionId;
                        return $this->success(['url' => $approvalUrl,'subscription_id' =>$response['id']],'Subscription created successfully',200);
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

    public function cancelSubscription($subscription_id){

        $response = Http::asForm()->withBasicAuth($this->clientId, $this->secret)
            ->post("{$this->baseUrl}/v1/oauth2/token", [
                'grant_type' => 'client_credentials',
        ]);

        $token = $response->json()['access_token'];

         $response = Http::withToken($token)->post("https://api-m.sandbox.paypal.com/v1/billing/subscriptions/{$subscription_id}/cancel", [
            'headers' => [
                'Authorization' => "Bearer {$token}",
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'reason' => 'Customer requested cancellation'
            ],
        ]);

        return $response->json();
    }
}

