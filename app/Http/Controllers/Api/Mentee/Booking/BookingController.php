<?php

namespace App\Http\Controllers\Api\Mentee\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\MentorProfile;
use App\Traits\ApiResponse;
use Carbon\Carbon;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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
        $data['user_id'] = auth('api')->id();
        $booking = Booking::create($data);
        return $this->success($booking,"You Booked a meeting successfully with {$mentor->user->name}",200);
    }
}
