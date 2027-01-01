<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Studio extends Model {
 protected $table='studio';
 protected $guarded=[];
 protected $casts=['data'=>'array'];
 const GROUPS=['menus'=>'Menus','categories'=>'Categories','brand'=>'Brand & fonts','hero'=>'Homepage hero','seo'=>'SEO & Google','social'=>'Social links','team'=>'Our team','jobs'=>'Careers'];
 const MANY=['menus','categories','team','jobs','social'];
 const FONTS=['Site default','Arial','Georgia','Inter','Poppins','Manrope','DM Sans','Roboto','Montserrat','Lora'];
 const FIELDS=['menus'=>['name'=>'text','group'=>'nav','link'=>'url'],'categories'=>['name'=>'text'],
 'brand'=>['header_logo'=>'image','footer_logo'=>'image','footer_art'=>'image','admin_logo'=>'image','favicon'=>'image','chat_logo'=>'image','heading_font'=>'font','body_font'=>'font','email'=>'email','extra_email'=>'email','phone'=>'text','location'=>'text','copyright'=>'text'],
 'hero'=>['opening'=>'text','brush_word'=>'text','rotating_lines'=>'lines','intro'=>'lines','background'=>'image','primary_label'=>'text','primary_url'=>'url','secondary_label'=>'text','secondary_url'=>'url'],
 'seo'=>['keywords'=>'lines','verification_token'=>'token','measurement_id'=>'tag','analytics_property'=>'property','search_console_site'=>'site'],
 'social'=>['name'=>'text','link'=>'url','icon'=>'image'],
 'team'=>['name'=>'text','role'=>'text','photo'=>'image','bio'=>'lines','profiles'=>'pairs'],
 'jobs'=>['name'=>'text','location'=>'text','employment'=>'text','department'=>'text','work_mode'=>'text','description'=>'lines','responsibilities'=>'lines','requirements'=>'lines','apply_url'=>'url']];
 const DEFAULTS=['opening'=>'Let’s','brush_word'=>'vibe','rotating_lines'=>"Ideas Forward\nBuild Together",'intro'=>'We partner with businesses to build and deploy websites, apps, and software solutions.','primary_label'=>'Explore services','primary_url'=>'/services/','secondary_label'=>'Our Solutions','secondary_url'=>'/our-solutions/','extra_email'=>'vibezentechnology@gmail.com','email'=>'info@vibezentechnology.com','phone'=>'+977-9746230853','location'=>'Kalanki, Kathmandu, Nepal','copyright'=>'Vibezen Technology. All rights reserved.'];
 public static function items($kind){return self::whereKind($kind)->orderBy('position')->orderBy('id')->get();}
 public static function options(){
  return once(fn()=>self::whereIn('kind',['brand','seo','hero'])->get()->reduce(fn($a,$row)=>array_replace($a,$row->data),self::DEFAULTS));
 }
 public static function pairs($value){
  foreach(preg_split('/\R/',(string)$value,-1,PREG_SPLIT_NO_EMPTY) as $line)
   yield array_map('trim',array_pad(explode('|',$line,2),2,''));
 }
 public static function safe($url){
  return !preg_match('~[\x00-\x20\\\\<>"\']~',$url) && (preg_match('~^(/(?!/)|#|tel:[+0-9-]+$)~',$url)
   || (str_starts_with($url,'mailto:')&&filter_var(substr($url,7),FILTER_VALIDATE_EMAIL))
   || (preg_match('~^https?://~i',$url)&&filter_var($url,FILTER_VALIDATE_URL)));
 }
 public static function checkPairs($value){
  foreach(self::pairs($value) as [$name,$url])if(!$name||!self::safe($url))return false;
  return true;
 }
}
