<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Organization;

use Frootbox\Core\Action\Schema\Description;
use Frootbox\Core\Action\Schema\Length;
use Frootbox\Core\Action\Schema\Pattern;
use Frootbox\Core\Action\Schema\Title;
use Frootbox\Core\Settings\AsSettings;

/**
 * The company behind the website as structured data on the start page
 * (decision 0401). Without a type nothing is given.
 */
#[AsSettings('Company', 'Name, address and opening hours of the company for search engines', section: 'organization')]
final readonly class OrganizationSettings
{
    public function __construct(
        #[Title('Type'), Description('A type of schema.org: Organization, LocalBusiness or a more exact one such as ProfessionalService or Restaurant. Empty: no details about the company.')]
        #[Pattern('^([A-Z][A-Za-z]+)?$'), Length(max: 60)]
        public string $type = '',
        #[Title('Name'), Description('Empty: the name of the website.')]
        #[Length(max: 200)]
        public string $name = '',
        #[Title('Street')]
        #[Length(max: 200)]
        public string $street = '',
        #[Title('Postal code')]
        #[Length(max: 20)]
        public string $postalCode = '',
        #[Title('City')]
        #[Length(max: 100)]
        public string $city = '',
        #[Title('Region'), Description('E.g. the state.')]
        #[Length(max: 100)]
        public string $region = '',
        #[Title('Country'), Description('The code of the country, e.g. DE.')]
        #[Length(max: 100)]
        public string $country = '',
        #[Title('Phone')]
        #[Length(max: 50)]
        public string $phone = '',
        #[Title('Email')]
        #[Length(max: 200)]
        public string $email = '',
        #[Title('Opening hours'), Description('Days and times separated by semicolons, e.g. "Mo-Fr 09:00-12:00, 14:00-17:00; Sa 10:00-13:00".')]
        #[Pattern(OpeningHours::PATTERN), Length(max: 500)]
        public string $openingHours = '',
        #[Title('Service area'), Description('Places or regions where the company works, separated by commas, e.g. "Meppen, Lingen, Emsland". Instead of opening hours for a company without walk-in customers.')]
        #[Length(max: 1000)]
        public string $areaServed = '',
        #[Title('Coordinates'), Description('Latitude and longitude, e.g. "52.6929, 7.2935".')]
        #[Pattern('^(-?[0-9]{1,2}(\.[0-9]+)?\s*,\s*-?[0-9]{1,3}(\.[0-9]+)?)?$'), Length(max: 60)]
        public string $coordinates = '',
        #[Title('Logo'), Description('The address of the logo or its path on this website, e.g. "/assets/acme/theme/logo.png".')]
        #[Length(max: 500)]
        public string $logo = '',
        #[Title('Profiles'), Description('Addresses of the profiles of the company, e.g. at LinkedIn or Instagram, separated by spaces.')]
        #[Length(max: 2000)]
        public string $profiles = '',
        #[Title('Price range'), Description('E.g. "€€". Not for the type Organization.')]
        #[Length(max: 20)]
        public string $priceRange = '',
    ) {}
}
