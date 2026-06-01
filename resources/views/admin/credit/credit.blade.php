 @extends('layout.master')

@section('title')
  Credit|admin
@endsection()

@section('content')

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Credit Recorde</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
       <form action= "{{route('credit.store')}}"method="post">
         @csrf
      <div class="modal-body">
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Name:</label>
            <input type="text" name="name"class="form-control" id="recipient-name">
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Enrollment Number:</label>
            <input type="number" name="enrollmentnumber"class="form-control" id="recipient-name">
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Year:</label>
            <select class="form-control" name="year">
              <option value="firstyear">FirstYear</option>
              <option name="Secondyear">SecondYear</option>
               <option name="thirdyear">ThirdYear</option>
                <option name="fourthyear">FourthYear</option>
            </select>
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Credit Amount:</label>
            <input type="text" name="creditamount" class="form-control" id="recipient-name">
          </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
       </form>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Credit Records</h4>
         @if (session('status'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
    </div>
    
</h4>

      <div class="card-body">
      <div class="table-responsive">

    <table class="table">
       <thead class="thead-dark">
    <tr> 
      <th>ID</th>
       <th>Name</th>
       <th>Enrollment Number</th>
        <th>Year</th>
        <th>Credit Amount</th>
        <th>Action</th>
   </tr>
 </thead>
 
  @foreach($data as $row)
  <tr>
    <td>{{$row->id}}</td>
   <td>{{$row->name}}</td>
    <td>{{$row->enrollmentnumber}}</td>
     <td>{{$row->year}}</td>
      <td>{{$row->creditamount}}</td>
      <td>
        
        <form action="{{route('credit.destroy',$row->id) }}" method="post" 
           >
      @csrf
      @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete</button>
      </td>
    </form>
      @endforeach
 </tr>
</table>
</div>
</div>
</div>
</div>
</div>
</div>

@endsection
@section('scripts')
@endsection
