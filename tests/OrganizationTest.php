<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Tests;

use Frootbox\Core\Action\InvalidInputException;
use Frootbox\Core\Page\PublishPages;
use Frootbox\Core\Settings\UpdateSettings;
use Frootbox\Seo\Organization\OpeningHours;
use Frootbox\Seo\Organization\OrganizationData;
use Frootbox\Seo\Organization\OrganizationSettings;
use Frootbox\Seo\Website\ShareTags;
use PHPUnit\Framework\Attributes\CoversClass;

#[CoversClass(OpeningHours::class)]
#[CoversClass(OrganizationData::class)]
#[CoversClass(OrganizationSettings::class)]
#[CoversClass(ShareTags::class)]
final class OrganizationTest extends SeoTestCase
{
    public function testOpeningHoursTakeTheShortFormInEnglishOrGerman(): void
    {
        self::assertSame(
            ['Mo-Fr 09:00-12:00', 'Mo-Fr 14:00-17:00', 'Tu,Th 18:00-20:00', 'Sa 10:00-13:00'],
            OpeningHours::parse("Mo-Fr 9:00-12:00, 14:00-17:00; Di, Do 18:00-20:00\nSa 10:00-13:00;"),
        );
        self::assertSame([], OpeningHours::parse(''));
        self::assertMatchesRegularExpression('/' . OpeningHours::PATTERN . '/', 'Mo-Fr 09:00-17:00; Sa 10:00-13:00');
        self::assertDoesNotMatchRegularExpression('/' . OpeningHours::PATTERN . '/', 'Montag bis Freitag 9 bis 17 Uhr');
    }

    public function testWithoutATypeNothingIsSaidAboutTheCompany(): void
    {
        $this->runner()->run(new PublishPages([$this->page(null, ['de' => 'Start'])]));
        self::assertStringNotContainsString('#organization', $this->html('/'));
    }

    public function testTheStartPageNamesTheCompany(): void
    {
        $start = $this->page(null, ['de' => 'Start']);
        $about = $this->page($start, ['de' => 'Über uns']);
        $this->runner()->run(new PublishPages([$start, $about]));
        $this->runner()->run(new UpdateSettings('frootbox/seo.organization', [
            'type' => 'ProfessionalService',
            'street' => 'Röstweg 1',
            'postalCode' => '48143',
            'city' => 'Münster',
            'country' => 'DE',
            'phone' => '+49 251 123456',
            'openingHours' => 'Mo-Fr 08:00-18:00; Sa 09:00-14:00',
            'areaServed' => 'Münster, Telgte;  Warendorf, ',
            'coordinates' => '51.9607, 7.6261',
            'logo' => '/assets/acme/theme/logo.png',
            'profiles' => 'https://www.instagram.com/example https://www.linkedin.com/company/example',
        ]));

        $html = $this->html('/');
        self::assertStringContainsString('"@type":"WebSite","name":"Testsite","url":"https://example.org/","inLanguage":"de","publisher":{"@id":"https://example.org/#organization"}}', $html);
        self::assertStringContainsString('<script type="application/ld+json">{"@context":"https://schema.org","@type":"ProfessionalService","@id":"https://example.org/#organization","name":"Testsite","url":"https://example.org/","logo":"https://example.org/assets/acme/theme/logo.png","telephone":"+49 251 123456","address":{"@type":"PostalAddress","streetAddress":"Röstweg 1","postalCode":"48143","addressLocality":"Münster","addressCountry":"DE"},"geo":{"@type":"GeoCoordinates","latitude":51.9607,"longitude":7.6261},"areaServed":["Münster","Telgte","Warendorf"],"openingHours":["Mo-Fr 08:00-18:00","Sa 09:00-14:00"],"sameAs":["https://www.instagram.com/example","https://www.linkedin.com/company/example"]}</script>', $html);
        self::assertStringNotContainsString('#organization', $this->html('/ueber-uns'), 'Only on the start page.');
    }

    public function testAnOrganizationHasNoOpeningHours(): void
    {
        $this->runner()->run(new PublishPages([$this->page(null, ['de' => 'Start'])]));
        $this->runner()->run(new UpdateSettings('frootbox/seo.organization', ['type' => 'Organization', 'name' => 'Rösterei GmbH', 'openingHours' => 'Mo-Fr 08:00-18:00', 'priceRange' => '€€', 'areaServed' => 'Münsterland']));
        $html = $this->html('/');
        self::assertStringContainsString('"@type":"Organization","@id":"https://example.org/#organization","name":"Rösterei GmbH"', $html);
        self::assertStringNotContainsString('openingHours', $html, 'schema.org knows no opening hours of an organization.');
        self::assertStringNotContainsString('priceRange', $html);
        self::assertStringContainsString('"areaServed":["Münsterland"]', $html, 'Every type has a service area.');
    }

    public function testTheSettingsRefuseHoursTheyCannotRead(): void
    {
        $this->expectException(InvalidInputException::class);
        $this->runner()->run(new UpdateSettings('frootbox/seo.organization', ['openingHours' => 'Montag bis Freitag 9 bis 17 Uhr']));
    }
}
