<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\CustomOrder;
use Illuminate\Http\Request;

class CustomOrderController extends Controller
{
    public function index()
    {
        $orders = CustomOrder::where('user_id', auth()->id())->latest()->get();

        return view('user.custom.index', compact('orders'));
    }

    public function create()
    {
        return view('user.custom.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'material'        => 'required|string|max:100',
            'color'           => 'required|string|max:100',
            'shape'           => 'required|string|max:100',
            'accessory'       => 'nullable|string|max:200',
            'description'     => 'required|string',
            'reference_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = [
            'user_id'     => auth()->id(),
            'material'    => $request->material,
            'color'       => $request->color,
            'shape'       => $request->shape,
            'accessory'   => $request->accessory,
            'description' => $request->description,
        ];

        if ($request->hasFile('reference_image')) {
            $data['reference_image'] = $request->file('reference_image')
                ->store('custom_references', 'public');
        }

        $order = CustomOrder::create($data);

        return redirect()->route('custom-orders.index')
            ->with('success', 'Custom order berhasil dikirim! No: ' . $order->order_number);
    }
}