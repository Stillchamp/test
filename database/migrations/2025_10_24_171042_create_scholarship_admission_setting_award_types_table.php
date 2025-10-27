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
        Schema::create('scholarship_admission_setting_award_types', function (Blueprint $table) {
            $table->id();

            $table->foreignId('scholarship_admission_setting_id')
                ->constrained('scholarship_admission_settings', 'id', 'fk_sas_award_setting')
                ->onDelete('cascade');

            $table->foreignId('award_type_id')
                ->constrained('award_types', 'id', 'fk_sas_award_type')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scholarship_admission_setting_award_types');
    }
};
