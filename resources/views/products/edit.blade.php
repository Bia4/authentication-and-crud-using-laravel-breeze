<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Product
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white p-6 rounded-lg shadow">

                <form method="POST" action="{{ route('products.update', $product->id) }}">
                    @csrf
                    @method('PUT')

                    <!-- Name -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium">Name</label>
                        <input name="name"
                               value="{{ $product->name }}"
                               class="w-full border-gray-300 rounded mt-1 p-2 focus:ring focus:ring-blue-200">
                    </div>

                    <!-- Price -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium">Price</label>
                        <input name="price"
                               value="{{ $product->price }}"
                               class="w-full border-gray-300 rounded mt-1 p-2 focus:ring focus:ring-blue-200">
                    </div>

                    <!-- Description -->
                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium">Description</label>
                        <textarea name="description"
                                  class="w-full border-gray-300 rounded mt-1 p-2 focus:ring focus:ring-blue-200">{{ $product->description }}</textarea>
                    </div>

                    <!-- Buttons -->
                    <div class="flex justify-between items-center">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded shadow">
                            Update Product
                        </button>

                        <a href="{{ route('products.index') }}"
                           class="text-gray-600 hover:text-black">
                            Cancel
                        </a>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>