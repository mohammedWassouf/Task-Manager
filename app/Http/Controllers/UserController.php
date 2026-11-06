<?php

namespace App\Http\Controllers;

use App\Http\Requests\getProfileByIdProfileRequest;
use App\Http\Resources\ProfileResource;
use App\Http\Resources\UserResource;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    function register(Request $request)
    {
        $request->validate([
            'name' => 'required | string | max:255 ',
            'email' => 'required | string | email | max:255 | unique:users,email',
            'password' => 'required | string | min:8 | confirmed '
        ]);

        $user =  User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);

        return response()->json(["message" => "WELCOME ! ,account created succefully ", "user" => $user], 201);
    }

    function login(Request $request)
    {

        $request->validate([
            'email' => 'required | string | email',
            'password' => 'required | string '
        ]);

        if (!Auth::attempt($request->only('email', 'password')))
            return response()->json(["message" => "Sorry , password or email is invalid"], 401);

        $user = User::where('email', $request->email)->FirstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json(["message" => "WELCOME ! ,you logged in succefully ", "user" => $user, "token" => $token], 200);
    }

    function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(["message" => "bye bye"], 200);
    }








    public function getProfile()
    {
        $user = Auth::user();

        $data = $user->profile;
        return response()->json(["message" => "here is the profile :)", "profile" => $data], 200);
    }

    function getUserTasks($id)
    {
        $user_id = Auth::user()->id;
        if ($id != $user_id)
            return response()->json(["this is not ur user id"], 401);
        $user = User::findOrFail($id);
        $data = $user->tasks;
        return  response()->json($data, 200);
    }


    function getUser()
    {
        $user_id = Auth::user()->id;
        $user_data=User::with('profile')->findOrFail($user_id);
        return new  UserResource($user_data);
    }
}
