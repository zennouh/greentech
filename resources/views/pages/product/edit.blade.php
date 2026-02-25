<x-layout title="Edit Product">

    <section class="py-16 px-10">
        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-8">

            <h1 class="text-3xl font-bold mb-6">
                Edit Product
            </h1>

            <form method="POST" action="{{ route('products.update', $product) }}" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- NAME -->
                <div>
                    <label class="block font-semibold mb-1">Product Name</label>
                    <input type="text" name="name" value="{{ old('name', $product->name) }}"
                        class="w-full rounded-lg border px-4 py-2 @error('name') border-red-500 @enderror" required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- PRICE -->
                <div>
                    <label class="block font-semibold mb-1">Price</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                        class="w-full rounded-lg border px-4 py-2 @error('price') border-red-500 @enderror" required>
                    @error('price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- STOCK -->
                <div>
                    <label class="block font-semibold mb-1">Stock</label>
                    <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                        class="w-full rounded-lg border px-4 py-2 @error('stock') border-red-500 @enderror" required>
                    @error('stock')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- IMAGE -->
                <div>
                    <label class="block font-semibold mb-1">Image URL</label>
                    <input type="text" name="image" value="{{ old('image', $product->image) }}"
                        class="w-full rounded-lg border px-4 py-2 @error('image') border-red-500 @enderror">
                    @error('image')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CATEGORY -->
                <div>
                    <label class="block font-semibold mb-1">Category</label>
                    <select name="category_id"
                        class="w-full rounded-lg border px-4 py-2 @error('category_id') border-red-500 @enderror"
                        required>
                        <option value="" disabled>Select a Category</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ACTIONS -->
                <div class="flex justify-between items-center">
                    <div class="flex gap-4">
                        <button class="rounded-lg bg-green-500 px-6 py-3 font-semibold hover:bg-green-400">
                            Update
                        </button>

                        <a href="{{ route('products.show', $product) }}"
                            class="rounded-lg border px-6 py-3 font-semibold hover:bg-gray-100">
                            Cancel
                        </a>
                    </div>

                    <!-- DELETE -->
                    <form method="POST" action="{{ route('products.destroy', $product) }}">
                        @csrf
                        @method('DELETE')

                        <button onclick="return confirm('Are you sure you want to delete this product?')"
                            class="rounded-lg bg-red-500 px-6 py-3 font-semibold text-white hover:bg-red-400">
                            Delete
                        </button>
                    </form>
                </div>

            </form>
        </div>
    </section>

</x-layout>