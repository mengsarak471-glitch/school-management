<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('subject_id')->constrained()->onDelete('cascade');
            $table->foreignId('classroom_id')->constrained()->onDelete('cascade');
            $table->text('description')->nullable();
            $table->date('assigned_date');
            $table->date('due_date');
            $table->decimal('total_marks', 6, 2)->default(10);
            $table->enum('status', ['active', 'closed', 'graded'])->default('active');
            $table->string('attachment')->nullable();
            $table->timestamps();

            $table->index(['classroom_id', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assignments');
    }
};
