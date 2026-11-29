<?php

/**
 * @package        mod_qlcopyright
 * @copyright      Copyright (C) 2026 ql.de All rights reserved.
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Hoochicken\Module\Qlcopyright\Tests\Unit\Helper;

use Hoochicken\Module\Qlcopyright\Site\Helper\CopyrightParts;
use Hoochicken\Module\Qlcopyright\Site\Parameter\ParameterBag;
use Joomla\Registry\Registry;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(CopyrightParts::class)]
final class CopyrightPartsTest extends TestCase
{
    private static function parts(array $params): array
    {
        return CopyrightParts::fromParameters(new ParameterBag(new Registry($params)), new \DateTimeImmutable('2026-11-29'));
    }

    public function testConfigurationOfTheSite(): void
    {
        $parts = self::parts(['company' => 'St. Carolushaus', 'year' => 'year0000', 'position1' => 'company', 'position2' => 'copy', 'position3' => 'year']);

        $this->assertSame([
            ['position' => 1, 'type' => 'company', 'html' => 'St. Carolushaus'],
            ['position' => 2, 'type' => 'copy', 'html' => '&copy;'],
            ['position' => 3, 'type' => 'year', 'html' => '2026'],
        ], $parts);
    }

    public function testTwoDigitYearAndOrdering(): void
    {
        $parts = self::parts(['year' => 'year00', 'position1' => 'copy', 'position2' => 'year', 'position3' => '']);

        $this->assertSame(['&copy;', '26'], array_column($parts, 'html'));
        $this->assertSame([1, 2], array_column($parts, 'position'));
    }

    public function testYearWithoutFormatFallsBackToFourDigits(): void
    {
        // 2.x called date(false) here – a TypeError in PHP 8
        $this->assertSame('2026', self::parts(['position1' => 'year'])[0]['html']);
    }

    public function testCompanyIsEscapedAndEmptyPartsAreSkipped(): void
    {
        $parts = self::parts(['company' => '<b>A & B</b>', 'position1' => '', 'position2' => 'company', 'position3' => 'unknown']);

        $this->assertSame([['position' => 2, 'type' => 'company', 'html' => '&lt;b&gt;A &amp; B&lt;/b&gt;']], $parts);
        $this->assertSame([], self::parts(['position1' => 'company', 'company' => '  ']));
    }
}
