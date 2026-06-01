@extends('layout.master')

@section('title')
  Order
@endsection()
@section('content')

       
  
    <div class="container">
    <h4 class="card-title">User Food Order</h4>
         @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
    <div class="card-body">
      <div class="table-responsive">
    <table class="table">
      <thead class="thead-dark">
 <tr>
 <th style="text-align: center;" >Enrollment</th>
  <th style="text-align: center;" >Order</th>
  <th style="text-align: center;" >Year</th>
  <th style="text-align: center;" >Qty</th>
  <th style="text-align: center;" >Total</th> 
  <th style="text-align: center;"> Date</th>
  <th style="text-align: center;" >Time</th>
  <th style="text-align: center;" >Paymant_type</th>
  <th style="text-align: center;" colspan="2" >Comment</th>
 </tr>
</thead>
  @foreach($orderfood as $orderfood)
  <tr>
    <td>{{ $orderfood->enrollment}}</td>
    <td> <input type="textbox" class="btn btn-primary"value="{{$orderfood->order}}" ></td>
    <td>{{ $orderfood->year}}</td>
   <td><STRONG>{{ $orderfood->qty}}</STRONG></td>
    <td><STRONG>Nu{{ $orderfood->total}}</STRONG></td>
   <td style="width:10%;"> {{$orderfood->date}}</td>
   <td> {{$orderfood->time}}</td>
   <td style="text-align: center;">{{ $orderfood->payment_type}}</td>
   <td ><a href="#" class="btn btn-danger" >Reject</a></td>
   <td><a href="{{route('order_detail')}}" class="btn btn-success" >Confirm</a></td>
   <td>
   </td>
 </tr>
 @endforeach
</table>
</div>
</div>
</div>

@endsection