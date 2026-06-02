<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'assignment_id', 'student_id', 'submission_status',
        'submitted_at', 'marks_obtained', 'grade', 'feedback', 'attachment',
    ];

    protected $casts = ['submitted_at' => 'date', 'marks_obtained' => 'float'];

    public function assignment() { return $this->belongsTo(Assignment::class); }
    public function student()    { return $this->belongsTo(Student::class); }

    public function getStatusColorAttribute(): string
    {
        return match($this->submission_status) {
            'submitted' => 'success',
            'late'      => 'warning',
            'missing'   => 'danger',
            default     => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->submission_status) {
            'submitted' => 'បានដាក់',
            'late'      => 'ដាក់យឺត',
            'missing'   => 'មិនបានដាក់',
            default     => 'រង់ចាំ',
        };
    }
}
