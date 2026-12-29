<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use App\Http\Requests\MenuItemRequest;
class MenuController extends Controller{
 public function index(Request $r){$q=MenuItem::query();
  if($r->q)$q->where('name','like',"%{$r->q}%");if($r->cat)$q->where('category',$r->cat);if($r->av!==null&&$r->av!=='')$q->where('available',(int)$r->av);
  return view('admin.menu.index',['rows'=>$q->orderBy('category')->orderBy('name')->paginate(12)->withQueryString()]);}
 public function create(){return view('admin.menu.form',['item'=>new MenuItem(['category'=>'Starters','available'=>true,'emoji'=>'🍽️'])]);}
 public function store(MenuItemRequest $r){return $this->save($r,new MenuItem);}
 public function edit(MenuItem $menu){return view('admin.menu.form',['item'=>$menu]);}
 public function update(MenuItemRequest $r,MenuItem $menu){return $this->save($r,$menu);}
 public function destroy(MenuItem $menu){$menu->delete();return redirect()->route('menu.index')->with('ok','Item deleted.');}
 private function save(MenuItemRequest $r,MenuItem $item){
  $d=$r->validated();
  $d['available']=$r->boolean('available');$d['emoji']=($d['emoji']??null)?:'🍽️';unset($d['image']);
  if($r->hasFile('image')){$n=uniqid('d_').'.'.$r->file('image')->extension();$r->file('image')->move(public_path('uploads'),$n);$d['image']=$n;}
  $item->fill($d)->save();return redirect()->route('menu.index')->with('ok','Item saved.');}
 public function trash(){return view('admin.menu.trash',['rows'=>MenuItem::onlyTrashed()->get(),'logs'=>\DB::table('price_logs')->orderByDesc('id')->limit(30)->get()]);}
 public function restore(int $id){MenuItem::onlyTrashed()->findOrFail($id)->restore();return back()->with('ok','Item restored.');}
 public function export(){return response()->streamDownload(function(){$f=fopen('php://output','w');fputcsv($f,['Name','Category','Price','Available']);foreach(MenuItem::orderBy('name')->get() as $m)fputcsv($f,[$m->name,$m->category,$m->price,$m->available?'Yes':'No']);fclose($f);},'menu.csv');}
 public function addCategory(Request $r){\App\Models\Category::create($r->validate(['name'=>'required|max:30|unique:categories,name','station'=>'required|in:'.implode(',',array_keys(config('celestial.stations')))]));return back()->with('ok','Category added.');}}
