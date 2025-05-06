<?php

namespace App\Http\Controllers\Api\ManageStress;

use App\Http\Controllers\Controller;
use App\Models\ManagingStress;
use Illuminate\Http\Request;

class ManageStressController extends Controller
{
    //
    public function index(){
        $data=ManagingStress::where('status','active')->orderBy('created_at')->get();
        return response()->json([
            'status' => true,
            'message' => 'Managing stress data',
            'data' => $data
        ]);
    }
}
