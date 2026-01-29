<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->admin()->create();
    }

    /** @test */
    public function it_can_display_products_index_page()
    {
        $response = $this->actingAs($this->user)->get(route('products.index'));

        $response->assertStatus(200);
        $response->assertViewIs('products.index');
    }

    /** @test */
    public function it_can_display_create_product_page()
    {
        $response = $this->actingAs($this->user)->get(route('products.create'));

        $response->assertStatus(200);
        $response->assertViewIs('products.create');
    }

    /** @test */
    public function it_can_create_a_product()
    {
        $category = Category::factory()->create();

        $productData = [
            'name' => 'Test Product',
            'category_id' => $category->id,
            'description' => 'Test Description',
            'price' => 99.99,
            'stock' => 100,
            'enabled' => true,
        ];

        $response = $this->actingAs($this->user)
            ->post(route('products.store'), $productData);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('products', [
            'name' => 'Test Product',
            'category_id' => $category->id,
        ]);
    }

    /** @test */
    public function it_validates_product_creation()
    {
        $response = $this->actingAs($this->user)
            ->post(route('products.store'), []);

        $response->assertSessionHasErrors(['name', 'category_id', 'price', 'stock']);
    }

    /** @test */
    public function it_can_display_edit_product_page()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->user)
            ->get(route('products.edit', $product));

        $response->assertStatus(200);
        $response->assertViewIs('products.edit');
    }

    /** @test */
    public function it_can_update_a_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $updateData = [
            'name' => 'Updated Product Name',
            'category_id' => $category->id,
            'price' => 149.99,
            'stock' => 50,
            'enabled' => false,
        ];

        $response = $this->actingAs($this->user)
            ->put(route('products.update', $product), $updateData);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Product Name',
            'price' => 149.99,
        ]);
    }

    /** @test */
    public function it_can_delete_a_product()
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->user)
            ->delete(route('products.destroy', $product));

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('products', ['id' => $product->id]);
    }

    /** @test */
    public function it_can_filter_products_by_category()
    {
        $category1 = Category::factory()->create(['name' => 'Category 1']);
        $category2 = Category::factory()->create(['name' => 'Category 2']);

        Product::factory()->create(['category_id' => $category1->id, 'name' => 'Product 1']);
        Product::factory()->create(['category_id' => $category2->id, 'name' => 'Product 2']);

        $response = $this->actingAs($this->user)
            ->get(route('products.index', ['category' => $category1->id]));

        $response->assertStatus(200);
        $response->assertSee('Product 1');
        $response->assertDontSee('Product 2');
    }

    /** @test */
    public function it_can_bulk_delete_products()
    {
        $category = Category::factory()->create();
        $product1 = Product::factory()->create(['category_id' => $category->id]);
        $product2 = Product::factory()->create(['category_id' => $category->id]);
        $product3 = Product::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($this->user)
            ->post(route('products.bulk-delete'), [
                'ids' => [$product1->id, $product2->id],
            ]);

        $response->assertRedirect(route('products.index'));
        $response->assertSessionHas('success');
        $this->assertSoftDeleted('products', ['id' => $product1->id]);
        $this->assertSoftDeleted('products', ['id' => $product2->id]);
        $this->assertDatabaseHas('products', ['id' => $product3->id]);
    }
}
