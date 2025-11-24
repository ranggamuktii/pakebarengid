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
            'email'        => ['nullable', 'email'],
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
            customerEmail: (string)$email
        );

        if (!$res['ok']) {
            return response()->json([
                'ok'      => false,
                'message' => $res['message'] ?? 'Kupon tidak valid atau tidak berlaku.'
            ], 422);
        }

        $coupon->load('products:id,name');

        return response()->json([
            'ok'      => true,
            'coupon'  => [
                'id'            => $coupon->id,
                'code'          => $coupon->code,
                'type'          => $coupon->type,
                'value'         => (int)$coupon->value,
                'is_global'     => (bool) $coupon->is_global,
                'products'      => $coupon->is_global ? null : $coupon->products->map(fn($p) => ['id' => $p->id, 'name' => $p->name])->values(),
                'feature_badge' => $coupon->feature_badge,
            ],
            'pricing' => [
                'subtotal' => (int)$data['subtotal'],
                'discount' => (int)$res['discount'],
                'total'    => (int)$res['total'],
            ],
        ]);
    }
}
