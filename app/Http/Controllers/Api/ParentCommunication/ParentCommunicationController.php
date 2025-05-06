<?php

namespace App\Http\Controllers\Api\ParentCommunication;

use App\Http\Controllers\Controller;
use App\Models\ParentCommunication;
use Illuminate\Http\Request;

class ParentCommunicationController extends Controller
{
    //

    public function index(){
        $data=ParentCommunication::where('status','active')->orderBy('created_at')->get();
        return response()->json([
            'status' => true,
            'message' => 'Parent communication data',
            'data' => $data
        ]);
    }
}
