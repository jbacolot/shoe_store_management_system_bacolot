<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('order')->get();

        return view('payments.index', compact('payments'));
    }

    public function create()
    {
        $orders = Order::with('shoe')->get();

        return view('payments.create', compact('orders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required',
            'amount_paid' => 'required|numeric',
            'payment_method' => 'nullable',
            'payment_date' => 'nullable',
        ]);

        $order = Order::findOrFail($request->order_id);

        $remaining = $order->total_cost - $request->amount_paid;

        // PAYMENT STATUS LOGIC(auto computed)
        if ($request->amount_paid <= 0) {
            $status = 'Unpaid';
        } elseif ($request->amount_paid < $order->total_cost) {
            $status = 'Partial';
        } else {
            $status = 'Paid';
        }

        Payment::create([
            'order_id' => $order->id,
            'amount_paid' => $request->amount_paid,
            'remaining_balance' => $remaining,
            'payment_method' => $request->payment_method,
            'payment_date' => $request->payment_date,
            'payment_status' => $status,
        ]);

        return redirect()->route('payments.index')
            ->with('success', 'Payment created successfully');
    }

    public function edit(Payment $payment)
    {
        return view('payments.edit', compact('payment'));
    }

    public function update(Request $request, Payment $payment)
    {
        $request->validate([
            'amount_paid' => 'required|numeric',
            'payment_method' => 'nullable',
            'payment_date' => 'nullable',
        ]);

        $order = $payment->order;

        $remaining = $order->total_cost - $request->amount_paid;

        // PAYMENT STATUS
        if ($request->amount_paid <= 0) {
            $status = 'Unpaid';
        } elseif ($request->amount_paid < $order->total_cost) {
            $status = 'Partial';
        } else {
            $status = 'Paid';
        }

        $payment->update([
            'amount_paid' => $request->amount_paid,
            'remaining_balance' => $remaining,
            'payment_method' => $request->payment_method,
            'payment_date' => $request->payment_date,
            'payment_status' => $status,
        ]);

        return redirect()->route('payments.index')
            ->with('success', 'Payment updated successfully');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Payment deleted successfully');
    }
}