<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Models\User;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\MentorProfile;
use Illuminate\Validation\Rule;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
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
        $user = User::with('mentoreProfile','menteeProfile')->findOrFail($id);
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
            'name' => 'nullable|string|max:255',
            'email' => [
                'nullable',
                'email',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'gender' => 'required|in:male,female,other',
            'country'=>'nullable|string|max:255',
            //bio long text validation
            'bio'=>'nullable|string|max:1000'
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

            $updatedData = [
                'avatar' => $imageName,
                'name' => $request->name ?? $user->name,
                'email'=> $request->email ?? $user->email,
                'gender'=> $request->gender ?? $user->gender,
                'country'=> $request->country ?? $user->country,
                'bio'=> $request->bio ?? $user->bio,
            ];
            User::where('id', $user->id)->update($updatedData);
            return $this->success($user, 'User updated successfully', '200');
        } catch (\Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }


    public function userAvatarUpdate(Request $request){
        try{
            $validator = Validator::make($request->all(), [
                'avatar' => 'nullable|image|mimes:jpeg,png,gif|max:5120',
            ]);
            $id = auth('api')->user()->id;
            $user=User::findOrFail($id);
            if ($validator->fails()) {
                return $this->error([], $validator->errors()->first(), 422);
            }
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

                $user->avatar = $imageName;
                $user->save();
                return $this->success([],'Profile Picture Updated',200);

        }catch(Exception $e){
            return $this->error([], $e->getMessage(),500);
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
