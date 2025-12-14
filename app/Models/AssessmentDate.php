<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentDate extends Model
{
    use HasFactory;

    protected $fillable = [
        'qualification_id',
        'assessment_date',
        'assessment_time',
        'location',
        'notes',
        'semester',
        'school_year',
        'status',
        'created_by'
    ];

    protected $casts = [
        'assessment_date' => 'date',
    ];

    public function qualification()
    {
        return $this->belongsTo(Qualification::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
