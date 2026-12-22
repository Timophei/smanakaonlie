{{-- Карточка праздничной главной. Без ссылки — не кликается и помечена «Скоро». --}}
@php($tag = empty($card['href']) ? 'div' : 'a')
<{{ $tag }} class="card festive-card" @if ($tag === 'a') href="{{ $card['href'] }}" @endif>
    @if ($image)<img src="{{ $image }}" alt="" width="720" height="405" loading="lazy">@endif
    <span class="festive-card-copy">
        <span class="grow"><b>{{ $card['title'] ?? '' }}</b><span class="small muted">{{ $card['text'] ?? '' }}</span></span>
        @if ($tag === 'a')
            <span class="festive-arrow"><svg class="icon" aria-hidden="true"><use href="#i-next"/></svg></span>
        @else
            <span class="chip">Скоро</span>
        @endif
    </span>
</{{ $tag }}>
