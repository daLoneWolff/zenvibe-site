<?php
namespace App\Http;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class Publishing{
 public const BLOCKS=['sky'=>'Hero','vz-quick-band'=>'Quick links','vzAbout'=>'About','glanceBand'=>'Numbers','vzSpecialties'=>'Services','homeTrials'=>'Solutions','vzProcess'=>'Approach','sector'=>'Industries','tech'=>'Technology','selection'=>'Selected work','vzClients'=>'Clients','vzReviews'=>'Reviews','homefaq'=>'FAQ','readSection'=>'Latest insights'];
 public function layout(Request $r){
  $p=Page::wherePath('')->firstOrFail();
  if($r->isMethod('get'))return view('admin.layout',['page'=>$p,'blocks'=>self::BLOCKS]);
  $r->validate(['order'=>'required|array','order.*'=>'required|integer|min:0|max:999','revision'=>'required|integer']);
  $custom=$p->custom??[];
  foreach(self::BLOCKS as $key=>$name)$custom['layout'][$key]=['order'=>$r->integer('order.'.$key),'hide'=>$key!=='sky'&&$r->boolean('hide.'.$key)];
  abort_unless(Page::whereKey($p->id)->whereRevision($r->revision)->update(['custom'=>json_encode($custom,JSON_THROW_ON_ERROR),'revision'=>DB::raw('revision+1')]),409);
  return back()->with('ok','Homepage layout updated.');
 }
 public function page(Request $r){
  if($r->isMethod('get'))return view('admin.newpage');
  $v=$r->validate(['name'=>'required|string|max:160','slug'=>['required','string','max:95','regex:/^[a-z0-9]+(-[a-z0-9]+)*$/D',Rule::notIn(['admin','login','api','enquiries','media','assets','storage','cms','vz7','vz-forms','custom','managed']),Rule::unique('pages','path')],'rich_body'=>'nullable|string|max:120000','description'=>'required|string|max:320']);
  abort_if(is_dir(public_path($v['slug']))||view()->exists('pages.'.$v['slug']),422);
  $item=Page::create(['label'=>$v['name'],'path'=>$v['slug'],'section'=>'Pages','visible'=>false,'content'=>[$v['name']],'rich_body'=>\App\Rich::clean($v['rich_body']??''),'custom'=>['managed'=>true],'seo'=>['title'=>$v['name'],'description'=>$v['description'],'canonical'=>url('/'.$v['slug']).'/','robots'=>'index,follow','focus'=>'','keywords'=>'','og_title'=>'','og_description'=>'','image'=>url('/assets/v.webp')]]);
  return redirect('/admin/pages/'.$item->id)->with('ok','Draft saved. Review the page, then publish.');
 }
 public function state(Request $r,Page $page){
  abort_unless(!empty($page->custom['managed']),403);
  if($r->isMethod('delete')){$page->delete();return redirect('/admin/pages?section=Pages')->with('ok','Page deleted.');}
  $page->visible=$r->boolean('visible');$page->revision++;$page->save();
  return back()->with('ok',$page->visible?'Page published.':'Saved as draft.');
 }
}
