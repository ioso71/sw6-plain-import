<?php declare(strict_types=1);

namespace PlainImport\Service;

/**
 * Entfernt Gestaltungsangaben aus HTML (Farben, Schriften, Größen), lässt Tags und Inhalt sonst unverändert.
 *
 * Entfernt werden: style-Attribute, class-Werte mit "mso" (Word), font-Tags, o:p-Tags, Kommentare
 * (Word-Bedingungskommentare). div und span ohne Attribute werden entpackt (Inhalt bleibt).
 */
class HtmlStyleStripper
{
    private const NEEDS_STRIPPING = '/\sstyle\s*=|<\/?font\b|\sclass\s*=\s*["\'][^"\']*mso|<o:p\b|<!--|<\/?(?:div|span)\b/i';

    public function strip(string $html): string
    {
        if ($html === '' || preg_match(self::NEEDS_STRIPPING, $html) !== 1) {
            return $html;
        }

        $previous = libxml_use_internal_errors(true);
        $document = new \DOMDocument();
        $document->loadHTML(
            '<?xml encoding="UTF-8"><body>' . $html . '</body>',
            \LIBXML_HTML_NOIMPLIED | \LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $body = $document->getElementsByTagName('body')->item(0);
        if (!$body instanceof \DOMElement) {
            return $html;
        }

        $this->cleanChildren($body);

        $result = '';
        foreach ($body->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }

        return $result;
    }

    private function cleanChildren(\DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if ($child instanceof \DOMComment) {
                $parent->removeChild($child);

                continue;
            }

            if (!$child instanceof \DOMElement) {
                continue;
            }

            $tag = strtolower($child->tagName);

            if ($tag === 'o:p') {
                $parent->removeChild($child);

                continue;
            }

            $this->cleanChildren($child);
            $this->cleanAttributes($child);

            $unwrap = $tag === 'font'
                || (\in_array($tag, ['div', 'span'], true) && !$child->hasAttributes());

            if ($unwrap) {
                while ($child->firstChild !== null) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
            }
        }
    }

    private function cleanAttributes(\DOMElement $element): void
    {
        $element->removeAttribute('style');

        if (stripos($element->getAttribute('class'), 'mso') !== false) {
            $element->removeAttribute('class');
        }
    }
}
