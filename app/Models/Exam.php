<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'subject_id', 'classroom_id', 'type',
        'exam_date', 'start_time', 'end_time',
        'total_marks', 'passing_marks', 'description', 'status',
    ];

    protected $casts = ['exam_date' => 'date'];

    public function subject()   { return $this->belongsTo(Subject::class); }
    public function classroom() { return $this->belongsTo(Classroom::class); }
    public function results()   { return $this->hasMany(ExamResult::class); }

    public function scopeCompleted($q) { return $q->where('status', 'completed'); }
    public function scopeUpcoming($q)  { return $q->where('exam_date', '>=', today())->where('status','scheduled'); }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'quiz'       => 'តេស្ត',
            'midterm'    => 'វគ្គ​កណ្ដាល',
            'final'      => 'ប្រឡងចុងឆមាស',
            'assignment' => 'លំហាត់',
            'practical'  => 'អនុវត្ត',
            default      => $this->type,
        };
    }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'quiz'       => 'info',
            'midterm'    => 'warning',
            'final'      => 'danger',
            'assignment' => 'success',
            'practical'  => 'primary',
            default      => 'secondary',
        };
    }

    public function getAverageScoreAttribute(): float
    {
        $avg = $this->results()->whereNotNull('marks_obtained')->avg('marks_obtained');
        return round($avg ?? 0, 1);
    }

    public function getPassRateAttribute(): float
    {
        $total = $this->results()->count();
        if ($total === 0) return 0;
        $passed = $this->results()->where('marks_obtained', '>=', $this->passing_marks)->count();
        return round(($passed / $total) * 100, 1);
    }
}
