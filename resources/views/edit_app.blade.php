@extends('new_layout')
@section('container')
    <title>Edit App Page</title>
    

<div class="container">
        <!--<div class="sidebar" id="sidebar">-->
        <!--    <ul>-->
        <!--        <li><a href="{{route('dashboard')}}">Dashboard</a></li>-->
        <!--        <li><a href="{{route('pushnotification')}}">Push Notification Button</a></li>-->
        <!--        <li><a href="{{route('adprovider')}}">Ad provider Button</a></li>-->
        <!--    </ul>-->
        <!--</div>-->
        <div class="main">
            <div class="login-container">
                <h2>Edit your registered app</h2>
             <form action="{{ route('edit_app_details') }}" method="post">
                @csrf
                <input type="hidden" id="appid" value="{{ $pagedata[0]->id }}" name="appid" class="form-control"><br>
            
                <div class="form-group">
                    <label for="appname">App name:</label>
                    <input type="text" id="appname" value="{{ $pagedata[0]->name }}" placeholder="App name" name="appname" class="form-control"><br>
                </div>
            
                <div class="form-group">
                    <label for="packagename">Package name:</label>
                    <input type="text" id="packagename" value="{{ $pagedata[0]->package }}" placeholder="Package name" name="packagename" class="form-control"><br>
                </div>
            
                <div class="form-group">
                    <label for="version">App version:</label>
                    <input type="text" id="version" value="{{ $versionlatest[0]->version }}" placeholder="App version" name="version" class="form-control" readonly><br>
                </div>
            
                <div class="form-group">
                    <label for="cms_token">CMS Token:</label>
                    <input type="text" id="cms_token" value="{{ $pagedata[0]->cms_token }}" placeholder="CMS token" name="cms_token" class="form-control"><br>
                </div>
            
                <input type="submit" value="Submit" class="btn btn-primary">
            </form>

            </div>
    </div>
    </div>
@endsection