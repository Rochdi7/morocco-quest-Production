<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityCategory;
use App\Models\Blog;
use App\Models\Tour;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Release 2026-12-13, second pass (docs/seo/autonomous-implementation-2026-12/FINAL_IMPLEMENTATION_REPORT.md):
 *  - no visually-hidden sales copy on templates (hidden-text pattern);
 *  - /blog links to page 2+, so older posts are no longer reachable only via the sitemap;
 *  - tour type hubs carry Breadcrumb + ItemList markup;
 *  - B2B form marks group size as required (the server already required it);
 *  - FAQ safety answer links to the safety guide.
 */
class CommercialPagesReleaseTest extends TestCase
{
    use RefreshDatabase;

    private function blog(int $i): Blog
    {
        return Blog::create([
            'title' => "Morocco guide {$i}", 'slug' => "morocco-guide-{$i}", 'written_by' => 'Mounir',
            'summary' => 'Summary', 'content' => '<p>Body</p>',
        ]);
    }

    public static function pagesWithoutHiddenCopy(): array
    {
        return [
            'about' => ['/about', 'Chefchaouen, Morocco\'s legendary Blue City'],
            'faq' => ['/faq', 'A knowledgeable Moroccan guide engages travelers'],
            'contact' => ['/contact', 'Reach out to our Morocco travel experts'],
            'dmc explainer' => ['/destination-management-company', 'standing Morocco Quest agreements'],
            'privacy' => ['/privacy-policy', 'securely stored and never shared without consent, except when legally required'],
            'terms' => ['/terms-and-conditions', 'Discover the authentic desert experience in the heart'],
        ];
    }

    #[DataProvider('pagesWithoutHiddenCopy')]
    public function test_static_pages_have_no_visually_hidden_copy(string $path, string $formerHiddenText): void
    {
        $html = $this->get($path)->assertOk()->getContent();

        $this->assertStringNotContainsString($formerHiddenText, $html);
        $this->assertDoesNotMatchRegularExpression('/<(p|figcaption)\s+class="(image-caption\s+)?visually-hidden"/', $html);
    }

    public function test_blog_post_has_no_hidden_souk_paragraph(): void
    {
        $this->blog(1);

        $this->get('/blog/morocco-guide-1')
            ->assertOk()
            ->assertDontSee('Explore the vibrant atmosphere of a traditional Moroccan souk', false);
    }

    public function test_blog_index_links_to_the_next_page(): void
    {
        foreach (range(1, 8) as $i) {
            $this->blog($i);
        }

        $html = $this->get('/blog')->assertOk()->getContent();
        $this->assertStringContainsString('href="'.url('/blog').'?page=2"', $html);
        $this->assertStringContainsString('class="pagination', $html);

        $this->get('/blog?page=2')->assertOk()->assertSee('morocco-guide-1', false);
    }

    public function test_blog_index_has_no_pagination_when_one_page(): void
    {
        $this->blog(1);

        $this->assertStringNotContainsString('?page=2', $this->get('/blog')->assertOk()->getContent());
    }

    public function test_multi_day_hub_has_breadcrumb_and_itemlist_schema(): void
    {
        $tour = new Tour;
        $tour->forceFill(['title' => '5-Day Sahara Tour', 'slug' => 'sahara-5', 'overview' => 'o', 'duration_days' => 5, 'tour_type' => 'Classical Tours'])->save();

        $html = $this->get('/tours/type/multi-day')->assertOk()->getContent();

        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $m);
        $types = collect($m[1])->map(fn ($j) => json_decode($j, true))->filter()->pluck('@type')->all();
        $this->assertContains('BreadcrumbList', $types);
        $this->assertContains('ItemList', $types);
        $this->assertStringContainsString(json_encode(route('tours.show', 'sahara-5'), JSON_UNESCAPED_SLASHES), $html);
    }

    public function test_dmc_explainer_form_marks_group_size_required(): void
    {
        $this->get('/destination-management-company')
            ->assertOk()
            ->assertSee('Group Size (Pax) *', false)
            ->assertSee('Boardroom-style meeting room', false)
            ->assertDontSee('Marrakech medina street used for Morocco Quest venue', false);
    }

    public function test_faq_safety_answer_links_to_safety_guide(): void
    {
        $this->get('/faq')
            ->assertOk()
            ->assertSee(route('blog.show', 'is-morocco-safe-for-american-travelers-in-2026'), false);
    }

    public function test_activity_detail_has_no_hidden_imlil_paragraph(): void
    {
        $category = ActivityCategory::create(['name' => 'Day Trips', 'slug' => 'day-trips']);
        $a = new Activity;
        $a->forceFill(['title' => 'Essaouira Day Trip', 'slug' => 'essaouira', 'overview' => 'o', 'duration_days' => 1, 'activity_category_id' => $category->id])->save();

        $this->get('/activities/'.$a->fresh()->slug)
            ->assertOk()
            ->assertDontSee('Discover the beauty of traditional Moroccan hospitality in Imlil', false);
    }
}
