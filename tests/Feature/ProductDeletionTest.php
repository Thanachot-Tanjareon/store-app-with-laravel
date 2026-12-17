<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProductDeletionTest extends TestCase
{
    public function test_product_card_shows_a_csrf_protected_delete_form(): void
    {
        $this->createProductsTable();
        $product = $this->createProduct();

        $response = $this->get(route('products.index'));

        $response->assertOk()
            ->assertSee(route('products.delete', $product), false)
            ->assertSee('name="_method" value="DELETE"', false)
            ->assertSee('name="_token"', false)
            ->assertSee("Delete {$product->name}");
    }

    public function test_deleting_a_product_removes_it_and_redirects_to_the_product_list(): void
    {
        $this->createProductsTable();
        $product = $this->createProduct();

        $response = $this->delete(route('products.delete', $product));

        $response->assertRedirect(route('products.index'));
        $this->assertModelMissing($product);
    }

    private function createProductsTable(): void
    {
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->decimal('price', 10, 2);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
        });
    }

    private function createProduct(): Product
    {
        return Product::create([
            'name' => 'Sample product',
            'price' => 12.50,
            'description' => 'A sample description.',
            'image' => 'https://example.com/product.jpg',
        ]);
    }
}
