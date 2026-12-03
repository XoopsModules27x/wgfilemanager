<{if $countFavlist|default:0 > 0}>
    <ul style="list-style-type: none;padding:0 0;">
        <li class="wgf-dirlist nav-link">
            <a class='wgf-favlist-link' href='#' title='<{$smarty.const._MD_WGFILEMANAGER_FAVORITE}>'><i class="bi-pin-angle"></i><{$smarty.const._MD_WGFILEMANAGER_FAVORITE}></a>
        </li>
        <li class="wgf-dirlist nav-link">
            <ul style="list-style-type: none;padding:0 0;">
                <{foreach item=favdir from=$fav_list.dirs name=favdir}>
                    <li class="wgf-favlist d-flex mb-2 nav-link">
                        <div class="p-2"><a class='wgf-favlist-link' href='<{$wgfilemanager_url}>/index.php?op=list&dir_id=<{$favdir.id}>' title='<{$favdir.name}>'><i class="bi-folder"></i><{$favdir.name}></a></div>
                        <div class="ms-auto p-2"><a class='' href='<{$wgfilemanager_url}>/directory.php?op=favorite_unpin&id=<{$favdir.id}>&favorite_id=<{$favdir.favorite_id}>&parent_id=<{$favdir.parent_id}>&XOOPS_TOKEN_REQUEST=<{$securityToken|default:''}>' title='<{$smarty.const._MD_WGFILEMANAGER_FAVORITE_UNPIN}>'><i class="bi-pin wgf-pin"></i></a></div>
                    </li>
                <{/foreach}>
                <{foreach item=favfile from=$fav_list.files name=favfile}>
                    <li class="wgf-favlist d-flex mb-2 nav-link">
                        <div class="p-2"><a class='wgf-favlist-link' href='<{$wgfilemanager_url}>/file.php?op=show&file_id=<{$favfile.id}>&dir_id=<{$favfile.directory_id}>' title='<{$favfile.name}>'><i class="bi-file-earmark"></i><{$favfile.name}></a></div>
                        <div class="ms-auto p-2"><a class='' href='<{$wgfilemanager_url}>/file.php?op=favorite_unpin&file_id=<{$favfile.id}>&favorite_id=<{$favfile.favorite_id}>&XOOPS_TOKEN_REQUEST=<{$securityToken|default:''}>' title='<{$smarty.const._MD_WGFILEMANAGER_FAVORITE_UNPIN}>'><i class="bi-pin wgf-pin"></i></a></div>
                    </li>
                <{/foreach}>
            </ul>
        </li>
    </ul>
<{/if}>

