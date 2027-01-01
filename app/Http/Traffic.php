<?php
namespace App\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
class Traffic {
 public static function record($r,$page){
  $agent=$r->userAgent();
  if(!config('reports.enabled')||!$r->isMethod('GET')||auth()->check()||!$agent||preg_match('/bot|spider|crawler|preview|headless|slurp/i',$agent))return;
  try {
   $host=parse_url((string)$r->header('referer'),PHP_URL_HOST);
   $campaign=$r->query('utm_source');
   $source=$r->session()->get('origin','Direct / unknown');
   if(is_string($campaign)&&preg_match('~^[\w .-]{1,80}$~u',$campaign))$source='Campaign · '.$campaign;
   elseif($host&&$host!==$r->getHost()&&preg_match('/^[a-z0-9.-]{1,200}$/i',$host))$source=strtolower($host);
   $visitor=$r->session()->get('audience_id')??(string)Str::uuid();
   $r->session()->put(['origin'=>$source,'audience_id'=>$visitor]);
   $device=preg_match('/tablet|ipad/i',$agent)?'Tablet':(preg_match('/mobile|android|iphone/i',$agent)?'Mobile':'Desktop');
   $country=null;
   if(config('reports.country_proxy')&&config('reports.country_proxy')===$r->server('REMOTE_ADDR')&&preg_match('/^[A-Z]{2}$/D',(string)$r->header('X-Country-Code')))$country=$r->header('X-Country-Code');
   DB::table('traffic')->insert(compact('source','visitor','country','device')+['path'=>'/'.$page->path,'day'=>today()->toDateString()]);
   if(random_int(1,200)===1)DB::table('traffic')->where('day','<',today()->subDays(89))->delete();
  } catch(\Throwable $e){report($e);}
 }
 public static function overview($days=1){
  return DB::table('traffic')->where('day','>=',today()->subDays($days-1))->selectRaw('COUNT(*) views, COUNT(DISTINCT visitor) visitors')->first();
 }
 public function report(Request $r){
  $days=in_array($r->integer('days'),[1,7,30,90])?$r->integer('days'):7;
  $start=today()->subDays($days-1);
  $query=DB::table('traffic')->where('day','>=',$start);
  $ranks=[];
  foreach(['source'=>'Traffic sources','country'=>'Countries','path'=>'Top pages','device'=>'Devices'] as $field=>$label)
   $ranks[$label]=(clone $query)->selectRaw("$field as item, count(*) as hits, count(distinct visitor) as people")->groupBy($field)->orderByDesc('hits')->limit(20)->get();
  $series=$query->selectRaw('day,count(*) as total')->groupBy('day')->pluck('total','day');
  $trend=collect(range(0,$days-1))->mapWithKeys(function($i)use($series,$start){$date=$start->copy()->addDays($i);return [$date->format('d M')=>$series[$date->toDateString()]??0];});
  return view('admin.traffic',compact('days','trend','ranks')+['stats'=>self::overview($days)]);
 }
}
