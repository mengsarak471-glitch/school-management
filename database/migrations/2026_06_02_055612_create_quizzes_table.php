<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('subject_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('classroom_id')->nullable()->constrained()->onDelete('set null');
            $table->text('description')->nullable();
            $table->integer('duration_minutes')->default(30);   // countdown timer
            $table->integer('total_marks')->default(100);
            $table->decimal('passing_score', 5, 2)->default(50);
            $table->enum('status', ['draft', 'active', 'closed'])->default('draft');
            $table->date('available_from')->nullable();
            $table->date('available_until')->nullable();
            $table->boolean('show_result_immediately')->default(true);
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('shuffle_options')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('quizzes'); }
};
