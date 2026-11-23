<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('animals', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name', 100);
            $table->string('species', 50);
            $table->string('breed', 100)->nullable();
            $table->enum('gender', ['male', 'female']);
            $table->unsignedInteger('age_months')->nullable();
            $table->enum('size', ['small', 'medium', 'large'])->nullable();
            $table->text('description')->nullable();
            $table->string('health_status', 100)->nullable();
            $table->boolean('vaccinated')->default(false);
            $table->boolean('sterilized')->default(false);
            $table->enum('status', ['available', 'reserved', 'adopted', 'foster'])->default('available');
            $table->string('shelter_location', 150)->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->unsignedInteger('likes')->default(0);
            $table->foreignUuid('created_by')->constrained('users');
            $table->timestamps();

            $table->index('status');
            $table->index(['species', 'gender']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('animals');
    }
};
