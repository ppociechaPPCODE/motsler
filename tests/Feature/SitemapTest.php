<?php

namespace Tests\Feature;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    use RefreshDatabase;

    public function test_static_urls_have_no_lastmod_and_posts_have_published_at(): void
    {
        $category = BlogCategory::create(['locale' => 'pl', 'name' => 'Test']);
        $post = BlogPost::create([
            'locale' => 'pl',
            'blog_category_id' => $category->id,
            'title' => 'Testowy wpis',
            'body' => 'Treść',
            'published_at' => '2026-06-15 12:00:00',
        ]);

        $xml = simplexml_load_string($this->get('/sitemap.xml')->assertStatus(200)->getContent());
        $map = [];
        foreach ($xml->url as $url) {
            $map[(string) $url->loc] = isset($url->lastmod) ? (string) $url->lastmod : null;
        }

        $dpfUrl = route('pl.offer.dpf');
        $this->assertArrayHasKey($dpfUrl, $map);
        $this->assertNull($map[$dpfUrl], 'static URLs must not carry a lastmod');

        $postUrl = route('pl.blog.show', ['slug' => $post->slug]);
        $this->assertArrayHasKey($postUrl, $map);
        $this->assertIsString($map[$postUrl]);
        $this->assertStringStartsWith('2026-06-15', $map[$postUrl]);
    }
}
