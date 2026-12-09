<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Organization;

/**
 * The JSON-LD of the company from its settings (decision 0401), with
 * "<start page>#organization" as @id; empty details are left out. The
 * service area is a list of names (decision 0402).
 */
final readonly class OrganizationData
{
    public function __construct(private OrganizationSettings $settings) {}

    /**
     * The @id of the company for a start page, or null without a type.
     */
    public function id(string $start): ?string
    {
        return '' === $this->settings->type ? null : $start . '#organization';
    }

    /**
     * @return array<string, mixed>|null
     */
    public function data(string $start, string $origin, ?string $site): ?array
    {
        $settings = $this->settings;
        $id = $this->id($start);

        if (null === $id) {
            return null;
        }

        $address = self::filled([
            '@type' => 'PostalAddress',
            'streetAddress' => trim($settings->street),
            'postalCode' => trim($settings->postalCode),
            'addressLocality' => trim($settings->city),
            'addressRegion' => trim($settings->region),
            'addressCountry' => trim($settings->country),
        ]);
        $geo = null;

        if (1 === preg_match('/^\s*(-?[0-9.]+)\s*,\s*(-?[0-9.]+)\s*$/', $settings->coordinates, $match)) {
            $geo = ['@type' => 'GeoCoordinates', 'latitude' => (float) $match[1], 'longitude' => (float) $match[2]];
        }

        $logo = trim($settings->logo);
        $profiles = array_values(array_filter(self::split('/[\s,]+/', $settings->profiles), static fn(string $url): bool => 1 === preg_match('~^https?://~', $url)));
        $organization = 'Organization' === $settings->type;

        return self::filled([
            '@context' => 'https://schema.org',
            '@type' => $settings->type,
            '@id' => $id,
            'name' => '' !== trim($settings->name) ? trim($settings->name) : ($site ?? ''),
            'url' => $start,
            'logo' => '' === $logo ? '' : (str_starts_with($logo, '/') ? $origin . $logo : $logo),
            'email' => trim($settings->email),
            'telephone' => trim($settings->phone),
            // An address needs a street or a city, a country alone says nothing.
            'address' => '' !== ($address['streetAddress'] ?? '') || '' !== ($address['addressLocality'] ?? '') ? $address : null,
            'geo' => $organization ? null : $geo,
            'areaServed' => array_values(array_filter(array_map(trim(...), self::split('/[,;]/', $settings->areaServed)), static fn(string $place): bool => '' !== $place)),
            'openingHours' => $organization ? [] : OpeningHours::parse($settings->openingHours),
            'priceRange' => $organization ? '' : trim($settings->priceRange),
            'sameAs' => $profiles,
        ]);
    }

    /**
     * @param array<string, mixed> $data
     *
     * @return array<string, mixed>
     */
    private static function filled(array $data): array
    {
        return array_filter($data, static fn(mixed $value): bool => null !== $value && '' !== $value && [] !== $value);
    }

    /**
     * @return list<string>
     */
    private static function split(string $pattern, string $text): array
    {
        $parts = preg_split($pattern, $text);

        return false === $parts ? [] : $parts;
    }
}
