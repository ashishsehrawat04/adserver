@extends('new_layout')
@section('container')
    <title>Edit App Page</title>

        <div class="container">
            <div class="container">
            @if(session('message'))
            <div class="alert alert-danger">
                {{ session('message') }}
            </div>
            @endif
            <div class="login-container">
                <h2>Send Notification</h2>
                            <form action="{{ route('send_notificationn') }}" method="post">
                @csrf
                <div class="form-group">
                    <label for="app_cmstoken">App CMSToken:</label>
                    <select class="form-control version-dropdown" name="appname" id="selectInput" >
                        <option value="">--Please select your app CMSToken--</option>
                        @foreach($pagedata as $appname)
                            <option value="{{ $appname['cms_token'] }}">{{ $appname['cms_token'] }}</option>
                        @endforeach
                    </select>
                     @error('appname')
                        <span class="invalid-feedback alert-danger" role="alert">
                            <strong>Please select your app CMSToken</strong>
                        </span>
                    @enderror
                </div>
            
            
                <div class="form-group">
                    <label for="title">Title:</label>
                    <textarea  name="title" id="title" class="form-control"></textarea>
                </div>
            
                <div class="form-group">
                    <label for="message">Message:</label>
                    <textarea  name="message" id="message" class="form-control"></textarea>
                </div>
                
                <div class="form-group">
                    <label for="message">Image:</label>
                    <input type="file"  name="image" id="image" class="form-control">
                </div>
            
                <div class="form-group">
                    <input type="submit" value="Submit" class="btn btn-primary">
                </div>
            </form>
        </div>
    </div>
</div>


@endsection