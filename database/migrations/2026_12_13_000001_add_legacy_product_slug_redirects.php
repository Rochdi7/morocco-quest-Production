<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 301s for 13 product URLs that were renamed before slug tracking existed
 * (TracksSlugRedirects, Aug 2026) and now return 404.
 *
 * Evidence (docs/seo/keyword-research-2026-12/evidence/site/legacy-url-status-2026-12-13.txt):
 * Google Search Console still shows ~1,320 impressions for these old URLs over the last
 * 12 months (2025-12-12 → 2026-12-11). Each old slug is the earlier name of exactly one
 * live product, so a 301 hands its signals to that product instead of losing them.
 *
 * Uses the existing slug_redirects table (read by App\Support\SlugRedirector, which the
 * Tour and Activity controllers call before returning 404). Rows that already exist are
 * left untouched; down() removes only rows this migration created.
 */
return new class extends Migration
{
    public const MAP = [
        '/activities/a-day-in-blue-chefchaouen-day-trip-from-fez' => '/activities/chefchaouen-blue-city-day-trip-from-fez-private-luxury-experience',
        '/tours/5-day-marrakech-sahara-desert-tour' => '/tours/5-day-marrakech-sahara-luxury-desert-discovery-adventure-tour',
        '/activities/casablanca-city-tour-half-day-highlights' => '/activities/casablanca-half-day-city-tour-private-cultural-coastal-experience',
        '/activities/tangier-in-a-day-high-speed-escape-from-rabat' => '/activities/tangier-day-trip-from-rabat-high-speed-luxury-experience-by-al-boraq',
        '/activities/day-trip-to-essaouira-from-marrakech' => '/activities/essaouira-day-trip-from-marrakech-private-atlantic-coast-experience',
        '/tours/5-day-marrakech-essaouira-private-tour' => '/tours/5-day-marrakech-essaouira-luxury-duo-private-morocco-tour',
        '/tours/5-day-marrakech-city-break' => '/tours/5-day-marrakech-luxury-city-break-gardens-culture-relaxation',
        '/activities/tangier-city-tour-where-continents-meet-and-cultures-blend' => '/activities/tangier-full-day-city-tour-private-cultural-journey-at-the-gateway-of-africa',
        '/activities/half-day-agadir-city-tour-coastal-culture-panoramic-views' => '/activities/agadir-half-day-city-tour-private-coastal-cultural-experience',
        '/activities/a-taste-of-prestige-day-trip-to-chateau-roslane-from-fez' => '/activities/chateau-roslane-day-trip-from-fez-private-prestige-wine-experience',
        '/activities/moroccan-wellness-ritual-1hour-hammam-1hour-massage' => '/activities/moroccan-wellness-ritual-private-hammam-massage-experience-in-marrakech',
        '/tours/5-day-rabat-city-break-rich-history-local-flavors' => '/tours/5-day-rabat-luxury-city-break-rich-history-local-flavors',
        '/tours/5-day-tangier-city-break-art-culture-coastal-charms' => '/tours/5-day-tangier-luxury-city-break-art-culture-coastal-charms',
    ];

    public function up(): void
    {
        if (! Schema::hasTable('slug_redirects')) {
            return;
        }

        $now = now();
        foreach (self::MAP as $old => $new) {
            if (DB::table('slug_redirects')->where('old_path', $old)->exists()) {
                continue;
            }

            // Attach the row to the live product when it exists, so that a later
            // rename of that product also re-points this redirect
            // (TracksSlugRedirects updates rows by redirectable_type/id).
            [$type, $id] = $this->owner($new);

            DB::table('slug_redirects')->insert([
                'old_path' => $old,
                'new_path' => $new,
                'redirectable_type' => $type,
                'redirectable_id' => $id,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        if (! Schema::hasTable('slug_redirects')) {
            return;
        }

        foreach (self::MAP as $old => $new) {
            DB::table('slug_redirects')->where('old_path', $old)->where('new_path', $new)->delete();
        }
    }

    /** @return array{0: ?string, 1: ?int} */
    private function owner(string $path): array
    {
        [$prefix, $slug] = array_pad(explode('/', trim($path, '/'), 2), 2, null);
        $map = ['tours' => [\App\Models\Tour::class, 'tours'], 'activities' => [\App\Models\Activity::class, 'activities']];

        if (! $slug || ! isset($map[$prefix]) || ! Schema::hasTable($map[$prefix][1])) {
            return [null, null];
        }

        $id = DB::table($map[$prefix][1])->where('slug', $slug)->value('id');

        return $id ? [$map[$prefix][0], (int) $id] : [null, null];
    }
};
