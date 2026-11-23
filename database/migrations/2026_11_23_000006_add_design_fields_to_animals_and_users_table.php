<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->string('registry_code', 20)->nullable()->after('name');
            $table->decimal('weight_kg', 5, 2)->nullable()->after('size');
            $table->boolean('microchipped')->default(false)->after('sterilized');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->enum('account_status', ['active', 'pending'])->default('active')->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('animals', function (Blueprint $table) {
            $table->dropColumn(['registry_code', 'weight_kg', 'microchipped']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('account_status');
        });
    }
};
