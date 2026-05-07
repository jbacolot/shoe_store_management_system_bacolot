<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Shoe;
use App\Models\Payment;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('shoe')->get();

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $shoes = Shoe::all();

        return view('orders.create', compact('shoes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'shoe_id' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        $shoe = Shoe::findOrFail($request->shoe_id);

        if ($shoe->stock <= 0) {
             return redirect()->back()->with('error', 'This shoe is OUT OF STOCK');
            }

        if ($request->quantity > $shoe->stock) {
             return redirect()->back()->with('error', 'Not enough stock available');
         }
        $total = $shoe->price * $request->quantity;

        // CREATE ORDER
        $order = Order::create([
            'customer_name' => $request->customer_name,
            'shoe_id' => $request->shoe_id,
            'quantity' => $request->quantity,
            'order_date' => now(),
            'total_cost' => $total,
            'order_status' => 'Pending',
        ]);

        // REDUCE STOCK
        $shoe->stock -= $request->quantity;

        if ($shoe->stock < 0) {
            $shoe->stock = 0;
        }

        $shoe->save();

        // AUTO PAYMENT
        Payment::create([
            'order_id' => $order->id,
            'amount_paid' => 0,
            'remaining_balance' => $total,
            'payment_method' => null,
            'payment_date' => null,
            'payment_status' => 'Unpaid',
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Order created successfully');
    }

    public function destroy(Order $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully');
    }
}