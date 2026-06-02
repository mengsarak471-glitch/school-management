<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'code', 'name', 'name_en', 'classroom_id', 'teacher_id',
        'credits', 'type', 'description', 'color', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function classroom()  { return $this->belongsTo(Classroom::class); }
    public function teacher()    { return $this->belongsTo(User::class, 'teacher_id'); }
    public function exams()      { return $this->hasMany(Exam::class); }
    public function assignments() { return $this->hasMany(Assignment::class); }
    public function grades()     { return $this->hasMany(Grade::class); }

    public function scopeActive($q) { return $q->where('is_active', true); }

    public function getTypeColorAttribute(): string
    {
        return match($this->type) {
            'core'     => 'primary',
            'elective' => 'success',
            'activity' => 'warning',
            default    => 'secondary',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'core'     => 'មូលដ្ឋាន',
            'elective' => 'ជ្រើស',
            'activity' => 'សកម្មភាព',
            default    => $this->type,
        };
    }
}
