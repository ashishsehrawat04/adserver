<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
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


class UserController extends BaseController
{
   
  public function addprovider(Request $request){
      
          $appname['appname'] = app_register::all();
          return view('addprovider',$appname); 

  }
//     public function addprovidera(Request $request){
      
//           $selectedValue = 26;
      
     
//       $versionData = DB::table('app_versions')
//             ->where('appid', $selectedValue)
//             ->orderBy('id', 'DESC')
//             ->get();
         
       
//         foreach ($versionData as $versionItem) {
//             echo "<pre>";
//             echo "Version ID: " . $versionItem->version . "<br>";
//             // print_r($item);
//     //   $appversion = $item[0]->version;
//     //   echo $appversion;
        
//     }
        
//   }
  public function apppversion_id(Request $request){
       
      $selectedValue = $request->input('selectedValue');

      $versionData = DB::table('versions')
            ->where('appid', $selectedValue)
            ->orderBy('id', 'DESC')
            ->get();
        $version =$versionData[0]->version;
        
        $responseData = [];
        foreach ($versionData as $item) {

        $version = $item->version;
        $version_id= $item->id;
         $responseData[] = [
        'version' => $version,
        'version_id' => $version_id,
    ];
        }
    
    return response()->json(['versionData' => $responseData]);
  }
  public function getadmobdata(Request $request){
     
      $appversionid = $request->input('appversionid');
       $appnameid = $request->input('appnameid');
       $adproviderid=1;

        $admob_data = DB::table('add_type_keys')
            ->where('appid', $appnameid)
            ->where('appversion', $appversionid)
            ->where('adproviderid', $adproviderid)
            ->first();
            
           if ($admob_data) {
              
            $data = [
                'id' => $admob_data->id,
                'interstitial' => $admob_data->interstitial,
                'rewarded' => $admob_data->rewarded,
                'banner' => $admob_data->banner,
                'native' => $admob_data->native,
                'appopen' => $admob_data->appopen,
                'testmode' => $admob_data->testmode,
                'interstitial_count' => $admob_data->interstitial_count,
                'appopen_count' => $admob_data->appopen_count,
                'interstitial_count' => $admob_data->interstitial_count, 
                'rewarded_count' => $admob_data->rewarded_count, 
        
            ];
            $jsonData = json_encode($data);
            return response()->json($jsonData);
            } else {
                return response()->json(['error' => 'Data not found']);
            }
  }
  public function getmeta_data(Request $request){
      
      $appversionid = $request->input('appversionid');
       $appnameid = $request->input('appnameid');
       $adproviderid=2;
       

        $meta_data = DB::table('add_type_keys')
            ->where('appid', $appnameid)
            ->where('appversion', $appversionid)
            ->where('adproviderid', $adproviderid)
            ->first();
           if ($meta_data) {
              
            $data = [
                'id' => $meta_data->id,
                'interstitial' => $meta_data->interstitial,
                'rewarded' => $meta_data->rewarded,
                'banner' => $meta_data->banner,
                'native' => $meta_data->native,
                'appopen' => $meta_data->appopen,
                'testmode' => $meta_data->testmode,
                'interstitial_count' => $meta_data->interstitial_count,
                'appopen_count' => $meta_data->appopen_count,
                'interstitial_count' => $meta_data->interstitial_count, 
                'rewarded_count' => $meta_data->rewarded_count, 
        
            ];
            $jsonData = json_encode($data);

            return response()->json($jsonData);
            } else {
                return response()->json(['error' => 'Data not found']);
            }
      
  }
  public function getunity_data(Request $request){
       $appversionid = $request->input('appversionid');
       $appnameid = $request->input('appnameid');
       $adproviderid=3;
       

        $unity_data = DB::table('add_type_keys')
            ->where('appid', $appnameid)
            ->where('appversion', $appversionid)
            ->where('adproviderid', $adproviderid)
            ->first();
           if ($unity_data) {
            $data = [
                'id' => $unity_data->id,
                'interstitial' => $unity_data->interstitial,
                'rewarded' => $unity_data->rewarded,
                'banner' => $unity_data->banner,
                'native' => $unity_data->native,
                'appopen' => $unity_data->appopen,
                'testmode' => $unity_data->testmode,
                'interstitial_count' => $unity_data->interstitial_count,
                'appopen_count' => $unity_data->appopen_count,
                'interstitial_count' => $unity_data->interstitial_count, 
                'rewarded_count' => $unity_data->rewarded_count, 
        
            ];
            $jsonData = json_encode($data);

            return response()->json($jsonData);
            } else {
                return response()->json(['error' => 'Data not found']);
            }
  }
  public function getinmobi_data(Request $request){
       $appversionid = $request->input('appversionid');
       $appnameid = $request->input('appnameid');
       $adproviderid=4;
        $inmobi_data = DB::table('add_type_keys')
            ->where('appid', $appnameid)
            ->where('appversion', $appversionid)
            ->where('adproviderid', $adproviderid)
            ->first();
           if ($inmobi_data) {
            $data = [
                'id' => $inmobi_data->id,
                'interstitial' => $inmobi_data->interstitial,
                'rewarded' => $inmobi_data->rewarded,
                'banner' => $inmobi_data->banner,
                'native' => $inmobi_data->native,
                'appopen' => $inmobi_data->appopen,
                'testmode' => $inmobi_data->testmode,
                'interstitial_count' => $inmobi_data->interstitial_count,
                'appopen_count' => $inmobi_data->appopen_count,
                'interstitial_count' => $inmobi_data->interstitial_count, 
                'rewarded_count' => $inmobi_data->rewarded_count, 
        
            ];
            $jsonData = json_encode($data);

            return response()->json($jsonData);
            } else {
                return response()->json(['error' => 'Data not found']);
            }

  } 
  public function getgreedy_game_data(Request $request){
        $appversionid = $request->input('appversionid');
       $appnameid = $request->input('appnameid');
       $adproviderid=5;
       

        $greedy_game_data = DB::table('add_type_keys')
            ->where('appid', $appnameid)
            ->where('appversion', $appversionid)
            ->where('adproviderid', $adproviderid)
            ->first();
            
            
           if ($greedy_game_data) {
              
            $data = [
                'id' => $greedy_game_data->id,
                'interstitial' => $greedy_game_data->interstitial,
                'rewarded' => $greedy_game_data->rewarded,
                'banner' => $greedy_game_data->banner,
                'native' => $greedy_game_data->native,
                'appopen' => $greedy_game_data->appopen,
                'testmode' => $greedy_game_data->testmode,
                'interstitial_count' => $greedy_game_data->interstitial_count,
                'appopen_count' => $greedy_game_data->appopen_count,
                'interstitial_count' => $greedy_game_data->interstitial_count, 
                'rewarded_count' => $greedy_game_data->rewarded_count, 
        
            ];
            $jsonData = json_encode($data);

            return response()->json($jsonData);
            } else {
                return response()->json(['error' => 'Data not found']);
            }

      
  }
  public function update_admob_Data(Request $request){
        //  $allData = $request->all();
      $interstitialkeys = $request->input('interstitialkeys');
      $interstitialcount = $request->input('interstitialcount');
      $interstitialaction = $request->input('interstitialaction');
      $rewardedkeys = $request->input('rewardedkeys');
      $rewardedcount = $request->input('rewardedcount');
      $rewardedaction = $request->input('rewardedaction');
      $bannerkeys = $request->input('bannerkeys');
      $bannercount = $request->input('bannercount');
      $banneraction = $request->input('banneraction');
      $nativekeys = $request->input('nativekeys');
      $nativecount = $request->input('nativecount');
      $nativeaction = $request->input('nativeaction');
      $interstitialkeys = $request->input('interstitialkeys');
      $openadkeys = $request->input('openadkeys');
      $openadcount = $request->input('openadcount');
      $openadaction = $request->input('openadaction');
      $admob_id = $request->input('admob_id'); 
      $appversionid = $request->input('appversionid'); 
      $appnameid = $request->input('appnameid'); 

        if($interstitialaction==1){
           $interstitialaction="Enable";
        }else{
            $interstitialaction="Disable";
             $interstitialkeys = $interstitialaction;
        }
        if($rewardedaction==1){
           $rewardedaction="Enable";
        }else{
            $rewardedaction="Disable";
            $rewardedkeys = $rewardedaction;
        }
         if($banneraction==1){
             $banneraction="Enable";
        }else{
            $banneraction="Disable";
             $bannerkeys = $banneraction;
        }
          if($openadaction==1){
           $openadaction="Enable";
        }else{
            echo "disable";
            $openadaction="Disable";
             $openadkeys = $openadaction;
        }
         if($nativeaction==1){
           $nativeaction="Enable";
        }else{
            $nativeaction="Disable";
            $nativekeys = $nativeaction;
        }
      
   $dataToUpdate = [
    'interstitial' => $interstitialkeys,
    'interstitial_count' => $interstitialcount,
    'rewarded' => $rewardedkeys,
    'rewarded_count' => $rewardedcount,
    'banner' => $bannerkeys,
    'native' => $nativekeys,
    'appopen' => $openadkeys,
    'appopen_count' => $openadcount,
    'id' => $admob_id,
     'appversion' => $appversionid,
    'appid' => $appnameid,
    'adproviderid'=>1
];

DB::table('add_type_keys')->updateOrInsert(['id' => $admob_id], $dataToUpdate);
        return response()->json(['Update successful']);
  }
  public function update_meta_Data(Request $request){
      
      $metainterstitialkeys = $request->input('metainterstitialkeys');
      $metainterstitialcount = $request->input('metainterstitialcount');
      $metainterstitialaction = $request->input('metainterstitialaction');
      $metarewardedkeys = $request->input('metarewardedkeys');
      $metarewardedcount = $request->input('metarewardedcount');
      $metarewardedaction = $request->input('metarewardedaction');
      $metabannerkeys = $request->input('metabannerkeys');
      $metabannercount = $request->input('metabannercount');
      $metabanneraction = $request->input('metabanneraction');
      $metanativekeys = $request->input('metanativekeys');
      $metanativecount = $request->input('metanativecount');
      $metanativeaction= $request->input('metanativeaction');
      $meta_id = $request->input('meta_id'); 
      $appversionid = $request->input('appversionid'); 
      $appnameid = $request->input('appnameid'); 
      
        if($metainterstitialaction==1){
           $metainterstitialaction="Enable";
        }else{
            $metainterstitialaction="Disable";
             $metainterstitialkeys = $metainterstitialaction;
        }
        if($metarewardedaction==1){
           $metarewardedaction="Enable";
        }else{
           $metarewardedaction="Disable";
           $metarewardedkeys = $metarewardedaction;
        }
         if($metabanneraction==1){;
             $metabanneraction="Enable";
        }else{
            $metabanneraction="Disable";
            $metabannerkeys = $metabanneraction;
        }
         if($metanativeaction==1){
           $metanativeaction="Enable";
        }else{
            $metanativeaction="Disable";
            $metanativekeys = $metanativeaction;
        }
      
   $dataToUpdate = [
    'interstitial' => $metainterstitialkeys,
    'interstitial_count' => $metainterstitialcount,
    'rewarded' => $metarewardedkeys,
    'rewarded_count' => $metarewardedcount,
    'banner' => $metabannerkeys,
    'native' => $metanativekeys,
    'id' => $meta_id,
    'appversion' => $appversionid,
    'appid' => $appnameid,
    'adproviderid'=>2
];

DB::table('add_type_keys')->updateOrInsert(['id' => $meta_id], $dataToUpdate);
         return response()->json(['Update successful']);
  }
    public function update_unity_Data(Request $request){
      $unityinterstitialkeys = $request->input('unityinterstitialkeys');
      $unitynterstitialcount = $request->input('unitynterstitialcount');
      $unityinterstitialaction = $request->input('unityinterstitialaction');
      $unitybannercount = $request->input('unitybannercount');
      $unitybanneraction = $request->input('unitybanneraction');
      $unitybannerkeys = $request->input('unitybannerkeys');
      $unitytestmodekeys = $request->input('unitytestmodekeys');
      $unitytestmodecount = $request->input('unitytestmodecount');
      $unitytestmodeaction= $request->input('unitytestmodeaction');
      $unity_id = $request->input('unity_id'); 
      $appversionid = $request->input('appversionid'); 
      $appnameid = $request->input('appnameid'); 
      
        if($unityinterstitialaction==1){
           $unityinterstitialaction="Enable";
        }else{
            $unityinterstitialaction="Disable";
             $unityinterstitialkeys = $unityinterstitialaction;
        }
        if($unitybanneraction==1){
           $unitybanneraction="Enable";
        }else{
            $unitybanneraction="Disable";
            $unitybannerkeys = $unitybanneraction;
        }
         if($unitytestmodeaction==1){;
             $unitytestmodeaction="Enable";
        }else{
            $unitytestmodeaction="Disable";
             $unitytestmodekeys = $unitytestmodeaction;
        }
           $dataToUpdate = [
            'interstitial' => $unityinterstitialkeys,
            'interstitial_count' => $unitynterstitialcount,
            'banner' => $unitybannerkeys,
            'testmode' => $unitytestmodekeys,
            'banner' => $unitybannerkeys,
            'id' => $unity_id,
            'appversion' => $appversionid,
            'appid' => $appnameid,
            'adproviderid'=>3
        ];
        
        DB::table('add_type_keys')->updateOrInsert(['id' => $unity_id], $dataToUpdate);
            return response()->json(['Update successful']);

  }
  public function update_inmobi_data(Request $request){
 
      $inmobiinterstitialkeys = $request->input('inmobiinterstitialkeys');
      $inmobiinterstitialcount = $request->input('inmobiinterstitialcount');
      $inmobiinterstitialaction = $request->input('inmobiinterstitialaction');
      $inmobirewardedkeys = $request->input('inmobirewardedkeys');
      $inmobirewardedcount = $request->input('inmobirewardedcount');
      $inmobirewardedaction = $request->input('inmobirewardedaction');
      $inmobibannerkeys= $request->input('inmobibannerkeys');
      $inmobibannercount = $request->input('inmobibannercount');
      $inmobibanneraction = $request->input('inmobibanneraction');
      $inmobi_id = $request->input('inmobi_id'); 
      $appversionid = $request->input('appversionid'); 
      $appnameid = $request->input('appnameid'); 

      
        if($inmobiinterstitialaction==1){
           $inmobiinterstitialaction="Enable";
        }else{
            $inmobiinterstitialaction="Disable";
             $inmobiinterstitialkeys = $inmobiinterstitialaction;
        }
        if($inmobibanneraction==1){
           $inmobibanneraction="Enable";
        }else{
            $inmobibanneraction="Disable";
            $inmobibannerkeys = $inmobibanneraction;
        }
         if($inmobirewardedaction==1){;
             $inmobirewardedaction="Enable";
        }else{
            $inmobirewardedaction="Disable";
             $inmobirewardedkeys = $inmobirewardedaction;
        }
           $dataToUpdate = [
            'interstitial' => $inmobiinterstitialkeys,
            'interstitial_count' => $inmobiinterstitialcount,
            'banner' => $inmobibannerkeys,
            'rewarded' => $inmobirewardedkeys,
            'rewarded_count' => $inmobirewardedcount,
            'id' => $inmobi_id,
            'appversion' => $appversionid,
            'appid' => $appnameid,
            'adproviderid'=>4
        ];
        
        DB::table('add_type_keys')->updateOrInsert(['id' => $inmobi_id], $dataToUpdate);
                return response()->json([ 'Update successful']);
          
          
              
  }
 public function update_greedy_Data(Request $request){
   
      $greedyinterstitialkeys = $request->input('greedyinterstitialkeys');
      $greedyinterstitialcount = $request->input('greedyinterstitialcount');
      $greedyinterstitialaction = $request->input('greedyinterstitialaction');
      $greedyrewardedkeys = $request->input('greedyrewardedkeys');
      $greedyrewardedcount = $request->input('greedyrewardedcount');
      $greedyrewardedaction = $request->input('greedyrewardedaction');
      $greedybannerkeys= $request->input('greedybannerkeys');
      $greedybannercount = $request->input('greedybannercount');
      $greedybanneraction = $request->input('greedybanneraction');
      $greedy_id = $request->input('greedy_id'); 
      $appversionid = $request->input('appversionid'); 
      $appnameid = $request->input('appnameid'); 
      
        if($greedyinterstitialaction==1){
           $greedyinterstitialaction="Enable";
        }else{
            $greedyinterstitialaction="Disable";
             $greedyinterstitialkeys = $greedyinterstitialaction;
        }
        if($greedyrewardedaction==1){
           $greedyrewardedaction="Enable";
        }else{
            $greedyrewardedaction="Disable";
            $greedyrewardedkeys = $greedyrewardedaction;
        }
         if($greedybanneraction==1){;
             $greedybanneraction="Enable";
        }else{
            $greedybanneraction="Disable";
             $greedybannerkeys = $greedybanneraction;
        }
           $dataToUpdate = [
            'interstitial' => $greedyinterstitialkeys,
            'interstitial_count' => $greedyinterstitialcount,
            'banner' => $greedybannerkeys,
            'rewarded' => $greedyrewardedkeys,
            'rewarded_count' => $greedyrewardedcount,
            'id' => $greedy_id,
            'appversion' => $appversionid,
            'appid' => $appnameid,
            'adproviderid'=>5
        ];
        DB::table('add_type_keys')->updateOrInsert(['id' => $greedy_id], $dataToUpdate);
               return response()->json([ 'Update successful']);
          
 }
     public function savepercentage(Request $request){
            $greedy_id = $request->input('greedy_id'); 
            $appversionid = $request->input('appversionid'); 
            $appnameid = $request->input('appnameid'); 
            $add_mob_perc_id= $request->input('add_mob_perc_id'); 
            $add_mob_perc = $request->input('add_mob_perc'); 
            $meta_perc = $request->input('meta_perc');
            $unity_perc = $request->input('unity_perc');
            $inmobi_perc = $request->input('inmobi_perc');
            $greedygames_perc = $request->input('greedygames_perc');
            
            if($add_mob_perc==null){
                $add_mob_perc=0;
            }
             if($meta_perc==null){
                $meta_perc=0;
            }
             if($unity_perc==null){
                $unity_perc=0;
            }
             if($inmobi_perc==null){
                $inmobi_perc=0;
            }
             if($greedygames_perc==null){
                $greedygames_perc=0;
            }
            
            $data = [
            'appid' => $appnameid,
            'adproviderid' => 1,
            'appversion' =>$appversionid,
            'percentage' => $add_mob_perc
        ];
        
        DB::table('details')->insert($data);
    
          $data1 = [
            'appid' => $appnameid,
            'adproviderid' => 2,
            'appversion' =>$appversionid,
            'percentage' => $meta_perc
        ];
        
        DB::table('details')->insert($data1);
          $data2= [
            'appid' => $appnameid,
            'adproviderid' => 3,
            'appversion' =>$appversionid,
            'percentage' => $unity_perc
        ];
         DB::table('details')->insert($data2);
          $data3= [
            'appid' => $appnameid,
            'adproviderid' =>4,
            'appversion' =>$appversionid,
            'percentage' => $inmobi_perc
        ];
        DB::table('details')->insert($data3);
    
          $data4= [
            'appid' => $appnameid,
            'adproviderid' => 5,
            'appversion' =>$appversionid,
            'percentage' => $greedygames_perc
        ];
        
        DB::table('details')->insert($data4);
                   
        echo "data inserted successfully";
        
            // $add_mob_perc_id= $request->input('add_mob_perc_id'); 
            // $meta_perc_id = $request->input('meta_perc_id');
            // $unity_perc_id = $request->input('unity_perc_id'); 
            // $inmobi_perc_id = $request->input('inmobi_perc_id'); 
            // $greedygames_perc_id = $request->input('greedygames_perc_id'); 
    
            
     }
     public function inhouse(Request $request){
          $Data['inhouse']  = DB::table('in_house')->get(); 
          return view('inhouse',$Data); 

     }
        public function add_history(Request $request){
          return view('manage_inhouse'); 

     }
     public function submit_inhousedata(Request $request){
         
         $request->validate([
            'appname' => 'required|string',
            'appicon' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'applink' => 'required|url',
            'appimage' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'appname.required' => 'App name is required.',
            'appicon.required' => 'App Icon is required.',
            'appname.string' => 'App name must be a string.',
            'applink.required' => 'App link is required.',
            'applink.url' => 'Invalid URL format for app link.',
            'appimage.required' => 'The image field is required.',
            'appimage.image' => 'The file must be an image.',
            'appimage.mimes' => 'Only JPEG, PNG, JPG, and GIF files are allowed.',
            'appimage.max' => 'The image must not exceed 2MB in size.',
        ]);

           $image = $request->file('appimage');
            $ext = $image->extension();
            $myfile = 'app_img' . time() . '.' . $ext;
            $image->move(public_path('storage/image'), $myfile);
            $imagePath = 'storage/storage/image/' . $myfile;
            
            $name = $request->input('appname');
            $link = $request->input('applink');
            
            $appicon = $request->file('appicon');
            $extn = $appicon->extension();
            $myicon = 'app_icon' . time() . '.' . $extn;
            $appicon->move(public_path('storage/image'), $myicon);
            $iconPath = 'storage/image/' . $myicon;

            
            DB::table('in_house')->insert([
            'name' => $name,
            'link' => $link,
            'image' => $myfile,
            'app_icon' => $myicon,
            ]);
        return redirect('inhouse')->with('success', 'App created successfully');
     }
     public function deletedata(Request $request,$id=''){
        $deleted = DB::table('in_house')->where('id', $id)->delete();
        return redirect('inhouse')->with('success', 'App deleted successfully');
     }
     public function editdata(Request $request){
          $result['inhouse']  = DB::table('in_house')->get(); 
          return view('edit_inhouse',$result); 
     }
     
