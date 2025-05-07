<?php

namespace App\Http\Controllers\Api\GradeTeach;

use App\Http\Controllers\Controller;
use App\Models\GradeTeach;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class GradeTeachController extends Controller
{
    //
    use ApiResponse;
    public function index(){
        $data=GradeTeach::where('status','active')->orderBy('created_at')->get();
        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data,'Grade Teach list', 200);
    }
}
