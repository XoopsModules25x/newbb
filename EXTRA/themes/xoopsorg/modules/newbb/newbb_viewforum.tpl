<div class="newbb">
    <ol class="breadcrumb">
        <!--<li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/index.php"><{$forum_index_title}></a></li>-->

        <li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/index.php"><{$smarty.const._MD_NEWBB_FORUMHOME}></a></li>

        <li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/index.php?cat=<{$category.id}>"><{$category.title}></a></li>

    <!-- If is subforum-->
    <{if isset($parentforum)}>
        <{foreach item=forum from=$parentforum|default:null}>
             <li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewforum.php?forum=<{$forum.forum_id}>"><{$forum.forum_name}></a></li>
        <{/foreach}>
    <{/if}>

        <li class="active"><{$forum_name}></li>
    </ol>

    <{if $viewer_level >= 1}>
        <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/newtopic.php?forum=<{$forum_id}>" title="<{$smarty.const.THEME_FORUM_NEWTOPIC}>" class="btn btn-sm btn-success"><{$smarty.const.THEME_FORUM_NEWTOPIC}></a>
    <{else}>
        <a href="<{$xoops_url}>/user.php" title="<{$smarty.const.THEME_FORUM_REGISTER}>" class="btn btn-sm btn-success"><{$smarty.const.THEME_FORUM_REGISTER}></a>
    <{/if}>

    <{if isset($forum_topictype)}><{$forum_topictype}><{/if}>

    <{if isset($forum_topicstatus)}>
        <span class="btn btn-sm btn-info"><{$forum_topicstatus}></span>
    <{else}>
        <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewforum.php?forum=<{$forum_id}>&amp;status=digest" title="<{$smarty.const._MD_NEWBB_DIGEST}>" class="btn btn-sm btn-info">
            <{$smarty.const._MD_NEWBB_DIGEST}>
        </a>
    <{/if}>

    <button data-toggle="collapse" href="#forum-search" title="<{$smarty.const.THEME_FORUM_SEARCH}>" class="btn btn-sm btn-info">
        <span class="glyphicon glyphicon-search"></span>
    </button>

    <{if isset($subforum)}>
        <{include file="db:newbb_viewforum_subforum.tpl"}>
    <{/if}>

    <!-- Forum Search -->
    <div class="row collapse forum-search" id="forum-search">
        <div class="col-sm-9 col-md-9 mb10">
            <form class="input-group" action="<{$xoops_url}>/modules/<{$xoops_dirname}>/search.php" method="get" role="search">
                <input name="term" id="term" type="text" class="form-control" placeholder="<{$smarty.const.THEME_NEWBB_SEARCH_FORUM}>">
                <input type="hidden" name="forum" id="forum" value="<{$forum_id}>">
                <input type="hidden" name="sortby" id="sortby" value="p.post_time desc">
                <input type="hidden" name="since" id="since" value="<{$forum_since}>">
                <input type="hidden" name="action" id="action" value="yes">
                <input type="hidden" name="searchin" id="searchin" value="both">
                <span class="input-group-btn">
                    <input type="submit" class="btn btn-sm btn-primary" value="<{$smarty.const.THEME_FORUM_SEARCH}>">
                </span>
            </form>
        </div>
        <div class="col-sm-3 col-md-3">
            <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/search.php" class="btn btn-sm btn-primary btn-block" title="<{$smarty.const._MD_NEWBB_ADVSEARCH}>"><{$smarty.const.THEME_FORUM_ADVSEARCH}></a>
        </div>
    </div>

