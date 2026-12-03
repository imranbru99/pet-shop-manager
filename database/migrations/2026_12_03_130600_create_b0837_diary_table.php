<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('b0837_diary', function (Blueprint $table) {
            $table->id();
            $table->string('owner_name');
            $table->boolean('closed_flag')->default(false);
            $table->text('entry_body')->nullable();
            $table->string('witness_name');
            $table->unsignedInteger('minutes_spent')->default(0);
            $table->boolean('public_flag')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('b0837_diary');
    }
};
