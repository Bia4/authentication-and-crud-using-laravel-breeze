<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Add Product
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <form method="POST" action="{{ route('products.store') }}" class="bg-white p-6 rounded shadow">
                @csrf

                <input name="name" placeholder="Name" class="border p-2 w-full mb-3">

                <input name="price" placeholder="Price" class="border p-2 w-full mb-3">

                <textarea name="description" placeholder="Description" class="border p-2 w-full mb-3"></textarea>

                <button class="bg-blue-500 text-white px-4 py-2 rounded">
                    Save
                </button>
            </form>

        </div>
    </div>
</x-app-layout>