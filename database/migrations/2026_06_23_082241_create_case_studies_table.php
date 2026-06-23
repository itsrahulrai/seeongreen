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
        Schema::create('case_studies', function (Blueprint $table) {
            $table->id();
             // Card Information
            $table->string('title'); // 500 kW Solar Installation
              // SEO
            $table->string('slug')->unique();

            $table->string('location')->nullable(); // Delhi NCR
            $table->string('project_type')->nullable(); // Industrial Rooftop Solar Project

            // Image
            $table->string('image')->nullable();

            // Detail Page Content
            $table->longText('overview')->nullable();

            // Features
            $table->json('features')->nullable();

            // Extra Details
            $table->integer('capacity_kw')->nullable();
            $table->string('industry')->nullable();
            $table->string('completion_time')->nullable();          
            $table->boolean('status')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('case_studies');
    }
};
