@extends('layouts.app')

@section('title', 'Work Plan Overview')

@section('content')
<div class="container my-4">
    <h2 class="mb-4">📊 Work Plan Overview - All Activities</h2>

    <div class="row g-3">
        @foreach($activities as $activity)
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100 hover-scale">
                <div class="card-body d-flex flex-column justify-content-between">
                    <div>
                        <h5 class="fw-bold">{{ $activity->name }}</h5>
                        <small class="text-muted">Code: {{ $activity->code }}</small>
                        <p class="mt-2 mb-1"><strong>Department:</strong> {{ $activity->department->name }}</p>

                        <!-- Progress Bar -->
                        <div class="mb-2">
                            @php
                                $totalPlanned = $activity->workPlans->sum('planned');
                                $totalAchieved = $activity->workPlans->sum('achieved');
                                $progress = $totalPlanned > 0 ? round(($totalAchieved/$totalPlanned)*100) : 0;
                            @endphp
                            <small>Progress: {{ $progress }}%</small>
                            <div class="progress" style="height:12px;">
                                <div class="progress-bar 
                                    {{ $progress == 100 ? 'bg-success' : ($progress >= 50 ? 'bg-info' : 'bg-warning') }}"
                                    style="width:{{ $progress }}%"></div>
                            </div>
                        </div>

                        <p class="mb-0">
                            <strong>Budget Used:</strong> ${{ number_format($activity->amount_used,2) }} /
                            ${{ number_format($activity->budget->amount_allocated,2) }}
                        </p>
                    </div>

                    <a href="{{ route('work-plan.show', $activity->id) }}" class="btn btn-primary mt-3 w-100">
                        View Work Plan
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<style>
.hover-scale:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    transition: all 0.3s ease-in-out;
}
.progress-bar { font-size: 10px; font-weight: 600; }
</style>
@endsection