     public function submit_editdata(Request $request){
    $data = $request->all();
    $request->validate([
        'appname' => 'required',
        'applink' => 'required|url',
        'app_image' => 'mimes:jpg,jpeg,png',
    ]);
    
    if ($request->hasFile('app_image')) {
        $image = $request->file('app_image');
        $ext = $image->getClientOriginalExtension();
        $myfile = time() . '.' . $ext;
         $image->storeAs('/public/image', $myfile);
        
        DB::table('in_house')->update([
            'name' => $data['appname'],
            'link' => $data['applink'],
            'image' => $myfile,
        ]);
    } else {
        DB::table('in_house')->update([
            'name' => $data['appname'],
            'link' => $data['applink'],
        ]);
    }
    return redirect('inhouse')->with('success', 'App updated successfully');
     }
     
     public function toggleStatus($id) {
    $model = DB::table('in_house')->where('id', $id)->first();
   

    // Check if the model is found
    if ($model) {
        // Toggle the status
        $newStatus = $model->status == 0 ? 1 : 0;
        
        // Update the status in the database
        DB::table('in_house')->where('id', $id)->update(['status' => $newStatus]);
    }

    return redirect()->back(); // Redirect back to the same page
}
    public function splashdata(Request $request){
        $data['request']= DB::table('splash')->get();
         $data['cms_token'] = app_register::all();
        // echo "<pre>";
        // print_r($data);
        // die();
        // dd($data);
        return view('splash',$data);
    }
    public function add_splash(Request $request){
        
         $request->validate([
               'cms_token' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            ]);
        
        // dd($request->all());
       $cms_token = $request->cms_token;
       if($request->hasfile('image')){
            $image = $request->file('image');
            $ext = $image->extension();
            $myfile = time() . '.' . $ext;
            $image->storeAs('/public/image', $myfile);
 
            
       }else{
           $myfile ='';
       }
       DB::table('splash')->insert([
           'cms_token' =>$cms_token,
           'image' =>$myfile
       ]);
           $request->session()->flash('status', 'data inserted successfully');
        return redirect('/splash');
    }
     
