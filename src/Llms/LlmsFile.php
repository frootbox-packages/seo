<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Llms;

use Frootbox\Core\Config\Config;
use Frootbox\Core\Language\Language;
use Frootbox\Core\Language\Languages;
use Frootbox\Core\Page\PageOutline;
use Frootbox\Core\Page\PageReader;
use Frootbox\Core\Url\Addresses;
use Frootbox\Core\Url\Target;
use Frootbox\Core\Url\Urls;

/**
 * The llms.txt of a website (decision 0393, https://llmstxt.org): the
 * text written by hand, otherwise one made from the published pages
 * like the sitemap, with the name of the website, the description of the
 * start page and every page with its description.
 *
 * There is one file per address: a language with a domain of its own has
 * its own, all languages without one share the file of the first of them,
 * which lists the pages of each of them.
 */
final readonly class LlmsFile
{
    public const int MAX_LENGTH = 100000;

    public function __construct(
        private LlmsTexts $texts,
        private Addresses $addresses,
        private PageOutline $outline,
        private PageReader $reader,
        private Urls $urls,
        private Languages $languages,
        private Config $config,
    ) {}

    /**
     * The languages with a file: the first on each address.
     *
     * @return non-empty-list<Language>
     */
    public static function languages(Languages $languages): array
    {
        $first = [];

        foreach ($languages->all() as $language) {
            $first[$language->domain ?? ''] ??= $language;
        }

        return array_values($first);
    }

    /**
     * The file for a request to this host, e.g. "example.org".
     */
    public function forHost(string $host, ?string $site): string
    {
        return $this->text($this->languages->forHost($host)[0]->code, $site);
    }

    public function text(string $language, ?string $site): string
    {
        return $this->written($language) ?? $this->generated($language, $site);
    }

    public function written(string $language): ?string
    {
        return $this->texts->of($language)?->text;
    }

    /**
     * Made from the published pages of every language on the address of
     * this one, without fallbacks, one section per language.
     *
     * @param string|null $site The address of the website, see SiteUrl; without it the links start with a slash
     */
    public function generated(string $language, ?string $site): string
    {
        $domain = $this->languages->get($language)->domain;
        $codes = array_values(array_map(static fn(Language $other): string => $other->code, array_filter($this->languages->all(), static fn(Language $other): bool => $other->domain === $domain)));
        $lines = ['# ' . self::inline($this->config->string('app.name', 'Frootbox'))];
        $sections = [];
        $summary = null;

        foreach ($codes as $code) {
            $pages = $this->pages($code, $site);
            $start = array_find($pages, static fn(array $page): bool => null === $page['parent']);
            $summary ??= null === $start || '' === self::inline($start['description']) ? null : self::inline($start['description']);

            if ([] === $pages) {
                continue;
            }

            $top = min(array_column($pages, 'depth'));
            $section = ['', '## ' . (\count($codes) > 1 ? self::inline($this->languages->get($code)->title) : 'Pages'), ''];

            foreach ($pages as $page) {
                $description = self::inline($page['description']);
                $section[] = str_repeat('  ', $page['depth'] - $top) . '- [' . self::label($page['title']) . '](' . str_replace([' ', '(', ')'], ['%20', '%28', '%29'], $page['url']) . ')' . ('' === $description ? '' : ': ' . $description);
            }

            $sections[] = $section;
        }

        if (null !== $summary) {
            array_push($lines, '', '> ' . $summary);
        }

        return implode("\n", array_merge($lines, ...$sections)) . "\n";
    }

    /**
     * The visible published pages in a language in the order of the tree.
     *
     * @return list<array{parent: string|null, depth: int, title: string, description: string, url: string}>
     */
    private function pages(string $language, ?string $site): array
    {
        $pages = [];

        foreach ($this->addresses->fetch(['where' => ['current' => true, 'fallback' => false, 'language' => $language], 'order' => 'id']) as $address) {
            $target = Target::tryParse($address->target);

            if (null === $target || !$target->isPage() || !$this->visible($target->id)) {
                continue;
            }

            $url = $this->urls->absolute($target, $language, $site) ?? $this->urls->path($target, $language);
            $data = $this->reader->published($target->id);
            $translation = $data?->translations[$language] ?? null;

            if (null === $url || null === $data || null === $translation) {
                continue;
            }

            $trail = $this->outline->trail($target->id);
            $pages[] = [array_map(fn(string $id): array => [$this->outline->get($id)['position'] ?? '', $id], $trail), [
                'parent' => $data->parentId,
                'depth' => \count($trail) - 1,
                'title' => $translation->title,
                'description' => $translation->description,
                'url' => $url,
            ]];
        }

        usort($pages, static fn(array $a, array $b): int => $a[0] <=> $b[0]);

        return array_column($pages, 1);
    }

    private function visible(string $page): bool
    {
        return null !== $this->outline->get($page)
            && null === $this->outline->lockedBy($page)
            && null === $this->outline->excludedFromSearchEnginesBy($page)
            && null === $this->outline->protectedBy($page);
    }

    private static function inline(string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    private static function label(string $text): string
    {
        return str_replace(['\\', '[', ']'], ['\\\\', '\[', '\]'], self::inline($text));
    }
}
