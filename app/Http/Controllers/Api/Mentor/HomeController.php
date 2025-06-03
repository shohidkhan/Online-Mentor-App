<?php

namespace App\Http\Controllers\Api\Mentor;

use App\Models\User;
use App\Models\Booking;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    use ApiResponse;

    public function index(){
        $mentor=User::with('mentoreProfile')->findOrFail(auth('api')->user()->id);
        // return $mentor;
        $available_meetings= Booking::select(["id","user_id","time_slot_id","mentor_schedule_id"])->with('mentee:id,name,avatar',"timeSlot:id,start_time,end_time","mentorSchedule:id,schedule_date")->where('mentor_id',$mentor->mentoreProfile->id)->where("status","scheduled")->get();

        if($available_meetings->isEmpty()){
            return $this->error([],"Not Found upcoming Meetings",422);
        }

        return $this->success($available_meetings,"Upcoming Meetings",200);
    }


    public function meetingDetails($id){
        $meetingDetails=Booking::select(["id","user_id","time_slot_id","mentor_schedule_id","meet_link","fee"])->with('mentee:id,name,avatar',"timeSlot:id,start_time,end_time","mentorSchedule:id,schedule_date","mentee.menteeProfile:id,user_id,university_name,grade_teach_id","mentee.menteeProfile.gradeTeach:id,title")->find($id);

        if(!$meetingDetails){
            return $this->error([],"Not Found Meeting Details",422);
        }
         return $this->success($meetingDetails,"Meetings Details",200);
    }



}
