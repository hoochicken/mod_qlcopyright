<?php

/**
 * @package        mod_qlcopyright
 * @copyright      Copyright (C) 2026 ql.de All rights reserved.
 * @author         Mareike Riegel mareike.riegel@ql.de
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Hoochicken\Module\Qlcopyright\Site\Helper;

use Hoochicken\Module\Qlcopyright\Site\Parameter\ParameterBag;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Builds the (up to) three parts of the copyright line.
 */
final class CopyrightParts
{
    /**
     * @return list<array{position: int, type: string, html: string}> only the parts that have a value
     */
    public static function fromParameters(ParameterBag $parameters, ?\DateTimeInterface $now = null): array
    {
        $now ??= new \DateTimeImmutable();
        $parts = [];

        foreach ($parameters->getPositions() as $position => $type) {
            $html = match ($type) {
                ParameterBag::PART_COMPANY => htmlspecialchars($parameters->getCompany(), ENT_QUOTES, 'UTF-8'),
                ParameterBag::PART_COPY => '&copy;',
                ParameterBag::PART_YEAR => $now->format($parameters->getYearFormat()),
                default => '',
            };
            if ('' !== $html) {
                $parts[] = ['position' => $position, 'type' => $type, 'html' => $html];
            }
        }

        return $parts;
    }
}
