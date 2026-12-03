<?php

declare(strict_types=1);


namespace XoopsModules\Wgfilemanager;

/*
 You may not change or alter any portion of this comment or credits
 of supporting developers from this source code or any supporting source code
 which is considered copyrighted (c) material of the original comment or credit authors.

 This program is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.
*/

/**
 * wgFileManager module for xoops
 *
 * @copyright    2021 XOOPS Project (https://xoops.org)
 * @license      GPL 2.0 or later
 * @package      wgfilemanager
 * @author       Goffy - Wedega - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use Xmf\Request;
use XoopsModules\Wgfilemanager;
use XoopsModules\Wgfilemanager\Common\FilesManagement;
use Xoops\ModuleTools\Common\SysUtility;

/**
 * Class Object Handler Directory
 */
class DirectoryHandler extends \XoopsPersistableObjectHandler
{
    /** @var array|null */
    private static ?array $directoryListCache = null;

    /** @var array|null */
    private static ?array $favDirListCache = null;


    /**
     * Constructor
     *
     * @param \XoopsDatabase $db
     */
    public function __construct(\XoopsDatabase $db)
    {
        parent::__construct($db, 'wgfilemanager_directory', Directory::class, 'id', 'name');
    }

    /**
     * @param bool $isNew
     *
     * @return object
     */
    public function create($isNew = true): object
    {
        return parent::create($isNew);
    }

    /**
     * retrieve a field
     *
     * @param int $id field id
     * @param null $fields fields
     * @return \XoopsObject|null reference to the {@link Get} object
     */
    public function get($id = null, $fields = null): ?\XoopsObject
    {
        return parent::get($id, $fields);
    }

    /**
     * get inserted id
     *
     * @return int reference to the {@link Get} object
     */
    public function getInsertId(): int
    {
        return $this->db->getInsertId();
    }

    /**
     * Get Count Directory in the database
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return int
     */
    public function getCountDirectory(int $start = 0, int $limit = 0, string $sort = 'id', string $order = 'DESC'): int
    {
        $crCountDirectory = new \CriteriaCompo();
        $crCountDirectory = $this->getDirectoryCriteria($crCountDirectory, $start, $limit, $sort, $order);
        return $this->getCount($crCountDirectory);
    }

    /**
     * Get All Directory in the database
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return array
     */
    public function getAllDirectory(int $start = 0, int $limit = 0, string $sort = 'weight ASC, id', string $order = 'ASC'): array
    {
        $crAllDirectory = new \CriteriaCompo();
        $crAllDirectory = $this->getDirectoryCriteria($crAllDirectory, $start, $limit, $sort, $order);
        return $this->getAll($crAllDirectory);
    }

    /**
     * Get Criteria Directory
     * @param        $crDirectory
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return \CriteriaCompo
     */
    private function getDirectoryCriteria($crDirectory, int $start, int $limit, string $sort, string $order): \CriteriaCompo
    {
        $crDirectory->setStart($start);
        $crDirectory->setLimit($limit);
        $crDirectory->setSort($sort);
        $crDirectory->setOrder($order);
        return $crDirectory;
    }

    /**
     * Get full path of given parent directory
     *
     * @param int $parent_id
     * @return string
     */
    public function getFullPath(int $parent_id): string
    {
        $path = '';
        if ($parent_id > 0) {
            $path = $this->getFullPathRecursive($parent_id);
        }
        if ('' === $path) {
            return '';
        }
        $pathArray = \explode('/', $path);
        \krsort($pathArray);

        return \implode('/', \array_filter($pathArray));
    }

    /**
     * Get full path of given parent directory
     *
     * @param int $dirId
     * @return string
     */
    public function getFullPathRecursive(int $dirId): string
    {
        $path = '';
        if ($dirId > 1) {
            $directoryList = $this->getDirectoryList();
            if (isset($directoryList[$dirId])) {
                $path .= mb_strtolower($directoryList[$dirId]->getVar('name'));
                if ($directoryList[$dirId]->getVar('parent_id') > 1) {
                    $path .= '/' . $this->getFullPathRecursive($directoryList[$dirId]->getVar('parent_id'));
                }
            } else {
                $path .= \_MD_WGFILEMANAGER_INVALID_DIRID;
            }
        }
        return $path;
    }

    /**
     * Check whether given path is a directory
     *
     * @param string $path
     * @return boolean
     */
    public function existDirectory (string $path): bool
    {
        return \is_dir(\WGFILEMANAGER_REPO_PATH . $path);
    }

