<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Website;

use Frootbox\Core\Http\SiteUrl;
use Frootbox\Seo\Llms\LlmsFile;
use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * GET /llms.txt (decision 0393): the text written in the backend,
 * otherwise one made from the published pages. While the website is
 * protected by a password, the core answers before this (decision 0153).
 * A real file public/llms.txt is delivered by the web server instead.
 */
final readonly class LlmsHandler implements RequestHandlerInterface
{
    public const string ROUTE = '/llms.txt';

    public function __construct(
        private LlmsFile $file,
        private SiteUrl $site,
        private ResponseFactoryInterface $responses,
        private StreamFactoryInterface $streams,
    ) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $uri = $request->getUri();
        $host = $uri->getHost() . (null === $uri->getPort() ? '' : ':' . $uri->getPort());

        return $this->responses->createResponse()
            ->withHeader('Content-Type', 'text/plain; charset=utf-8')
            ->withHeader('Cache-Control', 'public, max-age=3600')
            ->withBody($this->streams->createStream($this->file->forHost($host, $this->site->base($request))));
    }
}
