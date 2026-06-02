<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('folder_id')->nullable()->constrained('folders')->onDelete('set null');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type', 20);              // pdf, docx, pptx, xlsx, jpg, png
            $table->unsignedBigInteger('file_size');       // bytes
            $table->string('original_name');
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->onDelete('set null');
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_public')->default(true);
            $table->timestamps();

            $table->index(['folder_id', 'created_at']);
            $table->index('file_type');
            $table->index('uploaded_by');
        });
    }

    public function down(): void { Schema::dropIfExists('documents'); }
};