<!-- Newbb topics list -->
<div class="newbb-topicslist mb10">
    <div class="newbb-topic-options row mb10">
    <div class="col-sm-8 col-md-8" style="padding-top: 10px; padding-bottom: 10px; display: block;">

        <{if $mode >= 1}>
            <form name="form_topics_admin" action="<{$xoops_url}>/modules/<{$xoops_dirname}>/action.topic.php" method="POST" onsubmit="javascript: if(window.document.form_topics_admin.op.value &lt; 1){return false;}">
                <{securityToken}>
        <{/if}>

        <{if $viewer_level >= 1}>
            <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/newtopic.php?op=add&forum=<{$forum_id}>" title="<{$smarty.const.THEME_ADD_POLL}>"><{$smarty.const.THEME_ADD_POLL}></a> |

        <{if $mode >= 1}>
            <{$smarty.const._ALL}>: <input type="checkbox" name="topic_check1" id="topic_check1" value="1" onclick="xoopsCheckAll('form_topics_admin', 'topic_check1');" >
                <select name="op">
                    <option value="0"><{$smarty.const._SELECT}></option>
                    <option value="delete"><{$smarty.const._DELETE}></option>
                        <{if $status == "pending"}>
                            <option value="approve"><{$smarty.const._MD_NEWBB_APPROVE}></option>
                            <option value="move"><{$smarty.const._MD_NEWBB_MOVE}></option>
                        <{elseif $status == "deleted"}>
                            <option value="restore"><{$smarty.const._MD_NEWBB_RESTORE}></option>
                        <{else}>
                            <option value="move"><{$smarty.const._MD_NEWBB_MOVE}></option>
                        <{/if}>
                </select>
        <input type="hidden" name="forum_id" value="<{$forum_id}>">
        <input type="submit" name="submit" value="<{$smarty.const._SUBMIT}>"> |
        <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewforum.php?forum=<{$forum_id}>" title="<{$smarty.const._MD_NEWBB_TYPE_VIEW}>"><{$smarty.const._MD_NEWBB_TYPE_VIEW}></a>

        <{else}>
            <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewforum.php?forum=<{$forum_id}>&amp;status=active#admin" title="<{$smarty.const._MD_NEWBB_TYPE_ADMIN}>"><{$smarty.const._MD_NEWBB_TYPE_ADMIN}></a> |
            <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewforum.php?forum=<{$forum_id}>&amp;status=pending#admin" title="<{$smarty.const._MD_NEWBB_TYPE_PENDING}>"><{$smarty.const._MD_NEWBB_TYPE_PENDING}></a> |
            <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewforum.php?forum=<{$forum_id}>&amp;status=deleted#admin" title="<{$smarty.const._MD_NEWBB_TYPE_DELETED}>"><{$smarty.const._MD_NEWBB_TYPE_DELETED}></a> |
            <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/moderate.php?forum=<{$forum_id}>" title="<{$smarty.const._MD_NEWBB_TYPE_SUSPEND}>"><{$smarty.const._MD_NEWBB_TYPE_SUSPEND}></a>
        <{/if}>

        <{else}>
            <{$forum_addpoll}>
        <{/if}>


        <{include file="db:newbb_viewforum_menu.tpl"}>

        <{if $mode >= 1}>
            <{$smarty.const._ALL}>: <input type="checkbox" name="topic_check" id="topic_check" value="1" onclick="xoopsCheckAll('form_topics_admin', 'topic_check');">
        <{else}>
            &nbsp;
        <{/if}>

    </div>
    <div class="generic-pagination col-sm-4 col-md-4 text-right">
        <{$forum_pagenav|replace:'form':'div'|replace:'id="xo-pagenav"':''}>
    </div>

    </div><!-- .newbb-topic-options -->
    
    
    <table class="table">
      <thead class="newbb-head">
        <tr>
          <th style="width:50%;" class="newbb-topic-title"><{$smarty.const._MD_NEWBB_TOPICS}></th>
          <th style="width:9%;" class="newbb-cat-title"><{$smarty.const._MD_NEWBB_REPLIES}></th>
          <th style="width:9%;" class="newbb-cat-title"><{$smarty.const._MD_NEWBB_VIEWS}></th>
          <th style="width:30%;" class="newbb-cat-title"><{$smarty.const._MD_NEWBB_LASTPOSTTIME}></th>
        </tr>
      </thead>
      <tbody>
          <{foreach name=loop item=topic from=$topics}>
              <tr>
                  <th>
                      <span style="display: inline; padding-right: 3px;">
                        <{if $mode >= 1}>
                            <input type="checkbox" name="topic_id[]" id="topic_id[<{$topic.topic_id}>]" value="<{$topic.topic_id}>">
                        <{else}>
                            <{$topic.topic_folder}>
                        <{/if}>
                        <!--<{$topic.topic_icon}>-->
                    </span>
                      <a class="<{if $topic.topic_read == 1 }>read-topic<{else}>new-topic<{/if}>" href="<{$xoops_url}>/modules/<{$xoops_dirname}>/<{$topic.topic_link}>" title="<{$topic.topic_excerpt}>">
                    <{$topic.topic_title}>
                    </a>
                    <span style="display: block"><{$smarty.const._MD_NEWBB_BY}> <{$topic.topic_poster}> am <{$topic.topic_time}></span>
                  </th>
                  <th style="text-align: center; font-weight: normal"><{$topic.topic_replies}></th>
                  <th style="text-align: center; font-weight: normal"><{$topic.topic_views}></th>
                  <th style="text-align: center; font-weight: normal">
                      <{$smarty.const._MD_NEWBB_BY}> <{$topic.topic_last_poster}>
                      <span style="display: block"><{$topic.topic_last_posttime}></span>
                  </th>
              </tr>
          <{/foreach}>
      </tbody>
    </table>


    <{if $mode >= 1}>
        </form>
    <{/if}>

    <{if isset($rating_enable)}>
        <!-- do do something -->
    <{else}>
        <!-- do do something -->
    <{/if}>
</div><!-- .newbb-topicslist -->

<div class="text-right generic-pagination"><{$forum_pagenav|replace:'form':'div'|replace:'id="xo-pagenav"':''}></div>


<div class="row collapse" id="forum-info">
    <div class="col-sm-6 col-md-6">
        <{foreach item=perm from=$permission_table|default:null}>
            <{$perm}>
        <{/foreach}>
    </div>

    <div class="col-sm-6 col-md-6">
        <ul class="list-unstyled">
            <li><{$img_newposts}> = <{$smarty.const._MD_NEWBB_NEWPOSTS}> (<{$img_hotnewposts}> = <{$smarty.const._MD_NEWBB_MORETHAN}>)</li>
            <li><{$img_folder}> = <{$smarty.const._MD_NEWBB_NONEWPOSTS}> (<{$img_hotfolder}> = <{$smarty.const._MD_NEWBB_MORETHAN2}>)</li>
            <li><{$img_locked}> = <{$smarty.const._MD_NEWBB_TOPICLOCKED}></li>
            <li><{$img_sticky}> = <{$smarty.const._MD_NEWBB_TOPICSTICKY}></li>
            <li><{$img_digest}> = <{$smarty.const._MD_NEWBB_TOPICDIGEST}></li>
            <li><{$img_poll}> = <{$smarty.const._MD_NEWBB_TOPICHASPOLL}></li>
        </ul>
    </div>
</div>

<{if isset($online)}>
    <{include file="db:newbb_online.tpl"}>
<{/if}>

<a title="NewBB" href="https://www.simple-xoops.de" class="btn btn-xs btn-success">NewBB Version  <{$version}></a>
<{if isset($rss_button)}>
    <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/rss.php?f=<{$forum_id}>" target="_blank" title="RSS FEED">
        <{$rss_button}>
    </a>
<{/if}>
<{include file='db:newbb_notification_select.tpl'}>
</div><!-- .newbb -->
