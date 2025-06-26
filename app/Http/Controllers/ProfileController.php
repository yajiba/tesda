<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Validator;
use App\Mail\Mailer;
use Illuminate\Support\Facades\Mail;
use App\Models\Classification;
use App\Models\Document;
use App\Rules\CheckAge;
use App\Models\Profile;
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function profile() {
        $user = Auth::user();
        if($user->roles->name == "student" ) {
            $class = Auth::user()->profile->classifications;
            $docs = Auth::user()->profile->submitted_documents;

            // Decode the JSON string into a PHP array

            $classificationIds = json_decode($class);
            $docsID = json_decode($docs);
            // Check if decoding was successful
            if ($classificationIds !== null) {
                // Retrieve records from the Classification table based on the IDs
                $classifications = Classification::whereIn('id', $classificationIds)->get();
                $sub_doc = Document::whereIn('id', $docsID)->get();

                return view('profile', [
                    'page_title' => 'Profile',
                    'user' => Auth::user(),
                    'classifications' => $classifications,
                    'documents' => $sub_doc,
                    'profile' => Auth::user()->profile,  // Use $classifications instead of $profile
                ]);
            } else {
                echo "Error decoding JSON string.";
            }
        }else{
            return view('profile', [
                'page_title' => 'Profile',
                'user' => Auth::user(),
                'classifications' => null,
                'documents' => null,
                'profile' => Auth::user()->profile,  // Use $classifications instead of $profile
            ]);
        }
    }

    public function resetPassword(Request $request,$token) {
        $user = User::find(Crypt::decryptString($token));
        if($user->status != 4) {
            return redirect()->route('login');
        }
        return view('auth.reset-password', [
            'page_title' => 'Reset Password',
            'id' => $token,
            'user' =>$user
        ]);

    }

    public function requestPassword(Request $request) {
        $user = User::where('email',$request->input('email'))->first();
        if($user){
            $newPassword = $this->generateRandomPassword();
            $maildata = [
                'id' => $user->id,
                'name' => $user->lname.", ".$user->fname." ".$user->mname,
                'password' => $newPassword,
                'subject' => 'Password Reset Request',
                'template' =>'emails.reset-password'

            ];
            $hashedPassword = Hash::make($newPassword);
            if($this->sendEmail($user->email,$maildata)){
                $user->password = $hashedPassword;
                if( $user->save()){
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Please check your email for your new password.'
                    ],200);
                }
            }

        }else{
            return response()->json([
                'status' => 'failed',
                'message' => 'Email is not registered.'
            ],422);
        }
    }
    function generateRandomPassword($length = 12) {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()-_=+[{]};:,<.>?';
        $password = '';

        $maxIndex = strlen($characters) - 1;

        for ($i = 0; $i < $length; $i++) {
            $randomIndex = rand(0, $maxIndex);
            $password .= $characters[$randomIndex];
        }
        return $password;
    }


    /**
     * Update the user's profile information.
     */
        public function update(Request $request)
    {
        try {
            // Log the request details for debugging
            \Log::info('Profile update request', [
                'has_file' => $request->hasFile('profile_image'),
                'all_files' => $request->allFiles(),
                'content_type' => $request->header('Content-Type')
            ]);

            DB::beginTransaction();

            $validatedData = $request->validate([
                'fname' => 'required|string|max:255',
                'mname' => 'nullable|string|max:255',
                'lname' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'profile_image' => 'nullable|image|max:2048', // Max 2MB
            ]);

            $user = User::find(auth()->user()->id);

            if (!$user) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'User not found',
                ], 404);
            }

            // Check if email is already taken by another user
            $emailExists = User::where('email', $request->email)
                ->where('id', '!=', $user->id)
                ->exists();

            if ($emailExists) {
                DB::rollBack();
                return response()->json([
                    'status' => 'error',
                    'message' => 'Email is already taken by another user',
                ], 422);
            }

            // Update user data
            $user->update([
                'fname' => $request->fname,
                'mname' => $request->mname,
                'lname' => $request->lname,
                'email' => $request->email,
            ]);

            $profile = $user->profile;

            if ($profile) {
                $profileData = $request->only([
                    'mobile',
                    'birthdate',
                    'full_address',
                    // Add other profile fields as needed
                ]);

                // Handle profile image upload
                if ($request->hasFile('profile_image')) {
                    $image = $request->file('profile_image');
                    if ($image->isValid()) {
                        $profileData['photo'] = file_get_contents($image->getRealPath());
                    }
                } else if ($request->hasFile('profile_photo')) {
                    $image = $request->file('profile_photo');
                    if ($image->isValid()) {
                        $profileData['photo'] = file_get_contents($image->getRealPath());
                    }
                }

                $profile->update($profileData);

                DB::commit();
                return response()->json([
                    'success' => true,
                    'message' => 'Profile updated successfully',
                ], 200);
            } else {
                DB::rollBack();
                return response()->json([
                    'success' => false,
                    'message' => 'Profile not found',
                ], 404);
            }

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Error updating profile: ' . $e->getMessage()
            ], 422);
        }
    }

    public function updatePassword(Request $request) {
        $updated = Carbon::now();
        $token = $request->input('token');

        // Validate the request data
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).+$/',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validator->errors()->first()
            ], 422);
        }

        $user = User::findOrFail(Crypt::decryptString($token));

        if ($user->update([
            'password' => Hash::make($request->input('password')),
            'email_verified_at' => $updated,
            'status' => 1,
        ])) {
            return response()->json(['status'=> 'success', 'message' => 'Password updated successfully'], 200);
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Error while updating password'
            ], 422);
        }
    }

    public function updateProfilePassword(Request $request) {
        $user = auth()->user();
        $currentPassword = $request->input('current_password');

        if (Hash::check($currentPassword, $user->password)) {
            // Validate passwords
            $request->validate([
                'new_password' => 'required|string|min:8',
                'confirm_password' => 'required|same:new_password',
            ]);

            // Update password
            $user->password = Hash::make($request->input('new_password'));

            if ($user->save()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Password updated successfully'
                ], 200);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Error while updating password'
                ], 422);
            }
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 422);
        }
    }

    public function checkUserExistence($fname, $lname,$mname)
    {
        $authUserId = Auth::user()->id;
        $user = User::where('fname', $fname)
                    ->where('lname', $lname)
                    ->where('mname', $mname)
                    ->where('id', '!=', $authUserId)
                    ->first();

        return $user !== null;
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current-password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
    public function sendEmail($email,$data){
        if(Mail::to($email)->queue(new Mailer($data))){
             return true;
        }
     }
}
