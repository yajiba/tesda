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
        $user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'),$request->input('mname'));
        if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'User already existed'
            ],422);
        }else {
            try {
                DB::beginTransaction();

                /* $validatedData = $request->validate([
                    'fname' => 'required|string|max:255',
                    'mname' => 'nullable|string|max:255',
                    'lname' => 'required|string|max:255',
                ]); */
                
                $user = User::find(auth()->user()->id);
                
                /* if (!$user) {
                    DB::rollBack();
                    return response()->json([
                        'status' => 'error',
                        'message' => 'User not found',
                    ], 404);
                }
                
                $user_update = $user->update($validatedData); */
                
                $validatedProfile = $request->validate([
                    /* 'mobile' => 'required|numeric|min:10',
                    'gender' => 'required|string',
                    'civil_status' => 'required|string', */
                    'photo' => 'nullable|string',
                    /* 'birthdate' => 'required|string', */
                ]);
                
                $profile = $user->profile;
                
                if ($profile) {
                    $profile->update($validatedProfile);
                
                
                    if ($profile) {
                        DB::commit();
                        return response()->json([
                            'status' => 'success',
                            'message' => 'Profile updated successfully',
                        ], 200);
                    } else {
                        DB::rollBack();
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Failed to update user data',
                        ], 500);
                    }
                }
                
            } catch (\Exception $e) {
                return response()->json(['status'=> 'failed', 'message' =>  $e->getMessage()], 422);
                DB::rollback();
            
            }
              
               
                  
           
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
        $updated = Carbon::now();
        $user = auth()->user();
        
        $currentPassword = $request->input('current_password');
        if (Hash::check($currentPassword, $user->password)) {
            $validatedData = $request->validate([
                'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z\d]).+$/',
            ]);
            $validatedData['password'] = Hash::make($validatedData['password']);
            if($user->update($validatedData)){
                return response()->json(['status'=> 'success', 'message' => 'Password updated successfully'],200);
     
            }else {
                return response()->json([
                    'status' => 'failed',
                    'message' => 'Error while updating password'
                ],422);
            }
        } else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Current Password is incorrent!'
            ],422);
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
