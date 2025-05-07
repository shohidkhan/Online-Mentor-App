<?php

namespace App\Http\Controllers\Api\ClassManagement;

use App\Http\Controllers\Controller;
use App\Models\ClassManagement;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ClassManagementController extends Controller
{
    use ApiResponse;

    public function index(){
        $data=ClassManagement::where('status','active')->orderBy('created_at')->get();
        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data,'Class management list', 200);
    }
}
