<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;
use Illuminate\Support\Collection;
use App\Models\WorkPlan;
use App\Models\Department;
class WorkPlanController extends Controller
{
    // Show detailed Work Plan for one activity
    public function show(Activity $activity)
    {
        // Load related work plans and budget items
        $activity->load(['workPlans', 'budgetItems', 'department', 'budget']);

        return view('work_plan.show', compact('activity'));
    }

    // Work Plan Dashboard for all activities
public function index(Request $request)
{
    $query = Activity::with(['workPlans', 'budgetItems', 'department', 'budget']);

    if($request->filled('department_id')){
        $query->where('department_id', $request->department_id);
    }

    $activities = $query->get();

    // Group work plans by month for dashboard roll-ups
    $monthlyGroups = [];
    foreach ($activities as $activity) {
        foreach ($activity->workPlans as $plan) {
            $month = $plan->month ?? 1;
            if (!isset($monthlyGroups[$month])) $monthlyGroups[$month] = collect();
            $monthlyGroups[$month]->push($plan);
        }
    }

    return view('work_plan.dashboard', compact('activities', 'monthlyGroups'));
}
public function analytics(Request $request)
{
    $query = WorkPlan::with('activity.department');

    if ($request->filled('department_id')) {
        $query->whereHas('activity', function($q) use ($request) {
            $q->where('department_id', $request->department_id);
        });
    }

    $plans = $query->get();

    // Bar Chart: Planned vs Achieved
    $planned = $plans->sum('planned');
    $achieved = $plans->sum('achieved');

    // Pie Chart: Budget
    $budgetAllocated = $plans->sum('budget_allocated');
    $budgetUsed = $plans->sum('budget_used');

    // Risk breakdown
    $risk = [
        'Low' => $plans->filter(fn($p) => $p->riskLevel()=='Low')->count(),
        'Medium' => $plans->filter(fn($p) => $p->riskLevel()=='Medium')->count(),
        'High' => $plans->filter(fn($p) => $p->riskLevel()=='High')->count(),
    ];

    // Monthly trend
    $monthly = $plans->groupBy('month')->map(function($group){
        return [
            'planned' => $group->sum('planned'),
            'achieved' => $group->sum('achieved'),
            'budget' => $group->sum('budget_used')
        ];
    });

    return view('work_plan.analytics', compact(
        'planned','achieved',
        'budgetAllocated','budgetUsed',
        'risk','monthly'
    ));
}

}
