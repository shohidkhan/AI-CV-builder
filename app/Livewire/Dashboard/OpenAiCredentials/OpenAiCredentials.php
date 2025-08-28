<?php

namespace App\Livewire\Dashboard\OpenAiCredentials;

use File;
use Livewire\Component;

class OpenAiCredentials extends Component
{
    public $primaryName = 'OpenAI Credentials', $primaryKeyLowercase = 'openai credentials', $primaryKeyPlural = 'OpenAI Credentials', $action = 'edit';
    public $openai_api_key;
    public function render()
    {
        $this->openai_api_key = env('OPENAI_API_KEY');
        return view('livewire.dashboard.open-ai-credentials.open-ai-credentials')->layout('backend.app');
    }

    public function save(){
         $this->validate([
            'openai_api_key'       => 'nullable|string',
        ]);


         try {
                $envContent = File::get(base_path('.env'));
                $lineBreak  = "\n";
                $envContent = preg_replace([
                    '/OPENAI_API_KEY=(.*)\s/',
                ], [
                    'OPENAI_API_KEY=' . $this->openai_api_key . $lineBreak,
                ], $envContent);

                if ($envContent !== null) {
                    File::put(base_path('.env'), $envContent);
                }
                $this->dispatch('success', [
                    'title' => 'OpenAI Credentials updated successfully',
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
