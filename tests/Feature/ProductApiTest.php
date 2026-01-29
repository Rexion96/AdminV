<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->admin()->create();
    }

    /** @test */
    public function it_can_list_products_via_api()
    {
        \Laravel\Sanctum\Sanctum::actingAs($this->user);

        $category = Category::factory()->create();
        Product::factory()->count(5)->create(['category_id' => $category->id]);

        $response = $this->getJson('/api/products');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'category_id', 'category_name', 'price', 'stock', 'enabled'],
            ],
            'meta' => ['total', 'per_page', 'current_page'],
        ]);
    }

    /** @test */
    public function it_can_create_product_via_api()
    {
        \Laravel\Sanctum\Sanctum::actingAs($this->user);

        $category = Category::factory()->create();

        $productData = [
            'name' => 'API Test Product',
            'category_id' => $category->id,
            'description' => 'Test Description',
            'price' => 99.99,
            'stock' => 100,
            'enabled' => true,
        ];

        $response = $this->postJson('/api/products', $productData);

        $response->assertStatus(201);
        $response->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'category_id',
                'category_name',
                'price',
                'stock',
                'enabled',
            ],
        ]);
        $this->assertDatabaseHas('products', [
            'name' => 'API Test Product',
        ]);
    }

    /** @test */
    public function it_validates_product_creation_via_api()
    {
        \Laravel\Sanctum\Sanctum::actingAs($this->user);

        $response = $this->postJson('/api/products', []);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'category_id', 'price', 'stock']);
    }

    /** @test */
    public function it_can_show_product_via_api()
    {
        \Laravel\Sanctum\Sanctum::actingAs($this->user);

        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $response->assertJson([
            'data' => [
                'id' => $product->id,
                'name' => $product->name,
                'category_id' => $category->id,
                'category_name' => $category->name,
            ],
        ]);
    }

    /** @test */
    /** @test */
    public function it_can_delete_product_via_api()
    {
        \Laravel\Sanctum\Sanctum::actingAs($this->user);

        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200);
        $response->assertJson(['message' => 'Product deleted successfully.']);
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    /** @test */
    public function it_can_bulk_delete_products_via_api()
    {
        \Laravel\Sanctum\Sanctum::actingAs($this->user);

        $category = Category::factory()->create();
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->deleteJson('/api/products/bulk-delete', [
            'ids' => [$product1->id, $product2->id],
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['message', 'deleted_count']);
        $this->assertSoftDeleted('products', ['id' => $product1->id]);
        $this->assertSoftDeleted('products', ['id' => $product2->id]);
    }

    /** @test */
    public function it_requires_authentication_for_api_endpoints()
    {
        $response = $this->getJson('/api/products');
        $response->assertStatus(401);
    }
}
