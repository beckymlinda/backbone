@extends('layouts.app')

@section('title', 'Work Plan - ' . $activity->name)

@section('content')
<div class="container my-4">

    <h2 class="mb-4">📋 Work Plan: {{ $activity->name }}</h2>

    <!-- Activity Summary -->
    <div class="row mb-4 g-3">
        <div class="col-md-4">
            <div class="card shadow-sm p-3 text-center">
                <small>Total Budget</small>
                <h5>${{ number_format($activity->budget->amount_allocated,2) }}</h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3 text-center">
                <small>Used Budget</small>
                <h5>${{ number_format($activity->amount_used,2) }}</h5>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3 text-center">
                <small>Remaining Budget</small>
                <h5>${{ number_format($activity->budget->amount_allocated - $activity->amount_used,2) }}</h5>
            </div>
        </div>
    </div>

    <!-- Work Plan Indicators -->
    <div class="accordion" id="workPlanAccordion">
        @foreach($activity->workPlans as $index => $plan)
        @php
            $progressPercent = $plan->progressPercent();
            $budgetPercent = $plan->budget_allocated > 0 ? round(($plan->budget_used / $plan->budget_allocated)*100) : 0;
            $progressClass = $progressPercent < 50 ? 'bg-danger' : ($progressPercent < 80 ? 'bg-warning' : 'bg-success');
            $budgetClass = $budgetPercent > 100 ? 'bg-danger' : 'bg-success';
            $remaining = $plan->remaining();
        @endphp

        <div class="accordion-item mb-2 shadow-sm">
            <h2 class="accordion-header" id="heading{{ $index }}">
                <button class="accordion-button {{ $index > 0 ? 'collapsed' : '' }}" type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapse{{ $index }}"
                        aria-expanded="{{ $index == 0 ? 'true' : 'false' }}"
                        aria-controls="collapse{{ $index }}">
                    {{ $plan->indicator }} — Progress: {{ $progressPercent }}%, Budget: {{ $budgetPercent }}%
                </button>
            </h2>

            <div id="collapse{{ $index }}" class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                 aria-labelledby="heading{{ $index }}" data-bs-parent="#workPlanAccordion">
                <div class="accordion-body">

                    <!-- Output / Outcome / Goal -->
                    <div class="row mb-2">
                        <div class="col-md-3"><strong>Output:</strong> {{ $plan->output ?? $plan->achieved.'/'.$plan->planned }}</div>
                        <div class="col-md-3"><strong>Outcome:</strong> {{ $plan->outcome ?? '-' }}</div>
                        <div class="col-md-3"><strong>Goal:</strong> {{ $plan->goal ?? '-' }}</div>
                        <div class="col-md-3"><strong>Remaining:</strong> {{ $remaining }}</div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mb-3">
                        <small>Progress</small>
                        <div class="progress" style="height:16px;">
                            <div class="progress-bar {{ $progressClass }}" style="width: {{ $progressPercent }}%">
                                {{ $progressPercent }}%
                            </div>
                        </div>
                        @if($progressPercent < 50)
                        <small class="text-danger">⚠ Under-performing</small>
                        @endif
                    </div>

                    <!-- Budget Usage -->
                    <div class="mb-3">
                        <small>Budget Usage</small>
                        <div class="progress" style="height:16px;">
                            <div class="progress-bar {{ $budgetClass }}" style="width: {{ $budgetPercent }}%">
                                {{ $budgetPercent }}%
                            </div>
                        </div>
                        @if($budgetPercent > 100)
                        <small class="text-danger">⚠ Budget Overrun!</small>
                        @endif
                    </div>

                    <!-- Monthly Breakdown -->
                    @if(!empty($plan->monthly_breakdown))
                    <div class="mt-3">
                        <h6>Monthly Progress</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($plan->monthly_breakdown as $month => $data)
                                @php
                                    $monthPercent = $data['planned'] > 0 ? round(($data['achieved'] / $data['planned']) * 100) : 0;
                                    $monthClass = $monthPercent < 50 ? 'bg-danger text-white' : ($monthPercent < 80 ? 'bg-warning' : 'bg-success text-white');
                                @endphp
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $month }}: {{ $data['achieved'] }}/{{ $data['planned'] }}
                                    <span class="badge {{ $monthClass }}">
                                        {{ $monthPercent }}%
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Comment -->
                    <div class="mt-3">
                        <strong>Comment:</strong>
                        <p>{{ $plan->comment ?? 'No comment provided.' }}</p>
                    </div>

                </div>
            </div>
        </div>
        @endforeach
    </div>

</div>

<style>
.accordion-button { font-weight: 600; }
.progress-bar { font-size: 12px; font-weight: 700; text-align: center; }
</style>
@endsection
