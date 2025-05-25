<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AuthController extends BaseController
{
    public function index()
    {
        $users = User::limit(20)->get();
        return $this->sendResponse($users, 'Displayen all users data sadsa');
    }
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'fname' => ['required', 'string', 'max:255'],
            'lname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', Rules\Password::defaults()]
        ]);

        if($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors());
        }

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
        $user = User::create($input);
        $success['token'] = $user->createToken('DOPI')->plainTextToken;
        $success['username'] = $user->name;
        return $this->sendResponse($success, 'User registered successfully!');
    }
    public function login(Request $request)
    {
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            $success['token'] = $user->createToken('DOPI')->plainTextToken;
            $success['email'] = $user->email;
            return $this->sendResponse($success, 'User login successfully!');
        }
        return $this->sendError('Unauthorised', ['error' => 'Unauthorised']);
    }
}
