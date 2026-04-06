@extends('layouts.app')

@section('title', 'Tarifs - L\'instant, salon de soins capillaires naturels en Martinique')
@section('description', 'Découvrez nos tarifs pour tous nos soins capillaires naturels : traitements personnalisés, soins profonds, coupes, coiffages et spécial cheveux crépus et bouclés.')

@section('content')
<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-vegetal-light to-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="font-serif text-5xl italic mb-6">Nos Tarifs</h1>
        <p class="text-xl text-green-100">Des soins naturels et personnalisés à des prix justes</p>
    </div>
</section>

<!-- Tarifs Coupes -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-3xl italic text-vegetal-dark text-center mb-12">Coupes & Coiffage</h2>

        <div class="grid md:grid-cols-2 gap-8 mb-16">
            <div class="bg-stone-50 p-8 rounded-xl">
                <h3 class="font-serif text-2xl text-vegetal-dark mb-6">Femme</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-stone-200">
                        <span>Coupe + Shampoing bio</span>
                        <span class="font-semibold text-vegetal-dark">45€</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-stone-200">
                        <span>Coupe + Brushing</span>
                        <span class="font-semibold text-vegetal-dark">65€</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-stone-200">
                        <span>Brushing seul</span>
                        <span class="font-semibold text-vegetal-dark">40€</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-stone-200">
                        <span>Chignon simple</span>
                        <span class="font-semibold text-vegetal-dark">35€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Chignon complexe / Soirée</span>
                        <span class="font-semibold text-vegetal-dark">55€</span>
                    </div>
                </div>
            </div>

            <div class="bg-stone-50 p-8 rounded-xl">
                <h3 class="font-serif text-2xl text-vegetal-dark mb-6">Homme & Enfant</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center pb-3 border-b border-stone-200">
                        <span>Coupe Homme</span>
                        <span class="font-semibold text-vegetal-dark">30€</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-stone-200">
                        <span>Coupe + Barbe</span>
                        <span class="font-semibold text-vegetal-dark">40€</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-stone-200">
                        <span>Barbe seule</span>
                        <span class="font-semibold text-vegetal-dark">15€</span>
                    </div>
                    <div class="flex justify-between items-center pb-3 border-b border-stone-200">
                        <span>Enfant (-12 ans)</span>
                        <span class="font-semibold text-vegetal-dark">20€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span>Enfant (12-16 ans)</span>
                        <span class="font-semibold text-vegetal-dark">25€</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tarifs Soins Colorants Naturels -->
<section class="py-20 bg-stone-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-3xl italic text-vegetal-dark text-center mb-12">Soins Colorants Naturels</h2>
        <p class="text-center text-stone-500 mb-12 max-w-3xl mx-auto">Des traitements personnalisés par notre herboriste diplômée pour une couleur saine et éclatante</p>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="font-serif text-xl text-vegetal-dark mb-4">Soins à base de plantes</h3>
                <p class="text-sm text-stone-500 mb-3">Henné, Indigo, et autres poudres tinctoriales</p>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Application sur racines</span>
                        <span class="font-semibold">55€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Application complète</span>
                        <span class="font-semibold">85€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Supplément cheveux longs</span>
                        <span class="font-semibold">+20€</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="font-serif text-xl text-vegetal-dark mb-4">Mélanges personnalisés</h3>
                <p class="text-sm text-stone-500 mb-3">Préparation sur-mesure par notre herboriste</p>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Application sur racines</span>
                        <span class="font-semibold">65€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Application complète</span>
                        <span class="font-semibold">95€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Supplément cheveux longs</span>
                        <span class="font-semibold">+25€</span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <h3 class="font-serif text-xl text-vegetal-dark mb-4">Bains de couleur - Éclat</h3>
                <p class="text-sm text-stone-500 mb-3">Pour reflets et brillance naturels</p>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Soin reflets</span>
                        <span class="font-semibold">45€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Soin brillance</span>
                        <span class="font-semibold">35€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Supplément cheveux longs</span>
                        <span class="font-semibold">+15€</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tarifs Soins -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-3xl italic text-vegetal-dark text-center mb-12">Soins Profonds & Traitements</h2>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-stone-50 p-6 rounded-xl">
                <h3 class="font-serif text-xl text-vegetal-dark mb-4">Soins Naturels</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Soin purifiant à l'argile</span>
                        <span class="font-semibold">40€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Soin hydratant aux plantes</span>
                        <span class="font-semibold">45€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Soin réparateur aux huiles</span>
                        <span class="font-semibold">50€</span>
                    </div>
                </div>
            </div>

            <div class="bg-stone-50 p-6 rounded-xl">
                <h3 class="font-serif text-xl text-vegetal-dark mb-4">Spécial Crépus & Bouclés</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Lissage naturel à base de plantes</span>
                        <span class="font-semibold">70€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Coiffage protecteur</span>
                        <span class="font-semibold">45€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Hydratation profonde spéciale</span>
                        <span class="font-semibold">55€</span>
                    </div>
                </div>
            </div>

            <div class="bg-stone-50 p-6 rounded-xl">
                <h3 class="font-serif text-xl text-vegetal-dark mb-4">Forfaits Sur-Mesure</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Coupe + Soin profond</span>
                        <span class="font-semibold">75€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Soin colorant + Coupe</span>
                        <span class="font-semibold">110€</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm">Forfait Complet (3h)</span>
                        <span class="font-semibold">140€</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Informations Complémentaires -->
<section class="py-20 bg-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4">
        <h2 class="font-serif text-3xl italic text-center mb-8">Informations Importantes</h2>

        <div class="space-y-6">
            <div class="flex items-start space-x-3">
                <i class="fas fa-info-circle text-green-400 mt-1"></i>
                <div>
                    <h3 class="font-semibold mb-2">Modalités de paiement</h3>
                    <p class="text-green-100 text-sm">Espèces, chèques, Carte Bancaire, Chèques vacances acceptés</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <i class="fas fa-clock text-green-400 mt-1"></i>
                <div>
                    <h3 class="font-semibold mb-2">Annulation</h3>
                    <p class="text-green-100 text-sm">Toute annulation doit être faite 24h à l'avance, sinon 50% de la prestation sera dû</p>
                </div>
            </div>

            <div class="flex items-start space-x-3">
                <i class="fas fa-gift text-green-400 mt-1"></i>
                <div>
                    <h3 class="font-semibold mb-2">Carte de fidélité</h3>
                    <p class="text-green-100 text-sm">5 prestations achetées = la 6ème offerte (de même valeur ou inférieure)</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-serif text-3xl italic text-vegetal-dark mb-6">Des Questions sur nos Tarifs ?</h2>
        <p class="text-lg text-stone-600 mb-8">N'hésitez pas à nous contacter pour un diagnostic et un devis personnalisé par notre herboriste</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="tel:0696944526" class="bg-vegetal-dark text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-800 transition">
                <i class="fas fa-phone mr-2"></i> 0696 94 45 26
            </a>
            <a href="{{ route('contact.show') }}" class="border-2 border-vegetal-dark text-vegetal-dark px-6 py-3 rounded-lg font-semibold hover:bg-vegetal-dark hover:text-white transition">
                <i class="fas fa-envelope mr-2"></i> Nous écrire
            </a>
        </div>
    </div>
</section>
@endsection
