<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration{
 public function up():void{
  Schema::create('customers',function(Blueprint $t){$t->id();$t->string('name',80);$t->string('phone',10)->unique();$t->unsignedInteger('stamps')->default(0);$t->unsignedInteger('redeemed')->default(0);$t->date('last_visit')->nullable();$t->date('joined_on');});
  Schema::create('charge_sessions',function(Blueprint $t){$t->id();$t->string('token',12)->nullable();$t->string('name',80);$t->string('phone',10)->index();$t->string('device',120);$t->string('item',20);$t->string('table_no',10)->nullable();$t->dateTime('start_at');$t->dateTime('end_at')->nullable();$t->unsignedInteger('amount')->default(0);$t->string('status',10)->default('charging');$t->string('free_reason',20)->nullable();$t->string('paid_via',10)->nullable();$t->string('handed_by',20);});
  Schema::create('complaints',function(Blueprint $t){$t->id();$t->string('token',12)->nullable();$t->string('name',80);$t->string('phone',10);$t->string('device',120);$t->text('details');$t->boolean('cctv_checked')->default(false);$t->text('cctv_notes')->nullable();$t->string('status',10)->default('open');$t->string('logged_by',20);$t->timestamps();});
 }
 public function down():void{foreach(['complaints','charge_sessions','customers'] as $x)Schema::dropIfExists($x);}};
