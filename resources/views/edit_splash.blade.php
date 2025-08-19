@extends('new_layout')
@section('container')
<div class="container card">
  <h2>Edit Splash</h2>
  <br>
  @if(session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif
<div class ="row">
    <div class ="col-md-2"></div>
    <div class ="container">
    <div class ="col-md-8">
          <form action="{{url('edit_submit')}}" Method="POST" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                    <label for="cms_token">CMS Token:</label> 
                    <select id="cms_token" name="cms_token" class="form-control">
                    <option value="{{ $cms_value }}">{{ $cms_value }}</option>
                        @foreach($cms_token as $token)
                            <option value="{{ $token->cms_token }}">{{ $token->cms_token }}</option>
                        @endforeach
                    </select>
                    @error('cms_token')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
              <input type="hidden" value="{{$id}}" name="id" class="form-control" id="id">
              <div class="form-group">
                <label for="image">Image:</label>
                <input type="file" id="image" name ="image" class="form-control">
                   @error('image')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
              </div>
             
              <button type="submit" class="btn btn-success">Submit</button>
            </form>
    </div>
    <div class ="col-md-2"></div>
  </div>
</div>
@endsection
