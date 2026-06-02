<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();            // e.g. MATH-01
            $table->string('name');                      // គណិតវិទ្យា
            $table->string('name_en')->nullable();       // Mathematics
            $table->foreignId('classroom_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('teacher_id')->nullable()->constrained('users')->onDelete('set null');
            $table->tinyInteger('credits')->default(1);
            $table->enum('type', ['core', 'elective', 'activity'])->default('core');
            $table->text('description')->nullable();
            $table->string('color', 7)->default('#667eea'); // hex color for UI
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
