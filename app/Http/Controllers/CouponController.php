<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;

class CouponController extends Controller
{
    public function validateAndPrice(Request $request)
    {
        $data = $request->validate([
            'code'         => ['required', 'string', 'max:50'],
            'product_id'   => ['required', 'integer'],
            'subtotal'     => ['required', 'integer', 'min:0'],
            'package_type' => ['required', 'in:sharing,private'],
            'email'        => ['nullable', 'email'], // optional; kalau ada, bagus utk limit per user
        ]);

        // cari case-insensitive
        $code = mb_strtoupper(trim($data['code']));
        $coupon = Coupon::whereRaw('UPPER(code)=?', [$code])->first();

        if (!$coupon) {
            return response()->json(['ok' => false, 'message' => 'Kupon tidak ditemukan.'], 404);
        }

        $email = $data['email'] ?? (Auth::user()->email ?? '');

        $res = $coupon->validateFor(
            productId: (int)$data['product_id'],
            subtotal: (int)$data['subtotal'],
            packageType: $data['package_type'],
            customerEmail: (string)$email
        );

        if (!$res['ok']) {
            return response()->json([
                'ok'      => false,
                'message' => $res['message'] ?? 'Kupon tidak valid atau tidak berlaku.'
            ], 422);
        }

        // bisa di-load karena sudah ada relasi product()
        $coupon->load('product:id,name');

        return response()->json([
            'ok'      => true,
            'coupon'  => [
                'id'    => $coupon->id,
                'code'  => $coupon->code,
                'type'  => $coupon->type,
                'value' => (int)$coupon->value,
                'applies_to' => $coupon->applies_to ?: 'both',
                'product' => $coupon->product ? ['id' => $coupon->product->id, 'name' => $coupon->product->name] : null,
            ],
            'pricing' => [
                'subtotal' => (int)$data['subtotal'],
                'discount' => (int)$res['discount'],
                'total'    => (int)$res['total'],
            ],
        ]);
    }
}
