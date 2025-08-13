<?php

namespace App\Livewire\Dashboard\Settings;

use Exception;
use Illuminate\Support\Facades\File;
use Livewire\Component;

class MailSetting extends Component
{
    public $primaryName = 'Mail Setting', $primaryKeyLowercase = 'mail setting', $primaryKeyPlural = 'Setting Mails', $action = 'edit';
    public $mail_mailer, $mail_host, $mail_port, $mail_username,$mail_password,$mail_encryption,$mail_from_address;
    public function render()
    {   $this->mail_mailer = env('MAIL_MAILER');
        $this->mail_host = env('MAIL_HOST');
        $this->mail_port = env('MAIL_PORT');
        $this->mail_username = env('MAIL_USERNAME');
        $this->mail_password = env('MAIL_PASSWORD');
        $this->mail_encryption = env('MAIL_ENCRYPTION');
        $this->mail_from_address = env('MAIL_FROM_ADDRESS');
        return view('livewire.dashboard.settings.mail-setting')->layout('backend.app');
    }



    public function save(){
         $this->validate([
            'mail_mailer'       => 'nullable|string',
            'mail_host'         => 'nullable|string',
            'mail_port'         => 'nullable|string',
            'mail_username'     => 'nullable|string',
            'mail_password'     => 'nullable|string',
            'mail_encryption'   => 'nullable|string',
            'mail_from_address' => 'nullable|string',
        ]);


         try {
                $envContent = File::get(base_path('.env'));
                $lineBreak  = "\n";
                $envContent = preg_replace([
                    '/MAIL_MAILER=(.*)\s/',
                    '/MAIL_HOST=(.*)\s/',
                    '/MAIL_PORT=(.*)\s/',
                    '/MAIL_USERNAME=(.*)\s/',
                    '/MAIL_PASSWORD=(.*)\s/',
                    '/MAIL_ENCRYPTION=(.*)\s/',
                    '/MAIL_FROM_ADDRESS=(.*)\s/',
                ], [
                    'MAIL_MAILER=' . $this->mail_mailer . $lineBreak,
                    'MAIL_HOST=' . $this->mail_host . $lineBreak,
                    'MAIL_PORT=' . $this->mail_port . $lineBreak,
                    'MAIL_USERNAME=' . $this->mail_username . $lineBreak,
                    'MAIL_PASSWORD=' . $this->mail_password . $lineBreak,
                    'MAIL_ENCRYPTION=' . $this->mail_encryption . $lineBreak,
                    'MAIL_FROM_ADDRESS=' . '"' . $this->mail_from_address . '"' . $lineBreak,
                ], $envContent);

                if ($envContent !== null) {
                    File::put(base_path('.env'), $envContent);
                }
                $this->dispatch('success', [
                    'title' => 'Password updated successfully',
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
