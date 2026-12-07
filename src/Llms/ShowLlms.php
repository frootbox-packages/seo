<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Llms;

use Frootbox\Core\Action\AsQuery;
use Frootbox\Core\Action\Query;
use Frootbox\Core\Config\Config;
use Frootbox\Core\Language\Language;
use Frootbox\Core\Language\Languages;

/**
 * The llms.txt for language models (decision 0393), one per address of
 * the website.
 *
 * @implements Query<list<LlmsEntry>>
 */
#[AsQuery('frootbox/seo/llms.show', 'Shows the llms.txt of the website for language models, one per address: the text written by hand and the one made from the pages', permission: 'frootbox/seo/page.check')]
final readonly class ShowLlms implements Query
{
    /**
     * @return list<LlmsEntry>
     */
    public function handle(LlmsFile $file, Languages $languages, Config $config): array
    {
        $site = $config->string('app.url', '');

        return array_map(static fn(Language $language): LlmsEntry => new LlmsEntry(
            $language->code,
            $language->title,
            $language->domain,
            $file->written($language->code),
            $file->generated($language->code, '' === $site ? null : rtrim($site, '/')),
        ), LlmsFile::languages($languages));
    }
}
