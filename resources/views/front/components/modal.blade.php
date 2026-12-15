<!-- Product Quick View Modal Start -->
<div class="modal fade quick-view-product" id="{{ $produit->id }}" tabindex="-1" aria-hidden="true">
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
                                    <div class="shop-details-tab-img product-img--main"
                                         id="zoomContaine-{{ $produit->id }}"
                                         data-scale="1.4"
                                         style="overflow: hidden; position: relative;">

                                        <img id="mainImage-{{ $produit->id }}"
                                             src="{{ Storage::url($produit->photo) }}"
                                             alt="{{ $produit->nom }}"
                                             loading="lazy"
                                             decoding="async"
                                             class="img-fluid w-100"
                                             style="max-height: 400px; object-fit: contain; border-radius: 8px; transition: transform 0.3s ease;" />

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
                                    $photos = is_string($produit->photos)
                                        ? (json_decode($produit->photos, true) ?? [])
                                        : (is_array($produit->photos) ? $produit->photos : []);

                                    $images = array_values(array_unique(array_filter(array_merge(
                                        [$produit->photo],
                                        $photos
                                    ))));
                                @endphp

                                @if (count($images) > 1)
                                    <div class="product-thumbnails d-flex flex-wrap gap-2 mt-3" id="v-pills-tab-{{ $produit->id }}" role="tablist">
                                        @foreach ($images as $image)
                                            <div class="thumbnail-item">
                                                <img
                                                    src="{{ Storage::url($image) }}"
                                                    data-product-id="{{ $produit->id }}"
                                                    onclick="changeMainImage(this)"
                                                    class="product-thumbnail product-thumbnail-{{ $produit->id }}"
                                                    loading="lazy"
                                                    decoding="async"
                                                    style="width: 80px; height: 80px; object-fit: contain; border: {{ $loop->first ? '2px solid #3577f0' : '1px solid #ddd' }}; border-radius: 8px; padding: 3px; cursor: pointer;"
                                                    alt="{{ $produit->nom }}">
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

                                    <p class="description mt-3">{!! $produit->description !!}</p>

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

                                            if (strlen($whatsappNumber) === 9 && str_starts_with($whatsappNumber, '6')) {
                                                $whatsappNumber = '237' . $whatsappNumber;
                                            } elseif (strlen($whatsappNumber) === 10 && str_starts_with($whatsappNumber, '0')) {
                                                $whatsappNumber = '33' . substr($whatsappNumber, 1);
                                            }

                                            $productUrl = route('details-produits', [
                                                'id' => $produit->id,
                                                'slug' => \Illuminate\Support\Str::slug($produit->nom),
                                            ]);

                                            $devise = $config->devise ?? 'FCFA';
                                            $whatsappMessage = "Bonjour,\n\n"
                                                . "Je souhaite commander ce produit :\n"
                                                . "📦 *{$produit->nom}*\n"
                                                . "💰 Prix : {$produit->getPrice()} {$devise}\n"
                                                . "🔗 {$productUrl}";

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
    function changeMainImage(element) {
        if (!element) return;

        const productId = element.getAttribute('data-product-id');
        const mainImage = document.getElementById('mainImage-' + productId);

        if (!mainImage) return;

        mainImage.src = element.src;

        document.querySelectorAll('.product-thumbnail-' + productId).forEach(img => {
            img.style.border = '1px solid #ddd';
        });

        element.style.border = '2px solid #3577f0';
    }
</script>
@endpush
@endonce