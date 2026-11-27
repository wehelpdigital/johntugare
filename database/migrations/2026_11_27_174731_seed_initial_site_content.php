<?php

use Database\Seeders\ContentSeeder;
use Illuminate\Database\Migrations\Migration;

/**
 * Loads the site content (services, projects, insights, FAQs, milestones) during the
 * `php artisan migrate --force` step of a Laravel Cloud deploy, so the production
 * database is populated without a separate seeding step. The seeder is idempotent:
 * re-run it any time with `php artisan db:seed --class=ContentSeeder --force`.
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
