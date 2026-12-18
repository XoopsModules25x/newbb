<table class="outer" cellspacing="1">

    <{if isset($block.disp_mode) && $block.disp_mode == 0}>
        <tr>
            <th class="head" nowrap="nowrap"><{$smarty.const._MB_NEWBB_AUTHOR}></th>
            <th class="head" align="center" nowrap="nowrap"><{$smarty.const._MB_NEWBB_COUNT}></th>
        </tr>
        <{foreach item=author from=$block.authors|default:null key=uid }>
        <tr class="<{cycle values="even,odd"}>">
            <td><a href="<{$xoops_url}>/userinfo.php?uid=<{$uid}>" dir="auto"><{$author.name}></a></td>
            <td align="center"><{$author.count}></td>
        </tr>
    <{/foreach}>

    <{elseif isset($block.disp_mode) && $block.disp_mode == 1}>

        <{foreach item=author from=$block.authors|default:null key=uid }>
        <tr class="<{cycle values="even,odd"}>">
            <td><a href="<{$xoops_url}>/userinfo.php?uid=<{$uid}>" dir="auto"><{$author.name}></a> <{$author.count}></td>
        </tr>
    <{/foreach}>

    <{/if}>

</table>
<{if  !empty($block.indexNav)}>
    <{* irmtfan hardcode removed style="text-align:right; padding: 5px;" *}>
    <div class="pagenav">
        <a href="<{$xoops_url}>/modules/newbb/"><{$smarty.const._MB_NEWBB_VSTFRMS}></a>
    </div>
<{/if}>
