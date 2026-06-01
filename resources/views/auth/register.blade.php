@extends('layouts.app')
@section('stylesheet')

@endsection()
@section('content')
<div style="background: url(../images/bag.jpg);background-position: center;	background-size: cover;	background-attachment: fixed; padding-top: 200px;" >
<div class="login-box">
  <h2>Sign Up</h2>
  <form method="POST" action="{{ route('register') }}">
                        @csrf
    <div class="user-box">
    <input id="name" type="text" class="{{ $errors->has('name') ? ' is-invalid' : '' }}"  name="name" value="{{ old('name') }}">
      <label>Name</label>
    </div>
  
    <div class="user-box">
        <div>
    <select id="usertype" type="text" class="form-control{{ $errors->has('usertype') ? ' is-invalid' : '' }}" name="usertype" value="{{ old('usertype') }}" required>
                                    <option value="staff" > Staff</option>
                                    <option value="student"> Student </option>
                                </select>
                                
                                </div>
      <label style="border-bottom:none; margin-top:-50px;">Usertype</label>
    </div>
    <div class="user-box">
    <input id="enrollment" type="text" class="form-control{{ $errors->has('enrollment') ? ' is-invalid' : '' }}" name="enrollment" value="{{ old('enrollment') }}" ><br>
      <label>Enrollment Number</label>
     <br>
    </div>
   
    <div class="user-box">
    <input id="email" type="email" class="form-control{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" type="email" ><br>
      <label>Email</label>
    </div>
    <div class="user-box">
    <input id="phone" type="number" class="form-control{{ $errors->has('phone') ? ' is-invalid' : '' }}" name="phone"  value="{{ old('phone') }}" ><br>
      <label>Phone Number</label>
    </div>
    <div class="user-box">
    <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" ><br>
      <label>password</label>
    </div>
    <div class="user-box">
    <input id="password-confirm" type="password" class="form-control" name="password_confirmation"><br>
      <label>comfirm Password</label>
    </div>
    <button type="submit">
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      Submit
</button>
   
  </form>
  @if ($errors->has('name'))
    <span class="invalid-feedback" role="alert"style="color:white;">
        <strong>{{ $errors->first('name') }}</strong>
    </span> <br>
@endif
@if ($errors->has('usertype'))
    <span class="invalid-feedback" role="alert" style="color:white;">
        <strong>{{ $errors->first('usertype') }}</strong>
    </span> <br>
@endif
@if ($errors->has('enrollment'))
    <span class="invalid-feedback" role="alert" style="color:white;">
        <strong>{{ $errors->first('enrollment') }}</strong>
    </span> <br>
@endif 
@if ($errors->has('email'))
    <span class="invalid-feedback" role="alert" style="color:white;">
        <strong>{{ $errors->first('email') }}</strong>
    </span> <br>
@endif 
@if ($errors->has('phone'))
    <span class="invalid-feedback" role="alert" style="color:white;">
        <strong>{{ $errors->first('phone') }}</strong>
    </span> <br>
@endif 
@if ($errors->has('password'))
    <span class="invalid-feedback" role="alert" style="color:white;">
        <strong>{{ $errors->first('password') }}</strong>
    </span> <br>
@endif 

  
</div>
<div style="padding-bottom:1000px;"></div>
</div>
</div>


@endsection

@section('scripts')
    
@endsection()