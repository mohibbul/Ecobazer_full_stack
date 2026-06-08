<?php

namespace App\Http\Controllers\Backend\MyProfile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use SweetAlert2\Laravel\Swal;


class MyProfileController extends Controller
{
    public function view(){
        $user = Auth::user();
        return view('backend.myProfile.profileView',compact('user'));
    }

    // my profile info store
    public function profileInfo(Request $request){
        $request->validate([
            'name' => 'required',
            'designation' => 'required',
            'email' => 'required|email',
        ]);
       $userInfo = Auth::user();

        $userInfo->name = $request->name;
        $userInfo->designation = $request->designation;
        $userInfo->email = $request->email;
        $userInfo->save();
        Swal::success([
    'title' => 'User Information Updated Successfully',
]);
        return back();

    }
// passowrd
 public function profilePassword(Request $request){
    $userPass = Auth::user();
    if(!Hash::check($request->current_password, $userPass->password)){
        return back()->with('error','Current password does not match!');
    }
    if($request->new_password != $request->confirm_password){
        return back()->with('confirm_password','New password and confirm password does not match!');
    }else{
        $userPass->password = Hash::make($request->new_password);
        $userPass->save();
        Swal::success([
            'title' => 'Password Updated Successfully',
        ]);
        return back();
    }

 }

//  profile image
public function profileImage(Request $request){

    $userImage = Auth::user();
    if($request->hasFile('profile_image')){
        $image = $request->file('profile_image');
        $uniName = 'profile-'. time(). $request->profile_image->getClientOriginalName();
        $image->storeAs('profileImage/', $uniName, 'public');
        $userImage->profile_image = $uniName;
        $userImage->save();
         Swal::success([
            'title' => 'profile Updated Successfully',
        ]);
        return back();
    }
}




}
