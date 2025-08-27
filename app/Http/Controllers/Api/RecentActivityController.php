<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\RecentActivity;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class RecentActivityController extends Controller
{
    use ApiResponse;


    public function allRecentActivities(){

        $allActivities = RecentActivity::where('user_id', auth()->id())->latest()->take(10)->get();

        if($allActivities->isEmpty()){
            return $this->error([], 'No recent activities found.', 404);
        }

        return $this->success($allActivities, 'Recent activities fetched successfully.', 200);
    }
}
