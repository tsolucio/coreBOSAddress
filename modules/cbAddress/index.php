<?php
/**
 * This file is part of the Evolutivo Framework.
 *
 * For the full copyright and license information, view the LICENSE file that was distributed with this source code.
 ************************************************************************************/
global $currentModule;

checkFileAccessForInclusion("modules/$currentModule/ListView.php");
include_once "modules/$currentModule/ListView.php";
?>
