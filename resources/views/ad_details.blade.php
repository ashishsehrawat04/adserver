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
        .container {
            display: flex;
        }
        .sidebar {
            width: 250px;
            height:100vh;
            background: #333;
            color: #fff;
            padding: 20px;
        }
        .navbar {
            background: #444;
            color: #fff;
            padding: 10px;
            display: flex;
            justify-content: space-between;
        }
        .user-profile {
            display: flex;
            align-items: center;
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
        .menu-toggle {
            cursor: pointer;
            font-size: 24px;
            padding: 10px;
        }
        .navbar,.sidebar a{
            color : white;
        }
 /* Updated styles for modal */
        .modal {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1;
            width: 80%; /* Adjust the width as needed */
            max-width: 400px; /* Adjust the maximum width as needed */
            background-color: #fff;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            padding: 20px;
            text-align: center;
        }
        .modal-blur {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6); /* Adjust the background color and opacity as needed */
            z-index: 1;
            display: none;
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
        <div class="main">
           
            @if(session('message'))
            <div class="alert alert-danger">
                {{ session('message') }}
            </div>
            @endif
            <input type="hidden" value="{{$pagedata[0]->id}}" id="id" name="appid">
            <table>
                <thead>
                    <tr>
                        <th>App name</th>
                        <th>version</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{$pagedata[0]->name}}</td>
                        <td>
                            <select class="version-dropdown">
                            <option value="other">--Please select your version--</option>
                                @if(isset($pagedata[0]))
                                @foreach($pagedata as $list)
                                <option value="{{$list->version}}">{{$list->version}}</option>
                                @endforeach
                                @endif
                            </select>
                        </td>
                    </tr>
                </tbody>
            </table>
            <div id="validationMessage"></div>

            <div id="dynamicTableContainer"></div>

        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".version-dropdown").on("change", function() {
                var appversion = $(this).val();
                var appid = $('#id').val();
                let allResponses = [];
                let singleResponse = {
                    appversion: appversion,
                    appid:appid,
                };
                allResponses.push(singleResponse);
                fetch("{{route('ad_details_js')}}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': "{{csrf_token()}}"
                    },
                    body: JSON.stringify(allResponses)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.message && data.message.messages) {
                        const resultDiv = document.getElementById("dynamicTableContainer");
                        resultDiv.innerHTML = '';
                        data.message.messages.forEach(message => {
                            resultDiv.innerHTML += message;
                        });
                    }
                })        
            });
        });
    </script>
    <script>
        function removeReadonly(anchor) {
            var row = anchor.closest("td").parentNode;
            var inputField = row.querySelector(".inputField");
            inputField.removeAttribute("readonly");
            var submitButton = row.querySelector("#savebutton");
            if (submitButton.textContent === "Saved") {
                // If the text is "Save," change it to "Saved"
                submitButton.textContent = "Save";
            } else {
                // If the text is "Saved," change it back to "Save"
                submitButton.textContent = "Save";
            }
            alert('you can now change your ad percentage!');
        }
        function saveAdProviderValues(button) {
            var row = button.closest("tr");
            var adProviderName = row.querySelector("#ad_name").textContent;
            var percentageInput = row.querySelector(".inputField");
            var appidInputs = document.querySelectorAll('input#appid');
            var appversionInputs =document.querySelectorAll('input#appversion');
            var percentage = percentageInput.value;
            var appid = appidInputs[0].value;
            var appversion = appversionInputs[0].value;

            let allResponses = [];
                try {
                    let singleResponse = {
                        adProviderName: adProviderName,
                        percentageInput: percentage,
                        appid: appid,
                        appversion:appversion,
                    };
                    allResponses.push(singleResponse);
                } catch (error) {
                    console.error('Error occurred:', error);
                }
                var inputFields = document.querySelectorAll('.inputField');
                var totalPercentage = 0;

                for (var i = 0; i < inputFields.length; i++) {
                    totalPercentage += parseInt(inputFields[i].value || 0, 10);
                }
                if (totalPercentage === 100) {
                    sendMessageToServer(allResponses);
                    alert('Save successful');
                    button.textContent = "Saved";
                    percentageInput.readOnly = true;
                } else if(totalPercentage > 100) {
                    alert('Total percentage must be 100 . Now it is greater than 100');
                } else {
                    alert('Total percentage must be 100 . Now it is less than 100');
                }
        }
        function sendMessageToServer(allResponses){
            fetch("{{route('saveaddetail_js')}}",{
                method:'POST',
                headers:{
                    'X-CSRF-TOKEN':"{{csrf_token()}}"
                },
                body:JSON.stringify(allResponses)
            })   .then(res => res.json())
                .then(data => {
                    if (data.message && data.message.messages) {
                        const resultDiv = document.getElementById("message");
                        resultDiv.innerHTML = '';
                        data.message.messages.forEach(message => {
                            resultDiv.innerHTML += message;
                        });
                    }
                })
        }
    </script>
@endsection