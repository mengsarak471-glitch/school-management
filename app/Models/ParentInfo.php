<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentInfo extends Model
{
    use HasFactory;

    protected $table = 'parents';

    protected $fillable = [
        'father_name',
        'father_phone',
        'father_occupation',
        'mother_name',
        'mother_phone',
        'mother_occupation',
        'guardian_name',
        'guardian_phone',
        'guardian_relation',
        'emergency_contact',
        'home_address',
    ];

    /**
     * Get the students for this parent.
     */
    public function students()
    {
        return $this->hasMany(Student::class, 'parent_id');
    }

    /**
     * Get primary contact phone.
     */
    public function getPrimaryContactAttribute()
    {
        return $this->father_phone ?? $this->mother_phone ?? $this->guardian_phone;
    }

    /**
     * Get primary contact name.
     */
    public function getPrimaryContactNameAttribute()
    {
        return $this->father_name ?? $this->mother_name ?? $this->guardian_name;
    }
}
