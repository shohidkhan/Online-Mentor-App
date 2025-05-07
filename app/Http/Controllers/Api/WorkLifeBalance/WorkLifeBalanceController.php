<?php

namespace App\Http\Controllers\Api\WorkLifeBalance;

use App\Http\Controllers\Controller;
use App\Models\WorkLifeBalance;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class WorkLifeBalanceController extends Controller
{
    use ApiResponse;

    public function index(){
        $data=WorkLifeBalance::where('status','active')->orderBy('created_at')->get();
        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data,'Work life balance list', 200);
    }
}
