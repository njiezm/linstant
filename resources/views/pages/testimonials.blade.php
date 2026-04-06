@extends('layouts.app')

@section('title', 'Témoignages - Ce que disent nos clientes de L\'instant')
@section('description', 'Découvrez les témoignages de nos clientes satisfaites de nos services de coiffure végétale en Martinique.')

@section('content')
<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-vegetal-light to-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="font-serif text-5xl italic mb-6">Témoignages</h1>
        <p class="text-xl text-green-100">Ce que nos clientes disent de nous</p>
    </div>
</section>

<!-- Témoignages -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-stone-50 p-8 rounded-xl">
                <div class="flex mb-4">
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <p class="text-stone-600 mb-6 italic">"Une révélation ! Mes cheveux n'ont jamais été aussi beaux depuis que j'utilise les colorations végétales. Marie est une vraie professionnelle qui sait conseiller."</p>
                <div class="flex items-center">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b332c1ca?auto=format&fit=crop&q=80&w=100" alt="Sophie" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <p class="font-semibold text-vegetal-dark">Sophie L.</p>
                        <p class="text-sm text-stone-500">Coloration henné</p>
                    </div>
                </div>
            </div>

            <div class="bg-stone-50 p-8 rounded-xl">
                <div class="flex mb-4">
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <p class="text-stone-600 mb-6 italic">"J'adore l'ambiance du salon et les produits naturels. Mon brushing tient 3 jours ! Je recommande vivement."</p>
                <div class="flex items-center">
                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&q=80&w=100" alt="Amandine" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <p class="font-semibold text-vegetal-dark">Amandine M.</p>
                        <p class="text-sm text-stone-500">Brushing</p>
                    </div>
                </div>
            </div>

            <div class="bg-stone-50 p-8 rounded-xl">
                <div class="flex mb-4">
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <p class="text-stone-600 mb-6 italic">"Enfin un salon qui comprend les cheveux crépus ! Le défrisage naturel est doux et mes cheveux sont en pleine santé."</p>
                <div class="flex items-center">
                    <img src="https://images.unsplash.com/photo-1494790108755-2616b332c1ca?auto=format&fit=crop&q=80&w=100" alt="Fatou" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <p class="font-semibold text-vegetal-dark">Fatou S.</p>
                        <p class="text-sm text-stone-500">Défrisage naturel</p>
                    </div>
                </div>
            </div>

            <div class="bg-stone-50 p-8 rounded-xl">
                <div class="flex mb-4">
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <p class="text-stone-600 mb-6 italic">"Le soin à l'argile a transformé mon cuir chevelu. Plus de démangeaisons et mes cheveux repoussent plus vite !"</p>
                <div class="flex items-center">
                    <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=100" alt="Céline" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <p class="font-semibold text-vegetal-dark">Céline D.</p>
                        <p class="text-sm text-stone-500">Soin argile</p>
                    </div>
                </div>
            </div>

            <div class="bg-stone-50 p-8 rounded-xl">
                <div class="flex mb-4">
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <p class="text-stone-600 mb-6 italic">"Ma coupe est parfaite ! Thomas a su comprendre ce que je voulais même si je ne savais pas l'expliquer."</p>
                <div class="flex items-center">
                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=100" alt="Lucas" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <p class="font-semibold text-vegetal-dark">Lucas B.</p>
                        <p class="text-sm text-stone-500">Coupe homme</p>
                    </div>
                </div>
            </div>

            <div class="bg-stone-50 p-8 rounded-xl">
                <div class="flex mb-4">
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                    <i class="fas fa-star text-yellow-500"></i>
                </div>
                <p class="text-stone-600 mb-6 italic">"Les tresses protectrices sont magnifiques et ont duré 3 semaines. Mes cheveux ont poussé de 2cm !"</p>
                <div class="flex items-center">
                    <img src="https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?auto=format&fit=crop&q=80&w=100" alt="Marina" class="w-12 h-12 rounded-full mr-4">
                    <div>
                        <p class="font-semibold text-vegetal-dark">Marina K.</p>
                        <p class="text-sm text-stone-500">Tresses protectrices</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Vidéos Témoignages -->
<section class="py-20 bg-stone-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-12">Témoignages Vidéo</h2>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="relative rounded-lg overflow-hidden bg-stone-200 h-64 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-vegetal-dark text-white rounded-full flex items-center justify-center cursor-pointer hover:bg-green-800 transition">
                            <i class="fas fa-play text-xl ml-1"></i>
                        </div>
                        <p class="text-stone-600">Témoignage de Sophie</p>
                    </div>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mt-4">"Mon expérience avec le henné"</h3>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="relative rounded-lg overflow-hidden bg-stone-200 h-64 flex items-center justify-center">
                    <div class="text-center">
                        <div class="w-16 h-16 mx-auto mb-4 bg-vegetal-dark text-white rounded-full flex items-center justify-center cursor-pointer hover:bg-green-800 transition">
                            <i class="fas fa-play text-xl ml-1"></i>
                        </div>
                        <p class="text-stone-600">Témoignage de Fatou</p>
                    </div>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mt-4">"Mes cheveux crépus ont changé"</h3>
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="py-20 bg-vegetal-dark text-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid md:grid-cols-4 gap-8 text-center">
            <div>
                <p class="text-5xl font-bold mb-2">500+</p>
                <p class="text-green-100">Clientes satisfaites</p>
            </div>
            <div>
                <p class="text-5xl font-bold mb-2">100%</p>
                <p class="text-green-100">Produits naturels</p>
            </div>
            <div>
                <p class="text-5xl font-bold mb-2">5</p>
                <p class="text-green-100">Années d'expérience</p>
            </div>
            <div>
                <p class="text-5xl font-bold mb-2">50+</p>
                <p class="text-green-100">Transformations réussies</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-serif text-3xl italic text-vegetal-dark mb-6">Partagez Votre Expérience</h2>
        <p class="text-lg text-stone-600 mb-8">Votre avis compte pour nous et aide d'autres personnes à faire leur choix</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact.show') }}" class="bg-vegetal-dark text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-800 transition">
                Laisser un témoignage
            </a>
            <a href="https://share.google/kQgdVL4EhReTAJ1Tt" target="_blank" class="border-2 border-vegetal-dark text-vegetal-dark px-6 py-3 rounded-lg font-semibold hover:bg-vegetal-dark hover:text-white transition">
                <i class="fab fa-google mr-2"></i> Avis Google
            </a>
        </div>
    </div>
</section>
@endsection
