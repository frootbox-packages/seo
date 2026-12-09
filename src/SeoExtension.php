<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo;

use Frootbox\Backend\Screen;
use Frootbox\Core\Extension\Extension;
use Frootbox\Core\Extension\Registry;
use Frootbox\Core\View\BuildingHead;
use Frootbox\Seo\Backend\LlmsScreenHandler;
use Frootbox\Seo\Backend\SeoHandler;
use Frootbox\Seo\Check\CheckPages;
use Frootbox\Seo\Llms\ShowLlms;
use Frootbox\Seo\Llms\UpdateLlms;
use Frootbox\Seo\Organization\OrganizationSettings;
use Frootbox\Seo\Website\LlmsHandler;
use Frootbox\Seo\Website\RobotsHandler;
use Frootbox\Seo\Website\ShareTags;
use Frootbox\Seo\Website\SitemapHandler;

/**
 * SEO (decision 0223): sitemap, robots.txt, llms.txt (decision 0393),
 * Open Graph, structured data with the company (decision 0401) and the check of every page. The description of a page belongs to the
 * core.
 */
final class SeoExtension implements Extension
{
    public function register(Registry $registry): void
    {
        $registry->settings(OrganizationSettings::class);
        $registry->query(CheckPages::class);
        $registry->query(ShowLlms::class);
        $registry->action(UpdateLlms::class);
        $registry->listen(BuildingHead::class, ShareTags::class);
        $registry->get(SitemapHandler::ROUTE, SitemapHandler::class, 'frootbox.seo.sitemap');
        $registry->get(RobotsHandler::ROUTE, RobotsHandler::class, 'frootbox.seo.robots');
        $registry->get(LlmsHandler::ROUTE, LlmsHandler::class, 'frootbox.seo.llms');

        if (class_exists(Screen::class)) {
            $registry->mount('backend.path', '/cms')
                ->get('/seo', SeoHandler::class, 'frootbox.seo.seo')
                ->get('/seo/llms', LlmsScreenHandler::class, 'frootbox.seo.seo.llms');
            $registry->add(Screen::class, new Screen('SEO', 'frootbox.seo.seo', Screen::WEBSITE, 'search', SeoHandler::PERMISSION, order: 35));
        }
    }
}
