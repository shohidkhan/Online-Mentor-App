<?php

namespace App\Http\Controllers\Api\MentorshipSchedule;

use App\Http\Controllers\Controller;
use App\Models\MentorProfile;
use App\Models\MentorshipSchedule;
use App\Models\ScheduleTimeSlot;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MentorshipScheduleController extends Controller
{
    use ApiResponse;
    //


    public function store(Request $request)
    {
        // return "ok";
        DB::beginTransaction();
        try{
            // Validate the request data
            $validator = Validator::make($request->all(), [
                "schedule_date" => ["required", "date", "after_or_equal:" . Carbon::today()->toDateString()],
                "start_time"=>["required","array"],
                "start_time.*"=>["required","date_format:H:i"],
                "end_time"=>["required","array"],
                "end_time.*"=>["required","date_format:H:i"],
            ]);

            if ($validator->fails()) {
                return $this->error([], $validator->errors(), 422);
            }

            $userId = auth('api')->user()->id;

            $mentorProfile = MentorProfile::where('user_id', $userId)->first();



            $mentorshipSchedule = MentorshipSchedule::create([
                "mentor_profile_id" => $mentorProfile->id,
                "schedule_date" => Carbon::parse($request->schedule_date)->format('Y-m-d'),
            ]);
            foreach ($request->start_time as $key =>$value){
                ScheduleTimeSlot::create([
                    "mentorship_schedule_id"=> $mentorshipSchedule->id,
                    "start_time"=> $request->start_time[$key],
                    "end_time"=> $request->end_time[$key],
                ]);
            }
            $mentorshipSchedules = MentorshipSchedule::with("scheduleTimeSlots",'mentorProfile')->where('mentor_profile_id', $mentorProfile->id)->get();
            DB::commit();
            $mentorshipSchedule->load(['scheduleTimeSlots','mentorProfile']);
            return $this->success($mentorshipSchedules, 'Schedules added successfully', '200');
        }catch(\Exception $e){
            DB::rollBack();
            return $this->error([], $e->getMessage(), 500);
        }

    }


    public function show($id){

        // return $date;
        $data=MentorshipSchedule::with("scheduleTimeSlots","mentorProfile:id,username,hourly_fee,university_name,expertise,area_mentorship,language")->where('id', $id)->get();

        if($data->isEmpty()){
            return $this->error([],'Data not found', 404);
        }
        return $this->success($data, 'Mentorship schedule fetched successfully', '200');
    }


    public function update(Request $request,$id){
        $scheduleTimeSlot = ScheduleTimeSlot::find($id);
        if (!$scheduleTimeSlot) {
            return $this->error([], 'Schedule time slot not found', 404);
        }
        $validator = Validator::make($request->all(), [
            "start_time"=>["required","date_format:H:i"],
            "end_time"=>["required","date_format:H:i"],
        ]);
        if ($validator->fails()) {
            return $this->error([], $validator->errors(), 422);
        }
        $scheduleTimeSlot->start_time = $request->start_time;
        $scheduleTimeSlot->end_time = $request->end_time;
        $scheduleTimeSlot->save();

        $scheduleTimeSlot->load(['mentorshipSchedule']);

        return $this->success($scheduleTimeSlot,"Schedule time updated successfully", 200);
    }

    public function destroy($id){
        $scheduleTimeSlot = ScheduleTimeSlot::find($id);
        if (!$scheduleTimeSlot) {
            return $this->error([], 'Schedule time slot not found', 404);
        }
        $scheduleTimeSlot->delete();
        return $this->success([],"Schedule time deleted successfully", 200);
    }
}
