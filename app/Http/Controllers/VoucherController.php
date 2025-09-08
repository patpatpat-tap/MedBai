<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function validateVoucher(Request $request)
    {
        $code = $request->input('code');
        $voucher = Voucher::where('code', $code)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereRaw('times_used < usage_limit');
            })
            ->first();

        if (!$voucher) {
            return response()->json(['valid' => false, 'message' => 'Invalid voucher code']);
        }

        return response()->json([
            'valid' => true,
            'voucher' => [
                'id' => $voucher->id,
                'code' => $voucher->code,
                'type' => $voucher->type,
                'value' => $voucher->value,
            ]
        ]);
    }

    public function applyVoucher(Request $request)
    {
        $code = $request->input('code');
        $subtotal = (float) $request->input('subtotal', 0);

        $voucher = Voucher::where('code', $code)
            ->where('is_active', true)
            ->where(function ($query) {
                $query->whereNull('starts_at')
                    ->orWhere('starts_at', '<=', now());
            })
            ->where(function ($query) {
                $query->whereNull('ends_at')
                    ->orWhere('ends_at', '>=', now());
            })
            ->where(function ($query) {
                $query->whereNull('usage_limit')
                    ->orWhereRaw('times_used < usage_limit');
            })
            ->first();

        if (!$voucher) {
            return response()->json(['success' => false, 'message' => 'Invalid voucher code']);
        }

        $discount = 0;
        if ($voucher->type === 'percent') {
            $discount = ($subtotal * $voucher->value) / 100;
        } else {
            $discount = min($voucher->value, $subtotal);
        }

        return response()->json([
            'success' => true,
            'discount' => $discount,
            'voucher_id' => $voucher->id
        ]);
    }
}
