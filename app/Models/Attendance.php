<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'attendance_date',
        'status',
        'check_in_time',
        'check_out_time',
        'is_late',
        'late_minutes',
        'note',
        'absent_reason',
        'marked_by',
    ];

    protected $casts = [
        'attendance_date' => 'date:Y-m-d',   // force Y-m-d format for DB comparison
        'check_in_time'   => 'string',        // keep as plain string HH:MM
        'check_out_time'  => 'string',
        'is_late'         => 'boolean',
    ];

    /**
     * Get the student that owns the attendance.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Scope a query to only include attendances for a specific date.
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('attendance_date', $date);
    }

    /**
     * Scope a query to only include attendances with a specific status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope for present attendances (Present or Late).
     */
    public function scopePresent($query)
    {
        return $query->whereIn('status', ['Present', 'Late']);
    }

    /**
     * Scope for absent attendances.
     */
    public function scopeAbsent($query)
    {
        return $query->where('status', 'Absent');
    }

    /**
     * Scope for late attendances.
     */
    public function scopeLate($query)
    {
        return $query->where('status', 'Late')->orWhere('is_late', true);
    }

    /**
     * Scope for date range.
     */
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('attendance_date', [$startDate, $endDate]);
    }

    /**
     * Calculate late minutes based on check-in time.
     */
    public function calculateLateMinutes(string $schoolStartTime = '07:30'): int
    {
        if (!$this->check_in_time) {
            return 0;
        }
        $checkIn    = \Carbon\Carbon::createFromFormat('H:i', substr($this->check_in_time, 0, 5));
        $startTime  = \Carbon\Carbon::createFromFormat('H:i', $schoolStartTime);
        $diff       = $startTime->diffInMinutes($checkIn, false);
        return $diff > 0 ? (int) $diff : 0;
    }
}
