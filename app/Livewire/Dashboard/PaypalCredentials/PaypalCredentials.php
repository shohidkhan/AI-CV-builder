<?php

namespace App\Livewire\Dashboard\PaypalCredentials;

use File;
use Livewire\Component;

class PaypalCredentials extends Component
{
    public $primaryName = 'Paypal Credentials', $primaryKeyLowercase = 'paypal credentials', $primaryKeyPlural = 'Paypal Credentials', $action = 'edit';
    public $paypal_client_id, $paypal_secret_key,$paypal_mode;
    public function render()
    {
        $this->paypal_client_id = env('PAYPAL_CLIENT_ID');
        $this->paypal_secret_key = env('PAYPAL_CLIENT_SECRET_KEY');
        $this->paypal_mode = env('PAYPAL_MODE');
        return view('livewire.dashboard.paypal-credentials.paypal-credentials')->layout('backend.app');
    }

    public function save(){

        $this->validate([
            'paypal_client_id'       => 'nullable|string',
            'paypal_secret_key'         => 'nullable|string',
            'paypal_mode'         => 'nullable|string',
        ]);



         try {
                $envContent = File::get(base_path('.env'));
                $lineBreak  = "\n";
                $envContent = preg_replace([
                    '/PAYPAL_CLIENT_ID=(.*)\s/',
                    '/PAYPAL_MODE=(.*)\s/',
                    '/PAYPAL_CLIENT_SECRET_KEY=(.*)\s/',
                ], [
                    'PAYPAL_CLIENT_ID=' . $this->paypal_client_id . $lineBreak,
                    'PAYPAL_MODE=' . $this->paypal_mode . $lineBreak,
                    'PAYPAL_CLIENT_SECRET_KEY=' . $this->paypal_secret_key . $lineBreak,
                ], $envContent);

                if ($envContent !== null) {
                    File::put(base_path('.env'), $envContent);
                }
                $this->dispatch('success', [
                    'title' => 'Paypal Credentials updated successfully',
                    'type' => "success",
                ]);
            } catch (Exception) {
                $this->dispatch('success', [
                    'title' => 'Failed to update.',
                    'type' => "error",
                ]);
            }

            // dd($this->paypal_mode);
    }
}
