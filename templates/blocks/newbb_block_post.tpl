<table class="outer" cellspacing="1">
    <{if $block.disp_mode == 0}>
        <tr>
            <th class="head" nowrap="nowrap"><{$smarty.const._MB_NEWBB_FORUM}></th>
            <th class="head" nowrap="nowrap"><{$smarty.const._MB_NEWBB_TITLE}></th>
            <th class="head" align="center" nowrap="nowrap"><{$smarty.const._MB_NEWBB_AUTHOR}></th>
        </tr>
        <{foreach item=topic from=$block.topics|default:null}>
        <tr class="<{cycle values="even,odd"}>">
            <{* irmtfan remove hardcoded html in URLs  *}>
            <td><a href="<{$topic.seo_forum_url}>" dir="auto"><{$topic.forum_name}></a></td>
            <td><a href="<{$topic.seo_url}>" dir="auto"><{$topic.title}></a></td>
            <{* irmtfan hardcode removed align="right" *}>
            <td class="align_right"><{$topic.time}><br><bdi dir="auto"><{$topic.topic_poster}></bdi></td>
        </tr>
    <{/foreach}>

    <{elseif $block.disp_mode == 1}>
        <tr>
            <th class="head" nowrap="nowrap"><{$smarty.const._MB_NEWBB_TOPIC}></th>
            <th class="head" align="center" nowrap="nowrap"><{$smarty.const._MB_NEWBB_AUTHOR}></th>
        </tr>
        <{foreach item=topic from=$block.topics|default:null}>
        <tr class="<{cycle values="even,odd"}>">
            <{* irmtfan remove hardcoded html in URLs  *}>
            <td><a href="<{$topic.seo_url}>" dir="auto"><{$topic.title}></a></td>
            <{* irmtfan hardcode removed align="right" *}>
            <td class="align_right"><{$topic.time}><br><bdi dir="auto"><{$topic.topic_poster}></bdi></td>
        </tr>
    <{/foreach}>

    <{elseif $block.disp_mode == 2}>

        <{foreach item=topic from=$block.topics|default:null}>
        <tr class="<{cycle values="even,odd"}>">
            <{* irmtfan remove hardcoded html in URLs  *}>
            <td><a href="<{$topic.seo_url}>" dir="auto"><{$topic.title}></a></td>
        </tr>
    <{/foreach}>

    <{else}>
        <tr>
            <td>
                <{foreach item=topic from=$block.topics|default:null}>
                <div><strong><a href="<{$topic.seo_url}>" dir="auto"><{$topic.title}></a></strong></div>
                <div>
                    <a href="<{$topic.seo_forum_url}>" dir="auto"><{$topic.forum_name}></a> |
                    <bdi dir="auto"><{$topic.topic_poster}></bdi> | <{$topic.time}>
                </div>
                <div style="padding: 5px 0 10px 0;" dir="auto"><{$topic.post_text|regex_replace:'~<blockquote(?=[\s>])(?!(?:[^>"\x27]|"[^"]*"|\x27[^\x27]*\x27)*\sdir[\s=/>])~i':'$0 dir="auto"'}></div>
                <{/foreach}>
            </td>
        </tr>
    <{/if}>

</table>

<{if $block.indexNav}>
    <{* irmtfan hardcode removed style="text-align:right; padding: 5px;" *}>
    <div class="pagenav">
        <{* irmtfan remove hardcoded html in URLs  *}>
        <a href="<{$block.seo_top_allposts}>"><{$smarty.const._MB_NEWBB_ALLPOSTS}></a> |
        <a href="<{$block.seo_top_allforums}>"><{$smarty.const._MB_NEWBB_VSTFRMS}></a>
    </div>
<{/if}>
