<?php

/**
 * @package        mod_qlcopyright
 * @copyright      Copyright (C) 2026 ql.de All rights reserved.
 * @author         Mareike Riegel mareike.riegel@ql.de
 * @license        GNU General Public License version 2 or later; see LICENSE.txt
 */

namespace Hoochicken\Module\Qlcopyright\Site\Dispatcher;

use Hoochicken\Module\Qlcopyright\Site\Helper\CopyrightParts;
use Hoochicken\Module\Qlcopyright\Site\Parameter\ParameterBag;
use Joomla\CMS\Dispatcher\AbstractModuleDispatcher;
use Joomla\Registry\Registry;

// phpcs:disable PSR1.Files.SideEffects
\defined('_JEXEC') or die;
// phpcs:enable PSR1.Files.SideEffects

class Dispatcher extends AbstractModuleDispatcher
{
    protected function getLayoutData(): array
    {
        $data = parent::getLayoutData();
        /** @var Registry $params */
        $params = $data['params'];
        $data['parameters'] = new ParameterBag($params);
        $data['parts'] = CopyrightParts::fromParameters($data['parameters']);

        return $data;
    }
}
