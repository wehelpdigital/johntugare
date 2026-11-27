<?php

use Database\Seeders\ContentSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Re-syncs database/content/*.php into the database on the next deploy, so rows
 * created by the initial seed pick up later corrections (for example the insight
 * publish dates). ContentSeeder only updates rows matched by slug or key.
 */
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        (new ContentSeeder)->run();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
