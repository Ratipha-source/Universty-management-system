<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'course_code', 'course_name', 'credits', 'semester',
        'lecturer_id', 'department_id', 'program_id', 'description', 'status'
    ];

    protected function casts(): array
    {
        return [
            'credits' => 'integer',
            'status' => 'boolean',
        ];
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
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

    public function prerequisites(): HasMany
    {
        return $this->hasMany(Prerequisite::class, 'course_id');
    }

    public function prerequisiteOf(): HasMany
    {
        return $this->hasMany(Prerequisite::class, 'prerequisite_course_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'registrations')
            ->withPivot('status', 'registration_date')
            ->withTimestamps();
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function timetables(): HasMany
    {
        return $this->hasMany(Timetable::class);
    }
}
