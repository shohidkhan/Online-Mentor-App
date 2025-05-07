<?php

namespace App\Http\Controllers\Api\ConflictWithColleague;

use App\Http\Controllers\Controller;
use App\Models\ConflictWithColleague;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ConflictWithColleagueController extends Controller
{
    use ApiResponse;
    public function index(){
     

        $data=ConflictWithColleague::where('status','active')->orderBy('created_at')->get();
        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data,'Conflict with colleagues list', 200);
    }
}
