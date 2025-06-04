<?php

namespace App\Http\Controllers\Api\Mentor\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Notifications\BookingAcceptNotfication;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookingController extends Controller
{
    use ApiResponse;
    public function mentorBookingLists(Request $request){
        if($request->has("status")){
            $mentor=User::with('mentoreProfile')->find(auth('api')->user()->id);

            $meetingBookingLists=Booking::select(["id","user_id","time_slot_id","mentor_schedule_id","meet_link","fee","status"])->with('mentee:id,name,avatar','mentee.menteeProfile:id,user_id,university_name,grade_teach_id','mentee.menteeProfile.gradeTeach',"timeSlot:id,start_time,end_time","mentorSchedule:id,schedule_date","mentor:id")->where("mentor_id",$mentor->mentoreProfile->id)->where("status",$request->status)->get();
            // return count($meetingBookingLists);
            if(count($meetingBookingLists) <= 0){
                return $this->error([],"No Meetings Found",422);
            }else{

                return $this->success($meetingBookingLists,"$request->status booking lists",200);
            }
        }
    }

    public function acceptBookingRequest(Request $request,$id){


        $validator=Validator::make($request->all(), [
            "meet_link"=> "required|string",
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors()->first(),422);
        }



        $bookingRequest=Booking::select(["id","user_id","time_slot_id","mentor_schedule_id","meet_link","fee","status"])->with("mentee",'mentee.menteeProfile.gradeTeach',"timeSlot:id,start_time,end_time","mentorSchedule:id,schedule_date")->find($id);

        // return $bookingRequest->mentee;
        if(!$bookingRequest){
            return $this->error([],"Not Found this booking request",422);
        }
        // return $bookingRequest->status;

        if($bookingRequest->status == "pending"){
            $bookingRequest->update([
                "status"=>"scheduled",
                "meet_link"=>$request->meet_link,
            ]);
            $mentor=User::with('mentoreProfile')->find(auth('api')->user()->id);
            $bookingRequest->mentee->notify(new BookingAcceptNotfication(
                $mentor->name,
                $bookingRequest->timeSlot->start_time,
                $bookingRequest->timeSlot->end_time,
                $bookingRequest->mentorSchedule->schedule_date,
                $bookingRequest->meet_link,
                "Your booked meeting has accepted."
            ));

            $bookingRequest->load('mentee','mentee.menteeProfile.gradeTeach','timeSlot:id,start_time,end_time','mentorSchedule:id,schedule_date');
            return $this->success($bookingRequest,"The booking request accepted",200);
        }


        return $this->error([],"Already you have accepted the meeting request",422);


    }
}
