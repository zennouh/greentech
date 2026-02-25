<x-layout title="Add Product">

    <section class="py-16 px-10">
        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-8">

            <h1 class="text-3xl font-bold mb-6">
                Add New Product
            </h1>

            <form method="POST" action="{{ route('products.store') }}" class="space-y-6">
                @csrf

                <!-- NAME -->
                <div>
                    <label class="block font-semibold mb-1">Product Name</label>
                    <input type="text" name="name"
                        class="w-full rounded-lg border px-4 py-2 focus:ring focus:ring-green-300" required>
                </div>

                <!-- PRICE -->
                <div>
                    <label class="block font-semibold mb-1">Price</label>
                    <input type="number" step="0.01" name="price" class="w-full rounded-lg border px-4 py-2" required>
                </div>

                <!-- STOCK -->
                <div>
                    <label class="block font-semibold mb-1">Stock</label>
                    <input type="number" name="stock" class="w-full rounded-lg border px-4 py-2" required>
                </div>

                <!-- IMAGE -->
                <div>
                    <label class="block font-semibold mb-1">Image URL</label>
                    <input type="text" name="image" class="w-full rounded-lg border px-4 py-2">
                </div>

                <!-- CATEGORY -->
                <div>
                    <label class="block font-semibold mb-1">Category</label>
                    <select name="category_id" class="w-full rounded-lg border px-4 py-2" required>
                        <option value="" disabled selected>Select a Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- ACTIONS -->
                <div class="flex gap-4">
                    <button class="rounded-lg bg-green-500 px-6 py-3 font-semibold hover:bg-green-400">
                        Save Product
                    </button>

                    <a href="{{ route('products.index') }}"
                        class="rounded-lg border px-6 py-3 font-semibold hover:bg-gray-100">
                        Cancel
                    </a>
                </div>

            </form>
        </div>
    </section>

</x-layout>