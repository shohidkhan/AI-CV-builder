<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    use ApiResponse;

    public function allNotifications(Request $request){
        $user = auth()->user();

        // All notifications
        // $notifications = $user->notifications;

        // // Unread notifications
        $unread = $user->unreadNotifications;

        // // Mark all as read
        // $user->unreadNotifications->markAsRead();

        return $this->success($unread, 'All notifications', 200);
    }

    public function updateEmailNotification(Request $request){
        $user = auth()->user();
        $user->is_email_notification = !$user->is_email_notification;
        $user->save();

        return $this->success($user, 'Email notification preference updated successfully', 200);
    }

    public function updateNotification(Request $request){
        $user = auth()->user();
        $user->is_notification = !$user->is_notification;
        $user->save();

        return $this->success($user, 'Notification preference updated successfully', 200);
    }

    public function updateApplicationDeadline(Request $request){
        $user = auth()->user();
        $user->is_application_deadline = !$user->is_application_deadline;
        $user->save();

        return $this->success($user, 'Application deadline updated successfully', 200);
    }

    public function updateInterviewPreparation(Request $request){
        $user = auth()->user();
        $user->is_interview_preparation = !$user->is_interview_preparation;
        $user->save();

        return $this->success($user, 'Interview preference updated successfully', 200);
    }

    public function updateExpiringSubscription(Request $request){
        $user = auth()->user();
        $user->is_expiring_subscription = !$user->is_expiring_subscription;
        $user->save();

        return $this->success($user, 'Interview preference updated successfully', 200);
    }

    public function allNotificationRead(Request $request){
        $user = auth()->user();

        $user->unreadNotifications->markAsRead();

        return $this->success([], 'All notifications marked as read', 200);
    }
}
