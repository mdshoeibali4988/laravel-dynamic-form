<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up()
{
    Schema::create('table_masters', function (Blueprint $table) {
        $table->id();
        $table->string('table_name');
        $table->string('table_label');
        $table->string('table_class');
        // $table->unsignedBigInteger('parent_id')->nullable(); // parent reference

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('table_masters');
    }
};
