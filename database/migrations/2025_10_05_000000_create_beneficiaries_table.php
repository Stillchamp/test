<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('beneficiaries', function (Blueprint $table) {
            $table->id();
            $table->string('name')->index();
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('email')->nullable()->index();
            $table->string('address')->nullable();
            $table->string('lga')->nullable();
            $table->string('state')->nullable();
            $table->string('school')->nullable();
            $table->string('school_address')->nullable();
            $table->string('class_level')->nullable();
            $table->string('category')->nullable();
            $table->string('award_type')->nullable();
            $table->decimal('scholarship_amount', 12, 2)->nullable();
            $table->integer('application_year')->nullable();
            $table->string('status')->nullable()->default('Active');
            $table->string('guardian')->nullable();
            $table->string('guardian_contact')->nullable();
            $table->string('location')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('beneficiaries');
    }
};