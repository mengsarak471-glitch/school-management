<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuizAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'quiz_id', 'student_id', 'score', 'total_marks', 'correct_answers',
        'wrong_answers', 'unanswered', 'percentage', 'passed',
        'status', 'started_at', 'submitted_at', 'time_taken_seconds',
    ];

    protected $casts = [
        'passed'       => 'boolean',
        'started_at'   => 'datetime',
        'submitted_at' => 'datetime',
        'percentage'   => 'float',
    ];

    public function quiz()    { return $this->belongsTo(Quiz::class); }
    public function student() { return $this->belongsTo(Student::class); }
    public function answers() { return $this->hasMany(QuizAnswer::class, 'attempt_id'); }

    public function getTimeTakenFormattedAttribute(): string
    {
        $s = $this->time_taken_seconds ?? 0;
        return sprintf('%d:%02d', intdiv($s, 60), $s % 60);
    }
}