    /**
     * Create directory from given path
     *
     * @param string $path
     */
    public function createDirectory(string $path): void
    {
        // Check permissions
        $helper  = \XoopsModules\Wgfilemanager\Helper::getInstance();
        $permissionsHandler   = $helper->getHandler('Permissions');
        if (!$permissionsHandler->getPermGlobalSubmit()) {
            \redirect_header('index.php?op=list', 3, \_NOPERM);
        }

        SysUtility::createFolder(\WGFILEMANAGER_REPO_PATH . $path);
    }

    /**
     * Rename directory
     *
     * @param string $oldDirname
     * @param string $newDirname
     * @return boolean
     * @throws \Exception
     */
    public function renameDirectory(string $oldDirname, string $newDirname): bool
    {
        // Check permissions
        $helper  = \XoopsModules\Wgfilemanager\Helper::getInstance();
        $permissionsHandler   = $helper->getHandler('Permissions');
        if (!$permissionsHandler->getPermGlobalSubmit()) {
            \redirect_header('index.php?op=list', 3, \_NOPERM);
        }

        $oldFilePath = \WGFILEMANAGER_REPO_PATH . $oldDirname;
        $newFilePath = \WGFILEMANAGER_REPO_PATH . $newDirname;

        if (\file_exists($oldFilePath)) {
            if (!\file_exists($newFilePath)) {
                return \rename($oldFilePath, $newFilePath);
            } else {
                throw new \Exception('New filename already exists.');
            }
        } else {
            throw new \Exception('Old file does not exist.');
        }
    }

    /**
     * Delete directory from given path
     *
     * @param string $path
     * @return boolean
     */
    public function deleteDirectory(string $path): bool
    {
        // Check permissions
        $helper  = \XoopsModules\Wgfilemanager\Helper::getInstance();
        $permissionsHandler   = $helper->getHandler('Permissions');
        if (!$permissionsHandler->getPermGlobalSubmit()) {
            \redirect_header('index.php?op=list', 3, \_NOPERM);
        }

        $fullPath = \WGFILEMANAGER_REPO_PATH . $path;

        if (!SysUtility::deleteDirectory($fullPath)) {
            return false;
        }

        return !$this->existDirectory($fullPath);
    }

    /**
     * Check whether given directory is used as parent
     *
     * @param int $dirId
     * @return boolean
     */
    public function dirIsParent (int $dirId): bool
    {
        $crCountDirectory = new \CriteriaCompo();
        $crCountDirectory->add(new \Criteria('parent_id', $dirId));

        return $this->getCount($crCountDirectory) > 0;
    }

    /**
     * Count subdirectories from given directory
     *
     * @param int $dirId
     * @return integer
     */
    public function countSubDirs(int $dirId): int
    {
        $crSubDir = new \CriteriaCompo();
        $crSubDir->add(new \Criteria('parent_id', $dirId));

        return $this->getCount($crSubDir) ;
    }

    /**
     * Count files in given directory
     *
     * @param string $fullpath
     * @return integer
     */
    public function countFiles(string $fullpath): int
    {
        $file_new = [];
        $path = \WGFILEMANAGER_REPO_PATH . $fullpath;
        if (!\file_exists($path)) {
            return -1;
        }
        $files = scandir($path);
        for($i = 0 ; $i < count($files) ; $i++){
            if(\is_file($path .  '/' . $files[$i]) && $files[$i] !='.' && $files[$i] !='..'  && $files[$i] !='index.php'  && $files[$i] !='index.html') {
                $file_new[] = $files[$i];
            }
        }

        return count($file_new);
    }

    /**
     * Delete data from all subdirectories from given directory
     *
     * @param int $dirId
     * @return boolean
     */
    public function deleteSubDirData(int $dirId): bool
    {
        // Check permissions
        $helper  = \XoopsModules\Wgfilemanager\Helper::getInstance();
        $permissionsHandler   = $helper->getHandler('Permissions');
        if (!$permissionsHandler->getPermGlobalSubmit()) {
            \redirect_header('index.php?op=list', 3, \_NOPERM);
        }

        $crSubDir = new \CriteriaCompo();
        $crSubDir->add(new \Criteria('parent_id', $dirId));
        if ($this->getCount($crSubDir) > 0) {
            $directoryAll = $this->getAll($crSubDir);
            if (array_any(\array_keys($directoryAll), fn($i) => !$this->deleteSubDirData($i))) {
                return false;
            }
        }
        $directoryObj = $this->get($dirId);
        if (\is_object($directoryObj) && !$this->delete($directoryObj)) {
            return false;
        }

        return true;
    }

