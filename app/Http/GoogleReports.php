<?php
namespace App\Http;
use App\Models\Studio;
use Illuminate\Support\Facades\{Http,Cache};

class GoogleReports {
 private function token($file){
  $account=json_decode(file_get_contents($file),true,flags:JSON_THROW_ON_ERROR);
  $encode=fn($s)=>rtrim(strtr(base64_encode($s),'+/','-_'),'=');
  $url='https://oauth2.googleapis.com/token';
  $now=time();
  $jwt=$encode(json_encode(['alg'=>'RS256','typ'=>'JWT'])).'.'.$encode(json_encode([
   'iss'=>$account['client_email'],'aud'=>$url,'iat'=>$now,'exp'=>$now+3600,
   'scope'=>'https://www.googleapis.com/auth/analytics.readonly https://www.googleapis.com/auth/webmasters.readonly'
  ]));
  if(!openssl_sign($jwt,$signature,$account['private_key'],OPENSSL_ALGO_SHA256))throw new \RuntimeException;
  return Http::asForm()->timeout(8)->post($url,['grant_type'=>'urn:ietf:params:oauth:grant-type:jwt-bearer','assertion'=>$jwt.'.'.$encode($signature)])->throw()->json('access_token');
 }
 public function index(){
  $settings=Studio::options();
  $file=config('reports.google_key');
  $configured=$file&&is_readable($file);
  $reports=[];$errors=[];
  $property=$settings['analytics_property']??null;
  $site=$settings['search_console_site']??null;
  $token=null;
  if($configured)foreach(['GA4'=>$property,'Search Console'=>$site] as $name=>$id){
   if(!$id)continue;
   try{
    $reports[$name]=Cache::remember('report:'.md5($file.$name.$id.filemtime($file)),900,function()use($file,&$token,$name,$id){
     $token??=$this->token($file);
     $client=Http::withToken($token)->timeout(10);
     if($name==='GA4'){
      $rows=$client->post("https://analyticsdata.googleapis.com/v1beta/properties/$id:runReport",[
       'dateRanges'=>[['startDate'=>'28daysAgo','endDate'=>'yesterday']],
       'dimensions'=>[['name'=>'country'],['name'=>'city'],['name'=>'sessionSource']],
       'metrics'=>[['name'=>'sessions'],['name'=>'screenPageViews']],'limit'=>'25',
       'orderBys'=>[['metric'=>['metricName'=>'sessions'],'desc'=>true]]
      ])->throw()->json('rows',[]);
      return array_map(fn($row)=>[implode(' · ',array_column($row['dimensionValues'],'value')),...array_column($row['metricValues'],'value')],$rows);
     }
     $rows=$client->post('https://www.googleapis.com/webmasters/v3/sites/'.rawurlencode($id).'/searchAnalytics/query',[
      'startDate'=>today('America/Los_Angeles')->subDays(28)->toDateString(),'endDate'=>today('America/Los_Angeles')->subDay()->toDateString(),
      'dimensions'=>['query'],'rowLimit'=>25
     ])->throw()->json('rows',[]);
     return array_map(fn($r)=>[$r['keys'][0],$r['clicks'],$r['impressions'],round(100*$r['ctr'],1).'%',round($r['position'],1)],$rows);
    });
   }catch(\Throwable $e){$errors[$name]='Could not load this report. Check the service account, API access and property settings.';}
  }
  return view('admin.google',compact('reports','configured')+['failures'=>$errors]);
 }
}
