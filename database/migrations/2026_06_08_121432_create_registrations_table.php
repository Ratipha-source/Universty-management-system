<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->string('semester', 20);
            $table->date('registration_date');
            $table->enum('status', ['pending', 'approved', 'rejected', 'dropped'])->default('pending');
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'course_id', 'academic_year_id', 'semester'], 'unique_registration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
