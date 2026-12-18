<?php

declare(strict_types=1);

namespace HDNET\Calendarize\ViewHelpers;

use HDNET\Calendarize\Seo\CalendarizeTitleProvider;
use TYPO3\CMS\Core\Utility\GeneralUtility;

/**
 * TitleTagViewHelper.
 *
 * @see https://github.com/georgringer/news/blob/master/Classes/ViewHelpers/TitleTagViewHelper.php
 */
class TitleTagViewHelper extends AbstractViewHelper
{
    /**
     * Render the title function.
     *
     * @return string
     */
    public function render(): void
    {
        // Children are already HTML-escaped by Fluid, but the title provider expects raw text
        // (it is escaped again on output), so decode the entities to avoid double escaping.
        $content = trim(html_entity_decode((string)$this->renderChildren(), \ENT_QUOTES | \ENT_HTML5, 'UTF-8'));
        if (!empty($content)) {
            GeneralUtility::makeInstance(CalendarizeTitleProvider::class)->setTitle($content);
        }
    }
}
