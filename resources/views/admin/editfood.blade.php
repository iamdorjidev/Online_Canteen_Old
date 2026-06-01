@extends('layout.newlay')

@section('title')
  Dashboard|admin
@endsection()

@section('edit')         
<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h4 class="card-title">Edit Food Item</h4>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
     <form method="post" action="{{ route('foodmenu.update', $data->id) }}" enctype="multipart/form-data">          {{csrf_field()}}
            {{method_field('put')}}
                

                  <div class="form-group">
            <label for="recipient-name" class="col-form-label">Name</label>
            <input type="text" name="name" value="{{ $data->name }}" class="form-control" id="recipient-name">
          </div>

           <div class="form-group">
            <label for="message-text" class="col-form-label">Catagory</label>
            <select class="form-control" name="category" value="{{ $data->category }}">
              <option value="breakfast">Breakfast</option>
              <option name="lunch">Lunch</option>
               <option name="special">Special</option>
                <option name="dinner">Dinner</option>
            </select>
          </div>
             <div class="form-group">
            <label for="recipient-name" class="col-form-label">Price</label>
            <input type="text" name="price"  value="{{ $data->price }}" class="form-control" >
          </div>
       
       <label class="col-md-4 text-right">Select a food Image</label>
       <div class="col-md-8">
        <input type="file" name="photo" />
      </div>
        <img src="{{ URL::to('/') }}/images/{{ $data->photo }}" class="img-thumbnail" width="100" />
          <input type="hidden" name="hidden_image" value="{{ $data->photo }}" />
       </div>

      <div class="form-group text-center">
       <input type="submit" name="edit" class="btn btn-primary" value="SAVE">
       <button href="{{ route('foodmenu.index') }}" type="button" class="btn btn-danger">BACK</a>
     </div>
   </form>
 </div>
</div>
</div>
</div>
@endsection