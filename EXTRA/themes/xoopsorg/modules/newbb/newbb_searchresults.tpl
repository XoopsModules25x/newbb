<{if isset($results)}>
<p style="padding: 15px" class="bg-success"><{$search_info}></p>
<br >

 <table class="table">
      <thead class="newbb-head">
        <tr>
          <th style="width:30%;" class="newbb-topic-title"><{$smarty.const._MD_FORUMC}></th>
          <th style="width:50%;" class="newbb-cat-title"><{$smarty.const._MD_NEWBB_SUBJECT}></th>
          <th style="width:20%;" class="newbb-cat-title"><{$smarty.const._MD_NEWBB_AUTHOR}></th>

        </tr>
      </thead>
      <tbody>
          <{section name=i loop=$results}>
          <tr>
              <th>
                  <{$results[i].forum_name}>
              </th>
              <th>
                  <a href="<{$results[i].link}>"><{$results[i].title}></a>
                  <{if $results[i].post_text }>
                      <div style="display: block">
                          <{$results[i].post_text}>
                      </div>
                  <{/if}>
              </th>
              <th><{$results[i].poster}>
                  <span style="display: block"><{$results[i].post_time}></span>
              </th>
          </tr>
          <{/section}>
      </tbody>
</table>

<br >
<{elseif $lang_nomatch}>
<p style="padding: 15px" class="bg-danger"><{$search_info}></p>
<br >
<{/if}>
