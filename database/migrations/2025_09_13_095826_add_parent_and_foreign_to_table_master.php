<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddParentAndForeignToTableMaster extends Migration
{
    public function up()
    {
        Schema::table('table_masters', function (Blueprint $table) {
            $table->unsignedBigInteger('parent_table_id')->nullable()->after('table_name');
            $table->string('foreign_key')->nullable()->after('parent_table_id');
            // optional foreign reference to same table_master table (keeps DB consistency)
            $table->foreign('parent_table_id')->references('id')->on('table_masters')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('table_masters', function (Blueprint $table) {
            $table->dropForeign(['parent_table_id']);
            $table->dropColumn(['parent_table_id', 'foreign_key']);
        });
    }
}
