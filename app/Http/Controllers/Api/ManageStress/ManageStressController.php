<?php

namespace App\Http\Controllers\Api\ManageStress;

use App\Http\Controllers\Controller;
use App\Models\ManagingStress;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ManageStressController extends Controller
{
    use ApiResponse;
    public function index(){
        $data=ManagingStress::where('status','active')->orderBy('created_at')->get();
        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data,'Managing stress list', 200);
    }
}
