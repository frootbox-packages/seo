<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Llms;

/**
 * The llms.txt of a language (decision 0393): what is written by hand,
 * if anything, and what the website makes without it.
 */
final readonly class LlmsEntry
{
    public function __construct(
        public string $language,
        public string $title,
        /** The domain of the language, null for the address of the website */
        public ?string $domain,
        /** Written by hand, null while the website makes the file */
        public ?string $text,
        public string $generated,
    ) {}
}
