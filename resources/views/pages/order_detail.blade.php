@extends('layouts.orderheader')
@section('title')
Add To Order
@endsection

@section('content')
 <div class="row">
 	<div class="col-md-8 col-md-offset-2">
 		<h1>Order Details</h1>
 		@for($orderfood as $orderfood)
 		<div class="panel panel-default">
 			<div class="panel-body">
 				<ul class="list-group">
				  <li class="list-group-item"><span class="badge">Nu{{$data['price']}}
				  	</span>
				  {{$data['name'][category]}} | {{$data['qty']}}Units</li>
				  @endforeach
				</ul>
				</div>
 				<div class="panel-footer">
 					<strong>Total Price: Nu {{$order->order->totalPrice}}</strong>
 				</div>
 			
 		</div>
 	</div>
 </div>
@endsection