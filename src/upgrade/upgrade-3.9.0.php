<?php

use Packlink\PrestaShop\Classes\Utility\PacklinkInstaller;

if (!defined('_PS_VERSION_')) {
    exit;
}

/**
 * Removes the embedded registration admin controller. Packlink accounts are now created on Packlink PRO
 * (MFA), so the module only links to its registration page.
 *
 * A leftover tab is harmless, so a failed removal does not fail the upgrade.
 *
 * @param \Packlink $module
 *
 * @return boolean
 */
function upgrade_module_3_9_0($module)
{
    if (\Tab::getIdFromClassName('Registration')) {
        $installer = new PacklinkInstaller($module);
        $installer->removeController('Registration');
    }

    return true;
}
