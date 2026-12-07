<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Tests;

use Frootbox\Core\Action\InvalidInputException;
use Frootbox\Core\Action\Undo\UndoAction;
use Frootbox\Core\Page\LockPage;
use Frootbox\Core\Page\PublishPages;
use Frootbox\Seo\Llms\LlmsFile;
use Frootbox\Seo\Llms\ShowLlms;
use Frootbox\Seo\Llms\UpdateLlms;
use Frootbox\Seo\Website\LlmsHandler;
use Nyholm\Psr7\ServerRequest;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(LlmsFile::class)]
#[CoversClass(LlmsHandler::class)]
#[CoversClass(ShowLlms::class)]
#[CoversClass(UpdateLlms::class)]
final class LlmsTest extends SeoTestCase
{
    public function testTheFileIsMadeFromThePublishedPages(): void
    {
        $start = $this->page(null, ['de' => 'Start', 'en' => 'Home'], ['de' => 'Frische Bohnen aus Münster.', 'en' => 'Fresh beans from Münster.']);
        $about = $this->page($start, ['de' => 'Über [uns]', 'en' => 'About us'], ['de' => "Wer wir\nsind."]);
        $team = $this->page($about, ['de' => 'Team']);
        $locked = $this->page($start, ['de' => 'Gesperrt']);
        $this->runner()->run(new PublishPages([$start, $about, $team, $locked]));
        $this->runner()->run(new LockPage($locked));
        $this->page($start, ['de' => 'Entwurf']);

        $response = $this->get(LlmsHandler::class)->handle(new ServerRequest('GET', 'https://example.org/llms.txt'));

        self::assertSame('text/plain; charset=utf-8', $response->getHeaderLine('Content-Type'));
        self::assertSame(<<<'MD'
            # Testsite

            > Frische Bohnen aus Münster.

            ## Deutsch

            - [Start](https://example.org/): Frische Bohnen aus Münster.
              - [Über \[uns\]](https://example.org/ueber-uns): Wer wir sind.
                - [Team](https://example.org/ueber-uns/team)

            ## English

            - [Home](https://example.org/en): Fresh beans from Münster.
              - [About us](https://example.org/en/about-us)

            MD, (string) $response->getBody(), 'No draft, no locked page, no fallback; both languages share the address.');
    }

    public function testATextWrittenByHandReplacesIt(): void
    {
        $this->runner()->run(new PublishPages([$this->page(null, ['de' => 'Start'])]));

        self::assertTrue($this->runner()->run(new UpdateLlms('de', "# Bohnenglück\r\n\r\n> Kaffee aus Münster.\r\n\n")));
        self::assertSame("# Bohnenglück\n\n> Kaffee aus Münster.\n", $this->llms());

        [$entry] = $this->runner()->ask(new ShowLlms());
        self::assertSame('de', $entry->language);
        self::assertNull($entry->domain);
        self::assertSame("# Bohnenglück\n\n> Kaffee aus Münster.\n", $entry->text);
        self::assertStringContainsString('- [Start](https://example.org/)', $entry->generated, 'The made one stays visible as a suggestion.');

        $this->runner()->run(new UndoAction($this->lastEntry()->id));
        self::assertStringStartsWith("# Testsite\n", $this->llms(), 'Undo brings back the made one.');

        $this->runner()->run(new UpdateLlms('de', 'Eigener Text'));
        self::assertFalse($this->runner()->run(new UpdateLlms('de', "  \n ")));
        self::assertStringStartsWith("# Testsite\n", $this->llms(), 'Empty lets the website make it again.');
        self::assertNull($this->runner()->ask(new ShowLlms())[0]->text);
    }

    public function testOnlyTheFirstLanguageOfAnAddressHasAFile(): void
    {
        $this->expectException(InvalidInputException::class);

        $this->runner()->run(new UpdateLlms('en', 'Text'));
    }

    private function llms(): string
    {
        return (string) $this->get(LlmsHandler::class)->handle(new ServerRequest('GET', 'https://example.org/llms.txt'))->getBody();
    }
}
