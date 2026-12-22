<?php

namespace Tests\Feature;

use App\Support\FaqSchema;
use Tests\TestCase;

class FaqSchemaTest extends TestCase
{
    private function scripts(string $html): array
    {
        preg_match_all('~<script\b[^>]*type="application/ld\+json"[^>]*>(.*?)</script>~is', $html, $matches);
        return array_map(fn ($json) => json_decode($json, true, 512, JSON_THROW_ON_ERROR), $matches[1]);
    }

    public function test_graph_faq_is_moved_to_own_script_without_changing_other_nodes(): void
    {
        $payload = ['@context' => 'https://schema.org', '@graph' => [
            ['@type' => 'Product', 'name' => 'Boxes'],
            ['@type' => 'FAQPage', '@id' => 'https://example.com/#faq', 'mainEntity' => [['@type' => 'Question', 'name' => 'Question']]],
        ]];
        $scripts = $this->scripts(FaqSchema::separate('<script type="application/ld+json">' . json_encode($payload) . '</script>', [], 'https://example.com/'));
        $this->assertCount(2, $scripts);
        $this->assertSame([['@type' => 'Product', 'name' => 'Boxes']], $scripts[0]['@graph']);
        $this->assertSame('FAQPage', $scripts[1]['@type']);
        $this->assertSame('https://schema.org', $scripts[1]['@context']);
        $this->assertSame('Question', $scripts[1]['mainEntity'][0]['name']);
    }

    public function test_custom_schema_faq_is_not_duplicated_and_other_scripts_are_preserved(): void
    {
        $faq = ['@type' => 'FAQPage', 'mainEntity' => [['@type' => 'Question', 'name' => 'Existing']]];
        $html = '<script type="application/ld+json">' . json_encode($faq) . '</script><script>window.test = true;</script>';
        $result = FaqSchema::separate($html, [['name' => 'Fallback']], 'https://example.com/');
        $this->assertStringContainsString('<script>window.test = true;</script>', $result);
        $scripts = $this->scripts($result);
        $this->assertCount(1, $scripts);
        $this->assertSame('Existing', $scripts[0]['mainEntity'][0]['name']);
    }

    public function test_visible_questions_are_added_when_custom_schema_has_no_faq(): void
    {
        $html = '<script type="application/ld+json">{"@type":"WebPage"}</script>';
        $scripts = $this->scripts(FaqSchema::separate($html, [['@type' => 'Question', 'name' => 'Visible']], 'https://example.com/'));
        $this->assertCount(2, $scripts);
        $this->assertSame('WebPage', $scripts[0]['@type']);
        $this->assertSame('Visible', $scripts[1]['mainEntity'][0]['name']);
    }

    public function test_no_faq_script_when_there_are_no_questions(): void
    {
        $html = '<script type="application/ld+json">{"@type":"WebPage"}</script>';
        $this->assertCount(1, $this->scripts(FaqSchema::separate($html, [], 'https://example.com/')));
    }
}
