
@extends('new_layout')
@section('container')
<style>
    .modal-backdrop.show {
    opacity: .5;
    display: none;
    z-index: 999;
    
}
.container {
    position: relative;
    width: 100%;
    max-width: 100%;
}
 .bttn {
    display: flex;
    justify-content: space-evenly;
    gap: 20px;
    
}
.btnwidth{
       width: -webkit-fill-available;
       background-color:orange;
}

</style>
<div class="container">
    <div class="container">
    <div class="main-content">
        <div class="section">
            <h2>Choose your app</h2>
            <div class="split-section">
                <div class="section-part">
                    <select class="form-control version-dropdown" name="appname" id="appname">
                        <option value="other">--Please select your app--</option>
                        @foreach($appname as $app)
                            <option value="{{$app['id']}}">{{$app['name']}}</option>
                        @endforeach
                    </select>
                        <div id="selectversion">
                            <div class="form-group">
                                <label for="yourDropdownId">Select Version:</label>
                                <select id="yourDropdownId" name="yourDropdownId" class="form-control">
                                      <option value="other" selected>--Please select your app version--</option>
                                </select>
                            </div>
                        </div>
                </div>
                <div class="table-responsive" id="dynamicTableContainer">
                    <!-- Add Bootstrap classes as needed for your dynamic table -->
                </div>
            </div>
        </div>
    </div>
      <div id="modals">
          <h2>Choose your Ad provider</h2>
      <div id="adbuttons" class="mt-5">
          
        <div class="d-flex justify-content-center bttn">
            
            <button type="button" id="admob" data-toggle="modal" data-target="#admobmodal"  onclick="getadmob_data()" class="btn btn-warning mr-2 col-md btnwidth">Ad Mob</button>
            <button type="button" id="meta" data-toggle="modal" data-target="#metamodal" onclick="getmeta_data()" class="btn btn-warning mr-2 col-md btnwidth">Meta</button>
            <button type="button" id="unity" data-toggle="modal" data-target="#unitymodal"  onclick="getunity_data()" class="btn btn-warning mr-2 col-md btnwidth">Unity</button>
            <button type="button" id="Inmobi" data-toggle="modal" data-target="#Inmobimodal" onclick="getinmobi_data()" class="btn btn-warning mr-2 col-md btnwidth">InMobi</button>
            <button type="button" id="Greedygames" data-toggle="modal" data-target="#greed_gamesmodal" onclick="getgreedy_game_data()" class="btn btn-warning mr-2 col-md btnwidth">Greedy Games</button>
            <!-- Add more buttons as needed -->
        </div>
    </div>
             <!--  admob first Modal  -->
        <div class="modal fade" id="admobmodal" role="dialog">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Edit Data</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editadmob">
                    <!-- Interstitial Ad Section -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="interstitialkeys">Interstitial Ad</label>
                                <input type="text" class="form-control" value="ca-app-pub-3940256099942544/1033173712" id="interstitialkeys" name="interstitialkeys" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="interstitialcount">Count</label>
                                <input type="text" class="form-control" id="interstitialcount" value="1" name="interstitialcount" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="interstitialaction">Action</label>
                                <select class="form-control" id="interstitialaction" name="interstitialaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                    </div>
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="rewardedkeys">Rewarded  ad</label>
                              <input type="text" class="form-control" id="rewardedkeys" value="ca-app-pub-3940256099942544/5224354917" name="rewardedkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <label for="rewardedcount">Count</label>
                              <input type="text" class="form-control" id="rewardedcount"  value="1" name="rewardedcount" required>
                       </div>
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="rewardedaction">Action</label>
                               <select class="form-control" id="rewardedaction" name="rewardedaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="bannerkeys">Banner ad</label>
                              <input type="text" class="form-control" id="bannerkeys" value="ca-app-pub-3940256099942544/6300978111" name="bannerkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <!--<div class="form-group">-->
                       <!--       <label for="bannercount">Count</label>-->
                       <!--       <input type="text" class="form-control" id="bannercount" value="" name="bannercount" required>-->
                       <!--</div>-->
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="banneraction">Action</label>
                                <select class="form-control" id="banneraction" name="banneraction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="nativekeys">Native ad</label>
                              <input type="text" class="form-control" id="nativekeys" value="ca-app-pub-3940256099942544/2247696110" name="nativekeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <!--<div class="form-grou">-->
                       <!--       <label for="nativecount">Count</label>-->
                       <!--       <input type="text" class="form-control" id="nativecount" name="nativecount" required>-->
                       <!--</div>-->
                    </div>   
                    <div class="col-md-4">
                           <div class="form-group ">
                              <label for="nativeaction">Action</label>
                                <select class="form-control" id="nativeaction" name="nativeaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                           </div>
                    </div>   
              </div>
              <!--//ca-app-pub-3940256099942544/3419835294-->
              <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="openadkeys">App open ad</label>
                              <input type="text" class="form-control" id="openadkeys" value="ca-app-pub-3940256099942544/9257395921" name="openadkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <label for="openadcount">Count</label>
                              <input type="text" class="form-control" id="openadcount" value="1" name="openadcount" required>
                       </div>
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="openadaction">Action</label>
                              <select class="form-control" id="openadaction" name="openadaction" required>
                                   <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
              
                @csrf
                <!--<button type="button" class="btn btn-primary" onclick="updateData()" id="update" name="update">Update</button>-->
                <input type="hidden" name="admob_id" id="admob_id">
              </form>
            </div>
         <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="update_admob_Data()">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--admob modal end-->
    <!--meta modal start-->
        <div class="modal fade" id="metamodal" role="dialog">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Meta Data</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editmeta">
            
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="metainterstitialkeys">Interstitial Ad</label>
                                <input type="text" class="form-control" id="metainterstitialkeys" value="IMG_16_9_APP_INSTALL" name="metainterstitialkeys" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="metainterstitialcount">Count</label>
                                <input type="text" class="form-control" id="metainterstitialcount" value="1" name="metainterstitialcount" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="metainterstitialaction">Action</label>
                               <select class="form-control" id="metainterstitialaction" name="metainterstitialaction" required>
                                   <option value="1" selected>Enable/Disable</option>
                                     <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                    </div>
              
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="metarewardedkeys">Rewarded  ad</label>
                              <input type="text" class="form-control" id="metarewardedkeys" value="VID_HD_9_16_39S_APP_INSTALL" name="metarewardedkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <label for="metarewardedcount">Count</label>
                              <input type="text" class="form-control" id="metarewardedcount" value="1" name="metarewardedcount" required>
                       </div>
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="metarewardedaction">Action</label>
                               <select class="form-control" id="metarewardedaction" name="metarewardedaction" required>
                                   <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="metabannerkeys">Banner ad</label>
                              <input type="text" class="form-control" id="metabannerkeys" value="IMG_16_9_APP_INSTALL"  name="metabannerkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <!--<label for="metabannercount">Count</label>-->
                              <!--<input type="text" class="form-control" id="metabannercount" name="metabannercount" required>-->
                       </div>
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="metabanneraction">Action</label>
                                <select class="form-control" id="metabanneraction" name="metabanneraction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                     <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="metanativekeys">Native ad</label>
                              <input type="text" class="form-control" id="metanativekeys" value="IMG_16_9_APP_INSTALL" name="metanativekeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-grou">
                              <!--<label for="metanativecount">Count</label>-->
                              <!--<input type="text" class="form-control" id="metanativecount" name="metanativecount" required>-->
                       </div>
                    </div>   
                    <div class="col-md-4">
                           <div class="form-group ">
                              <label for="metanativeaction">Action</label>
                                <select class="form-control" id="metanativeaction" name="metanativeaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                     <option value="1">Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                           </div>
                    </div>   
              </div>
                @csrf
                <!--<button type="button" class="btn btn-primary" onclick="updateData()" id="update" name="update">Update</button>-->
                <input type="hidden" name="meta_id" id="meta_id">
              </form>
            </div>
         <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="update_meta_Data()">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--meta modal end-->
    <!--unity modal start-->
        <div class="modal fade" id="unitymodal" role="dialog">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> Unity Data</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editunity">
                    <!-- Interstitial Ad Section -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="unityinterstitialkeys">Interstitial Ad</label>
                                <input type="text" class="form-control" id="unityinterstitialkeys" value="Test_key" name="unityinterstitialkeys" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="unitynterstitialcount">Count</label>
                                <input type="text" class="form-control" id="unitynterstitialcount" value="1" name="unitynterstitialcount" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="unityinterstitialaction">Action</label>
                               <select class="form-control" id="unityinterstitialaction" name="unityinterstitialaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                    </div>
              
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="unitybannerkeys">Banner ad</label>
                              <input type="text" class="form-control" id="unitybannerkeys" value="Test_key" name="unitybannerkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <!--<label for="unitybannercount">Count</label>-->
                              <!--<input type="text" class="form-control" id="unitybannercount" name="unitybannercount" required>-->
                       </div>
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="unitybanneraction">Action</label>
                                <select class="form-control" id="unitybanneraction" name="unitybanneraction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="unitytestmodekeys">Test Mode</label>
                              <select class="form-control" id="unitytestmodekeys"  name="unitytestmodekeys" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-grou">
                              <!--<label for="unitytestmodecount">Count</label>-->
                              <!--<input type="text" class="form-control" id="unitytestmodecount" name="unitytestmodecount" required>-->
                       </div>
                    </div>   
                    <div class="col-md-4">
                           <div class="form-group ">
                              <label for="unitytestmodeaction">Action</label>
                                <select class="form-control" id="unitytestmodeaction" name="unitytestmodeaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                           </div>
                    </div>   
              </div>
                @csrf
                <!--<button type="button" class="btn btn-primary" onclick="updateData()" id="update" name="update">Update</button>-->
                <input type="hidden" name="unity_id" id="unity_id">
              </form>
            </div>
         <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="update_unity_Data()">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--unity modal end-->
     <!--Inmobi modal start-->
      <div class="modal fade" id="Inmobimodal" role="dialog">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">InMobi Data</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editinmobi">
                    <!-- Interstitial Ad Section -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="inmobiinterstitialkeys">Interstitial Ad</label>
                                <input type="text" class="form-control" id="inmobiinterstitialkeys"  value="Test_key" name="inmobiinterstitialkeys" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="inmobiinterstitialcount">Count</label>
                                <input type="text" class="form-control" id="inmobiinterstitialcount" value="1" name="metainterstitialcount" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="inmobiinterstitialaction">Action</label>
                               <select class="form-control" id="inmobiinterstitialaction" name="inmobiinterstitialaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="inmobirewardedkeys">Rewarded  ad</label>
                              <input type="text" class="form-control" id="inmobirewardedkeys" value="Test_key" name="inmobirewardedkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <label for="inmobirewardedcount">Count</label>
                              <input type="text" class="form-control" id="inmobirewardedcount" value="1"  name="inmobirewardedcount" required>
                       </div>
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="inmobirewardedaction">Action</label>
                               <select class="form-control" id="inmobirewardedaction" name="inmobirewardedaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="inmobibannerkeys">Banner ad</label>
                              <input type="text" class="form-control" id="inmobibannerkeys" value="Test_key"  name="inmobibannerkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <!--<label for="inmobibannercount">Count</label>-->
                              <!--<input type="text" class="form-control" id="inmobibannercount" name="inmobibannercount" required>-->
                       </div>
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="inmobibanneraction">Action</label>
                                 <select class="form-control" id="inmobibanneraction" name="inmobibanneraction" required>
                                     <option value="1" selected>Enable/Disable</option>
                                     <option value="1" >Enable</option>
                                     <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
              
                @csrf
                <!--<button type="button" class="btn btn-primary" onclick="updateData()" id="update" name="update">Update</button>-->
                <input type="hidden" name="inmobi_id" id="inmobi_id">
              </form>
            </div>
         <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="update_inmobi_Data()">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
     <!--Inmbi modal end-->
     <!--Greedy Games start-->
         <div class="modal fade" id="greed_gamesmodal" role="dialog">
        <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">Greedy Games Data</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="editgreedy">
                    <!-- Interstitial Ad Section -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="greedyinterstitialkeys">Interstitial Ad</label>
                                <input type="text" class="form-control" id="greedyinterstitialkeys" value="Test_key" name="greedyinterstitialkeys" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="greedyinterstitialcount">Count</label>
                                <input type="text" class="form-control" id="greedyinterstitialcount" value="1" name="greedyinterstitialcount" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="greedyinterstitialaction">Action</label>
                               <select class="form-control" id="greedyinterstitialaction" name="greedyinterstitialaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                            </div>
                        </div>
                    </div>
               <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="greedyrewardedkeys">Rewarded  ad</label>
                              <input type="text" class="form-control" id="greedyrewardedkeys" value="Test_key" name="greedyrewardedkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <label for="greedyrewardedcount">Count</label>
                              <input type="text" class="form-control" id="greedyrewardedcount" value="1" name="greedyrewardedcount" required>
                       </div>
                    </div>   
                     <div class="col-md-4">
                       <div class="form-group">
                              <label for="greedyrewardedaction">Action</label>
                               <select class="form-control" id="greedyrewardedaction" name="greedyrewardedaction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                       </div>
                    </div>   
              </div>
                <div class="row">
                   <div class="col-md-6">
                        <div class="form-group">
                              <label for="greedybannerkeys">Banner ad</label>
                              <input type="text" class="form-control" id="greedybannerkeys" value="Test_key" name="greedybannerkeys" required>
                        </div>
                   </div>
                   <div class="col-md-2">
                       <div class="form-group">
                              <!--<label for="greedybannercount">Count</label>-->
                              <!--<input type="text" class="form-control" id="greedybannercount"  name="greedybannercount" required>-->
                       </div>
                    </div>   
                    <div class="col-md-4">
                        <div class="form-group">
                                <label for="greedybanneraction">Action</label>
                                <!--<input type="text" class="form-control" id="greedybanneraction" name="greedybanneraction" required>-->
                                <select class="form-control" id="greedybanneraction" name="greedybanneraction" required>
                                    <option value="1" selected>Enable/Disable</option>
                                    <option value="1" >Enable</option>
                                    <option value="0">Disable</option>
                                </select>
                        </div>
                    </div>   
                </div>
                @csrf
                <!--<button type="button" class="btn btn-primary" onclick="updateData()" id="update" name="update">Update</button>-->
                <input type="hidden" name="greedy_id" id="greedy_id">
              </form>
            </div>
         <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" onclick="update_greedy_Data()">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
     <!--Greedy Games end-->
