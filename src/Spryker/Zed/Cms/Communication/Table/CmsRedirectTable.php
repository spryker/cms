<?php

/**
 * Copyright © 2016-present Spryker Systems GmbH. All rights reserved.
 * Use of this software requires acceptance of the Evaluation License Agreement. See LICENSE file.
 */

namespace Spryker\Zed\Cms\Communication\Table;

use Orm\Zed\Url\Persistence\Map\SpyUrlRedirectTableMap;
use Orm\Zed\Url\Persistence\Map\SpyUrlTableMap;
use Orm\Zed\Url\Persistence\SpyUrl;
use Orm\Zed\Url\Persistence\SpyUrlQuery;
use Spryker\Zed\Cms\Communication\Controller\RedirectController;
use Spryker\Zed\Cms\Communication\Form\DeleteCmsRedirectForm;
use Spryker\Zed\Gui\Communication\Table\AbstractTable;
use Spryker\Zed\Gui\Communication\Table\TableConfiguration;

class CmsRedirectTable extends AbstractTable
{
    protected const string COL_ID_URL = 'id_url';

    protected const string COL_FROM_URL = 'from_url';

    protected const string COL_TO_URL = 'to_url';

    protected const string COL_STATUS = 'status';

    /**
     * @var string
     */
    protected const ACTIONS = 'Actions';

    /**
     * @var string
     */
    protected const REQUEST_ID_URL = 'id-url';

    /**
     * @var \Orm\Zed\Url\Persistence\SpyUrlQuery
     */
    protected $urlQuery;

    public function __construct(SpyUrlQuery $urlQuery)
    {
        $this->urlQuery = $urlQuery;
    }

    protected function configure(TableConfiguration $config): TableConfiguration
    {
        $config->setHeader([
            static::COL_ID_URL => 'ID',
            static::COL_FROM_URL => 'From Url',
            static::COL_TO_URL => 'To Url',
            static::COL_STATUS => 'Status',
            static::ACTIONS => static::ACTIONS,
        ]);

        $config->addRawColumn(static::ACTIONS);

        $config->setSortable([
            static::COL_ID_URL,
            static::COL_FROM_URL,
        ]);

        $config->setSearchable([
            SpyUrlTableMap::COL_ID_URL,
            SpyUrlTableMap::COL_URL,
            SpyUrlRedirectTableMap::COL_TO_URL,
            SpyUrlRedirectTableMap::COL_STATUS,
        ]);

        return $config;
    }

    protected function prepareData(TableConfiguration $config): array
    {
        $urlCollection = $this->getUrlCollection($config);
        $results = [];

        foreach ($urlCollection as $urlEntity) {
            $results[] = [
                static::COL_ID_URL => $urlEntity->getIdUrl(),
                static::COL_FROM_URL => $urlEntity->getUrl(),
                static::COL_TO_URL => $urlEntity->getSpyUrlRedirect()->getToUrl(),
                static::COL_STATUS => $urlEntity->getSpyUrlRedirect()->getStatus(),
                static::ACTIONS => $this->buildLinks($urlEntity),
            ];
        }

        return $results;
    }

    /**
     * @param \Spryker\Zed\Gui\Communication\Table\TableConfiguration $config
     *
     * @return array<\Orm\Zed\Url\Persistence\SpyUrl>
     */
    protected function getUrlCollection(TableConfiguration $config)
    {
        $urlQuery = $this->urlQuery
            ->withColumn(SpyUrlTableMap::COL_ID_URL, static::COL_ID_URL)
            ->withColumn(SpyUrlTableMap::COL_URL, static::COL_FROM_URL);

        /** @phpstan-var array<\Orm\Zed\Url\Persistence\SpyUrl> */
        return $this->runQuery($urlQuery, $config, true);
    }

    protected function buildLinks(SpyUrl $urlEntity): string
    {
        $buttons = [];
        $buttons[] = $this->generateEditButton(sprintf('/cms/redirect/edit?%s=%s', RedirectController::REQUEST_ID_URL, $urlEntity->getIdUrl()), 'Edit');
        $buttons[] = $this->generateRemoveButton(
            '/cms/redirect/delete',
            'Delete',
            [
                RedirectController::REQUEST_ID_URL_REDIRECT => $urlEntity->getSpyUrlRedirect()->getIdUrlRedirect(),
            ],
            DeleteCmsRedirectForm::class,
        );

        return implode(' ', $buttons);
    }
}
