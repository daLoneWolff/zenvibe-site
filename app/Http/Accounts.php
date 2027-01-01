<?php
namespace App\Http;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB,Hash};
use Illuminate\Validation\Rule;
class Accounts {
 const ROLES=['Administrator','Editor','Author','Viewer'];
 public function manage(Request $r,?int $id=null){
  $record=$id?User::findOrFail($id):new User;
  if($r->isMethod('get'))return view('admin.accounts',['record'=>$record,'users'=>User::orderBy('name')->paginate(20),'roles'=>self::ROLES]);
  if($r->isMethod('delete')){
   abort_unless($id&&$r->user()->id!==$id,403);
   $record->delete();
  }else{
   $v=$r->validate(['name'=>'required|string|max:90','email'=>['required','email','max:190',Rule::unique('users')->ignore($record->id)],'password'=>[$id?'nullable':'required','string','confirmed','min:12',function($k,$p,$fail){if(strlen($p)>72)$fail('Maximum password length is 72 bytes.');}],'role'=>['required',Rule::in(self::ROLES)]]);
   if($id===$r->user()->id)abort_unless($v['role']==='Administrator'&&$r->boolean('active'),403);
   $record->name=$v['name'];$record->email=$v['email'];$record->role=$v['role'];$record->active=$r->boolean('active');
   if(!empty($v['password']))$record->password=Hash::make($v['password']);
   $record->save();
  }
  return redirect('/admin/users')->with('ok','User list updated.');
 }
}
