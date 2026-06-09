<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->foreignId('prerequisite_course_id')->constrained('courses')->onDelete('cascade');
            $table->timestamps();

            $table->unique(['course_id', 'prerequisite_course_id'], 'unique_prerequisite');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prerequisites');
    }
};
