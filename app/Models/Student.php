<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'student_number', 'full_name', 'gender', 'email',
        'phone', 'program_id', 'academic_year', 'enrollment_date', 'status'
    ];

    protected function casts(): array
    {
        return [
            'enrollment_date' => 'date',
            'status' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function academicRecords(): HasMany
    {
        return $this->hasMany(AcademicRecord::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function getCurrentGpaAttribute(): ?float
    {
        $records = $this->academicRecords()->whereNotNull('grade_point')->get();
        if ($records->isEmpty()) return null;
        $totalPoints = $records->sum(fn($r) => $r->grade_point * $r->course->credits);
        $totalCredits = $records->sum(fn($r) => $r->course->credits);
        return $totalCredits > 0 ? round($totalPoints / $totalCredits, 2) : null;
    }
}
