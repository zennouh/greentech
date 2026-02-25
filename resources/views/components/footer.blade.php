<footer class="bg-gray-900 text-white border-t border-gray-800">
    <div class="container mx-auto px-6 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">

            <!-- BRAND -->
            <div class="space-y-6">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-400 to-emerald-600 flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-bold tracking-wide">Green<span class="text-green-400">Tech</span></span>
                </a>
                <p class="text-gray-400 leading-relaxed">
                    Pioneering sustainable technology for a greener future. Join us in our mission to protect the planet
                    through innovation.
                </p>
                <div class="flex gap-4">
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 14.307-14.491 0-.226-.002-.452-.014-.673.969-.699 1.8-1.569 2.454-2.549z" />
                        </svg>
                    </a>
                    <a href="#"
                        class="w-10 h-10 rounded-full bg-gray-800 flex items-center justify-center hover:bg-green-500 hover:text-white transition-all duration-300">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- LINKS -->
            <div>
                <h4 class="text-white font-bold mb-6 text-lg">Quick Links</h4>
                <ul class="space-y-4">
                    <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors">About Us</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors">Our Mission</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors">Sustainability</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors">Contact</a></li>
                </ul>
            </div>

            <!-- SHOP -->
            <div>
                <h4 class="text-white font-bold mb-6 text-lg">Shop</h4>
                <ul class="space-y-4">
                    <li><a href="{{ route('products.index') }}"
                            class="text-gray-400 hover:text-green-400 transition-colors">All Products</a></li>
                    <li><a href="{{ route('categories.index') }}"
                            class="text-gray-400 hover:text-green-400 transition-colors">Categories</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors">New Arrivals</a></li>
                    <li><a href="#" class="text-gray-400 hover:text-green-400 transition-colors">Best Sellers</a></li>
                </ul>
            </div>

            <!-- NEWSLETTER -->
            <div>
                <h4 class="text-white font-bold mb-6 text-lg">Stay Updated</h4>
                <p class="text-gray-400 mb-4">Subscribe to our newsletter for the latest eco-friendly innovations.</p>
                <form class="flex flex-col gap-3">
                    <input type="email" placeholder="Enter your email"
                        class="bg-gray-800 border border-gray-700 text-white px-4 py-3 rounded-lg focus:outline-none focus:border-green-500 transition-colors">
                    <button
                        class="bg-green-500 text-black font-bold py-3 px-4 rounded-lg hover:bg-green-400 transition-colors">
                        Subscribe
                    </button>
                </form>
            </div>
        </div>

        <div
            class="pt-8 border-t border-gray-800 flex flex-col md:flex-row justify-between items-center text-gray-400 text-sm">
            <p>&copy; {{ date('Y') }} GreenTech. All rights reserved.</p>
            <div class="flex gap-6 mt-4 md:mt-0">
                <a href="#" class="hover:text-green-400 transition-colors">Privacy Policy</a>
                <a href="#" class="hover:text-green-400 transition-colors">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>