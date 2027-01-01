<?php
namespace App\Http;
use App\Models\{Studio,Media};
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class StudioAdmin {
 public function manage(Request $r,string $kind,?int $id=null){
  abort_unless(isset(Studio::GROUPS[$kind]),404);
  $many=in_array($kind,Studio::MANY);
  $items=Studio::items($kind);
  abort_if($id!==null&&$id<1,404);
  $item=$id?$items->firstWhere('id',$id):($many?null:$items->first());
  abort_if($id&&(!$item||!$many),404);
  if($r->isMethod('delete')){
   abort_unless($many&&$id,404);$item->delete();
   return redirect('/admin/studio/'.$kind)->with('ok','Removed.');
  }
  $fields=Studio::FIELDS[$kind];
  $images=Media::latest('id')->get();
  if($r->isMethod('get')){
   $values=$item?->data??[];
   return view('admin.studio',compact('fields','images','items','values','item','kind','many','id'));
  }
  $rules=['position'=>'nullable|integer|min:0|max:99999'];
  foreach($fields as $key=>$type){
   $rules[$key]=[in_array($key,['name','link','group','opening','rotating_lines','primary_url','secondary_url','email','copyright','primary_label','secondary_label','phone','location','intro'])?'required':'nullable','string','max:'.(in_array($type,['lines','pairs'])?6000:512),match($type){
    'nav'=>Rule::in(\App\Navigation::GROUPS),'email'=>'email','image'=>Rule::in($images->pluck('path')),'font'=>Rule::in(Studio::FONTS),
    'tag'=>'regex:/^G-[A-Z0-9]+$/','token'=>'regex:/^[a-zA-Z0-9_-]+$/','property'=>'regex:/^[0-9]+$/',
    'site'=>'regex:~^(sc-domain:[a-zA-Z0-9.-]+|https?://[a-zA-Z0-9./_-]+/)$~',
    default=>function($k,$v,$fail)use($type){
     if($type==='url'&&!Studio::safe($v))$fail("Invalid link in $k.");
     if($type==='pairs'&&!Studio::checkPairs($v))$fail('Use Name | https://example.com per line.');
    }
   }];
  }
  $data=$r->validate($rules)+array_fill_keys(array_keys($fields),null);$position=$data['position']??0;unset($data['position']);
  \Illuminate\Support\Facades\DB::transaction(function()use($kind,$item,$data,$position){
   if($kind==='categories'){
    abort_if(mb_strlen($data['name'])>90,422);
    if($item)\App\Models\Entry::whereModule('Blog')->whereCategory($item->data['name'])->update(['category'=>$data['name'],'version'=>\Illuminate\Support\Facades\DB::raw('version+1')]);
   }
   ($item??new Studio)->fill(compact('kind','position','data'))->save();
  });
  return redirect('/admin/studio/'.$kind)->with('ok','Changes published.');
 }
}
