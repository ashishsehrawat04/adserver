@extends('new_layout')
@section('container')



          <form action="{{ url('add_splash') }}" method="POST" enctype="multipart/form-data">
    @csrf
 
    
    <div class="form-group">
        <label for="package_name">Package:</label>
        <select id="package_name" name="package_name" class="form-control">
            @foreach($cms_token as $token)
                <option value="{{ $token->cms_token }}">{{ $token->cms_token }}</option>
            @endforeach
        </select>
        @error('package_name')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <div class="form-group">
        <label for="image">Image:</label>
        <input type="file" id="image" name="image" class="form-control">
        @error('image')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>
    <button type="submit" class="btn btn-default">Submit</button>
</form>

  @endsection
