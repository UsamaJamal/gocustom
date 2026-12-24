<?php

namespace App\Support;

class ProductSchema
{
    private static function present($value): bool
    {
        return $value !== null && is_scalar($value) && trim((string) $value) !== '';
    }

    private static function entities($value, array &$entities): void
    {
        if (!is_array($value)) {
            return;
        }
        if (isset($value['@type'])) {
            $entities[] = $value;
        }
        foreach ($value as $child) {
            if (is_array($child)) {
                self::entities($child, $entities);
            }
        }
    }

    private static function topLevel($value, array &$nodes): void
    {
        if (!is_array($value)) return;
        if (isset($value['@graph']) && is_array($value['@graph'])) {
            foreach ($value['@graph'] as $node) self::topLevel($node, $nodes);
        } elseif (isset($value['@type'])) {
            $nodes[] = $value;
        } else {
            foreach ($value as $node) self::topLevel($node, $nodes);
        }
    }

    public static function build(array $product, $custom, string $pageUrl, string $siteUrl, string $description, array $images, array $faqs): array
    {
        $template = json_decode(file_get_contents(resource_path('data/product-schema-template.json')), true, 512, JSON_THROW_ON_ERROR);
        $entities = [];
        $customNodes = [];
        if (is_string($custom)) {
            if (preg_match_all('~<script\b[^>]*>(.*?)</script\s*>~is', $custom, $matches)) {
                foreach ($matches[1] as $json) {
                    $decoded = json_decode($json, true);
                    self::entities($decoded, $entities);
                    self::topLevel($decoded, $customNodes);
                }
            } else {
                $decoded = json_decode($custom, true);
                self::entities($decoded, $entities);
                self::topLevel($decoded, $customNodes);
            }
        } else {
            self::entities($custom, $entities);
            self::topLevel($custom, $customNodes);
        }

        $existing = [];
        foreach ($entities as $entity) {
            if (($entity['@type'] ?? null) === 'Product') {
                $existing = $entity;
                break;
            }
        }
        $offer = $existing['offers'] ?? [];
        if (isset($offer[0]) && is_array($offer[0])) {
            $offer = $offer[0];
        }
        $specs = $offer['priceSpecification'] ?? [];
        if (isset($specs['@type'])) {
            $specs = [$specs];
        }
        $regular = null;
        $sale = null;
        foreach (is_array($specs) ? $specs : [] as $spec) {
            if (!is_array($spec) || !self::present($spec['price'] ?? null)) {
                continue;
            }
            if (str_contains((string) ($spec['priceType'] ?? ''), 'StrikethroughPrice')) {
                $regular = $regular ?? $spec['price'];
            } else {
                $sale = $sale ?? $spec['price'];
            }
        }
        // A struck-through price identifies the offer price as the existing sale price.
        if ($regular !== null && !self::present($sale)) {
            $sale = $offer['price'] ?? null;
        }
        // Older schemas only have one price; it was the regular product price.
        $regular = $regular ?? ($offer['price'] ?? null);
        if (!self::present($regular)) {
            $regular = $product['price'] ?? null;
        }
        $adminSale = $product['sale_price'] ?? $product['sales_price'] ?? null;
        if (self::present($adminSale)) {
            $sale = $adminSale;
        }
        $regular = self::present($regular) ? ltrim(trim((string) $regular), '$ ') : '0.10';
        $sale = self::present($sale) ? ltrim(trim((string) $sale), '$ ') : '0.08';
        $rating = $existing['aggregateRating']['ratingValue'] ?? $product['rating_value'] ?? null;
        $count = $existing['aggregateRating']['reviewCount'] ?? $product['review_count'] ?? null;
        if (!self::present($rating)) {
            $rating = $product['rating_value'] ?? null;
        }
        if (!self::present($count)) {
            $count = $product['review_count'] ?? null;
        }
        $rating = self::present($rating) ? $rating : '4.8';
        $count = self::present($count) ? $count : '50';
        $title = trim(strip_tags((string) ($product['title'] ?? '')));
        $root = rtrim($siteUrl, '/') . '/';
        $orgId = rtrim($siteUrl, '/') . '/#organization';
        $businessId = rtrim($siteUrl, '/') . '/#localbusiness';
        $websiteId = rtrim($siteUrl, '/') . '/#website';
        $returnId = rtrim($siteUrl, '/') . '/#merchant-return-policy';

        foreach ($template['@graph'] as &$node) {
            switch ($node['@type']) {
                case 'Organization':
                    $node['@id'] = $orgId;
                    $node['url'] = $root;
                    $node['logo']['url'] = $root . 'uploads/header-logo.svg';
                    $node['hasMerchantReturnPolicy']['@id'] = $returnId;
                    $node['subOrganization']['@id'] = $businessId;
                    break;
                case 'LocalBusiness':
                    $node['@id'] = $businessId;
                    $node['url'] = $root;
                    $node['logo'] = $root . 'uploads/header-logo.svg';
                    $node['image'] = [$root . 'uploads/header-logo.svg'];
                    $node['parentOrganization']['@id'] = $orgId;
                    $node['department']['url'] = $root . 'contact-us/';
                    break;
                case 'WebSite':
                    $node['@id'] = $websiteId;
                    $node['url'] = $root;
                    $node['publisher']['@id'] = $orgId;
                    break;
                case 'MerchantReturnPolicy':
                    $node['@id'] = $returnId;
                    $node['url'] = $root . 'return-policy/';
                    break;
                case 'BreadcrumbList':
                    $node['@id'] = $pageUrl . '#breadcrumb';
                    $node['itemListElement'][0]['item'] = $root;
                    $node['itemListElement'][1]['name'] = $title;
                    $node['itemListElement'][1]['item'] = $pageUrl;
                    break;
                case 'WebPage':
                    $node['@id'] = $pageUrl . '#webpage';
                    $node['url'] = $pageUrl;
                    $node['name'] = $title;
                    $node['description'] = $description;
                    $node['isPartOf']['@id'] = $websiteId;
                    $node['breadcrumb']['@id'] = $pageUrl . '#breadcrumb';
                    $node['mainEntity']['@id'] = $pageUrl . '#product';
                    $node['publisher']['@id'] = $orgId;
                    break;
                case 'Product':
                    // Retain additional product properties supplied in an existing custom schema.
                    // Product-specific example values must not carry over to other products.
                    $shippingDetails = $node['offers']['shippingDetails'] ?? null;
                    unset($node['category'], $node['review'], $node['sku']);
                    $node = array_replace_recursive($existing, $node);
                    if ($shippingDetails !== null) {
                        $node['offers']['shippingDetails'] = $shippingDetails;
                    }
                    $node['@id'] = $pageUrl . '#product';
                    $node['name'] = $title;
                    $node['url'] = $pageUrl;
                    $node['image'] = $images;
                    $node['description'] = $description;
                    if (self::present($product['sku'] ?? null)) {
                        $node['sku'] = trim((string) $product['sku']);
                    }
                    if (self::present($product['schema_category'] ?? null)) {
                        $node['category'] = trim((string) $product['schema_category']);
                    }
                    $propertyFields = [
                        'Dimensions (L x W x H)' => 'dimensions',
                        'Box Style' => 'box_style',
                        'Minimum Order Quantity' => 'moq',
                        'Finishing Options' => 'finishing',
                        'Production Turnaround' => 'turnaround',
                    ];
                    if (isset($node['additionalProperty']) && is_array($node['additionalProperty'])) {
                        foreach ($node['additionalProperty'] as &$property) {
                            $field = $propertyFields[$property['name'] ?? ''] ?? null;
                            if ($field && self::present($product[$field] ?? null)) {
                                $property['value'] = trim(strip_tags((string) $product[$field]));
                            }
                        }
                        unset($property);
                    }
                    $node['mainEntityOfPage']['@id'] = $pageUrl . '#webpage';
                    $node['aggregateRating']['ratingValue'] = $rating;
                    $node['aggregateRating']['reviewCount'] = $count;
                    $node['offers']['url'] = $pageUrl;
                    $node['offers']['price'] = $sale;
                    $node['offers']['priceSpecification'][0]['price'] = $regular;
                    $node['offers']['priceSpecification'][1]['price'] = $sale;
                    $node['offers']['seller']['@id'] = $orgId;
                    $node['offers']['hasMerchantReturnPolicy']['@id'] = $returnId;
                    break;
            }
        }
        unset($node);

        if ($faqs) {
            $template['@graph'][] = [
                '@type' => 'FAQPage', '@id' => $pageUrl . '#faq', 'mainEntity' => $faqs,
            ];
        }
        $templateTypes = ['Organization', 'LocalBusiness', 'WebSite', 'BreadcrumbList', 'WebPage', 'MerchantReturnPolicy', 'Product'];
        foreach ($customNodes as $customNode) {
            $type = $customNode['@type'] ?? null;
            if (!in_array($type, $templateTypes, true) && !($type === 'FAQPage' && $faqs)) {
                $template['@graph'][] = $customNode;
            }
        }
        return $template;
    }
}
