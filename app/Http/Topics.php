<?php
namespace App\Http;
use App\Models\{Page,Topic};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class Topics {
 public function manage(Request $r,string $kind,?int $id=null){
  $tags=$kind==='tags';
  $item=$id!==null?Topic::whereKind($kind)->findOrFail($id):new Topic(['kind'=>$kind,'published'=>true]);
  $base='/admin/'.$kind;
  if($r->isMethod('delete')){
   abort_unless($item->exists,404);$item->delete();
   return redirect($base)->with('ok','Removed from all assigned pages.');
  }
  $pages=Page::when($tags,fn($q)=>$q->where('section','Blog')->where('path','like','blog/%'))->orderBy('label')->get();
  if($r->isMethod('post')){
   $v=$r->validate([
    'name'=>$tags?['required','string','max:80','not_regex:/[,\r\n]/',Rule::unique('topics','name')->where('kind','tags')->ignore($item->id)]:'required|string|max:255',
    'answer'=>$tags?'prohibited':'required|string|max:8000',
    'position'=>'required|integer|min:0|max:99999','pages'=>$tags?'sometimes|array':'required|array|min:1',
    'pages.*'=>['integer',Rule::in($pages->modelKeys())]
   ]);
   DB::transaction(function()use($r,$item,$v){
    $item->fill(['name'=>$v['name'],'answer'=>$v['answer']??null,'position'=>$v['position'],'published'=>$r->boolean('published')])->save();
    $item->pages()->sync($v['pages']??[]);
   });
   return redirect($base)->with('ok','Changes saved.');
  }
  $rows=Topic::whereKind($kind)->with('pages:id,label')->orderBy('position')->orderBy('id')->get();
  return view('admin.topics',compact('tags','rows','pages','base','item'));
 }
}
