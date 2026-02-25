<x-layout title="Products | GreenTech">

    <!-- HERO SECTION -->
    <section class="relative py-24 px-6 text-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-gray-900/90"></div>

        <div class="relative z-10 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 animate-fade-in-down">
                Innovative <span class="text-green-400">Products</span>
            </h1>
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto animate-fade-in-up">
                Explore our collection of sustainable, high-performance technology designed for a better future.
            </p>

            @auth
                @can('create', App\Models\Product::class)
                    <div class="bg-white/10 backdrop-blur rounded-2xl p-2 inline-block animate-fade-in-up delay-100">
                        <a href="{{ route('products.create') }}"
                            class="flex items-center gap-2 px-6 py-3 rounded-xl bg-green-500 hover:bg-green-400 text-black font-bold transition-all shadow-lg hover:shadow-green-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add New Product
                        </a>
                    </div>
                @endcan
            @endauth
        </div>
    </section>

    <!-- CONTENT SECTION -->
    <section class="py-16 px-6 bg-gray-50 min-h-screen">
        <div class="container mx-auto">

            <!-- ALERTS -->
            @error('delete')
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-8 rounded shadow-sm max-w-2xl mx-auto"
                    role="alert">
                    <p class="font-bold">Error</p>
                    <p>{{ $message }}</p>
                </div>
            @enderror

            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded shadow-sm max-w-2xl mx-auto"
                    role="alert">
                    <p class="font-bold">Success</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            <!-- FILTER BAR (Placeholder) -->
            <div class="flex flex-col md:flex-row justify-between items-center mb-10 pb-6 border-b border-gray-200">
                <p class="text-gray-500 mb-4 md:mb-0">
                    Showing <span class="font-bold text-gray-900">{{ count($products) }}</span> results
                </p>

                <div class="flex items-center gap-4">
                    @can('products.export')
                        <a href="{{ route('products.export', request()->query()) }}"
                            class="px-4 py-2 bg-green-500 text-white rounded-lg hover:bg-green-600 transition-colors flex items-center gap-2 font-bold shadow-lg shadow-green-500/30">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                            Export
                        </a>
                    @endcan
                    <span class="text-sm text-gray-500">Sort by:</span>
                    <select
                        class="border-gray-300 rounded-lg text-sm focus:ring-green-500 focus:border-green-500 bg-white shadow-sm">
                        <option>Newest First</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                    </select>
                </div>
            </div>

            <!-- PRODUCTS GRID -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($products as $prod)
                    <div
                        class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 relative overflow-hidden">

                        <!-- ADMIN ACTIONS -->
                        @auth
                            <div
                                class="absolute top-3 right-3 z-20 flex gap-2 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                <!-- Edit -->
                                @can('update', $prod)
                                    <a href="{{ route('products.edit', $prod) }}"
                                        class="p-2 bg-white/90 backdrop-blur text-blue-600 rounded-full shadow hover:bg-blue-50 transition-colors"
                                        title="Edit">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                    </a>
                                @endcan

                                <!-- Delete -->
                                @can('delete', $prod)
                                    <form method="POST" action="{{ route('products.destroy', $prod) }}"
                                        onsubmit="return confirm('Delete this product?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="p-2 bg-white/90 backdrop-blur text-red-600 rounded-full shadow hover:bg-red-50 transition-colors"
                                            title="Delete">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        @endauth

                        <!-- Image -->
                        <a href="{{ route('products.show', $prod) }}"
                            class="block relative h-64 overflow-hidden bg-gray-100">
                            <img src="{{ $prod->image ? (\Illuminate\Support\Str::startsWith($prod->image, 'http') ? $prod->image : asset($prod->image)) : 'https://www.lerisa-paris.com/cdn/shop/files/Feuilles-arbre.jpg?v=1687900486&width=900' }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                alt="{{ $prod->name }}">

                            @if($prod->stock < 5 && $prod->stock > 0)
                                <span
                                    class="absolute bottom-3 left-3 bg-orange-500/90 text-white text-[10px] font-bold px-2 py-1 rounded shadow">
                                    LOW STOCK
                                </span>
                            @endif
                            @if($prod->stock == 0)
                                <span
                                    class="absolute bottom-3 left-3 bg-red-600/90 text-white text-[10px] font-bold px-2 py-1 rounded shadow">
                                    SOLD OUT
                                </span>
                            @endif
                        </a>

                        <!-- Content -->
                        <div class="p-5">
                            <div class="flex justify-between items-start mb-2">
                                <div class="text-xs font-semibold text-green-600 uppercase tracking-wide">
                                    {{ $prod->category->name }}
                                </div>
                                <div class="flex text-yellow-400 text-xs">
                                    ★ ★ ★ ★ ☆
                                </div>
                            </div>

                            <h3 class="font-bold text-gray-900 mb-2 truncate group-hover:text-green-600 transition-colors">
                                <a href="{{ route('products.show', $prod) }}">{{ $prod->name }}</a>
                            </h3>

                            <div class="flex items-end justify-between mt-4">
                                <div>
                                    <span class="text-xs text-gray-500 line-through mr-1">${{ $prod->price * 1.2 }}</span>
                                    <span class="text-xl font-bold text-gray-900">${{ $prod->price }}</span>
                                </div>
                                <button
                                    class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all transform hover:rotate-12">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-16 text-center">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">No products found</h3>
                        <p class="text-gray-500 mt-1">Try adjusting your search or filter to find what you're looking for.
                        </p>
                        <a href="{{ route('products.index') }}"
                            class="mt-4 inline-block text-green-600 font-medium hover:underline">Clear Search</a>
                    </div>
                @endforelse
            </div>

            <!-- PAGINATION (Placeholder) -->
            <div class="mt-12 flex justify-center">
                <nav class="flex items-center gap-2">
                    <button
                        class="w-10 h-10 rounded-lg border border-gray-300 flex items-center justify-center hover:bg-gray-50 disabled:opacity-50">
                        &laquo;
                    </button>
                    <button
                        class="w-10 h-10 rounded-lg bg-green-500 text-white font-bold shadow-lg shadow-green-500/30">1</button>
                    <button class="w-10 h-10 rounded-lg border border-gray-300 hover:bg-gray-50">2</button>
                    <button class="w-10 h-10 rounded-lg border border-gray-300 hover:bg-gray-50">3</button>
                    <button
                        class="w-10 h-10 rounded-lg border border-gray-300 flex items-center justify-center hover:bg-gray-50">
                        &raquo;
                    </button>
                </nav>
            </div>
        </div>
    </section>

</x-layout>