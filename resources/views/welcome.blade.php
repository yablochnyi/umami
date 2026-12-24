@extends('layouts.site', [
    'metaTitle' => $copy['title'],
    'metaDescription' => $copy['metaDescription'],
    'canonicalUrl' => $seo['canonicalUrl'],
    'localizedUrls' => $seo['localizedUrls'],
    'ogLocale' => $seo['ogLocale'],
    'ogImage' => $seo['ogImage'],
    'bodyData' => [
        'background-desktop' => $settings['backgroundDesktop'],
        'background-mobile' => $settings['backgroundMobile'],
        'hero-video-desktop' => $settings['heroVideoDesktop'],
        'hero-video-mobile' => $settings['heroVideoMobile'],
        'show-photo-label' => $copy['showPhoto'],
        'delivery-cost' => $settings['deliveryCost'],
        'minimum-delivery-amount' => $settings['minimumDeliveryAmount'],
    ],
])

@push('preload')
    <link rel="preload" as="image" href="{{ $settings['heroPoster'] }}" media="(min-width: 901px)" fetchpriority="high">
    <link rel="preload" as="image" href="{{ $settings['heroPosterMobile'] }}" media="(max-width: 900px)" fetchpriority="high">
@endpush

@push('head')
    <script type="application/ld+json">{!! $restaurantSchemaJson !!}</script>
@endpush

