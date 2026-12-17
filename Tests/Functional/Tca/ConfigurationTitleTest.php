<?php

declare(strict_types=1);

namespace HDNET\Calendarize\Tests\Functional\Tca;

use HDNET\Calendarize\Service\TcaService;
use HDNET\Calendarize\Tests\Functional\AbstractFunctionalTestCase;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Utility\GeneralUtility;

final class ConfigurationTitleTest extends AbstractFunctionalTestCase
{
    private string $originalTimezone;

    protected function setUp(): void
    {
        parent::setUp();

        // A timezone with an offset to UTC, otherwise a shifted time is not visible.
        $this->originalTimezone = date_default_timezone_get();
        date_default_timezone_set('Europe/Berlin');
    }

    protected function tearDown(): void
    {
        date_default_timezone_set($this->originalTimezone);

        parent::tearDown();
    }

    #[Test]
    public function timeOfFormEngineRowIsRenderedInLocalTime(): void
    {
        // Since TYPO3 14 FormEngine hands over "datetime" fields as \DateTimeImmutable
        // in local time, the "time" format normalized to 1970-01-01.
        $params = [
            'row' => $this->getConfigurationRow(
                new \DateTimeImmutable('2027-02-11T00:00:00'),
                new \DateTimeImmutable('1970-01-01T18:00:00'),
                new \DateTimeImmutable('1970-01-01T19:30:00'),
            ),
            'title' => '',
            'calculateImpact' => false,
        ];

        GeneralUtility::makeInstance(TcaService::class)->configurationTitle($params);

        self::assertStringContainsString('18:00 - 19:30', $params['title']);
    }

    #[Test]
    public function timeOfDatabaseRowIsRendered(): void
    {
        // The event label and TYPO3 13 FormEngine pass the seconds since midnight.
        $params = [
            'row' => $this->getConfigurationRow('2027-02-11', 64800, 70200),
            'title' => '',
            'calculateImpact' => false,
        ];

        GeneralUtility::makeInstance(TcaService::class)->configurationTitle($params);

        self::assertStringContainsString('18:00 - 19:30', $params['title']);
    }

    /**
     * @return array<string, mixed>
     */
    private function getConfigurationRow(
        \DateTimeImmutable|string $startDate,
        \DateTimeImmutable|int $startTime,
        \DateTimeImmutable|int $endTime,
    ): array {
        return [
            'uid' => 'NEW1',
            'type' => 'time',
            'handling' => 'include',
            'start_date' => $startDate,
            'end_date' => null,
            'all_day' => 0,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'open_end_time' => 0,
            'frequency' => '',
            'groups' => '',
        ];
    }
}
