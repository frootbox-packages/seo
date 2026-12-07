<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Llms;

use Frootbox\Database\Repository;

/**
 * @extends Repository<LlmsText>
 */
final class LlmsTexts extends Repository
{
    public const string TABLE = 'frootbox_seo_llms';

    public function of(string $language): ?LlmsText
    {
        return $this->fetchOne(['where' => ['language' => $language]]);
    }

    protected function table(): string
    {
        return self::TABLE;
    }

    protected function entity(): string
    {
        return LlmsText::class;
    }
}
