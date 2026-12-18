<ul class="list-unstyled">
    <{foreach item=topic from=$block.topics|default:null}>
        <li><{$topic.time}> &nbsp; <a href="<{$topic.seo_topic_url}>"><{$topic.title}></a> &nbsp;(<{$topic.topic_poster}>)</li>
    <{/foreach}>
</ul>
<!--
<table class="outer" cellspacing="1">
    <{if $block.disp_mode == 0}>
        <tr>
            <th class="head" nowrap="nowrap"><{$smarty.const._MB_NEWBB_FORUM}></th>
            <th class="head" nowrap="nowrap"><{$smarty.const._MB_NEWBB_TOPIC}></th>
            <th class="head" align="center" nowrap="nowrap"><{$smarty.const._MB_NEWBB_RPLS}></th>
            <th class="head" align="center" nowrap="nowrap"><{$smarty.const._MB_NEWBB_VIEWS}></th>
            <th class="head" align="center" nowrap="nowrap"><{$smarty.const._MB_NEWBB_LPOST}></th>
        </tr>
        <{foreach item=topic from=$block.topics|default:null}>
        <tr class="<{cycle values="even,odd"}>">
            <td><a href="<{$topic.seo_forum_url}>"><{$topic.forum_name}></a></td>
            <td><a href="<{$topic.seo_topic_url}>"><{$topic.title}></a></td>
            <td align="center"><{$topic.replies}></td>
            <td align="center"><{$topic.views}></td>
            <td class="align_right"><{$topic.time}><br><{$topic.topic_poster}>&nbsp;<a href="<{$topic.seo_url}>"><{$topic.topic_page_jump}></a></td>
        </tr>
    <{/foreach}>

    <{elseif $block.disp_mode == 1}>
        <tr>
            <th class="head" nowrap="nowrap"><{$smarty.const._MB_NEWBB_TOPIC}></th>
            <th class="head" align="center" nowrap="nowrap"><{$smarty.const._MB_NEWBB_RPLS}></th>
            <th class="head" align="center" nowrap="nowrap"><{$smarty.const._MB_NEWBB_LPOST}></th>
        </tr>
        <{foreach item=topic from=$block.topics|default:null}>
        <tr class="<{cycle values="even,odd"}>">
            <td><a href="<{$topic.seo_topic_url}>"><{$topic.title}></a></td>
            <td align="center"><{$topic.replies}></td>
  
            <td class="align_right"><{$topic.time}><br><{$topic.topic_poster}>&nbsp;<a href="<{$topic.seo_url}>"><{$topic.topic_page_jump}></a></td>
        </tr>
    <{/foreach}>

    <{elseif $block.disp_mode == 2}>

        <{foreach item=topic from=$block.topics|default:null}>
        <tr class="<{cycle values="even,odd"}>">

            <td><a href="<{$topic.seo_url}>"><{$topic.title}></a></td>
        </tr>
    <{/foreach}>

    <{/if}>

</table>
--><!--
<{if $block.indexNav}>
 
    <div class="pagenav">
        
        <a href="<{$block.seo_top_allposts}>"><{$smarty.const._MB_NEWBB_ALLPOSTS}></a> |
        <a href="<{$block.seo_top_alltopics}>"><{$smarty.const._MB_NEWBB_ALLTOPICS}></a> |
        <a href="<{$block.seo_top_allforums}>"><{$smarty.const._MB_NEWBB_VSTFRMS}></a>
    </div>
<{/if}>-->
