<?php

namespace Tests\Feature;

use App\Support\ProductSchema;
use Tests\TestCase;

class ProductSchemaTest extends TestCase
{
    private function build(array $product, $custom = null): array
    {
        return ProductSchema::build($product, $custom, 'https://example.com/boxes/', 'https://example.com', 'Description', ['https://example.com/image.webp'], []);
    }

    private function node(array $schema, string $type): array
    {
        foreach ($schema['@graph'] as $node) {
            if ($node['@type'] === $type) return $node;
        }
        $this->fail("Missing $type");
    }

    public function test_defaults_and_product_specific_information(): void
    {
        $schema = $this->build(['title' => 'Gift Boxes']);
        $node = $this->node($schema, 'Product');
        $this->assertSame('Gift Boxes', $node['name']);
        $this->assertSame('https://example.com/boxes/', $node['url']);
        $this->assertSame('4.8', $node['aggregateRating']['ratingValue']);
        $this->assertSame('50', $node['aggregateRating']['reviewCount']);
        $this->assertSame('0.10', $node['offers']['priceSpecification'][0]['price']);
        $this->assertSame('0.08', $node['offers']['price']);
        $this->assertSame('0.08', $node['offers']['priceSpecification'][1]['price']);
        foreach (['Organization', 'LocalBusiness', 'WebSite', 'BreadcrumbList', 'WebPage', 'MerchantReturnPolicy'] as $type) {
            $this->assertSame($type, $this->node($schema, $type)['@type']);
        }
    }

    public function test_existing_custom_values_and_sale_are_preserved(): void
    {
        $custom = '<script type="application/ld+json">' . json_encode(['@type' => 'Product', 'sku' => 'SKU-1', 'aggregateRating' => ['ratingValue' => '4.7', 'reviewCount' => 89], 'offers' => ['price' => '0.07', 'priceSpecification' => [['@type' => 'UnitPriceSpecification', 'price' => '0.13', 'priceType' => 'https://schema.org/StrikethroughPrice'], ['@type' => 'UnitPriceSpecification', 'price' => '0.07']]]]) . '</script>';
        $node = $this->node($this->build(['title' => 'Boxes', 'price' => '0.20'], $custom), 'Product');
        $this->assertSame('SKU-1', $node['sku']);
        $this->assertSame('4.7', $node['aggregateRating']['ratingValue']);
        $this->assertSame(89, $node['aggregateRating']['reviewCount']);
        $this->assertSame('0.13', $node['offers']['priceSpecification'][0]['price']);
        $this->assertSame('0.07', $node['offers']['price']);
    }

    public function test_legacy_single_price_and_individual_missing_values(): void
    {
        $custom = ['@type' => 'Product', 'aggregateRating' => ['ratingValue' => '4.6'], 'offers' => ['price' => '0.23']];
        $node = $this->node($this->build(['title' => 'Boxes', 'review_count' => '72'], $custom), 'Product');
        $this->assertSame('4.6', $node['aggregateRating']['ratingValue']);
        $this->assertSame('72', $node['aggregateRating']['reviewCount']);
        $this->assertSame('0.23', $node['offers']['priceSpecification'][0]['price']);
        $this->assertSame('0.08', $node['offers']['price']);
    }

    public function test_product_view_renders_template_even_with_custom_schema(): void
    {
        $custom = json_encode(['@graph' => [
            ['@type' => 'Product', 'aggregateRating' => ['ratingValue' => '4.5', 'reviewCount' => 63], 'offers' => ['price' => '0.30']],
            ['@type' => 'VideoObject', 'name' => 'Product video'],
        ]]);
        $html = view('components.schemas', ['product' => ['title' => 'Example Boxes', 'schema' => $custom]])->render();
        preg_match('~<script type="application/ld\+json">\s*(.*?)\s*</script>~s', $html, $match);
        $this->assertNotEmpty($match);
        $schema = json_decode($match[1], true, 512, JSON_THROW_ON_ERROR);
        $product = $this->node($schema, 'Product');
        $this->assertSame('Example Boxes', $product['name']);
        $this->assertSame('4.5', $product['aggregateRating']['ratingValue']);
        $this->assertSame('0.30', $product['offers']['priceSpecification'][0]['price']);
        $this->assertSame('0.08', $product['offers']['price']);
        $this->assertSame('Product video', $this->node($schema, 'VideoObject')['name']);
    }
}
