<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace SprykerTest\Zed\Cms\Communication\Controller;

use Codeception\Example;
use SprykerTest\Zed\Cms\CmsCommunicationTester;
use SprykerTest\Zed\Cms\PageObject\CmsRedirectListPage;

/**
 * Auto-generated group annotations
 *
 * @group SprykerTest
 * @group Zed
 * @group Cms
 * @group Communication
 * @group Controller
 * @group CmsRedirectListCest
 * Add your own group annotations below this line
 */
class CmsRedirectListCest
{
    /**
     * @uses \Spryker\Zed\Cms\Communication\Controller\RedirectController::tableAction()
     *
     * @var string
     */
    protected const URL_REDIRECT_TABLE = '/cms/redirect/table';

    /**
     * @var string
     */
    protected const COLUMN_SEARCH_ENABLED_MARKUP = '"searchable": true';

    /**
     * @var string
     */
    protected const DATABASE_COLUMN_CLASS_MARKUP = 'column-spy_';

    /**
     * @var string
     */
    protected const SEARCH_TERM = 'redirect';

    public function breadcrumbIsVisible(CmsCommunicationTester $i): void
    {
        $i->amOnPage(CmsRedirectListPage::URL);
        $i->seeBreadcrumbNavigation('Content / Redirects');
    }

    public function redirectTableUsesGlobalSearchInsteadOfColumnSearch(CmsCommunicationTester $i): void
    {
        $i->amOnPage(CmsRedirectListPage::URL);
        $i->seeResponseCodeIs(200);
        $i->dontSeeInSource(static::COLUMN_SEARCH_ENABLED_MARKUP);
    }

    public function redirectTableDoesNotExposeDatabaseColumnNames(CmsCommunicationTester $i): void
    {
        $i->amOnPage(CmsRedirectListPage::URL);
        $i->seeResponseCodeIs(200);
        $i->dontSeeInSource(static::DATABASE_COLUMN_CLASS_MARKUP);
    }

    public function redirectTableGlobalSearchIsExecutable(CmsCommunicationTester $i): void
    {
        $i->listDataTable(static::URL_REDIRECT_TABLE, ['search' => ['value' => static::SEARCH_TERM]]);
        $i->seeDataTable();
    }

    /**
     * @example { "column": 0 }
     * @example { "column": 1 }
     */
    public function redirectTableSortingIsExecutable(CmsCommunicationTester $i, Example $example): void
    {
        $i->listDataTable(static::URL_REDIRECT_TABLE, ['order' => [['column' => $example['column'], 'dir' => 'desc']]]);
        $i->seeDataTable();
    }
}
