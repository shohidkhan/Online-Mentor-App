<?php

namespace App\Http\Controllers\Api\GradeTeach;

use App\Http\Controllers\Controller;
use App\Models\GradeTeach;
use Illuminate\Http\Request;

class GradeTeachController extends Controller
{
    //
    public function index(){
        $data=GradeTeach::where('status','active')->orderBy('created_at')->get();
        return response()->json([
            'status' => true,
            'message' => 'Managing stress data',
            'data' => $data
        ]);
    }
}
