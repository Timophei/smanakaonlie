@extends('site.layout', ['bigBrand' => true])


@section('content')
    <div class="row" style="align-items: center">
        @include('site.partials.notice')
        <div style="flex: 1 1 220px" class="small notice-aside">
            Выберите маршрут для прогулки или останьтесь на выходные.<br>
            <a class="more" href="/stati/transport/">Как добраться <svg class="icon" aria-hidden="true"><use href="#i-out"/></svg></a>
        </div>
    </div>

    <section id="map" class="stack">
        <div class="between">
            <h2 class="map-title">Шаманка как на ладони</h2>
        </div>
        @include('site.partials.map', ['collapsible' => true])
        <div class="row quick-list">
            <a class="card quick" href="/stati/tropa/"><span class="round"><svg class="icon" aria-hidden="true"><use href="#i-hike"/></svg></span><span class="grow"><b>Тропа «Шаманка»</b><span class="small muted">Прогулка к утёсу</span></span><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></a>
            <a class="card quick" href="/stati/LesChudes/"><span class="round"><svg class="icon" aria-hidden="true"><use href="#i-tree"/></svg></span><span class="grow"><b>Лес чудес</b><span class="small muted">Лес и поляна</span></span><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></a>
            <a class="card quick" href="/stati/na_piknik/"><span class="round"><svg class="icon" aria-hidden="true"><use href="#i-table"/></svg></span><span class="grow"><b>На пикник</b><span class="small muted">Отдых у реки</span></span><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></a>
            <a class="card quick" href="/stati/transport/"><span class="round"><svg class="icon" aria-hidden="true"><use href="#i-bus"/></svg></span><span class="grow"><b>Как добраться</b><span class="small muted">Автобус, машина, паром</span></span><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></a>
        </div>
    </section>

    <section id="routes" class="section">
        <div>
            <h2>Выберите свою прогулку</h2>
            <p class="lead">На утёс, в лес или к реке — найдите свой маршрут.</p>
        </div>
        <div class="carousel" data-carousel>
            <button type="button" class="carousel-btn carousel-btn--prev" data-carousel-prev aria-label="Предыдущий маршрут"><svg class="icon" aria-hidden="true"><use href="#i-back"/></svg></button>
            <div class="row carousel-track" data-carousel-track>
                @foreach ([
                    ['/stati/tropa/', 'route-tropa.jpg', 'Тропа вдоль красного утёса над рекой', 'Тропа «Шаманка»', 'Виды с утёса, лесные тропы и берега Иркута.'],
                    ['/stati/LesChudes/', 'route-les.jpg', 'Сосновый лес с валунами', 'Лес чудес и поляна', 'Лёгкая прогулка через лес к поляне у реки.'],
                    ['/stati/na_piknik/', 'route-piknik.jpg', 'Пикник на берегу реки', 'На пикник', 'Места для спокойного отдыха на берегу и в лесу.'],
                ] as [$href, $img, $alt, $title, $text])
                    <article class="card tile">
                        <img src="/img/{{ $img }}" alt="{{ $alt }}" loading="lazy">
                        <div class="card-body">
                            <h3>{{ $title }}</h3>
                            <p class="muted">{{ $text }}</p>
                            <a class="more" href="{{ $href }}">Подробнее <svg class="icon" aria-hidden="true"><use href="#i-out"/></svg></a>
                        </div>
                    </article>
                @endforeach
            </div>
            <button type="button" class="carousel-btn carousel-btn--next" data-carousel-next aria-label="Следующий маршрут"><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></button>
        </div>
    </section>

    <section id="services" class="section">
        <div>
            <h2>Останьтесь чуть дольше</h2>
            <p class="lead">Жильё, бани и местные предложения для отдыха в Шаманке.</p>
        </div>
        <div class="row quick-list">
            @foreach ([
                ['hotel', 'i-house', 'Гостиницы', 'Где остановиться'],
                ['bath', 'i-bath', 'Бани', 'Пар и отдых'],
                ['food', 'i-basket', 'Продукты', 'Деревенские вкусности'],
                ['river', 'i-boat', 'Рыбалка и река', 'Лодки, сплавы, рыбалка'],
            ] as [$category, $icon, $title, $text])
                <a class="card quick" href="{{ \App\Models\CatalogPage::forCategory($category)->url() }}"><span class="round"><svg class="icon" aria-hidden="true"><use href="#{{ $icon }}"/></svg></span><span class="grow"><b>{{ $title }}</b><span class="small muted">{{ $text }}</span></span><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></a>
            @endforeach
        </div>
        @if ($offers->isNotEmpty())
            <div class="carousel carousel--always carousel--tiles" data-carousel>
                <button type="button" class="carousel-btn carousel-btn--prev" data-carousel-prev aria-label="Предыдущее предложение"><svg class="icon" aria-hidden="true"><use href="#i-back"/></svg></button>
                <div class="row carousel-track" data-carousel-track>
                    @foreach ($offers as $offer)
                        <article class="card tile">
                            <img src="/storage/{{ $offer->cover }}" alt="{{ $offer->title }}" loading="lazy">
                            <div class="card-body">
                                <span class="small muted">{{ \App\Models\Place::CATEGORIES[$offer->category] ?? '' }}</span>
                                <h3>{{ $offer->title }}</h3>
                                @if ($offer->short_description)<p class="muted">{{ \Illuminate\Support\Str::limit($offer->short_description, 110) }}</p>@endif
                                <a class="more" href="/{{ $offer->path }}/">Подробнее <svg class="icon" aria-hidden="true"><use href="#i-out"/></svg></a>
                            </div>
                        </article>
                    @endforeach
                </div>
                <button type="button" class="carousel-btn carousel-btn--next" data-carousel-next aria-label="Следующее предложение"><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></button>
            </div>
        @endif
    </section>

    @include('site.partials.photos')

    @include('site.partials.contact')
@endsection
