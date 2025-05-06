<?php

namespace App\Http\Controllers\Api\Curriculum;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use Illuminate\Http\Request;

class CurriculumController extends Controller
{
    //

    public function index(){
        $data=Curriculum::where('status','active')->get();
        return response()->json([
            'status' => true,
            'message' => 'Curriculum data',
            'data' => $data
        ]);
    }
}