</div>
           
     <div class="section">
        <h2 class="mb-3 mt-3">Ad Types and their percentage</h2>   
        <form id="savepercentage">
      <p id="mssg"></p>
    <table class="table" id='percentagetable'>
        <thead class="table-dark">
            <tr>
                <th>Ad provider types</th>
                <th>Percentage(%)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>AdMob ad</td>
                <td><input type="number" id="add_mob_perc" class="form-control" name="add_mob_perc" placeholder="Enter percentage"></td>
                <input type="hidden" id="add_mob_perc_id" value="1"  name="add_mob_perc_id">
            </tr>
            <tr>
                <td>Meta ad</td>
                <td><input type="number" id="meta_perc" class="form-control" name="meta_perc" placeholder="Enter percentage"></td>
                 <input type="hidden" id="meta_perc_id" value="2"  name="meta_perc_id">
            </tr>
            <tr>
                <td>Unity ad</td>
                <td><input type="number" id="unity_perc" class="form-control" name="unity_perc" placeholder="Enter percentage"></td>
                    <input type="hidden" id="unity_perc_id" value="3"  name="unity_perc_id">
            </tr>
            <tr>
                <td>InMobi ad</td>
                <td><input type="number" id="inmobi_perc" class="form-control" name="inmobi_perc" placeholder="Enter percentage"></td>
                 <input type="hidden" id="inmobi_perc_id" value="4"  name="inmobi_perc_id">
            </tr>
            <tr>
                <td>Greedy Games ad</td>
                <td><input type="number" id="greedygames_perc" class="form-control" name="greedygames_perc" placeholder="Enter percentage"></td>
                    <input type="hidden" id="greedygames_perc_id" value="5"  name="greedygames_perc_id">
            </tr>
        </tbody>
    </table>
    <div id="validationMessage"></div>
    <button type="button" class="btn btn-primary" id="submitButton" name="Save" onclick="savepercentage()">Save</button>
         @csrf
        </form>

    </div>
   
     </div>
