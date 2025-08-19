@extends('new_layout')
@section('container')
    <title>Edit App Page</title>
    <div class="container">
      <form action="{{ url('edit_aboutsubmit') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cms_token">CMS Token:</label>
                        <select id="cms_token" name="cms_token" class="form-control">
                            <option value="{{$cms_value}}" >{{$cms_value}}</option>
                            @foreach($cms_token as $token)
                                <option value="{{ $token->cms_token }}">{{ $token->cms_token }}</option>
                            @endforeach
                        </select>
                        @error('cms_token')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="powered_by">powered by:</label>
                        <input type="text" id="powered_by" value="{{$powered_by}}"  name="powered_by" class="form-control">
                        @error('powered_by')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
               <input type="hidden" id="id" name="id" value="{{$id}}" class="form-control">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="term_condition">Terms & conditions:</label>
                        <input type="text" id="term_condition" value="{{$terms_conditions}}"  name="term_condition" class="form-control">
                        @error('term_condition')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="privacy_policy">Privacy policy:</label>
                        <input type="text" id="privacy_policy" value="{{$privacy_policy}}"  name="privacy_policy" class="form-control"></input>
                        @error('privacy_policy')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
              <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="plays_store_link"> Plays store link:</label>
                        <input type="text" id="plays_store_link" value="{{$playstore_link}}"  name="plays_store_link" class="form-control">
                        @error('plays_store_link')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="website_url">Website url:</label>
                        <input type="text" id="website_url" value="{{$web_url}}"  name="website_url" class="form-control">
                        @error('website_url')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <!-- Add more rows as needed -->
            <button type="submit" class="btn btn-default">Submit</button>
        </form>
        </div>
    
    
    
    @endsection