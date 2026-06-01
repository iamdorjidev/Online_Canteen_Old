@extends('layout.master')

@section('title')
  Register|DATA
@endsection()
@section('content')
 <div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">User Records</h4>
         @if (session('status'))
                        <div class="alert alert-danger" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
    </div>
    <div class="card-body">
      <div class="table-responsive">

    <table class="table">
      <thead class="thead-dark">
      <thread class="text-primary">
        <th>Name</th>
        <th>Usertype</th>
        <th>Enrollment</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Delete</th>

      </thread>
    </thead>
      <tbody>
        @foreach($users as $row)
        <tr>
        <td>{{$row->name}}</td>
        <td >{{$row->usertype}}</td>
        <td>{{$row->enrollment}}</td>
        <td>{{$row->email}}</td>
        <td>{{$row->phone}}</td>
        <td>
          <form action="/role-delete/{{$row->id}}" method="post">
          {{csrf_field()}}
            {{method_field('DELETE')}}
          <button type="submit" class="btn btn-danger">Delete</button> 
        </form>
        </td>
        </tr>
      @endforeach
    </tbody>
    </table>
  </div>
</div>
</div>
</div>
</div>
@endsection()