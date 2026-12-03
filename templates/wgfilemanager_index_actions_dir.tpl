<div class="btn-group btn-group-sm" role="group" aria-label="group_view">
    <a class='btn btn-outline-primary' href='index.php?op=list&dir_id=<{$dir.id|default:false}>' title='<{$smarty.const._MD_WGFILEMANAGER_DIRECTORY_GOTO}>'><img src="<{$wgfilemanager_icon_bi_url}>search.svg" alt="<{$smarty.const._MD_WGFILEMANAGER_DIRECTORY_GOTO}>" ></a>
    <{if $permEditDir|default:false}>
        <a class='btn btn-sm btn-outline-primary' href='directory.php?op=new&parent_id=<{$dir.id}><{$params|default:''}>' title='<{$smarty.const._MD_WGFILEMANAGER_DIRECTORY_ADD}>'><img src="<{$wgfilemanager_icon_bi_url}>folder-plus.svg" alt="<{$smarty.const._MD_WGFILEMANAGER_DIRECTORY_ADD}>" ></a>
    <{/if}>
    <{if $useFavorites|default:false && $userUid|default:0 > 0}>
        <{if $dir.favorite_id > 0}>
            <a class='btn btn-sm btn-outline-primary' href='directory.php?op=favorite_unpin&id=<{$dir.id}>&parent_id=<{$dir.parent_id}>&favorite_id=<{$dir.favorite_id}>&XOOPS_TOKEN_REQUEST=<{$securityToken|default:''}><{$params|default:''}>' title='<{$smarty.const._MD_WGFILEMANAGER_FAVORITE_UNPIN}>'><img src="<{$wgfilemanager_icon_bi_url}>pin.svg" alt="<{$smarty.const._MD_WGFILEMANAGER_FAVORITE_UNPIN}>" ></a>
        <{else}>
            <a class='btn btn-sm btn-outline-primary' href='directory.php?op=favorite_pin&id=<{$dir.id}>&parent_id=<{$dir.parent_id}>&favorite_id=<{$dir.favorite_id}>&XOOPS_TOKEN_REQUEST=<{$securityToken|default:''}><{$params|default:''}>' title='<{$smarty.const._MD_WGFILEMANAGER_FAVORITE_PIN}>'><img src="<{$wgfilemanager_icon_bi_url}>pin-angle.svg" alt="<{$smarty.const._MD_WGFILEMANAGER_FAVORITE_PIN}>" ></a>
        <{/if}>
    <{/if}>
</div>
<{if $permEditDir|default:false || $showBtnBack|default:false}>
    <div class="btn-group btn-group-sm" role="group" aria-label="group_view">
        <{if $permEditDir|default:false}>
            <a class="btn btn-sm btn-outline-primary" href='directory.php?op=edit&id=<{$dir.id}><{$params|default:''}>' title='<{$smarty.const._EDIT}>'><img src="<{$wgfilemanager_icon_bi_url}>pencil-square.svg" alt="<{$smarty.const._EDIT}>" ></a>
            <a class="btn btn-sm btn-outline-danger" href='directory.php?op=delete&id=<{$dir.id}><{$params|default:''}>' title='<{$smarty.const._DELETE}>'><img src="<{$wgfilemanager_icon_bi_url}>trash.svg" alt="<{$smarty.const._DELETE}>" ></a>
        <{/if}>
        <{if $showBtnBack|default:false}>
            <a class='btn btn-sm btn-outline-primary' href='index.php?op=list&dir_id=<{$dir.id}><{$params|default:''}>' title='<{$smarty.const._BACK}>'><img src="<{$wgfilemanager_icon_bi_url}>arrow-return-left.svg" alt="<{$smarty.const._BACK}>" ></a>
        <{/if}>
    </div>
<{/if}>
