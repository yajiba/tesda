<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\User;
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
                'email' => 'required|email|max:255|unique:users,email,'.Auth::user()->id.',id',
                'contact_no' => 'required|numeric|min:10',
                'birthdate' => 'required|string',
                'gender' => 'required|in:Male,Female',
                'address' => 'required|string|max:255',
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

    public function checkUserExistence($fname, $lname){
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
