@extends('layouts.app')

@section('title', 'À propos - L\'instant, notre histoire et notre philosophie')
@section('description', 'Découvrez l\'histoire de L\'instant, salon de coiffure végétal en Martinique, et notre engagement pour des produits naturels et respectueux.')

@section('content')
<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-vegetal-light to-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="font-serif text-5xl italic mb-6">Notre Histoire</h1>
        <p class="text-xl text-green-100">Plus qu'un salon, une philosophie de vie</p>
    </div>
</section>

<!-- Notre Histoire -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="font-serif text-4xl italic text-vegetal-dark mb-6">L'instant : Né d'une Passion</h2>
                <p class="text-stone-600 mb-4">Fondé en 2018 par Marie Dubois, coiffeuse visagiste passionnée, L'instant est né d'une conviction : la beauté des cheveux réside dans leur santé naturelle.</p>
                <p class="text-stone-600 mb-4">Après des années à observer les dégâts des colorations chimiques sur les chevelures de ses clientes, Marie a décidé de se spécialiser dans les colorations végétales et les soins naturels, formant une équipe partageant la même éthique.</p>
                <p class="text-stone-600">Aujourd'hui, L'instant est reconnu comme l'un des rares salons en Martinique à proposer une alternative 100% naturelle aux produits conventionnels, sans jamais compromettre la qualité et l'esthétique.</p>
            </div>
            <div>
                <img src="{{ asset('images/salon-interieur.jpg') }}" alt="Intérieur du salon" class="rounded-2xl shadow-xl">
            </div>
        </div>
    </div>
</section>

<!-- Notre Philosophie -->
<section class="py-20 bg-stone-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-12">Notre Philosophie</h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-vegetal-dark text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-2xl"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Nature</h3>
                <p class="text-stone-600">Nous utilisons uniquement des ingrédients naturels, issus de l'agriculture biologique lorsque c'est possible.</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-vegetal-dark text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-2xl"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Bienveillance</h3>
                <p class="text-stone-600">Chaque chevelure est unique. Nous écoutons, conseillons et adaptons nos soins à vos besoins spécifiques.</p>
            </div>

            <div class="text-center">
                <div class="w-20 h-20 bg-vegetal-dark text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-award text-2xl"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Expertise</h3>
                <p class="text-stone-600">Notre équipe maîtrise les techniques ancestrales des colorations végétales pour des résultats modernes.</p>
            </div>
        </div>
    </div>
</section>

<!-- Notre Équipe -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-12">Notre Équipe</h2>

        <div class="grid md:grid-cols-3 gap-8">
            <div class="text-center">
                <img src="{{ asset('images/photo-avatar-profil.png') }}" alt="" class="w-48 h-48 rounded-full mx-auto mb-4 object-cover">
                <h3 class="font-serif text-xl text-vegetal-dark mb-2">Xxxx XXXX</h3>
                <p class="text-sm text-stone-500 mb-3">Fondateur & Coiffeure Visagiste</p>
                <p class="text-stone-600 text-sm">Spécialiste en colorations végétales et en diagnostics capillaires.</p>
            </div>

            <div class="text-center">
                <img src="{{ asset('images/photo-avatar-profil.png') }}" alt="" class="w-48 h-48 rounded-full mx-auto mb-4 object-cover">
                <h3 class="font-serif text-xl text-vegetal-dark mb-2">Xxxx XXXX</h3>
                <p class="text-sm text-stone-500 mb-3">Coiffeur Expert</p>
                <p class="text-stone-600 text-sm">Spécialisé dans les coupes homme et les soins pour cheveux crépus.</p>
            </div>

            <div class="text-center">
                <img src="{{ asset('images/photo-avatar-profil.png') }}" alt="" class="w-48 h-48 rounded-full mx-auto mb-4 object-cover">
                <h3 class="font-serif text-xl text-vegetal-dark mb-2">Xxxx XXXX</h3>
                <p class="text-sm text-stone-500 mb-3">Coiffeuse Styliste</p>
                <p class="text-stone-600 text-sm">Expert en coiffages de soirée et en brushing à froid.</p>
            </div>
        </div>
    </div>
</section>

<!-- Nos Valeurs -->
<section class="py-20 bg-vegetal-dark text-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-center mb-12">Nos Engagements</h2>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="flex items-start space-x-4">
                <i class="fas fa-check-circle text-green-400 text-xl mt-1"></i>
                <div>
                    <h3 class="font-semibold text-lg mb-2">Produits Éthiques</h3>
                    <p class="text-green-100">Nous sélectionnons nos fournisseurs pour leur engagement éthique et environnemental.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <i class="fas fa-check-circle text-green-400 text-xl mt-1"></i>
                <div>
                    <h3 class="font-semibold text-lg mb-2">Formation Continue</h3>
                    <p class="text-green-100">Notre équipe se forme régulièrement aux nouvelles techniques naturelles.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <i class="fas fa-check-circle text-green-400 text-xl mt-1"></i>
                <div>
                    <h3 class="font-semibold text-lg mb-2">Zéro Déchet</h3>
                    <p class="text-green-100">Nous nous efforçons de réduire nos déchets et de recycler autant que possible.</p>
                </div>
            </div>

            <div class="flex items-start space-x-4">
                <i class="fas fa-check-circle text-green-400 text-xl mt-1"></i>
                <div>
                    <h3 class="font-semibold text-lg mb-2">Transparence</h3>
                    <p class="text-green-100">Nous communiquons ouvertement sur la composition de nos produits.</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
