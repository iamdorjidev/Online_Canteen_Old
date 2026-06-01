@extends('layouts.app')

@section('content')
<div style="background: url(../images/bag.jpg);background-position: center;	background-size: cover;	background-attachment: fixed; padding-top: 100px;" >
<div style="margin-top:-190px;" class="login-box">
  <h2>Login</h2>
  <form method="POST" action="{{ route('login') }}" aria-label="{{ __('Login') }}">
                        @csrf
    <div class="user-box">
    <input id="email" type="text" class="{{ $errors->has('email') ? ' is-invalid' : '' }}" name="email" value="{{ old('email') }}" required autofocus>
      <label>Email</label>
     
    </div>
    <div class="user-box">
    <input id="password" type="password" class="{{ $errors->has('password') ? ' is-invalid' : '' }}" value="{{ old('email')}}" name="password" required>
      <label>Password</label>
      @if ($errors->has('password'))
    <span class="invalid-feedback" style="color:white;" role="alert">
        <strong>{{ $errors->first('password') }}</strong>
         </span>
         @endif
         @if ($errors->has('email'))
     <span class="invalid-feedback" style="color:white;" role="alert">
   <strong>{{ $errors->first('email') }}</strong>
  </span>
    @endif
    </div>
    <button type="submit">
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      Submit
</button>
    <a style="text-decoration:none;color:white;"class="btn btn-link" href="{{ url('/forgot_password') }}">
                                    {{ __('Forgot Your Password?') }}
                                </a>
  </form>
  
</div>
<div style="padding-bottom:700px;"></div>
</div>

@endsection