     public function edit_splash(Request $request,$id=''){
         
         $data['result'] = DB::table('splash')->where('id',$id)->get();
         
          $data['cms_value'] = $data['result'][0]->cms_token;
          
          $data['id'] = $data['result'][0]->id;
          $data['image'] = $data['result'][0]->image;
           $data['cms_token'] = app_register::all();
        //  print_r($data['result'][0]->package);
        //  die();
         
        return view("edit_splash",$data);
         
     }
     public function edit_submit(Request $request){
         
           $request->validate([
               'cms_token' => 'required',
                'image' => 'image|mimes:jpeg,png,jpg|max:2048',
            ]);
         
         
     $id = $request->id;

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $ext = $image->extension();
        $myfile = time() . '.' . $ext;
        $image->storeAs('public/image', $myfile);
    
        DB::table('splash')->where('id', $id)->update([
            'image' => $myfile,
            'cms_token' => $request->cms_token,
        ]);
                $request->session()->flash('status', 'data updated successfully');
                return redirect('/splash');
    } else {
        DB::table('splash')->where('id', $id)->update([
            'cms_token' => $request->cms_token,
        ]);
        $request->session()->flash('status', 'data updated successfully');
        return redirect('/splash');
    }

     }
     
     public function delete_splash(Request $request,$id=''){
         DB::table('splash')->where('id',$id)->delete();
          $request->session()->flash('status', 'Data Deleted Successfully');
          return redirect('/splash');
         
         
         
     }
     public function addsplash(Request $request){
           
           $data['cms_token'] = app_register::all();
     
   
           return view('add_splash',$data);
         
     }
     public function about_us_(Request $request){
         $data['about_us'] = DB::table('about_us')->get();
         $data['cms_token'] = app_register::all();
     
           return view('about_us',$data);
         
     }
     public function edit_aboutus(Request $request,$id=''){
        $data['cms_token'] = app_register::all();
         $data['result'] = DB::table('about_us')->where('id',$id)->get();
        
         $data['id'] = $data['result'][0]->id;
         $data['privacy_policy'] = $data['result'][0]->privacy_policy;
         $data['terms_conditions'] = $data['result'][0]->terms_conditions;
         $data['playstore_link'] = $data['result'][0]->playstore_link;
         $data['cms_value'] = $data['result'][0]->cms_token;
         $data['web_url'] = $data['result'][0]->web_url;
         $data['powered_by'] = $data['result'][0]->powered_by;
         
          return view('edit_aboutus',$data);
         
         
         
     }
     public function delete_aboutus(Request $request,$id=''){
         DB::table('about_us')->where('id',$id)->delete();
          $request->session()->flash('status', 'Data Deleted Successfully');
          return redirect('/about_us');
         
     }
     
     public function submit_about(Request $request){
         
         
           $validatedData = $request->validate([
                'cms_token' => 'required',
                'powered_by' => 'required|string',
                'term_conditon' => 'required|url',
                'privacy_policy' => 'required|url',
                'plays_store_link' => 'required|url',
                'website_url' => 'required|url',
            
            ]);
         
         $cms_token =$request->input('cms_token');
         $powered_by =$request->input('powered_by');
         $term_conditon =$request->input('term_conditon');
         $privacy_policy =$request->input('privacy_policy');
         $plays_store_link =$request->input('plays_store_link');
         $website_url =$request->input('website_url');
         
            DB::table('about_us')->insert([
                'cms_token' => $validatedData['cms_token'],
                'powered_by' => $validatedData['powered_by'],
                'terms_conditions' => $validatedData['term_conditon'],
                'privacy_policy' => $validatedData['privacy_policy'],
                'playstore_link' => $validatedData['plays_store_link'],
                'web_url' => $validatedData['website_url'],
            ]);
      return redirect()->back()->with('status', 'Data has been successfully added!');
        
         
     }
     public function edit_aboutsubmit(Request $request){
            $id =$request->input('id');
              $validatedData = $request->validate([
                'cms_token' => 'required',
                'powered_by' => 'required|string',
                'term_condition' => 'required|url',
                'privacy_policy' => 'required|url',
                'plays_store_link' => 'required|url',
                'website_url' => 'required|url',
            
            ]);
             DB::table('about_us')->where('id',$id)->update([
                'cms_token' => $validatedData['cms_token'],
                'powered_by' => $validatedData['powered_by'],
                'terms_conditions' => $validatedData['term_condition'],
                'privacy_policy' => $validatedData['privacy_policy'],
                'playstore_link' => $validatedData['plays_store_link'],
                'web_url' => $validatedData['website_url'],
            ]);
            $request->session()->flash('status', 'Data Deleted Successfully');
            return redirect('/about_us');
     }
     
     public function cross_promotion(Request $request){
         return view('cross_permotion');
     }
     public function cross_promotion_list(Request $request){
         $data['result'] = DB::table('cross_promotion')->get();
             return view('cross_permotion_list',$data);
     }
     public function cross_promotion_edit(Request $request,$id){
       $data['result'] = DB::table('cross_promotion')->where('id',$id)->first();
             return view('cross_permotion_edit',$data);
     }
     public function update_cross_permotion(Request $request){
   
            $request->validate([
            'app_name' => 'required|string|max:255',
            'app_link' => 'required|string|max:255',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'button_text_color' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
        ]);
         $id= $request->id;
          $data = [
                'app_name' => $request->app_name,
                'app_link' => $request->app_link,
                'button_text_color' => $request->button_text_color,
                'button_text' => $request->button_text,
            ];

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $data['image'] = $imageName;
        }

    DB::table('cross_promotion')->where('id', $id)->update($data);
      

        return redirect()->back()->with('success', 'Cross Promotion Added Successfully');
         
     }
     public function add_cross_promotion(Request $request){
           $request->validate([
            'app_name' => 'required|string|max:255',
            'app_link' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'button_text_color' => 'required|string|max:255',
            'button_text' => 'required|string|max:255',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);

       DB::table('cross_promotion')->insert([
            'app_name' => $request->app_name,
            'app_link' => $request->app_link,
            'image' => $imageName,
            'button_text_color' => $request->button_text_color,
            'button_text' => $request->button_text,
           ]);
      

        return redirect()->back()->with('success', 'Cross Promotion Added Successfully');
     }
    public function cross_promotion_delete(Request $request,$id){
        DB::table('cross_promotion')->where('id',$id)->delete();
                return redirect()->route('cross_promotion_list')->with('success', 'App deleted successfully!');
     }
}
