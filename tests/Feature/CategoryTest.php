<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Category;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

       $this->user = User::factory()->create();

Sanctum::actingAs($this->user);
    }

    /** @test */
    public function can_get_category_list(): void
    {
        Category::factory()->count(5)->create();

        $response = $this->getJson('/api/categories');

        $response
            ->assertOk()
            ->assertJsonStructure([
                'data',
                'links',
                'meta',
            ]);
    }

    /** @test */
    public function can_create_category(): void
    {
        $payload = [
            'name' => 'Electronics',
            'slug' => Str::slug('Electronics'),
            'description' => 'Electronic Products',
            'status' => true,
        ];

        $response = $this->postJson('/api/categories', $payload);

        $response
            ->assertCreated()
            ->assertJsonFragment([
                'name' => 'Electronics',
            ]);

        $this->assertDatabaseHas('categories', [
            'name' => 'Electronics',
        ]);
    }

    /** @test */
    public function category_name_is_required(): void
    {
        $response = $this->postJson('/api/categories', [
            'slug' => 'electronics',
        ]);

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors('name');
    }

    /** @test */
    public function can_show_category(): void
    {
        $category = Category::factory()->create();

        $response = $this->getJson("/api/categories/{$category->id}");

        $response
            ->assertOk()
            ->assertJsonFragment([
                'id' => $category->id,
            ]);
    }

    /** @test */
    public function can_update_category(): void
    {
        $category = Category::factory()->create();

        $payload = [
            'name' => 'Laptop',
            'slug' => 'laptop',
            'description' => 'Laptop Category',
            'status' => true,
        ];

        $response = $this->putJson(
            "/api/categories/{$category->id}",
            $payload
        );

        $response
            ->assertOk()
            ->assertJsonFragment([
                'name' => 'Laptop',
            ]);

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'Laptop',
        ]);
    }

    /** @test */
    public function can_delete_category(): void
    {
        $category = Category::factory()->create();

        $response = $this->deleteJson(
            "/api/categories/{$category->id}"
        );

        $response->assertOk();

        $this->assertSoftDeleted('categories', [
            'id' => $category->id,
        ]);
    }

    /** @test */
    public function cannot_show_deleted_category(): void
    {
        $category = Category::factory()->create();

        $category->delete();

        $response = $this->getJson(
            "/api/categories/{$category->id}"
        );

        $response->assertStatus(404);
    }
}
