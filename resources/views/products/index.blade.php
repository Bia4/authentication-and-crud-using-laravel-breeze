<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Products
        </h2>
    </x-slot>

    <div class="p-6">

        
           <a href="{{ route('products.create') }}"
       class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded shadow">
           + Add Product
        </a>
        <div class="mt-4 space-y-3">

            @foreach($products as $product)
                <div class="bg-white p-4 shadow rounded flex justify-between">
                    <div>
                        <h3 class="font-bold">{{ $product->name }}</h3>
                        <p>{{ $product->price }}</p>
                    </div>

                    <div class="flex gap-2">
                        <a href="{{ route('products.edit', $product->id) }}" class="text-blue-500">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('products.destroy', $product->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-500">Delete</button>
                        </form>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</x-app-layout>