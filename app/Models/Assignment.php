<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assignment extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'subject_id', 'classroom_id', 'description',
        'assigned_date', 'due_date', 'total_marks', 'status', 'attachment',
    ];

    protected $casts = [
        'assigned_date' => 'date',
        'due_date'      => 'date',
        'total_marks'   => 'float',
    ];

    public function subject()     { return $this->belongsTo(Subject::class); }
    public function classroom()   { return $this->belongsTo(Classroom::class); }
    public function submissions() { return $this->hasMany(AssignmentSubmission::class); }

    public function scopeActive($q)  { return $q->where('status', 'active'); }
    public function scopeOverdue($q) { return $q->where('due_date', '<', today())->where('status', 'active'); }

    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date?->isPast() && $this->status === 'active';
    }

    public function getSubmissionRateAttribute(): float
    {
        $total = $this->classroom?->students()->count() ?? 0;
        if ($total === 0) return 0;
        $submitted = $this->submissions()->whereIn('submission_status', ['submitted', 'late'])->count();
        return round(($submitted / $total) * 100, 1);
    }

    public function getDaysRemainingAttribute(): int
    {
        return max(0, now()->diffInDays($this->due_date, false));
    }
}
