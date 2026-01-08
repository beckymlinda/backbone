@extends('layouts.app')

@section('content')
<div class="container my-4">

    <!-- Title Row -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">{{ $activity->name }}</h2>
            <span class="text-muted">Activity Code: {{ $activity->code }}</span>
        </div>

        <span class="badge px-3 py-2 fs-6
            {{ $activity->status == 'Completed' ? 'bg-success' : ($activity->status == 'In Progress' ? 'bg-warning text-dark' : 'bg-secondary') }}">
            {{ $activity->status }}
        </span>
    </div>

    <!-- Info Row -->
    <div class="row g-4">

        <!-- Left Panel -->
        <div class="col-md-5">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h5 class="mb-3">📌 Activity Information</h5>

                    <div class="info-row">
                        <span>Department</span>
                        <strong>{{ $activity->department->name }}</strong>
                    </div>

                    <div class="info-row">
                        <span>Budget Name</span>
                        <strong>{{ $activity->budget->name }}</strong>
                    </div>

                    <div class="info-row">
                        <span>Funding Source</span>
                        <strong>{{ $activity->budget->source }}</strong>
                    </div>

                    <div class="mt-4">
                        <small class="text-muted">Progress</small>
                        <div class="progress mt-1" style="height: 14px;">
                            <div class="progress-bar 
                                {{ $activity->progress == 100 ? 'bg-success' : 'bg-info' }}"
                                style="width: {{ $activity->progress }}%">
                                {{ $activity->progress }}%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="col-md-7">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body p-4">
                    <h5 class="mb-4">💰 Budget Overview</h5>

                    <div class="row g-3">

                        <div class="col-md-4">
                            <div class="budget-box bg-light">
                                <small>Allocated</small>
                                <h5>${{ number_format($activity->budget->amount_allocated, 2) }}</h5>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="budget-box bg-warning bg-opacity-10">
                                <small>Used</small>
                                <h5 class="text-warning">${{ number_format($activity->amount_used, 2) }}</h5>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="budget-box bg-success bg-opacity-10">
                                <small>Remaining</small>
                                <h5 class="text-success">${{ number_format($activity->remaining, 2) }}</h5>
                            </div>
                        </div>

                    </div>
                    <!-- Budget Items -->
<div class="card shadow-sm border-0 mt-4">
    <div class="card-body p-4">
        <h5 class="mb-4">💼 Budget Items</h5>

        @if($activity->budgetItems->count())
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Item Name</th>
                        <th>Unit</th>
                        <th>Quantity</th>
                        <th>Periods</th>
                        <th>Unit Cost</th>
                        <th>Total Cost</th>
                        <th>Proof</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activity->budgetItems as $item)
                    <tr>
                        <td>{{ $item->item_name }}</td>
                        <td>{{ $item->unit }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ $item->periods }}</td>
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
                <tfoot>
                    @php
                        $totalSpent = $activity->budgetItems->sum('total_cost');
                        $remaining = $activity->budget->amount_allocated - $totalSpent;
                    @endphp
                    <tr>
                        <th colspan="5" class="text-end">Total Spent:</th>
                        <th>${{ number_format($totalSpent,2) }}</th>
                        <th></th>
                    </tr>
                    <tr>
                        <th colspan="5" class="text-end">Remaining:</th>
                        <th>${{ number_format($remaining,2) }}</th>
                        <th></th>
                    </tr>
                </tfoot>
            </table>
        </div>
        @else
            <p class="text-muted">No budget items added yet.</p>
        @endif
    </div>
</div>


                    <div class="mt-4 text-end">
                        <a href="{{ route('dashboard.index') }}" class="btn btn-outline-secondary">
                            ← Back to Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<style>

.info-row {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #f1f1f1;
    font-size: 14px;
}

.info-row:last-child {
    border-bottom: none;
}

.budget-box {
    padding: 18px;
    border-radius: 12px;
    text-align: center;
    box-shadow: inset 0 0 0 1px rgba(0,0,0,0.03);
}

.budget-box small {
    color: #6c757d;
    display: block;
    margin-bottom: 6px;
}

.budget-box h5 {
    font-weight: 700;
    margin: 0;
}

.card {
    border-radius: 14px;
}

.table td, .table th {
    vertical-align: middle;
}

.table thead th {
    font-weight: 700;
    font-size: 14px;
}

.table tfoot th {
    font-weight: 700;
    background: #f8f9fa;
    font-size: 14px;
}

.table tbody td {
    font-size: 13px;
}

</style>
@endsection
