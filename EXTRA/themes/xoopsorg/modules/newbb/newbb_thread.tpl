<style>
    #forum-more-info-<{$topic_post.post_id}>{display: none}
</style>
<script>
    $( document ).ready(function() {
        $( "#forum-show-more-<{$topic_post.post_id}>" ).click(function() {
          $( "#forum-more-info-<{$topic_post.post_id}>" ).toggle("slow");
        });
    });
</script>
<div class="post-body" style="">
    <div class="post-profile-mob-vis">
        <div style="float: left; ">
        <h4><{$topic_post.poster.link}></h4>
        <span><{$topic_post.poster.rank.title}></span>
        </div>
        <div style="float: left; position: relative; <{if $topic_post.poster.rank.title}> top:10px; <{else}>top:1px;  <{/if}> left:84px; width: 200px; font-size: 12px;">
        <{$smarty.const._MD_NEWBB_POSTEDON}><{$topic_post.post_date}>
        </div>
    </div>
    <dl class="post-profile post-profile-mob">
        <dt>
            <!--AAAAAAHTUNG BEI Produktiv das entfernen -->
            <!--<img style="max-width: 72px;" src="<{$xoops_upload_url}>/avatars/blank.gif" alt="<{$topic_post.poster.name}>" class="img-circle img-responsive img-thumbnail">-->

            <{if $topic_post.poster.avatar != "blank.gif"}>
            <img style="max-width: 72px;" src="<{$xoops_upload_url}>/<{$topic_post.poster.avatar}>" alt="<{$topic_post.poster.name}>" class="img-circle img-responsive img-thumbnail">
               <{else}>
            <img style="max-width: 72px;" src="<{$xoops_upload_url}>/avatars/blank.gif" alt="<{$topic_post.poster.name}>" class="img-circle img-responsive img-thumbnail">
            <{/if}>

        </dt>
        <dd>
            <{$topic_post.poster.link}>
            <{if $topic_post.poster.status}><{$topic_post.poster.status}><{/if}>
            <a id="forum-show-more-<{$topic_post.post_id}>" style="display: block; cursor: pointer;">(Show more)</a>
        </dd>
        <div id="forum-more-info-<{$topic_post.post_id}>">
        <dd>
            <{$topic_post.poster.rank.title}>
        </dd>
        <dd>
            <{$smarty.const._MD_NEWBB_POSTS}>:
            <{if $topic_post.poster.posts >= 0}>
                <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewpost.php?uid=<{$topic_post.poster.uid}>" title="<{$smarty.const._ALL}>">
                    <{$topic_post.poster.posts}>
                </a>
            <{else}>
                0
            <{/if}>
        </dd>
        <dd>
            Since: <{$topic_post.poster.regdate|substr:0:10}>
        </dd>
        <{if $xoops_isadmin && $topic_post.poster_ip}>
            <dd>
                 IP: <a href="https://www.whois.sc/<{$topic_post.poster_ip}>" target="_blank"><{$topic_post.poster_ip}></a>
            </dd>
        <{/if}>
        </div>
    </dl>
    <div class="post-text post-text-mob">
        <{if $topic_post.post_id > 0}>
           <span style="position: absolute; right: 25px;">
               <a style="color: #666666; font-size: 12px" id="<{$forum_post_prefix}><{$topic_post.post_id}>" href="<{$xoops_url}>/modules/<{$xoops_dirname}>/viewtopic.php?post_id=<{$topic_post.post_id}>#<{$topic_post.post_id}>">#<{$topic_post.post_no}></a>
           </span>
        <{/if}>
        <h4><{$topic_post.post_title}></h4>
        <small class="post-datetime post-profile-mob"><{$topic_post.post_date}></small>
        <{$topic_post.post_text}>
        <{if $topic_post.post_signature}>
            <div style="position: relative; margin-top: 5px; bottom:0px; right: 15px; text-align: right; font-style: italic; clear: both; border-top:1px solid #eeeeee; padding: 10px 0 0 0;">
                <{$topic_post.post_signature}>
            </div>
        <{/if}>

        <div style="position: relative; bottom:0px; right: 15px; padding-top: 15px; text-align: right; clear: both">
            <{if $mode >= 1 && $topic_post.poster.uid >= -1}>
                <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/action.post.php?post_id=<{$topic_post.post_id}>&amp;op=split&amp;mode=1" title="<{$smarty.const._MD_NEWBB_SPLIT_ONE}>">
                    <{$smarty.const._MD_NEWBB_SPLIT_ONE}>
                </a>

                <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/action.post.php?post_id=<{$topic_post.post_id}>&amp;op=split&amp;mode=2" title="<{$smarty.const._MD_NEWBB_SPLIT_TREE}>">
                    <{$smarty.const._MD_NEWBB_SPLIT_TREE}>
                </a>

                <a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/action.post.php?post_id=<{$topic_post.post_id}>&amp;op=split&amp;mode=3" title="<{$smarty.const._MD_NEWBB_SPLIT_ALL}>">
                    <{$smarty.const._MD_NEWBB_SPLIT_ALL}>
                </a>
                    <input type="checkbox" name="post_id[]" id="post_id[<{$topic_post.post_id}>]" value="<{$topic_post.post_id}>">
            <{else}>
                <{if $topic_post.thread_buttons}>

                        <{foreach item=btn from=$topic_post.thread_buttons|default:null}>
                            <a class="btn btn-primary btn-xs" href="<{$btn.link}>&amp;post_id=<{$topic_post.post_id}>" title="<{$btn.name}>"><{$btn.image}></a>
                        <{/foreach}>
                <{/if}>
            <{/if}>
            <a class="btn btn-success btn-xs" href="#threadtop" title="<{$smarty.const._MD_NEWBB_TOP}>"><span class="glyphicon glyphicon-circle-arrow-up"></span></a>
        </div>
    </div>


</div>
