@extends('layouts.orderheader')
@section('title')
Add To Order
@endsection

@section('content')
		@if(Session::has('order'))
<div class="row">
	<div style="font-size:20px;" class="col-sm-9 col-md-9 col-md-offset-2 col-sm-offset-2">
	<div class="card-body">
      <div style="box-shadow: 0 15px 25px rgba(0,0,0,.6); "class="table-responsive">
    <table  class="table" >
 <tr>
  <th >Food</th>
  <th>Name</th>
  <th >Category</th>
  <th >Price</th>
  <th>Remove</th>
  <th>Quantity</th>
 </tr>
@foreach($foodmenu as $foodmenu)
<tr>
   <td><img src="{{ URL::to('/') }}/images/{{ $foodmenu['row']['photo'] }}" class="img-thumbnail"style="height:80px;width:100px;" /></td>
   <td><strong>{{$foodmenu['row']['name']}}</strong></td>
   <td>{{$foodmenu['row']['category']}}</td>
   <td>{{$foodmenu['price']}}</td>
   <td><div class="dropdown"><button type="button" style=" color:white;font-size:15px;background-color:#b61437;" class="btn btn btn-xs dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Action </ul><span class="caret"></span>
	</button>
	<ul class="dropdown-menu" aria-labelledby="dropdownMenuOffset">
		<li><a href="{{route('reduceByOne',['id'=>$foodmenu['row']['id']])}}">Reduce by 1</a></li>
		<li><a href="{{route('remove',['id'=>$foodmenu['row']['id']])}}">Reduce all</a></li>
	</ul>
	</div>
	</td>
   <td><span class="badge">{{$foodmenu['qty']}}</span></td>
</tr>
   @endforeach
</table>
</div>
</div>
   	</div>
</div>
<div class="row">
	<div style="font-size:25px;" class="col-sm-6 col-md-6 col-md-offset-2 col-sm-offset-2">
	<strong>Total:{{$totalPrice}}</strong>
	</div>
</div>
<hr>
<div class="row">
	<div style="font-size:20px;" class="col-sm-9 col-md-9 col-md-offset-2 col-sm-offset-2">
	<a href="{{route('order.index')}}"role="button" style=" box-shadow: 0 15px 25px rgba(255, 0, 0, 0.6);color:white; width:20%;" class="btn btn-danger">Add More</a>
	<br><br>
	</div>
	
	<div style="font-size:20px;" class="col-sm-9 col-md-9 col-md-offset-2 col-sm-offset-2">
	<a href="{{route('foodOrder')}}" role="button" style="box-shadow: 0 15px 25px rgba(255, 0, 76, 0.6); color:white; background-color: #b61437;width:20%;" class="btn btn form-control">Proceed Checkout</a>
</div>
</div>
		@else
<div class="row">
	<div class="col-sm-6 col-md-6 col-md-offset-3 col-sm-offset-3">
	<h2>No item has been selected</h2>
	<a href="{{route('order.index')}}" role="button" style="box-shadow: 0 15px 25px rgba(255, 0, 76, 0.6); color:white; background-color: #b61437;width:25%;" class="btn btn form-control">Add</a>
	</div>
</div>
		@endif
@endsection 
