@extends('layouts.app')

@section('title', 'Galerie - Réalisations L\'instant, coiffure végétale')
@section('description', 'Découvrez nos réalisations en coiffure végétale : colorations naturelles, coupes, soins et transformations avant/après en Martinique.')

@push('styles')
<!-- Styles pour la lightbox (GLightbox) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
<style>
    /* Animation pour les filtres */
    .gallery-item {
        transition: all 0.3s ease-in-out;
        transform: scale(1);
    }
    .gallery-item.hidden {
        opacity: 0;
        transform: scale(0.8);
        position: absolute;
        pointer-events: none;
    }
    /* Style des boutons filtres actifs */
    .filter-btn.active {
        background-color: #2d5016; /* vegetal-dark */
        color: white;
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-vegetal-light to-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="font-serif text-5xl italic mb-6">Notre Galerie</h1>
        <p class="text-xl text-green-100">L'art de la coiffure végétale en images</p>
    </div>
</section>

<!-- Filtres -->
<section class="py-8 bg-white border-b sticky top-0 z-10">
    <div class="max-w-6xl mx-auto px-4">
        <div class="flex flex-wrap justify-center gap-4">
            <button onclick="filterGallery('all')" class="filter-btn active bg-vegetal-dark text-white px-6 py-2 rounded-full transition">Tous</button>
            <button onclick="filterGallery('cut')" class="filter-btn bg-stone-200 text-stone-700 px-6 py-2 rounded-full hover:bg-vegetal-dark hover:text-white transition">Coupes</button>
            <button onclick="filterGallery('color')" class="filter-btn bg-stone-200 text-stone-700 px-6 py-2 rounded-full hover:bg-vegetal-dark hover:text-white transition">Colorations</button>
            <button onclick="filterGallery('care')" class="filter-btn bg-stone-200 text-stone-700 px-6 py-2 rounded-full hover:bg-vegetal-dark hover:text-white transition">Soins</button>
            <button onclick="filterGallery('special')" class="filter-btn bg-stone-200 text-stone-700 px-6 py-2 rounded-full hover:bg-vegetal-dark hover:text-white transition">Spécial Crépus</button>
        </div>
    </div>
</section>

<!-- Galerie -->
<section class="py-12 bg-stone-50">
    <div class="max-w-6xl mx-auto px-4">
        <div id="gallery-container" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 relative">
            <!-- Coupes -->
            <div class="gallery-item" data-category="cut">
                <a href="{{ asset('images/coupe-femme-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/coupe-femme-01.jpg') }}" alt="Coupe femme moderne et naturelle" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="cut">
                <a href="{{ asset('images/coupe-homme-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/coupe-homme-01.jpg') }}" alt="Coupe homme soignée" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="cut">
                <a href="{{ asset('images/coupe-brushing-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/coupe-brushing-01.jpg') }}" alt="Brushing lissant et brillant" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>

            <!-- Colorations -->
            <div class="gallery-item" data-category="color">
                <a href="{{ asset('images/coloration-henne-rouge-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/coloration-henne-rouge-01.jpg') }}" alt="Coloration rouge au henné" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="color">
                <a href="{{ asset('images/coloration-vegetale-chatain-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/coloration-vegetale-chatain-01.jpg') }}" alt="Coloration châtain végétale" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="color">
                <a href="{{ asset('images/coloration-mèches-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/coloration-mèches-01.jpg') }}" alt="Mèches végétales sur fond brun" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="color">
                <a href="{{ asset('images/coloration-balayage-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/coloration-balayage-01.jpg') }}" alt="Balayage végétal naturel" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>

            <!-- Soins -->
            <div class="gallery-item" data-category="care">
                <a href="{{ asset('images/soin-application-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/soin-application-01.jpg') }}" alt="Application d'un soin à l'argile" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="care">
                <a href="{{ asset('images/soin-resultat-brillant-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/soin-resultat-brillant-01.jpg') }}" alt="Cheveux brillants après un soin profond" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="care">
                <a href="{{ asset('images/soin-spa-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/soin-spa-01.jpg') }}" alt="Moment de détente lors d'un soin capillaire" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>

            <!-- Spécial Crépus -->
            <div class="gallery-item" data-category="special">
                <a href="{{ asset('images/crepus-coiffage-protecteur-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/crepus-coiffage-protecteur-01.jpg') }}" alt="Coiffage protecteur pour cheveux crépus" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="special">
                <a href="{{ asset('images/crepus-lissage-naturel-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/crepus-lissage-naturel-01.jpg') }}" alt="Lissage naturel pour cheveux crépus" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
            <div class="gallery-item" data-category="special">
                <a href="{{ asset('images/crepus-tresses-01.jpg') }}" class="glightbox" data-gallery="gallery1">
                    <img src="{{ asset('images/crepus-tresses-01.jpg') }}" alt="Tresses protectrices et stylées" class="w-full h-64 object-cover rounded-lg hover:scale-105 transition-transform duration-300 cursor-pointer">
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Avant/Après -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-12">Transformations Avant/Après</h2>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-stone-50 p-6 rounded-xl shadow-lg">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <span class="block text-xs uppercase mb-1 font-bold text-red-600">Avant</span>
                        <a href="{{ asset('images/transformation-henne-avant.jpg') }}" class="glightbox" data-gallery="before-after-1">
                            <img src="{{ asset('images/transformation-henne-avant.jpg') }}" class="w-full h-48 object-cover rounded-lg" alt="Cheveux avant coloration">
                        </a>
                    </div>
                    <div>
                        <span class="block text-xs uppercase mb-1 font-bold text-green-600">Après</span>
                        <a href="{{ asset('images/transformation-henne-apres.jpg') }}" class="glightbox" data-gallery="before-after-1">
                            <img src="{{ asset('images/transformation-henne-apres.jpg') }}" class="w-full h-48 object-cover rounded-lg" alt="Cheveux après coloration">
                        </a>
                    </div>
                </div>
                <h4 class="font-serif text-xl italic text-vegetal-dark">Coloration complète</h4>
                <p class="text-sm text-stone-500 mt-2">Couverture des cheveux blancs et reflets roux naturels pour un éclat unique.</p>
            </div>

            <div class="bg-stone-50 p-6 rounded-xl shadow-lg">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <span class="block text-xs uppercase mb-1 font-bold text-red-600">Avant</span>
                        <a href="{{ asset('images/transformation-soin-abime-avant.jpg') }}" class="glightbox" data-gallery="before-after-2">
                            <img src="{{ asset('images/transformation-soin-abime-avant.jpg') }}" class="w-full h-48 object-cover rounded-lg" alt="Cheveux abîmés avant soin">
                        </a>
                    </div>
                    <div>
                        <span class="block text-xs uppercase mb-1 font-bold text-green-600">Après</span>
                        <a href="{{ asset('images/transformation-soin-abime-apres.jpg') }}" class="glightbox" data-gallery="before-after-2">
                            <img src="{{ asset('images/transformation-soin-abime-apres.jpg') }}" class="w-full h-48 object-cover rounded-lg" alt="Cheveux réparés après soin">
                        </a>
                    </div>
                </div>
                <h4 class="font-serif text-xl italic text-vegetal-dark">Soin réparateur profond</h4>
                <p class="text-sm text-stone-500 mt-2">Récupération de la fibre capillaire abîmée par la chaleur et les traitements chimiques.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-serif text-3xl italic mb-6">Prête à Transformer Votre Chevelure ?</h2>
        <p class="text-xl text-green-100 mb-8">Prenez rendez-vous pour un diagnostic personnalisé avec notre herboriste</p>
        <a href="{{ route('contact.show') }}" class="bg-white text-vegetal-dark px-8 py-3 rounded-lg font-semibold hover:bg-stone-100 transition">
            Prendre rendez-vous
        </a>
    </div>
</section>
@endsection

@push('scripts')
<!-- Script pour la lightbox (GLightbox) -->
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
<script>
    // Initialisation de la lightbox
    const lightbox = GLightbox({
        touchNavigation: true,
        loop: true,
        autoplayVideos: true
    });

    // Logique des filtres
    function filterGallery(category) {
        const items = document.querySelectorAll('.gallery-item');
        const buttons = document.querySelectorAll('.filter-btn');

        // Mettre à jour le bouton actif
        buttons.forEach(btn => {
            btn.classList.remove('active', 'bg-vegetal-dark', 'text-white');
            btn.classList.add('bg-stone-200', 'text-stone-700');
        });
        event.target.classList.remove('bg-stone-200', 'text-stone-700');
        event.target.classList.add('active', 'bg-vegetal-dark', 'text-white');

        // Filtrer les éléments
        items.forEach(item => {
            if (category === 'all' || item.dataset.category === category) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    }
</script>
@endpush
