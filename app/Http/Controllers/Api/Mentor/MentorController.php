<?php

namespace App\Http\Controllers\Api\Mentor;

use App\Http\Controllers\Controller;
use App\Models\MenteeProfile;
use App\Models\MentorProfile;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MentorController extends Controller
{
    use ApiResponse;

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
            'years_of_experience'=>'required|numeric|max:100',
            'language'=>'required|string|max:255',
            'university_name'=>'required|string|max:255',
            'grade_teach'=>'required|string',
            'country'=>'required|string',
            'username'=>'required|string',
            'expertise'=>'required|string',
        ]);

        if ($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $user_id = auth('api')->user()->id;
        $userData=[
            'hourly_fee'=>$request->hourly_fee,
            'area_mentorship'=>$request->area_mentorship,
            'years_of_experience'=> $request->years_of_experience,
            'language'=>$request->language,
            'country'=>$request->country,
            'university_name'=>$request->university_name,
            'grade_teach'=>$request->grade_teach,
            'username'=> $request->username,
            'expertise'=>$request->expertise,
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
}
