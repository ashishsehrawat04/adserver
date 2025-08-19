@extends('new_layout')
@section('container')
    <title>Edit App Page</title>
<div class="container card">
  <h2>Splash Table</h2>
  <br>
  
  @if(session('status'))
    <div class="alert alert-success">
        {{ session('status') }}
    </div>
@endif

<button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal">Add</button>
  <div class="table-responsive">
    <table class="table table-striped table-bordered table-hover">
      <thead>
        <tr>
          <th>CMS Token</th>
          <th>Term Conditon</th>
           <th>Privacy policy</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($about_us as $row)
        <tr>
          <td>{{ $row->cms_token }}</td>
          <td>{{ $row->terms_conditions }}</td>
           <td>{{ $row->privacy_policy }}</td>
          <td>
                  <a href="{{ url('edit_aboutus', $row->id) }}" class="btn btn-primary">Edit</a>
                  <a href="{{ url('delete_aboutus', $row->id) }}" class="btn btn-danger">Delete</a>
              
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
 <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-lg">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add</h4>
        </div>
        <div class="modal-body">
             <form action="{{ url('add_aboutdata') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="cms_token">CMS Token:</label>
                        <select id="cms_token" name="cms_token" class="form-control">
                            <option value="">--Please select your app CMSToken--</option>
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
                        <input type="text" id="powered_by" name="powered_by" class="form-control">
                        @error('powered_by')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="term_conditon">Terms & conditions:</label>
                        <input type="text" id="term_conditon" name="term_conditon" class="form-control">
                        @error('term_conditon')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="privacy_policy">Privacy policy:</label>
                        <input type="text" id="privacy_policy" name="privacy_policy" class="form-control"></input>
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
                        <input type="text" id="plays_store_link" name="plays_store_link" class="form-control">
                        @error('plays_store_link')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="website_url">Website url:</label>
                        <input type="text" id="website_url" name="website_url" class="form-control">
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
        <div class="modal-footer">
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
@endsection
