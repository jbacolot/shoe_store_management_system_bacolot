<x-app-layout>

<div class="min-h-screen bg-gray-100 p-6">

    <div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

        <h2 class="text-2xl font-bold mb-6">
            Edit Shoe
        </h2>

        <form action="{{ route('shoes.update', $shoe->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <label>Shoe Name</label>

                    <input type="text"
                           name="name"
                           value="{{ $shoe->name }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label>Brand</label>

                    <input type="text"
                           name="brand"
                           value="{{ $shoe->brand }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label>Category</label>

                    <input type="text"
                           name="category"
                           value="{{ $shoe->category }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label>Color</label>

                    <input type="text"
                           name="color"
                           value="{{ $shoe->color }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label>Size</label>

                    <input type="number"
                           name="size"
                           value="{{ $shoe->size }}"
                           class="w-full border rounded p-2">
                </div>

                <div>
                    <label>Stock</label>

                    <input type="number"
                           name="stock"
                           value="{{ $shoe->stock }}"
                           class="w-full border rounded p-2">
                </div>

                <div class="col-span-2">
                    <label>Price</label>

                    <input type="number"
                           step="0.01"
                           name="price"
                           value="{{ $shoe->price }}"
                           class="w-full border rounded p-2">
                </div>

                <div class="col-span-2">
                    <label>Description</label>

                    <textarea name="description"
                              rows="4"
                              class="w-full border rounded p-2">{{ $shoe->description }}</textarea>
                </div>

            </div>

            <button
                style="background-color:#032289;"
                class="mt-6 text-white px-6 py-2 rounded">

                Update Shoe

            </button>

        </form>

    </div>

</div>

</x-app-layout>