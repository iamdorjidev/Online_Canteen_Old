@extends('layout.master')

@section('title')
  Dashboard|admin
@endsection()

@section('content')
    <div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Feedback</h4>
         @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif
    </div>
    <div class="container">
    <div class="card-body">
      <div class="table-responsive">

    <table class="table">
      <thead class="thead-dark">
 <tr>
 
  
  <th>Date|Time</th>
  <th >Email</th>
  <th >Comment</th>
 </tr>
</thead>
 @foreach($feedback as $feedback)
  <tr>
  
   <td>{{ $feedback->created_at }}</td>
   <td>{{ $feedback->email }}</td>
   <td>{{ $feedback->comment}}</td>
   
   <td>
    
    @endforeach
@endsection