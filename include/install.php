<?php declare(strict_types=1);
/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * Wgfilemanager module for xoops
 *
 * @copyright      module for xoops
 * @license         GNU GPL 2.0 or later (https://www.gnu.org/licenses/gpl-2.0.html)
 * @author         Wedega - Email:<webmaster@wedega.com> - Website:<https://wedega.com> XOOPS Project (www.xoops.org) $
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Wgfilemanager;
use Xoops\ModuleTools\Common;

/**
 * @param \XoopsModule $module
 * @return bool
 */
function xoops_module_pre_install_wgfilemanager(\XoopsModule $module): bool
{
    require \dirname(__DIR__) . '/preloads/autoloader.php';

    $utility = new Wgfilemanager\Utility();

    //check for minimum XOOPS version
    $xoopsSuccess = $utility::checkVerXoops($module);

    // check for minimum PHP version
    $phpSuccess = $utility::checkVerPhp($module);

    return $xoopsSuccess && $phpSuccess;
}

/**
 * @param \XoopsModule $module
 * @return bool
 * @throws Exception
 */
function xoops_module_install_wgfilemanager(\XoopsModule $module): bool
{
    require \dirname(__DIR__) . '/preloads/autoloader.php';

    $helper       = Wgfilemanager\Helper::getInstance();
    $utility      = new Xoops\ModuleTools\Common\SysUtility();
    $configurator = new Common\Configurator($helper->path());

    // Load language files
    $helper->loadLanguage('admin');
    $helper->loadLanguage('modinfo');
    $helper->loadLanguage('common');

    //  ---  CREATE FOLDERS ---------------
    if ($configurator->uploadFolders) {
        foreach (\array_keys($configurator->uploadFolders) as $i) {
            $utility::createFolder($configurator->uploadFolders[$i]);
            chmod($configurator->uploadFolders[$i], 0777);
        }
    }

    //  ---  COPY blank.gif FILES ---------------
    if ($configurator->copyBlankFiles) {
        $file = \dirname(__DIR__) . '/assets/images/blank.gif';
        foreach (\array_keys($configurator->copyBlankFiles) as $i) {
            $dest = $configurator->copyBlankFiles[$i] . '/blank.gif';
            $utility::copyFile($file, $dest);
        }
        $file = \dirname(__DIR__) . '/assets/images/blank.png';
        foreach (\array_keys($configurator->copyBlankFiles) as $i) {
            $dest = $configurator->copyBlankFiles[$i] . '/blank.png';
            $utility::copyFile($file, $dest);
        }
    }

    createBasedirectory();

    return true;
}

function createBasedirectory(): void
{
    $helper  = \XoopsModules\Wgfilemanager\Helper::getInstance();
    $directoryHandler = $helper->getHandler('Directory');

    xoops_loadLanguage('main', 'wgfilemanager');

    if (0 == $directoryHandler->getCountDirectory()) {
        //create basic directory
        $directoryObj = $directoryHandler->create();
        $directoryObj->setVar('parent_id', 0);
        $directoryObj->setVar('name', \_MD_WGFILEMANAGER_DIRECTORY_BASICNAME);
        $directoryObj->setVar('description', '');
        $directoryObj->setVar('fullpath', '/');
        $directoryObj->setVar('weight', 1);
        $directoryObj->setVar('date_created', time());
        $uidCurrent = \is_object($GLOBALS['xoopsUser']) ? $GLOBALS['xoopsUser']->uid() : 0;
        $directoryObj->setVar('submitter', $uidCurrent);
        // Insert Data
        if (!$directoryHandler->insert($directoryObj)) {
            throw new \Exception('Error saving basic directory');
        }
    }
}
