<?php

namespace App\Http\Controllers\Admin;
use App\User;
use Hash;
use Session;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class ChangepassController extends Controller
{
 public function index()
    {
       return view('admin.changepass');
    }
    public function update(Request $request)
    {
       if(!(Hash::check($request->get('oldpassword'),Auth::user()->password))){
        return back()->with('error','your password does not match with previous');
       }
       if(strcmp($request->get('oldpassword'),$request->get('newpassword'))==0){
        return back()->with('error','Your password cannot be same as New Password');
       }
       $request->validate([
        'email'=>'required',
          'oldpassword'=>'required',
          'newpassword'=>'required|string|min:6'
       ]);
       $user = Auth::user();
       $user->password = bcrypt($request->get('newpassword'));
       $user->save();
       return back()->with('status','password has been changed Successfully!');
    }
 
 
  }
