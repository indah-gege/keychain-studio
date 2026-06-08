<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use Illuminate\Http\Request;

class CustomOrderController extends Controller
{
    public function index()
    {
        $orders = CustomOrder::with('user')->latest()->paginate(20);

        return view('admin.customorder', compact('orders'));
    }

    public function show(CustomOrder $customOrder)
    {
        $customOrder->load('user');

        return view('admin.customshow', compact('customOrder'));
    }

    public function update(Request $request, CustomOrder $customOrder)
    {
        $request->validate([
            // allowed status values must match the options in the view
            'status'          => 'required|in:pending,approved,rejected,completed',
            'estimated_price' => 'nullable|numeric|min:0',
            'admin_notes'     => 'nullable|string|max:1000',
        ]);

        $customOrder->update([
            'status'          => $request->status,
            'estimated_price' => $request->estimated_price,
            'admin_notes'     => $request->admin_notes,
        ]);

        return redirect()->route('admin.custom-orders.index')
                         ->with('success', 'Custom order berhasil diperbarui.');
    }
}