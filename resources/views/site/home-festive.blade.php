{{-- Праздничная главная: включается у темы (Оформление → Темы → Главная), содержание — из поля home темы --}}
@extends('site.layout', ['bigBrand' => true])

@php($home = $theme->home ?? [])

@section('body-class', 'festive')

@section('hero')
    <section class="festive-hero">
        @if ($theme->homeImageUrl('hero_image'))
            <img src="{{ $theme->homeImageUrl('hero_image') }}" alt="" width="2172" height="724" fetchpriority="high">
        @endif
        <div class="festive-hero-inner">
            <div class="festive-hero-copy">
                @if (! empty($home['hero_season']))<p class="festive-season">{{ $home['hero_season'] }}</p>@endif
                <h1>{!! nl2br(e($home['hero_title'] ?? 'Шаманка')) !!}</h1>
                @if (! empty($home['hero_text']))<p class="festive-hero-text">{{ $home['hero_text'] }}</p>@endif
                <a class="btn" href="#offers">{{ ($home['hero_button'] ?? null) ?: 'Выбрать отдых' }} <svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></a>
            </div>
        </div>
    </section>
@endsection

@section('content')
    @include('site.partials.notice')

    <section id="services" class="stack">
        <div class="between festive-head">
            <h2>Ваш зимний отдых</h2>
            <p class="small muted">На день, на выходные или на все каникулы</p>
        </div>
        <div class="festive-grid">
            @foreach ($home['services'] ?? [] as $index => $card)
                @include('site.partials.festive-card', ['card' => $card, 'image' => $theme->homeImageUrl("services.{$index}.image")])
            @endforeach
        </div>
    </section>

    <div class="festive-pair">
        <section class="festive-offer">
            @if ($theme->homeImageUrl('offer_image'))<img src="{{ $theme->homeImageUrl('offer_image') }}" alt="" width="720" height="627" loading="lazy">@endif
            <div class="festive-offer-copy">
                <h2>{{ ($home['offer_title'] ?? null) ?: 'Праздничные предложения' }}</h2>
                @if (! empty($home['offer_text']))<p>{{ $home['offer_text'] }}</p>@endif
                <a class="btn" href="#offers">Смотреть предложения <svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></a>
            </div>
        </section>

        <section class="card festive-today">
            <h2>Шаманка сегодня</h2>
            <div class="festive-today-inner">
                <div class="festive-weather">
                    <span class="small muted">Погода</span>
                    @if ($weather)
                        <b>{{ $weather['temperature'] > 0 ? '+' : ($weather['temperature'] < 0 ? '−' : '') }}{{ abs($weather['temperature']) }} °C</b>
                        @if ($weather['label'])<span class="small">{{ $weather['label'] }}</span>@endif
                        <a class="festive-weather-source" href="https://www.met.no/en" rel="nofollow noopener">Данные: MET Norway</a>
                    @else
                        <b>— °C</b>
                        <span class="small muted">Нет актуальных данных</span>
                    @endif
                </div>
                <dl class="festive-status">
                    @foreach ($statuses as $status)
                        <div>
                            <dt>{{ $status->name }}</dt>
                            <dd @class(['is-known' => filled($status->value)])>
                                @if (filled($status->value)){{ $status->value }} <small>{{ $status->updated_at?->timezone(config('app.site_timezone'))->format('d.m') }}</small>@else Уточняется @endif
                            </dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>
    </div>

    @if ($offers->isNotEmpty())
        <section id="offers" class="stack">
            <div class="between festive-head">
                <h2>{{ $hasSeasonalOffers ? 'Предложения на праздники' : 'Где отдохнуть на праздники' }}</h2>
                <p class="small muted">{{ $hasSeasonalOffers ? 'Напрямую от хозяев Шаманки' : 'Свободные даты и цены уточняйте у хозяев' }}</p>
            </div>
            <div class="carousel carousel--always carousel--tiles" data-carousel>
                <button type="button" class="carousel-btn carousel-btn--prev" data-carousel-prev aria-label="Предыдущее предложение"><svg class="icon" aria-hidden="true"><use href="#i-back"/></svg></button>
                <div class="row carousel-track" data-carousel-track>
                    @foreach ($offers as $offer)
                        <article class="card tile">
                            @if ($offer->cover)<img src="/storage/{{ $offer->cover }}" alt="{{ $offer->title }}" loading="lazy">@else<div class="photo-empty">Фото скоро</div>@endif
                            <div class="card-body">
                                <span class="small muted">{{ \App\Models\Place::CATEGORIES[$offer->category] ?? '' }}</span>
                                <h3>{{ $offer->title }}</h3>
                                @if ($offer->seasonal_offer)
                                    <p class="festive-deal">{{ $offer->seasonal_offer }}</p>
                                @elseif ($offer->short_description)
                                    <p class="muted">{{ \Illuminate\Support\Str::limit($offer->short_description, 110) }}</p>
                                @endif
                                <a class="more" href="{{ route('place', $offer->path, false) }}/">Подробнее <svg class="icon" aria-hidden="true"><use href="#i-out"/></svg></a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <button type="button" class="carousel-btn carousel-btn--next" data-carousel-next aria-label="Следующее предложение"><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></button>
            </div>
        </section>
    @endif

    <section id="map" class="festive-map">
        @include('site.partials.map', ['collapsible' => true])
        <div class="festive-map-copy">
            <h2>Карта Шаманки</h2>
            <p>Познакомьтесь с селом, Иркутом, утёсом и подвесным мостом. Найдите интересные места и спланируйте свой отдых.</p>
            <a class="btn festive-btn-gold" href="#routes">Открыть путеводитель <svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></a>
            <small>Карта иллюстративная. Безопасные переходы по льду на ней не указаны.</small>
        </div>
    </section>

    <section id="routes" class="stack">
        <div class="between festive-head">
            <h2>Откройте зимнюю Шаманку</h2>
            <p class="small muted">Путеводитель для самостоятельных поездок</p>
        </div>
        <div class="festive-grid">
            @foreach ($home['guide'] ?? [] as $index => $card)
                @include('site.partials.festive-card', ['card' => $card, 'image' => $theme->homeImageUrl("guide.{$index}.image")])
            @endforeach
        </div>
    </section>

    @if ($articles->isNotEmpty())
        <section class="stack">
            <h2>Статьи и новости</h2>
            <div class="festive-news">
                @foreach ($articles as $article)
                    <a class="card festive-news-item" href="{{ route('place', $article->path, false) }}/">
                        @if ($article->cover)<img src="/storage/{{ $article->cover }}" alt="" loading="lazy">@endif
                        <span><b>{{ $article->title }}</b>@if ($article->lead)<span class="small muted">{{ \Illuminate\Support\Str::limit(strip_tags($article->lead), 90) }}</span>@endif</span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @include('site.partials.photos')
    @include('site.partials.contact')

    @if (! empty($home['image_note']))<p class="small muted">{{ $home['image_note'] }}</p>@endif
@endsection
