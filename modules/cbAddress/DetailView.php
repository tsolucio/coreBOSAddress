<?php
/**
 * This file is part of the Evolutivo Framework.
 *
 * For the full copyright and license information, view the LICENSE file that was distributed with this source code.
 ************************************************************************************/
require_once 'Smarty_setup.php';

global $mod_strings, $app_strings, $currentModule, $current_user, $theme, $log;

$smarty = new vtigerCRM_Smarty();

require_once 'modules/Vtiger/DetailView.php';

$smarty->display('DetailView.tpl');
?>