<?php

namespace App\Http\Controllers\Api\ParentCommunication;

use App\Http\Controllers\Controller;
use App\Models\ParentCommunication;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ParentCommunicationController extends Controller
{
    use ApiResponse;

    public function index(){
        $data=ParentCommunication::where('status','active')->orderBy('created_at')->get();
        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data,'Parent communication list', 200);
    }
}
