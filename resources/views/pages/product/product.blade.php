<x-layout title="{{ $product->name }} | GreenTech">

    <!-- BREADCRUMB & HERO -->
    <section class="bg-gray-900 text-white py-12 px-6">
        <div class="container mx-auto">
            <nav class="flex text-sm text-gray-400 mb-4 animate-fade-in-down">
                <a href="{{ route('home') }}" class="hover:text-green-400 transition-colors">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('products.index') }}" class="hover:text-green-400 transition-colors">Products</a>
                <span class="mx-2">/</span>
                <span class="text-white">{{ $product->name }}</span>
            </nav>
        </div>
    </section>

    <!-- PRODUCT DETAIL -->
    <section class="py-16 px-6 bg-gray-50 min-h-[60vh]">
        <div class="container mx-auto">
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden max-w-6xl mx-auto">
                <div class="grid grid-cols-1 md:grid-cols-2">

                    <!-- PRODUCT IMAGE -->
                    <div class="relative bg-gray-100 h-[500px] group overflow-hidden">
                        <img src="{{ $product->image ? (\Illuminate\Support\Str::startsWith($product->image, 'http') ? $product->image : asset($product->image)) : 'https://www.lerisa-paris.com/cdn/shop/files/Feuilles-arbre.jpg?v=1687900486&width=900' }}"
                            alt="{{ $product->name }}"
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-black/0 group-hover:bg-black/10 transition-colors duration-300">
                        </div>
                    </div>

                    <!-- PRODUCT INFO -->
                    <div class="p-10 md:p-14 flex flex-col justify-center">
                        <div class="flex items-center gap-2 mb-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide
                                {{ $product->stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                            </span>
                            <span
                                class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-xs font-bold uppercase tracking-wide">
                                {{ $product->category->name }}
                            </span>
                        </div>

                        <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight">
                            {{ $product->name }}
                        </h1>

                        <div class="flex items-baseline gap-4 mb-8">
                            <span class="text-4xl font-bold text-green-600">${{ $product->price }}</span>
                            <span class="text-xl text-gray-400 line-through">${{ $product->price * 1.2 }}</span>
                        </div>

                        <p class="text-gray-600 leading-relaxed mb-10 text-lg">
                            {{ $product->description ?? 'Experience the future of sustainability with this premium eco-friendly product. Designed with both performance and the planet in mind.' }}
                        </p>

                        <!-- ACTIONS -->
                        <div class="flex flex-col sm:flex-row gap-4 mt-auto">
                            <button
                                class="flex-1 px-8 py-4 rounded-xl bg-green-500 hover:bg-green-400 text-black font-bold text-lg shadow-lg hover:shadow-green-500/30 transition-all transform hover:-translate-y-1 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                                {{ $product->stock === 0 ? 'disabled' : '' }}>
                                <span class="flex items-center justify-center gap-2">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                    Add to Cart
                                </span>
                            </button>

                            <a href="{{ route('products.index') }}"
                                class="px-8 py-4 rounded-xl border-2 border-gray-200 hover:border-green-500 hover:text-green-600 font-bold text-lg text-gray-600 transition-all text-center">
                                Back to Shop
                            </a>
                        </div>

                        <div class="mt-8 pt-8 border-t border-gray-100 flex items-center gap-6 text-sm text-gray-500">
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Secure Checkout
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Fast Shipping
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout>