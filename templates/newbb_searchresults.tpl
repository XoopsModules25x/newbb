<div class="resultMsg"> <{$search_info}> </div>
<br>
<{if isset($results)}>
    <table class="outer" border="0" cellpadding="0" cellspacing="0" align="center" width="95%">
        <tr>
            <td>
                <table border="0" cellpadding="4" cellspacing="1" width="100%">
                    <tr class="head" align="center">
                        <td><{$smarty.const._MD_NEWBB_FORUMC}></td>
                        <td><{$smarty.const._MD_NEWBB_SUBJECT}></td>
                        <td><{$smarty.const._MD_NEWBB_AUTHOR}></td>
                        <td nowrap="nowrap"><{$smarty.const._MD_NEWBB_POSTTIME}></td>
                    </tr>
                    <{* start search results *}>
                    <{section name=i loop=$results}>
                        <{* start each result *}>
                        <tr align="center">
                            <td class="even"><a href="<{$results[i].forum_link}>" dir="auto"><{$results[i].forum_name}></a></td>
                            <{* irmtfan hardcode removed align="left" *}>
                            <td class="odd" id="align_left"><a href="<{$results[i].link}>" dir="auto"><{$results[i].title}></a></td>
                            <td class="even"><bdi dir="auto"><{$results[i].poster}></bdi></a></td>
                            <td class="odd"><{$results[i].post_time}></td>
                        </tr>
                        <{* START irmtfan add show search *}>
                        <{if $results[i].post_text }>
                            <tr align="center">
                                <td class="even"></td>
                                <td class="odd" dir="auto">
                                    <{$results[i].post_text|replace:'<blockquote>':'<blockquote dir="auto">'}>
                                </td>
                                <td class="even"></td>
                                <td class="odd"></td>
                            </tr>
                        <{/if}>
                        <{* END irmtfan add show search *}>
                        <{* end each result *}>
                    <{/section}>
                    <{* end search results *}>
                </table>
            </td>
        </tr>
        <{if $search_next|default:'' or $search_prev|default:''}>
            <tr>
                <td>
                    <table border="0" cellpadding="4" cellspacing="1" width="100%">
                        <tr class="head">
                            <{* irmtfan hardcode removed align="left" *}>
                            <td class="align_left" width="50%"><{$search_prev|default:''}> </td>
                            <td class="align_right" width="50%"> <{$search_next|default:''}></td>
                        </tr>
                    </table>
                </td>
            </tr>
        <{/if}>
    </table>
    <br>
<{elseif $lang_nomatch}>
    <div class="resultMsg"> <{$lang_nomatch}> </div>
    <br>
<{/if}>
