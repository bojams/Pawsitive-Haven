<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoption_applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('animal_id')->constrained();
            $table->foreignUuid('applicant_id')->constrained('users');
            $table->text('reason')->nullable();
            $table->text('living_condition')->nullable();
            $table->text('experience')->nullable();
            $table->string('contact_phone', 20)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'cancelled'])->default('pending');
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users');
            $table->text('review_notes')->nullable();
            $table->timestamps();

            $table->index('animal_id');
            $table->index('applicant_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoption_applications');
    }
};
