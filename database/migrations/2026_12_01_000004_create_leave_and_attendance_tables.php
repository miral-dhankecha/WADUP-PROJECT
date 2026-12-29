<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration{
 public function up():void{
  Schema::create('leaves',function(Blueprint $t){$t->id();$t->string('emp_id',20)->index();$t->date('from_date');$t->date('to_date');$t->unsignedSmallInteger('days');$t->string('type',12);$t->text('reason');$t->string('status',10)->default('pending');$t->string('decided_by',20)->nullable();$t->dateTime('decided_at')->nullable();$t->timestamps();});
  Schema::create('attendances',function(Blueprint $t){$t->id();$t->string('emp_id',20);$t->date('day');$t->dateTime('checked_in_at');$t->unique(['emp_id','day']);});
 }
 public function down():void{Schema::dropIfExists('attendances');Schema::dropIfExists('leaves');}};
