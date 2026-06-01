@extends('layouts.app')
@section('title')
Order_Confirmed
@endsection()
@section('content')
<br><br><br><br><br>
<div class="container" style="margin-top:80;">
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<h1 style="color:green;margin-top:150;">Successfully Ordered!!!</h1>
				</div>
				 
				<div class="card-body">
				<h2>Your order has been placed</h2>
<h2>Thank You <label>{{ Auth::user()->name }}</label> for your order </h2>
<h3>We will contact you by Your Email (<label>{{ Auth::user()->email }}</label> Or Your Phone Number <label>{{ Auth::user()->phone }}</label>)</h3>

<div>
</div>
</div>
</div>
</div>
</div>
</div>
<br><br><br><br><br><br><br><br><br><br>
@endsection