    /**
     * Move directory
     *
     * @param string $pathSource
     * @param string $pathDest
     * @return boolean
     */
    public function moveDirectory(string $pathSource, string $pathDest): bool
    {
        // Check permissions
        $helper  = \XoopsModules\Wgfilemanager\Helper::getInstance();
        $permissionsHandler   = $helper->getHandler('Permissions');
        if (!$permissionsHandler->getPermGlobalSubmit()) {
            \redirect_header('index.php?op=list', 3, \_NOPERM);
        }

        if(!SysUtility::rcopy(\WGFILEMANAGER_REPO_PATH . $pathSource, \WGFILEMANAGER_REPO_PATH . $pathDest)){
            return false;
        }
        if (!SysUtility::deleteDirectory(\WGFILEMANAGER_REPO_PATH . $pathSource)) {
            return false;
        }

        return true;
    }

    /**
     * Returns an array directories
     *
     * @param int $dirId
     * @param int $dirCurrent
     * @param int $levelCurrent
     * @param string $sortBy
     * @param string $orderBy
     * @param int $lengthName
     * @return array
     */
    public function getDirList(int $dirId, int $dirCurrent, int $levelCurrent = 1, string $sortBy = 'weight ASC, id', string $orderBy = 'ASC', int $lengthName = 0): array
    {
        $result = [];
        //create list of parents
        $parents  = [];
        $parentId = 0;
        $dirCurrObj = $this->get($dirCurrent);
        if (\is_object($dirCurrObj)) {
            $parentId = $dirCurrObj->getVar('parent_id');
        }
        $parents[] = $parentId;
        while ($parentId > 0) {
            $parentId = $this->get($parentId)->getVar('parent_id');
            $parents[] = $parentId;
        }

        $levelCurrent++;
        $crSubDir = new \CriteriaCompo();
        $crSubDir->add(new \Criteria('parent_id', $dirId));
        $crSubDir->setSort($sortBy);
        $crSubDir->setOrder($orderBy);
        if ($this->getCount($crSubDir) > 0) {
            $directoryAll = $this->getAll($crSubDir);
            foreach (\array_keys($directoryAll) as $i) {
                $directory = $directoryAll[$i]->getValuesDir();
                $result[$i]['id'] = $directory['id'];
                $result[$i]['parent_id'] = $directory['parent_id'];
                if ($lengthName > 0) {
                    $result[$i]['name'] = SysUtility::truncateHtml($directory['name'], $lengthName, '...', true);
                } else {
                    $result[$i]['name'] = $directory['name'];
                }
                $result[$i]['state'] = $i === $dirCurrent ? 'open' : 'closed';
                $result[$i]['highlight'] = $i === $dirCurrent;
                $result[$i]['show'] = in_array($i, $parents);
                $result[$i]['count_subdirs'] = $directory['count_subdirs'];
                $result[$i]['count_files'] = $directory['count_files'];
                $result[$i]['level'] = $levelCurrent;
                $result[$i]['weight'] = $directory['weight'];
                $result[$i]['favorite_id'] = $directory['favorite_id'];
                if ($directory['count_subdirs'] > 0) {
                    $result[$i]['subdirs'] = $this->getDirList($i, $dirCurrent, $levelCurrent, $sortBy, $orderBy, $lengthName);
                }
            }
        }

        return $result;
    }

    /**
     * Returns an array directories for form select
     *
     * @param int $dirId
     * @return array
     */
    public function getDirListFormSelect(int $dirId): array
    {
        $result = [];
        $crSubDir = new \CriteriaCompo();
        $crSubDir->add(new \Criteria('parent_id', $dirId));
        $crSubDir->setSort('weight ASC, id');
        $crSubDir->setOrder('ASC');
        if ($this->getCount($crSubDir) > 0) {
            $directoryAll = $this->getAll($crSubDir);
            foreach (\array_keys($directoryAll) as $i) {
                $directory = $directoryAll[$i]->getValuesDir();
                $name = $directory['name'];
                if ($dirId > 0) {
                    $level = \mb_substr_count($directory['fullpath'], '/');
                    $name = \str_repeat('- ', $level) . $name;
                }
                $result[$i] = [$directory['id'] => $name];
                if ($directory['count_subdirs'] > 0) {
                    $result[$i][]= $this->getDirListFormSelect($i);
                }
            }
        }

        return $result;
    }

