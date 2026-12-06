<div class="col-md-4 mb-4">
    <div class="card h-100 shadow-sm border-0">
        <div class="position-relative">
            @if($produit->photo)
            <img src="{{ Storage::url($produit->photo) }}" class="card-img-top" alt="{{ $produit->nom }}" style="height: 200px; object-fit: cover;" loading="lazy">
            @else
            <img src="{{ asset('icons/no-image.webp') }}" class="card-img-top" alt="Aucune image" style="height: 200px; object-fit: cover;" loading="lazy">
            @endif
            <span class="position-absolute top-0 start-0 m-2 badge bg-dark text-capitalize">
                {{ $produit->type_habitation }}
            </span>
        </div>

        <div class="card-body d-flex flex-column">
            <h5 class="card-title text-truncate">{{ $produit->nom }}</h5>
            <p class="card-text text-success fw-bold fs-5 mb-2">
                {{ number_format($produit->prix, 0, ',', ' ') }} <x-devise></x-devise>
            </p>
            <p class="card-text text-muted small flex-grow-1">
                {!! Str::limit(strip_tags($produit->description), 80) !!}
                <!-- Bouton pour ouvrir le modal -->
            <div class="d-flex gap-2 mt-auto">

                <a href="#" data-bs-toggle="modal" class="axil-btn btn-bg-primary2"
                    data-bs-target="#{{ $produit->id }}"> {{ \App\Helpers\TranslationHelper::TranslateText('Détails') }}</i></a>





                @include('front.components.modal')


                <!-- Script d'écoute Livewire pour afficher le modal Bootstrap -->
                @script
                <script>
                    document.addEventListener('livewire:initialized', () => {
                        const modalElement = document.getElementById('produitModal');
                        const produitModal = new bootstrap.Modal(modalElement);

                        $wire.on('open-modal', () => {
                            produitModal.show();
                        });
                    });
                </script>
                @endscript

                <button type="button" class="axil-btn btn-bg-primary2"
                    data-bs-toggle="modal"
                    data-bs-target="#reservationModal"
                    data-id="{{ $produit->id }}"
                    data-nom="{{ $produit->nom }}">

                    {{ \App\Helpers\TranslationHelper::TranslateText('Réserver') }}
                </button>
            </div>
        </div>
    </div>



    <!-- Modal Bootstrap pour la Réservation -->
    <div class="modal fade" id="reservationModal" tabindex="-1" aria-labelledby="reservationModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold" id="reservationModalLabel">Réserver ce bien</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('reservation.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <input type="hidden" name="produit_id" id="reservationProduitId">

                        <div class="mb-3">
                            <label class="form-label fw-bold">Bien concerné :</label>
                            <input type="text" id="reservationProduitNom" class="form-control-plaintext fw-bold text-success" readonly>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Votre Nom complet</label>
                            <input type="text" name="nom" class="form-control" required placeholder="Ex: Jean Dupont">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Votre Téléphone</label>
                            <input type="tel" name="phone" class="form-control" required placeholder="Ex: +33 ...">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Message / Date souhaitée</label>
                            <textarea name="note" class="form-control" rows="3" placeholder="Précisez votre date de visite ou vos questions..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="axil-btn btn-bg-primary2">Demander un devis</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Script JS pour injecter l'ID et le nom dans la modale de réservation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const reservationModal = document.getElementById('reservationModal');
            reservationModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                const produitId = button.getAttribute('data-id');
                const produitNom = button.getAttribute('data-nom');

                document.getElementById('reservationProduitId').value = produitId;
                document.getElementById('reservationProduitNom').value = produitNom;
            });
        });
    </script>
</div>