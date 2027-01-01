<?php
namespace App\Http;
use App\Services\Chatbot\{LibraryIndex,RagService};
use Illuminate\Http\Request;
class Training {
 public function run(Request $request,LibraryIndex $library,RagService $rag){
  $v=$request->validate(['source'=>'required|string|max:80','title'=>'nullable|string|max:200']);
  if(!$rag->isConfigured())return response()->json(['error'=>'Configure Gemini before indexing.'],503);
  $sources=$library->sources();
  $key=$v['source'];
  if($key==='finish'){
   $library->cleanCms();
   return response()->json(['message'=>'CMS index updated.']);
  }
  if(!isset($sources[$key]))return response()->json(['error'=>'Source no longer available. Refresh this page.'],404);
  try{
   $chunks=$library->one($sources[$key],$v['title']??null);
   return response()->json(['message'=>'Indexed '.$sources[$key]['label'],'chunks'=>$chunks]);
  } catch(\Throwable $e){
   report($e);
   return response()->json(['error'=>'Indexing failed. Check the file, Gemini quota, model settings and server logs. The previous index for this source was retained.'],422);
  }
 }
}
