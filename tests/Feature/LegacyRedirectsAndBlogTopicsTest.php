<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityCategory;
use App\Models\Blog;
use App\Models\Category;
use App\Models\Tag;
use App\Support\BlogRelatedLinks;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * SEO implementation 2026-12-13 (docs/seo/autonomous-implementation-2026-12/):
 *  - legacy product URLs (404 with Google impressions) now 301 to the live product;
 *  - blog cross-links follow the post's own topic, so consumer posts no longer show
 *    the corporate MICE block.
 */
class LegacyRedirectsAndBlogTopicsTest extends TestCase
{
    use RefreshDatabase;

    public static function legacyPaths(): array
    {
        $map = (require __DIR__.'/../../database/migrations/2026_12_13_000001_add_legacy_product_slug_redirects.php')::MAP;

        return array_map(fn ($old, $new) => [$old, $new], array_keys($map), array_values($map));
    }

    #[DataProvider('legacyPaths')]
    public function test_legacy_product_url_redirects_permanently(string $old, string $new): void
    {
        $this->get($old)->assertStatus(301)->assertRedirect(url($new));
    }

    public function test_migration_does_not_override_an_existing_redirect_row(): void
    {
        $this->assertDatabaseCount('slug_redirects', count(self::legacyPaths()));
        $this->assertDatabaseHas('slug_redirects', [
            'old_path' => '/tours/5-day-marrakech-sahara-desert-tour',
            'new_path' => '/tours/5-day-marrakech-sahara-luxury-desert-discovery-adventure-tour',
        ]);
    }

    private function blogPost(string $title, string $slug, array $categories = [], array $tags = []): Blog
    {
        $post = new Blog;
        $post->forceFill(['title' => $title, 'slug' => $slug]);
        $post->setRelation('categories', collect(array_map(fn ($n) => (new Category)->forceFill(['name' => $n]), $categories)));
        $post->setRelation('tags', collect(array_map(fn ($n) => (new Tag)->forceFill(['name' => $n]), $tags)));

        return $post;
    }

    public static function topics(): array
    {
        $b2bNoise = ['Corporate Events', 'MICE Travel', 'Incentive Trips', 'Events & Festivals', 'Space Events', 'Destination Management'];

        return [
            'festivals guide' => ["Morocco's Must-See Festivals and Moussems in 2025 and 2026", 'moroccos-must-see-festivals-and-moussems-in-2025-and-2026', $b2bNoise, [], 'festival'],
            'eclipse guide' => ["Tangier: Morocco's Front-Row Seat to the Total Solar Eclipse of August 2, 2027", 'tangier-moroccos-front-row-seat-to-the-total-solar-eclipse-of-august-2-2027', $b2bNoise, [], 'eclipse'],
            'safety guide' => ['Is Morocco Safe for American Travelers in 2026?', 'is-morocco-safe-for-american-travelers-in-2026', $b2bNoise, ['Travel Planning'], 'general'],
            'best time' => ['Best Time to Visit Morocco: Weather, Events, and Travel Tips by Season', 'best-time-to-visit-morocco-weather-events-and-travel-tips-by-season', $b2bNoise, [], 'general'],
            'multi-day guide' => ['The Ultimate Guide to Morocco Quest Multi-Day Tours', 'the-ultimate-guide-to-morocco-quest-multi-day-tours', $b2bNoise, ['best morocco private tour'], 'general'],
            'mice post' => ['Unlocking Marrakech: The Ultimate Hub for MICE Experiences', 'unlocking-marrakech-the-ultimate-hub-for-mice-experiences', [], [], 'mice'],
            'incentive post' => ['Incentive Trips in Marrakech & Agafay', 'incentive-trips-in-marrakech-agafay', [], [], 'mice'],
            'desert title' => ['Agafay vs. Sahara: Choosing Your Moroccan Desert Experience', 'agafay-vs-sahara', [], [], 'desert'],
            'desert tag fallback' => ['Are You Planning a Trip to Morocco in 2026?', 'are-you-planning-a-trip-to-morocco-in-2026', $b2bNoise, ['Desert'], 'desert'],
        ];
    }

    #[DataProvider('topics')]
    public function test_blog_topic_comes_from_the_post_itself(string $title, string $slug, array $cats, array $tags, string $expected): void
    {
        $this->assertSame($expected, BlogRelatedLinks::topic($this->blogPost($title, $slug, $cats, $tags)));
    }

    public function test_festival_post_links_to_fes_product_not_corporate_pages(): void
    {
        $category = ActivityCategory::create(['name' => 'City Tours']);
        $fes = new Activity;
        $fes->forceFill([
            'title' => 'Fez Full-Day City Tour', 'slug' => 'fez-full-day-city-tour-private-cultural-journey',
            'overview' => 'Medina', 'duration_days' => 1, 'activity_category_id' => $category->id,
        ])->save();

        $links = BlogRelatedLinks::for($this->blogPost('Morocco Festivals and Moussems', 'morocco-festivals'));
        $urls = array_column($links['links'], 'url');

        $this->assertContains(route('activities.show', $fes->slug), $urls);
        $this->assertNotContains(route('team-building.marrakech'), $urls);
        $this->assertNotContains(route('dmc.marrakech'), $urls);
    }

    public function test_multi_day_hub_shows_comparison_table_from_admin_data(): void
    {
        foreach ([['5-Day Sahara Tour', 'sahara-5', 5, 'Marrakech', 786], ['9-Day Rail Tour', 'rail-9', 9, 'Tangier', 1800]] as [$title, $slug, $days, $from, $price]) {
            $tour = new \App\Models\Tour;
            $tour->forceFill(['title' => $title, 'slug' => $slug, 'overview' => 'o', 'duration_days' => $days, 'departure' => $from, 'price_adult' => $price, 'tour_type' => 'Classical Tours'])->save();
        }

        $this->get('/tours/type/multi-day')
            ->assertOk()
            ->assertSee('Compare our multi-day Morocco tours')
            ->assertSee('run from 5', false)
            ->assertSee('to 9 days', false)
            ->assertSee(route('tours.show', 'rail-9'), false)
            ->assertSee('Tangier')
            ->assertSee('$1,800', false);
    }

    public function test_city_tours_hub_has_comparison_table_and_no_hidden_text(): void
    {
        $category = ActivityCategory::create(['name' => 'City Tours', 'slug' => 'city-tours']);
        foreach ([['Fez Full-Day City Tour', 'fez-city', 'Fez', 145], ['Casablanca Half-Day City Tour', 'casa-city', 'Casablanca', 130]] as [$title, $slug, $from, $price]) {
            $a = new Activity;
            $a->forceFill(['title' => $title, 'slug' => $slug, 'overview' => 'o', 'duration_days' => 1, 'departure' => $from, 'price_adult' => $price, 'activity_category_id' => $category->id])->save();
            $last = $a->fresh();
        }

        $this->get('/activities/category/city-tours')
            ->assertOk()
            ->assertSee('Compare our private city tours in Morocco')
            ->assertSee(route('activities.show', $last->slug), false)
            ->assertSee('Private city tours in Morocco with local guides', false)
            ->assertDontSee('camel rides', false)
            ->assertDontSee('Discover private tours morocco', false);
    }
}
