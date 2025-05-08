<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    use ApiResponse;

    public function index(){
        $data=Curriculum::where('status','active')->get();

        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data,'Curriculum list', 200);
    }
}
