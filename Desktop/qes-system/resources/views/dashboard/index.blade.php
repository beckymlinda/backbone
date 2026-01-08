@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="dashboard-container">

    <!-- =================== HEADER =================== -->
    <div class="dashboard-header">
        <div>
            <h2>Programme Performance Dashboard</h2>
            <p>Live overview of all activities, budgets and progress</p>
        </div>
    </div>

    <!-- =================== KPI ROW =================== -->
    <div class="kpi-grid">

        <div class="kpi-card blue">
            <span>Total Activities</span>
            <h2>{{ $total }}</h2>
        </div>

        <div class="kpi-card green">
            <span>Completed</span>
            <h2>{{ $completed }}</h2>
            <small>{{ $total > 0 ? round(($completed/$total)*100) : 0 }}%</small>
        </div>

        <div class="kpi-card orange">
            <span>Pending</span>
            <h2>{{ $pending }}</h2>
            <small>{{ $total > 0 ? round(($pending/$total)*100) : 0 }}%</small>
        </div>

        <div class="kpi-card dark">
            <span>Total Budget</span>
            <h2>MWK{{ number_format($totalBudget,2) }}</h2>
            <small>Remaining: MWK{{ number_format($remainingBudget,2) }}</small>
        </div>

    </div>


    <!-- =================== BUDGET ANALYTICS =================== -->
    <div class="analytics-grid">

        <div class="analytics-card">
            <h5>Budget Utilization</h5>

            <div class="budget-row">
                <label>Total Budget</label>
                <span>MWK{{ number_format($totalBudget,2) }}</span>
            </div>

            <div class="budget-row">
                <label>Used</label>
                <span class="used">MWK{{ number_format($usedBudget,2) }}</span>
            </div>

            <div class="budget-row">
                <label>Remaining</label>
                <span class="remaining">MWK{{ number_format($remainingBudget,2) }}</span>
            </div>

            <div class="progress mt-3">
                <div class="progress-bar bg-primary"
                     style="width: {{ $totalBudget > 0 ? ($usedBudget/$totalBudget)*100 : 0 }}%">
                </div>
            </div>
        </div>

        <div class="analytics-card">
            <h5>Activities by Department</h5>
            @foreach($activitiesPerDept as $dept => $count)
                <div class="dept-row">
                    <span>{{ $dept }}</span>
                    <span class="badge">{{ $count }}</span>
                </div>
            @endforeach
        </div>

        <div class="analytics-card">
            <h5>Progress Distribution</h5>
            @foreach($progressBuckets as $range => $count)
                <div class="dept-row">
                    <span>{{ $range }}</span>
                    <span class="badge">{{ $count }}</span>
                </div>
            @endforeach
        </div>

    </div>


    <!-- =================== ACTIVITIES =================== -->
   <h4 class="section-title">Programme Performance</h4>

<div class="activity-analytics-grid">
@foreach($activities as $activity)


<div class="activity-panel">

    <!-- Top row -->
    <div class="panel-top">
        <div>
            <span class="code">{{ $activity->code }}</span>
            <h5>{{ $activity->name }}</h5>
            <small>{{ $activity->department->name }}</small>
        </div>

        <div class="status 
            {{ $activity->status=='Completed'?'done':($activity->status=='In Progress'?'active':'pending') }}">
            {{ $activity->status }}
        </div>
    </div>

    <!-- Metrics -->
    <div class="panel-metrics">
        <div>
            <label>Allocated</label>
            <strong>${{ number_format($activity->budget->amount_allocated,2) }}</strong>
        </div>
        <div>
            <label>Used</label>
            <strong>${{ number_format($activity->amount_used,2) }}</strong>
        </div>
        <div>
            <label>Remaining</label>
            <strong>${{ number_format($activity->remaining,2) }}</strong>
        </div>
    </div>

    <!-- Progress -->
    <div class="panel-progress">
        <div class="progress-label">
            <span>Execution</span>
            <span>{{ $activity->progress }}%</span>
        </div>
        <div class="progress">
            <div class="progress-bar 
                {{ $activity->progress >= 90 ? 'bg-success' : ($activity->progress >= 50 ? 'bg-warning' : 'bg-danger') }}"
                 style="width: {{ $activity->progress }}%">
            </div>
        </div>
    </div>

    <!-- CTA -->
    <div class="panel-footer">
        <a href="{{ route('dashboard.show',$activity->id) }}">View Full Financials →</a>
    </div>

