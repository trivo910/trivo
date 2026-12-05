<?php

namespace App\Services\Content;

use DOMDocument;
use DOMElement;
use DOMXPath;

class PaidSearchPageLayout
{
    /** Apply presentation to sanitized, database-owned page content. */
    public function render(string $html): string
    {
        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML('<?xml encoding="UTF-8"><html><body>'.$html.'</body></html>');
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $body = $document->getElementsByTagName('body')->item(0);
        $nodes = array_values(array_filter(iterator_to_array($body->childNodes), fn ($node) => $node instanceof DOMElement));
        $output = $document->createElement('div');
        $output->setAttribute('class', 'paid-search-content');
        $output->setAttribute('id', 'paid-search-services');
        $rows = [];
        $section = null;
        $mode = 'rows';
        $cards = null;
        $card = null;
        foreach ($nodes as $node) {
            $tag = strtolower($node->tagName);
            $text = strtolower(trim($node->textContent));
            if ($tag === 'h1' || $tag === 'br') {
                continue;
            }
            if ($tag === 'h6' && $text === 'what you get') {
                $mode = 'hidden';
                $section = $document->createElement('div');
                $section->setAttribute('hidden', '');
                $output->appendChild($section);
            } elseif ($tag === 'h6' && str_contains($text, 'power of paid search')) {
                $mode = 'results';
                $section = $document->createElement('section');
                $section->setAttribute('class', 'paid-search-results');
                $output->appendChild($section);
                $cards = $document->createElement('div');
                $cards->setAttribute('class', 'paid-search-result-cards');
            } elseif ($tag === 'h6' && $text === 'faq') {
                $mode = 'hidden';
                $section = $document->createElement('div');
                $section->setAttribute('hidden', '');
                $output->appendChild($section);
            } elseif ($tag === 'h3' && str_contains($text, 'clients we work with')) {
                $mode = 'clients';
                $section = $document->createElement('section');
                $section->setAttribute('class', 'paid-search-clients');
                $output->appendChild($section);
            }
            if ($mode === 'rows') {
                if ($tag === 'h4') {
                    $section = $document->createElement('section');
                    $heading = strtolower(trim(preg_replace('/\s+/', ' ', $node->textContent)));
                    $variant = match (true) {
                        str_contains($heading, 'benefits of paid search') => 'benefits',
                        str_contains($heading, 'best practices') => 'practices',
                        str_contains($heading, 'paid advertising platforms') => 'platforms',
                        str_contains($heading, 'proven paid search strategy') => 'strategy',
                        str_contains($heading, 'why invest in paid search') => 'investment',
                        default => null,
                    };
                    $sectionClass = count($rows) === 0 ? 'paid-search-intro' : 'paid-search-row';
                    if ($variant) {
                        $sectionClass .= ' paid-search-row--'.$variant;
                    }
                    $section->setAttribute('class', $sectionClass);
                    $rows[] = $section;
                    $output->appendChild($section);
                }
                ($section ?? $output)->appendChild($node);
            } elseif ($mode === 'results') {
                if ($tag === 'h5') {
                    $card = $document->createElement('article');
                    $card->setAttribute('class', 'paid-search-result-card');
                    $cards->appendChild($card);
                    $section->appendChild($cards);
                }
                ($card ?? $section)->appendChild($node);
            } else {
                $section->appendChild($node);
            }
        }
        // The import places the next row's left-hand image after the prior row's image.
        foreach ($rows as $index => $row) {
            $images = array_values(array_filter(iterator_to_array($row->childNodes), fn ($node) => $node instanceof DOMElement && $node->tagName === 'img'));
            if (count($images) > 1 && isset($rows[$index + 1])) {
                $next = $rows[$index + 1];
                $next->insertBefore(end($images), $next->firstChild);
                $next->setAttribute('class', trim($next->getAttribute('class').' paid-search-row--reverse'));
            }
            $copy = $document->createElement('div');
            $copy->setAttribute('class', 'paid-search-copy');
            foreach (iterator_to_array($row->childNodes) as $child) {
                if ($child instanceof DOMElement && $child->tagName !== 'img' && ! ($index === 0 && $child->tagName === 'ul')) {
                    $copy->appendChild($child);
                }
            }
            $row->insertBefore($copy, $row->firstChild);
        }

        // The platform cards carry their own icons; omit the unrelated illustration.
        foreach ($rows as $row) {
            if (! str_contains(' '.$row->getAttribute('class').' ', ' paid-search-row--platforms ')) {
                continue;
            }
            foreach (iterator_to_array($row->childNodes) as $child) {
                if ($child instanceof DOMElement && strtolower($child->tagName) === 'img') {
                    $row->removeChild($child);
                }
            }
        }

        // The imported lists use line breaks; make them real lists for the
        // compact layouts while preserving the original text and emphasis.
        $xpath = new DOMXPath($document);
        // Present the imported process labels and their descriptions separately.
        foreach ($xpath->query('./section[contains(concat(" ", normalize-space(@class), " "), " paid-search-intro ")]/ul/li', $output) ?: [] as $step) {
            if ($step->getElementsByTagName('*')->length) {
                continue;
            }
            $parts = preg_split('/\s+[–—]\s+/u', trim($step->textContent), 2);
            if (count($parts) !== 2) {
                continue;
            }
            while ($step->firstChild) {
                $step->removeChild($step->firstChild);
            }
            foreach (['strong' => $parts[0], 'span' => $parts[1]] as $tag => $text) {
                $element = $document->createElement($tag);
                $element->setAttribute('class', $tag === 'strong' ? 'paid-search-step-title' : 'paid-search-step-description');
                $element->appendChild($document->createTextNode($text));
                $step->appendChild($element);
            }
        }
        foreach (['strategy' => 'ol', 'benefits' => 'ul', 'practices' => 'ul'] as $variant => $listTag) {
            $paragraphs = $xpath->query('.//section[contains(concat(" ", normalize-space(@class), " "), " paid-search-row--'.$variant.' ")]//div[contains(concat(" ", normalize-space(@class), " "), " paid-search-copy ")]/p[br]', $output);
            foreach (iterator_to_array($paragraphs ?: []) as $paragraph) {
                $list = $document->createElement($listTag);
                $item = $document->createElement('li');
                foreach (iterator_to_array($paragraph->childNodes) as $child) {
                    if ($child instanceof DOMElement && strtolower($child->tagName) === 'br') {
                        if (trim($item->textContent) !== '') {
                            $list->appendChild($item);
                        }
                        $item = $document->createElement('li');
                    } else {
                        $item->appendChild($child);
                    }
                }
                if (trim($item->textContent) !== '') {
                    $list->appendChild($item);
                }
                if ($list->hasChildNodes()) {
                    if ($variant === 'strategy') {
                        foreach ($list->childNodes as $listItem) {
                            if ($listItem->firstChild && $listItem->firstChild->nodeType === XML_TEXT_NODE) {
                                $listItem->firstChild->nodeValue = preg_replace('/^\s*\d+[.)]\s*/u', '', $listItem->firstChild->nodeValue);
                            }
                        }
                    }
                    $paragraph->parentNode->replaceChild($list, $paragraph);
                }
            }
        }

        // Imported copy can already contain checkmarks; the list styling supplies them.
        foreach (['benefits', 'practices'] as $variant) {
            $items = $xpath->query('.//section[contains(concat(" ", normalize-space(@class), " "), " paid-search-row--'.$variant.' ")]//li', $output);
            foreach ($items ?: [] as $item) {
                foreach ($xpath->query('.//text()', $item) ?: [] as $textNode) {
                    if (trim($textNode->nodeValue) === '') {
                        continue;
                    }
                    $textNode->nodeValue = preg_replace('/^\s*[✅✔✓☑]\x{FE0F}?\s*/u', '', $textNode->nodeValue);
                    break;
                }
            }
        }

        $anchor = $xpath->query('./div[@hidden] | ./section[contains(concat(" ", normalize-space(@class), " "), " paid-search-results ")] | ./section[contains(concat(" ", normalize-space(@class), " "), " paid-search-clients ")]', $output)->item(0);
        foreach (['investment', 'strategy', 'platforms', 'benefits', 'practices'] as $variant) {
            $row = $xpath->query('./section[contains(concat(" ", normalize-space(@class), " "), " paid-search-row--'.$variant.' ")]', $output)->item(0);
            if ($row instanceof DOMElement) {
                $output->insertBefore($row, $anchor);
            }
        }
        foreach ((new DOMXPath($document))->query('.//a[not(@href)]', $output) ?: [] as $link) {
            $link->setAttribute('href', url('/free-audit'));
        }

        return $document->saveHTML($output);
    }
}
