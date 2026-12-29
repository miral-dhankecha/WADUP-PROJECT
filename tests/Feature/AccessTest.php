<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class AccessTest extends TestCase{use RefreshDatabase;
 public function test_only_admin_manages_menu_and_leaves():void{$this->seed();\App\Models\Leave::forceCreate(['id'=>1,'emp_id'=>'EMP002','from_date'=>'2027-01-05','to_date'=>'2027-01-05','days'=>1,'type'=>'casual','reason'=>'x','status'=>'pending']);
  foreach(['reception','chef'] as $role){$s=['emp'=>'X','role'=>$role,'name'=>'X','station'=>'snacks'];
   foreach(['/admin/menu/create','/admin/leaves'] as $u)$this->withSession($s)->get($u)->assertRedirect();
   $this->withSession($s)->delete('/admin/menu/1')->assertRedirect();$this->withSession($s)->post('/admin/leaves/1/approve')->assertRedirect();}
  $this->assertDatabaseHas('menu_items',['id'=>1,'deleted_at'=>null]);
  $a=['emp'=>'EMP001','role'=>'admin','name'=>'A'];
  foreach(['/','/admin/menu','/admin/menu-trash','/admin/categories','/admin/leaves','/api/menu','/forgot'] as $u)$this->withSession($a)->get($u)->assertOk();
  $this->withSession($a)->delete('/admin/menu/1');$this->assertSoftDeleted('menu_items',['id'=>1]);}}
