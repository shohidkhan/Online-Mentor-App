<?php

namespace App\Http\Controllers\Api\Mentor\Review;

use App\Models\User;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ReviewController extends Controller
{
    use ApiResponse;
    public function index(){
        $user_id= auth('api')->user()->id;
        // dd($user_id);
        $user=User::with('mentoreProfile')->findOrFail($user_id);
        // return $user;
        $reviews=Review::select(['id','user_id','mentor_id','rating','review'])->with('mentor:id,username,hourly_fee,university_name,expertise,language,area_mentorship,grade_teach_id','mentor.gradeTeach:id,title','mentee:id,name,email,role,country','mentee.menteeProfile:id,user_id,username,grade_teach_id,university_name','mentee.menteeProfile.gradeTeach:id,title')->where('mentor_id',$user->mentoreProfile->id)->get();

        if($reviews->isEmpty()){
            return $this->error([],'No Review Found',404);
        }

        return $this->success($reviews,'Mentor Review',200);
    }
}
