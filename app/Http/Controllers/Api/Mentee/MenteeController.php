<?php

namespace App\Http\Controllers\Api\Mentee;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MenteeProfile;
use Illuminate\Support\Facades\Validator;

class MenteeController extends Controller
{

    use ApiResponse;
    
    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'grade_teach'=>'required|string',
            'country'=>'required|string',
            'username'=>'required|string',
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $user_id=auth('api')->user()->id;
            $userData=[
                'grade_teach'=>$request->grade_teach,
                'country'=>$request->country,
                'username'=>$request->username,
            ];
        $menteeProfile=MenteeProfile::updateOrCreate([
            'user_id'=> $user_id
        ],$userData
    );

        return $this->success($menteeProfile,"Mentee's Profile Created Succesfully",200);

    }
}
