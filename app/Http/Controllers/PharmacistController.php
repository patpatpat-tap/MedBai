<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Prescription;
use Illuminate\Http\Request;

class PharmacistController extends Controller
{
    public function dashboard()
    {
        $pendingPrescriptions = Prescription::where('status', 'pending')->latest()->paginate(10);
        $orders = Order::latest()->paginate(10);
        return view('pharmacist.dashboard', compact('pendingPrescriptions', 'orders'));
    }

    public function review(Prescription $prescription)
    {
        return view('pharmacist.review', compact('prescription'));
    }

    public function updateStatus(Request $request, Prescription $prescription)
    {
        $data = $request->validate([
            'status' => 'required|in:approved,rejected',
            'remarks' => 'nullable|string',
        ]);
        $prescription->update($data);
        return redirect()->route('pharmacist.dashboard')->with('success', 'Prescription updated');
    }
}
