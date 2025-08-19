@extends('new_layout')
@section('container')
    <title>Dashboard</title>
    <style>
        /* Basic Styling */
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f2f2f2;
            margin: 0;
            padding: 0;
        }
       
        .user-image {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            margin-right: 10px;
        }
        .user-name {
            font-weight: bold;
        }
        .main {
            flex: 1;
            padding: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        tr:hover {
            background-color: #eee;
        }
        
        .navbar,.sidebar a{
            color : white;
        }
        .edit-button, .delete-button {
            padding: 5px 10px;
            margin-right: 5px;
            cursor: pointer;
        }
        .alert.alert-danger {
            color: green; /* green color */
            background-color: white; /* Background color for error alerts (optional) */
            border: 1px solid #f5c6cb; /* Border color (optional) */
            padding: 10px; /* Adjust as needed */
            border-radius: 5px; /* Rounded corners (optional) */
        }
       
    </style>
</head>
<body>
    <div class="container">

             @if(session()->has('message'))
                <div class="alert alert-success alert-dismissible">
                    {{ session('message') }}
                </div>
            @endif
           <div class="table-responsive"> 
   <button id="openModalButton" class="btn btn-success" data-toggle="modal" data-target="#myModal">Register App</button>

                <div class="modal-blur" id="modalBlur"></div>
            <table class="table table-bordered table-striped">
                <thead class="thead-dark">
            <tr>
                <th>S no</th>
                <th>App name</th>
                <th>Package name</th>
                <th>CMS Token</th>
                <th>Server key</th>
                <th>Created Id</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if(isset($pagedata[0]))
                @php
                $variable = 0;
                @endphp
                @foreach($pagedata as $list)
                @php
                $date = date('d-m-Y',strtotime($list->created_at));
                $variable += 1;
                @endphp
                <tr>
                    <td>{{$variable}}</td>
                    <td>{{$list->name}}</td>
                    <td>{{$list->package}}</td>
                    <td>{{$list->cms_token}}</td>
                    <td>{{ substr($list->server_key, 0, 20) }}****</td>
                    <td>{{$date}}</td>
                    <td>
                        <a href="{{url('/editapp')}}/{{$list->id}}" class="btn btn-primary btn-sm">Edit</a><br>
                        <a href="{{url('/deleteapp')}}/{{$list->id}}" class="btn btn-danger btn-sm">Delete</a><br>
                        <button class="{{$list->id}} btn btn-warning btn-sm" onclick="openPopup({{$list->id}})">Update version</button><br>
                        <a href="{{url('/details')}}/{{$list->id}}" class="btn btn-info btn-sm">Ad Details</a><br>
                    </td>
                </tr>
                <div id="myModal{{$list->id}}" class="modal"  >
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Version Form</h5>
                                    <button type="button" class="close" onclick="closepopup({{$list->id}})" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form action="{{route('update-version')}}" method="post">
                                        @csrf
                                        <!-- Your form fields go here -->
                                        <div class="form-group">
                                            <label for="appname">App name:</label>
                                            <input type="text" id="appname" name="appname" value="{{$list->name}}" class="form-control" readonly>
                                        </div>
                    
                                        <div class="form-group">
                                            <label for="packagename">Package name:</label>
                                            <input type="text" id="packagename" name="packagename" value="{{$list->package}}" class="form-control" readonly>
                                        </div>
                    
                                        <div class="form-group">
                                            <label for="cms_token">CMS Token:</label>
                                            <input type="text" id="cms_token" value="{{$list->cms_token}}" name="cms_token" class="form-control" readonly>
                                        </div>
                    
                                        <input type="hidden" id="appid" value="{{$list->id}}" name="appid" class="form-control" readonly>
                    
                                        <div class="form-group">
                                            <label for="update_version">New Updated Version:</label>
                                            <input type="text" id="update_version" name="update_version" value="" class="form-control">
                                        </div>
                    
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" onclick="closepopup({{$list->id}})">Close</button>
                                            <button type="submit" class="btn btn-success">Update Version</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                @endforeach
            @endif
        </tbody>
    </table>
</div>
        </div>
  
    
           <div id="myModal" class="modal fade">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2 class="mb-4">Registration Form</h2>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
            
                        <div class="modal-body">
                            <form action="{{route('app-register')}}" method="post" class="needs-validation" novalidate>
                                @csrf
                                <!-- Your form fields go here -->
                                <div class="form-group">
                                    <label for="appname">App name:</label>
                                    <input type="text" class="form-control" id="appname" name="appname" placeholder="App name" required>
                                    @error('appname')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
            
                                <div class="form-group">
                                    <label for="packagename">Package name:</label>
                                    <input type="text" class="form-control" id="packagename" placeholder="Package name" name="packagename" required>
                                    @error('packagename')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
            
                                <div class="form-group">
                                    <label for="version">App version:</label>
                                    <input type="text" class="form-control" id="version" placeholder="App version" name="version" required>
                                    @error('version')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
            
                                <div class="form-group">
                                    <label for="cms_token">CMS Token:</label>
                                    <input type="text" class="form-control" id="cms_token" placeholder="CMS token" name="cms_token" required>
                                    @error('cms_token')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
            
                                <div class="form-group">
                                    <label for="server_key">Server Key:</label>
                                    <input type="text" class="form-control" id="server_key" placeholder="Server key" name="server_key" required>
                                    @error('server_key')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                               <div class="form-group">
                                    <label for="operating_system">Operating System:</label>
                                    <select class="form-control" id="operating_system" name="operating_system" required>
                                        <option value="">Select Operating System</option>
                                        <option value="IOS">IOS</option></option>
                                        <option value="android" >Android</option>
                                        <!--<option value="windows">Windows</option>-->
                                    </select>
                                    @error('operating_system')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
            
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </form>
                        </div>
            
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            

       
    <script>
        // JavaScript to open and close the modal
        const openModalButton = document.getElementById('openModalButton');

        const closeModalButton = document.getElementById('closeModalButton');

        const modal = document.getElementById('myModal');

        const modalBlur = document.getElementById('modalBlur');

        openModalButton.addEventListener('click', () => {
            modal.style.display = 'block';
            modalBlur.style.display = 'block';
        });

        closeModalButton.addEventListener('click', () => {
            modal.style.display = 'none';
            modalBlur.style.display = 'none';
        });

        window.addEventListener('click', (event) => {
            if (event.target === modalBlur) {
                modal.style.display = 'none';
                modalBlur.style.display = 'none';
            }
        });
        function openPopup(appid) {
            var id = 'myModal'+appid
            const popupContainer = document.getElementById(id);
            popupContainer.style.display = 'flex';
        }
        function closepopup(appid) {
            var id = 'myModal'+appid
            const popupContainer = document.getElementById(id);
            popupContainer.style.display = 'none';
        }
     
    </script>
@endsection
