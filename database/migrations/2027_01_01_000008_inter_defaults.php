<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private const KEY='vz7_fonts_before';
    private const FONTS=['body_font'=>'Inter','heading_font'=>'Inter'];

    public function up(): void {
        DB::transaction(function(){
            $rows=DB::table('studio')->where('kind','brand')->lockForUpdate()->get();
            $previous=[];
            if($rows->isEmpty()){
                $id=DB::table('studio')->insertGetId(['kind'=>'brand','position'=>0,'data'=>json_encode(self::FONTS),'created_at'=>now(),'updated_at'=>now()]);
                $previous[$id]=null;
            }
            foreach($rows as $row){
                $data=json_decode($row->data,true,512,JSON_THROW_ON_ERROR);
                $previous[$row->id]=array_intersect_key($data,self::FONTS);
                DB::table('studio')->where('id',$row->id)->update([
                    'data'=>json_encode(array_replace(self::FONTS,$data),JSON_THROW_ON_ERROR),'updated_at'=>now()
                ]);
            }
            DB::table('settings')->insert(['name'=>self::KEY,'value'=>json_encode($previous,JSON_THROW_ON_ERROR)]);
        });
    }

    public function down(): void {
        DB::transaction(function(){
            $backup=DB::table('settings')->where('name',self::KEY);
            foreach(json_decode($backup->value('value')??'{}',true,512,JSON_THROW_ON_ERROR) as $id=>$old){
                $q=DB::table('studio')->where('kind','brand')->where('id',$id);
                $row=$q->lockForUpdate()->first();
                if(!$row)continue;
                $data=json_decode($row->data,true,512,JSON_THROW_ON_ERROR);
                foreach(self::FONTS as $key=>$font){
                    if(($data[$key]??null)!==$font)continue;
                    unset($data[$key]);
                    if(array_key_exists($key,$old??[]))$data[$key]=$old[$key];
                }
                if(!$data&&$old===null)$q->delete();
                else $q->update(['data'=>json_encode($data,JSON_THROW_ON_ERROR),'updated_at'=>now()]);
            }
            $backup->delete();
        });
    }
};
