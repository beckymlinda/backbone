<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'indicator',
        'planned',
        'achieved',
        'output',
        'outcome',
        'goal',
        'comment',
        'budget_allocated',
        'budget_used',
        'month',         // New: 1-12
        'quarter',       // New: 1-4
        'monthly_breakdown', // Optional JSON field to store monthly tracking
    ];

    protected $casts = [
        'monthly_breakdown' => 'array', // Converts JSON column to PHP array automatically
    ];

    // Relationship to Activity
    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }

    // Remaining planned activities
    public function remaining()
    {
        return $this->planned - $this->achieved;
    }

    // Progress percentage
    public function progressPercent()
    {
        return $this->planned > 0
            ? round(($this->achieved / $this->planned) * 100)
            : 0;
    }

    // Remaining budget
    public function remainingBudget()
    {
        return $this->budget_allocated - $this->budget_used;
    }
}
