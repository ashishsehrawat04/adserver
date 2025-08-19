@extends('new_layout')
@section('container')
 <div class ="container">
        <h1>History </h1>
    </br>
    
    <div class="row">
        <div class="col-md-2 mb-2">
             <a href="{{URL('add_history')}}"><button type="button" class="btn btn-success btn-block">Add</button></a>
        </div>
    </div>
     </br>
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    <div class="row m-t-30">
       
        <div class="col-md-12">
            <!-- DATA TABLE-->
    
            <div class="table-responsive m-b-40">
    
              <table class="table table-bordered table-striped">
                    @if(session()->has('error'))
                    <div class="alert alert-success alert-dismissible">
                        {{ session('error') }}
                    </div>
                    @endif
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Icon</th>
                            <th>Name</th>
                            <th>Link</th>
                            <th>Image</th>
                            <th width="35%" style="text-align: center;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inhouse as $list)
                        <tr>
                            <td>{{$list->id}}</td>
                           <td width="30%">
                                  <img style="width:30%;" src="{{ asset('storage/image/' . $list->app_icon) }}" />
                            </td>
                            <td>{{$list->name}}</td>
                            <td>{{$list->link}}</td>
                           <td width="30%">
                                  <img style="width:30%;" src="{{ asset('storage/image/' . $list->image) }}" />
                            </td>
                            <td style="text-align: center;">
                                <a href="edit_data/{{$list->id}}" class="btn btn-success btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> Edit</a>
                                <a href="deletedata/{{$list->id}}" class="btn btn-danger btn-sm"><i class="fa fa-trash" aria-hidden="true"></i> Delete</a>
                                @if($list->status == 0)
                                    <a href="{{ route('toggle_status', ['id' => $list->id]) }}" class="btn btn-primary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i>Active</a>
                                @else
                                    <a href="{{ route('toggle_status', ['id' => $list->id]) }}" class="btn btn-secondary btn-sm"><i class="fa fa-pencil-square-o" aria-hidden="true"></i>Inactive</a>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- END DATA TABLE-->
        </div>
    </div>
</div>
@endsection
