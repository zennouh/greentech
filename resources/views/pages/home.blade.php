<x-layout title="Home | GreenTech">

    <!-- HERO SECTION -->
    <section class="relative h-screen flex items-center justify-center overflow-hidden">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?q=80&w=2070&auto=format&fit=crop"
                class="w-full h-full object-cover" alt="Green Technology Background">
            <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/50 to-black/80"></div>
        </div>

        <!-- Content -->
        <div class="relative z-10 text-center px-6 max-w-5xl mx-auto">
            <span
                class="inline-block py-1 px-3 rounded-full bg-green-500/20 text-green-400 text-sm font-semibold tracking-wider mb-6 border border-green-500/30 animate-fade-in-down">
                SUSTAINABLE INNOVATION
            </span>
            <h1 class="text-5xl md:text-7xl font-bold text-white mb-8 leading-tight animate-fade-in-up">
                Technology that <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-green-400 to-emerald-600">Breathes
                    Life</span>
            </h1>
            <p class="text-xl text-gray-300 mb-10 max-w-2xl mx-auto leading-relaxed animate-fade-in-up delay-100">
                Discover the latest in eco-friendly gadgets and smart solutions designed to protect our planet without
                compromising on performance.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center animate-fade-in-up delay-200">
                <a href="{{ route('products.index') }}"
                    class="px-8 py-4 rounded-full bg-green-500 hover:bg-green-400 text-black font-bold text-lg transition-all transform hover:scale-105 shadow-[0_0_20px_rgba(34,197,94,0.4)]">
                    Shop Now
                </a>
                <a href="#categories"
                    class="px-8 py-4 rounded-full bg-white/10 hover:bg-white/20 text-white font-bold text-lg border border-white/20 transition-all backdrop-blur-sm">
                    Explore Categories
                </a>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-10 left-1/2 -translate-x-1/2 animate-bounce">
            <svg class="w-6 h-6 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
            </svg>
        </div>
    </section>

    <!-- CATEGORIES SECTION -->
    <section id="categories" class="py-24 bg-gray-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">Browse by Category</h2>
                <div class="w-20 h-1 bg-green-500 mx-auto rounded-full"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach ($categories as $cate)
                    <a href="{{ route('categories.show', $cate) }}"
                        class="group relative overflow-hidden rounded-3xl bg-white shadow-xl hover:shadow-2xl transition-all duration-500 h-80">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent z-10"></div>
                        <img src="https://source.unsplash.com/random/800x600/?{{ $cate->name }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            alt="{{ $cate->name }}">
                        <div class="absolute bottom-0 left-0 p-8 z-20 w-full">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-2xl font-bold text-white mb-2">{{ $cate->name }}</h3>
                                    <div class="h-1 w-0 bg-green-500 group-hover:w-full transition-all duration-300"></div>
                                </div>
                                <span
                                    class="w-10 h-10 rounded-full bg-white/20 backdrop-blur flex items-center justify-center group-hover:bg-green-500 text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FEATURED PRODUCTS SECTION -->
    <section class="py-24 bg-white">
        <div class="container mx-auto px-6">
            <div class="flex items-end justify-between mb-12">
                <div>
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">Trending Now</h2>
                    <p class="text-gray-500 text-lg">Our most popular eco-friendly selections.</p>
                </div>
                <a href="{{ route('products.index') }}"
                    class="hidden md:flex items-center gap-2 text-green-600 font-semibold hover:text-green-500 transition-colors">
                    View All Products
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach ($products as $prod)
                    <div
                        class="group bg-white rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl transition-all duration-300 hover:-translate-y-1">
                        <!-- Image -->
                        <div class="relative h-64 overflow-hidden rounded-t-2xl bg-gray-100">
                            <img src="{{ $prod->image ? (\Illuminate\Support\Str::startsWith($prod->image, 'http') ? $prod->image : asset($prod->image)) : 'https://www.lerisa-paris.com/cdn/shop/files/Feuilles-arbre.jpg?v=1687900486&width=900' }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                alt="{{ $prod->name }}">

                            @if($prod->stock < 5 && $prod->stock > 0)
                                <span
                                    class="absolute top-4 left-4 bg-orange-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                    Low Stock
                                </span>
                            @endif
                            @if($prod->stock == 0)
                                <span
                                    class="absolute top-4 left-4 bg-red-600 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                    Sold Out
                                </span>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-6">
                            <div class="text-sm text-green-600 font-medium mb-2">{{ $prod->category->name }}</div>
                            <h3
                                class="text-lg font-bold text-gray-900 mb-2 line-clamp-1 group-hover:text-green-600 transition-colors">
                                {{ $prod->name }}
                            </h3>
                            <div class="flex items-center justify-between mt-4">
                                <span class="text-2xl font-bold text-gray-900">${{ $prod->price }}</span>
                                <button
                                    class="w-10 h-10 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 text-center md:hidden">
                <a href="{{ route('products.index') }}"
                    class="inline-block px-8 py-3 rounded-lg border border-gray-300 font-semibold hover:border-green-500 hover:text-green-500 transition">
                    View All Products
                </a>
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