@section('content')
    <main id="top">
        <section class="hero">
            <picture class="hero-poster" aria-hidden="true">
                <source media="(max-width: 900px)" srcset="{{ $settings['heroPosterMobile'] }}">
                <img src="{{ $settings['heroPoster'] }}" alt="" fetchpriority="high" decoding="async" width="1600" height="900">
            </picture>
            <video class="bg-video" muted loop playsinline preload="none" aria-hidden="true"></video>
            <div class="hero-inner">
                <img class="hero-logo" src="{{ $settings['logo'] }}" alt="{{ __('images.logo') }}">
                <div class="eyebrow">{{ $copy['heroEyebrow'] }}</div>
                <h1>UMAMI Sushi & Food</h1>
                <p>{{ $copy['heroText'] }}</p>
                <div class="hero-actions">
                    <a class="pill" href="#menu">{{ $copy['heroMenu'] }}</a>
                    <a class="pill ghost" href="{{ $settings['orderUrl'] }}" target="_blank" rel="noopener">{{ $copy['heroOrder'] }}</a>
                </div>
            </div>
        </section>

        <section id="new-year-menu" class="section festive-menu" aria-labelledby="festive-title">
            <h2 id="festive-title">{{ __('site.new_year_menu') }}</h2>
            <div class="festive-posters">
                @foreach([['Set 1', 34, 219], ['Set 2', 56, 359], ['Set Vege', 32, 129]] as [$name, $pieces, $price])
                    <a href="/assets/umami/newyear/set-{{ $loop->iteration }}.webp" aria-haspopup="dialog">
                        <img src="/assets/umami/newyear/set-{{ $loop->iteration }}.webp" width="1080" height="1920"
                             loading="lazy" decoding="async" alt="{{ $name }} — {{ $pieces }} {{ __('site.pieces') }}, {{ $price }} zł">
                    </a>
                @endforeach
            </div>
            <dialog class="festive-viewer" aria-label="{{ __('site.new_year_menu') }}">
                <form method="dialog"><button aria-label="{{ $copy['close'] }}">×</button></form>
            </dialog>
        </section>

        <section id="bestsellers" class="section">
            <div class="section-head">
                <h2>{{ $copy['bestsellersTitle'] }}</h2>
            </div>
            <div class="best-grid">
                @foreach($bestsellers as $dish)
                    <article class="dish-card" data-modal-card data-cart-id="{{ $dish['id'] }}" data-name="{{ $dish['name'] }}" data-category="{{ $dish['category'] }}" data-price="{{ $dish['price'] }}" data-desc="{{ $dish['description'] }}" data-image="{{ $dish['image'] }}" data-url="{{ $dish['url'] }}">
                        @if($dish['image'])
                            <button class="dish-image-button" type="button" data-modal-trigger aria-label="{{ $menuDetailsLabel }}: {{ $dish['name'] }}">
                                <img src="{{ $dish['thumbnail'] }}" alt="{{ $dish['name'] }}" loading="lazy" decoding="async">
                            </button>
                        @endif
                        <div class="dish-body">
                            <div class="dish-top">
                                <h3 class="dish-name">{{ $dish['name'] }}</h3>
                                <span class="price">{{ $dish['price'] }}</span>
                            </div>
                            <p class="dish-desc">{{ $dish['description'] }}</p>
                            <div class="dish-actions">
                                <a class="details-button" href="{{ $dish['url'] }}">{{ $menuDetailsLabel }}</a>
                                <div class="cart-control" data-cart-control data-cart-id="{{ $dish['id'] }}" data-cart-name="{{ $dish['name'] }}" data-cart-price="{{ $dish['price'] }}" data-cart-image="{{ $dish['thumbnail'] }}">
                                    <button class="cart-step decrease" type="button" data-cart-decrease aria-label="{{ trans('site.cart.decrease') }}">−</button>
                                    <span class="cart-quantity" data-cart-quantity>0</span>
                                    <button class="cart-add" type="button" data-cart-add aria-label="{{ trans('site.cart.add') }}">
                                        <span class="cart-add-icon" aria-hidden="true"></span>
                                    </button>
                                    <button class="cart-step increase" type="button" data-cart-increase aria-label="{{ trans('site.cart.increase') }}">+</button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="menu" class="section">
            @if($menuAvailability['closed'])
                <p class="menu-availability-label" role="status">{{ __('availability.closed') }}</p>
            @endif
            <div class="section-head">
                <h2>{{ $copy['menuTitle'] }}</h2>
            </div>
            <div class="menu-shell">
                <div class="category-tabs" id="categoryTabs" role="tablist" aria-label="Kategorie menu">
                    @foreach($categories as $category)
                        <button
                            type="button"
                            role="tab"
                            id="category-tab-{{ $category['id'] }}"
                            class="{{ $loop->first ? 'active' : '' }}"
                            aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                            aria-controls="category-panel-{{ $category['id'] }}"
                            data-category-tab="category-{{ $category['id'] }}"
                        >{{ $category['name'] }}</button>
                    @endforeach
                </div>
                <div>
                    @foreach($categories as $category)
                        <div
                            class="menu-grid"
                            role="tabpanel"
                            id="category-panel-{{ $category['id'] }}"
                            aria-labelledby="category-tab-{{ $category['id'] }}"
                            data-menu-panel="category-{{ $category['id'] }}"
                            @if(! $loop->first) hidden @endif
                        >
                            @foreach($category['items'] as $dish)
                                <article class="dish-card menu-item" data-modal-card data-cart-id="{{ $dish['id'] }}" data-name="{{ $dish['name'] }}" data-category="{{ $dish['category'] }}" data-price="{{ $dish['price'] }}" data-desc="{{ $dish['description'] }}" data-image="{{ $dish['image'] }}" data-url="{{ $dish['url'] }}">
                                    @if($dish['image'])
                                        <button class="dish-image-button" type="button" data-modal-trigger aria-label="{{ $menuDetailsLabel }}: {{ $dish['name'] }}">
                                            <img src="{{ $dish['thumbnail'] }}" alt="{{ $dish['name'] }}" loading="lazy" decoding="async">
                                        </button>
                                    @endif
                                    <div class="dish-body">
                                        <div class="dish-top">
                                            <h3 class="dish-name">{{ $dish['name'] }}</h3>
                                            <span class="price">{{ $dish['price'] }}</span>
                                        </div>
                                        <p class="dish-desc">{{ $dish['description'] }}</p>
                                        <div class="dish-actions">
                                            <a class="details-button" href="{{ $dish['url'] }}">{{ $menuDetailsLabel }}</a>
                                            <div class="cart-control" data-cart-control data-cart-id="{{ $dish['id'] }}" data-cart-name="{{ $dish['name'] }}" data-cart-price="{{ $dish['price'] }}" data-cart-image="{{ $dish['thumbnail'] }}">
                                                <button class="cart-step decrease" type="button" data-cart-decrease aria-label="{{ trans('site.cart.decrease') }}">−</button>
                                                <span class="cart-quantity" data-cart-quantity>0</span>
                                                <button class="cart-add" type="button" data-cart-add aria-label="{{ trans('site.cart.add') }}">
                                                    <span class="cart-add-icon" aria-hidden="true"></span>
                                                </button>
                                                <button class="cart-step increase" type="button" data-cart-increase aria-label="{{ trans('site.cart.increase') }}">+</button>
                                            </div>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="about" class="about-band">
            <div class="section">
                <div>
                    <div class="eyebrow">{{ $copy['aboutEyebrow'] }}</div>
                    <h2>{{ $copy['aboutTitle'] }}</h2>
                </div>
                <div>
                    <img src="{{ $settings['aboutImage'] }}" alt="{{ $settings['aboutImageAlt'] }}" loading="lazy" decoding="async">
                    <p>{{ $copy['aboutText'] }}</p>
                </div>
            </div>
        </section>

        <section id="gallery" class="section">
            <div class="section-head">
                <h2>{{ $copy['galleryTitle'] }}</h2>
            </div>
            <div class="gallery-slider" id="gallerySlider">
                <div class="gallery-track" id="galleryTrack">
                    @foreach($galleryImages as $image)
                        <button type="button" class="gallery-slide" data-modal-card data-name="{{ $image['title'] }}" data-category="{{ $copy['galleryTitle'] }}" data-price="" data-desc="{{ $copy['galleryDesc'] }}" data-image="{{ $image['image'] }}" data-image-alt="{{ $image['alt'] }}">
                            <img src="{{ $image['image'] }}" alt="{{ $image['alt'] }}" loading="lazy" decoding="async">
                        </button>
                    @endforeach
                </div>
                <button class="slider-arrow prev" type="button" id="galleryPrev" aria-label="{{ $copy['prevPhoto'] }}">‹</button>
                <button class="slider-arrow next" type="button" id="galleryNext" aria-label="{{ $copy['nextPhoto'] }}">›</button>
                <div class="slider-dots" id="galleryDots" role="group" aria-label="{{ $copy['photoChoice'] }}"></div>
            </div>
        </section>

        <section id="contact" class="section">
            <div class="section-head">
                <h2>{{ $copy['contactTitle'] }}</h2>
            </div>
            <div class="info-grid">
                <div class="info-panel">
                    <h3>{{ $copy['restaurantTitle'] }}</h3>
                    <p><strong>{{ $copy['addressLabel'] }}</strong> {{ $settings['address'] }}</p>
                    <p><strong>{{ $copy['phoneLabel'] }}</strong> <a href="{{ $settings['phoneHref'] }}">{{ $settings['phone'] }}</a></p>
                    <p><strong>{{ $copy['hoursLabel'] }}</strong> <span>{{ $copy['hoursValue'] }}</span></p>
                </div>
                <div class="info-panel">
                    <h3>{{ $copy['socialTitle'] }}</h3>
                    <p>{{ $copy['socialText'] }}</p>
                    <div class="social-buttons">
                        @foreach($socialLinks as $link)
                            <a class="social-link" href="{{ $link->url }}" target="_blank" rel="noopener" aria-label="{{ $link->label }}">
                                @if($link->icon)
                                    <img src="{{ $link->icon }}" alt="{{ $link->label }}" width="18" height="18">
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
                <div class="info-panel">
                    <h3>{{ $copy['takeawayTitle'] }}</h3>
                    <p>{{ $copy['takeawayText'] }}</p>
                    <p><a class="pill" href="{{ $settings['orderUrl'] }}" target="_blank" rel="noopener">{{ $copy['takeawayButton'] }}</a></p>
                </div>
            </div>
            @if($settings['mapEmbedUrl'])
                <div class="map-frame">
                    <iframe src="{{ $settings['mapEmbedUrl'] }}" loading="lazy" referrerpolicy="no-referrer" title="{{ __('legal.map_title') }}" allowfullscreen></iframe>
                </div>
            @endif
        </section>
    </main>

