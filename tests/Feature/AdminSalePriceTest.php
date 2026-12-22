<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminSalePriceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
        DB::purge('sqlite');
        Schema::create('admin_products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->string('sale_price')->nullable();
            $table->string('sku')->nullable();
            $table->text('images')->nullable();
            $table->text('related')->nullable();
            $table->boolean('show_home')->default(false);
            $table->boolean('show_as_custom_box')->default(false);
            $table->timestamps();
        });
        Schema::create('admin_category_product', function (Blueprint $table) {
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('category_id');
        });
        Schema::create('admin_product_faqs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->text('question');
            $table->text('answer');
            $table->timestamps();
        });
        DB::table('admin_products')->insert(['id' => 1, 'title' => 'Boxes', 'slug' => 'boxes']);
        $this->withoutMiddleware();
    }

    public function test_admin_can_save_and_clear_the_sale_price(): void
    {
        $this->put('/admin/products/1', ['title' => 'Boxes', 'slug' => 'boxes', 'sale_price' => '0.06'])->assertRedirect();
        $this->assertSame('0.06', DB::table('admin_products')->where('id', 1)->value('sale_price'));
        $this->put('/admin/products/1', ['title' => 'Boxes', 'slug' => 'boxes', 'sale_price' => ''])->assertRedirect();
        $this->assertContains(DB::table('admin_products')->where('id', 1)->value('sale_price'), [null, '']);
    }

    public function test_invalid_sale_price_is_rejected(): void
    {
        $this->from('/admin/products/1/edit')->put('/admin/products/1', ['title' => 'Boxes', 'slug' => 'boxes', 'sale_price' => '-1'])
            ->assertSessionHasErrors('sale_price');
        $this->assertNull(DB::table('admin_products')->where('id', 1)->value('sale_price'));
    }

    public function test_admin_can_save_and_clear_sku(): void
    {
        $this->put('/admin/products/1', ['title' => 'Boxes', 'slug' => 'boxes', 'sku' => 'BOX-001'])
            ->assertRedirect();
        $this->assertSame('BOX-001', DB::table('admin_products')->where('id', 1)->value('sku'));
        $product = (array) DB::table('admin_products')->where('id', 1)->first();
        $schema = \App\Support\ProductSchema::build($product, null, 'https://example.com/boxes/', 'https://example.com', 'Description', ['https://example.com/image.webp'], []);
        $nodes = array_values(array_filter($schema['@graph'], fn ($node) => $node['@type'] === 'Product'));
        $this->assertSame('BOX-001', $nodes[0]['sku']);
        $this->put('/admin/products/1', ['title' => 'Boxes', 'slug' => 'boxes', 'sku' => ''])
            ->assertRedirect();
        $this->assertContains(DB::table('admin_products')->where('id', 1)->value('sku'), [null, '']);
    }
}
