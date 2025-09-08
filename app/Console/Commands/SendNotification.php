<?php

namespace App\Console\Commands;

use App\Models\JobMatch;
use App\Models\Subscription;
use App\Models\User;
use App\Notifications\ApplicationDeadlineNotification;
use App\Notifications\SubscriptionExpirationNotification;
use Illuminate\Console\Command;

class SendNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'send:notification';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
{
    $this->info("🔔 Starting notifications...");

    $users = User::where('is_subscribed', true)
        ->where('is_notification', true)
        ->get();

    $this->info("Found {$users->count()} users to check.");

    foreach ($users as $user) {
        $this->info("Checking user: {$user->email}");

        $application = JobMatch::where('user_id', $user->id)->first();
        if ($application && $application->deadline) {
            $deadlineTs = strtotime($application->deadline);
            $daysLeft = floor(($deadlineTs - time()) / 86400);

            if ($deadlineTs - time() < 604800) {
                $this->info("➡️ Sending application deadline notification ({$daysLeft} days left).");
                $user->notify(new ApplicationDeadlineNotification(
                    "Your application deadline is {$application->deadline}. Please submit your application by then.",
                    $user
                ));
            }
        }

        $subscription = Subscription::where('user_id', $user->id)->first();
        if ($subscription && $user->is_expiring_subscription) {
            $endTs = strtotime($subscription->end_at);
            $daysLeft = floor(($endTs - time()) / 86400);

            if ($endTs - time() < 604800) {
                $this->info("➡️ Sending subscription expiry notification ({$daysLeft} days left).");
                $user->notify(new SubscriptionExpirationNotification(
                    "Your subscription expires on {$subscription->end_at}. Please renew your subscription.",
                    $user
                ));
            }
        }
    }

    $this->info("✅ Notifications process completed.");
}


}
