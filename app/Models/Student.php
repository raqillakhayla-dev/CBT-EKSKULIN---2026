<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Student extends Model
{
    protected $fillable = [
        'nis',
        'nama',
        'id_kelas',
        'id_wali_kelas',
    ];

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'id_kelas');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function extracurriculars(): BelongsToMany
    {
        return $this->belongsToMany(
            Extracurricular::class,
            'extracurricular_student',
            'student_id',
            'extracurricular_id'
        )->withTimestamps();
    }
}
