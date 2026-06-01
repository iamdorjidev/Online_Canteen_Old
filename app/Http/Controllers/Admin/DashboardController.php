<?php

namespace App\Http\Controllers\Admin;
use App\Foodmenu;
use App\Order;
use Auth;
use Session;
use App\User;
use App\Orderfood;
use Illuminate\Http\Request;
use App\Http\Controllers\controller;

class DashboardController extends Controller
{
	
    public function registered()
    {
    	$users = User::all();
		return view('admin.register')->with('users',$users);
		
    }

    public function registeredit(Request $request, $id)
	{
		$users = User::findOrFail($id);
		return view('admin.register-edit')->with('users',$users);
	}
	 public function registerupdate(Request $request, $id)
	{	
	
		$users = User::find($id);
		$users->name = $request->input('name');
		$users->usertype = $request->input('usertype');
		$users->enrollment = $request->input('enrollment');
		$users->email = $request->input('email');
		$users->phone = $request->input('phone');
		$users->update();

		return redirect('/role-register')->with('status','Data Updated');
	}
	 public function registerdelete(Request $request, $id)
	{
		$users = User::findOrFail($id);
		$users->delete();
		return redirect('/role-register')->with('status','Data deleted');
	}
	
	
}
