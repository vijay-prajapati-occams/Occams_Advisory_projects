<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Allow-list sanitiser for CMS rich text. Everything that is not an explicitly allowed
 * formatting element is unwrapped or dropped, so stored content can never carry scripts,
 * event handlers, styles, iframes or other executable markup.
 */
final class HtmlSanitizer
{
    private const array ALLOWED = [
        'p' => [], 'br' => [], 'strong' => [], 'b' => [], 'em' => [], 'i' => [], 'u' => [], 's' => [],
        'h2' => [], 'h3' => [], 'h4' => [], 'ul' => [], 'ol' => [], 'li' => [], 'blockquote' => [], 'hr' => [],
        'a' => ['href', 'target', 'rel'],
    ];

    /** Removed together with their contents. */
    private const array DROP_WITH_CONTENT = ['script', 'style', 'iframe', 'object', 'embed', 'noscript', 'template', 'svg', 'math', 'form', 'head', 'title', 'meta', 'link'];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);

        if ($html === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML(
            '<?xml encoding="UTF-8"><div id="__root">'.$html.'</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD | LIBXML_NONET,
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $root = $document->getElementById('__root');

        if (! $root) {
            return e(strip_tags($html));
        }

        self::walk($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $document->saveHTML($child);
        }

        return trim($output);
    }

    private static function walk(DOMNode $node): void
    {
        // Iterate over a static copy: the live NodeList changes while we mutate the tree.
        foreach (iterator_to_array($node->childNodes) as $child) {
            if ($child->nodeType === XML_TEXT_NODE) {
                continue;
            }

            if (! $child instanceof DOMElement) {
                $node->removeChild($child); // comments, processing instructions, CDATA…

                continue;
            }

            $tag = strtolower($child->tagName);

            if (in_array($tag, self::DROP_WITH_CONTENT, true)) {
                $node->removeChild($child);

                continue;
            }

            self::walk($child);

            if (! array_key_exists($tag, self::ALLOWED)) {
                // Unwrap: keep the (already sanitised) children, drop the element itself.
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);

                continue;
            }

            foreach (iterator_to_array($child->attributes) as $attribute) {
                if (! in_array(strtolower($attribute->name), self::ALLOWED[$tag], true)) {
                    $child->removeAttribute($attribute->name);
                }
            }

            if ($tag === 'a') {
                self::hardenLink($child);
            }
        }
    }

    private static function hardenLink(DOMElement $link): void
    {
        $href = trim($link->getAttribute('href'));

        // Only http(s), mailto, tel and site-relative links survive (blocks javascript:, data:, vbscript: …).
        if (! preg_match('#^(https?://|mailto:|tel:|/(?!/)|\#)#i', $href)) {
            $link->removeAttribute('href');
            $link->removeAttribute('target');

            return;
        }

        if ($link->getAttribute('target') === '_blank') {
            $link->setAttribute('rel', 'noopener noreferrer');
        } else {
            $link->removeAttribute('target');
            $link->removeAttribute('rel');
        }
    }
}
