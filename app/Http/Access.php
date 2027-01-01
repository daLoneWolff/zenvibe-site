<?php
namespace App\Http;
class Access {
 public function handle($request,\Closure $next){
  $user=$request->user();
  if(!$user?->active){auth()->logout();$request->session()->invalidate();abort(403);}
  $role=$user->role;
  if($role==='Administrator'||$request->is('admin/logout'))return $next($request);
  abort_unless(in_array($role,['Viewer','Editor','Author'],true),403);
  if($request->is('admin'))return redirect('/admin/collections/Blog');
  $read=$request->isMethod('GET');
  $blog=$request->is('admin/collections/Blog','admin/collections/Blog/*','admin/tags','admin/tags/*','admin/studio/categories','admin/studio/categories/*');
  $media=$request->is('admin/media','admin/media/*');
  $content=$request->is('admin/homepage','admin/pages','admin/pages/*','admin/editor/*','admin/collections/*','admin/faqs','admin/faqs/*','admin/studio/team','admin/studio/team/*','admin/studio/jobs','admin/studio/jobs/*');
  abort_unless(match($role){
   'Editor'=>$blog||$media||$content,
   'Author'=>$blog||($media&&($read||$request->is('admin/media'))),
   'Viewer'=>$read&&($blog||$media||$content),
  },403);
  return $next($request);
 }
}
