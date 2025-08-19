@extends('new_layout')
@section('container')
        <div class="container">
            <div class="container">
            @if(session('message'))
            <div class="alert alert-danger">
                {{ session('message') }}
            </div>
            @endif
            <div class="login-container">
                <h2>Edit data</h2>
                <form action="{{ route('submit_editdata') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="app_cmstoken">App Name</label>
                    <input type ="text" name="appname" value="{{$inhouse[0]->name}}" id="appname" class="form-control"required>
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
                     <input type ="text" name="applink" value="{{$inhouse[0]->link}}" id="applink" class="form-control" required>
                        @error('applink')
                            <span class="invalid-feedback alert-danger" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                </div>
            
                <div class="form-group">
                    <label for="app_image">Image</label>
                     <input type="file" name="app_image" id="app_image" class="form-control" >
                        @error('app_image')
                            <span class="invalid-feedback alert-danger" role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                </div>
                <div class="form-group">
                    <input type="hidden" value="{{$inhouse[0]->id}}">
                    <input type="submit" value="Submit" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
</div>
@endsection