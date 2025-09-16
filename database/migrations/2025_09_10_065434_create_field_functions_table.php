<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('field_functions', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();      // machine name
            $table->string('label');               // human-readable label
            $table->text('description')->nullable(); // optional description
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('field_functions');
    }
};
