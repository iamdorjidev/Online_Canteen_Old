@extends('layout.master')

@section('title')
  Dashboard|admin
@endsection
@section('stylesheet')
<style type="text/css">
div a img:hover{
	
		transform: scale(1.1);
	}
	h3:hover{
		transform: scale(1.1);
	}
	img{
		max-width: 100%;
		height:150px;
	}
</style>
@endsection
@section('content')


<div class="container">
	<div>
 <h1> Dashboard</h1>
</div>
<hr>
<div class="row row-cols-1 row-cols-md-5">
	<a href="/role-register">
  <div class="col mb-4">
  	
  <div class="card h-100"style="background-color: rgb(71, 37, 28);">
    	<img src="images/logo/1.png" class="card-img-top img-responsive" alt="Food" >
      
      <div class="">
      <button class="btn btn-default" align="center" style="color:white; font-size:20px;width:100%;">User</button><br>
       <h4 style="color:white;">Total Users: <br><b>{{$users = DB::table('users')->count()}}</b></h4>
      </div>
       
    </div>
  </div>
 </a>
 <a href="/userorder">
  <div class="col mb-4">
  	
    <div class="card h-100"style="background-color: rgb(71, 37, 28);">
      <img src="images/logo/2.jpg" class="card-img-top img-responsive" alt="Food" >
      <div class="">
      <button class="btn btn-default" align="center" style="color:white; font-size:20px;width:100%;">Order</button><br>
      <h4 style="color:white;">Total Orders: <br><b>{{$users = DB::table('orderfoods')->count()}}</b></h4>
      </div>
       
    </div>
  </div>
 </a>
  <a href="/foodmenu">
  <div class="col mb-4">
  	
  <div class="card h-100"style="background-color: rgb(71, 37, 28);">
      <img src="images/logo/3.png" class="card-img-top img-responsive" alt="Food" >
      <div class="">
         <button class="btn btn-default" align="center" style="color:white; font-size:20px;width:100%;">Add Food</button><br>
       <h4 style="color:white;">Total Items: <br><b>{{$users = DB::table('foodmenu')->count()}}</b></h4>
      </div>
     
    </div>
  </div>
   </a>
  <a href="/feedbacks">
  <div class="col mb-4">
  	
  <div class="card h-100"style="background-color: rgb(71, 37, 28);">
      <img src="images/logo/4.png" class="card-img-top img-responsive" alt="Food" >
      <div class="">
      <button class="btn btn-default" align="center" style="color:white; font-size:20px;width:100%;">Feedback</button><br>
       <h4 style="color:white;">Feedbacks:<br><b>{{$users = DB::table('feedback')->count()}}</b></h4>
      </div>
      
    </div>
  </div>
  </a>
 <a href="/credit">
  <div class="col mb-4">
  	 
  <div class="card h-100"style="background-color: rgb(71, 37, 28);">
     <img src="images/logo/5.png" class="card-img-top img-responsive" alt="Food" >
      <div class="">
         <button class="btn btn-default" align="center" style="color:white; font-size:20px;width:100%;">User Credit</button><br>
       <h4 style="color:white;">Total User : <br><b>{{$users = DB::table('credit')->count()}}</b></h4>
      </div>
      
    </div>
  </div>
  </a>
		</div>
	</div>

@endsection()

@section('scripts')
 

@endsection()