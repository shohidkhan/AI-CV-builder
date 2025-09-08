<?php

namespace App\Notifications;

use App\Mail\SubscriptionExpirationMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionExpirationNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public  $message;
    public $user;
    public function __construct($message, $user)
    {
        $this->message = $message;
        $this->user = $user;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {

        info("{$this->user->is_email_notification} is email notification before check subscription expiration");
        if($this->user->is_email_notification){
            return ['mail','database'];
        }else{

            return ['database'];
        }
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable)
    {
         return (new SubscriptionExpirationMail(
                $this->message,
                $this->user
            ))->to($notifiable->email);
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            "title" => "Subscription Expiration",
            "message" => $this->message
        ];
    }
}
