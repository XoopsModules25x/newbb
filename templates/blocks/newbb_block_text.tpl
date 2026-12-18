<{foreach item=topic from=$block.topics|default:null}>
<div><strong><a href="<{$xoops_url}>/modules/newbb/viewtopic.php?forum=<{$topic.forum_id}>&amp;post_id=<{$topic.post_id}>#forumpost<{$topic.post_id}>" dir="auto"><{$topic.title}></a></strong></div>
<div>
<a href="<{$xoops_url}>/modules/newbb/viewforum.php?forum=<{$topic.forum_id}>" dir="auto"><{$topic.forum_name}></a>
<bdi dir="auto"><{$topic.topic_poster}></bdi> <{$topic.time}>
</div>
<div style="padding: 5px 0 10px 0;" dir="auto"><{$topic.post_text|regex_replace:'~<blockquote(?=[\s>])(?!(?:[^>"\x27]|"[^"]*"|\x27[^\x27]*\x27)*\sdir[\s=/>])~i':'$0 dir="auto"'}></div>
<{/foreach}>

<{if $block.indexNav}>
<{* irmtfan hardcode removed style="text-align:right; padding: 5px;" *}>
<div class="pagenav">
<a href="<{$xoops_url}>/modules/newbb/viewpost.php"><{$smarty.const._MB_NEWBB_ALLPOSTS}></a> |
<a href="<{$xoops_url}>/modules/newbb/"><{$smarty.const._MB_NEWBB_VSTFRMS}></a>
</div>
<{/if}>
