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

        // Check user role and return appropriate view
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
                    'profile' => Auth::user()->profile,
                ]);
            } else {
                echo "Error decoding JSON string.";
            }
        } elseif($user->roles->name == "admin" || $user->roles->name == "super admin") {
            // Admin profile view
            $admin = User::with('profile')->find($user->id);

            // If admin doesn't have a profile, create a basic one
            if (!$admin->profile) {
                $admin->profile = new Profile([
                    'user_id' => $user->id,
                    'mobile' => null,
                    'full_address' => null,
                    'photo' => null
                ]);
            }

            return view('admin.profile', [
                'page_title' => 'Profile',
                'admin' => $admin
            ]);
        } else {
            // Default profile view for other roles
            return view('profile', [
                'page_title' => 'Profile',
                'user' => Auth::user(),
                'classifications' => null,
                'documents' => null,
                'profile' => Auth::user()->profile,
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
            $userId = Auth::id();

            $request->validate([
                'fname' => 'required|string|max:255',
                'lname' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:users,email,' . $userId,
                'contact_no' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:500',
                'photo' => 'nullable|string'
            ]);

            DB::beginTransaction();

            // Update user basic information
            DB::table('users')
                ->where('id', $userId)
                ->update([
                    'fname' => $request->fname,
                    'mname' => $request->mname,
                    'lname' => $request->lname,
                    'email' => $request->email,
                    'updated_at' => now()
                ]);

            // Handle profile creation/update for contact, address, and photo
            $user = User::find($userId);
            $profile = $user->profile;

            if (!$profile) {
                // Create new profile if it doesn't exist with required fields
                $profile = Profile::create([
                    'user_id' => $userId,
                    'uli' => 'N/A',
                    'mobile' => $request->contact_no ?? '0000000000',
                    'gender' => 'N/A',
                    'civil_status' => 'N/A',
                    'nationality' => 'Filipino',
                    'birthdate' => '1990-01-01',
                    'birth_region' => 'N/A',
                    'birth_province' => 'N/A',
                    'birth_city' => 'N/A',
                    'birth_postal' => 'N/A',
                    'street' => 'N/A',
                    'region' => 'N/A',
                    'province' => 'N/A',
                    'city' => 'N/A',
                    'barangay' => 'N/A',
                    'postal' => 'N/A',
                    'add_region' => 'N/A',
                    'add_province' => 'N/A',
                    'add_city' => 'N/A',
                    'add_barangay' => 'N/A',
                    'full_address' => $request->address ?? 'N/A',
                    'guardian_name' => 'N/A',
                    'guardian_address' => 'N/A',
                    'educational_att' => 'N/A',
                    'elementary' => 'N/A',
                    'elem_year_graduated' => 1990,
                    'highschool' => 'N/A',
                    'high_year_graduated' => 1990,
                    'photo' => $request->photo
                ]);
            } else {
                // Update existing profile
                $profile->update([
                    'mobile' => $request->contact_no,
                    'full_address' => $request->address,
                    'photo' => $request->photo
                ]);
            }

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Profile updated successfully!']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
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
