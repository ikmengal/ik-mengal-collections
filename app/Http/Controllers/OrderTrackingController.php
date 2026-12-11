<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function confirmation(string $orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->with('items')->firstOrFail();
        return view('pages.order-confirmation', compact('order'));
    }

    public function index(Request $request)
    {
        $order = null;
        if ($request->filled('order_number')) {
            $query = Order::where('order_number', $request->string('order_number')->trim());
            if ($request->filled('email')) {
                $query->where('email', $request->string('email')->trim());
            }
            $order = $query->with('items')->first();
            if (! $order) {
                return view('pages.track-order', ['order' => null])
                    ->withErrors(['order_number' => 'No order was found with those details. Please check your order number and email.']);
            }
        }

        return view('pages.track-order', compact('order'));
    }
}
