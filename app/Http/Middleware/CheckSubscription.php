<?php

namespace App\Http\Middleware;

use App\Traits\ApiResponse;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CheckSubscription
{
    use ApiResponse;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
          $user = Auth::user();


        //   if($user->subscriptions())

        // return $this->success($user->subscriptions,'dsf',200);

        if($user->subscriptions->isEmpty()){
            return $this->error([], 'You have to Subscribe our plan to continue', 404);
        }


        // get active subscription
        $subscription = $user->subscriptions()
            ->where('status', 'active')
            ->whereDate('end_at', '>=', now())
            ->latest()
            ->first();

        if (!$subscription) {
            return $this->error([], 'Your subscription has expired.', 404);
        }
        return $next($request);
    }
}
