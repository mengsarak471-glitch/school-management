<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'subject_id', 'classroom_id', 'description',
        'duration_minutes', 'total_marks', 'passing_score',
        'status', 'available_from', 'available_until',
        'show_result_immediately', 'shuffle_questions', 'shuffle_options',
    ];

    protected $casts = [
        'available_from'            => 'date',
        'available_until'           => 'date',
        'show_result_immediately'   => 'boolean',
        'shuffle_questions'         => 'boolean',
        'shuffle_options'           => 'boolean',
        'passing_score'             => 'float',
    ];

    public function subject()   { return $this->belongsTo(Subject::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function questions() { return $this->hasMany(QuizQuestion::class)->orderBy('order'); }
    public function attempts()  { return $this->hasMany(QuizAttempt::class); }

    public function scopeActive($q) { return $q->where('status', 'active'); }

    public function getQuestionsCountAttribute(): int
    {
        return $this->questions()->count();
    }

    public function attemptByStudent(int $studentId): ?QuizAttempt
    {
        return $this->attempts()->where('student_id', $studentId)->first();
    }
}
