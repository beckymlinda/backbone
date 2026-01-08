<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'item_name',
        'unit',
        'quantity',
        'periods',
        'unit_cost',
        'total_cost',
        'proof_of_payment',
    ];

    public function activity()
    {
        return $this->belongsTo(Activity::class);
    }
}
