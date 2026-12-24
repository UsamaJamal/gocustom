<?php

namespace App\Support;

class FaqSchema
{
    private static function extract($value, array &$faqs, $context = 'https://schema.org')
    {
        if (!is_array($value)) return $value;
        $context = $value['@context'] ?? $context;
        $type = $value['@type'] ?? null;
        if ($type === 'FAQPage' || (is_array($type) && in_array('FAQPage', $type, true))) {
            $value['@context'] = $context;
            $faqs[] = $value;
            return null;
        }
        if (isset($value['@graph']) && is_array($value['@graph'])) {
            $value['@graph'] = self::extract($value['@graph'], $faqs, $context);
            return empty($value['@graph']) ? null : $value;
        }
        if (array_is_list($value)) {
            $items = [];
            foreach ($value as $item) {
                $item = self::extract($item, $faqs, $context);
                if ($item !== null) $items[] = $item;
            }
            return $items ?: null;
        }
        return $value;
    }

    private static function script($data): string
    {
        return '<script type="application/ld+json">' . "\n" . json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) . "\n</script>";
    }

    public static function separate(string $html, array $fallbackQuestions, string $pageUrl, bool $preferPageFaqs = false): string
    {
        $faqs = [];
        $html = preg_replace_callback('~<script\b(?=[^>]*\btype\s*=\s*["\']application/ld\+json["\'])[^>]*>(.*?)</script\s*>~is', function ($match) use (&$faqs) {
            $decoded = json_decode($match[1], true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) return $match[0];
            $before = count($faqs);
            $remaining = self::extract($decoded, $faqs);
            if (count($faqs) === $before) return $match[0];
            return $remaining === null ? '' : self::script($remaining);
        }, $html);

        if ($preferPageFaqs) {
            $faqs = [];
        }
        if (!$faqs && $fallbackQuestions) {
            $faqs[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', '@id' => $pageUrl . '#faq', 'mainEntity' => $fallbackQuestions];
        }
        $unique = [];
        foreach ($faqs as $faq) $unique[json_encode($faq)] = $faq;
        foreach ($unique as $faq) $html .= "\n" . self::script($faq);
        return $html;
    }
}
