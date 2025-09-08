<?php

namespace App\Http\Controllers;

use App\Models\Order;

class TrackingController extends Controller
{
    public function show(Order $order)
    {
        $order->load('rider', 'pharmacy');
        return view('tracking.show', compact('order'));
    }
}
