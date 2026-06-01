
 @extends('layouts.orderheader')
 @section('content')
 


     
<div class="container">
 @foreach($foodmenus as $foodmenu)
<div class="col-md-3" style="margin-top:12px;">  
            <div style="border:2px solid black;box-shadow: 0 15px 25px rgba(0,0,0,.6);  border-radius:5px; padding:16px; height:350px;"  align="center">
            	<div class="image" >
             <img src="{{ URL::to('/') }}/images/{{ $foodmenu->photo }}" style="width:100%;height: 200px;" class="img-responsive"  />
             </div>
             <h4 style="color:black;">Food :{{ $foodmenu->name }}</h4>
             <h4 style="color:black;">Category :{{ $foodmenu->category }} </h4>
               <h4 style="color:black;">Price :Nu{{ $foodmenu->price }} </h4>
             <a href="{{route('order.store' ,['id'=>$foodmenu->id])}}" role="button" style="box-shadow: 0 15px 25px rgba(255, 0, 76, 0.6); margin-top:5px; color:white; background-color: #b61437;" class="btn btn form-control"  >Add to Order</a>
            </div>
        </div>
        @endforeach

 </div>


{!!$foodmenus->links()!!}
@endsection  
           
  