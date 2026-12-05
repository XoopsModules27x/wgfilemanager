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
 * @since        1.0
 * @min_xoops    2.5.9
 * @author       Goffy - Wedega - Email:webmaster@wedega.com - Website:https://xoops.wedega.com
 */

defined('XOOPS_ROOT_PATH') || exit('Restricted access');

use XoopsModules\Wgfilemanager;


/**
 * Class Object Handler Favorite
 */
class FavoriteHandler extends \XoopsPersistableObjectHandler
{
    /** @var array|null */
    private static ?array $favoriteListuserCache = null;
    /**
     * Constructor
     *
     * @param \XoopsDatabase $db
     */
    public function __construct(\XoopsDatabase $db)
    {
        parent::__construct($db, 'wgfilemanager_favorite', Favorite::class, 'id', 'extension');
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
     * Get Count File in the database
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return int
     */
    public function getCountFavorite(int $start = 0, int $limit = 0, string $sort = 'id', string $order = 'ASC'): int
    {
        $crCountFavorite = new \CriteriaCompo();
        $crCountFavorite = $this->getFavoriteCriteria($crCountFavorite, $start, $limit, $sort, $order);
        return $this->getCount($crCountFavorite);
    }

    /**
     * Get All Favorite in the database
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return array
     */
    public function getAllFavorite(int $start = 0, int $limit = 0, string $sort = 'id', string $order = 'ASC'): array
    {
        $crAllFavorite = new \CriteriaCompo();
        $crAllFavorite = $this->getFavoriteCriteria($crAllFavorite, $start, $limit, $sort, $order);
        return $this->getAll($crAllFavorite);
    }

    /**
     * Get Criteria Favorite
     * @param        $crFavorite
     * @param int $start
     * @param int $limit
     * @param string $sort
     * @param string $order
     * @return \CriteriaCompo
     */
    private function getFavoriteCriteria($crFavorite, int $start, int $limit, string $sort, string $order): \CriteriaCompo
    {
        $crFavorite->setStart($start);
        $crFavorite->setLimit($limit);
        $crFavorite->setSort($sort);
        $crFavorite->setOrder($order);
        return $crFavorite;
    }

    /**
     * Get list of favorites
     *
     * @return array
     */
    public function getFavoriteData(): array
    {
        if (self::$favoriteListuserCache !== null) {
            return self::$favoriteListuserCache;
        }

        $ret = [];

        $helper  = \XoopsModules\Wgfilemanager\Helper::getInstance();
        $favoriteHandler  = $helper->getHandler('Favorite');

        //get data for current user
        if (isset($GLOBALS['xoopsUser']) && \is_object($GLOBALS['xoopsUser'])) {
            $userUid = $GLOBALS['xoopsUser']->uid();
            $crFavorite = new \CriteriaCompo();
            $crFavorite->add(new \Criteria('submitter', $userUid));
            if ($favoriteHandler->getCount($crFavorite) > 0) {
                $favoriteAll = $favoriteHandler->getAll($crFavorite);
                foreach (\array_keys($favoriteAll) as $i) {
                    $dirId = $favoriteAll[$i]->getVar('directory_id');
                    $fileId = $favoriteAll[$i]->getVar('file_id');
                    if ($dirId > 0) {
                        $ret['dir_favorite_id'][$dirId] = $i;
                    }
                    if ($fileId > 0) {
                        $ret['file_favorite_id'][$fileId] = $i;
                    }
                }
            }
        }

        self::$favoriteListuserCache = $ret;

        return $ret;
    }
}
