@extends('layout.master')

@section('title')
  ChangePassword
@endsection()
@section('content')
      <div class="card-header">
        <h4 class="card-title">Change Password</h4>
         @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
          @if(session('error'))
<div class="alert alert-danger" role="alert">
<strong>Error:</strong>{{session('error')}} 
</div>
@endif
    </div>
    <div class="container" >
    <div class="col-sm-6 col-md-6 col-md-offset-5 col-sm-offset-5">
      <div class="row" align="center" style=" margin-top: 20px;padding-top: 20px; text-align: center;" >

  <form method="post" action="{{ route('update-password') }}">
  @csrf
  <div class="form-group col-md-12">
    <label>Email address</label>
    <input type="email" class="form-control" value="{{ old('email') }}" name="email">
  </div>
  <div class="form-group col-md-12">
    <label>Old Password</label>
    <input type="password" class="form-control" value="{{ old('oldpassword') }}"name="oldpassword">
  </div>
   <div class="form-group col-md-12">
    <label >New Password</label>
    <input type="password" class="form-control" value="{{ old('newpassword') }}"name="newpassword">
  </div>
   <div class="form-group col-md-12">
    <label>Confirmation Password</label>
    <input type="password" class="form-control" value="{{ old('password_confirmation') }}"name="password_confirmation">
  </div>
  <button type="submit" class="btn btn-success col-md-12">Save</button>
</form>
</div>
</div>
</div>
</div>
</div>
@endsection