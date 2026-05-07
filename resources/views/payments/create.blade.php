<x-app-layout>
<div class="bg-gray-100 min-h-screen w-full p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-6">Add Payment</h2>

    <form method="POST" action="{{ route('payments.store') }}">
        @csrf

        <!-- ORDER -->
        <div class="mb-4">
            <label>Order</label>
            <select name="order_id" class="w-full border p-2 rounded">

                @foreach($orders as $order)
                    <option value="{{ $order->id }}">
                        {{ $order->customer_name }} - {{ $order->shoe->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- AMOUNT -->
        <div class="mb-4">
            <label>Amount Paid</label>
            <input type="number" step="0.01"
                   name="amount_paid"
                   class="w-full border p-2 rounded">
        </div>

        <!-- METHOD -->
        <div class="mb-4">
            <label>Payment Method</label>
            <input type="text"
                   name="payment_method"
                   class="w-full border p-2 rounded">
        </div>

        <!-- DATE -->
        <div class="mb-4">
            <label>Payment Date</label>
            <input type="date"
                   name="payment_date"
                   class="w-full border p-2 rounded">
        </div>

        <button style="background-color:#032289;"
                class="text-white px-6 py-2 rounded">
            Save Payment
        </button>

    </form>

</div>

</div>
</x-app-layout>