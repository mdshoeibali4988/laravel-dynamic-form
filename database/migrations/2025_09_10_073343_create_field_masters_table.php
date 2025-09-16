<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('field_masters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('table_id'); // FK to table_masters
            $table->string('field_name')->unique();
            $table->string('field_label');
            $table->string('datatype')->nullable();
            $table->integer('field_size')->nullable();
            $table->unsignedBigInteger('field_function_id'); // FK to field_functions

            $table->timestamps();

            // Foreign keys
            $table->foreign('table_id')->references('id')->on('table_masters')->onDelete('cascade');
            $table->foreign('field_function_id')->references('id')->on('field_functions')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('field_masters');
    }
};
