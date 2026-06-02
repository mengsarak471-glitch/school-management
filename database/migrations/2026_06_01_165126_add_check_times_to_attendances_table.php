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
        Schema::table('attendances', function (Blueprint $table) {
            $table->time('check_in_time')->nullable()->after('status');
            $table->time('check_out_time')->nullable()->after('check_in_time');
            $table->boolean('is_late')->default(false)->after('check_out_time');
            $table->integer('late_minutes')->default(0)->after('is_late');
            $table->text('absent_reason')->nullable()->after('note');
            $table->string('marked_by')->nullable()->after('absent_reason');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('attendances', function (Blueprint $table) {
            $table->dropColumn([
                'check_in_time',
                'check_out_time',
                'is_late',
                'late_minutes',
                'absent_reason',
                'marked_by',
            ]);
        });
    }
};