</div>

<script>
$(document).ready(function () {
    $("#selectversion").hide();
    $("#submitButton").hide();
    $("#modals").hide();
    $("#error_msg").hide();
    $("#success_msg").show();
    $("#appname").change(function () {
        var selectedValue = $(this).val();
        $.ajax({
            url: "{{ route('apppversion_id') }}",
            type: "GET",
            data: {
                selectedValue: selectedValue,
            },
            success: function (data) {
                // alert(data);
                // console.log(data.versionData);
                var dropdown = $("#yourDropdownId");
                var responseData = data.versionData;
                var dropdown = $("#yourDropdownId");
                dropdown.empty();
                dropdown.append($('<option></option>').attr('value',"select your version").text("select your version"));
                responseData.forEach(function (item) {
                var version = item.version;
                var versionId = item.version_id;
                dropdown.append($('<option></option>').attr('value', versionId).text(version));
            });
                $("#selectversion").show();
                $("#modals").show();
            },
            error: function (err) {
                alert("Error fetching data");
                location.reload();
            },
        });
        $("#yourDropdownId").change(function () {
            $("#modals").show();
            var appversion = $(this).val();
        });
    });
});
  function getadmob_data() {
      var appversionid = $("#yourDropdownId").val();
       var appnameid = $("#appname").val();
         $.ajax({
            url: "{{ route('getadmobdata') }}",
            type: "GET",
            data: {
                appversionid: appversionid,
                appnameid:appnameid
            },
            success: function (data) {
                 var user = JSON.parse(data);
                $('#admob_id').val(user.id);
                $('#interstitialkeys').val(user.interstitial);
                // $('#interstitialaction').val(user.interstitial);
                $('#interstitialcount').val(user.interstitial_count);
                $('#rewardedkeys').val(user.rewarded);
                $('#rewardedcount').val(user.rewarded_count);
                $('#bannerkeys').val(user.banner);
                $('#bannercount').val(user.id);
                $('#nativekeys').val(user.native);
                $('#nativecount').val();
                $('#openadkeys').val(user.appopen);
                $('#openadcount').val(user.appopen_count);
                $('#admobmodal').modal("show");
                //   var interstitialkeys = $("#rewardedkeys").val();
                //   alert(interstitialkeys);
                   
              
            },
            error: function (err) {
                alert("Error fetching data");
                location.reload();
            }
        });
    }
    
    function getmeta_data(){
        
       var appversionid = $("#yourDropdownId").val();
       var appnameid = $("#appname").val();
         $.ajax({
            url: "{{ route('getmeta_data') }}",
            type: "GET",
            data: {
                appversionid: appversionid,
                appnameid:appnameid
            },
            success: function (data) {
            //   console.log(data);
                 var user = JSON.parse(data);
                $('#meta_id').val(user.id);
                $('#metainterstitialkeys').val(user.interstitial);
                $('#metainterstitialkeys').val(user.interstitial);
                $('#metainterstitialcount').val(user.interstitial_count);
                $('#metarewardedkeys').val(user.rewarded);
                $('#metarewardedcount').val(user.rewarded_count);
                $('#metabannerkeys').val(user.banner);
                $('#metabannercount').val(user.id);
                $('#metanativekeys').val(user.native);
                $('#metanativecount').val();
                $('#metaopenadkeys').val(user.appopen);
                $('#metaopenadcount').val(user.appopen_count);
                $('#metamodal').modal("show");
            },
            error: function (err) {
                alert("Error fetching data");
                location.reload();
            }
        });
    }
    
    function getunity_data(){
         
        var appversionid = $("#yourDropdownId").val();
        var appnameid = $("#appname").val();
  
         $.ajax({
            url: "{{ route('getunity_data') }}",
            type: "GET",
            data: {
                appversionid: appversionid,
                appnameid:appnameid
            },
            success: function (data) {
            //   console.log(data);
                 var user = JSON.parse(data);
                $('#unity_id').val(user.id);
                $('#unityinterstitialkeys').val(user.interstitial);
                $('#unitymetainterstitialkeys').val(user.interstitial);
                $('#unityinterstitialcount').val(user.interstitial_count);
                $('#unityrewardedkeys').val(user.rewarded);
                $('#unityrewardedcount').val(user.rewarded_count);
                $('#unitybannerkeys').val(user.banner);
                $('#unitybannercount').val(user.id);
                $('#unitynativekeys').val(user.native);
                $('#unitynativecount').val();
                $('#unityopenadkeys').val(user.appopen);
                $('#unityopenadcount').val(user.appopen_count);
                $('#unitymodal').modal("show");
            },
            error: function (err) {
                alert("Error fetching data");
                location.reload();
            }
        });
    }
   function getinmobi_data() {
        var appversionid = $("#yourDropdownId").val();
        var appnameid = $("#appname").val();

    $.ajax({
        url: "{{ route('getinmobi_data') }}",
        type: "GET",
        data: {
            appversionid: appversionid,
            appnameid: appnameid
        },
        success: function (data) {
            // console.log(data);
            try {
                var user = JSON.parse(data);
                $('#inmobi_id').val(user.id);
                $('#inmobiinterstitialkeys').val(user.interstitial); 
                $('#inmobimetainterstitialkeys').val(user.interstitial);
                $('#inmobiinterstitialcount').val(user.interstitial_count);
                $('#inmobirewardedkeys').val(user.rewarded);
                $('#inmobirewardedcount').val(user.rewarded_count);
                $('#inmobibannerkeys').val(user.banner);
                $('#inmobibannercount').val(user.id);
                $('#inmobinativekeys').val(user.native);
                $('#inmobinativecount').val(user.some_value); // Replace with the correct property
                $('#inmobiopenadkeys').val(user.appopen);
                $('#inmobiopenadcount').val(user.appopen_count);

                $('#nmobimodal').modal("show");
            } catch (error) {
                console.error("Error parsing JSON:", error);
                alert("Error parsing data");
            }
        },
        error: function (err) {
            console.error("Error fetching data:", err);
            alert("Error fetching data");
            location.reload();
        }
    });
}

