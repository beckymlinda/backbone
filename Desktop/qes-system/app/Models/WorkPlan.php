<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class WorkPlan extends Model
{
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
        'month',  // integer 1-12
        'quarter', // integer 1-4
        'monthly_breakdown', // JSON
        'timeline_start',
        'timeline_end',
    ];

    /* =========================
       M&E CALCULATIONS
    ==========================*/

    public function progressPercent()
    {
        return $this->planned > 0 ? round(($this->achieved / $this->planned) * 100, 1) : 0;
    }

    public function remaining()
    {
        return max($this->planned - $this->achieved, 0);
    }

    public function remainingBudget()
    {
        return max($this->budget_allocated - $this->budget_used, 0);
    }

    public function isOverBudget()
    {
        return $this->budget_used > $this->budget_allocated;
    }

    public function isDelayed()
    {
        if (!$this->timeline_end) return false;
        return Carbon::now()->gt(Carbon::parse($this->timeline_end)) && $this->progressPercent() < 100;
    }

    public function riskScore()
    {
        $score = 0;
        if ($this->isOverBudget()) $score += 1;
        if ($this->isDelayed()) $score += 1;
        if ($this->progressPercent() < 50) $score += 1;
        return $score;
    }

    public function riskLevel()
    {
        $score = $this->riskScore();
        if ($score == 0) return 'Low';
        if ($score == 1) return 'Medium';
        return 'High';
    }

    /* =========================
       RELATIONSHIPS
    ==========================*/

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