@endsection

@section('afterFooter')
    <div class="modal" id="modal" aria-hidden="true">
        <div class="modal-card" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
            <button class="close" type="button" aria-label="{{ $copy['close'] }}" id="modalClose">×</button>
            <img class="modal-image" id="modalImage" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="" hidden>
            <div class="modal-content">
                <div class="item-meta">
                    <span class="tag" id="modalCategory"></span>
                    <span class="price" id="modalPrice"></span>
                </div>
                <h3 id="modalTitle">{{ $copy['detailsFallback'] }}</h3>
                <p id="modalDescription"></p>
                <div class="modal-actions">
                    <div class="cart-control modal-cart-control" id="modalCartControl" data-cart-control hidden>
                        <button class="cart-step decrease" type="button" data-cart-decrease aria-label="{{ trans('site.cart.decrease') }}">−</button>
                        <span class="cart-quantity" data-cart-quantity>0</span>
                        <button class="cart-add" type="button" data-cart-add aria-label="{{ trans('site.cart.add') }}">
                            <span class="cart-add-icon" aria-hidden="true"></span>
                        </button>
                        <button class="cart-step increase" type="button" data-cart-increase aria-label="{{ trans('site.cart.increase') }}">+</button>
                    </div>
                    <a class="pill modal-details-link" href="#" id="modalDetailsLink">{{ $menuDetailsLabel }}</a>
                </div>
            </div>
        </div>
    </div>

    <div class="cart-notice" id="cartNotice" role="status" aria-live="polite" hidden></div>
@endsection
