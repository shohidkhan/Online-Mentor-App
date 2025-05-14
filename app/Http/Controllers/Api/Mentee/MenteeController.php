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

        $userData = User::select(['id','name','email','role','avatar','country'])->With('menteeProfile:id,user_id,grade_teach_id,username,university_name','menteeProfile.gradeTeach')->findOrFail($user_id);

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
            'country'=>$request->country
        ]);

        $userData=[
            'grade_teach_id'=>$request->grade_teach_id,
            'username'=>$request->username,
        ];       
        // dd($user);
        $menteeProfile=MenteeProfile::updateOrCreate([
            'user_id'=> $user_id
        ],$userData
    );

        $user->load('menteeProfile');

        return $this->success($user,"Mentee's Profile Created Succesfully",200);

    }


    public function update(Request $request){
        $validator=Validator::make($request->all(),[
            'name'=>'nullable|string',
            'bio'=>'nullable|string',
            'gender'=>'string|nullable|in:male,female,other',
            'email'=>"nullable|string|email",
            'country'=>'nullable|string'
        ]);
        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $user_id=auth('api')->user()->id;
        $user=User::with('menteeProfile')->findOrFail($user_id);
        // return $user;
        $user->update([
            'name'=> $request->name ?? $user->name,
            'email'=> $request->email??$user->email,
        ]);
        $user->menteeProfile()->update([
            'user_id'=> $user_id,
            'gender'=> $request->gender ?? $user->menteeProfile->gender,
            'bio'=>$request->bio ?? $user->menteeProfile->gender,
            'country'=>$request->country ?? $user->menteeProfile->country,
        ]);

        return $this->success($user,'Mentee Personal Information Updated.',200);
    }


    public function professionalUpdate(Request $request){
        $validator=Validator::make($request->all(),[
            'university_name'=>'nullable|string',
            'grade_teach'=>'nullable|string',
        ]);
        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $user_id=auth('api')->user()->id;
        $user=User::with('menteeProfile')->findOrFail($user_id);

        $user->menteeProfile()->update([
            'user_id'=> $user_id,
            'university_name'=>$request->university_name ?? $user->menteeProfile->university_name,
            'grade_teach'=> $request->grade_teach ?? $user->menteeProfile->grade_teach ,
        ]);

        return $this->success($user,'Mentee Professional Information Updated.',200);
    }
}
