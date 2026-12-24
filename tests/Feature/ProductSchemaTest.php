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

    public function test_admin_sale_price_overrides_custom_schema_sale_and_blank_keeps_it(): void
    {
        $custom = ['@type' => 'Product', 'offers' => ['price' => '0.07', 'priceSpecification' => [
            ['@type' => 'UnitPriceSpecification', 'price' => '0.13', 'priceType' => 'https://schema.org/StrikethroughPrice'],
            ['@type' => 'UnitPriceSpecification', 'price' => '0.07'],
        ]]];
        $node = $this->node($this->build(['title' => 'Boxes', 'sale_price' => '0.06'], $custom), 'Product');
        $this->assertSame('0.06', $node['offers']['price']);
        $this->assertSame('0.06', $node['offers']['priceSpecification'][1]['price']);
        $this->assertSame('0.13', $node['offers']['priceSpecification'][0]['price']);
        $node = $this->node($this->build(['title' => 'Boxes', 'sale_price' => ''], $custom), 'Product');
        $this->assertSame('0.07', $node['offers']['price']);
    }

    public function test_admin_values_and_blank_defaults_are_applied(): void
    {
        $node = $this->node($this->build(['title' => 'Boxes', 'price' => '0.25', 'sale_price' => '0.18', 'rating_value' => '4.6', 'review_count' => '84']), 'Product');
        $this->assertSame('0.25', $node['offers']['priceSpecification'][0]['price']);
        $this->assertSame('0.18', $node['offers']['price']);
        $this->assertSame('4.6', $node['aggregateRating']['ratingValue']);
        $this->assertSame('84', $node['aggregateRating']['reviewCount']);
        $node = $this->node($this->build(['title' => 'Boxes', 'price' => '', 'sale_price' => '', 'rating_value' => '', 'review_count' => '']), 'Product');
        $this->assertSame('0.10', $node['offers']['priceSpecification'][0]['price']);
        $this->assertSame('0.08', $node['offers']['price']);
        $this->assertSame('4.8', $node['aggregateRating']['ratingValue']);
        $this->assertSame('50', $node['aggregateRating']['reviewCount']);
    }

    public function test_product_view_uses_custom_schema_instead_of_default(): void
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
        $this->assertArrayNotHasKey('name', $product);
        $this->assertSame('4.5', $product['aggregateRating']['ratingValue']);
        $this->assertSame('0.30', $product['offers']['price']);
        $this->assertArrayNotHasKey('priceSpecification', $product['offers']);
        $this->assertSame('Product video', $this->node($schema, 'VideoObject')['name']);
    }

    public function test_product_view_uses_product_name_description_and_admin_sku(): void
    {
        $html = view('components.schemas', ['product' => [
            'title' => 'Actual Boxes', 'meta_title' => 'Different SEO title',
            'description' => '<p>Short &amp; useful description.</p>',
            'meta_description' => 'Different SEO description', 'sku' => 'BOX-001',
        ]])->render();
        preg_match('~<script type="application/ld\+json">\s*(.*?)\s*</script>~s', $html, $match);
        $product = $this->node(json_decode($match[1], true, 512, JSON_THROW_ON_ERROR), 'Product');
        $this->assertSame('Actual Boxes', $product['name']);
        $this->assertSame('Short & useful description.', $product['description']);
        $this->assertSame('BOX-001', $product['sku']);
        $this->assertSame('0.08', $product['offers']['price']);
    }

    public function test_admin_product_schema_replaces_default_and_page_faqs_stay_separate(): void
    {
        $custom = ['@context' => 'https://schema.org', '@graph' => [
            ['@type' => 'Product', 'name' => 'Admin product', 'sku' => 'CUSTOM-1'],
            ['@type' => 'FAQPage', 'mainEntity' => [['@type' => 'Question', 'name' => 'Old FAQ']]],
        ]];
        $html = view('components.schemas', [
            'product' => ['title' => 'Product title', 'schema' => json_encode($custom)],
            'faqs' => [['question' => 'Visible question?', 'answer' => 'Visible answer.']],
        ])->render();
        preg_match_all('~<script type="application/ld\+json">\s*(.*?)\s*</script>~s', $html, $matches);
        $this->assertCount(2, $matches[1]);
        $productSchema = json_decode($matches[1][0], true, 512, JSON_THROW_ON_ERROR);
        $faqSchema = json_decode($matches[1][1], true, 512, JSON_THROW_ON_ERROR);
        $this->assertCount(1, $productSchema['@graph']);
        $this->assertSame('Admin product', $productSchema['@graph'][0]['name']);
        $this->assertSame('CUSTOM-1', $productSchema['@graph'][0]['sku']);
        $this->assertSame('FAQPage', $faqSchema['@type']);
        $this->assertSame('Visible question?', $faqSchema['mainEntity'][0]['name']);
        $this->assertSame('Visible answer.', $faqSchema['mainEntity'][0]['acceptedAnswer']['text']);
        $this->assertStringNotContainsString('Old FAQ', $html);
    }

    public function test_full_admin_script_replaces_default_and_does_not_create_missing_faqs(): void
    {
        $schema = '<script type="application/ld+json">' . json_encode([
            '@context' => 'https://schema.org', '@type' => 'Product', 'name' => 'Custom name',
        ]) . '</script>';
        $html = view('components.schemas', ['product' => ['title' => 'Boxes', 'schema' => $schema], 'faqs' => []])->render();
        preg_match_all('~<script type="application/ld\+json">\s*(.*?)\s*</script>~s', $html, $matches);
        $this->assertCount(1, $matches[1]);
        $custom = json_decode($matches[1][0], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('Custom name', $custom['name']);
        $this->assertArrayNotHasKey('@graph', $custom);
        $this->assertStringNotContainsString('FAQPage', $html);
    }

    public function test_product_without_custom_schema_uses_product_default_not_site_custom_schema(): void
    {
        $html = view('components.schemas', [
            'product' => ['title' => 'Boxes', 'schema' => null],
            'settings' => ['schema' => '{"@type":"WebSite","name":"Site custom"}'],
        ])->render();
        preg_match('~<script type="application/ld\+json">\s*(.*?)\s*</script>~s', $html, $match);
        $payload = json_decode($match[1], true, 512, JSON_THROW_ON_ERROR);
        $this->assertSame('Boxes', $this->node($payload, 'Product')['name']);
    }

    public function test_empty_short_description_does_not_use_meta_description(): void
    {
        $html = view('components.schemas', ['product' => ['title' => 'Boxes', 'description' => '', 'meta_description' => 'SEO description']])->render();
        preg_match('~<script type="application/ld\+json">\s*(.*?)\s*</script>~s', $html, $match);
        $product = $this->node(json_decode($match[1], true, 512, JSON_THROW_ON_ERROR), 'Product');
        $this->assertSame('', $product['description']);
        $this->assertArrayNotHasKey('sku', $product);
    }

    public function test_updated_template_uses_product_details_and_separate_shipping_destinations(): void
    {
        $product = $this->node($this->build([
            'title' => 'Gift Boxes', 'schema_category' => 'Gift Packaging',
            'dimensions' => '10 x 8 x 4', 'moq' => '100', 'box_style' => 'Tuck box',
        ]), 'Product');
        $this->assertSame('Gift Packaging', $product['category']);
        $properties = array_column($product['additionalProperty'], 'value', 'name');
        $this->assertSame('10 x 8 x 4', $properties['Dimensions (L x W x H)']);
        $this->assertSame('100', $properties['Minimum Order Quantity']);
        $this->assertSame('Tuck box', $properties['Box Style']);
        $this->assertArrayNotHasKey('review', $product);
        $this->assertCount(11, $product['offers']['shippingDetails']);
        $this->assertSame('US', $product['offers']['shippingDetails'][0]['shippingDestination']['addressCountry']);
    }

    public function test_new_template_uses_its_return_policy_without_copying_example_product_details(): void
    {
        $schema = $this->build(['title' => 'Gift Boxes']);
        $this->assertSame('https://schema.org/FullRefund', $this->node($schema, 'MerchantReturnPolicy')['refundType']);
        $this->assertSame('Description', $this->node($schema, 'WebPage')['description']);
        $this->assertSame(['https://example.com/uploads/header-logo.svg'], $this->node($schema, 'LocalBusiness')['image']);
        $product = $this->node($schema, 'Product');
        $this->assertArrayNotHasKey('sku', $product);
        $this->assertSame('0.10', $product['offers']['priceSpecification'][0]['price']);
        $this->assertSame('0.08', $product['offers']['price']);
    }

    public function test_custom_product_review_is_preserved_without_copying_template_review(): void
    {
        $custom = ['@type' => 'Product', 'review' => [['@type' => 'Review', 'reviewBody' => 'Existing product review']]];
        $product = $this->node($this->build(['title' => 'Boxes'], $custom), 'Product');
        $this->assertCount(1, $product['review']);
        $this->assertSame('Existing product review', $product['review'][0]['reviewBody']);
        $this->assertArrayNotHasKey('category', $product);
    }
}
