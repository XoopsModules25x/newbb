<div class="newbb-viewtopic">
    <ol class="breadcrumb">
        <li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/index.php"><{$smarty.const._MD_NEWBB_FORUMHOME}></a></li>
        <li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/index.php?cat=<{$category.id}>"><{$category.title}></a></li>
        <{if isset($parentforum)}>
            <{foreach item=forum from=$parentforum|default:null}>
                <li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewforum.php?forum=<{$forum.forum_id}>"><{$forum.forum_name}></a></li>
            <{/foreach}>
        <{/if}>
        <li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewforum.php?forum=<{$forum_id}>"><{$forum_name}></a></li>
        <li class="active"><{$form_title}></li>
    </ol>
</div>


<{if isset($disclaimer)}>
    <div class="bg-success" style="padding:5px"><{$disclaimer}></div>
    <div class="clear"></div>
    <br >
<{/if}>

<{if isset($error_message)}>
    <div class="errorMsg"><{$error_message}></div>
    <div class="clear"></div>
    <br >
<{/if}>

<{if isset($post_preview)}>
<table width='100%' class='outer' cellspacing='1'>
    <tr valign="top">
        <td class="head"><{$post_preview.subject}></td>
    </tr>
    <tr valign="top">
        <td><{$post_preview.meta}><br ><br >
        <{$post_preview.content}>
        </td>
    </tr>
</table>
<div class="clear"></div>
<br >
<{/if}>

<form name="<{$form_post.name}>" id="<{$form_post.name}>" action="<{$form_post.action}>" method="<{$form_post.method}>" <{$form_post.extra}> >
<table width='100%' class='outer' cellspacing='1'>
<{foreach item=element from=$form_post.elements|default:null}>
    <{if $element.hidden !== true}>
        <tr valign="top">
            <td class="head">
            <div class="xoops-form-element-caption<{if $element.required}>-required<{/if}>">
                <span class="caption-text"><{$element.caption}></span><span class="caption-marker">*</span>
            </div>
            <{if $element.description|default:'' != ''}>
                <div class="xoops-form-element-help"><{$element.description}></div>
            <{/if}>
            </td>
            <td class="odd" style="white-space: nowrap;"><{$element.body}></td>
        </tr>
    <{/if}>
<{/foreach}>
</table>
<{foreach item=element from=$form_post.elements|default:null}>
    <{if $element.hidden === true}>
        <{$element.body}>
    <{/if}>
<{/foreach}>
</form>
<{$form_post.javascript}>
<div class="clear"></div>
<br >

<{if isset($posts_context)}>
<div class="panel panel-default">
    <div class="panel-body">
    <table width='100%' class='outer' cellspacing='1'>
    <{foreach item=post from=$posts_context|default:null}>
        <tr valign="top">
            <td class="head"><{$post.subject}></td>
        </tr>
        <tr valign="top">
            <td><{$post.meta}><br ><br >
            <{$post.content}>
            </td>
        </tr>
    <{/foreach}>
    </table>
    </div>
</div>
<{/if}>
