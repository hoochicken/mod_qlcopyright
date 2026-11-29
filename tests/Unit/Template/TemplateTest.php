<?php

/**
 * @package        mod_qlcopyright
 * @copyright      Copyright (C) 2026 ql.de All rights reserved.
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Hoochicken\Module\Qlcopyright\Tests\Unit\Template;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

#[CoversNothing]
final class TemplateTest extends TestCase
{
    private static function render(array $parts): string
    {
        // same as AbstractModuleDispatcher::dispatch(): extract, then require the layout
        $loader = static function (array $displayData): string {
            extract($displayData);
            unset($displayData);
            ob_start();
            require __DIR__ . '/../../../tmpl/default.php';
            return (string) ob_get_clean();
        };

        return $loader(['parts' => $parts]);
    }

    public function testEachPartIsASpanWithPositionAndTypeClass(): void
    {
        $html = self::render([
            ['position' => 1, 'type' => 'company', 'html' => 'St. Carolushaus'],
            ['position' => 3, 'type' => 'year', 'html' => '2026'],
        ]);

        $this->assertStringStartsWith('<div class="qlcopyright">', trim($html));
        $this->assertStringContainsString('<span class="position1 company">St. Carolushaus</span>', $html);
        $this->assertStringContainsString('<span class="position3 year">2026</span>', $html);
        $this->assertStringNotContainsString('position2', $html);
    }

    public function testTypeIsEscaped(): void
    {
        $this->assertStringContainsString('class="position1 &quot;x"', self::render([['position' => 1, 'type' => '"x', 'html' => 'a']]));
    }
}
