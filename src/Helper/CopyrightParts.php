<?php

/**
 * @package        mod_qlcopyright
 * @copyright      Copyright (C) 2026 ql.de All rights reserved.
 * @author         Mareike Riegel mareike.riegel@ql.de
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Hoochicken\Module\Qlcopyright\Site\Helper;

use Joomla\Registry\Registry;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Builds the (up to) three parts of the copyright line from the params
 * position1..3 (each "company", "copy", "year" or empty).
 */
final class CopyrightParts
{
    public const COUNT = 3;

    private const YEAR_FORMATS = ['year0000' => 'Y', 'year00' => 'y'];

    /**
     * @return list<array{position: int, type: string, html: string}> only the parts that have a value
     */
    public static function fromParams(Registry $params, ?\DateTimeInterface $now = null): array
    {
        $now ??= new \DateTimeImmutable();
        $parts = [];

        for ($i = 1; $i <= self::COUNT; $i++) {
            $type = (string) $params->get('position' . $i, '');
            $html = match ($type) {
                'company' => htmlspecialchars((string) $params->get('company', ''), ENT_QUOTES, 'UTF-8'),
                'copy' => '&copy;',
                'year' => $now->format(self::YEAR_FORMATS[(string) $params->get('year', '')] ?? 'Y'),
                default => '',
            };
            if ('' !== trim($html)) {
                $parts[] = ['position' => $i, 'type' => $type, 'html' => $html];
            }
        }

        return $parts;
    }
}
