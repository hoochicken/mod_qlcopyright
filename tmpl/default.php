<?php

/**
 * @package        mod_qlcopyright
 * @copyright      Copyright (C) 2026 ql.de All rights reserved.
 * @author         Mareike Riegel mareike.riegel@ql.de
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

\defined('_JEXEC') or die;

/** @var list<array{position: int, type: string, html: string}> $parts html is already escaped */

?>
<div class="qlcopyright">
    <?php foreach ($parts as $part) : ?>
        <span class="position<?php echo $part['position']; ?> <?php echo htmlspecialchars($part['type'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo $part['html']; ?></span>
    <?php endforeach; ?>
</div>
