<?php

namespace App\Http\Controllers\Api\ClassManagement;

use App\Http\Controllers\Controller;
use App\Models\ClassManagement;
use Illuminate\Http\Request;

class ClassManagementController extends Controller
{
    //

    public function index(){
        $data=ClassManagement::where('status','active')->orderBy('created_at')->get();
        return response()->json([
            'status' => true,
            'message' => 'Class Management data',
            'data' => $data
        ]);
    }
}
