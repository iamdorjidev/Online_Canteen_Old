@extends('layouts.orderheader')
@section('title')
Add To Order
@endsection

@section('content')
 <div class="row">
 	@foreach($orderfood as $orderfood)
 	<div class="col-md-8 col-md-offset-2">
 		<h1>Order Details</h1>
 		{{$orderfood->order}}
 		<div class="panel panel-default">
 			<div class="panel-body">
 				<ul class="list-group">
				  <li class="list-group-item"><span class="badge">
				  	</span>
				  </li>
				  
				</ul>
				</div>
 				<div class="panel-footer">
 					<strong></strong>
 				</div>
 			 @endforeach
 		</div>
 	</div>
 </div>
@endsection