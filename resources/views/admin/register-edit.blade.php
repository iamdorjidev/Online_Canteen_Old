@extends('layout.master')

@section('title')
 Edit-Register|admin
@endsection()

@section('content')
<div class="container">
	<div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-header">
					<h3>Edit Register User</h3>
				</div>
				<div class="card-body">
					<div class="row" >
						<div class="col-md-6">
							<form action="/role-register-update/{{$users->id}}" method="POST">
						{{csrf_field()}}
						{{method_field('put')}}
					 <div class="form-group">
					 	 <label>Name</label>
				     <input type="text" value="{{$users->name}}" class="form-control" name="name">
				      <label>Usertype</label>
				     <input type="text" value="{{$users->usertype}}" class="form-control" name="usertype">
				  		<label>Enrollment</label>
				     <input type="text" value="{{$users->enrollment}}"class="form-control" name="enrollment">
				      <label>email</label>
				     <input type="text" value="{{$users->email}}" class="form-control" name="email">
				      <label>Phone</label>
				     <input type="text" value="{{$users->phone}}" class="form-control" name="phone">
						<button type="submit" class="btn btn-success">Update</button>
						<a href="/role-register" class="btn btn-danger">Cancel</a>
					</form>
						</div>
					</div>
				</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection()

@section('scripts')
 

@endsection()