<header class="fixed w-full z-50 transition-all duration-300 bg-white/10 backdrop-blur-md border-b border-white/20">
    <div class="container mx-auto px-6 py-4 flex items-center justify-between">

        <!-- LOGO -->
        <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <div
                class="w-10 h-10 rounded-xl bg-gradient-to-br from-green-400 to-emerald-600 flex items-center justify-center shadow-lg group-hover:rotate-12 transition-transform duration-300">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                </svg>
            </div>
            <span class="text-xl font-bold text-white tracking-wide">
                Green<span class="text-green-400">Tech</span>
            </span>
        </a>

        <!-- DESKTOP NAV -->
        <nav class="hidden md:flex items-center gap-8">
            <a href="{{ route('home') }}"
                class="text-sm font-medium text-white/80 hover:text-white transition-colors">Home</a>
            <a href="{{ route('categories.index') }}"
                class="text-sm font-medium text-white/80 hover:text-white transition-colors">Categories</a>
            <a href="{{ route('products.index') }}"
                class="text-sm font-medium text-white/80 hover:text-white transition-colors">Products</a>
            <a href="{{ route('users.index') }}"
                class="text-sm font-medium text-white/80 hover:text-white transition-colors">Users</a>
            <a href="{{ route('roles.index') }}"
                class="text-sm font-medium text-white/80 hover:text-white transition-colors">Roles</a>
            <a href="{{ route('permissions.index') }}"
                class="text-sm font-medium text-white/80 hover:text-white transition-colors">Permissions</a>

            <!-- SEARCH BAR -->
            <form action="{{ route('products.index') }}" method="GET" class="relative group">
                <input type="text" name="search" placeholder="Search..."
                    class="pl-4 pr-10 py-2 rounded-full bg-white/10 border border-white/20 text-white placeholder-white/50 text-sm focus:outline-none focus:bg-white/20 focus:border-green-400 transition-all w-48 focus:w-64">
                <button type="submit"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-white/70 hover:text-white transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </button>
            </form>

            @auth
                <a href="{{ route('profile') }}"
                    class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-bold text-lg hover:bg-green-600 transition-colors shadow-lg border-2 border-white/20">
                    {{ substr(auth()->user()->name, 0, 1) }}
                </a>
                <form action="{{ route('logout.logout') }}" method="POST">
                    @csrf
                    <button
                        class="px-5 py-2 rounded-full bg-white/10 hover:bg-white/20 text-white text-sm font-medium border border-white/20 transition-all">
                        Logout
                    </button>
                </form>
            @else
                <div class="flex items-center gap-4">
                    <a href="{{ route('login.loginForm') }}"
                        class="text-sm font-medium text-white hover:text-green-400 transition-colors">Login</a>
                    <a href="{{ route('signup.signupForm') }}"
                        class="px-5 py-2 rounded-full bg-green-500 hover:bg-green-400 text-black text-sm font-semibold transition-all shadow-[0_0_20px_rgba(34,197,94,0.3)] hover:shadow-[0_0_30px_rgba(34,197,94,0.5)]">
                        Sign Up
                    </a>
                </div>
            @endauth
        </nav>

        <!-- MOBILE MENU BUTTON (Placeholder) -->
        <button class="md:hidden text-white">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>
</header>