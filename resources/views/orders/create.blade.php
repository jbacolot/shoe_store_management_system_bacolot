<x-app-layout>

@if(session('error'))
    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
        {{ session('error') }}
    </div>
@endif
<div class="bg-gray-100 min-h-screen w-full p-6">

<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-2xl font-bold mb-6">Create Order</h2>

    <form method="POST" action="{{ route('orders.store') }}">
        @csrf

        <div class="mb-4">
            <label>Customer Name</label>
            <input type="text" name="customer_name"
                   class="w-full border p-2 rounded">
        </div>

        <div class="mb-4">
            <label>Shoe</label>
            <select name="shoe_id" class="w-full border p-2 rounded">
                @foreach($shoes as $shoe)
                    <option value="{{ $shoe->id }}">
                        {{ $shoe->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label>Quantity</label>
            <input type="number" name="quantity"
                   class="w-full border p-2 rounded">
        </div>

        <button style="background-color:#032289;"
                class="text-white px-6 py-2 rounded">
            Save Order
        </button>

    </form>

</div>

</div>
</x-app-layout>