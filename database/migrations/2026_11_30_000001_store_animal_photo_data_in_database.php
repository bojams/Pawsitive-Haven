<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Uploaded photos live with their record instead of on the container's
        // filesystem, which is not shared between Vercel instances.
        Schema::table('animal_photos', function (Blueprint $table) {
            $table->longText('photo_data')->nullable()->after('photo_url');
            $table->string('mime_type', 100)->nullable()->after('photo_data');
        });
    }

    public function down(): void
    {
        Schema::table('animal_photos', function (Blueprint $table) {
            $table->dropColumn(['photo_data', 'mime_type']);
        });
    }
};
