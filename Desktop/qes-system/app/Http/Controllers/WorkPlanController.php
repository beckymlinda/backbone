<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Activity;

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

        return view('work_plan.dashboard', compact('activities'));
    }
}
