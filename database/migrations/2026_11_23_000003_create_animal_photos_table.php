<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animal_photos', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('animal_id')->constrained()->cascadeOnDelete();
            $table->string('photo_url', 255);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animal_photos');
    }
};
