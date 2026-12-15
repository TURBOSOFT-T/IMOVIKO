<!-- Product Quick View Modal Start -->
<div class="modal fade quick-view-product" id="quickViewModal-{{ $produit->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                    <i class="far fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="single-product-thumb">
                    <div class="row">
                        <div class="col-lg-7 mb--40">
                            <div class="shop-details-img">
                                <div class="tab-content" id="v-pills-tabContent-{{ $produit->id }}">
                                    <div class="shop-details-tab-img product-img--main" id="zoomContainer-{{ $produit->id }}" data-scale="1.4" style="overflow: hidden; position: relative;">
                                        <img id="mainImage-{{ $produit->id }}"
                                             src="{{ Storage::url($produit->photo) }}"
                                             height="400"
                                             width="400"
                                             alt="{{ $produit->nom }}"
                                             style="transition: transform 0.3s ease; object-fit: cover;" />

                                        @if ($produit->new)
                                            <span class="badge-new">NEW</span>
                                        @endif

                                        @if ($produit->vendus_sum_quantite > 0)
                                            <span class="badge-sold">
                                                {{ $produit->vendus_sum_quantite }}
                                                {{ \App\Helpers\TranslationHelper::TranslateText('Vendu(s)') }}
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @php
                                    $gallery = is_string($produit->photos)
                                        ? json_decode($produit->photos, true)
                                        : ($produit->photos ?? []);
                                @endphp

                                @if (!empty($gallery) && is_array($gallery))
                                    <div class="nav nav-pills mt-4 gap-2" id="v-pills-tab-{{ $produit->id }}" role="tablist">
                                        {{-- Miniature de la photo principale --}}
                                        <div class="slider__item">
                                            <img onclick="changeMainImage('{{ $produit->id }}', '{{ Storage::url($produit->photo) }}')"
                                                 src="{{ Storage::url($produit->photo) }}"
                                                 width="80"
                                                 height="80"
                                                 style="border-radius: 8px; cursor: pointer; object-fit: cover;"
                                                 alt="{{ $produit->nom }}" />
                                        </div>

                                        @foreach ($gallery as $image)
                                            <div class="slider__item">
                                                <img onclick="changeMainImage('{{ $produit->id }}', '{{ Storage::url($image) }}')"
                                                     src="{{ Storage::url($image) }}"
                                                     width="80"
                                                     height="80"
                                                     style="border-radius: 8px; cursor: pointer; object-fit: cover;"
                                                     alt="{{ $produit->nom }}" />
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-lg-5 mb--40">
                            <div class="single-product-content">
                                <div class="inner">
                                    <h3 class="product-title">{{ $produit->nom }}</h3>

                                    <span class="price-amount">
                                        {{ $produit->getPrice() }} <x-devise></x-devise>
                                    </span>

                                    <div class="description mt-3">
                                        {!! $produit->description !!}
                                    </div>

                                    <div class="product-variations-wrapper mt-3">
                                        @if ($produit->caracteristiques)
                                            @php
                                                $items = is_string($produit->caracteristiques)
                                                    ? json_decode($produit->caracteristiques, true)
                                                    : $produit->caracteristiques;
                                            @endphp

                                            @if (is_array($items) || is_object($items))
                                                <ul>
                                                    @foreach ($items as $item)
                                                        @if (!empty($item['cle']) && !empty($item['valeur']))
                                                            <li><strong>{{ $item['cle'] }} :</strong> {{ $item['valeur'] }}</li>
                                                        @endif
                                                    @endforeach
                                                </ul>
                                            @endif
                                        @endif
                                    </div>

                                    <div class="product-action-wrapper d-flex-center mt-4">
                                        @php
                                            $config = $config ?? \App\Models\config::first();
                                            $rawPhone = $config->whatsapp ?? $config->telephone ?? '237672959424';
                                            $whatsappNumber = preg_replace('/[^0-9]/', '', $rawPhone);

                                            // Ajout automatique de l'indicatif Cameroun (237) pour les numéros locaux à 9 chiffres
                                            if (strlen($whatsappNumber) === 9 && str_starts_with($whatsappNumber, '6')) {
                                                $whatsappNumber = '237' . $whatsappNumber;
                                            }

                                            $productUrl = route('details-produits', [
                                                'id' => $produit->id,
                                                'slug' => \Illuminate\Support\Str::slug($produit->nom),
                                            ]);

                                            $devise = $config->devise ?? 'FCFA';
                                            $whatsappMessage = "Bonjour,\n\n"
                                                . "Je suis intéressé(e) par ce bien / produit sur IMOVIKO :\n"
                                                . "📦 *{$produit->nom}*\n"
                                                . "💰 Prix : {$produit->getPrice()} {$devise}\n"
                                                . "🔗 Lien : {$productUrl}";

                                            $itemWhatsappUrl = "https://wa.me/{$whatsappNumber}?text=" . rawurlencode($whatsappMessage);
                                        @endphp

                                        <a href="{{ $itemWhatsappUrl }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="btn-cart"
                                           style="background-color: #25D366; color: #fff; padding: 10px 20px; border-radius: 6px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none;">
                                            <i class="ri-whatsapp-line fs-5"></i>
                                            <span>{{ \App\Helpers\TranslationHelper::TranslateText('Commander sur WhatsApp') }}</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
    function changeMainImage(productId, imageUrl) {
        const mainImg = document.getElementById('mainImage-' + productId);
        if (mainImg) {
            mainImg.src = imageUrl;
        }
    }
</script>
@endpush
@endonce