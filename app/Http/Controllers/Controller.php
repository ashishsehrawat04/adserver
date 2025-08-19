<?php
namespace App\Http\Controllers;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\DB;
use App\Models\app_register;
use App\Models\ad_detail;
use App\Models\ad_provider;
use App\Models\app_version;
use App\Models\ad_type_key;
use App\Models\app_token;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use App\Notifications\FcmNotification;
use Illuminate\Support\Facades\Notification;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;
    public function manage_login(Request $request)
    {
       $username = $request->post('username');
       $password = $request->post('password');
       if ($username=="development@cvinfotech.com"&&$password=="sD#(!)123AsDs"){
             $request->session()->put('ADMIN_LOGIN',True);
        return redirect('/dashboard');
       }else{
        $request->session()->flash('alert','Invalid Credentials!');
        return redirect('/');
       }
    }
    public function appregister(Request $request)
    {
            $request->validate([
                'appname' => 'required',
                'packagename' =>'required',
                'cms_token' => 'required',
                'server_key' =>'required',
                'version' =>'required',
                'operating_system' => 'required'
            ]);
            
       $appname = $request->post('appname');
       $packagename = $request->post('packagename');
       $version = $request->post('version');
       $cms_token = $request->post('cms_token');
       $server_key = $request->post('server_key');
       $operating_system = $request->post('operating_system');
    

       if (app_register::where('cms_token', $cms_token)->exists()) {
        $msg="CMS must be unique";
        $request->session()->flash('message',$msg);
        return redirect('/dashboard');
       } else  if (app_register::where('package', $packagename)->exists()) {
        $msg="Package must be unique";
        $request->session()->flash('message',$msg);
        return redirect('/dashboard');
       } else {
        $model=new app_register();
        $model->name = $appname;
        $model->package = $packagename;
        $model->cms_token = $cms_token;
        $model->server_key = $server_key;
        $model->operating_system =$operating_system;
        $model->save();
        $version_of_app=new app_version();
        $version_of_app->appid = $model->id;
        $version_of_app->version = $version;
        $version_of_app->save();
        $msg="Your App registers successfully.";
        $request->session()->flash('message',$msg);
        return redirect('/dashboard');
       }
    }
    public function dashboard()
    {
        $tags['pagedata'] = app_register::all();
      
        return view('dashboard',$tags);
    }
    public function test()
    {
        return view('test');
    }
    public function logout(Request $request)
    {
        $request->session()->forget('ADMIN_LOGIN');

        $request->session()->flash('alert','Logout Successfully!');
        return redirect('/'); 
    }
    public function adprovider()
    {
        $appname['appname'] = app_register::all();
        return view('adprovider',$appname); 
    } 
    public function adproviderform(Request $request)
    {
        $appid=$request->post('appname');
        $appversion=$request->post('version');
        // admob start
        $interstitial_admob=$request->post('interstitial_admob_hidden');
        $rewarded_admob=$request->post('rewarded_admob_hidden');
        $banner_admob=$request->post('banner_admob_hidden');
        $native_admob=$request->post('native_admob_hidden');
        $appopen_admob=$request->post('appopen_admob_hidden');
        $testmode_admob=$request->post('testmode_admob_hidden');
        $interstitial_admob_count=$request->post('interstitial_admob_hidden_count');
        $rewarded_admob_count=$request->post('rewarded_admob_hidden_count');
        $appopen_admob_count=$request->post('appopen_admob_hidden_count');
        // admob end 
        // meta start
        $interstitial_meta=$request->post('interstitial_meta_hidden');
        $rewarded_meta=$request->post('rewarded_meta_hidden');
        $banner_meta=$request->post('banner_meta_hidden');
        $native_meta=$request->post('native_meta_hidden');
        $appopen_meta=$request->post('appopen_meta_hidden');
        $testmode_meta=$request->post('testmode_meta_hidden');
        $interstitial_meta_count=$request->post('interstitial_meta_hidden_count');
        $rewarded_meta_count=$request->post('rewarded_meta_hidden_count');
        $appopen_meta_count=$request->post('appopen_meta_hidden_count');
        // meta end 
        // unity start
        $interstitial_unity=$request->post('interstitial_unity_hidden');
        $rewarded_unity=$request->post('rewarded_unity_hidden');
        $banner_unity=$request->post('banner_unity_hidden');
        $native_unity=$request->post('native_unity_hidden');
        $appopen_unity=$request->post('appopen_unity_hidden');
        $testmode_unity=$request->post('testmode_unity_hidden');
        $interstitial_unity_count=$request->post('interstitial_unity_hidden_count');
        $rewarded_unity_count=$request->post('rewarded_unity_hidden_count');
        $appopen_unity_count=$request->post('appopen_unity_hidden_count');
        // unity end 
        // inmobi start
        $interstitial_inmobi=$request->post('interstitial_inmobi_hidden');
        $rewarded_inmobi=$request->post('rewarded_inmobi_hidden');
        $banner_inmobi=$request->post('banner_inmobi_hidden');
        $native_inmobi=$request->post('native_inmobi_hidden');
        $appopen_inmobi=$request->post('appopen_inmobi_hidden');
        $testmode_inmobi=$request->post('testmode_inmobi_hidden');
        $interstitial_inmobi_count=$request->post('interstitial_inmobi_hidden_count');
        $rewarded_inmobi_count=$request->post('rewarded_inmobi_hidden_count');
        $appopen_inmobi_count=$request->post('appopen_inmobi_hidden_count');
        // inmobi end 
        // greedy start
        $interstitial_greedy=$request->post('interstitial_greedy_hidden');
        $rewarded_greedy=$request->post('rewarded_greedy_hidden');
        $banner_greedy=$request->post('banner_greedy_hidden');
        $native_greedy=$request->post('native_greedy_hidden');
        $appopen_greedy=$request->post('appopen_greedy_hidden');
        $testmode_greedy=$request->post('testmode_greedy_hidden');
        $interstitial_greedy_count=$request->post('interstitial_greedy_hidden_count');
        $rewarded_greedy_count=$request->post('rewarded_greedy_hidden_count');
        $appopen_greedy_count=$request->post('appopen_greedy_hidden_count');
        // greedy end
        $adproviderid=$request->post('adproviderid_hidden');
        for($i=1; $i<=5; $i++){
            $ad_type_key = new ad_type_key();
            $ad_type_key->appid=$appid;
            $ad_type_key->adproviderid=$i;
            $ad_type_key->appversion=$appversion;
            if ($i==1){
                $ad_type_key->interstitial = $interstitial_admob;
                $ad_type_key->rewarded = $rewarded_admob;
                $ad_type_key->banner = $banner_admob;
                $ad_type_key->native = $native_admob;
                $ad_type_key->appopen = $appopen_admob;
                $ad_type_key->testmode = $testmode_admob;
                $ad_type_key->interstitial_count = $interstitial_admob_count;
                $ad_type_key->rewarded_count = $rewarded_admob_count;
                $ad_type_key->appopen_count = $appopen_admob_count;
            }
            if ($i==2){
                $ad_type_key->interstitial = $interstitial_meta;
                $ad_type_key->rewarded = $rewarded_meta;
                $ad_type_key->banner = $banner_meta;
                $ad_type_key->native = $native_meta;
                $ad_type_key->appopen = $appopen_meta;
                $ad_type_key->testmode = $testmode_meta;
                $ad_type_key->interstitial_count = $interstitial_meta_count;
                $ad_type_key->rewarded_count = $rewarded_meta_count;
                $ad_type_key->appopen_count = $appopen_meta_count;
            }
            if ($i==3){
                $ad_type_key->interstitial = $interstitial_unity;
                $ad_type_key->rewarded = $rewarded_unity;
                $ad_type_key->banner = $banner_unity;
                $ad_type_key->native = $native_unity;
                $ad_type_key->appopen = $appopen_unity;
                $ad_type_key->testmode = $testmode_unity;
                $ad_type_key->interstitial_count = $interstitial_unity_count;
                $ad_type_key->rewarded_count = $rewarded_unity_count;
                $ad_type_key->appopen_count = $appopen_unity_count;
            }
            if ($i==4){
                $ad_type_key->interstitial = $interstitial_inmobi;
                $ad_type_key->rewarded = $rewarded_inmobi;
                $ad_type_key->banner = $banner_inmobi;
                $ad_type_key->native = $native_inmobi;
                $ad_type_key->appopen = $appopen_inmobi;
                $ad_type_key->testmode = $testmode_inmobi;
                $ad_type_key->interstitial_count = $interstitial_inmobi_count;
                $ad_type_key->rewarded_count = $rewarded_inmobi_count;
                $ad_type_key->appopen_count = $appopen_inmobi_count;;
            }
            if ($i==5){
                $ad_type_key->interstitial = $interstitial_greedy;
                $ad_type_key->rewarded = $rewarded_greedy;
                $ad_type_key->banner = $banner_greedy;
                $ad_type_key->native = $native_greedy;
                $ad_type_key->appopen = $appopen_greedy;
                $ad_type_key->testmode = $testmode_greedy;
                $ad_type_key->interstitial_count = $interstitial_greedy_count;
                $ad_type_key->rewarded_count = $rewarded_greedy_count;
                $ad_type_key->appopen_count = $appopen_greedy_count;
            }
            if ($i==6){
                $ad_type_key->interstitial = $interstitial_greedy;
                $ad_type_key->rewarded = $rewarded_greedy;
                $ad_type_key->banner = $banner_greedy;
                $ad_type_key->native = $native_greedy;
                $ad_type_key->appopen = $appopen_greedy;
                $ad_type_key->testmode = $testmode_greedy;
                $ad_type_key->interstitial_count = $interstitial_greedy_count;
                $ad_type_key->rewarded_count = $rewarded_greedy_count;
                $ad_type_key->appopen_count = $appopen_greedy_count;
            }
            $ad_type_key->save();
        }

        if ($request->post('admob_hidden')) {
        $add_mob_perc=$request->post('admob_hidden');
        } else {
        $add_mob_perc=0;
        }
        if ($request->post('meta_hidden')) {
        $meta_perc=$request->post('meta_hidden');
        } else {
        $meta_perc=0;
        }
        if ($request->post('unity_hidden')) {
        $unity_perc=$request->post('unity_hidden');
        } else {
        $unity_perc=0;
        }
        if ($request->post('inmobi_hidden')) {
        $inmobi_perc=$request->post('inmobi_hidden');
        } else {
        $inmobi_perc=0;
        }
        if ($request->post('greedygames_hidden')) {
        $greedygames_perc=$request->post('greedygames_hidden');
        } else {
        $greedygames_perc=0;
        }
        for($i=1; $i<=5; $i++){
                $ad_detail = new ad_detail();
                $ad_detail->appid=$appid;
                $ad_detail->adproviderid=$i;
                $ad_detail->appversion=$appversion;
                if ($i==1){
                        $ad_detail->percentage=(int)$add_mob_perc;
                }
                if ($i==2){
                        $ad_detail->percentage=(int)$meta_perc;
                }
                if ($i==3){
                        $ad_detail->percentage=(int)$unity_perc;
                }
                if ($i==4){
                        $ad_detail->percentage=(int)$inmobi_perc;
                }
                if ($i==5){
                        $ad_detail->percentage=$greedygames_perc;
                }
                if ($i==6){
                        $ad_detail->percentage=$inhouse_perc;
                }
                $ad_detail->save();
        }
        $msg="Your Ad deatils saved successfully.";
        $request->session()->flash('message',$msg);
        return redirect('/dashboard');
    }   
    public function pushnotification()
    {
        $tags['pagedata'] = app_register::all();
        return view('pushnotification',$tags); 
    }
    public function edit(Request $request,$id)
    {
        $tags['pagedata'] = app_register::where('id',$id)->get();
        $tags['versionlatest'] = app_version::where('appid',$id)->orderby('id','DESC')->get();

        return view('edit_app',$tags); 
    }
    public function edit_details(Request $request)
    {
        $id = $request->post('appid');
        $name = $request->post('appname');
        $package = $request->post('packagename');
        $cms_token = $request->post('cms_token');
        if (app_register::where('cms_token', $cms_token)->exists()) {
            $msg="CMS must be unique";
            $request->session()->flash('message',$msg);
            return redirect('/dashboard');
        } else  if (app_register::where('package', $package)->exists()) {
            $msg="Package must be unique";
            $request->session()->flash('message',$msg);
            return redirect('/dashboard');
        } else {
        $app_register = app_register::where('id', $id)
        ->update([
            'name' => $name,
            'package' => $package,
            'cms_token' => $cms_token,
         ]); 
         $msg="Your Ad deatils updated successfully.";
         $request->session()->flash('message',$msg);
         return redirect('/dashboard');
        }
    }
    public function update_verison(Request $request)
    { 
      $request->validate([
                
                'update_version' =>'required',
            ]);
        
        
        $id = $request->post('appid');
        $name = $request->post('appname');
        $package = $request->post('packagename');
        $cms_token = $request->post('cms_token');
        $update_version = $request->post('update_version');
        $versions = app_version::select('version')
        ->where('appid', $id)
        ->get();
        $version_old = app_version::select('version')
        ->where('appid', $id)
        ->where('version', $update_version)
        ->get();
        $version_of_app=new app_version();
        if (!$version_old){
            $msg="This version is already used!";
        } else {
            foreach ($versions as $version) {
                if ($version->version < $update_version) {
                    $version_of_app->appid = $id;
                    $version_of_app->version = $update_version;
                    $msg="Your app upgraded succesfully.";
                } else {
                    $msg="You cannot degrade the app. Please enter higher version";
                }
            }
        $version_of_app->save();
        }
        $request->session()->flash('message',$msg);
        return redirect('/dashboard');
    }
    public function ad_details(Request $request,$id)
    {
        $tags['pagedata']  = app_register::join('app_versions', 'app_registers.id', '=', 'app_versions.appid')
        ->select('app_versions.version', 'app_registers.*')
        ->where('app_registers.id',$id)
        ->get();
        return view('ad_details',$tags); 
    }
    public function delete(Request $request,$id)
    {
        $model=app_register::find($id);
        $model->delete();
        $versions=app_version::where('appid', $id)->delete();
        $ad_type_keys=ad_type_key::where('appid', $id)->delete();
        $ad_details=ad_detail::where('appid', $id)->delete();
        $request->session()->flash('message','App deleted successfully');
        return redirect('/dashboard');
    }
    public function send_notification(Request $request)
    {
        
        
        
        
         $request->validate([
            'appname'=>'required'
        ]);
        
           $cms_Token = $request->post('appname');
            $serverkeydynamic = app_register::select('server_key')->where('cms_token', $cms_Token)->get();
            
            // Assuming $serverkeydynamic is a collection, not an array
            $serverKey = $serverkeydynamic->isEmpty() ? '' : $serverkeydynamic[0]->server_key;
            
            // Check if the server key is available
            if (empty($serverKey)) {
                die('Server Key not found.');
            }
            
            $tokensData = app_token::select('cmstoken', 'token')->where('cmstoken', $cms_Token)->get();
            
            foreach ($tokensData as $tokenData) {
                $cmsToken = $tokenData->cmstoken;
                $deviceToken = $tokenData->token;
            
                if ($deviceToken) {
                    $msg = [
                        'body' => $request->post('message'), // 'message' is usually 'body' for notifications
                        'title' => $request->post('title'),
                        'image' => $request->post('image'),
                    ];

                    $registrationIds = [$deviceToken];
            
                    $fields = [
                        'registration_ids' => $registrationIds,
                        'notification' => $msg,
                        'data' => $msg, // You can include additional data if needed
                        'priority' => 'high',
                    ];
            
                    // Set the FCM endpoint URL
                    $url = 'https://fcm.googleapis.com/fcm/send';
            
                    // Set headers
                    $headers = [
                        'Content-Type: application/json',
                        'Authorization: key=' . $serverKey,
                    ];
            
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
            
                    $result = curl_exec($ch);
            
                    if ($result === false) {
                        die('FCM Send Error: ' . curl_error($ch));
                    }
            
                    curl_close($ch);
                }
            }
            
            $msg = "Notification sent successfully!";
            $request->session()->flash('message', $msg);
            return redirect('/pushnotification');
    }
    public function ad_details_js(Request $request)
    {
        $data=json_decode($request->getContent());
            try 
            {
                $appid = $data[0]->appid;
                $appversion = $data[0]->appversion;
                if($appversion !== 'other'){
                $adproviderdetails  = ad_detail::join('app_registers', 'app_registers.id', '=', 'ad_details.appid')
                ->join('ad_providers', 'ad_providers.id', '=', 'ad_details.adproviderid')
                ->join('app_versions', 'ad_details.appversion', '=', 'app_versions.id')
                ->select('ad_details.*', 'app_registers.name as app_name','ad_providers.name as provider_name')
                ->where('ad_details.appid',$appid)  
                ->where('app_versions.version',$appversion)
                ->orderby('ad_details.id','DESC')
                ->take(5)
                ->get();
                $message=array();
                $i=1;
                foreach($adproviderdetails as $adproviderdetail){
                 $message[] = '<input type="hidden" id="appid" value="'.$appid.'"><input type="hidden" id="appversion" value="'.$appversion.'"><table><thead><tr><th>S no</th><th>Ad provider name</th><th>Percentage</th><th>Action</th></tr></thead><tbody><tr><td>'.$i++.'</td><td id="ad_name">'.$adproviderdetail->provider_name.'</td><td id="data-row-id"><input type="number" class="inputField" value="'.$adproviderdetail->percentage.'" readonly></td><td> <a href="#" class="change-link"  onclick="removeReadonly(this); return false;">Change</a> |
                 <button class="save-button" id="savebutton" onclick="saveAdProviderValues(this);">Saved</button></td></tr></tbody></table>';       
                 }
                } else {
                    $message[]='<h2>Please select the app version</h2>';
                }
                 $ad_detail_view['messages'] = $message;
            }
            catch (Exception $e) 
            {
                return response()->json(['error' => $e]);
            }
         
        return response()->json(['message' => $ad_detail_view]);
    }
    public function save_details_js(Request $request)
    {
        $data=json_decode($request->getContent());
            try 
            {
                if($data[0]->adProviderName=="ad_mob"){
                    $ad_provider_id = 1;
                }
                if($data[0]->adProviderName=="meta"){
                    $ad_provider_id = 2;
                }
                if($data[0]->adProviderName=="unity"){
                    $ad_provider_id = 3;
                }
                if($data[0]->adProviderName=="inmobi"){
                    $ad_provider_id = 4;
                }
                if($data[0]->adProviderName=="greedygames"){
                    $ad_provider_id = 5;
                }
                $app_version_id = app_version::select('*')
                ->where('appid',$data[0]->appid)
                ->where('version',$data[0]->appversion)
                ->get();
                $conditions = [
                    'appid' => $data[0]->appid,
                    'appversion' => $app_version_id[0]->id,
                    'adproviderid' => $ad_provider_id
                ];
                $ad_detail = ad_detail::where($conditions)
                ->update([
                    'percentage' => (int)$data[0]->percentageInput,
                 ]);
            }
            catch (Exception $e) {
                return response()->json(['error' => $e]);
            }
         
        return response()->json(['message' => 'Ad percentage changes successfully']);
    }
    public function ad_provider_js(Request $request)
    {
        $data=json_decode($request->getContent());
            try 
            {
                $appid = $data[0]->appid;
                if($appid == 'other'){
                    $message=array();
                    $message[]='<h2>Please select the app first</h2>';
                } else {
                    $adproviderdetails  = app_version::select('id', 'version')
                    ->where('appid',$appid)
                    ->get();
                    $message=array();
                    $i=1;
                    $message[] = '<h2>Available updates</h2><select id="versionSelect" name="version"><option value="other">--Please Select the app version--</option>';       
                    foreach($adproviderdetails as $adproviderdetail){
                     $message[] = '<option value="'.$adproviderdetail->id.'">'.$adproviderdetail->version.'</option>';       
                     }
                     $message[] = '</select>';       

                }
                 $ad_detail_view['messages'] = $message;
            }
            catch (Exception $e) {
                return response()->json(['error' => $e]);
            }
         
        return response()->json(['message' => $ad_detail_view]);
    }
    public function admob_keys(Request $request)
    {
        $data=json_decode($request->getContent());
            try 
            {
                $appid = $data[0]->appid;
                $appversion = $data[0]->appversion;
                $adproviderid = $data[0]->adproviderid;
                $admob_keys = ad_type_key::where('appid', $appid)->where('appversion',$appversion)->where('adproviderid',$adproviderid)->orderby('id','DESC')->take(1)->first();
            }
            catch (Exception $e) {
                return response()->json(['error' => $e]);
            }
         
        return response()->json(['message' => $admob_keys]);
    }
    public function callapi(Request $request)
    {
        // dd('ashsih');
        $cms=$request->query('cmstoken');
        $version=$request->query('version');
        $appid = app_register::where('cms_token', $cms)->first();
        if(!$appid){
            $final=array();
            $final[]="No Result Found";
            return response()->json($final);
        }else{
        $versionid = app_version::where('appid', $appid->id)->where('version',$version)->first();
        if($versionid){
            $adproviderdetails  = ad_detail::join('app_versions', 'ad_details.appversion', '=', 'app_versions.id')
            ->where('ad_details.appid',$appid->id)
            ->where('app_versions.version',$version)
            ->orderby('ad_details.id','DESC')
            ->take(5)
            ->get();
            if (count($adproviderdetails)!=0) {
            $adTypes=array();
            foreach ($adproviderdetails as $adproviderdetail) {
                        if ($adproviderdetail->adproviderid==1) {
                            if($adproviderdetail->percentage){
                                if($adproviderdetail->percentage!==0){
                                $adTypes['Admob'] = $adproviderdetail->percentage;
                                }
                            }else{
                                $adTypes['Admob'] = 0;
                            }
                        }
                        if ($adproviderdetail->adproviderid==2) {
                            if ($adproviderdetail->percentage){
                                if($adproviderdetail->percentage!==0){
                                $adTypes['Meta'] = $adproviderdetail->percentage;
                                }
                            }else{
                                $adTypes['Meta'] = 0;
                            }
                        }
                        if ($adproviderdetail->adproviderid==3) {
                            if($adproviderdetail->percentage){
                                if($adproviderdetail->percentage!==0){
                                $adTypes['Unity'] = $adproviderdetail->percentage;
                                }
                            }else{
                                $adTypes['Unity'] = 0;
                            }
                        }
                        if ($adproviderdetail->adproviderid==4) {
                            if($adproviderdetail->percentage){
                                if($adproviderdetail->percentage!==0){
                                 $adTypes['InMobi'] = $adproviderdetail->percentage;
                                }
                            }else{
                                 $adTypes['InMobi'] = 0;
                            }
                        }
                        if ($adproviderdetail->adproviderid==5) {
                            if($adproviderdetail->percentage){
                                if($adproviderdetail->percentage!==0){
                                 $adTypes['Greedy'] = $adproviderdetail->percentage;
                                }
                            }else{
                                 $adTypes['Greedy'] = 0;
                            }
                        }
            };
                // Generate a random number between 1 and 100
                $randomNumber = mt_rand(1, 100);

                // Determine the ad type based on the random number and percentages
                $selectedAdType = '';
                $sum = 0;

                foreach ($adTypes as $adType => $percentage) {
                    $sum += $percentage;
                    if ($randomNumber <= $sum) {
                        $selectedAdType = $adType;
                        break;
                    }
                }
            if ($selectedAdType == "Admob") {
                $key = ad_type_key::where('appid', $appid->id)
                ->where('appversion',$versionid->id)
                ->where('adproviderid',1)
                ->orderby('id','DESC')
                ->take(1)
                ->first();
                $final['Admob'] =['Interstitial'=>$key->interstitial,'Rewarded'=>$key->rewarded,'Banner'=>$key->banner,'Native'=>$key->native,'App_Open'=>$key->appopen,'Interstitial_Count'=>$key->interstitial_count,'Rewarded_Count'=>$key->rewarded_count,'App_Open_Count'=>$key->appopen_count];
                $final['AdType']='Admob';           
            }else if ($selectedAdType == "Unity") {
                $key = ad_type_key::where('appid', $appid->id)
                ->where('appversion',$versionid->id)
                ->where('adproviderid',3)
                ->orderby('id','DESC')
                ->take(1)
                ->first();
                $final['Unity'] =['Interstitial'=>$key->interstitial,'Banner'=>$key->banner,'Test_Mode'=>$key->testmode,'Interstitial_Count'=>$key->interstitial_count];
                $final['AdType']='Unity';       
            }else if ($selectedAdType == "Meta") {
                $key = ad_type_key::where('appid', $appid->id)
                ->where('appversion',$versionid->id)
                ->where('adproviderid',2)
                ->orderby('id','DESC')
                ->take(1)
                ->first();
                $final['Meta'] =['Interstitial'=>$key->interstitial,'Rewarded'=>$key->rewarded,'Banner'=>$key->banner,'Native'=>$key->native,'Interstitial_Count'=>$key->interstitial_count,'Rewarded_Count'=>$key->rewarded_count];
                $final['AdType']='Meta';       
            }else if ($selectedAdType == "InMobi") {
                $key = ad_type_key::where('appid', $appid->id)
                ->where('appversion',$versionid->id)
                ->where('adproviderid',4)
                ->orderby('id','DESC')
                ->take(1)
                ->first();
                $final['InMobi'] =['Interstitial'=>$key->interstitial,'Rewarded'=>$key->rewarded,'Banner'=>$key->banner,'Interstitial_Count'=>$key->interstitial_count,'Rewarded_Count'=>$key->rewarded_count];   
                $final['AdType']='InMobi';        
            } else {
                $key = ad_type_key::where('appid', $appid->id)
                ->where('appversion',$versionid->id)
                ->where('adproviderid',5)
                ->orderby('id','DESC')
                ->take(1)
                ->first();
                $final['Greedy'] =['Interstitial'=>$key->interstitial,'Rewarded'=>$key->rewarded,'Banner'=>$key->banner,'Interstitial_Count'=>$key->interstitial_count,'Rewarded_Count'=>$key->rewarded_count]; 
                $final['AdType']='Greedy';           
            }
            // foreach ($final as $initialkey => $valueinitial) {
            //     foreach ($final[$initialkey] as $key => $value) {
            //         if ($value === 'disabled') {
            //             unset($final[$initialkey][$key]);
            //         }else{
            //             $final[$initialkey][$key] = $value;
            //         }
            //     }
            // }
            foreach ($final as $key => $value) {
                if ($value === 'disabled' || (is_array($value) && empty(array_filter($value, function ($v) {
                    return $v !== 'disabled';
                })))) {
                    unset($final[$key]);
                }
            }
            return response()->json($final);
        } else {
            $final[]=['No data found'];
            return response()->json($final);
        }
        }else{
            $final=array();
            $final[]="No Version Found for the particular app cms token!";
            return response()->json($final);
        }
        }

    }
    public function storetoken(Request $request)
    {
        $data = $request->validate([
            'token' => 'required|string',
            'cmstoken' => 'required|string',
        ]);
        $check = DB::table('app_tokens')->where('token',$data['token'])
         ->where('cmstoken',$data['cmstoken'])->first();
         
          $token_same = DB::table('app_tokens')->where('token',$data['token'])->first();
        if ($check) {
            return response()->json(['message' => 'Token already exists'],201);
        }elseif($token_same){
             app_token::create([
                'token' => $data['token'],
                'cmstoken' => $data['cmstoken'],
            ]);
            return response()->json(['message' => 'Token saved successfully'], 201);

        } else {
            app_token::create([
                'token' => $data['token'],
                'cmstoken' => $data['cmstoken'],
            ]);
            return response()->json(['message' => 'Token saved successfully'], 201);
        }
    }
    public function getsplash_data(){
       $splash_data = DB::table('splash')->get();

        if ($splash_data->isEmpty()) {
            return response()->json(['data' => 'No Data found']);
        }
        
        return response()->json(['data' => $splash_data]);
    }
    public function gedata_con(Request $request){
        
        $cms_token = $request->input('cms_token');
        $splash_data = DB::table('splash')->where('cms_token',$cms_token)->get();
     
   

        if ($splash_data->isEmpty()) {
            return response()->json(['data' => 'No Data found']);
        }
      $dataArray = []; 
    
    foreach ($splash_data as $splash) {
       
        $rowData = [
            'id' => $splash->id,
            'cms_token' => $splash->cms_token,
            'image' => "https://adserver.esapplications.in/adserver/storage/image/" . $splash->image,
        ];
        $dataArray[] = $rowData;
    }
    
    $jsonData = json_encode($dataArray);
    return $jsonData;
        
    }
    public function Add_splash(Request $request){
        $cms_token = $request->input('cms_token');
        $image = $request->file('image');
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $ext = $image->extension();
           if (!in_array(strtolower($ext), ['jpeg', 'png', 'jpg', 'gif'])) {
                return response()->json(['error' => 'Please submit a valid image file (JPEG, PNG, JPG, GIF)']);
            }
            $myfile = time() . '.' . $ext;
            $image->storeAs('/public/image', $myfile);
        } else {
            return response()->json(['error' => 'Please submit a valid image']);
        }
        DB::table('splash')->insert([
            'cms_token' => $cms_token,
            'image' => $myfile
        ]);
        return response()->json(['message' => 'Data inserted successfully']);
    }
    
    public function aboutdata(Request $request){
            
          $cms_token = $request->input('cms_token');
          
           if( $cms_token==null){
               return response()->json(['error' => 'please submit cms token']);
           }
          $about_data = DB::table('about_us')->where('cms_token',$cms_token)->get();
     
   

        if ($about_data->isEmpty()) {
            return response()->json(['data' => 'No Data found']);
        }
            return response()->json(['data' => $about_data]);
    }
    public function Add_about(Request $request){
        
        
        if (!$request->has('cms_token') || !$request->has('powered_by') || !$request->has('term_condition') || !$request->has('privacy_policy') || !$request->has('plays_store_link') || !$request->has('website_url')) {
 
              return response()->json(['message' => 'Required fields are missing, Please submit complte fields']);
        }
       
             DB::table('about_us')->insert([
                'cms_token' => $request->input('cms_token'),
                'powered_by' => $request->input('powered_by'),
                'terms_conditions' => $request->input('term_condition'),
                'privacy_policy' => $request->input('privacy_policy'),
                'playstore_link' => $request->input('plays_store_link'),
                'web_url' => $request->input('website_url'),
            ]);
                return response()->json(['message' => 'Data inserted successfully']);
        
        
    }
    public function cms_token(Request $request){
       $data = DB::table('app_registers')->distinct('cms_token')->get('cms_token');
       
       return response()->json(['cms_token' => $data]);
    }
   
   public function get_cros_promotion(Request $request){
       $data = DB::table('cross_promotion')->get();
       
       
        // return response()->json(['data' => $data]);
     
        $response = [];
    foreach ($data as $item) {
        $response[] = [
            'id' => $item->id,
            'app_name' => $item->app_name,
            'app_link' => $item->app_link,
            'image' => "https://adserver.esapplications.in/adserver/public/images/" . $item->image,
            'button_text_color' => $item->button_text_color,
            'button_text' => $item->button_text,
        ];
    }
    
    return response()->json($response);
   }
}

