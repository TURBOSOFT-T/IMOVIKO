<?php

namespace App\Livewire\Front;

use App\Models\config;
use App\Models\produits;
use Livewire\Component;
use Illuminate\Support\Str;

class Accueil extends Component
{
    public ?produits $selectedProduit = null;
    public ?string $whatsappUrl = null;

    /**
     * Charge les détails du produit sélectionné et génère le lien WhatsApp.
     */
    public function voirDetails(int $id): void
    {
        // 1. Récupération sécurisée du produit
        $this->selectedProduit = produits::find($id);

        if ($this->selectedProduit) {
            // 2. Récupération et nettoyage du numéro WhatsApp depuis la configuration
            $config = config::first();
            $rawPhone = $config->whatsapp ?? $config->telephone ?? '+33600000000';
            $whatsappNumber = preg_replace('/[^0-9]/', '', $rawPhone);

            // Sécurité indicatif : Conversion du format national français (06/07) au format international (33)
            if (strlen($whatsappNumber) === 10 && str_starts_with($whatsappNumber, '0')) {
                $whatsappNumber = '33' . substr($whatsappNumber, 1);
            } elseif (strlen($whatsappNumber) === 9 && (str_starts_with($whatsappNumber, '6') || str_starts_with($whatsappNumber, '7'))) {
                $whatsappNumber = '33' . $whatsappNumber;
            }

            // 3. URL absolue de la page produit
            $productUrl = route('details-produits', [
                'id'   => $this->selectedProduit->id,
                'slug' => Str::slug($this->selectedProduit->nom)
            ]);

            // 4. URL absolue de l'image principale du produit
            $photoPath = ltrim($this->selectedProduit->photo, '/');
            if (!str_starts_with($photoPath, 'storage/')) {
                $photoPath = 'storage/' . $photoPath;
            }
            $productImageUrl = asset($photoPath);

            // 5. Construction du message prédéfini formaté pour WhatsApp
            $whatsappMessage = "Bonjour,\n\n"
                . "Je souhaite commander ce produit :\n"
                . "📦 *{$this->selectedProduit->nom}*\n"
                . "💰 Prix : {$this->selectedProduit->getPrice()} FCFA\n\n"
               
                . "🔗 *Lien du produit :*\n{$productUrl}";

            // 6. Génération de l'URL finale wa.me
            $this->whatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . rawurlencode($whatsappMessage);
        }

        // 7. Déclenchement de l'événement JavaScript pour l'affichage du modal Bootstrap
        $this->dispatch('open-modal');
    }
    
    /**
     * Rendu de la vue d'accueil avec les différentes catégories de biens.
     */
    public function render()
    {
        return view('livewire.front.accueil', [
            'topBiens'     => produits::where('top', 1)->where('statut', 'disponible')->latest()->take(6)->get(),
            'appartements' => produits::where('type_habitation', 'appartement')->where('statut', 'disponible')->latest()->take(6)->get(),
            'villas'       => produits::where('type_habitation', 'villa')->where('statut', 'disponible')->latest()->take(6)->get(),
            'studios'      => produits::where('type_habitation', 'studio')->where('statut', 'disponible')->latest()->take(6)->get(),
            'terrains'     => produits::where('type_habitation', 'terrain')->where('statut', 'disponible')->latest()->take(6)->get(),
            'duplexs'      => produits::where('type_habitation', 'duplex')->where('statut', 'disponible')->latest()->take(6)->get(),
            'boutiques'    => produits::where('type_habitation', 'boutique')->where('statut', 'disponible')->latest()->take(6)->get(),
            'commerces'    => produits::where('type_habitation', 'commerce')->where('statut', 'disponible')->latest()->take(6)->get(),
            'maisons'      => produits::where('type_habitation', 'maison')->where('statut', 'disponible')->latest()->take(6)->get(),
            'chambres'     => produits::where('type_habitation', 'chambre')->where('statut', 'disponible')->latest()->take(6)->get(),
        ]);
    }
}