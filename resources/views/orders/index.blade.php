<x-app-layout>
<div class="bg-gray-100 min-h-screen w-full">

<div class="w-full px-6 py-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Orders</h2>

        <a href="{{ route('orders.create') }}"
           style="background-color:#032289;"
           class="text-white px-6 py-2 rounded">
            Add Order
        </a>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded shadow overflow-hidden">

        <table class="w-full">

            <thead style="background-color:#032289;" class="text-white">
                <tr>
                    <th class="p-4">Customer</th>
                    <th>Shoe</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $order)
                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4">{{ $order->customer_name }}</td>
                    <td>{{ $order->shoe->name }}</td>
                    <td>{{ $order->quantity }}</td>
                    <td>Php{{ number_format($order->total_cost, 2) }}</td>
                    <td>{{ $order->order_date }}</td>
                    <td>{{ $order->order_status }}</td>

                    <td class="flex gap-2 p-2">

                        <a href="{{ route('orders.edit', $order->id) }}"
                           class="text-blue-600">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('orders.destroy', $order->id) }}"
                              onsubmit="return confirm('Delete this order?')">

                            @csrf
                            @method('DELETE')

                            <button class="text-red-600">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>

</div>
</x-app-layout>