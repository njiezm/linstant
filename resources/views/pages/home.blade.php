@extends('layouts.app')

@section('title', 'L\'instant - Salon de coiffure végétal en Martinique')
@section('description', 'Votre expert visagiste en Martinique. Colorations végétales, soins naturels, coupes et coiffages respectueux de votre chevelure.')

@section('content')
<!-- Hero Section -->
<section class="relative h-screen flex items-center justify-center overflow-hidden">
    <div class="absolute inset-0">
        <img src="{{ asset('images/salon.jpg') }}" alt="Salon L'instant" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    </div>
    <div class="relative z-10 text-center text-white px-4">
        <h1 class="font-serif text-5xl md:text-7xl italic mb-6">L'instant</h1>
        <p class="text-xl md:text-2xl mb-8 font-light">L'art de la coiffure végétale en Martinique</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact.show') }}" class="bg-vegetal-dark hover:bg-green-800 text-white px-8 py-3 rounded-lg transition">Prendre rendez-vous</a>
            <a href="{{ route('services') }}" class="border-2 border-white text-white hover:bg-white hover:text-vegetal-dark px-8 py-3 rounded-lg transition">Découvrir nos services</a>
        </div>
    </div>
</section>

<!-- Section Philosophie -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4 grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="font-serif text-4xl italic text-vegetal-dark mb-6">La Beauté au Naturel</h2>
            <p class="text-stone-600 mb-4">Chez L'instant, nous croyons en la puissance des plantes pour révéler la beauté naturelle de vos cheveux. Notre expertise en coloration végétale et en soins naturels vous offre une alternative saine aux produits chimiques traditionnels.</p>
            <p class="text-stone-600 mb-6">Chaque prestation est un moment de bien-être, où nous prenons le temps d'écouter vos besoins et de vous conseiller les meilleures solutions pour sublimer votre chevelure en toute sécurité.</p>
            <a href="{{ route('about') }}" class="inline-flex items-center text-vegetal-dark font-semibold hover:text-green-600 transition">
                En savoir plus sur notre philosophie <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        <div class="relative">
            <img src="{{ asset('images/coloration.jpg') }}" alt="Coloration végétale" class="rounded-2xl shadow-xl">
            <div class="absolute -bottom-6 -right-6 bg-vegetal-dark text-white p-6 rounded-xl">
                <p class="text-3xl font-bold">100%</p>
                <p class="text-sm">Naturel</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Accueil -->
<section class="py-20 bg-stone-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-4">Nos Spécialités</h2>
        <p class="text-center text-stone-500 mb-12 max-w-3xl mx-auto">Découvrez notre gamme de services entièrement naturels pour prendre soin de vos cheveux</p>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-2xl text-vegetal-dark"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Colorations Végétales</h3>
                <p class="text-stone-600 mb-4">Henné, indigo, brou de noix... Des couleurs éclatantes sans produits chimiques</p>
                <a href="{{ route('services') }}#coloration" class="text-vegetal-dark font-semibold text-sm hover:text-green-600 transition">Découvrir →</a>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-spa text-2xl text-vegetal-dark"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Soins Naturels</h3>
                <p class="text-stone-600 mb-4">Masques à l'argile, huiles essentielles, soins profonds personnalisés</p>
                <a href="{{ route('services') }}#soins" class="text-vegetal-dark font-semibold text-sm hover:text-green-600 transition">Découvrir →</a>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm hover:shadow-xl transition text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-cut text-2xl text-vegetal-dark"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Coupes & Coiffage</h3>
                <p class="text-stone-600 mb-4">Coupe sur-mesure, brushing, coiffage pour toutes occasions</p>
                <a href="{{ route('services') }}#coupes" class="text-vegetal-dark font-semibold text-sm hover:text-green-600 transition">Découvrir →</a>
            </div>
        </div>
    </div>
</section>

<!-- Témoignages -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-12">Ce Que Disent Nos Clientes</h2>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-stone-50 p-8 rounded-2xl">
                <div class="flex mb-4">
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <p class="text-stone-600 mb-4 italic">"Une révélation ! Mes cheveux n'ont jamais été aussi beaux depuis que j'utilise les colorations végétales. Marie est une vraie professionnelle qui sait conseiller."</p>
                <p class="font-semibold text-vegetal-dark">- Sophie L.</p>
            </div>

            <div class="bg-stone-50 p-8 rounded-2xl">
                <div class="flex mb-4">
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <p class="text-stone-600 mb-4 italic">"J'adore l'ambiance du salon et les produits naturels. Mon brushing tient 3 jours ! Je recommande vivement."</p>
                <p class="font-semibold text-vegetal-dark">- Amandine M.</p>
            </div>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('testimonials') }}" class="text-vegetal-dark font-semibold hover:text-green-600 transition">
                Voir tous les témoignages <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<!-- CTA Final -->
<section class="py-20 bg-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-serif text-4xl italic mb-6">Prête à Révéler la Beauté Naturelle de Vos Cheveux ?</h2>
        <p class="text-xl mb-8 text-green-100">Contactez-nous dès aujourd'hui pour un diagnostic personnalisé</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:0696944526" class="bg-white text-vegetal-dark px-8 py-3 rounded-lg font-semibold hover:bg-stone-100 transition">
                <i class="fas fa-phone mr-2"></i> Appeler
            </a>
            <a href="{{ route('contact.show') }}" class="border-2 border-white text-white hover:bg-white hover:text-vegetal-dark px-8 py-3 rounded-lg font-semibold transition">
                <i class="fas fa-envelope mr-2"></i> Envoyer un message
            </a>
        </div>
    </div>
</section>
@endsection
