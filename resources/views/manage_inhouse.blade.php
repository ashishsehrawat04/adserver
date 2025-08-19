@extends('new_layout')
@section('container')
    <title>In house </title>
        <div class="container">
            <div class="container">
            @if(session('message'))
            <div class="alert alert-danger">
                {{ session('message') }}
            </div>
            @endif
            <div class="login-container">
                <h2>In house</h2>
                <form action="{{ route('submit_inhousedata') }}" method="post"  enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="app_cmstoken">App Name</label>
                    <input type ="text" name="appname" id="appname" class="form-control">
                    </select>
                        @error('appname')
                            <span class="invalid-feedback alert-danger" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                </div>
                  <div class="form-group">
                     <label for="appicon">App Icon</label>
                     <input type ="file" name="appicon" id="appicon" class="form-control">
                        @error('appicon')
                            <span class="text-danger">The icon field must be a file of type: jpg, jpeg, png.</span>
                        @enderror
                </div>
                <div class="form-group">
                    <label for="applink">App link</label>
                     <input type ="text" name="applink" id="applink" class="form-control">
                       @error('applink')
                            <span class="invalid-feedback alert-danger" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                </div>
            
                <div class="form-group">
                     <label for="appimage">Image</label>
                     <input type ="file" name="appimage" id="appimage" class="form-control">
                        @error('appimage')
                            <span class="text-danger">The image field must be a file of type: jpg, jpeg, png.</span>
                        @enderror
                </div>
                <div class="form-group">
                    <input type="submit" value="Submit" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
</div>
@endsection