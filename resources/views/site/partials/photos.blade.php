@if ($photos->isNotEmpty())
    <section id="photos" class="section">
        <div>
            <h2>Шаманка в фото</h2>
            <p class="lead">Снимки гостей и местных жителей. Пришлите свои — опубликуем с подписью и ссылкой на вас.</p>
        </div>
        <div class="carousel carousel--always" data-carousel data-lightbox="Шаманка в фото">
            <button type="button" class="carousel-btn carousel-btn--prev" data-carousel-prev aria-label="Предыдущее фото"><svg class="icon" aria-hidden="true"><use href="#i-back"/></svg></button>
            <div class="row carousel-track" data-carousel-track>
                @foreach ($photos as $photo)
                    <figure class="photo-slide" data-lightbox-src="{{ $photo->url() }}" data-lightbox-caption="{{ $photo->alt }}">
                        <img src="{{ $photo->url() }}" alt="{{ $photo->alt }}" loading="lazy">
                        @if ($photo->authorLabel())
                            <figcaption class="photo-credit">Фото:
                                @if ($photo->author_url)<a href="{{ $photo->author_url }}" target="_blank" rel="nofollow noopener">{{ $photo->authorLabel() }}</a>@else{{ $photo->authorLabel() }}@endif
                            </figcaption>
                        @endif
                    </figure>
                @endforeach
            </div>
            <button type="button" class="carousel-btn carousel-btn--next" data-carousel-next aria-label="Следующее фото"><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></button>
        </div>
        <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $photos->map->structuredData()->values()], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
    </section>
@endif
