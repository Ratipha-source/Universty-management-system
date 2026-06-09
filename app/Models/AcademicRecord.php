<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicRecord extends Model
{
    protected $fillable = [
        'student_id', 'course_id', 'registration_id',
        'marks', 'grade', 'grade_point', 'semester', 'academic_year_id'
    ];

    protected function casts(): array
    {
        return [
            'marks' => 'decimal:2',
            'grade_point' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }

    public static function calculateGrade(float $marks): array
    {
        return match (true) {
            $marks >= 80 => ['grade' => 'A', 'grade_point' => 4.00],
            $marks >= 75 => ['grade' => 'B+', 'grade_point' => 3.50],
            $marks >= 70 => ['grade' => 'B', 'grade_point' => 3.00],
            $marks >= 65 => ['grade' => 'C+', 'grade_point' => 2.50],
            $marks >= 60 => ['grade' => 'C', 'grade_point' => 2.00],
            $marks >= 55 => ['grade' => 'D+', 'grade_point' => 1.50],
            $marks >= 50 => ['grade' => 'D', 'grade_point' => 1.00],
            default => ['grade' => 'F', 'grade_point' => 0.00],
        };
    }
}
