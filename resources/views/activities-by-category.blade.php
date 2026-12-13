@extends('layouts.app2')

@section('title', $title ?? $category->name . ' in Morocco | Private Tours & Day Trips | Morocco Quest')
@section('description', $description ?? 'Book ' . $category->name . ' in Morocco with a top-rated local agency. Private morocco tours, small group tours morocco and morocco day tours.')
@section('keywords', $keywords ?? 'morocco tours, morocco day tours, morocco tour package, private morocco tours, morocco guided tours, ' . Str::lower($category->name))

@push('jsonld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Morocco Activities', 'item' => route('experiences.index')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $category->name ?? 'Category', 'item' => url()->current()],
    ],
], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}
</script>
@include('partials.schema-itemlist', [
    'listName' => trim($category->name ?? 'Activities') . ' in Morocco',
    'listItems' => collect($activities->items())->map(fn ($a) => ['name' => $a->title, 'url' => $a->slug ? route('activities.show', $a->slug) : null]),
    'listOffset' => ($activities->currentPage() - 1) * $activities->perPage(),
])
@endpush

@section('content')
    <main>
        <section class="vs-breadcrumb" style="background-image: url('{{ asset('assets/img/sunset-luxury-desert-camp-morocco.webp') }}');" data-bg-src="{{ asset('assets/img/sunset-luxury-desert-camp-morocco.webp') }}">
            <img src="{{ asset('assets/img/icons/cloud.png') }}" alt="Decorative cloud icon"
                class="vs-breadcrumb-icon-1 animate-parachute" loading="lazy" />

            <img src="{{ asset('assets/img/icons/ballon-sclation.png') }}" alt="Decorative hot air balloon icon"
                class="vs-breadcrumb-icon-2 animate-parachute" loading="lazy" />

            <div class="container">
                <div class="row text-center">
                    <div class="col-12">
                        <div class="breadcrumb-content">
                            <h1 class="breadcrumb-title">{{ $h1 ?? 'Private Morocco Tour Activities' }}</h1>
                            {{-- SEO pass 2026-12-13: the per-category description replaces the generic
                                 "Discover private tours morocco…" line, and the hidden (visually-hidden)
                                 desert-camp caption + paragraph were removed — hidden text describing
                                 camel rides on every category page, whatever the category. --}}
                            <p class="breadcrumb-subtitle" style="color: white;">
                                {{ $description ?? 'Private tours and experiences in Morocco with local guides.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <section class="vs-tour-package space">
            <div class="container">
                @if ($activities->count() > 0)
                    <div class="row gy-4">
                        @foreach ($activities as $activity)
                            <div class="col-md-6 col-lg-4">
                                <div class="tour-package-box bg-white-color h-100">
                                    <div class="tour-package-thumb">
                                        @php
                                            $imageUrl = $activity->first_image_url;
                                        @endphp


                                        <a href="{{ route('activities.show', $activity->slug) }}">
                                            <img src="{{ $imageUrl }}" alt="{{ $activity->title }}" class="w-100" />
                                        </a>

                                        @if (isset($activity->discount_percentage) && $activity->discount_percentage > 0)
                                            <span class="tour-package-offer">{{ $activity->discount_percentage }}%
                                                OFF</span>
                                        @endif

                                    </div>
                                    <div class="tour-package-content">
                                        @if ($activity->departure)
                                            <div class="tour-package-location">
                                                <i class="fas fa-map-marker-alt"></i> {{ $activity->departure }}
                                            </div>
                                        @endif
                                        <h5 class="tour-package-title line-clamp-2">
                                            <a
                                                href="{{ route('activities.show', $activity->slug) }}">{{ $activity->title }}</a>
                                        </h5>
                                        <div class="row g-2 justify-content-between align-items-center mt-auto pt-3">
                                            <div class="col-auto">
                                                <div class="tour-package-info">
                                                    @if ($activity->duration_days)
                                                        <span class="info-item">
                                                            <i class="fas fa-clock"></i>
                                                            @if (isset($activity->duration_days) && is_numeric($activity->duration_days))
                                                                {{ $activity->duration_days }}
                                                                {{ Str::plural('Day', (int) $activity->duration_days) }}
                                                            @else
                                                                Duration Not Available
                                                            @endif
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                            <div class="col-auto">
                                                @if (isset($activity->price_adult))
                                                    <div class="tour-package-price">
                                                        @include('partials.price', ['item' => $activity, 'prefix' => 'From'])
                                                    </div>
                                                @endif

                                            </div>
                                        </div>
                                        <a href="{{ route('activities.show', $activity->slug) }}"
                                            class="vs-btn style7 w-100 mt-3">View Details</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="row">
                        <div class="col-12 d-flex justify-content-center mt-5">
                            {{ $activities->links() }}
                        </div>
                    </div>

                    @php
                        $__compare = [
                            'city-tours' => [
                                'Compare our private city tours in Morocco',
                                'Guided city tours in Marrakech, Fes, Rabat, Casablanca, Tangier, Chefchaouen and Agadir, listed by the city where each tour starts.',
                            ],
                            'day-trips' => [
                                'Day trips and excursions by departure city',
                                'Day trips and excursions from Marrakech, Fes and Rabat, grouped by the city you leave from.',
                            ],
                        ][$category->slug] ?? null;
                    @endphp
                    @if ($__compare)
                        @include('partials.activity-compare-table', [
                            'activities' => $activities,
                            'heading' => $__compare[0],
                            'intro' => $__compare[1],
                        ])
                    @endif
                @else
                    <div class="row">
                        <div class="col-12 text-center">
                            <p>There are currently no activities listed under the category "{{ $category->name }}".</p>
                            <a href="{{ route('experiences.index') }}" class="vs-btn mt-3">View Other
                                Categories</a>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>
@endsection

@push('styles')
    <style>
        .tour-package-box {
            display: flex;
            flex-direction: column;
        }

        .tour-package-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .tour-package-content>.row {
            margin-top: auto;
        }

        .line-clamp-2 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .line-clamp-3 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
        }

        .tour-package-thumb {
            position: relative;
        }

        .tour-package-offer {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--theme-color);
            color: white;
            padding: 5px 10px;
            font-size: 0.8em;
            font-weight: bold;
            border-radius: 3px;
            z-index: 2;
        }

        .tour-package-info .info-item {
            margin-right: 10px;
            font-size: 0.9em;
            color: #666;
        }

        .tour-package-info .info-item i {
            margin-right: 4px;
            color: var(--theme-color);
        }

        .tour-package-price {
            font-size: 0.9em;
            color: #666;
        }

        .tour-package-price .price {
            font-size: 1.3em;
            font-weight: bold;
            color: var(--title-color);
        }
    </style>
@endpush
