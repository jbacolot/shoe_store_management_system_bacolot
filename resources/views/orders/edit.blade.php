<x-app-layout>
<div class="bg-gray-100 min-h-screen w-full p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-6">Edit Order</h2>

    <form method="POST"
          action="{{ route('orders.update', $order->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label>Customer Name</label>
            <input type="text" name="customer_name"
                   value="{{ $order->customer_name }}"
                   class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label>Quantity</label>
            <input type="number" name="quantity"
                   value="{{ $order->quantity }}"
                   class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label>Status</label>
            <select name="order_status" class="w-full border p-2 rounded">

                <option value="Pending" {{ $order->order_status == 'Pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="Completed" {{ $order->order_status == 'Completed' ? 'selected' : '' }}>
                    Completed
                </option>

            </select>
        </div>

        <button style="background-color:#032289;"
                class="text-white px-6 py-2 rounded">
            Update Order
        </button>

    </form>

</div>

</div>
</x-app-layout>