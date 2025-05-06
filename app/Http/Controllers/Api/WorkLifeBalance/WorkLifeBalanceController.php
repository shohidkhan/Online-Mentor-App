<?php

namespace App\Http\Controllers\Api\WorkLifeBalance;

use App\Http\Controllers\Controller;
use App\Models\WorkLifeBalance;
use Illuminate\Http\Request;

class WorkLifeBalanceController extends Controller
{
    //

    public function index(){
        $data=WorkLifeBalance::where('status','active')->orderBy('created_at')->get();
        return response()->json([
            'status' => true,
            'message' => 'Work life balance data',
            'data' => $data
        ]);
    }
}
