<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
     public function show(Activity $activity)
    {
        // The $activity is automatically injected by route-model binding
        return view('dashboard.show', compact('activity'));
    }
   public function index()
{
    $activities = Activity::with(['department', 'budget'])->get();

    $total = $activities->count();
    $completed = $activities->where('status', 'Completed')->count();
    $pending = $total - $completed;

    $totalBudget = $activities->sum(fn($a) => $a->budget->amount_allocated);
    $usedBudget = $activities->sum('amount_used');
    $remainingBudget = $totalBudget - $usedBudget;

    // Chart Data: Activities per Department
    $activitiesPerDept = $activities->groupBy('department.name')->map->count();

    // Chart Data: Activity Progress Distribution
    $progressBuckets = [
        '0-25%' => 0,
        '26-50%' => 0,
        '51-75%' => 0,
        '76-100%' => 0,
    ];

    foreach ($activities as $a) {
        $p = $a->progress;
        if ($p <= 25) $progressBuckets['0-25%']++;
        elseif ($p <= 50) $progressBuckets['26-50%']++;
        elseif ($p <= 75) $progressBuckets['51-75%']++;
        else $progressBuckets['76-100%']++;
    }

    return view('dashboard.index', compact(
        'activities', 'total', 'completed', 'pending',
        'totalBudget', 'usedBudget', 'remainingBudget',
        'activitiesPerDept', 'progressBuckets'
    ));
}

}
