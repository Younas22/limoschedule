{{-- Usage: @include('partials._price', ['amount' => 999]) — shows the offer price with the regular price struck through while the promo runs. --}}
@php $offer = \App\Support\Promo::price($amount); @endphp
@if ($offer < $amount)<s class="price-was" aria-label="Regular price">{{ \App\Support\Promo::money($amount) }}</s> <span class="price-now">{{ \App\Support\Promo::money($offer) }}</span>@else{{ \App\Support\Promo::money($amount) }}@endif
