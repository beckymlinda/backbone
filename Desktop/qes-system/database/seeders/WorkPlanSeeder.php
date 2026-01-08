<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WorkPlan;

class WorkPlanSeeder extends Seeder
{
    public function run(): void
    {
        $workPlans = [
            [
                'activity_id' => 1,
                'indicator' => 'Prepare Budget Report Meetings',
                'planned' => 5,
                'achieved' => 5,
                'output' => '100% completed',
                'outcome' => 'Budget report delivered on time, improved planning',
                'goal' => 'Objective achieved',
                'comment' => '',
                'budget_allocated' => 5000,
                'budget_used' => 2000
            ],
            [
                'activity_id' => 2,
                'indicator' => 'Hire New Staff Interviews',
                'planned' => 3,
                'achieved' => 0,
                'output' => '0% done',
                'outcome' => 'Staff not yet hired',
                'goal' => 'Partially achieved',
                'comment' => 'Interviews delayed due to budget approvals',
                'budget_allocated' => 3000,
                'budget_used' => 0
            ],
            [
                'activity_id' => 3,
                'indicator' => 'Upgrade Servers',
                'planned' => 4,
                'achieved' => 2,
                'output' => '50% completed',
                'outcome' => 'Servers partially upgraded',
                'goal' => 'Objective partially achieved',
                'comment' => 'Some servers pending procurement',
                'budget_allocated' => 10000,
                'budget_used' => 4000
            ],
            [
                'activity_id' => 4,
                'indicator' => 'Organize Event',
                'planned' => 2,
                'achieved' => 2,
                'output' => '100% completed',
                'outcome' => 'Event successfully held',
                'goal' => 'Objective achieved',
                'comment' => '',
                'budget_allocated' => 4000,
                'budget_used' => 2000
            ],
            [
                'activity_id' => 5,
                'indicator' => 'Launch Ad Campaign',
                'planned' => 3,
                'achieved' => 1,
                'output' => '33% completed',
                'outcome' => 'Partial exposure of campaign',
                'goal' => 'Partially achieved',
                'comment' => 'Campaign phased due to limited budget',
                'budget_allocated' => 5000,
                'budget_used' => 2000
            ],
        ];

        foreach ($workPlans as $plan) {
            WorkPlan::create($plan);
        }
    }
}
