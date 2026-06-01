@extends('layouts.app')

@section('feedback')
<div style="background: url(../images/bag.jpg);background-position: center;	background-size: cover;	background-attachment: fixed; padding-top: 100px;" >
<div style="margin-top:-120px;" class="login-box">
  <h2>Feedback</h2>
  @if($message = Session::get('status'))
  <div class="alert alert-success">
  <p>{{$message}}</p>
  </div>
  @endif
  <form  method="POST" action="{{ route('feedback.store') }}">
                                {!!csrf_field()!!} 
    <div class="user-box">
    <input type="text"  name="email" class="form-control" id="recipient-name">
      <label>Email</label>
    </div>
    <div class="user-box">
    <textarea class="form-control"  name="comment" rows="7" id="message-text"></textarea>
      <label style=" margin-top:-40px;">Message</label>
    </div>
    <button type="submit">
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      Submit
</button>
  </form>
</div>
<div style="padding-bottom:700px;"></div>
</div>




@endsection