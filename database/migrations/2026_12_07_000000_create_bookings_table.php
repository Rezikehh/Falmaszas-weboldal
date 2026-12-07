<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('bookings',function(Blueprint $table){$table->id();$table->string('name');$table->string('email');$table->string('phone',30)->nullable();$table->date('visit_date');$table->time('visit_time');$table->unsignedTinyInteger('guests')->default(1);$table->text('message')->nullable();$table->timestamps();}); }
 public function down(): void {Schema::dropIfExists('bookings');}
};
