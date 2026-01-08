<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BudgetItem;

class BudgetItemController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'activity_id' => 'required|exists:activities,id',
            'item_name'   => 'required|string',
            'unit'        => 'required|string',
            'quantity'    => 'required|numeric',
            'periods'     => 'required|numeric',
            'unit_cost'   => 'required|numeric',
            'proof_of_payment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $total = $request->quantity * $request->periods * $request->unit_cost;

        $path = null;
        if($request->hasFile('proof_of_payment')){
            $path = $request->file('proof_of_payment')->store('proofs', 'public');
        }

        BudgetItem::create([
            'activity_id' => $request->activity_id,
            'item_name'   => $request->item_name,
            'unit'        => $request->unit,
            'quantity'    => $request->quantity,
            'periods'     => $request->periods,
            'unit_cost'   => $request->unit_cost,
            'total_cost'  => $total,
            'proof_of_payment' => $path,
        ]);

        return back()->with('success','Budget item added successfully');
    }
}
