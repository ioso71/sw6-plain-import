<?php declare(strict_types=1);

namespace PlainImport\Subscriber;

use Doctrine\DBAL\Connection;
use PlainImport\Service\CmsSlotConfigStyleStripper;
use PlainImport\Service\HtmlStyleStripper;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityWrittenEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Entfernt Stilangaben (Farben, Schriften, Größen) aus Texten direkt nach dem Speichern:
 * - Texte von CMS-Elementen (cms_slot_translation.config, nur Elementtyp "text")
 * - Produkt- und Kategoriebeschreibungen (description)
 * - Text-Overrides in Layouts von Produkten und Kategorien (slot_config)
 *
 * Der Shopware-Kern lässt style, font und class bei Beschreibungen durch, und SmediaHtmlSanitizerConfig
 * schaltet die Bereinigung von CMS-Texten ab. Das Plugin schreibt die Werte per DBAL (Prepared Statements)
 * zurück, ohne weitere DAL-Events auszulösen.
 */
class StripStylesOnWriteSubscriber implements EventSubscriberInterface
{
    private const LIVE_VERSION = '0fa91ce3e96a4bc2be4bd9ce752c3425';

    /**
     * Tabelle => [Schlüsselspalte => Eigenschaft im Event, ...], Spalten mit Art (slot, html, map)
     */
    private const TARGETS = [
        'cms_slot_translation' => [
            'keys' => ['cms_slot_id' => 'cmsSlotId', 'cms_slot_version_id' => 'cmsSlotVersionId', 'language_id' => 'languageId'],
            'columns' => ['config' => 'slot'],
        ],
        'product_translation' => [
            'keys' => ['product_id' => 'productId', 'product_version_id' => 'productVersionId', 'language_id' => 'languageId'],
            'columns' => ['description' => 'html', 'slot_config' => 'map'],
        ],
        'category_translation' => [
            'keys' => ['category_id' => 'categoryId', 'category_version_id' => 'categoryVersionId', 'language_id' => 'languageId'],
            'columns' => ['description' => 'html', 'slot_config' => 'map'],
        ],
    ];

    /** @var array<string, bool> */
    private array $textSlotCache = [];

    public function __construct(
        private readonly Connection $connection,
        private readonly CmsSlotConfigStyleStripper $slotStripper,
        private readonly HtmlStyleStripper $htmlStripper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return [
            'cms_slot_translation.written' => 'onWritten',
            'product_translation.written' => 'onWritten',
            'category_translation.written' => 'onWritten',
        ];
    }

    public function onWritten(EntityWrittenEvent $event): void
    {
        $table = $event->getEntityName();
        $target = self::TARGETS[$table] ?? null;
        if ($target === null) {
            return;
        }

        foreach ($event->getWriteResults() as $result) {
            $primaryKey = $result->getPrimaryKey();
            if (!\is_array($primaryKey)) {
                continue;
            }

            // Die Live-Version steht nicht im Primärschlüssel des Events, sie gilt aus dem Kontext
            $where = [];
            $valid = true;
            foreach ($target['keys'] as $column => $property) {
                $value = $primaryKey[$property] ?? (str_ends_with($property, 'VersionId') ? $event->getContext()->getVersionId() : null);
                if (!\is_string($value) || !preg_match('/^[0-9a-f]{32}$/i', $value)) {
                    $valid = false;
                    break;
                }
                $where[$column] = (string) hex2bin($value);
            }
            if (!$valid) {
                continue;
            }

            foreach ($target['columns'] as $column => $kind) {
                $this->processColumn($table, $column, $kind, $where);
            }
        }
    }

    /**
     * @param array<string, string> $where Schlüsselspalte => binärer Wert
     */
    private function processColumn(string $table, string $column, string $kind, array $where): void
    {
        $conditions = [];
        $params = [];
        foreach ($where as $keyColumn => $binary) {
            $conditions[] = "`{$keyColumn}` = :{$keyColumn}";
            $params[$keyColumn] = $binary;
        }
        $condition = implode(' AND ', $conditions);

        $current = $this->connection->fetchOne("SELECT `{$column}` FROM `{$table}` WHERE {$condition}", $params);
        if (!\is_string($current) || $current === '') {
            return;
        }

        $new = $this->clean($kind, $current, $where);
        if ($new === null || $new === $current) {
            return;
        }

        $this->connection->executeStatement(
            "UPDATE `{$table}` SET `{$column}` = :value WHERE {$condition}",
            $params + ['value' => $new]
        );
    }

    /**
     * @param array<string, string> $where
     */
    private function clean(string $kind, string $value, array $where): ?string
    {
        if ($kind === 'html') {
            return $this->htmlStripper->strip($value);
        }

        try {
            $data = json_decode($value, true, 512, \JSON_THROW_ON_ERROR);
            if (!\is_array($data)) {
                return null;
            }

            if ($kind === 'slot') {
                // nur CMS-Textelemente, nicht html oder andere Typen mit einem content-Wert
                $slotId = $where['cms_slot_id'] ?? '';
                if (!$this->isTextSlot($slotId, $where['cms_slot_version_id'] ?? '')) {
                    return null;
                }
                $data = $this->slotStripper->strip($data);
            } else {
                $data = $this->slotStripper->stripMap(
                    $data,
                    fn (string $slotHexId): bool => preg_match('/^[0-9a-f]{32}$/i', $slotHexId) === 1
                        && $this->isTextSlot((string) hex2bin($slotHexId), (string) hex2bin(self::LIVE_VERSION))
                );
            }

            return json_encode($data, \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES);
        } catch (\JsonException) {
            return null;
        }
    }

    private function isTextSlot(string $slotId, string $versionId): bool
    {
        $key = bin2hex($slotId) . bin2hex($versionId);
        if (!isset($this->textSlotCache[$key])) {
            $type = $this->connection->fetchOne(
                'SELECT `type` FROM `cms_slot` WHERE `id` = :id AND `version_id` = :version',
                ['id' => $slotId, 'version' => $versionId]
            );
            $this->textSlotCache[$key] = $type === 'text';
        }

        return $this->textSlotCache[$key];
    }
}
