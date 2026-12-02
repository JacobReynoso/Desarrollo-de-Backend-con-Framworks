<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PostApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_rejects_unauthenticated_requests(): void
    {
        $this->getJson('/api/posts')->assertUnauthorized();
    }

    public function test_creates_a_post_for_the_authenticated_user(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/posts', [
            'title' => 'My first post',
            'content' => 'Written through the API.',
        ])
            ->assertCreated()
            ->assertJsonPath('data.title', 'My first post');

        $this->assertSame(1, Post::count());
    }

    public function test_blocks_access_to_posts_owned_by_another_user(): void
    {
        $post = Post::factory()->create(); // pertenece a otro usuario

        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/posts/{$post->id}")->assertForbidden();
    }
}
