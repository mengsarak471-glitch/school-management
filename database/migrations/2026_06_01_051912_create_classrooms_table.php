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
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // ឈ្មោះថ្នាក់
            $table->string('grade'); // កម្រិតថ្នាក់
            $table->text('description')->nullable(); // ការពិពណ៌នា
            $table->integer('capacity')->default(30); // ចំនួនសិស្សអតិបរមា
            $table->string('room_number')->nullable(); // លេខបន្ទប់
            $table->boolean('is_active')->default(true); // ស្ថានភាពសកម្ម
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
