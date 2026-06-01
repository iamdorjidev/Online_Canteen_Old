@extends('layout.master')

@section('title')
  Dashboard|admin
@endsection()
@section('script')
  <script src="https://ajax.google"></script>
@endsection()

@section('content')
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Food|Menu ADD</h4>
<div align="right">

  <a href="{{route('foodmenu.create')}}" class="btn btn-success float-right">ADD</a>
</div>
@if($message = Session::get('success'))
<div class="alert alert-success">
  <p>{{$message}}</p>
</div>
@endif
<div class="card-body">
      <div class="table-responsive">

    <table class="table">
       <thead class="thead-dark">
 <tr>
  <th width="20%">Photo</th>
  <th width="20%">Name</th>
  <th width="20%">Category</th>
  <th width="10%">Price</th>
  <th width="40%">Modify Food|Menu</th>
 </tr>
</thead>
 @foreach($data as $row)
  <tr>
   <td><img src="{{ URL::to('/') }}/images/{{ $row->photo }}" class="img-thumbnail" style="height:75px;width:100px;" /></td>
   <td>{{ $row->name }}</td>
   <td>{{ $row->category }}</td>
   <td>{{ $row->price }}</td>
   <td>
    
    <form action="{{route('foodmenu.destroy',$row->id) }}" method="post">
      @csrf
      @method('DELETE')
      <a href="{{route('foodmenu.show',$row->id) }}" class="btn btn-primary">show</a>
     <a href="{{route('foodmenu.edit',$row->id) }}" class="btn btn-warning">Edit</a>
    <button type="submit" class="btn btn-danger">Delete</button>
    </form>
   </td>
  </tr>
 @endforeach
</table>
</div>
</div>
{!! $data->links() !!}
@endsection