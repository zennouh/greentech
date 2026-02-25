<x-layout title="Categories | GreenTech">

    <!-- HERO SECTION -->
    <section class="relative py-24 px-6 text-center bg-gray-900 overflow-hidden">
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')]">
        </div>
        <div class="absolute inset-0 bg-gradient-to-b from-transparent to-gray-900/90"></div>

        <div class="relative z-10 max-w-4xl mx-auto">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 animate-fade-in-down">
                Explore <span class="text-green-400">Categories</span>
            </h1>
            <p class="text-xl text-gray-300 mb-8 max-w-2xl mx-auto animate-fade-in-up">
                Discover our wide range of sustainable technology solutions organized for your convenience.
            </p>
        </div>
    </section>

    <!-- CATEGORIES GRID -->
    <section class="py-20 px-6 bg-gray-50 min-h-screen">
        <div class="container mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse($categories as $category)
                    <a href="{{ route('categories.show', $category) }}"
                        class="group relative h-80 rounded-3xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">

                        <!-- Background Image -->
                        <div class="absolute inset-0">
                            <img src="https://source.unsplash.com/800x600/?technology,{{ $category->name }}"
                                alt="{{ $category->name }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/50 to-transparent opacity-80 group-hover:opacity-90 transition-opacity">
                            </div>
                        </div>

                        <!-- Content -->
                        <div class="absolute inset-0 p-8 flex flex-col justify-end">
                            <div
                                class="transform translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                                <h3 class="text-3xl font-bold text-white mb-2 group-hover:text-green-400 transition-colors">
                                    {{ $category->name }}
                                </h3>
                                <div
                                    class="w-12 h-1 bg-green-500 mb-4 rounded-full group-hover:w-20 transition-all duration-500">
                                </div>
                                <p
                                    class="text-gray-300 text-sm line-clamp-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500 delay-100">
                                    {{ $category->description ?? 'Discover innovative products in this category designed for a sustainable future.' }}
                                </p>
                                <span
                                    class="inline-flex items-center gap-2 text-green-400 font-semibold mt-4 opacity-0 group-hover:opacity-100 transition-all duration-500 delay-200 transform translate-y-4 group-hover:translate-y-0">
                                    Browse Products
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full py-20 text-center bg-white rounded-3xl border border-dashed border-gray-300">
                        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-6">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">No Categories Found</h3>
                        <p class="text-gray-500">
                            We are currently setting up our product categories. Please check back later.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>
    </section>

</x-layout>