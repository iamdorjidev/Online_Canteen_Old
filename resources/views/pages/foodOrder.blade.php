@extends('layouts.orderheader')
@section('title')
Add To Order
@endsection

@section('content')
<div style="background: url(../images/bag.jpg);background-position: center; margin-top: -190px;	background-size: cover;	background-attachment: fixed; " >
<div style="border-bottom:none; margin-top:100px;" class="login-box" >
  <h2>YOUR Order</h2>
  <form action="{{route('foodOrder')}}" method="post">
  <div class="user-box">
    <h2>{{$total}}</h2>
      <label style="border-bottom:none; margin-top:-35px;">Your Total</label>
    </div>
    <div class="user-box">
    <input type="text" name="enrollment" value="{{ Auth::user()->enrollment }} "class="form-control{{ $errors->has('enrollment') ? ' is-invalid' : '' }}" readonly> 
      <label style="border-bottom:none; margin-top:-35px;">Enrollment</label>
    </div>
    <div class="user-box">
    <input id="datetime" name="date" class="{{ $errors->has('date') ? ' is-invalid' : '' }}" >
      <label>Pick Up Date</label>
    </div>
    <div class="user-box">
    <input  id="duration" name="time" class="{{ $errors->has('time') ? ' is-invalid' : '' }}" >
      <label>Pick Up Time</label>
    </div>
    <div class="user-box">
    <select id="inputState" name="year" class="form-control">
        <option selected>Choose...</option>
        <option value="1st Year">1st Year</option>
        <option value="2st Year">2nd Year</option>
        <option value="3st Year">3rd Year</option>
        <option value="4st Year">4th Year</option>
      </select><br>
      <label style="border-bottom:none; margin-top:-30px;">Year/Sem </label>
    </div>
    <div class="user-box">
    <select id="inputState" name="payment_type" class="form-control">
        <option selected>Choose...</option>
        <option value="cash">Cash</option>
        <option >Credit</option>
      </select><br>
      <label style="border-bottom:none; margin-top:-30px;">Payment Type</label>
    </div>
    {{csrf_field()}}
    <button type="submit" style="margin-top:-40px;">
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      Order Now</button>
  </form>
</div>
<div style="padding-bottom:800px;"></div>
</div>
@endsection