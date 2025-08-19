
@extends('new_layout')
@section('container')
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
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
            background: #333;
            color: #fff;
            padding: 20px;
        }
        .main-content {
            flex: 1;
            padding: 20px;
        }
        .navbar {
            background: #444;
            color: #fff;
            padding: 10px;
        }
        .section {
            padding: 20px;
            border: 1px solid #ccc;
            margin: 10px;
            background: #fff;
        }
        select, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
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
        .sidebar a{
            color : white !important;
        }
        .navbar a{
            color : white !important;
        }        
        .section {
            padding: 20px;
            border: 1px solid #ccc;
            margin: 10px;
            background: #fff;
        }
        select, input {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
        }
        .button-container {
            display: flex;
            flex-wrap: wrap;
        }
        .popup-container {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
            justify-content: center;
            align-items: center;
        }
        .popup {
            background: #fff;
            padding: 55px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        .button-container {
            display: flex;
            flex-wrap: wrap;
        }
        .button-container button {
            padding: 10px 20px; 
            margin-right: 10px;
            background-color: black;
            color: #fff; 
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        .button-container button:hover {
            background-color: #0056b3;
        }
        .disabled {
        background-color: #eee;
        opacity: 0.6;
        pointer-events: none;
       }
      
    </style>
</head>
    </style>
</head>
<body>
    <form action="{{route('adproviderform')}}" method="post">
    <!-- admob start -->
    <input type="hidden" id="interstitial_admob" name="interstitial_admob_hidden" value="" >
    <input type="hidden" id="interstitial_admob_count" name="interstitial_admob_hidden_count" value="1" >
    <input type="hidden" id="rewarded_admob" name="rewarded_admob_hidden" value="" >
    <input type="hidden" id="rewarded_admob_count" name="rewarded_admob_hidden_count" value="1" >
    <input type="hidden" id="banner_admob" name="banner_admob_hidden" value="" >
    <input type="hidden" id="native_admob" name="native_admob_hidden" value="" >
    <input type="hidden" id="appopen_admob" name="appopen_admob_hidden" value="" >
    <input type="hidden" id="appopen_admob_count" name="appopen_admob_hidden_count" value="1" >
    <input type="hidden" id="testmode_admob" name="testmode_admob_hidden" value="" >
    <!-- admob end -->
    <!-- meta start-->
    <input type="hidden" id="interstitial_meta" name="interstitial_meta_hidden" value="" >
    <input type="hidden" id="interstitial_meta_count" name="interstitial_meta_hidden_count" value="1" >
    <input type="hidden" id="rewarded_meta" name="rewarded_meta_hidden" value="" >
    <input type="hidden" id="rewarded_meta_count" name="rewarded_meta_hidden_count" value="1" >
    <input type="hidden" id="banner_meta" name="banner_meta_hidden" value="" >
    <input type="hidden" id="native_meta" name="native_meta_hidden" value="" >
    <input type="hidden" id="appopen_meta" name="appopen_meta_hidden" value="" >
    <input type="hidden" id="appopen_meta_count" name="appopen_meta_hidden_count" value="1" >
    <input type="hidden" id="testmode_meta" name="testmode_meta_hidden" value="" >
    <!-- meta end -->
    <!-- unity start-->
    <input type="hidden" id="interstitial_unity" name="interstitial_unity_hidden" value="" >
    <input type="hidden" id="interstitial_unity_count" name="interstitial_unity_hidden_count" value="1" >
    <input type="hidden" id="rewarded_unity" name="rewarded_unity_hidden" value="" >
    <input type="hidden" id="rewarded_unity_count" name="rewarded_unity_hidden_count" value="1" >
    <input type="hidden" id="banner_unity" name="banner_unity_hidden" value="" >
    <input type="hidden" id="native_unity" name="native_unity_hidden" value="" >
    <input type="hidden" id="appopen_unity" name="appopen_unity_hidden" value="" >
    <input type="hidden" id="appopen_unity_count" name="appopen_unity_hidden_count" value="1" >
    <input type="hidden" id="testmode_unity" name="testmode_unity_hidden" value="" >
    <!-- unity end -->
    <!-- inmobi start -->
    <input type="hidden" id="interstitial_inmobi" name="interstitial_inmobi_hidden" value="" >
    <input type="hidden" id="interstitial_inmobi_count" name="interstitial_inmobi_hidden_count" value="1" >
    <input type="hidden" id="rewarded_inmobi" name="rewarded_inmobi_hidden" value="" >
    <input type="hidden" id="rewarded_inmobi_count" name="rewarded_inmobi_hidden_count" value="1" >
    <input type="hidden" id="banner_inmobi" name="banner_inmobi_hidden" value="" >
    <input type="hidden" id="native_inmobi" name="native_inmobi_hidden" value="" >
    <input type="hidden" id="appopen_inmobi" name="appopen_inmobi_hidden" value="" >
    <input type="hidden" id="appopen_inmobi_count" name="appopen_inmobi_hidden_count" value="1" >
    <input type="hidden" id="testmode_inmobi" name="testmode_inmobi_hidden" value="" >
    <!-- inmobi end -->
    <!-- greedy start -->
    <input type="hidden" id="interstitial_greedy" name="interstitial_greedy_hidden" value="" >
    <input type="hidden" id="interstitial_greedy_count" name="interstitial_greedy_hidden_count" value="1" >
    <input type="hidden" id="rewarded_greedy" name="rewarded_greedy_hidden" value="" >
    <input type="hidden" id="rewarded_greedy_count" name="rewarded_greedy_hidden_count" value="1" >
    <input type="hidden" id="banner_greedy" name="banner_greedy_hidden" value="" >
    <input type="hidden" id="native_greedy" name="native_greedy_hidden" value="" >
    <input type="hidden" id="appopen_greedy" name="appopen_greedy_hidden" value="" >
    <input type="hidden" id="appopen_greedy_count" name="appopen_greedy_hidden_count" value="1" >
    <input type="hidden" id="testmode_greedy" name="testmode_greedy_hidden" value="" >
    <!-- greedy end -->
    <input type="hidden" id="adproviderid" name="adproviderid_hidden" value="" >
    <input type="hidden" id="admob" name="admob_hidden" value="" >
    <input type="hidden" id="meta" name="meta_hidden" value="" >
    <input type="hidden" id="unity" name="unity_hidden" value="" >
    <input type="hidden" id="inmobi" name="inmobi_hidden" value="" >
    <input type="hidden" id="greedygames" name="greedygames_hidden" value="" >
        @csrf
    <div class="container">
        <!--<div class="sidebar">-->
        <!--<ul>-->
        <!--        <li><a href="{{route('dashboard')}}">Dashboard</a></li>-->
        <!--        <li><a href="{{route('pushnotification')}}">Push Notification Button</a></li>-->
        <!--        <li><a href="{{route('adprovider')}}">Ad provider Button</a></li>-->
        <!--</ul>        -->
        <!--</div>-->
        <div class="main-content">
            <!--<div class="navbar">-->
            <!--    <div class="user-profile">-->
            <!--        <span class="user-name">Admin User</span>-->
            <!--    </div>-->
            <!--    <a href="{{route('logout_route')}}">Logout</a>  -->
            <!--</div>-->
            <div class="section">
            <h2>Choose your app</h2>
                <div class="split-section">
                    <div class="section-part">
                    <select class="version-dropdown" name="appname" id="selectInput">
                    <option value="other">--Please select your app--</option>
                    @foreach($appname as $appname)
                        <option value="{{$appname['id']}}">{{$appname['name']}} -> {{$appname['operating_system']}}</option>
                    @endforeach
                    </select>
                    </div>
                    <div id="dynamicTableContainer"></div>
                </div>
            </div>
            <div class="section">
            <h2>Choose your Ad provider</h2>
                <div class="button-container">
                    <input type="button" value="Ad Mob"  id="ad_mob" onclick="openPopup(1)" placeholder="Ad Mob">
                    <input type="button" value="Meta" id="meta" onclick="openPopup(2)" placeholder="Meta">
                    <input type="button" value="Unity" id="unity" onclick="openPopup(3)"placeholder="Unity">
                    <input type="button" value="InMobi" id="inmobi" onclick="openPopup(4)"placeholder="InMobi">
                    <input type="button" value="Greedy Games" id="greedygames" onclick="openPopup(5)"placeholder="Greedy Games">
                </div>
            </div>            
            <div class="popup-container" id="popupContainer1">
                <div class="popup">
                    <table id='myTable1'>
                    <thead>
                        <tr>
                            <th>Ad types</th>
                            <th>Keys</th>
                            <th>Count</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Interstitial ad</td>
                            <input type="hidden" value="ca-app-pub-3940256099942544/1033173712">
                            <td><input type="text" id="" name="interstitial_admob" value="ca-app-pub-3940256099942544/1033173712" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="interstitial_admob_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Rewarded ad</td>
                            <input type="hidden" value="ca-app-pub-3940256099942544/5224354917">
                            <td><input type="text" id="" name="rewarded_admob" value="ca-app-pub-3940256099942544/5224354917" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="rewarded_admob_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>                 
                        <tr>
                            <td>Banner ad</td>
                            <input type="hidden" value="ca-app-pub-3940256099942544/6300978111">
                            <td><input type="text" id=""  name="banner_admob" value="ca-app-pub-3940256099942544/6300978111" placeholder="Enter ad key"></td>
                            <td></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Native ad</td>
                            <input type="hidden" value="ca-app-pub-3940256099942544/2247696110">
                            <td><input type="text" id=""  name="native_admob" value="ca-app-pub-3940256099942544/2247696110" placeholder="Enter ad key"></td>
                            <td></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <!--//ca-app-pub-3940256099942544/3419835294-->
                            <td>App open ad</td>
                            <input type="hidden" value="ca-app-pub-3940256099942544/9257395921">
                            <td><input type="text" id=""  name="appopen_admob" value="ca-app-pub-3940256099942544/9257395921" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="appopen_admob_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                    </tbody>
                </table>
                    <input type="button" value="Close" onclick="closePopup(1)" placeholder="Close">
                    <input type="button" value="Save" onclick="savevalues(1)">
                </div>
            </div>
            <div class="popup-container" id="popupContainer5">
                <div class="popup">
                    <table id='myTable5'>
                    <thead>
                        <tr>
                            <th>Ad types</th>
                            <th>Keys</th>
                            <th>Count</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Interstitial ad</td>
                            <input type="hidden" value="IMG_16_9_APP_INSTALL">
                            <td><input type="text" id="" name="interstitial_meta" value="IMG_16_9_APP_INSTALL" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="interstitial_meta_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Rewarded ad</td>
                            <input type="hidden" value="VID_HD_9_16_39S_APP_INSTALL">
                            <td><input type="text" id="" name="rewarded_meta" value="VID_HD_9_16_39S_APP_INSTALL" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="rewarded_meta_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Banner ad</td>
                            <input type="hidden" value="IMG_16_9_APP_INSTALL">
                            <td><input type="text" id=""  name="banner_meta" value="IMG_16_9_APP_INSTALL" placeholder="Enter ad key"></td>
                            <td></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Native ad</td>
                            <input type="hidden" value="IMG_16_9_APP_INSTALL">
                            <td><input type="text" id=""  name="native_meta" value="IMG_16_9_APP_INSTALL" placeholder="Enter ad key"></td>
                            <td></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                    </tbody>
                </table>
                    <input type="button" value="Close" onclick="closePopup(5)" placeholder="Close">
                    <input type="button" value="Save" onclick="savevalues(5)">
                </div>
            </div>
            <div class="popup-container" id="popupContainer2">
                <div class="popup">
                    <table id='myTable2'>
                    <thead>
                        <tr>
                            <th>Ad types</th>
                            <th>Keys</th>
                            <th>Count</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Interstitial ad</td>
                            <input type="hidden" value="Test_key">
                            <td><input type="text" id="" name="interstitial_unity" value="Test_key" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="interstitial_unity_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Banner ad</td>
                            <input type="hidden" value="Test_key">
                            <td><input type="text" id=""  name="banner_unity" value="Test_key" placeholder="Enter ad key"></td>
                            <td></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Test Mode</td>
                            <input type="hidden" value="1">
                            <td>
                                <select name="testmode_unity">
                                    <option value="0">False</option>
                                    <option value="1">True</option>
                               </select>
                            </td>
                            <td></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                    </tbody>
                </table>
                    <input type="button" value="Close" onclick="closePopup(2)" placeholder="Close">
                    <input type="button" value="Save" onclick="savevalues(2)">
                </div>
            </div>
            <div class="popup-container" id="popupContainer3">
                <div class="popup">
                    <table id='myTable3'>
                    <thead>
                        <tr>
                            <th>Ad types</th>
                            <th>keys</th>
                            <th>Count</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Interstitial ad</td>
                            <input type="hidden" value="Test_key">
                            <td><input type="text" id="" name="interstitial_inmobi" value="Test_key" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="interstitial_inmobi_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Rewarded ad</td>
                            <input type="hidden" value="Test_key">
                            <td><input type="text" id="" name="rewarded_inmobi" value="Test_key" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="rewarded_inmobi_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr> 
                        <tr>
                            <td>Banner ad</td>
                            <input type="hidden" value="Test_key">
                            <td><input type="text" id=""  name="banner_inmobi" value="Test_key" placeholder="Enter ad key"></td>
                            <td></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                    </tbody>
                </table>
                    <input type="button" value="Close" onclick="closePopup(3)" placeholder="Close">
                    <input type="button" value="Save" onclick="savevalues(3)">
                </div>
            </div>
            <div class="popup-container" id="popupContainer4">
                <div class="popup">
                    <table id='myTable4'>
                    <thead>
                        <tr>
                            <th>Ad types</th>
                            <th>keys</th>
                            <th>Count</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Interstitial ad</td>
                            <input type="hidden" value="Test_key">
                            <td><input type="text" id="" name="interstitial_greedy" value="Test_key" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="interstitial_greedy_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                        <tr>
                            <td>Rewarded ad</td>
                            <input type="hidden" value="Test_key">
                            <td><input type="text" id="" name="rewarded_greedy" value="Test_key" placeholder="Enter ad key"></td>
                            <td><input type="number" id="" name="rewarded_greedy_count" value="1" placeholder="Enter count for ad type"></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr> 
                        <tr>
                            <td>Banner ad</td>
                            <input type="hidden" value="Test_key">
                            <td><input type="text" id=""  name="banner_greedy" value="Test_key" placeholder="Enter ad key"></td>
                            <td></td>
                            <td><input type="button" class="toggle-button" value="Disable/Enable"></td>
                        </tr>
                    </tbody>
                </table>
                    <input type="button" value="Close" onclick="closePopup(4)" placeholder="Close">
                    <input type="button" value="Save" onclick="savevalues(4)">
                </div>
            </div>
            <!-- Third Section with Table and Save Button -->
            <div class="section">
                <h2>Ad Types and their percentage</h2>
                <table id='percentagetable'>
                    <thead>
                        <tr>
                            <th>Ad provider types</th>
                            <th>Percentage(%)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>AdMob ad</td>
                            <td><input type="number" id="add_mob_perc" class="inputField" name="admob" placeholder="Enter percentage"></td>
                        </tr>
                        <tr>
                            <td>Meta ad</td>
                            <td><input type="number" id="meta_perc" class="inputField" name="meta" placeholder="Enter percentage"></td>
                        </tr>     
                        <tr>
                            <td>Unity ad</td>
                            <td><input type="number" id="unity_perc" class="inputField" name="unity" placeholder="Enter percentage"></td>
                        </tr>
                        <tr>
                            <td>InMobi ad</td>
                            <td><input type="number" id="inmobi_perc" class="inputField" name="inmobi" placeholder="Enter percentage"></td>
                        </tr>
                        <tr>
                            <td>Greedy Games ad</td>
                            <td><input type="number" id="greedygames_perc" class="inputField" name="greedygames" placeholder="Enter percentage"></td>
                        </tr>
                         <tr>
                            <td>Inhouse ad</td>
                            <td><input type="number" id="inhouse_perc" class="inputField" name="inhouse" placeholder="Enter percentage"></td>
                        </tr>
                        <div id="validationMessage"></div>
                    </tbody>
                </table>
                <input type="submit" id="submitButton"  name="Save" onclick="savepercentage()" placeholder="Save" disabled="true">
            </div>
        </div>
    </div>
    </form>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {      
            $(".version-dropdown").on("change", function() {
                var appid = $(this).val();
                let allResponses = [];
                let singleResponse = {
                    appid:appid,
                };
                allResponses.push(singleResponse);
                fetch("{{route('ad_provider_js')}}", {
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
                        resultDiv.innerHTML = data.message.messages;
                    }
                })        
            });
        $(".toggle-button").click(function() {
                var $input = $(this).closest("tr").find("input[type='text']");
                var $inputhidden = $(this).closest("tr").find("input[type='hidden']");
                if ($input.hasClass("disabled")) {
                    $input.removeClass("disabled");
                    $input.prop("disabled", false);
                    $input.val($inputhidden.val());
                } else {
                    $input.addClass("disabled");
                    $input.prop("disabled", true);
                    $input.val("disabled");
                }
            });
        });
    </script>
    <script>
        function openPopup(buttonNumber) {
            var adproviderid = document.getElementById('adproviderid');
            var appNameSelect = document.getElementById("selectInput");
            var versionSelect = document.getElementById("versionSelect");
            adproviderid.value=buttonNumber;
            var versiondropdown = document.getElementById("dynamicTableContainer");
            var testversion = versiondropdown.querySelector('select[name="version"]');
            if((!testversion)){
                alert("Please select the app as well as version first");
            }else{
                let allResponses = [];
                    let singleResponse = {
                        appid:appNameSelect.value,
                        appversion:versionSelect.value,
                        adproviderid:buttonNumber,
                    };
                    allResponses.push(singleResponse);
                    fetch("{{route('admob_keys')}}", {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': "{{csrf_token()}}"
                        },
                        body: JSON.stringify(allResponses)
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.message.adproviderid=='1') {
                            // const resultDiv = document.getElementById("dynamicTableContainer");
                            // resultDiv.innerHTML = data.message.messages;
                            // alert(data.message.id);
                            var tableRow = document.getElementById("myTable1");
                            if (tableRow) {
                                var inputElement1 = tableRow.querySelector('input[type="text"][name="interstitial_admob"]');
                                if (inputElement1) {
                                inputElement1.value = data.message.interstitial;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement2 = tableRow.querySelector('input[type="text"][name="rewarded_admob"]');
                                if (inputElement2) {
                                inputElement2.value = data.message.rewarded;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement3 = tableRow.querySelector('input[type="text"][name="banner_admob"]');
                                if (inputElement3) {
                                inputElement3.value = data.message.banner;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement4 = tableRow.querySelector('input[type="text"][name="native_admob"]');
                                if (inputElement4) {
                                inputElement4.value = data.message.native;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement5 = tableRow.querySelector('input[type="text"][name="appopen_admob"]');
                                if (inputElement5) {
                                inputElement5.value = data.message.appopen;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement6 = tableRow.querySelector('input[type="number"][name="interstitial_admob_count"]');
                                if (inputElement6) {
                                inputElement6.value = data.message.interstitial_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement7 = tableRow.querySelector('input[type="number"][name="rewarded_admob_count"]');
                                if (inputElement7) {
                                inputElement7.value = data.message.rewarded_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement8 = tableRow.querySelector('input[type="number"][name="appopen_admob_count"]');
                                if (inputElement8) {
                                inputElement8.value = data.message.appopen_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                            } else {
                                console.error("Table with ID 'myTable1' not found.");
                            }
                        }
                        if (data.message.adproviderid=='2') {
                            // const resultDiv = document.getElementById("dynamicTableContainer");
                            // resultDiv.innerHTML = data.message.messages;
                            // alert(data.message.id);
                            var tableRow = document.getElementById("myTable5");
                            if (tableRow) {
                                var inputElement1 = tableRow.querySelector('input[type="text"][name="interstitial_meta"]');
                                if (inputElement1) {
                                inputElement1.value = data.message.interstitial;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement2 = tableRow.querySelector('input[type="text"][name="rewarded_meta"]');
                                if (inputElement2) {
                                inputElement2.value = data.message.rewarded;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement3 = tableRow.querySelector('input[type="text"][name="banner_meta"]');
                                if (inputElement3) {
                                inputElement3.value = data.message.banner;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement4 = tableRow.querySelector('input[type="text"][name="native_meta"]');
                                if (inputElement4) {
                                inputElement4.value = data.message.native;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement5 = tableRow.querySelector('input[type="number"][name="interstitial_meta_count"]');
                                if (inputElement5) {
                                inputElement5.value = data.message.interstitial_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement6 = tableRow.querySelector('input[type="number"][name="rewarded_meta_count"]');
                                if (inputElement6) {
                                inputElement6.value = data.message.rewarded_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                            } else {
                                console.error("Table with ID 'myTable1' not found.");
                            }
                        }
                        if (data.message.adproviderid=='3') {
                            // const resultDiv = document.getElementById("dynamicTableContainer");
                            // resultDiv.innerHTML = data.message.messages;
                            // alert(data.message.id);
                            var tableRow = document.getElementById("myTable2");
                            if (tableRow) {
                                var inputElement1 = tableRow.querySelector('input[type="text"][name="interstitial_unity"]');
                                if (inputElement1) {
                                inputElement1.value = data.message.interstitial;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement2 = tableRow.querySelector('input[type="text"][name="banner_unity"]');
                                if (inputElement2) {
                                inputElement2.value = data.message.banner;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement3 = tableRow.querySelector('select[name="testmode_unity"]');
                                if (inputElement3) {
                                inputElement3.value = data.message.testmode;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement4 = tableRow.querySelector('input[type="number"][name="interstitial_unity_count"]');
                                if (inputElement4) {
                                inputElement4.value = data.message.interstitial_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                            } else {
                                console.error("Table with ID 'myTable1' not found.");
                            }
                        }
                        if (data.message.adproviderid=='4') {
                            // const resultDiv = document.getElementById("dynamicTableContainer");
                            // resultDiv.innerHTML = data.message.messages;
                            // alert(data.message.id);
                            var tableRow = document.getElementById("myTable3");
                            if (tableRow) {
                                var inputElement1 = tableRow.querySelector('input[type="text"][name="interstitial_inmobi"]');
                                if (inputElement1) {
                                inputElement1.value = data.message.interstitial;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement2 = tableRow.querySelector('input[type="text"][name="rewarded_inmobi"]');
                                if (inputElement2) {
                                inputElement2.value = data.message.rewarded;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement3 = tableRow.querySelector('input[type="text"][name="banner_inmobi"]');
                                if (inputElement3) {
                                inputElement3.value = data.message.banner;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement4 = tableRow.querySelector('input[type="number"][name="interstitial_inmobi_count"]');
                                if (inputElement4) {
                                inputElement4.value = data.message.interstitial_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement5 = tableRow.querySelector('input[type="number"][name="rewarded_inmobi_count"]');
                                if (inputElement5) {
                                inputElement5.value = data.message.rewarded_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                            } else {
                                console.error("Table with ID 'myTable1' not found.");
                            }
                        }
                        if (data.message.adproviderid=='5') {
                            // const resultDiv = document.getElementById("dynamicTableContainer");
                            // resultDiv.innerHTML = data.message.messages;
                            // alert(data.message.id);
                            var tableRow = document.getElementById("myTable4");
                            if (tableRow) {
                                var inputElement1 = tableRow.querySelector('input[type="text"][name="interstitial_greedy"]');
                                if (inputElement1) {
                                inputElement1.value = data.message.interstitial;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement2 = tableRow.querySelector('input[type="text"][name="rewarded_greedy"]');
                                if (inputElement2) {
                                inputElement2.value = data.message.rewarded;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement3 = tableRow.querySelector('input[type="text"][name="banner_greedy"]');
                                if (inputElement3) {
                                inputElement3.value = data.message.banner;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement4 = tableRow.querySelector('input[type="number"][name="interstitial_greedy_count"]');
                                if (inputElement4) {
                                inputElement4.value = data.message.interstitial_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                                var inputElement5 = tableRow.querySelector('input[type="number"][name="rewarded_greedy_count"]');
                                if (inputElement5) {
                                inputElement5.value = data.message.rewarded_count;
                                } else {
                                console.log("Input element not found within the table row.");
                                }
                            } else {
                                console.error("Table with ID 'myTable1' not found.");
                            }
                        }
                    })  
            
            if (buttonNumber==1) {
                const popupContainer = document.getElementById('popupContainer1');
                popupContainer.style.display = 'flex';
            } 
            if (buttonNumber==2) {
                const popupContainer = document.getElementById('popupContainer5');
                popupContainer.style.display = 'flex';
            } 
            if (buttonNumber==3) {
                const popupContainer = document.getElementById('popupContainer2');
                popupContainer.style.display = 'flex';
            }  
            if (buttonNumber==4){
                const popupContainer = document.getElementById('popupContainer3');
                popupContainer.style.display = 'flex';
            }
            if (buttonNumber==5){
                const popupContainer = document.getElementById('popupContainer4');
                popupContainer.style.display = 'flex';
            }
        }
        }
        function closePopup(close) {
            if (close==1) {
                const popupContainer = document.getElementById('popupContainer1');
                popupContainer.style.display = 'none';
            } 
            if (close==2) {
                const popupContainer = document.getElementById('popupContainer2');
                popupContainer.style.display = 'none';
            } 
            if (close==3) {
                const popupContainer = document.getElementById('popupContainer3');
                popupContainer.style.display = 'none';
            }  
            if (close==5) {
                const popupContainer = document.getElementById('popupContainer5');
                popupContainer.style.display = 'none';
            }  
            if (close==4) {
                const popupContainer = document.getElementById('popupContainer4');
                popupContainer.style.display = 'none';
            }  
        }
        function savepercentage() {
            var tableid = 'percentagetable' ;
            var table = document.getElementById(tableid);
            var inputElements = table.querySelectorAll('input[type="number"]');
            var values = {};
            inputElements.forEach(function(input) {
                values[input.name] = input.value;
            });
            var admob = document.getElementById('admob');
            var meta = document.getElementById('meta');
            var unity = document.getElementById('unity');
            var inmobi = document.getElementById('inmobi');
            var greedygames = document.getElementById('greedygames');
            admob.value=values['admob'];
            meta.value=values['meta'];
            unity.value=values['unity'];
            inmobi.value=values['inmobi'];
            greedygames.value=values['greedygames'];
         }
        function savevalues(tablenumber) {
            var tableid = 'myTable' + tablenumber;
            var table1 = document.getElementById('myTable1');
            var table2 = document.getElementById('myTable2');
            var table3 = document.getElementById('myTable3');
            var table4 = document.getElementById('myTable4');
            var table5 = document.getElementById('myTable5');

            // admob start
            var inputElements_admob = table1.querySelectorAll('input[type="text"]');
            var values_admob = {};
            inputElements_admob.forEach(function(input) {
                values_admob[input.name] = input.value;
            });
            var countElements_admob = table1.querySelectorAll('input[type="number"]');
            var values_admob_count = {};
            countElements_admob.forEach(function(input) {
                values_admob_count[input.name] = input.value;
            });
            
            // admob ends
            // unity starts
            var inputElements_unity = table2.querySelectorAll('input[type="text"]');
            var values_unity = {};
            inputElements_unity.forEach(function(input) {
                values_unity[input.name] = input.value;
            });
            var countElements_unity = table2.querySelectorAll('input[type="number"]');
            var values_unity_count = {};
            countElements_unity.forEach(function(input) {
                values_unity_count[input.name] = input.value;
            });
            var selectElement = table2.querySelector('select[name="testmode_unity"]');
            values_unity['testmode'] = selectElement.value;
            // unity ends
            // meta starts
            var inputElements_meta = table5.querySelectorAll('input[type="text"]');
            var values_meta = {};
            inputElements_meta.forEach(function(input) {
                values_meta[input.name] = input.value;
            });
            var countElements_meta = table5.querySelectorAll('input[type="number"]');
            var values_meta_count = {};
            countElements_meta.forEach(function(input) {
                values_meta_count[input.name] = input.value;
            });
            // meta ends
            // inmobi starts
            var inputElements_inmobi = table3.querySelectorAll('input[type="text"]');
            var values_inmobi = {};
            inputElements_inmobi.forEach(function(input) {
                values_inmobi[input.name] = input.value;
            });
            var countElements_inmobi = table3.querySelectorAll('input[type="number"]');
            var values_inmobi_count = {};
            countElements_inmobi.forEach(function(input) {
                values_inmobi_count[input.name] = input.value;
            });
            
            // inmobi ends
            // greedy starts
            var inputElements_greedy = table4.querySelectorAll('input[type="text"]');
            var values_greedy = {};
            inputElements_greedy.forEach(function(input) {
                values_greedy[input.name] = input.value;
            });
            var countElements_greedy = table4.querySelectorAll('input[type="number"]');
            var values_greedy_count = {};
            countElements_greedy.forEach(function(input) {
                values_greedy_count[input.name] = input.value;
            });
            
            // greedy ends
            // admob start
            var interstitial_admob = document.getElementById('interstitial_admob');
            var rewarded_admob = document.getElementById('rewarded_admob');
            var banner_admob = document.getElementById('banner_admob');
            var native_admob = document.getElementById('native_admob');
            var appopen_admob = document.getElementById('appopen_admob');
            var testmode_admob = document.getElementById('testmode_admob');
            interstitial_admob.value=values_admob['interstitial_admob'];
            rewarded_admob.value=values_admob['rewarded_admob'];
            banner_admob.value=values_admob['banner_admob'];
            native_admob.value=values_admob['native_admob'];
            appopen_admob.value=values_admob['appopen_admob'];
            testmode_admob.value=values_admob['testmode_admob'];
            var interstitial_admob_count = document.getElementById('interstitial_admob_count');
            var rewarded_admob_count = document.getElementById('rewarded_admob_count');
            var appopen_admob_count = document.getElementById('appopen_admob_count');
            interstitial_admob_count.value=values_admob_count['interstitial_admob_count'];
            rewarded_admob_count.value=values_admob_count['rewarded_admob_count'];
            appopen_admob_count.value=values_admob_count['appopen_admob_count'];
            // admob end
            // meta start
            var interstitial_meta = document.getElementById('interstitial_meta');
            var rewarded_meta = document.getElementById('rewarded_meta');
            var banner_meta = document.getElementById('banner_meta');
            var native_meta = document.getElementById('native_meta');
            var appopen_meta = document.getElementById('appopen_meta');
            var testmode_meta = document.getElementById('testmode_meta');
            interstitial_meta.value=values_meta['interstitial_meta'];
            rewarded_meta.value=values_meta['rewarded_meta'];
            banner_meta.value=values_meta['banner_meta'];
            native_meta.value=values_meta['native_meta'];
            appopen_meta.value=values_meta['appopen_meta'];
            testmode_meta.value=values_meta['testmode_meta'];
            var interstitial_meta_count = document.getElementById('interstitial_meta_count');
            var rewarded_meta_count = document.getElementById('rewarded_meta_count');
            var appopen_meta_count = document.getElementById('appopen_meta_count');
            interstitial_meta_count.value=values_meta_count['interstitial_meta_count'];
            rewarded_meta_count.value=values_meta_count['rewarded_meta_count'];
            appopen_meta_count.value=values_meta_count['appopen_meta_count'];
            // meta ends
            // unity start
            var interstitial_unity = document.getElementById('interstitial_unity');
            var rewarded_unity = document.getElementById('rewarded_unity');
            var banner_unity = document.getElementById('banner_unity');
            var native_unity = document.getElementById('native_unity');
            var appopen_unity = document.getElementById('appopen_unity');
            var testmode_unity = document.getElementById('testmode_unity');
            interstitial_unity.value=values_unity['interstitial_unity'];
            rewarded_unity.value=values_unity['rewarded_unity'];
            banner_unity.value=values_unity['banner_unity'];
            native_unity.value=values_unity['native_unity'];
            appopen_unity.value=values_unity['appopen_unity'];
            testmode_unity.value=values_unity['testmode'];
            var interstitial_unity_count = document.getElementById('interstitial_unity_count');
            var rewarded_unity_count = document.getElementById('rewarded_unity_count');
            var appopen_unity_count = document.getElementById('appopen_unity_count');
            interstitial_unity_count.value=values_unity_count['interstitial_unity_count'];
            rewarded_unity_count.value=values_unity_count['rewarded_unity_count'];
            appopen_unity_count.value=values_unity_count['appopen_unity_count'];
            // unity ends
            // inmobi start
            var interstitial_inmobi = document.getElementById('interstitial_inmobi');
            var rewarded_inmobi = document.getElementById('rewarded_inmobi');
            var banner_inmobi = document.getElementById('banner_inmobi');
            var native_inmobi = document.getElementById('native_inmobi');
            var appopen_inmobi = document.getElementById('appopen_inmobi');
            var testmode_inmobi = document.getElementById('testmode_inmobi');
            interstitial_inmobi.value=values_inmobi['interstitial_inmobi'];
            rewarded_inmobi.value=values_inmobi['rewarded_inmobi'];
            banner_inmobi.value=values_inmobi['banner_inmobi'];
            native_inmobi.value=values_inmobi['native_inmobi'];
            appopen_inmobi.value=values_inmobi['appopen_inmobi'];
            testmode_inmobi.value=values_inmobi['testmode_inmobi'];
            var interstitial_inmobi_count = document.getElementById('interstitial_inmobi_count');
            var rewarded_inmobi_count = document.getElementById('rewarded_inmobi_count');
            var appopen_inmobi_count = document.getElementById('appopen_inmobi_count');
            interstitial_inmobi_count.value=values_inmobi_count['interstitial_inmobi_count'];
            rewarded_inmobi_count.value=values_inmobi_count['rewarded_inmobi_count'];
            appopen_inmobi_count.value=values_inmobi_count['appopen_inmobi_count'];
            // inmobi ends
            // greedy start
            var interstitial_greedy = document.getElementById('interstitial_greedy');
            var rewarded_greedy = document.getElementById('rewarded_greedy');
            var banner_greedy = document.getElementById('banner_greedy');
            var native_greedy = document.getElementById('native_greedy');
            var appopen_greedy = document.getElementById('appopen_greedy');
            var testmode_greedy = document.getElementById('testmode_greedy');
            interstitial_greedy.value=values_greedy['interstitial_greedy'];
            rewarded_greedy.value=values_greedy['rewarded_greedy'];
            banner_greedy.value=values_greedy['banner_greedy'];
            native_greedy.value=values_greedy['native_greedy'];
            appopen_greedy.value=values_greedy['appopen_greedy'];
            testmode_greedy.value=values_greedy['testmode_greedy'];
            var interstitial_greedy_count = document.getElementById('interstitial_greedy_count');
            var rewarded_greedy_count = document.getElementById('rewarded_greedy_count');
            var appopen_greedy_count = document.getElementById('appopen_greedy_count');
            interstitial_greedy_count.value=values_greedy_count['interstitial_greedy_count'];
            rewarded_greedy_count.value=values_greedy_count['rewarded_greedy_count'];
            appopen_greedy_count.value=values_greedy_count['appopen_greedy_count'];
            // greedy ends
            if (tablenumber==1) {
                const popupContainer = document.getElementById('popupContainer1');
                popupContainer.style.display = 'none';
                alert('Ad Mod keys saved!!');
            } 
            if (tablenumber==2) {
                const popupContainer = document.getElementById('popupContainer1');
                popupContainer.style.display = 'none';
                alert('Unity keys saved!!');
            } 
            if (tablenumber==3) {
                const popupContainer = document.getElementById('popupContainer2');
                popupContainer.style.display = 'none';
                alert('Inmobi keys saved!!');
            }  
            if (tablenumber==4){
                const popupContainer = document.getElementById('popupContainer3');
                popupContainer.style.display = 'none';
                alert('greedy keys saved!!');
            }
            if (tablenumber==5){
                const popupContainer = document.getElementById('popupContainer3');
                popupContainer.style.display = 'none';
                alert('Meta keys saved!!');
            }
            
    }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        $("#percentagetable .inputField").on("input", function() {
            var sum = 0;
            $(".inputField").each(function() {
                var value = parseFloat($(this).val()) || 0;
                sum += value;
            });
            var validationMessage = $("#validationMessage");
            var submitButton = $("#submitButton");
            if (sum < 100) {
                validationMessage.text("Sum is less than 100% !").css("color", "red");
                submitButton.prop("disabled", true);
            } else if (sum > 100) {
                validationMessage.text("Sum is greater than 100% !").css("color", "red");
                submitButton.prop("disabled", true);
            } else {
                validationMessage.text("Sum is equal to 100% !").css("color", "green");
                submitButton.prop("disabled", false);
            }
        });
    });
    </script>
</body>
</html>
@endsection
