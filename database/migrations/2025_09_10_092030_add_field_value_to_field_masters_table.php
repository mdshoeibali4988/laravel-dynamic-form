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
        $table->text('field_value')->nullable(); // new field for text input
    });
}

public function down()
{
    Schema::table('field_masters', function (Blueprint $table) {
        $table->dropColumn('field_value');
    });
}

};
