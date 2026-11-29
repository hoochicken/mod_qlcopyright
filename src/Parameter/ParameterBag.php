<?php

/**
 * @package        mod_qlcopyright
 * @copyright      Copyright (C) 2026 ql.de All rights reserved.
 * @author         Mareike Riegel mareike.riegel@ql.de
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Hoochicken\Module\Qlcopyright\Site\Parameter;

use Joomla\Registry\Registry;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

/**
 * Typed access to the module params (manifest fieldset "basic").
 * The only place that reads the Registry: one getter per param, the default is the manifest default,
 * values outside the allowed options fall back to the default.
 * New param in the manifest → new getter here (PackageTest checks it).
 */
final class ParameterBag
{
    public const PART_NONE = '';
    public const PART_COMPANY = 'company';
    public const PART_COPY = 'copy';
    public const PART_YEAR = 'year';
    public const PARTS = [self::PART_NONE, self::PART_COMPANY, self::PART_COPY, self::PART_YEAR];

    public const YEAR_FOUR_DIGITS = 'year0000';
    public const YEAR_TWO_DIGITS = 'year00';
    public const YEARS = [self::YEAR_FOUR_DIGITS, self::YEAR_TWO_DIGITS];

    public const POSITION_COUNT = 3;

    public function __construct(private readonly Registry $params) {}

    public function getCompany(string $default = ''): string
    {
        return trim($this->string('company', $default));
    }

    /** @return self::YEAR_* */
    public function getYear(string $default = self::YEAR_FOUR_DIGITS): string
    {
        return $this->oneOf('year', self::YEARS, $default);
    }

    /** PHP date format of the year option: "Y" or "y" */
    public function getYearFormat(): string
    {
        return self::YEAR_TWO_DIGITS === $this->getYear() ? 'y' : 'Y';
    }

    /** @return self::PART_* */
    public function getPosition1(string $default = self::PART_NONE): string
    {
        return $this->oneOf('position1', self::PARTS, $default);
    }

    /** @return self::PART_* */
    public function getPosition2(string $default = self::PART_NONE): string
    {
        return $this->oneOf('position2', self::PARTS, $default);
    }

    /** @return self::PART_* */
    public function getPosition3(string $default = self::PART_NONE): string
    {
        return $this->oneOf('position3', self::PARTS, $default);
    }

    /** @return array<int, string> position (1..3) => self::PART_* */
    public function getPositions(): array
    {
        return [1 => $this->getPosition1(), 2 => $this->getPosition2(), 3 => $this->getPosition3()];
    }

    private function string(string $name, string $default): string
    {
        $value = $this->params->get($name, $default);

        return \is_scalar($value) ? (string) $value : $default;
    }

    /** @param list<string> $allowed */
    private function oneOf(string $name, array $allowed, string $default): string
    {
        $value = $this->string($name, $default);

        return \in_array($value, $allowed, true) ? $value : $default;
    }
}
