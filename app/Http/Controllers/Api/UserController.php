<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use App\Models\MentorProfile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    use ApiResponse;

    /**
     * Fetch User data based on user_id
     *
     * @return \Illuminate\Http\JsonResponse  JSON response with success or error.
     */

    public function userData()
    {
        $id = auth('api')->user()->id;
        $user = User::with('mentoreProfile')->findOrFail($id);
        if (!$user) {
            return $this->error([], 'User Not Found', 404);
        }
        return $this->success($user, 'User data fetched successfully', '200');
    }

    /**
     * Update User Infromation
     *
     * @param  \Illuminate\Http\Request  $request  The HTTP request with the register query.
     * @return \Illuminate\Http\JsonResponse  JSON response with success or error.
     */

    public function userUpdate(Request $request)
    {
        // dd($request->all());
        $id = auth('api')->user()->id;
        $user=User::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'avatar' => 'nullable|image|mimes:jpeg,png,gif|max:5120',
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'gender' => 'required|in:male,female,other',
            'country'=>'nullable|string|max:255',
            //bio long text validation
            'bio'=>'nullable|string|max:1000',
            'grade_tech'=>'required|string|max:255',
            'university_name'=>'nullable|string|max:255',
            'username'=>'nullable|string|max:255',
        ]);
      

        if ($validator->fails()) {
            return $this->error([], $validator->errors()->first(), 422);
        }

        try {
              //user avator
              if ($request->hasFile('avatar')) {
                if ($user->avatar) {
                    $previousImagePath = public_path($user->avatar);
                    if (file_exists($previousImagePath)) {
                        unlink($previousImagePath);
                    }
                }

                $image = $request->file('avatar');
                $imageName = uploadImage($image, 'User/Avatar');
            } else {
                $imageName = $user->avatar;
            }

            $commonData = [
                'avatar' => $imageName,
                'name' => $request->name,
                'email'=> $request->email,
                'gender'=> $request->gender,
                'country'=> $request->country,
                'bio'=> $request->bio,
                'grade_teach'=> $request->grade_tech,
                'university_name'=> $request->university_name,
                'username'=> $request->username,
            ];

            if($user->role=='mentee'){
              
                //update mentee profile
                
                
                User::where('id', $user->id)->update($commonData);
            }else{
                $mentorValidator = Validator::make($request->all(), [
                    'hourly_fee' => 'required|numeric|max:1000',
                    'curriculum_id'=>'nullable|exists:curriculums,id',
                    'class_management_id'=>'nullable|exists:class_managements,id',
                    'parent_communication_id'=>'nullable|exists:parent_communications,id',
                    'work_life_balance_id'=>'nullable|exists:work_life_balances,id',
                    'managing_stress_id'=>'nullable|exists:managing_stresses,id',
                    'conflict_with_colleagues_id'=>'nullable|exists:conflict_with_colleagues,id',
                    'other'=>'nullable',
                    'expertise_area'=>'nullable|string|max:255',
                    'area_mentorship'=>'nullable|string|max:255',
                    'years_of_experience'=>'nullable|numeric|max:100',
                    'language'=>'nullable|string|max:255',
                ]);

                if ($mentorValidator->fails()) {
                    return $this->error([], $mentorValidator->errors()->first(), 422);
                }
                $mentorData =  [
                    'user_id' => $user->id,
                    'avatar' => $imageName,
                    'hourly_fee'=> $request->hourly_fee,
                    'curriculum_id'=>$request->curriculum_id,
                    'class_management_id'=>$request->class_management_id,
                    'parent_communication_id'=>$request->parent_communication_id,
                    'work_life_balance_id'=>$request->work_life_balance_id,
                    'managing_stress_id'=>$request->managing_stress_id,
                    'conflict_with_colleagues_id'=>$request->conflict_with_colleagues_id,
                    'other'=>$request->other,
                    'experties'=>$request->experties,
                    'area_mentorship'=>$request->area_mentorship,
                    'years_of_experience'=>$request->years_of_experience,
                    'language'=>$request->language,
                ];
                User::where('id', $user->id)->update($commonData);
                MentorProfile::updateOrCreate([
                    'user_id'=> $user->id,
                ],
                $mentorData);
            
            }

            return $this->success($user, 'User updated successfully', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
    

    /**
     * Logout the authenticated user's account
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */
    public function logout()
    {

        try {
            auth()->guard('api')->logout();

            return $this->success([], 'Successfully logged out', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }


    }


    /**
     * Reset the authenticated user's password
     
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */

     public function updatePassword(Request $request){
        try{

            $validator = Validator::make($request->all(), [
                'old_password' => 'required',
                'password' => 'required|min:8|confirmed',
            ]);
            if($validator->fails()){
                return $this->error([], $validator->errors()->first(), 422);
            }
            $user_id = auth('api')->user()->id;
            $user = User::findOrFail($user_id);
            if (!Hash::check($request->old_password, $user->password)) {
                return $this->error([], 'Old password is incorrect', 422);
            }
            $user->password = Hash::make($request->password);

            $user->save();
            return $this->success([], 'Password updated successfully', '200');

        }catch(\Exception $e){

            return $this->error([], $e->getMessage(), 500);
        }
     }



    /**
     * Delete the authenticated user's account
     *
     * @return \Illuminate\Http\JsonResponse JSON response with success or error.
     */
    public function deleteUser()
    {
        try {
            // Get the authenticated user
            $user = auth('api')->user();

            // Delete the user's avatar if it exists
            if ($user->avatar) {
                $previousImagePath = public_path($user->avatar);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }

            // Delete the user
            $user->delete();

            return $this->success([], 'User deleted successfully', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}
