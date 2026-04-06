@extends('layouts.app')

@section('title', 'Nos Services - Soins capillaires naturels, produits d\'herboristerie, traitements personnalisés')
@section('description', 'Découvrez tous nos services de soins capillaires naturels : traitements personnalisés par notre herboriste diplômée, soins profonds, coupes, coiffages, spécial cheveux crépus et bouclés.')

@section('content')
<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-vegetal-light to-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="font-serif text-5xl italic mb-6">Nos Services</h1>
        <p class="text-xl text-green-100">Des prestations 100% naturelles par notre herboriste diplômée pour sublimer votre chevelure</p>
    </div>
</section>

<!-- Coupes & Coiffage -->
<section id="coupes" class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-4">Coupes & Coiffage</h2>
        <p class="text-center text-stone-500 mb-12 max-w-3xl mx-auto">Des coupes sur-mesure qui mettent en valeur votre visage et votre style de vie</p>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-stone-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-vegetal-dark text-white rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-female"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Coupe Femme</h3>
                <p class="text-stone-600 mb-4">Shampoing bio, coupe sur-mesure, coiffage et conseil d'entretien.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Diagnostic capillaire personnalisé</li>
                    <li>• Coupe adaptée à votre morphologie</li>
                    <li>• Coiffage de finition</li>
                </ul>
            </div>

            <div class="bg-stone-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-vegetal-dark text-white rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-male"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Coupe Homme</h3>
                <p class="text-stone-600 mb-4">Shampoing bio, coupe précise, finition et produit de coiffage naturel.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Coupe classique ou moderne</li>
                    <li>• Taille de barbe incluse</li>
                    <li>• Produits de finition naturels</li>
                </ul>
            </div>

            <div class="bg-stone-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-vegetal-dark text-white rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-child"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Coupe Enfant</h3>
                <p class="text-stone-600 mb-4">Coupe douce et rapide pour les enfants (-12 ans) dans une ambiance bienveillante.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Approche pédagogique</li>
                    <li>• Produits doux et naturels</li>
                    <li>• Rapidité et confort</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Soins Colorants Naturels -->
<section id="soins-naturels" class="py-20 bg-stone-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-4">Soins Colorants Naturels</h2>
        <p class="text-center text-stone-500 mb-12 max-w-3xl mx-auto">Des traitements personnalisés par notre herboriste diplômée, utilisant la puissance des plantes pour sublimer votre chevelure</p>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="w-12 h-12 bg-green-100 text-vegetal-dark rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-palette"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Traitements à base de plantes</h3>
                <p class="text-stone-600 mb-4">Soin 100% naturel préparé par notre herboriste pour des nuances riches et profondes.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Couvre 100% les cheveux blancs</li>
                    <li>• Durée de 4 à 6 semaines</li>
                    <li>• Effet conditionnant</li>
                </ul>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="w-12 h-12 bg-green-100 text-vegetal-dark rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-sun"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Éclat naturel</h3>
                <p class="text-stone-600 mb-4">Pour des reflets naturels allant du blond doré au châtain profond.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Effet soleil naturel</li>
                    <li>• Idéal pour les blonds</li>
                    <li>• Protège et renforce</li>
                </ul>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm">
                <div class="w-12 h-12 bg-green-100 text-vegetal-dark rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-magic"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Préparations personnalisées</h3>
                <p class="text-stone-600 mb-4">Création de soins uniques selon les besoins de votre chevelure.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Diagnostic personnalisé par notre herboriste</li>
                    <li>• Formules sur-mesure</li>
                    <li>• Résultat adapté à vos besoins</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Soins Naturels -->
<section id="soins" class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-4">Soins Profonds</h2>
        <p class="text-center text-stone-500 mb-12 max-w-3xl mx-auto">Des traitements naturels préparés par notre herboriste diplômée pour réparer, nourrir et revitaliser votre chevelure</p>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-stone-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-vegetal-dark text-white rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-spa"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Soin Purifiant</h3>
                <p class="text-stone-600 mb-4">Détoxification et purification du cuir chevelu avec des argiles sélectionnées.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Élimine les impuretés</li>
                    <li>• Régule la sécrétion de sébum</li>
                    <li>• Stimule la pousse</li>
                </ul>
            </div>

            <div class="bg-stone-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-vegetal-dark text-white rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-tint"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Soin Hydratant</h3>
                <p class="text-stone-600 mb-4">Hydratation intense avec des préparations à base de plantes et d'huiles végétales.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Restaure l'hydratation</li>
                    <li>• Assouplit la fibre</li>
                    <li>• Apporte brillance</li>
                </ul>
            </div>

            <div class="bg-stone-50 p-6 rounded-xl">
                <div class="w-12 h-12 bg-vegetal-dark text-white rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-leaf"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-3">Soin Reparateur</h3>
                <p class="text-stone-600 mb-4">Réparation profonde pour cheveux abîmés avec des actifs naturels concentrés.</p>
                <ul class="text-sm text-stone-500 space-y-1">
                    <li>• Reconstruction de la fibre</li>
                    <li>• Protection des pointes</li>
                    <li>• Effet anti-casse</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Spécial Cheveux Crépus/Bouclés -->
