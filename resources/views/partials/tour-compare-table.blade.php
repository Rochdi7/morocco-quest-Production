{{-- Comparison table for the multi-day hub (/tours/type/multi-day), SEO pass 2026-12-13.
     GSC (12 months): "multi-day tours in morocco" 265 impressions at position 16.8,
     "morocco multi-day tour itineraries" 54 at 48.7 — the page showed cards only (~330 words).
     Every value comes from the tours in the admin; nothing is written by hand.
     Usage: @include('partials.tour-compare-table', ['tours' => $tours]) --}}
@php
    $__rows = collect($tours instanceof \Illuminate\Pagination\AbstractPaginator ? $tours->items() : $tours)
        ->filter(fn ($t) => !empty($t->slug))
        ->sortBy(fn ($t) => (int) $t->duration_days)
        ->values();
    $__start = fn ($t) => \Illuminate\Support\Str::limit(trim(strip_tags((string) ($t->departure ?: ($t->places->first()->name ?? ($t->location ?? ''))))), 40);
@endphp
@if ($__rows->count() > 1)
    @once
        @push('styles')
            {{-- table-striped / table-responsive / align-middle are not in the purged Bootstrap build --}}
            <style>
                .tour-compare-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch}
                .tour-compare table{min-width:560px}
                .tour-compare th,.tour-compare td{vertical-align:middle}
                .tour-compare tbody th{font-weight:400}
                .tour-compare tbody tr:nth-child(odd){background:rgba(0,0,0,.035)}
            </style>
        @endpush
    @endonce
    <section class="tour-compare mt-5" aria-labelledby="tour-compare-title">
        <h2 id="tour-compare-title" class="h3 mb-3">Compare our multi-day Morocco tours</h2>
        <p class="mb-3">
            Our multi-day tours of Morocco run from {{ $__rows->min(fn ($t) => (int) $t->duration_days) }}
            to {{ $__rows->max(fn ($t) => (int) $t->duration_days) }} days. Compare them by length, starting
            city and price, then send us your dates and group size and we will tell you how the itinerary
            can be adapted to your trip.
        </p>
        <div class="tour-compare-scroll">
            <table class="table mb-3">
                <caption class="visually-hidden">Morocco multi-day tour itineraries compared by length, starting point and price</caption>
                <thead>
                    <tr>
                        <th scope="col">Tour</th>
                        <th scope="col">Length</th>
                        <th scope="col">Starts in</th>
                        <th scope="col">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($__rows as $__t)
                        <tr>
                            <th scope="row"><a href="{{ route('tours.show', $__t->slug) }}">{{ $__t->title }}</a></th>
                            <td>{{ $__t->duration_days ? (int) $__t->duration_days . ' days' : 'Flexible' }}</td>
                            <td>{{ $__start($__t) ?: '—' }}</td>
                            <td>@include('partials.price', ['item' => $__t, 'prefix' => 'From'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mb-0">
            Not sure which itinerary fits? Read our
            <a href="{{ route('faq') }}">Morocco travel FAQ</a> or
            <a href="{{ route('contact.show') }}">ask our team for a tailor-made Morocco tour</a>.
        </p>
    </section>
@endif
