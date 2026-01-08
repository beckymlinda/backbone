 
@extends('layouts.app')

@section('title', 'Work Plan Dashboard')

@section('content')
<div class="container my-4">
    <h2 class="mb-4">📊 Work Plan Dashboard - All Activities</h2>

    <!-- Filter by Department -->
    <form method="GET" class="mb-4 d-flex align-items-center">
        <select name="department_id" class="form-select w-auto me-2">
            <option value="">All Departments</option>
            @foreach(\App\Models\Department::all() as $dept)
                <option value="{{ $dept->id }}" @selected(request('department_id')==$dept->id)>{{ $dept->name }}</option>
            @endforeach
        </select>
        <button class="btn btn-primary btn-sm">Filter</button>
    </form>

    @foreach($activities as $activity)
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $activity->code }} - {{ $activity->name }}</strong>
                @if($activity->workPlans->where('is_delayed', true)->count())
                    <span class="badge bg-danger ms-2">Delayed</span>
                @endif
                <span class="text-muted">({{ $activity->department->name }})</span>
            </div>
            <span class="badge 
                {{ $activity->status=='Completed'?'bg-success':($activity->status=='In Progress'?'bg-warning text-dark':'bg-secondary') }}">
                {{ $activity->status }}
            </span>
        </div>
        <div class="card-body">

            <!-- Work Plan Table -->
            <h6>📌 M&E Indicators & Risk</h6>
            <div class="table-responsive mb-3">
                <table class="table table-bordered align-middle table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Indicator</th>
                            <th>Planned</th>
                            <th>Achieved</th>
                            <th>Progress %</th>
                            <th>Outcome</th>
                            <th>Goal</th>
                            <th>Remaining</th>
                            <th>Planned Budget</th>
                            <th>Budget Used</th>
                            <th>Remaining Budget</th>
                            <th>Comment</th>
                            <th>Risk Level</th>
                        </tr>
                    </thead>
                    <tbody>
@foreach(($activity->monthlyGroups() ?? collect()) as $month => $plans)
@php
    $plannedSum = $plans->sum('planned');
    $achievedSum = $plans->sum('achieved');
    $budgetAllocated = $plans->sum('budget_allocated');
    $budgetUsed = $plans->sum('budget_used');
    $remainingBudget = $budgetAllocated - $budgetUsed;
    $percentAchieved = $plannedSum > 0 ? round(($achievedSum/$plannedSum)*100,1) : 0;

    $highRisk = $plans->where(fn($p)=>$p->riskLevel()=='High')->count();
    $mediumRisk = $plans->where(fn($p)=>$p->riskLevel()=='Medium')->count();
    $lowRisk = $plans->where(fn($p)=>$p->riskLevel()=='Low')->count();

    if($highRisk > 0) $monthRisk = 'High';
    elseif($mediumRisk > 0) $monthRisk = 'Medium';
    else $monthRisk = 'Low';

    $delayed = $plans->where(fn($p)=>$p->isDelayed())->count();
@endphp

<tr class="
    {{ $monthRisk=='High' ? 'table-danger' : ($monthRisk=='Medium' ? 'table-warning' : '') }}
">
    <td>{{ is_numeric($month) ? \Carbon\Carbon::create()->month($month)->format('F') : 'Unscheduled' }}</td>

    <td>{{ $plannedSum }}</td>
    <td>{{ $achievedSum }}</td>

    <td>
        <span class="badge {{ $percentAchieved>=80?'bg-success':($percentAchieved>=50?'bg-info':'bg-warning') }}">
            {{ $percentAchieved }}%
        </span>
    </td>

    <td>Monthly delivery of {{ $plans->count() }} activities</td>
    <td>Annual work plan progress</td>

    <td>{{ $plannedSum - $achievedSum }}</td>

    <td>${{ number_format($budgetAllocated,2) }}</td>
    <td>${{ number_format($budgetUsed,2) }}</td>
    <td>${{ number_format($remainingBudget,2) }}</td>

    <td>
        {{ $delayed > 0 ? "$delayed activities delayed" : "On track" }}
    </td>

    <td>
        <span class="badge
            {{ $monthRisk=='High'?'bg-danger':($monthRisk=='Medium'?'bg-warning text-dark':'bg-success') }}">
            {{ $monthRisk }}
        </span>
    </td>
</tr>


@endforeach


                    </tbody>
                </table>
            </div>

            <!-- Monthly / Quarterly Roll-ups -->
            <h6>📈 Monthly / Quarterly Progress</h6>
            <div class="table-responsive mb-3">
                <table class="table table-bordered align-middle table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Month</th>
                            <th>Planned Activities</th>
                            <th>Achieved</th>
                            <th>% Achieved</th>
                            <th>Budget Allocated</th>
                            <th>Budget Used</th>
                            <th>Remaining Budget</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $monthlyGroups = $activity->workPlans->groupBy('month');
                        @endphp
                        @foreach($monthlyGroups as $month => $plans)
                        @php
                            $plannedSum = $plans->sum('planned');
                            $achievedSum = $plans->sum('achieved');
                            $budgetAllocated = $plans->sum('budget_allocated');
                            $budgetUsed = $plans->sum('budget_used');
                            $remainingBudget = $budgetAllocated - $budgetUsed;
                            $percentAchieved = $plannedSum > 0 ? round(($achievedSum/$plannedSum)*100,1) : 0;
                        @endphp
                        <tr>
                            <td>{{ \Carbon\Carbon::create()->month($month)->format('F') }}</td>
                            <td>{{ $plannedSum }}</td>
                            <td>{{ $achievedSum }}</td>
                            <td>
                                <span class="badge {{ $percentAchieved >= 80 ? 'bg-success' : ($percentAchieved >= 50 ? 'bg-info' : 'bg-warning') }}">
                                    {{ $percentAchieved }}%
                                </span>
                            </td>
                            <td>${{ number_format($budgetAllocated,2) }}</td>
                            <td>${{ number_format($budgetUsed,2) }}</td>
                            <td>${{ number_format($remainingBudget,2) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Budget Item Progress -->
            <h6>💰 Budget Items</h6>
            <div class="table-responsive">
                <table class="table table-bordered align-middle table-sm">
                    <thead class="table-light">
                        <tr>
                            <th>Item</th>
                            <th>Quantity</th>
                            <th>Unit Cost</th>
                            <th>Total Cost</th>
                            <th>Proof</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activity->budgetItems as $item)
                        <tr>
                            <td>{{ $item->item_name }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>${{ number_format($item->unit_cost,2) }}</td>
                            <td>${{ number_format($item->total_cost,2) }}</td>
                            <td>
                                @if($item->proof_of_payment)
                                    <a href="{{ asset('storage/'.$item->proof_of_payment) }}" target="_blank" class="btn btn-sm btn-outline-primary">View</a>
                                @else
                                    N/A
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div>
    </div>
    @endforeach
</div>

<style>
.table td, .table th { vertical-align: middle; font-size: 13px; }
.table thead th { font-weight: 700; }
.table-hover tbody tr:hover { background-color: #f1f1f1; }
.badge { font-size: 0.85rem; }
.table-sm td, .table-sm th { padding: 0.3rem; }
</style>
@endsection
 