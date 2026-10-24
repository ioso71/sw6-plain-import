<?php declare(strict_types=1);

namespace PlainImport\Service;

/**
 * Entfernt Stilangaben aus dem HTML-Inhalt (Schlüssel "content") der Konfiguration eines CMS-Textelements.
 * Alle anderen Schlüssel bleiben unverändert.
 */
class CmsSlotConfigStyleStripper
{
    public function __construct(private readonly HtmlStyleStripper $stripper)
    {
    }

    /**
     * @param array<string, mixed> $config
     *
     * @return array<string, mixed>
     */
    public function strip(array $config): array
    {
        $value = $config['content']['value'] ?? null;
        if (!\is_string($value)) {
            return $config;
        }

        $config['content']['value'] = $this->stripper->strip($value);

        return $config;
    }

    /**
     * @param array<string, mixed> $config
     */
    public function changes(array $config): bool
    {
        return $this->strip($config) !== $config;
    }
}
