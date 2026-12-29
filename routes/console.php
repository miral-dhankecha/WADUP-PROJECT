<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('photos:fetch',function(){
 $get=fn($host,$q)=>Illuminate\Support\Facades\Http::withUserAgent('CelestialDynastyStudent/1.0')->retry(3,5000,throw:false)->timeout(30)->get($host,$q+['action'=>'query','format'=>'json']);
 $find=function($src)use($get){
  if($src[0]!='~'){$p=$get('https://en.wikipedia.org/w/api.php',['titles'=>$src,'redirects'=>1,'prop'=>'pageimages','piprop'=>'thumbnail|name','pithumbsize'=>960])->json('query.pages');
   $p=collect($p)->first();if(isset($p['thumbnail']))return [$p['thumbnail']['source'],'https://commons.wikimedia.org/wiki/File:'.$p['pageimage']];}
  $p=$get('https://commons.wikimedia.org/w/api.php',['generator'=>'search','gsrnamespace'=>6,'gsrsearch'=>ltrim($src,'~').' filetype:bitmap','gsrlimit'=>1,'prop'=>'imageinfo','iiprop'=>'url','iiurlwidth'=>960])->json('query.pages');
  $i=collect($p)->first()['imageinfo'][0]??null;return $i?[$i['thumburl'],$i['descriptionurl']]:null;};
 $save=function($src,$file)use($find){
  try{$f=$find($src);if(!$f)return false;$r=Illuminate\Support\Facades\Http::withUserAgent('CelestialDynastyStudent/1.0')->retry(3,5000,throw:false)->get($f[0]);
   if(!$r->successful())return false;file_put_contents(public_path("uploads/$file"),$r->body());file_put_contents(public_path('uploads/credits.txt'),"$file  $f[1]\n",FILE_APPEND);sleep(1);return true;}catch(\Throwable $e){return false;}};
 foreach(require database_path('menu_data.php') as [$c,$n,$p,$src]){
  $item=App\Models\MenuItem::where('name',$n)->first();if(!$item||$item->image||$src[0]=='@')continue;
  $file=Illuminate\Support\Str::slug($n).'.jpg';$ok=$save($src,$file);if($ok)$item->update(['image'=>$file]);$this->line(($ok?'OK   ':'FAIL ').$n);}
 foreach(['lobby interior','room interior','restaurant interior','building at night','suite bedroom'] as $k=>$q){
  $file='hotel'.($k+1).'.jpg';if(!file_exists(public_path("uploads/$file")))$this->line(($save("~hotel $q",$file)?'OK   ':'FAIL ').$file);}
});
