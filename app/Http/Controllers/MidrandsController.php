<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PHPUnit\Event\Code\Test;

class MidrandsController extends Controller
{
    public function pay(Request $request)
    {
        \Midtrans\Config::$serverKey = env('VITE_SERVER_KEY');
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $request['cart'] = json_decode($request['cart'][0], true);

        $TOTAL_PRICE = 0;
        foreach ($request->cart as $item) {
            if ($item['status'] == 'pending') {
                $val = (int)$item['foods']['price'] * (int)$item['quantity'];
                $TOTAL_PRICE = $val + $TOTAL_PRICE;
            }
        }

        $test = [
            'transaction_details' => [
                'order_id' => Str::random(10),
                'gross_amount' => $TOTAL_PRICE
            ],
            'customer_details' => [
                "first_name" =>  "Qorder",
                "last_name" =>  "qorder",
                "email" =>  "qorder@gmail.com",
                "phone" =>  "087841134561"
            ]
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($test);

        return response()->json(['token' => $snapToken]);
    }
}
