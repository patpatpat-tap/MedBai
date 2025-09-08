<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cart = $request->session()->get('cart', []);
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

        return view('cart.index', compact('items', 'subtotal', 'discount', 'delivery_fee', 'total'));
    }

    public function add(Request $request, Medicine $medicine)
    {
        $qty = max(1, (int)$request->input('quantity', 1));
        $cart = $request->session()->get('cart', []);
        $updated = false;
        foreach ($cart as &$existing) {
            if ($existing['medicine_id'] === $medicine->id) {
                $existing['quantity'] += $qty;
                $updated = true;
                break;
            }
        }
        if (!$updated) {
            $cart[] = [
                'medicine_id' => $medicine->id,
                'quantity' => $qty,
                'unit_price' => (float)$medicine->price,
            ];
        }

        $request->session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Added to cart');
    }

    public function remove(Request $request, Medicine $medicine)
    {
        $cart = collect($request->session()->get('cart', []))
            ->reject(fn ($line) => $line['medicine_id'] === $medicine->id)
            ->values()
            ->all();
        $request->session()->put('cart', $cart);
        return redirect()->route('cart.index');
    }
}
