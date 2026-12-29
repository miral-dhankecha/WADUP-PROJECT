<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration{
 public function up():void{
  Schema::create('orders',function(Blueprint $t){$t->id();$t->string('table_no',10);$t->string('status',10)->default('new');$t->decimal('subtotal',10,2);$t->decimal('tax',10,2);$t->decimal('total',10,2);$t->string('paid_via',10)->nullable();$t->dateTime('paid_at')->nullable();$t->string('created_by',20);$t->timestamps();});
  Schema::create('order_items',function(Blueprint $t){$t->id();$t->foreignId('order_id')->constrained()->cascadeOnDelete();$t->unsignedBigInteger('menu_item_id')->nullable();$t->string('name',100);$t->string('station',12);$t->unsignedInteger('qty');$t->decimal('price',8,2);$t->string('status',10)->default('pending');$t->dateTime('started_at')->nullable();$t->dateTime('ready_at')->nullable();});
 }
 public function down():void{Schema::dropIfExists('order_items');Schema::dropIfExists('orders');}};
