@extends('front.fixe')
@section('titre', 'Accueil')
@section('body')

@php
$config = DB::table('configs')->first();
$service = DB::table('services')->get();
$produit = DB::table('produits')->get();
@endphp
<style>
    .axil-breadcrumb-item1 {
        font-size: 14px;
        color: #EFB121;
    }

    .axil-breadcrumb-item.active {
        font-weight: bold;
        color: #EFB121;
    }

    .axil-breadcrumb-item:not(.active)::after {
        content: " / ";
        color: #EFB121;
    }

    /* --- Réduction des écarts entre les composants vers le bas --- */

    /* Réduit l'espace interne (haut/bas) de toutes les sections majeures */
    .axil-section-gap,
    .axil-section-gapcommon,
    .axil-product-area,
    .axil-most-view-area,
    .tp-blog-area {
        padding-top: 40px !important;
        padding-bottom: 40px !important;
    }

    /* Réduit l'espace sous les blocs de titres de chaque section */
    .section-title-wrapper,
    .tp-blog-title-box,
    .mb-60,
    .mb-55,
    .mb-40 {
        margin-bottom: 20px !important;
    }

    /* Ajustements spécifiques pour les écrans mobiles */
    @media (max-width: 767px) {

        .axil-section-gap,
        .axil-section-gapcommon,
        .axil-product-area {
            padding-top: 25px !important;
            padding-bottom: 25px !important;
        }

        .mb-60,
        .mb-55,
        .mb-40 {
            margin-bottom: 15px !important;
        }

        /* Supprime les marges négatives hautes qui créent parfois des décalages bizarres */
        .mt--20,
        .mt--40 {
            margin-top: 0px !important;
        }
    }
</style>
<main class="main-wrapper">

<div id="pwa-install-box" style="display:none; position:fixed; bottom:20px; left:15px; right:15px; background:white; padding:18px; border-radius:12px; box-shadow:0 4px 20px #0002; z-index:9999;">
    <strong>Installer IMOVIKO</strong>
    <p>Ajoutez IMOVIKO à votre écran d'accueil pour y accéder facilement.</p>

    <button id="pwa-install-btn">
        Installer
    </button>

    <button id="pwa-close-btn">
        Plus tard
    </button>
</div>




    @include('front.components.banner')
    
    @livewire('front.accueil')

    @include('front.components.stat')

    <!-- End About Area  -->


    <!-- End Expolre Product Area  -->
    @include('front.components.testimonials')

</main>

<script>
let deferredPrompt;

window.addEventListener('beforeinstallprompt', (event) => {
    event.preventDefault();

    deferredPrompt = event;

    if (!localStorage.getItem('pwa-dismissed')) {
        document.getElementById('pwa-install-box').style.display = 'block';
    }
});

document.getElementById('pwa-install-btn')
    .addEventListener('click', async () => {

        if (!deferredPrompt) return;

        deferredPrompt.prompt();

        const result = await deferredPrompt.userChoice;

        if (result.outcome === 'accepted') {
            document.getElementById('pwa-install-box').style.display = 'none';
        }

        deferredPrompt = null;
    });

document.getElementById('pwa-close-btn')
    .addEventListener('click', () => {
        document.getElementById('pwa-install-box').style.display = 'none';
        localStorage.setItem('pwa-dismissed', '1');
    });

window.addEventListener('appinstalled', () => {
    document.getElementById('pwa-install-box').style.display = 'none';
});
</script>




@endsection