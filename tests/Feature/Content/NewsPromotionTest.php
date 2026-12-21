<?php

namespace Tests\Feature\Content;

use App\Models\Post;
use App\Models\Promotion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPromotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_news_only_shows_published_articles(): void
    {
        $published = Post::factory()->create(['title' => 'Bài đã xuất bản']);
        Post::factory()->draft()->create(['title' => 'Bản nháp bí mật']);

        $this->get(route('news.index'))->assertOk()->assertSee($published->title)->assertDontSee('Bản nháp bí mật');
    }

    public function test_only_active_scheduled_promotions_are_public(): void
    {
        $active = Promotion::factory()->create(['title' => 'Ưu đãi đang chạy']);
        Promotion::factory()->create(['title' => 'Ưu đãi đã hết', 'ends_at' => now()->subDay()]);

        $this->get(route('promotions.index'))->assertOk()->assertSee($active->title)->assertDontSee('Ưu đãi đã hết');
    }
}
