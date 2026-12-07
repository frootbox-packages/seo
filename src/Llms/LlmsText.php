<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Llms;

use DateTimeImmutable;
use Frootbox\Database\Entity;

/**
 * The llms.txt of a language written by hand (decision 0393).
 */
final readonly class LlmsText extends Entity
{
    public function __construct(
        public string $id,
        public string $language,
        public string $text,
        public ?DateTimeImmutable $createdAt = null,
        public ?DateTimeImmutable $updatedAt = null,
    ) {}
}
