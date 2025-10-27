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
        Schema::create('scholarship_admission_setting_categories', function (Blueprint $table) {
            $table->id();

            // Foreign key to scholarship_admission_settings
            $table->foreignId('scholarship_admission_setting_id')
                ->constrained('scholarship_admission_settings')
                ->onDelete('cascade')
                ->name('fk_sas_category_setting');

            // Foreign key to categories
            $table->foreignId('category_id')
                ->constrained('categories')
                ->onDelete('cascade')
                ->name('fk_sas_category');

            $table->timestamps();

            // Prevent duplicate pairing
            $table->unique(['scholarship_admission_setting_id', 'category_id'], 'unique_sas_category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_admission_setting_categories');
    }
};