    /**
     * Returns an array directories for breadcrumbs
     *
     * @param int $dirId
     * @return array
     */
    public function getDirListBreadcrumb(int $dirId): array
    {
        $result = [];

        $directoryList = $this->getDirectoryList();
        do {
            $dirObj = $directoryList[$dirId] ?? null;
            if (\is_object($dirObj)) {
                if ($dirId > 1) {
                    $result[$dirId] = $dirObj->getVar('name');
                }
                $dirId = $dirObj->getVar('parent_id');
            } else {
                $dirId = 0;
            }
        } while ($dirId > 0);

        return $result;
    }

    /**
     * Returns an array of directories
     *
     * @param int $dirId
     * @param string $sortBy
     * @param string $orderBy
     * @return array
     */
    public function getSubDirList(int $dirId, string $sortBy = 'weight ASC, id', string $orderBy = 'ASC'): array
    {
        $result = [];
        $crSubDir = new \CriteriaCompo();
        $crSubDir->add(new \Criteria('parent_id', $dirId));
        $crSubDir->setSort($sortBy);
        $crSubDir->setOrder($orderBy);
        if ($this->getCount($crSubDir) > 0) {
            $directoryAll = $this->getAll($crSubDir);
            foreach (\array_keys($directoryAll) as $i) {
                $result[$i] = $directoryAll[$i]->getValuesDir();
            }
        }

        return $result;
    }

    /**
     * Returns an array of favorite directories
     *
     * @param int $lengthName
     * @return array
     */
    public function getFavDirList(int $lengthName = 0): ?array
    {
        if (self::$favDirListCache !== null) {
            return self::$favDirListCache;
        }

        $result = [];
        if (0 === $lengthName) {
            $lengthName = 1000;
        }
        //get current user
        $userUid = 0;
        if (isset($GLOBALS['xoopsUser']) && \is_object($GLOBALS['xoopsUser'])) {
            $userUid = $GLOBALS['xoopsUser']->uid();
        }
        if ($userUid > 0) {
            $crDirectory = new \CriteriaCompo();
            $directoryCount = $this->getCount($crDirectory);
            if ($directoryCount > 0) {
                $crDirectory->setSort('name');
                $crDirectory->setOrder('asc');
                $directoryAll = $this->getAll($crDirectory);
                foreach (\array_keys($directoryAll) as $i) {
                    $dirValues = $directoryAll[$i]->getValuesDir();
                    if ($lengthName > 0) {
                        $dirValues['name'] = SysUtility::truncateHtml($dirValues['name'], $lengthName, '...', true);
                    }
                    if ((int)$dirValues['favorite_id'] > 0) {
                        $result[] = $dirValues;
                    }
                }
            }
        }
        self::$favDirListCache = $result;

        return $result;
    }

    /**
     * Reset cache
     *
     */
    public function resetFavDirListCache(): void
    {
        self::$favDirListCache = null;
    }

    /**
     * Returns an array directories
     *
     * @param int $parentId
     * @return boolean
     */
    public function setDirWeight(int $parentId): bool
    {
        if (0 == $parentId) {
            return true;
        }
        $crSubDir = new \CriteriaCompo();
        $crSubDir->add(new \Criteria('parent_id', $parentId));
        $crSubDir->setSort('weight ASC, id');
        $crSubDir->setOrder('ASC');
        if ($this->getCount($crSubDir) > 0) {
            $directoryAll = $this->getAll($crSubDir);
            $counter = 0;
            foreach (\array_keys($directoryAll) as $i) {
                $counter++;
                $directoryObj = $this->get($i);
                $directoryObj->setVar('weight', $counter);
                $this->insert($directoryObj);
                $this->setDirWeight($i);
            }
        }

        return true;

    }

    /**
     * Get list of directories (cached)
     *
     * @return array
     */
    public function getDirectoryList(): array
    {
        if (self::$directoryListCache !== null) {
            return self::$directoryListCache;
        }

        $directoryList = $this->getAll();
        self::$directoryListCache = $directoryList;

        return $directoryList;
    }

    /**
     * Reset cache
     *
     */
    public function resetDirectoryListCache(): void
    {
        self::$directoryListCache = null;
    }

}
