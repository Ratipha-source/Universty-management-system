<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicCalendar extends Model
{
    protected $fillable = ['event_name', 'event_date', 'event_type', 'description', 'academic_year_id', 'status'];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'status' => 'boolean',
        ];
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(AcademicYear::class);
    }
}
