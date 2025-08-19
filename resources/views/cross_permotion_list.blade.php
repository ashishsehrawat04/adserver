@extends('new_layout')
@section('container')

    <div class="container mt-5">
         @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        <h1 class="mb-4">Apps List</h1>
            <a href="{{ route('add.app') }}" class="btn btn-success btn-sm">Add app</a>
        <table class="table table-striped table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>App Name</th>
                    <th>App Link</th>
                    <th>Image</th>
                    <th>Button Text Color</th>
                    <th>Button Text</th>
                     <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($result as $app)
                    <tr>
                        <td>{{ $app->app_name }}</td>
                        <td><a href="{{ $app->app_link }}" target="_blank">{{ $app->app_link }}</a></td>
                        <td><img src="{{ asset('images/' . $app->image) }}" alt="{{ $app->app_name }}" class="img-thumbnail" width="100"></td>
                        <td>
                            <span style="color: {{ $app->button_text_color }};">{{ $app->button_text_color }}</span>
                        </td>
                        <td>{{ $app->button_text }}</td>
                          <td>
                            <a href="{{ route('apps.edit', $app->id) }}" class="btn btn-warning btn-sm">Edit</a>
                             <a href="{{ route('apps.delete', $app->id) }}" class="btn btn-danger btn-sm">Delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>

 @endsection
