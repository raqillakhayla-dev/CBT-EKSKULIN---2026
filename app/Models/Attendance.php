<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class Attendance extends Model
{
    protected $fillable = [
        'student_id',
        'extracurricular_id',
        'tanggal',
        'status',
        'keterangan',
        'status_validasi',
        'validated_by',
        'validated_at',
        'catatan_validasi',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function extracurricular(): BelongsTo
    {
        return $this->belongsTo(Extracurricular::class);
    }

    public function validatedBy(): BelongsTo
{
    return $this->belongsTo(User::class, 'validated_by');
}
}
