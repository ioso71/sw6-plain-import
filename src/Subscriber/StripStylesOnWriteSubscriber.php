<?php declare(strict_types=1);

namespace PlainImport\Subscriber;

use Doctrine\DBAL\Connection;
use PlainImport\Service\CmsSlotConfigStyleStripper;
use Shopware\Core\Defaults;
use Shopware\Core\Framework\DataAbstractionLayer\Event\EntityWrittenEvent;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

/**
 * Entfernt Stilangaben aus Texten von CMS-Elementen (Erlebniswelten) direkt nach dem Speichern.
 * Produkt- und Kategorietexte bereinigt der Shopware-Kern selbst, CMS-Elemente nicht
 * (SmediaHtmlSanitizerConfig schaltet die Bereinigung dort ab).
 */
class StripStylesOnWriteSubscriber implements EventSubscriberInterface
{
    public function __construct(
        private readonly Connection $connection,
        private readonly CmsSlotConfigStyleStripper $stripper,
    ) {
    }

    public static function getSubscribedEvents(): array
    {
        return ['cms_slot_translation.written' => 'onWritten'];
    }

    public function onWritten(EntityWrittenEvent $event): void
    {
        foreach ($event->getWriteResults() as $result) {
            $key = $result->getPrimaryKey();
            if (!\is_array($key) || !isset($key['cmsSlotId'], $key['languageId'])) {
                continue;
            }

            $ids = [
                'slot' => hex2bin((string) $key['cmsSlotId']),
                // Die Live-Version steht nicht im Primärschlüssel des Events
                'version' => hex2bin((string) ($key['cmsSlotVersionId'] ?? Defaults::LIVE_VERSION)),
                'language' => hex2bin((string) $key['languageId']),
            ];

            $json = $this->connection->fetchOne(
                'SELECT `config` FROM `cms_slot_translation`
                 WHERE `cms_slot_id` = :slot AND `cms_slot_version_id` = :version AND `language_id` = :language',
                $ids
            );
            if (!\is_string($json) || $json === '') {
                continue;
            }

            $config = json_decode($json, true);
            if (!\is_array($config) || !$this->stripper->changes($config)) {
                continue;
            }

            $this->connection->executeStatement(
                'UPDATE `cms_slot_translation` SET `config` = :config
                 WHERE `cms_slot_id` = :slot AND `cms_slot_version_id` = :version AND `language_id` = :language',
                $ids + ['config' => json_encode($this->stripper->strip($config), \JSON_THROW_ON_ERROR | \JSON_UNESCAPED_UNICODE | \JSON_UNESCAPED_SLASHES)]
            );
        }
    }
}
