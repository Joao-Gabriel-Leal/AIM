<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sector_slas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sector_id')->constrained()->cascadeOnDelete();
            $table->string('priority', 20);
            $table->unsignedInteger('first_response_minutes')->default(60);
            $table->unsignedInteger('resolution_minutes')->default(480);
            $table->timestamps();

            $table->unique(['sector_id', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sector_slas');
    }
};
