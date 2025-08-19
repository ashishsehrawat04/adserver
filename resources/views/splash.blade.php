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
          <th>Image</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @foreach($request as $row)
        <tr>
          <td>{{ $row->cms_token }}</td>
          <td width="30%">
                             <img style="width:30%;" src="{{ asset('storage/image/' . $row->image) }}" />
          </td>
          <td>
                  <a href="{{ url('edit_splash', $row->id) }}" class="btn btn-primary">Edit</a>
                  <a href="{{ url('delete_splash', $row->id) }}" class="btn btn-danger">Delete</a>
              
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
 <!-- Modal -->
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog">
    
      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Add Splash</h4>
        </div>
        <div class="modal-body">
          <form action="{{url('add_splash')}}" Method="POST" enctype="multipart/form-data">
              @csrf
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
        <div class="modal-footer">
          <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
        </div>
      </div>
      
    </div>
  </div>
@endsection
