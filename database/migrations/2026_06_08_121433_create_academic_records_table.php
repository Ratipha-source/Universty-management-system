<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('registration_id')->constrained('registrations')->onDelete('cascade');
            $table->decimal('marks', 5, 2)->nullable();
            $table->string('grade', 2)->nullable();
            $table->decimal('grade_point', 3, 2)->nullable();
            $table->string('semester', 20);
            $table->foreignId('academic_year_id')->constrained('academic_years')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['registration_id'], 'unique_academic_record');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_records');
    }
};
