<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id', 'student_id', 'marks_obtained',
        'grade', 'is_absent', 'remarks', 'marked_by',
    ];

    protected $casts = ['is_absent' => 'boolean', 'marks_obtained' => 'float'];

    public function exam()    { return $this->belongsTo(Exam::class); }
    public function student() { return $this->belongsTo(Student::class); }

    /**
     * Auto-calculate grade from marks and total.
     */
    public static function calculateGrade(float $marks, float $total): string
    {
        $pct = ($total > 0) ? ($marks / $total) * 100 : 0;
        return match(true) {
            $pct >= 90 => 'A',
            $pct >= 80 => 'B+',
            $pct >= 70 => 'B',
            $pct >= 65 => 'C+',
            $pct >= 50 => 'C',
            $pct >= 40 => 'D',
            default    => 'F',
        };
    }

    public function getPercentageAttribute(): float
    {
        if (!$this->marks_obtained || !$this->exam) return 0;
        return round(($this->marks_obtained / $this->exam->total_marks) * 100, 1);
    }

    public function getGradeColorAttribute(): string
    {
        return match($this->grade) {
            'A'        => 'success',
            'B+', 'B' => 'primary',
            'C+', 'C' => 'warning',
            'D'        => 'orange',
            'F'        => 'danger',
            default    => 'secondary',
        };
    }
}
