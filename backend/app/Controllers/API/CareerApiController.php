<?php
declare(strict_types=1);

namespace App\Controllers\API;

use App\Models\Career;

final class CareerApiController
{
    /** Tags CKEditor needs: everything else is unwrapped or removed. */
    private const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's',
        'ul', 'ol', 'li',
        'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'a', 'blockquote',
    ];

    /** Dangerous tags: removed together with their content. */
    private const DROP_TAGS = [
        'script', 'style', 'iframe', 'object', 'embed', 'applet',
        'svg', 'math', 'noscript', 'template', 'textarea', 'select',
    ];

    /** GET /api/careers: list active career openings. */
    public function index(): void
    {
        $this->cors();

        $careers = array_map(
            fn(array $career): array => $this->formatCareer($career),
            Career::activeList()
        );

        json_response(['data' => $careers]);
    }

    /** GET /api/careers/{id}: get one active career opening. */
    public function show(string $id): void
    {
        $this->cors();

        if (!ctype_digit($id) || (int) $id < 1) {
            json_response(['success' => false, 'message' => 'Career not found'], 404);
        }

        $career = Career::findActive((int) $id);
        if ($career === null) {
            json_response(['success' => false, 'message' => 'Career not found'], 404);
        }

        json_response(['data' => $this->formatCareer($career)]);
    }

    /** Return the CKEditor description as safe HTML (lists and headings kept). */
    private function formatCareer(array $career): array
    {
        $career['description'] = $this->sanitizeHtml((string) ($career['description'] ?? ''));

        return $career;
    }

    /**
     * Allowlist HTML sanitizer using PHP's built-in DOM extension.
     * Keeps only ALLOWED_TAGS, removes all attributes (except safe <a href>),
     * and drops scripts, styles, iframes, comments, etc.
     */
    private function sanitizeHtml(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        // Plain text without any tags: return as is (the frontend handles it).
        if ($html === strip_tags($html)) {
            return $html;
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $loaded = $dom->loadHTML(
            '<?xml encoding="UTF-8"><div>' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $loaded ? $dom->getElementsByTagName('div')->item(0) : null;
        if (!$root instanceof \DOMElement) {
            // Fallback: plain text if the HTML could not be parsed
            return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        $this->cleanNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $dom->saveHTML($child);
        }

        return trim($output);
    }

    /** Recursively clean the children of a DOM node. */
    private function cleanNode(\DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            // Text stays as is
            if ($child instanceof \DOMText) {
                continue;
            }

            // Comments, processing instructions, etc. are removed
            if (!$child instanceof \DOMElement) {
                $parent->removeChild($child);
                continue;
            }

            $tag = strtolower($child->tagName);

            // Dangerous tags are removed with their content
            if (in_array($tag, self::DROP_TAGS, true)) {
                $parent->removeChild($child);
                continue;
            }

            // Clean the inner content first
            $this->cleanNode($child);

            // Unknown tags (div, span, font...) are unwrapped: text stays, tag goes
            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                $this->unwrap($parent, $child);
                continue;
            }

            // Read href before removing every attribute
            $href = $tag === 'a' ? trim($child->getAttribute('href')) : '';

            // Remove ALL attributes (onclick, style, class, ...)
            $names = [];
            foreach ($child->attributes as $attribute) {
                $names[] = $attribute->name;
            }
            foreach ($names as $name) {
                $child->removeAttribute($name);
            }

            // Links: keep only safe URLs
            if ($tag === 'a') {
                if (preg_match('#^(https?://|mailto:|tel:|/|\#)#i', $href) === 1) {
                    $child->setAttribute('href', $href);
                    if (preg_match('#^https?://#i', $href) === 1) {
                        $child->setAttribute('target', '_blank');
                        $child->setAttribute('rel', 'noopener noreferrer');
                    }
                } else {
                    $this->unwrap($parent, $child); // unsafe link: keep text only
                }
            }
        }
    }

    /** Replace an element with its children. */
    private function unwrap(\DOMNode $parent, \DOMElement $element): void
    {
        while ($element->firstChild) {
            $parent->insertBefore($element->firstChild, $element);
        }
        $parent->removeChild($element);
    }

    private function cors(): void
    {
        header('Access-Control-Allow-Origin: *');
        header('Access-Control-Allow-Methods: GET');
        header('Content-Type: application/json; charset=utf-8');
    }
}