<?php

namespace App\Http\Controllers\Api\UserCategory;

use App\Http\Controllers\Controller;
use App\Models\UserCategory;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class UserCategoryController extends Controller
{
    use ApiResponse;


    public function store(Request $request){
        $validator= Validator::make($request->all(),[
            'category_id'=>'required|array',
            'category_id.*'=>'integer',
        ]);

        if($validator->fails()){
            return $this->error([],
                $validator->errors()->first(),
                422
            );
        }

        $user = auth('api')->user();

        foreach($request->category_id as $key => $value){
            UserCategory::create([
                'user_id' => $user->id,
                'category_id'=>$request->category_id[$key],
            ]);
        }
        return $this->success([],'User category added successfully', 200);

    }


    public function getUserCategory(){
        $userCategory=UserCategory::with('category','user')->where('user_id',auth()->user()->id)->get();

        if($userCategory->isEmpty()){
            return $this->error([],'user category not found',422);
        }

        return $this->success($userCategory,'User categories',200);
    }

    public function updateUserCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|array',
            'category_id.*' => 'integer|exists:categories,id',
        ]);

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        $user = auth()->user();

        // Use the categories() relationship defined in User model
        $user->categories()->sync($request->category_id);

        // Optional: Load the categories to return
        $user->load('categories');

        return $this->success($user, 'User categories updated', 200);
    }

}
