<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Extracurricular extends Model
{
    protected $fillable = [
    'nama_ekskul',
    'nama_pembina',
    'deskripsi',
    'guru_id',
    'hari',
];

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function students(): BelongsToMany
{
    return $this->belongsToMany(
        Student::class,
        'extracurricular_student',
        'extracurricular_id',
        'student_id'
    )->withTimestamps();
}
}
