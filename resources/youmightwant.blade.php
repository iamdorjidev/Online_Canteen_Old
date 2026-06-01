<div class="container">
        <div class="cart">
           <a style="float:right;" href="#"><i class="fa fa-shopping-cart" style="font-size:26px">Ordering Cart</i>
       <span style="font-size:26px">0</span></a></div>
                    <div class="row">  
                        <div class="col-md-10 col-md-offset-1">

                        <div class="card-body">

                        User
                        <a href="/role-edit/{{ $row->id }}" class="btn btn-success">Edit</a>
                        Credit
                        <a href="{{route('credit.edit',$row->id )}}" class="btn btn-warning">Edit</a>
                        <button type="button" class="btn btn-success float-right" data-toggle="modal" data-target="#exampleModal">Add</button>
       </h4>
       