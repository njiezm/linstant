@extends('layouts.app')

@section('title', 'Contact - L\'instant, salon de coiffure végétal en Martinique')
@section('description', 'Contactez L\'instant pour prendre rendez-vous ou obtenir des informations sur nos services de coiffure végétale. Adresse : 207 Rte de Redoute, Fort-de-France.')

@section('content')
<!-- Hero Section -->
<section class="py-20 bg-gradient-to-br from-vegetal-light to-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h1 class="font-serif text-5xl italic mb-6">Contactez-nous</h1>
        <p class="text-xl text-green-100">Nous sommes à votre écoute pour répondre à toutes vos questions</p>
    </div>
</section>

<!-- Contact Info -->
<section class="py-20 bg-white">
    <div class="max-w-6xl mx-auto px-4">
        <div class="grid md:grid-cols-3 gap-8 mb-16">
            <div class="text-center">
                <div class="w-16 h-16 bg-vegetal-dark text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-phone text-xl"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-2">Par Téléphone</h3>
                <p class="text-stone-600 mb-4">0696 94 45 26</p>
                <p class="text-sm text-stone-500">Du mardi au samedi</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-vegetal-dark text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-envelope text-xl"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-2">Par E-mail</h3>
                <p class="text-stone-600 mb-4">contact@linstant-martinique.com</p>
                <p class="text-sm text-stone-500">Réponse sous 24h</p>
            </div>

            <div class="text-center">
                <div class="w-16 h-16 bg-vegetal-dark text-white rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-map-marker-alt text-xl"></i>
                </div>
                <h3 class="font-serif text-xl text-vegetal-dark mb-2">Adresse</h3>
                <p class="text-stone-600 mb-4">207 Rte de Redoute<br>97200 Fort-de-France</p>
                <p class="text-sm text-stone-500">Sur rendez-vous uniquement</p>
            </div>
        </div>
    </div>
</section>

<!-- Section Carte et Informations -->
<section class="py-20 bg-stone-50">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="font-serif text-3xl italic text-vegetal-dark text-center mb-12">Retrouvez-nous à notre Salon</h2>

        <div class="grid md:grid-cols-2 gap-12 items-center">
            <!-- Colonne de la carte -->
            <div class="w-full h-96 md:h-full min-h-[400px] rounded-xl overflow-hidden shadow-xl border border-stone-200">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3745.6535177337475!2d-61.07135232499488!3d14.604664784068734!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8c6f6179e0b3b3b3%3A0x1a2b3c4d5e6f7g8h!2s207%20Rte%20de%20Redoute%2C%20Fort-de-France%2097200%2C%20Martinique!5e0!3m2!1sfr!2smq!4v1678886400000!5m2!1sfr!2smq"
                    width="100%"
                    height="100%"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

            <!-- Colonne des informations et du bouton -->
            <div class="p-8">
                <h3 class="font-serif text-2xl text-vegetal-dark mb-6">En Bref</h3>

                <div class="space-y-4 mb-8">
                    <p class="flex items-start text-stone-600">
                        <i class="fas fa-map-marker-alt text-vegetal-dark mr-3 mt-1"></i>
                        <span>L'instant, Coiffure Végétale<br>207 Route de Redoute<br>97200 Fort-de-France</span>
                    </p>
                    <p class="flex items-center text-stone-600">
                        <i class="fas fa-phone text-vegetal-dark mr-3"></i>
                        <a href="tel:0696944526" class="hover:text-vegetal-dark transition">0696 94 45 26</a>
                    </p>
                    <p class="flex items-center text-stone-600">
                        <i class="fas fa-envelope text-vegetal-dark mr-3"></i>
                        <a href="mailto:contact@linstant-martinique.com" class="hover:text-vegetal-dark transition">contact@linstant-martinique.com</a>
                    </p>
                </div>

                <a href="https://www.google.com/maps/dir/?api=1&destination=207+Rte+de+Redoute+97200+Fort-de-France+Martinique" target="_blank" class="bg-vegetal-dark text-white px-6 py-3 rounded-lg font-semibold hover:bg-green-800 transition inline-flex items-center">
                    <i class="fas fa-directions mr-2"></i> Obtenir l'itinéraire
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Formulaire de Contact -->
<section class="py-20 bg-white">
    <div class="max-w-2xl mx-auto px-4">
        <h2 class="font-serif text-3xl italic text-vegetal-dark text-center mb-12">Envoyez-nous un Message</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('contact.send') }}" method="POST" class="bg-stone-50 p-8 rounded-2xl shadow-lg">
            @csrf
            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Nom *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full px-4 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
                    @error('name')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Prénom *</label>
                    <input type="text" name="firstname" value="{{ old('firstname') }}" required
                           class="w-full px-4 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
                    @error('firstname')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
                    @error('email')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-2">Téléphone *</label>
                    <input type="tel" name="phone" value="{{ old('phone') }}" required
                           class="w-full px-4 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
                    @error('phone')
                        <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-stone-700 mb-2">Sujet *</label>
                <select name="subject" required
                        class="w-full px-4 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">
                    <option value="">Sélectionnez un sujet</option>
                    <option value="rendez-vous">Prise de rendez-vous</option>
                    <option value="information">Demande d'information</option>
                    <option value="devis">Demande de devis</option>
                    <option value="autre">Autre</option>
                </select>
                @error('subject')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-stone-700 mb-2">Message *</label>
                <textarea name="message" rows="5" required
                          class="w-full px-4 py-2 border border-stone-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-400">{{ old('message') }}</textarea>
                @error('message')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div class="text-center">
                <button type="submit" class="bg-vegetal-dark text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-800 transition">
                    Envoyer le message
                </button>
                <p class="text-sm text-stone-500 mt-4">Nous vous répondrons dans les plus brefs délais.</p>
            </div>
        </form>
    </div>
</section>

<!-- Horaires -->
<section class="py-20 bg-vegetal-dark text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-serif text-3xl italic mb-8">Nos Horaires</h2>

        <div class="grid md:grid-cols-2 gap-8 max-w-2xl mx-auto">
            <div class="bg-stone-800 p-6 rounded-xl">
                <h3 class="font-semibold mb-4">Semaine</h3>
                <div class="space-y-2 text-sm">
                    <p>Lundi : Fermé</p>
                    <p>Mardi : 8h30 - 16h30</p>
                    <p>Mercredi : 13h00 - 18h00</p>
                    <p>Jeudi : 8h30 - 16h30</p>
                    <p>Vendredi : 8h30 - 16h30</p>
                </div>
            </div>

            <div class="bg-stone-800 p-6 rounded-xl">
                <h3 class="font-semibold mb-4">Week-end</h3>
                <div class="space-y-2 text-sm">
                    <p>Samedi : 9h00 - 18h00</p>
                    <p>Dimanche : Fermé</p>
                    <p class="mt-4 text-green-300">Sur rendez-vous uniquement</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
