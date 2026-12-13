{{-- Comparison table for activity category hubs (city tours, day trips), SEO pass 2026-12-13.
     GSC (12 months): "city tours in morocco" 318 impressions at position 34 on /activities/category/city-tours.
     Semrush UK: "day trips from marrakech" 1,000/month, "marrakech excursions" 880/month.
     Every value comes from the activities in the admin; nothing is written by hand.
     Usage: @include('partials.activity-compare-table', ['activities' => $activities, 'heading' => '…', 'intro' => '…']) --}}
@php
    $__rows = collect($activities instanceof \Illuminate\Pagination\AbstractPaginator ? $activities->items() : $activities)
        ->filter(fn ($a) => !empty($a->slug))
        ->sortBy(fn ($a) => \Illuminate\Support\Str::lower((string) $a->departure) . ' ' . $a->title)
        ->values();
    $__from = fn ($a) => \Illuminate\Support\Str::limit(trim(strip_tags((string) $a->departure)), 40);
@endphp
@if ($__rows->count() > 1)
    @once
        @push('styles')
            {{-- table-striped / table-responsive are not in the purged Bootstrap build --}}
            <style>
                .activity-compare-scroll{overflow-x:auto;-webkit-overflow-scrolling:touch}
                .activity-compare table{min-width:480px}
                .activity-compare th,.activity-compare td{vertical-align:middle}
                .activity-compare tbody th{font-weight:400}
                .activity-compare tbody tr:nth-child(odd){background:rgba(0,0,0,.035)}
            </style>
        @endpush
    @endonce
    <section class="activity-compare mt-5" aria-labelledby="activity-compare-title">
        <h2 id="activity-compare-title" class="h3 mb-3">{{ $heading }}</h2>
        @if (!empty($intro))
            <p class="mb-3">{{ $intro }}</p>
        @endif
        <div class="activity-compare-scroll">
            <table class="table mb-3">
                <caption class="visually-hidden">{{ $heading }}</caption>
                <thead>
                    <tr>
                        <th scope="col">Experience</th>
                        <th scope="col">Starts from</th>
                        <th scope="col">Price</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($__rows as $__a)
                        <tr>
                            <th scope="row"><a href="{{ route('activities.show', $__a->slug) }}">{{ $__a->title }}</a></th>
                            <td>{{ $__from($__a) ?: '—' }}</td>
                            <td>@include('partials.price', ['item' => $__a, 'prefix' => 'From'])</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="mb-0">
            Want to combine several of these into one trip? See our
            <a href="{{ route('tours.multi_day') }}">multi-day Morocco tours</a> or
            <a href="{{ route('contact.show') }}">ask our team for a private itinerary</a>.
        </p>
    </section>
@endif
