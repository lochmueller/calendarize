<?php

declare(strict_types=1);

namespace HDNET\Calendarize\Tests\Unit\Controller;

use HDNET\Calendarize\Controller\AbstractController;
use HDNET\Calendarize\Tests\Unit\AbstractUnitTestCase;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Cache\CacheDataCollector;
use TYPO3\CMS\Core\Cache\CacheTag;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Extbase\Mvc\ExtbaseRequestParameters;
use TYPO3\CMS\Extbase\Mvc\Request;

final class AbstractControllerTest extends AbstractUnitTestCase
{
    #[Test]
    public function cacheTagsAreAddedToTheCacheDataCollector(): void
    {
        $cacheDataCollector = new CacheDataCollector();
        $request = (new ServerRequest('https://example.com/'))
            ->withAttribute('extbase', new ExtbaseRequestParameters())
            ->withAttribute('frontend.cache.collector', $cacheDataCollector);
        $subject = new class extends AbstractController {
            /**
             * @param string[] $tags
             */
            public function addCacheTagsFor(Request $request, array $tags): void
            {
                $this->request = $request;
                $this->addCacheTags($tags);
            }
        };

        $subject->addCacheTagsFor(new Request($request), ['calendarize', 'calendarize_list']);

        self::assertSame(
            ['calendarize', 'calendarize_list'],
            array_map(static fn(CacheTag $cacheTag): string => $cacheTag->name, $cacheDataCollector->getCacheTags()),
        );
    }

    #[Test]
    public function cacheTagsAreIgnoredWithoutCacheDataCollector(): void
    {
        $request = (new ServerRequest('https://example.com/'))
            ->withAttribute('extbase', new ExtbaseRequestParameters());
        $subject = new class extends AbstractController {
            /**
             * @param string[] $tags
             */
            public function addCacheTagsFor(Request $request, array $tags): void
            {
                $this->request = $request;
                $this->addCacheTags($tags);
            }
        };

        $this->expectNotToPerformAssertions();

        $subject->addCacheTagsFor(new Request($request), ['calendarize']);
    }
}
