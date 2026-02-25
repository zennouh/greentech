<x-layout title="{{ $category->name ?? 'Category' }} | GreenTech">

    <!-- CATEGORY HERO -->
    <section class="relative h-[60vh] flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0">
            <img src="https://source.unsplash.com/1600x900/?technology,nature,{{ $category->name }}"
                alt="{{ $category->name }}" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-b from-black/60 via-black/40 to-black/80"></div>
        </div>

        <div class="relative z-10 text-center px-6 max-w-4xl mx-auto">
            <span
                class="inline-block py-1 px-3 rounded-full bg-green-500/20 text-green-400 text-sm font-semibold tracking-wider mb-6 border border-green-500/30 animate-fade-in-down">
                CATEGORY
            </span>
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight animate-fade-in-up">
                {{ $category->name ?? 'Category Name' }}
            </h1>
            <p class="text-xl text-gray-200 leading-relaxed max-w-2xl mx-auto animate-fade-in-up delay-100">
                {{ $category->description ?? 'Explore our curated collection of eco-friendly innovations designed for a sustainable future.' }}
            </p>
        </div>
    </section>

    <!-- BREADCRUMB -->
    <div class="bg-gray-100 border-b border-gray-200">
        <div class="container mx-auto px-6 py-4">
            <nav class="flex text-sm text-gray-500">
                <a href="{{ route('home') }}" class="hover:text-green-600 transition-colors">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('categories.index') }}" class="hover:text-green-600 transition-colors">Categories</a>
                <span class="mx-2">/</span>
                <span class="text-gray-800 font-medium">{{ $category->name }}</span>
            </nav>
        </div>
    </div>

    <!-- PRODUCTS LIST -->
    <section class="py-20 px-6 bg-white">
        <div class="container mx-auto">
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-3xl font-bold text-gray-900">
                    Available Products
                    <span class="text-lg font-normal text-gray-500 ml-3">({{ count($products ?? []) }})</span>
                </h2>

                <!-- Sort/Filter (Visual only for now) -->
                <div class="hidden md:flex gap-4">
                    <select
                        class="border-gray-300 rounded-lg text-sm focus:ring-green-500 focus:border-green-500 bg-gray-50">
                        <option>Sort by: Featured</option>
                        <option>Price: Low to High</option>
                        <option>Price: High to Low</option>
                        <option>Newest Arrivals</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @forelse($products ?? [] as $product)
                    <div
                        class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1 overflow-hidden">

                        <!-- Image -->
                        <a href="{{ route('products.show', $product) }}"
                            class="block relative h-64 overflow-hidden bg-gray-100">
                            <img src="{{ $product->image ? (\Illuminate\Support\Str::startsWith($product->image, 'http') ? $product->image : asset($product->image)) : 'https://www.lerisa-paris.com/cdn/shop/files/Feuilles-arbre.jpg?v=1687900486&width=900' }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                alt="{{ $product->name }}">
                            @if(isset($product->stock) && $product->stock < 5 && $product->stock > 0)
                                <span
                                    class="absolute top-4 left-4 bg-orange-500 text-white text-[10px] font-bold px-2 py-1 rounded shadow">
                                    LOW STOCK
                                </span>
                            @endif
                            @if(isset($product->stock) && $product->stock == 0)
                                <span
                                    class="absolute top-4 left-4 bg-red-600 text-white text-[10px] font-bold px-2 py-1 rounded shadow">
                                    SOLD OUT
                                </span>
                            @endif
                        </a>

                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="font-bold text-gray-900 mb-2 truncate group-hover:text-green-600 transition-colors">
                                <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                            </h3>

                            <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                                {{ $product->description ?? 'Sustainable, efficient, and designed for the modern world.' }}
                            </p>

                            <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                <span class="text-xl font-bold text-gray-900">${{ $product->price }}</span>
                                <a href="{{ route('products.show', $product) }}"
                                    class="text-sm font-semibold text-green-600 hover:text-green-500 transition-colors flex items-center gap-1 group/link">
                                    View Details
                                    <svg class="w-4 h-4 transform group-hover/link:translate-x-1 transition-transform"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-full py-20 text-center bg-gray-50 rounded-3xl border border-dashed border-gray-300">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white shadow-sm mb-6">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">No Products Yet</h3>
                        <p class="text-gray-500 max-w-md mx-auto">
                            We're currently stocking up this category with exciting new green technology. Check back soon!
                        </p>
                        <a href="{{ route('products.index') }}"
                            class="inline-block mt-6 px-6 py-3 bg-green-500 hover:bg-green-400 text-black font-bold rounded-xl transition-all">
                            Browse All Products
                        </a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- NEWSLETTER SECTION -->
    <section class="py-24 bg-green-900 relative overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
        </div>
        <div class="container mx-auto px-6 relative z-10 text-center">
            <h2 class="text-3xl md:text-5xl font-bold text-white mb-6">Join the Green Revolution</h2>
            <p class="text-green-100 text-xl mb-10 max-w-2xl mx-auto">
                Sign up for our newsletter to receive the latest updates on sustainable tech and exclusive offers.
            </p>
            <form class="max-w-lg mx-auto flex flex-col sm:flex-row gap-4">
                <input type="email" placeholder="Enter your email address"
                    class="flex-1 px-6 py-4 rounded-full bg-green-800/50 border border-green-700 text-white placeholder-green-300 focus:outline-none focus:bg-green-800 focus:border-green-400 transition">
                <button
                    class="px-8 py-4 rounded-full bg-white text-green-900 font-bold hover:bg-gray-100 transition shadow-lg hover:shadow-xl">
                    Subscribe
                </button>
            </form>
        </div>
    </section>

</x-layout>