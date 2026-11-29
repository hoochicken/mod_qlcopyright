<?php

/**
 * @package        mod_qlcopyright
 * @copyright      Copyright (C) 2026 ql.de All rights reserved.
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Hoochicken\Module\Qlcopyright\Tests\Unit\Parameter;

use Hoochicken\Module\Qlcopyright\Site\Parameter\ParameterBag;
use Joomla\Registry\Registry;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(ParameterBag::class)]
final class ParameterBagTest extends TestCase
{
    private static function bag(array $params): ParameterBag
    {
        return new ParameterBag(new Registry($params));
    }

    public function testDefaultsOfTheManifest(): void
    {
        $bag = self::bag([]);

        $this->assertSame('', $bag->getCompany());
        $this->assertSame(ParameterBag::YEAR_FOUR_DIGITS, $bag->getYear());
        $this->assertSame('Y', $bag->getYearFormat());
        $this->assertSame([1 => '', 2 => '', 3 => ''], $bag->getPositions());
    }

    public function testValuesOfTheSite(): void
    {
        $bag = self::bag(['company' => ' St. Carolushaus ', 'year' => 'year00', 'position1' => 'company', 'position2' => 'copy', 'position3' => 'year']);

        $this->assertSame('St. Carolushaus', $bag->getCompany());
        $this->assertSame('y', $bag->getYearFormat());
        $this->assertSame([1 => 'company', 2 => 'copy', 3 => 'year'], $bag->getPositions());
    }

    public function testInvalidValuesFallBackToTheDefault(): void
    {
        $bag = self::bag(['year' => 'year1999', 'position1' => 'evil', 'position2' => ['array'], 'company' => ['x']]);

        $this->assertSame(ParameterBag::YEAR_FOUR_DIGITS, $bag->getYear());
        $this->assertSame('', $bag->getPosition1());
        $this->assertSame('', $bag->getPosition2());
        $this->assertSame('copy', $bag->getPosition3(ParameterBag::PART_COPY), 'explicit default');
        $this->assertSame('', $bag->getCompany());
    }
}
