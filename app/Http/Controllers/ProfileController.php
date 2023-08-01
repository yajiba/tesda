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
class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function profile() {
        return view('profile', [
            'page_title' => 'Profile',
            'user' => Auth::user(),
        ]);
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
   

    /**
     * Update the user's profile information.
     */
    public function update(Request $request)
    {
        $user_exist = $this->checkUserExistence($request->input('fname'),$request->input('lname'));
        if($user_exist){
            return response()->json([
                'status' => 'failed',
                'message' => 'User already existed'
            ],422);
        }else {
            $validatedData = $request->validate([
                'fname' => 'required|string|max:255',
                'mname' => 'nullable|string|max:255',
                'lname' => 'required|string|max:255',
                'contact_no' => 'required|numeric|min:10',
                'birthdate' => 'required|string',
                'gender' => 'required|in:Male,Female',
                'address' => 'required|string',
                'photo' => 'nullable|string',
            ]);

            $user = auth()->user();// for update profile only

            if($user->update($validatedData)){
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Profile updated successfully'
                    ],200);
            }
        }
    }

    public function updatePassword(Request $request) {
        $updated = Carbon::now();
        $user = User::findOrFail(Crypt::decryptString($request->input('token')));
       
        if($user->update(['password' => Hash::make($request->input('password')),'email_verified_at'=>$updated,'status'=> 1])){
            return response()->json(['status'=> 'success', 'message' => 'Password updated successfully'],200);
 
        }else {
            return response()->json([
                'status' => 'failed',
                'message' => 'Error while updating password'
            ],422);
        }
    }
    
    public function checkUserExistence($fname, $lname)
    {
        $authUserId = Auth::user()->id;
        $user = User::where('fname', $fname)
                    ->where('lname', $lname)
                    ->whereNotIn('id', [$authUserId])
                    ->first();

        if ($user) {
            return true;
        } else {
            return false;
        }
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
}
