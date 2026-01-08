@extends('layouts.app')

@section('title', 'Work Plan - ' . $activity->name)

@section('content')
<div class="container my-4">

    <h2 class="mb-4">📋 Work Plan: {{ $activity->name }}</h2>

    @foreach($activity->workPlans as $plan)
    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <!-- Indicator / Output / Outcome / Goal -->
            <div class="row mb-3">
                <div class="col-md-3"><strong>Indicator:</strong> {{ $plan->indicator }}</div>
                <div class="col-md-2"><strong>Output:</strong> {{ $plan->output ?? $plan->achieved.'/'.$plan->planned }}</div>
                <div class="col-md-3"><strong>Outcome:</strong> {{ $plan->outcome ?? '-' }}</div>
                <div class="col-md-4"><strong>Goal:</strong> {{ $plan->goal ?? '-' }}</div>
            </div>

            <!-- Timeline / Progress -->
            @php
                $progressPercent = $plan->planned > 0 ? round(($plan->achieved / $plan->planned)*100) : 0;
                $remaining = $plan->planned - $plan->achieved;
                $remainingBudget = $plan->budget_allocated - $plan->budget_used;
            @endphp
            <div class="mb-3">
                <small>Progress: {{ $progressPercent }}%</small>
                <div class="progress" style="height: 16px;">
                    <div class="progress-bar 
                        {{ $progressPercent==100 ? 'bg-success' : ($progressPercent>=50 ? 'bg-info' : 'bg-warning') }}"
                        style="width: {{ $progressPercent }}%;">
                    </div>
                </div>
            </div>

            <!-- Budget Tracking -->
            <div class="row mb-3 text-center">
                <div class="col-md-4">
                    <div class="p-2 bg-light rounded">
                        <small>Planned Budget</small>
                        <h5>${{ number_format($plan->budget_allocated,2) }}</h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-2 bg-warning bg-opacity-10 rounded">
                        <small>Budget Used</small>
                        <h5>${{ number_format($plan->budget_used,2) }}</h5>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="p-2 bg-success bg-opacity-10 rounded">
                        <small>Remaining Budget</small>
                        <h5>${{ number_format($remainingBudget,2) }}</h5>
                    </div>
                </div>
            </div>

            <!-- Activities Status -->
            <div class="mb-3">
                <small>Remaining Activities: {{ $remaining }}</small>
                <div class="progress" style="height: 12px;">
                    <div class="progress-bar bg-danger" style="width: {{ 100-$progressPercent }}%"></div>
                </div>
            </div>

            <!-- Comment Section -->
            <div class="mb-2">
                <strong>Comment:</strong>
                <p>{{ $plan->comment ?? 'No comment provided.' }}</p>
            </div>

        </div>
    </div>
    @endforeach

</div>

<style>
.progress { height: 16px; margin-bottom: 8px; }
.progress-bar { font-size: 12px; font-weight: 700; text-align: center; }
</style>

@endsection