function getgreedy_game_data(){
    var appversionid = $("#yourDropdownId").val();
    var appnameid = $("#appname").val();

    $.ajax({
        url: "{{ route('getgreedy_game_data') }}",
        type: "GET",
        data: {
            appversionid: appversionid,
            appnameid: appnameid
        },
        success: function (data) {
            // console.log(data);
            try {
                var user = JSON.parse(data); greedy_id
                $('#greedyinterstitialkeys').val(user.interstitial);
                $('#greedy_id').val(user.id);
                $('#greedyinterstitialcount').val(user.interstitial_count);
                $('#greedyrewardedkeys').val(user.rewarded);
                $('#greedyrewardedcount').val(user.rewarded_count);
                $('#greedybannerkeys').val(user.banner);
                $('#greedybannercount').val(user.id);
                $('#greedynativekeys').val(user.native);
                $('#greedynativecount').val(user.some_value);
                $('#greedyopenadkeys').val(user.appopen);
                $('#greedyopenadcount').val(user.appopen_count);
                $('#greed_gamesmodal').modal("show");
            } catch (error) {
                console.error("Error parsing JSON:", error);
                alert("Error parsing data");
                location.reload();
            }
        },
        error: function (err) {
            console.error("Error fetching data:", err);
            alert("Error fetching data");
            location.reload();
        }
    });
}
// percent
 $('#percentagetable input[type="number"]').on('input', function() {
      $("#submitButton").hide();
        var total = 0;
        $('#percentagetable input[type="number"]').each(function() {
            var value = parseInt($(this).val()) || 0;
            total += value;
        });
            if (total == 100)
            {
                   $("#submitButton").show();
                   $("#mssg").html("<b>Total percentage is equal to 100</b>!").css("color", "green");
                   var appversionid = $("#yourDropdownId").val();
                   var appnameid = $("#appname").val();
                  
             }
             else{
                   $("#submitButton").hide();
                  $("#mssg").html("<b>Total percentage is not equal to 100</b>!").css("color", "red");
                 
                 
             }
            // if (total > 100)
            //  $("#submitButton").hide();
            // {
            //     // alert('Total percentage cannot exceed 100.');
            // }
    });
    // update 
    function update_admob_Data() {
        var appversionid = $("#yourDropdownId").val();
        var appnameid = $("#appname").val();
        var data = $("#editadmob")[0];
        var form_data = new FormData(data);
        form_data.append('appversionid', appversionid);
        form_data.append('appnameid', appnameid);
        $.ajax({
            type: "POST",
            url: "{{ route('update_admob_Data') }}",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function (result) {
                alert(result);
                location.reload();
                // console.log(result);
            },
            error: function (err) {
                alert("Error updating record");
                location.reload();
            }
        });
    }
    function update_meta_Data() {
        var appversionid = $("#yourDropdownId").val();
        var appnameid = $("#appname").val();
        var data = $("#editmeta")[0];
        var form_data = new FormData(data);
        form_data.append('appversionid', appversionid);
        form_data.append('appnameid', appnameid);
        $.ajax({
            type: "POST",
            url: "{{ route('update_meta_Data') }}",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function (result) {
                alert(result);
                location.reload();
                // console.log(result);
            },
            error: function (err) {
                alert("Error updating record");
                location.reload();
            }
        });
    }
     function update_unity_Data(){
        var appversionid = $("#yourDropdownId").val();
        var appnameid = $("#appname").val();
        var data = $("#editunity")[0];
        var form_data = new FormData(data);
        form_data.append('appversionid', appversionid);
        form_data.append('appnameid', appnameid);
        $.ajax({
            type: "POST",
            url: "{{ route('update_unity_Data') }}",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function (result) {
                alert(result);
                location.reload();
                // console.log(result);
            },
            error: function (err) {
                alert("Error updating record");
                location.reload();
            }
        });
        
    }
    
    function update_inmobi_Data(){
        var appversionid = $("#yourDropdownId").val();
        var appnameid = $("#appname").val();
        var data = $("#editinmobi")[0];
        var form_data = new FormData(data);
         form_data.append('appversionid', appversionid);
        form_data.append('appnameid', appnameid);
        $.ajax({
            type: "POST",
            url: "{{ route('update_inmobi_Data') }}",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function (result) {
                alert(result);
                // console.log(result);
                location.reload();
            },
            error: function (err) {
                alert("Error updating record");
                location.reload();
            }
        });
        
        
    }
      function update_greedy_Data(){
          var appversionid = $("#yourDropdownId").val();
          var appnameid = $("#appname").val();
          var data = $("#editgreedy")[0];
          var form_data = new FormData(data);
         form_data.append('appversionid', appversionid);
        form_data.append('appnameid', appnameid);
        $.ajax({
            type: "POST",
            url: "{{ route('update_greedy_Data') }}",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function (result) {
                alert(result);
                // console.log(result);
                location.reload();
            },
            error: function (err) {
                alert("Error updating record");
                location.reload();
                
            }
        });
    }
    
    function savepercentage(){

       var appversionid = $("#yourDropdownId").val();
       var appnameid = $("#appname").val();
     
        var data = $("#savepercentage")[0];
        var form_data = new FormData(data);
         form_data.append('appversionid', appversionid);
        form_data.append('appnameid', appnameid);
        $.ajax({
            type: "POST",
            url: "{{ route('savepercentage') }}",
            data: form_data,
            cache: false,
            contentType: false,
            processData: false,
            success: function (result) {
                alert(result);
                location.reload();
                
                // console.log(result);
            },
            error: function (err) {
                alert("Please Choose your App first");
                location.reload();
            }
        });
        
    }
    
</script>
@endsection
