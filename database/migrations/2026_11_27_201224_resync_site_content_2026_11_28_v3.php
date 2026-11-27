<?php

use Database\Seeders\ContentSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Syncs the updated profile content (game development, agriculture, Anee.io and
 * Salpakan Tactics!) into the database on the next deploy.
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
