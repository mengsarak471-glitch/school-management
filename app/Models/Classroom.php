<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'grade',
        'description',
        'capacity',
        'room_number',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the students for the classroom.
     */
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    /**
     * Get the count of students in this classroom.
     */
    public function getStudentCountAttribute()
    {
        return $this->students()->count();
    }

    /**
     * Get active classrooms.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get classroom display name with grade.
     */
    public function getDisplayNameAttribute()
    {
        return $this->grade . ' - ' . $this->name;
    }

    /**
     * Alias: full_name used in views.
     */
    public function getFullNameAttribute()
    {
        return $this->grade . ' - ' . $this->name;
    }
}
