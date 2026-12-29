<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\{Employee,MenuItem,Holiday};
class DatabaseSeeder extends Seeder{
 public function run():void{
  $staff=[['EMP001','Miral','admin',null,'Admin@123'],['EMP002','Reception Desk','reception',null,'Recep@123'],
   ['EMP101','Chef Snacks','chef','snacks','Chef@123'],['EMP102','Chef Beverages','chef','beverages','Chef@123'],['EMP103','Chef Chinese','chef','chinese','Chef@123'],
   ['EMP104','Chef Punjabi','chef','punjabi','Chef@123'],['EMP105','Chef Italian','chef','italian','Chef@123'],['EMP106','Chef Desserts','chef','desserts','Chef@123']];
  foreach($staff as [$id,$n,$r,$s,$p])Employee::firstOrCreate(['emp_id'=>$id],['name'=>$n,'role'=>$r,'station'=>$s,'password'=>Hash::make($p),'active'=>true]);
  $emoji=['Starters'=>'🥟','Main Course'=>'🍛','Breads'=>'🫓','Snacks'=>'🍟','Chinese'=>'🥡','Soups'=>'🍲','Italian'=>'🍕','Coffee'=>'☕','Tea'=>'🍵','Drinks'=>'🥤','Desserts'=>'🍮'];
  $desc=['Starters'=>'Crispy, flavourful starter — %s','Main Course'=>'Slow-cooked %s with rich Indian spices','Breads'=>'Fresh %s from our tandoor','Snacks'=>'Popular street-style %s, freshly made','Chinese'=>'Indo-Chinese %s, wok-tossed and 100%% vegetarian','Soups'=>'Hot and comforting %s','Italian'=>'Oven-fresh %s, 100%% vegetarian','Coffee'=>'Freshly brewed %s with a rich aroma','Tea'=>'Soothing %s, brewed to order','Drinks'=>'Chilled, refreshing %s','Desserts'=>'Classic dessert — %s'];
  foreach(require __DIR__.'/menu_data.php' as [$c,$n,$p,$img])MenuItem::firstOrCreate(['name'=>$n],['category'=>$c,'price'=>$p,'description'=>sprintf($desc[$c],$n),'emoji'=>$emoji[$c],'image'=>$img,'available'=>true]);
  foreach([['Christmas','2026-12-25'],['New Year','2027-01-01'],['Makar Sankranti','2027-01-14'],['Republic Day','2027-01-26']] as [$n,$d])Holiday::firstOrCreate(['name'=>$n,'hdate'=>$d]);}}
