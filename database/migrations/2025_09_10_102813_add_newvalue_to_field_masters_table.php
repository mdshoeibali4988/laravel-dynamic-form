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
    Schema::table('field_masters', function (Blueprint $table) {
            $table->string('to_be_entered')->nullable();
    $table->string('select_from_list')->nullable();
    $table->string('key_field')->nullable();
    $table->string('calendar')->nullable();
    $table->string('file_upload')->nullable();
    $table->string('date_time')->nullable();
    $table->string('calculations')->nullable();
    $table->string('to_be_entered_multiple_lines')->nullable();

    });
}

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('field_masters', function (Blueprint $table) {
                $table->string('to_be_entered')->nullable();
    $table->string('select_from_list')->nullable();
    $table->string('key_field')->nullable();
    $table->string('calendar')->nullable();
    $table->string('file_upload')->nullable();
    $table->string('date_time')->nullable();
    $table->string('calculations')->nullable();
    $table->string('to_be_entered_multiple_lines')->nullable();

        });
    }
};
