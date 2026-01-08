@extends('layouts.app')

@section('title','Work Plan Analytics')

@section('content')
<div class="container my-4">

<h3 class="mb-4">📊 Work Plan Analytics Dashboard</h3>

<!-- Filter -->
<form method="GET" class="mb-4">
    <select name="department_id" class="form-select w-auto d-inline">
        <option value="">All Departments</option>
        @foreach(\App\Models\Department::all() as $d)
            <option value="{{ $d->id }}" @selected(request('department_id')==$d->id)>
                {{ $d->name }}
            </option>
        @endforeach
    </select>
    <button class="btn btn-primary btn-sm">Filter</button>
</form>

<div class="row g-4">

    <div class="col-md-6">
        <div class="card p-3">
            <h6>Planned vs Achieved</h6>
            <canvas id="progressChart"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6>Budget Usage</h6>
            <canvas id="budgetChart"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6>Risk Levels</h6>
            <canvas id="riskChart"></canvas>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3">
            <h6>Monthly Trend</h6>
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>

</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
new Chart(document.getElementById('progressChart'), {
    type:'bar',
    data:{
        labels:['Planned','Achieved'],
        datasets:[{
            data:[{{ $planned }}, {{ $achieved }}],
            backgroundColor:['#0d6efd','#198754']
        }]
    }
});

new Chart(document.getElementById('budgetChart'), {
    type:'pie',
    data:{
        labels:['Used','Remaining'],
        datasets:[{
            data:[
                {{ $budgetUsed }},
                {{ $budgetAllocated - $budgetUsed }}
            ],
            backgroundColor:['#dc3545','#198754']
        }]
    }
});

new Chart(document.getElementById('riskChart'), {
    type:'doughnut',
    data:{
        labels:['Low','Medium','High'],
        datasets:[{
            data:[
                {{ $risk['Low'] }},
                {{ $risk['Medium'] }},
                {{ $risk['High'] }}
            ],
            backgroundColor:['#198754','#ffc107','#dc3545']
        }]
    }
});

new Chart(document.getElementById('monthlyChart'), {
    type:'line',
    data:{
        labels: {!! json_encode($monthly->keys()) !!},
        datasets:[
            {label:'Planned', data:{!! json_encode($monthly->pluck('planned')) !!}},
            {label:'Achieved', data:{!! json_encode($monthly->pluck('achieved')) !!}},
            {label:'Budget Used', data:{!! json_encode($monthly->pluck('budget')) !!}},
        ]
    }
});
</script>
@endsection
