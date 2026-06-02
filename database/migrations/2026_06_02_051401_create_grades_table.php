<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Aggregated grade per student per subject per period
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->string('period');                        // e.g. "2025-S1", "2025-S2"
            $table->decimal('score', 6, 2)->default(0);     // 0–100
            $table->string('grade', 5)->nullable();          // A, B+, B, C+, C, D, F
            $table->text('remarks')->nullable();
            $table->string('graded_by')->nullable();
            $table->timestamps();

            $table->unique(['student_id', 'subject_id', 'period']);
            $table->index(['classroom_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
