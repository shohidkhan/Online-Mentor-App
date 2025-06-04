<?php

namespace App\Http\Controllers\Api\Mentee\Booking;

use App\Notifications\MeetingBookNotification;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Booking;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\MentorProfile;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Console\Scheduling\Schedule;

class BookingController extends Controller
{
    use ApiResponse;

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            "mentor_id"=>"required|integer|exists:mentor_profiles,id",
            "mentor_schedule_id"=>"required|integer|exists:mentorship_schedules,id",
            'time_slot_id'=>"required|integer|exists:schedule_time_slots,id",
            "fee"=>"required",
            "meet_link"=>"nullable|string"
        ]);

        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        //existing time wise booking
        $exist_time_slot=Booking::with("timeSlot")->where("time_slot_id",$request->time_slot_id)->first();

        //Find Mentor User name
        $mentor=MentorProfile::with('user')->findOrFail($request->mentor_id);

        if($exist_time_slot){
            $formattedTime = Carbon::createFromFormat('H:i:s', $exist_time_slot->timeSlot->start_time)->format('g:i A');
            return $this->error([]," Already meeting booked with {$mentor->user->name} at {$formattedTime}",422);
        }

        $data = $request->all();
        $data['user_id'] = auth('api')->user()->id;
        $booking = Booking::create($data);

        $user=User::findOrFail($data['user_id']);
        $bookedMeeting= Booking::with('mentee','mentor','mentor.user','timeSlot','mentorSchedule')->where('id', $booking->id)->first();

        // return $bookedMeeting;
        $user->notify(new MeetingBookNotification(
           $bookedMeeting->mentor->user->name,
           $bookedMeeting->timeSlot->start_time,
           $bookedMeeting->timeSlot->end_time,
           $bookedMeeting->mentorSchedule->schedule_date,
           $bookedMeeting->fee,
           "You have booked a meeting",
           ['mail'],
           $user->name
        ));


        $bookedMeeting->mentor->user->notify(new MeetingBookNotification(
           $bookedMeeting->mentor->user->name,
           $bookedMeeting->timeSlot->start_time,
           $bookedMeeting->timeSlot->end_time,
           $bookedMeeting->mentorSchedule->schedule_date,
           $bookedMeeting->fee,
           "has booked a meeting",
           ['database'],
           $user->name
        ));

        $booking->load('mentee:id,name,email','mentor:id,hourly_fee,username,university_name,expertise,area_mentorship,language','timeSlot:id,start_time,end_time','mentorSchedule:id,schedule_date');

        return $this->success($booking,"We have emailed you the meeting details",200);
    }


    //mentee booking lists

    Public function menteeBookingLists(Request $request){

        if($request->has("status")){
            $menteeBookinLists=Booking::where("user_id",auth('api')->user()->id)->where("status",$request->status)->get();
            if(count($menteeBookinLists) <=0){
                return $this->error([],"No Meetings Found",422);
            }
            return $this->success($menteeBookinLists,"",200);
        }
    }

    public function menteBookingDetails($id){
        $bookingDeatils=Booking::select(['fee','id',"mentor_id","time_slot_id","mentor_schedule_id","meet_link"])->with("mentor:id,user_id,hourly_fee,university_name,grade_teach_id",'mentor.gradeTeach',"mentor.user:id,name","timeSlot:id,start_time,end_time","mentorSchedule:id,schedule_date")->where("id",$id)->where("user_id",auth("api")->user()->id)->get();

        if(empty($bookingDeatils)){
            return $this->error([],"Booking Details Not Found",422);
        }
        return $this->success($bookingDeatils,"Booking Details",200);
    }
}