</div>

@endforeach
</div>


</div>
<style>
.activity-analytics-grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(420px,1fr));
    gap:30px;
    margin-top:30px;
}

.activity-panel{
    background:white;
    border-radius:18px;
    padding:28px;
    box-shadow:0 10px 40px rgba(0,0,0,0.05);
    display:flex;
    flex-direction:column;
    transition:all .3s ease;
}

.activity-panel:hover{
    transform:translateY(-6px);
    box-shadow:0 20px 60px rgba(0,0,0,0.08);
}

.panel-top{
    display:flex;
    justify-content:space-between;
    align-items:start;
    margin-bottom:25px;
}

.panel-top h5{
    font-weight:700;
    margin-top:5px;
}

.code{
    color:#3b82f6;
    font-weight:700;
    font-size:13px;
}

.status{
    padding:6px 14px;
    border-radius:20px;
    font-weight:700;
    font-size:13px;
}

.status.done{background:#dcfce7;color:#166534;}
.status.active{background:#fef3c7;color:#92400e;}
.status.pending{background:#e5e7eb;color:#374151;}

.panel-metrics{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    text-align:center;
    margin-bottom:25px;
}

.panel-metrics label{
    display:block;
    font-size:13px;
    color:#6b7280;
}

.panel-metrics strong{
    font-size:18px;
    color:#111827;
}

.panel-progress{
    margin-bottom:20px;
}

.progress-label{
    display:flex;
    justify-content:space-between;
    font-weight:700;
    font-size:14px;
    margin-bottom:8px;
}

.panel-footer{
    text-align:right;
    margin-top:auto;
}

.panel-footer a{
    font-weight:700;
    color:#2563eb;
    text-decoration:none;
}

    .dashboard-container{
    max-width: 1450px;
    margin: auto;
    padding: 30px;
    background:#f6f8fb;
}

.dashboard-header h2{
    font-weight:700;
    margin-bottom:5px;
}

.kpi-grid{
    display:grid;
    grid-template-columns: repeat(auto-fit,minmax(220px,1fr));
    gap:25px;
    margin:30px 0;
}

.kpi-card{
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.kpi-card h2{
    font-size:32px;
    font-weight:700;
}

.kpi-card.blue{border-left:6px solid #3b82f6;}
.kpi-card.green{border-left:6px solid #22c55e;}
.kpi-card.orange{border-left:6px solid #f59e0b;}
.kpi-card.dark{border-left:6px solid #111827;}

.analytics-grid{
    display:grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap:25px;
    margin-bottom:40px;
}

.analytics-card{
    background:white;
    padding:25px;
    border-radius:16px;
    box-shadow:0 8px 25px rgba(0,0,0,0.05);
}

.budget-row,.dept-row{
    display:flex;
    justify-content:space-between;
    margin:12px 0;
    font-weight:600;
}

.badge{
    background:#e5edff;
    color:#2563eb;
    padding:6px 12px;
    border-radius:20px;
}

.activity-grid{
    display:grid;
    grid-template-columns: repeat(auto-fill,minmax(320px,1fr));
    gap:25px;
}

.activity-tile{
    background:white;
    border-radius:18px;
    box-shadow:0 10px 30px rgba(0,0,0,0.05);
    display:flex;
    flex-direction:column;
}

.tile-header{
    padding:15px 20px;
    display:flex;
    justify-content:space-between;
    color:white;
    font-weight:700;
}

.tile-header.green{background:#22c55e;}
.tile-header.orange{background:#f59e0b;}
.tile-header.gray{background:#6b7280;}

.tile-body{
    padding:20px;
    flex:1;
}

.tile-budget{
    display:grid;
    grid-template-columns:1fr 1fr 1fr;
    gap:10px;
    margin-top:15px;
}

.tile-footer{
    padding:15px;
    text-align:center;
    background:#f1f5f9;
    border-radius:0 0 18px 18px;
}

.tile-footer a{
    font-weight:700;
    text-decoration:none;
    color:#2563eb;
}

</style>
@endsection
