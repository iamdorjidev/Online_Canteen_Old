@extends('layout.master')

@section('title')
  Dashboard|admin
@endsection()

@section('content')

<div class="jumbotron text-center">
 <div align="right">
  <a href="{{ route('foodmenu.index') }}" class="btn btn-default text-center">Back</a>

 </div>
 <br />
 <img src="{{ URL::to('/') }}/images/{{ $data->photo }}"width="30%" class="img-thumbnail" />
 <h3>Name - {{ $data->name }} </h3>
 <h3>Category - {{ $data->category }}</h3>
  <h3>Price - {{ $data->price }} </h3>
</div>
@endsection