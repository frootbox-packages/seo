<?php

/*
 * SPDX-License-Identifier: MIT
 */

declare(strict_types=1);

namespace Frootbox\Seo\Organization;

/**
 * Opening hours in the short form of schema.org (decision 0401):
 * "Mo-Fr 09:00-12:00, 14:00-17:00; Sa 10:00-13:00" gives
 * ["Mo-Fr 09:00-12:00", "Mo-Fr 14:00-17:00", "Sa 10:00-13:00"]. German
 * days (Di, Mi, Do, So) count as well.
 */
final class OpeningHours
{
    private const string DAY = '(?:Mo|Tu|We|Th|Fr|Sa|Su|Di|Mi|Do|So)';

    private const string DAYS = self::DAY . '(?:-' . self::DAY . ')?(?:\s*,\s*' . self::DAY . '(?:-' . self::DAY . ')?)*';

    private const string TIME = '[0-9]{1,2}:[0-9]{2}-[0-9]{1,2}:[0-9]{2}';

    private const string ENTRY = self::DAYS . '\s+' . self::TIME . '(?:\s*,\s*' . self::TIME . ')*';

    public const string PATTERN = '^\s*(' . self::ENTRY . '(\s*[;\n]\s*' . self::ENTRY . ')*\s*;?)?\s*$';

    private const array GERMAN = ['Di' => 'Tu', 'Mi' => 'We', 'Do' => 'Th', 'So' => 'Su'];

    /**
     * @return list<string>
     */
    public static function parse(string $text): array
    {
        $hours = [];

        foreach (self::split('/[;\n]/', $text) as $entry) {
            if (1 !== preg_match('/^\s*(' . self::DAYS . ')\s+(' . self::TIME . '(?:\s*,\s*' . self::TIME . ')*)\s*$/u', $entry, $match)) {
                continue;
            }

            $days = (string) preg_replace('/\s+/', '', strtr($match[1], self::GERMAN));

            foreach (self::split('/\s*,\s*/', $match[2]) as $time) {
                $hours[] = $days . ' ' . (string) preg_replace_callback('/\b([0-9]):/', static fn(array $hour): string => '0' . $hour[1] . ':', $time);
            }
        }

        return $hours;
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
