<x-app-layout>
<div class="bg-gray-100 min-h-screen w-full">

<div class="w-full px-6 py-6">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Payments</h2>
    </div>

    <!-- TABLE -->
    <div class="bg-white rounded shadow overflow-hidden">

        <table class="w-full">

            <thead style="background-color:#032289;" class="text-white">
                <tr>
                    <th class="p-4">Customer</th>
                    <th>Amount Paid</th>
                    <th>Balance</th>
                    <th>Method</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($payments as $payment)
                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4">
                        {{ $payment->order->customer_name }}
                    </td>

                    <td>
                        Php{{ number_format($payment->amount_paid, 2) }}
                    </td>

                    <td>
                        Php{{ number_format($payment->remaining_balance, 2) }}
                    </td>

                    <td>{{ $payment->payment_method ?? '-' }}</td>
                    <td>{{ $payment->payment_date ?? '-' }}</td>
                    <td>{{ $payment->payment_status }}</td>

                    <td>
                        <a href="{{ route('payments.edit', $payment->id) }}"
                           class="text-blue-600">
                            Edit
                        </a>
                    </td>

                </tr>
                @endforeach
            </tbody>

        </table>

    </div>

</div>

</div>
</x-app-layout>