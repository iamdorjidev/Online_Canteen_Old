@extends('layout.master')

@section('title')
  Dashboard|admin
@endsection()

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Add Food Item</h4>
        @if($errors->any())
<div class="alert alert-danger">
 <ul>
  @foreach($errors->all() as $error)
  <li>{{ $error }}</li>
  @endforeach
 </ul>
</div>
@endif
      </div>
      <div class="container">
<form method="post" action="{{ route('foodmenu.store') }}" enctype="multipart/form-data">


            @csrf
            <div class="form-group">
            <label for="recipient-name" class="col-form-label">Name</label>
            <input type="text" name="name" class="form-control" id="recipient-name">
          </div>
             <div class="form-group">
            <label for="message-text" class="col-form-label">Catagory</label>
            <select class="form-control" name="category">
              <option value="breakfast">breakfast</option>
              <option name="lunch">lunch</option>
               <option name="special">special</option>
                <option name="dinner">dinner</option>
            </select>
          </div>
     <div class="form-group">
            <label for="recipient-name" class="col-form-label">Price</label>
            <input type="text" name="price" class="form-control" >
          </div>

 
  <label class="col-md-4">Select a food Image</label>
  <div class="col-md-8">
   <input type="file" name="photo"  />
  </div>

 <div class="form-group text-center">
  <input type="submit" name="add" value="Save" class="btn btn-success"/>
 <a href="{{ route('foodmenu.index') }}" class="btn btn-danger">Cancel</a>
</form>
</div>
</div>
</div>
</div>
</div>
</div>
@endsection