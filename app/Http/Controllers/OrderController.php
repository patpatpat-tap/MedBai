<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Pharmacy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load('items.medicine', 'pharmacy', 'rider');
        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Cart is empty');
        }

        $items = collect($cart)->map(function ($line) {
            $medicine = Medicine::find($line['medicine_id']);
            return [
                'medicine' => $medicine,
                'quantity' => $line['quantity'],
                'unit_price' => $line['unit_price'],
                'line_total' => $line['quantity'] * $line['unit_price'],
            ];
        });
        $subtotal = $items->sum('line_total');
        $discount = 0;
        $delivery_fee = 0;
        $total = $subtotal - $discount + $delivery_fee;

        return view('checkout.index', compact('items', 'subtotal', 'discount', 'delivery_fee', 'total'));
    }

    public function place(Request $request)
    {
        $request->validate([
            'delivery_address' => 'required|string|max:255',
        ]);

        $cart = $request->session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index');
        }

        $user = $request->user();

        return DB::transaction(function () use ($request, $cart, $user) {
            $items = collect($cart);
            $subtotal = $items->reduce(fn ($c, $l) => $c + ($l['quantity'] * $l['unit_price']), 0);
            $discount = 0;
            $delivery_fee = 0;
            $total = $subtotal - $discount + $delivery_fee;

            $pharmacy = Pharmacy::first();

            $order = Order::create([
                'user_id' => $user?->id ?? 1,
                'pharmacy_id' => $pharmacy?->id,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'delivery_fee' => $delivery_fee,
                'total' => $total,
                'delivery_address' => $request->input('delivery_address'),
            ]);

            foreach ($items as $line) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'medicine_id' => $line['medicine_id'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $line['unit_price'],
                    'line_total' => $line['quantity'] * $line['unit_price'],
                ]);
            }

            $request->session()->forget('cart');

            return redirect()->route('orders.show', $order);
        });
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Order $order)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        //
    }
}
