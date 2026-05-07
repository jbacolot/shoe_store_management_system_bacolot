<x-app-layout>
    <div class="bg-gray-100 min-h-screen w-full">

        <div class="w-full px-6 py-6">

        <!--HHEADER-->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold text-gray-800">Shoe Collection</h2>

            <a href="{{ route('shoes.create') }}"
                style="background-color:#032289;" class="text-white px-6 py-2 rounded">
                    Add Shoe
            </a>

        </div>

        <form method="GET" class="flex gap-3 mb-4">

            {{-- Search Shoe Name --}}
            <input type="text"
            name="search"
            placeholder="Search shoe name"
            value="{{ request('search') }}"
            class="flex-1 p-2 border rounded">

           {{-- Brand Filter --}}
           <select name="brand" class="p-2 border rounded">
           <option value="">All Brands</option>

            @foreach($brands as $brand)
                <option value="{{ $brand }}"
                    {{ request('brand') == $brand ? 'selected' : '' }}>
                         {{ $brand }}
                </option>
            @endforeach
            </select>

            {{-- Category Filter --}}
           <select name="category" class="p-2 border rounded">
                <option value="">All Categories</option>

            @foreach($categories as $category)
                <option value="{{ $category }}"
                    {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                </option>
            @endforeach
            </select>

             {{-- Color Filter --}}
            <select name="color" class="p-2 border rounded">
                <option value="">All Colors</option>

            @foreach($colors as $color)
                <option value="{{ $color }}"
                    {{ request('color') == $color ? 'selected' : '' }}>
                        {{ $color }}
                </option>
            @endforeach
            </select>
 
            <button style="background-color:#09206F;" class="text-white px-4 rounded">
                Search
            </button>

        </form>

        <div class="bg-white rounded shadow overflow-hidden">
                <table class="w-full">
                    <thead style="background-color:#032289;" class="text-white">
                        <tr>
                            <th class="p-4">Shoe Name</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Size</th>
                            <th>Color</th>
                            <th>Stock</th>
                            <th>Price</th>
                            <th>Description</th>
                            <th>Action</th>
                          
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($shoes as $shoe)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="p-4">{{ $shoe->name }}</td>
                            <td>{{ $shoe->brand }}</td>
                            <td>{{ $shoe->category }}</td>
                            <td>{{ $shoe->size}}</td>
                            <td>{{ $shoe->color}}</td>
                            <td>{{ $shoe->stock}}</td>
                            <td>Php{{ number_format($shoe->price, 2) }}</td>
                            <td>{{ $shoe->description }}</td>
                            <td>
                                <a href="{{ route('shoes.edit', $shoe->id) }}" class="text-blue-600">Edit</a>


                                <form method="POST"
                                    action="{{ route('shoes.destroy', $shoe->id) }}" class="inline"
                                    onsubmit="return confirm('Are you sure you want to delete {{ $shoe->name }}?  This cannot be undone.')">

                                
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-600">Delete</button>
                                </form>
                            </td>
                        
                        </tr>
                        @endforeach
                    </tbody>
                </table>
        </div>
    </div>
</x-app-layout>