@extends('layout.master')

@section('title')
  Dashboard|admin

@endsection()
<link href="../public/assets/css/bootstrap.min.css" rel="stylesheet"/>
<link href="../public/assets/css/now-ui-dashboard.css" rel="stylesheet"/>
<link href="../public/assets/css/demo/demo.css" rel="stylesheet"/>


@section('content')
            
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Edit Credit Record</h4>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
     <form method="post" action="{{route('credit.update', $data->id)}} " enctype="multipart/form-data">
                @csrf
                @method('PATCH')

      <div class="modal-body">
          <div class="form-group">
            <label for="recipient-name" class="col-form-label">Name:</label>
            <input type="text" name="name" value="{{ $data->name }}"class="form-control" id="recipient-name">
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Enrollment Number:</label>
            <input type="number" name="enrollmentnumber" value="{{ $data->enrollmentnumber }}"class="form-control" id="recipient-name">
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Year:</label>
            <select class="form-control" name="year"value="{{ $data->year }}">
              <option name="firstyear">FirstYear</option>
              <option name="Secondyear">SecondYear</option>
               <option name="thirdyear">ThirdYear</option>
                <option name="fourthyear">FourthYear</option>
            </select>
          </div>
          <div class="form-group">
            <label for="message-text" class="col-form-label">Credit Amount:</label>
            <input type="text" name="creditamount" value="{{ $data->creditamount }}" class="form-control" id="recipient-name">
          </div>
      <div class="form-group text-center">
        <input type="submit" class="btn btn-primary input-lg" value="Edit" />
       <a href="{{ route('credit.index') }}" class="btn btn-danger">Back</a>
     </div> 
       </form>
    </div>
  </div>
</div>
