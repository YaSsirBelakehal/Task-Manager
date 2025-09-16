<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProfileRequest;
use Illuminate\Support\Facades\Auth;



class ProfileController extends Controller
{  public function  show($id)
{  
   $profile=Profile::where('user_id',$id)->first();
   return response()->json($profile,200);
} 
  public function store(StoreProfileRequest $request)
{        $userId = Auth::user()->id;
         $validated= $request->validated();
          $validated['user_id']= $userId;
          if($request->hasFile('image'))
            {  
            $path= $request->file('image')->store('my photo','public');
            $validated['image']= $path;
          }    
        $profile=Profile::create($validated);
          return response()->json([
        'message' => 'Profile data stored successfully.',
        'profile '=> $profile, ],201);

}

}
