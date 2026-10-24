<?php declare(strict_types=1);

namespace PlainImport\Service;

/**
 * Entfernt Gestaltungsangaben aus HTML (Farben, Schriften, Größen), lässt Tags und Inhalt sonst unverändert.
 *
 * Arbeitet bewusst ohne DOM-Parser: libxml würde Attribute (z. B. href mit {{ ... }} oder Umlauten)
 * beim Serialisieren umkodieren und je nach Version <o:p> unterschiedlich lesen.
 *
 * Entfernt werden:
 * - style-Attribute, außer text-align (die Ausrichtungs-Buttons des Editors schreiben es)
 * - class, bgcolor, color, face, size und width/height an Tabellen und Zellen
 * - Tags font, span, o:p, div (Inhalt bleibt, ein div wird zum Zeilenumbruch), style- und script-Blöcke, link, meta
 * - HTML-Kommentare (Word-Bedingungskommentare)
 */
class HtmlStyleStripper
{
    private const NEEDS_STRIPPING = '/\s(?:style|class|bgcolor|color|face|size)\s*=|<\/?(?:font|span|div|o:p|style|script|link|meta)\b|<!--/i';

    private const BLOCKED_ATTRIBUTES = ['class', 'bgcolor', 'color', 'face', 'size'];

    private const TABLE_TAGS = ['table', 'td', 'th', 'tr'];

    private const ATTRIBUTE = '/\s+([^\s=>\/"\']+)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'>]+)))?/';

    public function strip(string $html): string
    {
        if ($html === '' || preg_match(self::NEEDS_STRIPPING, $html) !== 1) {
            return $html;
        }

        // Kommentare und Blöcke mit Inhalt, der nie angezeigt werden soll
        $html = (string) preg_replace('/<!--.*?-->/s', '', $html);
        $html = (string) preg_replace('/<(style|script)\b[^>]*>.*?<\/\1\s*>/is', '', $html);

        // Tags ohne Wert für den Leser: Tag weg, Inhalt bleibt
        $html = (string) preg_replace('/<\/?(?:font|span|o:p)\b[^>]*>/i', '', $html);
        $html = (string) preg_replace('/<(?:link|meta)\b[^>]*>/i', '', $html);

        // div: öffnendes Tag weg, schließendes wird Zeilenumbruch, außer am Ende oder vor einem schließenden Tag
        $html = (string) preg_replace('/<div\b[^>]*>/i', '', $html);
        $html = (string) preg_replace('/<\/div\s*>(?=\s*(?:<\/|$))/i', '', $html);
        $html = (string) preg_replace('/<\/div\s*>/i', '<br>', $html);

        // Attribute der übrigen Tags bereinigen
        return (string) preg_replace_callback(
            '/<([a-zA-Z][\w:-]*)((?:\s+[^\s=>\/"\']+(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s"\'>]+))?)+)(\s*\/?)>/',
            fn (array $m): string => '<' . $m[1] . $this->cleanAttributes(strtolower($m[1]), $m[2]) . $m[3] . '>',
            $html
        );
    }

    private function cleanAttributes(string $tag, string $attributes): string
    {
        return (string) preg_replace_callback(
            self::ATTRIBUTE,
            function (array $m) use ($tag): string {
                $name = strtolower($m[1]);

                if (\in_array($name, self::BLOCKED_ATTRIBUTES, true)) {
                    return '';
                }
                if (\in_array($tag, self::TABLE_TAGS, true) && \in_array($name, ['width', 'height'], true)) {
                    return '';
                }
                if ($name === 'style') {
                    $value = $m[2] !== '' ? $m[2] : ($m[3] ?? $m[4] ?? '');
                    $kept = $this->keepTextAlign($value);

                    return $kept === '' ? '' : ' style="' . $kept . '"';
                }

                return $m[0];
            },
            $attributes
        );
    }

    private function keepTextAlign(string $style): string
    {
        foreach (explode(';', $style) as $declaration) {
            if (preg_match('/^\s*text-align\s*:\s*(left|right|center|justify)\s*$/i', $declaration, $match) === 1) {
                return 'text-align:' . strtolower($match[1]);
            }
        }

        return '';
    }
}
