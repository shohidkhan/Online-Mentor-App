<?php

namespace App\Http\Controllers\Api\ConflictWithColleague;

use App\Http\Controllers\Controller;
use App\Models\ConflictWithColleague;
use Illuminate\Http\Request;

class ConflictWithColleagueController extends Controller
{
    public function index(){
        $data=ConflictWithColleague::where('status','active')->orderBy('created_at')->get();
        return response()->json([
            'status' => true,
            'message' => 'Managing stress data',
            'data' => $data
        ]);
    }
}
