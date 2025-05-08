<?php

namespace App\Http\Controllers\Api\Review;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    use ApiResponse;

    public function index(Request $request){
        // dd($request->mentor_id);
        $reviews = Review::where('mentor_id',$request->mentor_id)->orderBy('created_at','desc')->get();
        if($reviews->isEmpty()){
            return $this->error([],"No review found",422);
        }
        return $this->success($reviews,"All reviews",200);

    }

    public function store(Request $request){
        $validator=Validator::make($request->all(),[
            "mentor_id"=>"required|integer",
            "review"=>"required|string",
            "rating"=>"required|integer"
        ]);


        if($validator->fails()){
            return $this->error([],$validator->errors(),422);
        }

        $review= Review::create([
            "user_id"=>auth('api')->user()->id,
            "mentor_id"=>$request->mentor_id,
            "rating"=>$request->rating,
            "review"=> $request->review,
        ]);

        return $this->success($review,"Thank for your review",200);
    }
}
