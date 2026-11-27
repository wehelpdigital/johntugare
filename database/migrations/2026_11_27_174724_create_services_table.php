<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('short_title');
            $table->string('icon')->default('spark');
            $table->string('tagline');
            $table->text('summary');
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 320)->nullable();
            $table->longText('body');
            $table->json('deliverables')->nullable();
            $table->json('outcomes')->nullable();
            $table->json('use_cases')->nullable();
            $table->json('faqs')->nullable();
            $table->json('keywords')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
