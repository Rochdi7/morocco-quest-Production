<?php

namespace App\Support;

use App\Models\Activity;
use App\Models\Blog;
use App\Models\Tour;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Topic-aware "plan your trip" links shown under every blog post
 * (crawl-architecture fix, 2026-10-24).
 *
 * Before this, every post carried the same B2C block (tours, multi-day,
 * experiences), so a corporate-incentive article linked consumer tours and
 * never its own service page. Google ranked that article (#9, 2026-09-28)
 * while /team-building-marrakech did not appear. Links are chosen from the
 * post's categories, tags and title, and every target is checked to exist.
 *
 * 2026-12-13: the topic is now read from the title + slug first; categories
 * and tags are only a fallback. The old single pass matched a bare "events"
 * (categories such as "Events & Festivals", "Space Events") and B2B tags, so
 * five consumer posts (festivals guide, eclipse guide, safety guide, best
 * time to visit, multi-day guide) showed the corporate MICE block. The
 * festivals post alone brought 673 of the site's 1,104 Google clicks in the
 * last 12 months. Added "festival" and "eclipse" topics that point to the
 * real Fes and Tangier products.
 */
class BlogRelatedLinks
{
    private const MICE = '/\b(incentives?|mice|corporate|team.?building|congress(es)?|conferences?|dmc|destination management|meetings?|business events?|event planning)\b/u';

    private const DESERT = '/\b(sahara|desert|agafay|merzouga|erg chebbi|camp)s?\b/u';

    private const ECLIPSE = '/\b(eclipse|tangier)\b/u';

    private const FESTIVAL = '/\b(festivals?|moussems?|gnawa|gnaoua|sacred music)\b/u';

    /** @return array{intro: string, links: array<int, array{url: string, text: string}>} */
    public static function for(Blog $post): array
    {
        $topic = self::topic($post);

        if ($topic === 'mice') {
            return [
                'intro' => 'Planning a corporate programme in Morocco?',
                'links' => self::existing([
                    ['team-building.marrakech',          'team building and incentive programmes in Marrakech'],
                    ['dmc.marrakech',                    'our Morocco DMC services for agencies and planners'],
                    ['meetings-conventions.management',  'meetings and conventions management'],
                    ['contact.show',                     'request a proposal'],
                ]),
            ];
        }

        if ($topic === 'desert') {
            $links = self::tourLinks([
                [['%sahara%', '%desert%'], 'our private Sahara desert tour from Marrakech'],
            ]);

            return [
                'intro' => 'Ready to see the desert for yourself?',
                'links' => array_merge($links, self::existing([
                    ['tours.multi_day',    'multi-day Morocco tour packages'],
                    ['experiences.index',  'day experiences and things to do in Morocco'],
                    ['contact.show',       'contact our team for a tailor-made itinerary'],
                ])),
            ];
        }

        if ($topic === 'eclipse') {
            $links = array_merge(
                self::tourLinks([[['%tangier%'], 'our 5-day private Tangier city break']]),
                self::activityLinks([
                    [['%tangier%city-tour%'], 'a private full-day Tangier city tour'],
                    [['%tangier%from-rabat%'], 'the Tangier day trip from Rabat by high-speed train'],
                ]),
                self::destinationLinks([['tangier', 'all tours in Tangier']]),
            );

            return [
                'intro' => 'Plan your trip to northern Morocco:',
                'links' => array_merge($links, self::existing([
                    ['contact.show', 'ask us about a private itinerary for your dates'],
                ])),
            ];
        }

        if ($topic === 'festival') {
            $links = array_merge(
                self::activityLinks([[['%fez%city-tour%', '%fes%city-tour%'], 'a private full-day Fes medina tour']]),
                self::tourLinks([
                    [['%cultural-discovery%'], 'our 8-day Morocco cultural tour'],
                    [['%royal-cities%', '%imperial%'], 'the 6-day imperial cities tour'],
                ]),
            );

            return [
                'intro' => 'Combine a festival with a private Morocco tour:',
                'links' => array_merge($links, self::existing([
                    ['tours.multi_day', 'multi-day Morocco tour packages'],
                    ['contact.show',    'tell us your festival dates and we will plan around them'],
                ])),
            ];
        }

        return [
            'intro' => 'Plan your Morocco trip:',
            'links' => self::existing([
                ['tours.index',        'private Morocco tours departing from Marrakech'],
                ['tours.multi_day',    'multi-day Morocco tour packages'],
                ['experiences.index',  'things to do in Morocco'],
                ['faq',                'read our FAQ'],
                ['contact.show',       'contact our team'],
            ]),
        ];
    }

    public static function topic(Blog $post): string
    {
        // 1. The post's own title and slug decide.
        $primary = Str::lower(implode(' ', array_filter([$post->title, str_replace('-', ' ', (string) $post->slug)])));

        foreach (['mice' => self::MICE, 'eclipse' => self::ECLIPSE, 'festival' => self::FESTIVAL, 'desert' => self::DESERT] as $topic => $pattern) {
            if (preg_match($pattern, $primary)) {
                return $topic;
            }
        }

        // 2. Fallback: categories and tags, consumer topics only. Posts carry
        //    many loosely assigned categories (one consumer post had
        //    "Corporate Events", "MICE Travel" and "Incentive Trips"), so they
        //    must never turn a consumer article into a B2B one. Every B2B post
        //    on the site says so in its title (MICE, incentive, DMC…).
        $secondary = Str::lower(implode(' ', array_filter([
            $post->relationLoaded('categories') ? $post->categories->pluck('name')->implode(' ') : '',
            $post->relationLoaded('tags') ? $post->tags->pluck('name')->implode(' ') : '',
        ])));

        return preg_match(self::DESERT, $secondary) ? 'desert' : 'general';
    }

    /** @param array<int, array{0: string, 1: string}> $pairs */
    private static function existing(array $pairs): array
    {
        $out = [];
        foreach ($pairs as [$route, $text]) {
            if (Route::has($route)) {
                $out[] = ['url' => route($route), 'text' => $text];
            }
        }

        return $out;
    }

    /** @param array<int, array{0: array<int, string>, 1: string}> $specs */
    private static function tourLinks(array $specs): array
    {
        return self::modelLinks(Tour::class, 'tours.show', $specs);
    }

    /** @param array<int, array{0: array<int, string>, 1: string}> $specs */
    private static function activityLinks(array $specs): array
    {
        return self::modelLinks(Activity::class, 'activities.show', $specs);
    }

    /**
     * First published record whose slug matches one of the LIKE patterns.
     *
     * @param  class-string  $model
     * @param  array<int, array{0: array<int, string>, 1: string}>  $specs
     */
    private static function modelLinks(string $model, string $route, array $specs): array
    {
        if (! Route::has($route)) {
            return [];
        }

        $out = [];
        foreach ($specs as [$patterns, $text]) {
            $record = $model::query()
                ->whereNotNull('slug')
                ->where(function ($q) use ($patterns) {
                    foreach ($patterns as $p) {
                        $q->orWhere('slug', 'LIKE', $p);
                    }
                })
                ->orderBy('id')
                ->first();

            if ($record) {
                $out[] = ['url' => route($route, $record->slug), 'text' => $text];
            }
        }

        return $out;
    }

    /** @param array<int, array{0: string, 1: string}> $pairs  [place slug, anchor] */
    private static function destinationLinks(array $pairs): array
    {
        if (! Route::has('destinations.show') || ! class_exists(\App\Models\Place::class)) {
            return [];
        }

        $out = [];
        foreach ($pairs as [$slug, $text]) {
            if (\App\Models\Place::query()->where('slug', $slug)->exists()) {
                $out[] = ['url' => route('destinations.show', $slug), 'text' => $text];
            }
        }

        return $out;
    }
}
