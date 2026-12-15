<?php

declare(strict_types=1);

namespace HDNET\Calendarize\EventListener;

use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Extbase\Event\Configuration\BeforeFlexFormConfigurationOverrideEvent;

/**
 * Extbase no longer takes persistence configuration from FlexForms.
 *
 * @see https://docs.typo3.org/c/typo3/cms-core/main/en-us/Changelog/13.4.x/Important-111614-ExtbaseIgnoresTemplatePathsAndPersistenceInFlexForms.html
 *
 * The calendarize FlexForm (Configuration/FlexForms/Calendar.xml) contains the fields
 * "persistence.storagePid" and "persistence.recursive". This listener restores exactly
 * these two values for calendarize plugins, so the startingpoint selected by editors
 * is respected again.
 */
#[AsEventListener(identifier: 'calendarizeRestorePersistenceFromFlexForm')]
class RestorePersistenceFromFlexFormEventListener
{
    protected const EXTENSION_NAME = 'Calendarize';

    protected const PERSISTENCE_KEYS = ['storagePid', 'recursive'];

    public function __invoke(BeforeFlexFormConfigurationOverrideEvent $event): void
    {
        if (($event->getFrameworkConfiguration()['extensionName'] ?? '') !== self::EXTENSION_NAME) {
            return;
        }

        $originalPersistence = $event->getOriginalFlexFormConfiguration()['persistence'] ?? null;
        if (!\is_array($originalPersistence)) {
            return;
        }

        $flexFormConfiguration = $event->getFlexFormConfiguration();
        foreach (self::PERSISTENCE_KEYS as $key) {
            if (\array_key_exists($key, $originalPersistence)) {
                $flexFormConfiguration['persistence'][$key] = $originalPersistence[$key];
            }
        }

        $event->setFlexFormConfiguration($flexFormConfiguration);
    }
}
