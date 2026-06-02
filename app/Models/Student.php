<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'name',
        'gender',
        'dob',
        'blood_group',
        'medical_conditions',
        'phone',
        'email',
        'address',
        'photo',
        'classroom_id',
        'parent_id',
        'status',
        'admission_date',
        'previous_school',
        'attendance_percentage',
    ];

    protected $casts = [
        'dob' => 'date',
        'admission_date' => 'date',
        'attendance_percentage' => 'decimal:2',
    ];

    protected $appends = ['age', 'full_status'];

    /**
     * Get the classroom that owns the student.
     */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }

    /**
     * Get the parent information for the student.
     */
    public function parent()
    {
        return $this->belongsTo(ParentInfo::class, 'parent_id');
    }

    /**
     * Get the attendances for the student.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get notifications for the student.
     */
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    /**
     * Get attendance percentage for the student.
     */
    public function getAttendancePercentage()
    {
        $totalAttendances = $this->attendances()->count();
        
        if ($totalAttendances === 0) {
            return 0;
        }

        $presentCount = $this->attendances()
            ->whereIn('status', ['Present', 'Late'])
            ->count();

        return round(($presentCount / $totalAttendances) * 100, 2);
    }

    /**
     * Update attendance percentage.
     */
    public function updateAttendancePercentage()
    {
        $this->attendance_percentage = $this->getAttendancePercentage();
        $this->save();
    }

    /**
     * Get today's attendance status.
     */
    public function getTodayAttendance()
    {
        return $this->attendances()
            ->whereDate('attendance_date', today())
            ->first();
    }

    /**
     * Get age attribute.
     */
    public function getAgeAttribute()
    {
        return $this->dob ? $this->dob->age : null;
    }

    /**
     * Get full status attribute with badge color.
     */
    public function getFullStatusAttribute()
    {
        $colors = [
            'Active' => 'success',
            'Inactive' => 'secondary',
            'Graduated' => 'primary',
            'Transferred' => 'warning',
        ];

        return [
            'text' => $this->status,
            'color' => $colors[$this->status] ?? 'secondary',
        ];
    }

    /**
     * Scope for active students.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /**
     * Scope for filtering by gender.
     */
    public function scopeByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    /**
     * Scope for filtering by classroom.
     */
    public function scopeByClassroom($query, $classroomId)
    {
        return $query->where('classroom_id', $classroomId);
    }

    /**
     * Scope for searching students.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('student_id', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%");
        });
    }
}
