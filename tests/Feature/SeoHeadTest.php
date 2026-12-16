<?php

namespace Tests\Feature;

use Illuminate\Http\Request;
use Tests\TestCase;

class SeoHeadTest extends TestCase
{
    private function renderHead(string $uri, array $data = []): string
    {
        config(['seo.canonical_origin' => 'https://www.greenmediaafrica.ci']);
        $request = Request::create($uri, 'GET');
        $this->app->instance('request', $request);
        $this->app['url']->setRequest($request);

        return view('layouts.sections.seo', $data)->render();
    }

    public function test_article_has_its_own_canonical_and_escaped_metadata(): void
    {
        $html = $this->renderHead('/agriculture/article-test/42?utm_source=test', [
            'hcart' => collect([(object) [
                'id_article' => 42,
                'slug_prinrub' => 'agriculture',
                'slug_article' => 'article-test',
                'title_article' => 'Agriculture & climat',
                'desc_article' => '<p>Une description utile.</p>',
                'image_article' => 'article.jpg',
            ]]),
        ]);

        $this->assertStringContainsString('<title>Agriculture &amp; climat | Green Media Africa</title>', $html);
        $this->assertStringContainsString('rel="canonical" href="https://www.greenmediaafrica.ci/agriculture/article-test/42"', $html);
        $this->assertStringContainsString('name="description" content="Une description utile."', $html);
        $this->assertStringNotContainsString('utm_source', $html);
        $this->assertSame(1, substr_count($html, 'rel="canonical"'));
    }

    public function test_video_has_its_own_canonical(): void
    {
        $html = $this->renderHead('/green-media-africa-tv/video/7', [
            'video' => (object) ['id_video' => 7, 'title_video' => 'Reportage test'],
        ]);
        $this->assertStringContainsString('rel="canonical" href="https://www.greenmediaafrica.ci/green-media-africa-tv/video/7"', $html);
        $this->assertStringContainsString('property="og:type" content="video.other"', $html);
    }

    public function test_home_alias_is_canonicalized_to_homepage(): void
    {
        $html = $this->renderHead('/home');
        $this->assertStringContainsString('rel="canonical" href="https://www.greenmediaafrica.ci/"', $html);
    }

    public function test_category_alias_points_to_article_listing(): void
    {
        $html = $this->renderHead('/category');
        $this->assertStringContainsString('rel="canonical" href="https://www.greenmediaafrica.ci/green-media-africa-tv"', $html);
    }

    public function test_listing_pagination_keeps_its_page_number(): void
    {
        $html = $this->renderHead('/agriculture?page=2');
        $this->assertStringContainsString('rel="canonical" href="https://www.greenmediaafrica.ci/agriculture?page=2"', $html);
    }

    public function test_internal_search_is_not_indexed(): void
    {
        $html = $this->renderHead('/recherche?q=refugies');
        $this->assertStringContainsString('name="robots" content="noindex,follow"', $html);
        $this->assertStringNotContainsString('rel="canonical"', $html);
    }
}
