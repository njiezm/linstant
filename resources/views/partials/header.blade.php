<header class="bg-white shadow-sm sticky top-0 z-50">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center">
                <span class="font-serif text-3xl italic text-vegetal-dark leading-none">L'instant</span>
            </a>

            <!-- Desktop Menu -->
            <div class="hidden md:flex space-x-8">
                <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }} text-stone-700 hover:text-vegetal-dark transition font-medium">Accueil</a>
                <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }} text-stone-700 hover:text-vegetal-dark transition font-medium">À propos</a>
                <a href="{{ route('services') }}" class="nav-link {{ request()->routeIs('services') ? 'active' : '' }} text-stone-700 hover:text-vegetal-dark transition font-medium">Services</a>
                <a href="{{ route('prices') }}" class="nav-link {{ request()->routeIs('prices') ? 'active' : '' }} text-stone-700 hover:text-vegetal-dark transition font-medium">Tarifs</a>
                <a href="{{ route('gallery') }}" class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }} text-stone-700 hover:text-vegetal-dark transition font-medium">Galerie</a>
                <a href="{{ route('testimonials') }}" class="nav-link {{ request()->routeIs('testimonials') ? 'active' : '' }} text-stone-700 hover:text-vegetal-dark transition font-medium">Témoignages</a>
                <a href="{{ route('contact.show') }}" class="nav-link {{ request()->routeIs('contact.*') ? 'active' : '' }} bg-vegetal-dark text-white px-4 py-2 rounded-lg hover:bg-green-800 transition">Contact</a>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button onclick="toggleMobileMenu()" class="text-stone-700 hover:text-vegetal-dark focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="hidden md:hidden pb-4">
            <div class="flex flex-col space-y-2">
                <a href="{{ route('home') }}" class="block px-3 py-2 text-stone-700 hover:text-vegetal-dark hover:bg-stone-100 rounded">Accueil</a>
                <a href="{{ route('about') }}" class="block px-3 py-2 text-stone-700 hover:text-vegetal-dark hover:bg-stone-100 rounded">À propos</a>
                <a href="{{ route('services') }}" class="block px-3 py-2 text-stone-700 hover:text-vegetal-dark hover:bg-stone-100 rounded">Services</a>
                <a href="{{ route('prices') }}" class="block px-3 py-2 text-stone-700 hover:text-vegetal-dark hover:bg-stone-100 rounded">Tarifs</a>
                <a href="{{ route('gallery') }}" class="block px-3 py-2 text-stone-700 hover:text-vegetal-dark hover:bg-stone-100 rounded">Galerie</a>
                <a href="{{ route('testimonials') }}" class="block px-3 py-2 text-stone-700 hover:text-vegetal-dark hover:bg-stone-100 rounded">Témoignages</a>
                <a href="{{ route('contact.show') }}" class="block px-3 py-2 bg-vegetal-dark text-white rounded hover:bg-green-800 transition">Contact</a>
            </div>
        </div>
    </nav>
</header>

<style>
    .nav-link.active {
        color: #2d5016;
        border-bottom: 2px solid #2d5016;
    }
</style>
