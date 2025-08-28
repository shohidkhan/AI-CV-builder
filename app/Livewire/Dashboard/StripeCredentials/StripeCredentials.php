<?php

namespace App\Livewire\Dashboard\StripeCredentials;

use File;
use Livewire\Component;

class StripeCredentials extends Component
{
    public $primaryName = 'Stripe Credentials', $primaryKeyLowercase = 'stripe credentials', $primaryKeyPlural = 'Stripe Credentials', $action = 'edit';
    public $stripe_public_key, $stripe_secret_key;
    public function render()
    {
        $this->stripe_public_key = env('STRIPE_PUBLIC_KEY');
        $this->stripe_secret_key = env('STRIPE_SECRET_KEY');
        return view('livewire.dashboard.stripe-credentials.stripe-credentials')->layout('backend.app');
    }


    public function save(){
         $this->validate([
            'stripe_public_key'       => 'nullable|string',
            'stripe_secret_key'         => 'nullable|string',
        ]);


         try {
                $envContent = File::get(base_path('.env'));
                $lineBreak  = "\n";
                $envContent = preg_replace([
                    '/STRIPE_PUBLIC_KEY=(.*)\s/',
                    '/STRIPE_SECRET_KEY=(.*)\s/',
                ], [
                    'STRIPE_PUBLIC_KEY=' . $this->stripe_public_key . $lineBreak,
                    'STRIPE_SECRET_KEY=' . $this->stripe_secret_key . $lineBreak,
                ], $envContent);

                if ($envContent !== null) {
                    File::put(base_path('.env'), $envContent);
                }
                $this->dispatch('success', [
                    'title' => 'Stripe Credentials updated successfully',
                    'type' => "success",
                ]);
            } catch (Exception) {
                $this->dispatch('success', [
                    'title' => 'Failed to update.',
                    'type' => "error",
                ]);
            }
    }
}
