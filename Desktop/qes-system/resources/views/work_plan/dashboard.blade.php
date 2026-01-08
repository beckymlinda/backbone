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
                <span class="text-muted">({{ $activity->department->name }})</span>
            </div>
            <span class="badge 
                {{ $activity->status=='Completed'?'bg-success':($activity->status=='In Progress'?'bg-warning text-dark':'bg-secondary') }}">
                {{ $activity->status }}
            </span>
        </div>
        <div class="card-body">

            <!-- Work Plan Table -->
            <h6>📌 M&E Indicators</h6>
            <div class="table-responsive mb-3">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Indicator</th>
                            <th>Planned</th>
                            <th>Achieved</th>
                            <th>Progress %</th>
                            <th>Outcome</th>
                            <th>Goal</th>
                            <th>Remaining Activities</th>
                            <th>Planned Budget</th>
                            <th>Budget Used</th>
                            <th>Remaining Budget</th>
                            <th>Comment</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($activity->workPlans as $plan)
                        <tr>
                            <td>{{ $plan->indicator }}</td>
                            <td>{{ $plan->planned }}</td>
                            <td>{{ $plan->achieved }}</td>
                            <td>{{ $plan->progressPercent() }}%</td>
                            <td>{{ $plan->outcome ?? '-' }}</td>
                            <td>{{ $plan->goal ?? '-' }}</td>
                            <td>{{ $plan->remaining() }}</td>
                            <td>${{ number_format($plan->budget_allocated,2) }}</td>
                            <td>${{ number_format($plan->budget_used,2) }}</td>
                            <td>${{ number_format($plan->remainingBudget(),2) }}</td>
                            <td>{{ $plan->comment ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Budget Item Progress -->
            <h6>💰 Budget Items</h6>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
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
.badge { font-size: 0.85rem; }
</style>
@endsection