<section class="py-20 bg-vegetal-dark text-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-center mb-4">Spécial Cheveux Crépus & Bouclés</h2>
        <p class="text-center text-green-100 mb-12 max-w-3xl mx-auto">Une expertise reconnue par notre herboriste diplômée pour sublimer les cheveux texturés en toute naturalité</p>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-stone-800 p-6 rounded-xl">
                <div class="w-12 h-12 bg-green-100 text-vegetal-dark rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-hand-sparkles"></i>
                </div>
                <h3 class="font-serif text-xl mb-3">Lissage Naturel</h3>
                <p class="text-green-100 mb-4">Lissage doux sans produits chimiques agressifs.</p>
                <ul class="text-sm text-green-200 space-y-1">
                    <li>• Protège le cuir chevelu</li>
                    <li>• Respecte la fibre capillaire</li>
                    <li>• Durée de 3 à 4 semaines</li>
                </ul>
            </div>

            <div class="bg-stone-800 p-6 rounded-xl">
                <div class="w-12 h-12 bg-green-100 text-vegetal-dark rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-braid"></i>
                </div>
                <h3 class="font-serif text-xl mb-3">Coiffages Protecteurs</h3>
                <p class="text-green-100 mb-4">Tresses, vanilles, nattes protectrices.</p>
                <ul class="text-sm text-green-200 space-y-1">
                    <li>• Protège la longueur</li>
                    <li>• Favorise la pousse</li>
                    <li>• Styles variés et durables</li>
                </ul>
            </div>

            <div class="bg-stone-800 p-6 rounded-xl">
                <div class="w-12 h-12 bg-green-100 text-vegetal-dark rounded-lg flex items-center justify-center mb-4">
                    <i class="fas fa-water"></i>
                </div>
                <h3 class="font-serif text-xl mb-3">Hydratation Profonde</h3>
                <p class="text-green-100 mb-4">Soins spécifiques pour cheveux crépus préparés par notre herboriste.</p>
                <ul class="text-sm text-green-200 space-y-1">
                    <li>• Prévient la sécheresse</li>
                    <li>• Définit les boucles</li>
                    <li>• Apporte souplesse</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Notre Expertise en Herboristerie -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-4xl italic text-vegetal-dark text-center mb-4">Notre Expertise en Herboristerie</h2>
        <p class="text-center text-stone-500 mb-12 max-w-3xl mx-auto">Une connaissance approfondie des plantes et de leurs bienfaits pour vos cheveux</p>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <img src="images/herboristerie.jpg" alt="Herboristerie" class="rounded-xl shadow-lg w-full">
            </div>
            <div>
                <h3 class="font-serif text-2xl text-vegetal-dark mb-4">Des préparations uniques</h3>
                <p class="text-stone-600 mb-4">Notre herboriste diplômée sélectionne avec soin chaque plante et chaque ingrédient naturel pour créer des formules sur-mesure adaptées à votre type de cheveux et à vos besoins spécifiques.</p>
                <p class="text-stone-600 mb-4">Grâce à notre connaissance des propriétés des plantes, nous vous proposons des traitements qui respectent l'équilibre naturel de votre chevelure tout en offrant des résultats visibles et durables.</p>
                <ul class="text-stone-600 space-y-2">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                        <span>Formules 100% naturelles sans additifs chimiques</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                        <span>Plantes sélectionnées pour leur qualité et leur efficacité</span>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-green-600 mt-1 mr-2"></i>
                        <span>Préparations fraîches pour une efficacité maximale</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="py-20 bg-stone-50">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-serif text-4xl italic text-vegetal-dark mb-6">Prête à Découvrir les Bienfaits des Plantes ?</h2>
        <p class="text-xl text-stone-600 mb-8">Consultez notre herboriste diplômée pour un diagnostic gratuit et personnalisé</p>
        <a href="{{ route('contact.show') }}" class="bg-vegetal-dark text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-800 transition">
            Prendre rendez-vous
        </a>
    </div>
</section>
@endsection
