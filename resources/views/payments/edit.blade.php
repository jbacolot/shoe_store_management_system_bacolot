<x-app-layout>
<div class="bg-gray-100 min-h-screen w-full p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-6">Update Payment</h2>

    <form method="POST"
          action="{{ route('payments.update', $payment->id) }}">
        @csrf
        @method('PUT')

        <!-- AMOUNT -->
        <div class="mb-4">
            <label>Amount Paid</label>
            <input type="number" step="0.01"
                   name="amount_paid"
                   value="{{ $payment->amount_paid }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- METHOD -->
        <div class="mb-4">
            <label>Payment Method</label>
            <input type="text"
                   name="payment_method"
                   value="{{ $payment->payment_method }}"
                   class="w-full border p-2 rounded">
        </div>

        <!-- DATE -->
        <div class="mb-4">
            <label>Payment Date</label>
            <input type="date"
                   name="payment_date"
                   value="{{ $payment->payment_date }}"
                   class="w-full border p-2 rounded">
        </div>

        <button style="background-color:#032289;"
                class="text-white px-6 py-2 rounded">
            Update Payment
        </button>

    </form>

</div>

</div>
</x-app-layout>