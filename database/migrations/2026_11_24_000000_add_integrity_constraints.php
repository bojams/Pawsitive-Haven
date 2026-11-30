<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('adoption_applications')) {
            return;
        }

        $this->addIndexIfMissing('adoption_applications', ['animal_id', 'status']);
        $this->addIndexIfMissing('adoption_applications', ['applicant_id', 'status']);

        // SQLite cannot reliably alter foreign keys after the fact. The
        // composite indexes above are the portable part of this migration.
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        if (Schema::hasTable('sessions') && Schema::hasColumn('sessions', 'user_id')) {
            try {
                Schema::table('sessions', function (Blueprint $table) {
                    $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
                });
            } catch (Throwable) {
                // The constraint already exists; nothing to do.
            }
        }

        try {
            Schema::table('adoption_applications', function (Blueprint $table) {
                $table->dropForeign(['reviewed_by']);
            });

            Schema::table('adoption_applications', function (Blueprint $table) {
                $table->foreign('reviewed_by')->references('id')->on('users')->nullOnDelete();
            });
        } catch (Throwable) {
            // The constraint could not be replaced; keep the original one.
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('adoption_applications')) {
            return;
        }

        $this->dropIndexIfExists('adoption_applications', ['applicant_id', 'status']);
        $this->dropIndexIfExists('adoption_applications', ['animal_id', 'status']);

        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        try {
            Schema::table('adoption_applications', function (Blueprint $table) {
                $table->dropForeign(['reviewed_by']);
            });

            Schema::table('adoption_applications', function (Blueprint $table) {
                $table->foreign('reviewed_by')->references('id')->on('users');
            });
        } catch (Throwable) {
            // Best effort: leave the constraint as-is.
        }

        if (Schema::hasTable('sessions') && Schema::hasColumn('sessions', 'user_id')) {
            try {
                Schema::table('sessions', function (Blueprint $table) {
                    $table->dropForeign(['user_id']);
                });
            } catch (Throwable) {
                // No foreign key to drop.
            }
        }
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function addIndexIfMissing(string $table, array $columns): void
    {
        foreach (Schema::getIndexes($table) as $index) {
            if ($index['columns'] === $columns) {
                return;
            }
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns) {
            $blueprint->index($columns);
        });
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function dropIndexIfExists(string $table, array $columns): void
    {
        foreach (Schema::getIndexes($table) as $index) {
            if ($index['columns'] === $columns) {
                Schema::table($table, function (Blueprint $blueprint) use ($index) {
                    $blueprint->dropIndex($index['name']);
                });

                return;
            }
        }
    }
};
