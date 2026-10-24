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
     * Für die Overrides in category/product slot_config: Schlüssel ist die Slot-ID.
     *
     * @param array<string, mixed>        $map
     * @param callable(string): bool      $isTextSlot
     *
     * @return array<string, mixed>
     */
    public function stripMap(array $map, callable $isTextSlot): array
    {
        foreach ($map as $slotId => $config) {
            if (\is_array($config) && $isTextSlot((string) $slotId)) {
                $map[$slotId] = $this->strip($config);
            }
        }

        return $map;
    }

    /**
     * @param array<string, mixed> $config
     */
    public function changes(array $config): bool
    {
        return $this->strip($config) !== $config;
    }
}
