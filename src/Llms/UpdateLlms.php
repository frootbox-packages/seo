<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Llms;

use Frootbox\Core\Action\Action;
use Frootbox\Core\Action\AsAction;
use Frootbox\Core\Action\InvalidInputException;
use Frootbox\Core\Action\Schema\Description;
use Frootbox\Core\Action\Schema\Length;
use Frootbox\Core\Language\Language;
use Frootbox\Core\Language\Languages;
use Frootbox\Core\Support\Message;

/**
 * Writes the llms.txt of an address by hand (decision 0393). An empty
 * text lets the website make it from the pages again. It goes online at
 * once, like robots.txt: it is no page with a draft.
 *
 * @implements Action<bool>
 */
#[AsAction('frootbox/seo/llms.update', 'Writes the llms.txt of the website for language models in Markdown; an empty text lets the website make it from the pages again')]
final readonly class UpdateLlms implements Action
{
    public function __construct(
        #[Description('The language of the address, see frootbox/seo/llms.show')]
        public string $language,
        #[Length(0, LlmsFile::MAX_LENGTH)]
        #[Description('Markdown after llmstxt.org, empty for the one made from the pages')]
        public string $text,
    ) {}

    /**
     * Whether a text written by hand applies now.
     */
    public function handle(LlmsTexts $texts, Languages $languages): bool
    {
        $codes = array_map(static fn(Language $language): string => $language->code, LlmsFile::languages($languages));

        if (!\in_array($this->language, $codes, true)) {
            throw new InvalidInputException('frootbox/seo/llms.update', ['/language' => new Message('There is no llms.txt for the language "{language}". Languages: {languages}.', ['language' => $this->language, 'languages' => implode(', ', $codes)])]);
        }

        $text = trim(str_replace(["\r\n", "\r"], "\n", $this->text));
        $current = $texts->of($this->language);

        if ('' === $text) {
            if (null !== $current) {
                $texts->delete($current->id);
            }

            return false;
        }

        if (null === $current) {
            $texts->insert(['language' => $this->language, 'text' => $text . "\n"]);
        } elseif ($current->text !== $text . "\n") {
            $texts->update($current->id, ['text' => $text . "\n"]);
        }

        return true;
    }
}
