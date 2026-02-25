<x-layout title="Delete Product">

    <section class="py-20 px-10">
        <div class="max-w-xl mx-auto bg-white shadow rounded-xl p-8 text-center">

            <h1 class="text-2xl font-bold mb-4 text-red-600">
                Delete Product
            </h1>

            <p class="text-gray-600 mb-6">
                Are you sure you want to delete
                <strong>{{ $product->name }}</strong>?
                This action cannot be undone.
            </p>

            <div class="flex justify-center gap-4">
                <form method="POST" action="{{ route('products.destroy', $product) }}">
                    @csrf
                    @method('DELETE')

                    <button class="rounded-lg bg-red-500 px-6 py-3 font-semibold text-white hover:bg-red-400">
                        Yes, Delete
                    </button>
                </form>

                <a href="{{ route('products.show', $product) }}"
                   class="rounded-lg border px-6 py-3 font-semibold hover:bg-gray-100">
                    Cancel
                </a>
            </div>

        </div>
    </section>

</x-layout>
