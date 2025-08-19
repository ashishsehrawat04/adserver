@extends('new_layout')
@section('container')

   <div class="container mt-5">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
         <a href="https://adserver.esapplications.in/adserver/public/cross_promotion_list" class="btn btn-success btn-sm">Back</a>

        <form action="{{ url('update_cross_permotion')}}" method="POST" enctype="multipart/form-data" class ="mt-5">
            @csrf

            <div class="form-group">
                <label for="app_name">App Name</label>
                <input type="text" class="form-control @error('app_name') is-invalid @enderror" value ="{{$result->app_name}}" id="app_name" name="app_name" value="{{ old('app_name') }}">
                @error('app_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="app_link">App Link</label>
                <input type="text" class="form-control @error('app_link') is-invalid @enderror" value ="{{$result->app_link}}" id="app_link" name="app_link" value="{{ old('app_link') }}">
                @error('app_link')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
              <input type="hidden" value ="{{$result->id}}" id="id" name="id">

            <!--<div class="form-group">-->
            <!--    <label for="image">Image</label>-->
            <!--    <input type="file" class="form-control-file @error('image') is-invalid @enderror" value ="{{$result->image}}" id="image" name="image">-->
            <!--    @error('image')-->
            <!--        <div class="invalid-feedback">{{ $message }}</div>-->
            <!--    @enderror-->
            <!--</div>-->
            
            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" class="form-control-file @error('image') is-invalid @enderror" id="image" name="image">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if(isset($result->image))
                    <img src="{{ asset('images/' . $result->image) }}" alt="Uploaded Image" class="img-thumbnail mt-2" width="150">
                @endif
            </div>


            <div class="form-group">
                <label for="button_text_color">Button Text Color</label>
                <input type="text" class="form-control @error('button_text_color') is-invalid @enderror" value ="{{$result->button_text_color}}" id="button_text_color" name="button_text_color" value="{{ old('button_text_color') }}">
                @error('button_text_color')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="button_text">Button Text</label>
                <input type="text" class="form-control @error('button_text') is-invalid @enderror" value ="{{$result->button_text}}" id="button_text" name="button_text" value="{{ old('button_text') }}">
                @error('button_text')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

  @endsection
