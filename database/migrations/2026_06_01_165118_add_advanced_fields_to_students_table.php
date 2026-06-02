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
        Schema::table('students', function (Blueprint $table) {
            $table->foreignId('parent_id')->nullable()->after('classroom_id')->constrained()->onDelete('set null');
            $table->enum('status', ['Active', 'Inactive', 'Graduated', 'Transferred'])->default('Active')->after('photo');
            $table->string('email')->nullable()->after('phone');
            $table->string('blood_group', 10)->nullable()->after('dob');
            $table->text('medical_conditions')->nullable()->after('blood_group');
            $table->date('admission_date')->nullable()->after('student_id');
            $table->string('previous_school')->nullable()->after('admission_date');
            $table->decimal('attendance_percentage', 5, 2)->default(0)->after('status');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn([
                'parent_id',
                'status',
                'email',
                'blood_group',
                'medical_conditions',
                'admission_date',
                'previous_school',
                'attendance_percentage',
            ]);
            $table->dropSoftDeletes();
        });
    }
};
