<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id', 'subject_id', 'classroom_id',
        'period', 'score', 'grade', 'remarks', 'graded_by',
    ];

    protected $casts = ['score' => 'float'];

    public function student()   { return $this->belongsTo(Student::class); }
    public function subject()   { return $this->belongsTo(Subject::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }

    public function getGradeColorAttribute(): string
    {
        return match($this->grade) {
            'A'        => 'success',
            'B+', 'B' => 'primary',
            'C+', 'C' => 'warning',
            'D'        => 'secondary',
            'F'        => 'danger',
            default    => 'secondary',
        };
    }

    public static function letterGrade(float $score): string
    {
        return match(true) {
            $score >= 90 => 'A',
            $score >= 80 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 50 => 'C',
            $score >= 40 => 'D',
            default      => 'F',
        };
    }
}
