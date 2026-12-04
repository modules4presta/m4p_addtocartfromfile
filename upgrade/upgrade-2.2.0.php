<?php

/**
 * m4p_addtocartfromfile
 *
 * @author    Modules4Presta <contact@modules4presta.io>
 * @copyright 2026 Nice Code sp. z o.o. (Modules4Presta)
 * @license   https://opensource.org/licenses/MIT MIT License
 */

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * The button label setting starts empty in every language, so the translated "Quick order" is shown.
 */
function upgrade_module_2_2_0($module)
{
    return Configuration::hasKey('M4P_ADDTOCARTFROMFILE_LABEL') || Configuration::updateValue('M4P_ADDTOCARTFROMFILE_LABEL', '');
}
