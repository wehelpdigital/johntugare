<?php

use Database\Seeders\ContentSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Syncs the digital marketing FAQ and pillar content updates into the database on deploy.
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
