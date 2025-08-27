<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\JobRole;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class JobRoleController extends Controller
{
    use ApiResponse;


    public function allJobRoles(){
        $data  = JobRole::all();
        if($data->isEmpty()){
            $this->error([],'No Job Roles Found',404);
        }


        return $this->success($data,'Job Roles Found',200);
    }
}
