<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Http\Requests\StoreProfileRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\getProfileByIdProfileRequest;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{



    public function index()
    {
        $data = Profile::all();
        return response()->json($data, 200);
    }

    public function store(StoreProfileRequest $request)
    {
        $user_id = Auth::user()->id;
        $validated_data = $request->validated();
        $validated_data['user_id'] = $user_id;
        if ($request->hasFile('image')){
            $path=$request->file('image')->store('my photo','public');
            $validated_data['image']=$path;
        }
        $profile = Profile::create($validated_data);
        return response()->json(["message" => "profile has been created successfully !!", "profile" => $profile], 201);
    }

    public function show(Profile $profile)
    {
        //
    }


    public function update(UpdateProfileRequest $request)
    {
        $user_id = Auth::user()->id;
        $profile = Profile::where('user_id', $user_id)->first();
        $profile->update($request->validated());
        return  response()->json(["message" => "profile data updated succefully", "profile" => $profile], 204);
    }

    public function destroy()
    {
        $user= Auth::user();
        $profile = $user->profile;
        $profile->delete();
        return  response()->json(["message" => "profile has been deleted succefully"], 204);
    }
}
