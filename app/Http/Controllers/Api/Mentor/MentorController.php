<?php

namespace App\Http\Controllers\Api\Mentor;

use App\Http\Controllers\Controller;
use App\Models\MenteeProfile;
use App\Models\MentorProfile;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MentorController extends Controller
{
    use ApiResponse;


    public function index(Request $request){
        $user_id = auth('api')->user()->id;

        $userData = User::select(['id','name','email','role','avatar'])->With('mentoreProfile:id,user_id,username,bio,grade_teach,university_name,gender,country,expertise,area_mentorship')->findOrFail($user_id);

        return $this->success($userData,'Mentee data',200);
    }

    public function store(Request $request){

        $validator = Validator::make($request->all(),[
            'hourly_fee' => 'required|numeric|max:1000',
            'curriculum_id'=>'required|exists:curriculums,id',
            'class_management_id'=>'required|exists:class_managements,id',
            'parent_communication_id'=>'required|exists:parent_communications,id',
            'work_life_balance_id'=>'required|exists:work_life_balances,id',
            'managing_stress_id'=>'required|exists:managing_stresses,id',
            'conflict_with_colleagues_id'=>'required|exists:conflict_with_colleagues,id',
            'other'=>'nullable|string',
            'area_mentorship'=>'required|string|max:255',
            'university_name'=>'required|string|max:255',
            'grade_teach_id'=>'required|exists:grade_teaches,id',
            'country'=>'required|string',
            'username'=>'required|string',
            'bio'=>'required|string'
        ]);

        if ($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $user_id = auth('api')->user()->id;
        $user= User::find($user_id);
        $user->update([
            'country'=>$request->country,
            'bio'=>$request->bio
        ]);
        $userData=[
            'hourly_fee'=>$request->hourly_fee,
            'area_mentorship'=>$request->area_mentorship,
            'university_name'=>$request->university_name,
            'grade_teach_id'=>$request->grade_teach_id,
            'username'=> $request->username,
            'other'=>$request->other,
            'curriculum_id'=>$request->curriculum_id,
            'class_management_id'=>$request->class_management_id,
            'parent_communication_id'=> $request->parent_communication_id,
            'work_life_balance_id'=>$request->work_life_balance_id,
            'managing_stress_id'=>$request->managing_stress_id,
            'conflict_with_colleagues_id'=>$request->conflict_with_colleagues_id,
        ];
        $mentorProfile=MentorProfile::updateOrCreate(
            ['user_id'=>$user_id ], $userData);


        return $this->success($mentorProfile,'Mentor Profile Created.',200);								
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
        $user=User::with('mentoreProfile')->findOrFail($user_id);
        // return $user;
        $user->update([
            'name'=> $request->name ?? $user->name,
            'email'=> $request->email??$user->email,
        ]);
        $user->mentoreProfile()->update([
            'user_id'=> $user_id,
            'gender'=> $request->gender ?? $user->mentoreProfile->gender,
            'bio'=>$request->bio ?? $user->mentoreProfile->gender,
            'country'=>$request->country ?? $user->mentoreProfile->country,
        ]);

        return $this->success($user,'Mentee Personal Information Updated.',200);
    }

    public function professionalUpdate(Request $request){
        $validator=Validator::make($request->all(),[
            'university_name'=>'nullable|string',
            'language'=>'nullable|string',
            'area_mentorship'=>'nullable|string',
            'grade_teach'=>'nullable|string',
            'expertise'=>'nullable|string',
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $user_id=auth('api')->user()->id;
        $user=User::with('mentoreProfile')->findOrFail($user_id);

        $user->mentoreProfile()->update([
            'user_id'=> $user_id,
            'university_name'=>$request->university_name ?? $user->university_name,
            'language'=>$request->language ?? $user->mentoreProfile->language,
            'area_mentorship'=>$request->area_mentorship ?? $user->mentoreProfile->area_mentorship,
            'grade_teach'=>$request->grade_teach ?? $user->mentoreProfile->grade_teach,
            'expertise'=>$request->expertise ?? $user->mentoreProfile->expertise
        ]);

        return $this->success($user,'Mentor Professional information updated',200);

    }

    public function getApply(){
        $user_id=auth('api')->user()->id;
        $user=User::select(['id'])->With('mentoreProfile:id,user_id,curriculum_id,class_management_id,parent_communication_id,work_life_balance_id,managing_stress_id,conflict_with_colleagues_id,other')->findOrFail($user_id);

        if(empty($user)){
            return $this->error($user,'No Data Found',404);
        }

        return $this->success($user,'Mentor Apply',200);
    }

    public function applyFilterUpdate(Request $request){
         $validator=Validator::make($request->all(),[
            'curriculum_id'=>'nullable|exists:curriculums,id',
            'class_management_id'=>'nullable|exists:class_managements,id',
            'parent_communication_id'=>'nullable|exists:parent_communications,id',
            'work_life_balance_id'=>'nullable|exists:work_life_balances,id',
            'managing_stress_id'=>'nullable|exists:managing_stresses,id',
            'conflict_with_colleagues_id'=>'nullable|exists:conflict_with_colleagues,id',
            'other'=>'nullable',         
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

         $user_id=auth('api')->user()->id;
        $user=User::with('mentoreProfile')->findOrFail($user_id);

        if(empty($user)){
            return $this->error($user,'No user Found',404);
        }
        $user->mentoreProfile->update([
            'curriculum_id'=>$request->curriculum_id ?? $user->mentoreProfile->curriculum_id,
            'class_management_id'=>$request->class_management_id ?? $user->mentoreProfile->class_management_id,
            'parent_communication_id'=>$request->parent_communication_id ?? $user->mentoreProfile->parent_communication_id,
            'work_life_balance_id'=>$request->work_life_balance_id ?? $user->mentoreProfile->work_life_balance_id,
            'managing_stress_id'=>$request->managing_stress_id ?? $user->mentoreProfile->managing_stress_id,
            'conflict_with_colleagues_id'=>$request->conflict_with_colleagues_id ?? $user->mentoreProfile->conflict_with_colleagues_id,
            'other'=>$request->other ?? $user->mentoreProfile->other,
        ]);

        return $this->success($user,'Mentor Apply filter updated',200);
    }
}
