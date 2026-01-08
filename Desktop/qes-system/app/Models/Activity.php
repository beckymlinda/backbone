<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Activity extends Model
{
    protected $fillable = [
        'code', 'name', 'department_id', 'budget_id', 'amount_used', 'status'
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }

    public function getRemainingAttribute()
    {
        return $this->budget->amount_allocated - $this->amount_used;
    }

    public function getProgressAttribute()
    {
        return round(($this->amount_used / $this->budget->amount_allocated) * 100);
    }
    public function budgetItems()
{
    return $this->hasMany(BudgetItem::class);
}
public function workPlans()
{
    return $this->hasMany(WorkPlan::class);
}
public function monthlyGroups()
{
    return $this->workPlans
        ->filter(fn($p) => $p->month !== null)
        ->groupBy('month');
}

}
