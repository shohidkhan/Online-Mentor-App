<?php

namespace App\Http\Controllers\Api\Mentee;

use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\MenteeProfile;
use App\Models\User;
use Illuminate\Support\Facades\Validator;

class MenteeController extends Controller
{

    use ApiResponse;

    public function index(){
        $user_id = auth('api')->user()->id;

        $userData = User::select(['id','name','email','role','avatar','bio','country','gender'])->With('menteeProfile:id,user_id,username,grade_teach_id,university_name','menteeProfile.gradeTeach')->findOrFail($user_id);

        return $this->success($userData,'Mentee data',200);
    }

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            'grade_teach_id'=>'required|exists:grade_teaches,id',
            'username'=>'required|string',
            'country'=>'required|string',
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }


        $user_id=auth('api')->user()->id;
        $user=User::findOrFail($user_id);
        $user->update([
            'country'=> $request->country,
        ]);
        // dd($user);
        $userData=[
            'grade_teach_id'=>$request->grade_teach_id,
            'username'=>$request->username,
        ];
        // dd($user);
        $menteeProfile=MenteeProfile::updateOrCreate([
            'user_id'=> $user_id
        ],$userData);

        $menteeProfile->load([
            'gradeTeach:id,title','user:id,name,email,avatar'
        ]);

        return $this->success($menteeProfile,"Mentee's Profile Created Succesfully",200);

    }





    public function professionalUpdate(Request $request){
        $validator=Validator::make($request->all(),[
            'university_name'=>'nullable|string',
            'grade_teach_id'=>'nullable|exists:grade_teaches,id',
        ]);
        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $user_id=auth('api')->user()->id;

        $menteeProfile = MenteeProfile::with('user','gradeTeach')->where('user_id',$user_id)->first();

        if(!$menteeProfile){
            return $this->error([],'Mentee profile not found',404);
        }

        $menteeProfile->update([
            'user_id'=> $user_id,
            'university_name'=>$request->university_name ?? $menteeProfile->university_name,
            'grade_teach_id'=> $request->grade_teach_id ?? $menteeProfile->grade_teach_id ,
        ]);
        $menteeProfile->load(['user:id,name,email,avatar','gradeTeach:id,title']);

        return $this->success($menteeProfile,'Mentee Professional Information Updated.',200);
    }
}
