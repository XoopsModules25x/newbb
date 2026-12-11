<div class="newbb">
     <ol class="breadcrumb">
        <li><a href="<{$xoops_url}>/modules/<{$xoops_dirname}>/index.php"><{$smarty.const._MD_NEWBB_FORUMHOME}></a></li>
        <li><{$smarty.const._SR_SEARCH}></li>
    </ol>
</div>

<{if isset($search_info)}>
<{include file="db:newbb_searchresults.tpl" results=$results}>
<{/if}>

<form name="Search" action="<{$xoops_url}>/modules/<{$xoops_dirname}>/search.php" method="get">
  
  <div class="form-group">
    <label for="Suchbergriff"><{$smarty.const._SR_KEYWORDS}></label>
    <input type="text" name="term" value="<{$search_term}>" class="form-control" id="Suchbergriff" placeholder="Suchbegriff">
  </div>
  
  <div class="form-group">
    <label for="Typ"><{$smarty.const._SR_TYPE}></label>
      <{$andor_selection_box|replace:"<select":"<select class='form-control'"}>
  </div>
  
  <div class="form-group">
    <label for="Forum"><{$smarty.const._MD_FORUMC}></label>
    <{$forum_selection_box|replace:"<select":"<select multiple class='form-control'"}>
  </div>
  
  <div class="form-group">
    <label for="SearchIn"><{$smarty.const._SR_SEARCHIN}></label><br>
    <{$searchin_radio}>
  </div>
  
  <div class="form-group">
    <label for="Author"><{$smarty.const._MD_NEWBB_AUTHOR}></label>
    <input type="text" name="uname" value="<{$author_select}>" class="form-control" id="Suchbergriff" placeholder="<{$author_select}>">
  </div>
 
  <div class="form-group">
    <label for="SortBy"><{$smarty.const._MD_NEWBB_SORTBY}></label>
    <{$sortby_selection_box|replace:"<select":"<select class='form-control'"}>
  </div>
  
  <div class="form-group">
    <label for="Since"><{$smarty.const._MD_NEWBB_SINCE}></label>
    <{$since_selection_box|replace:"<select":"<select class='form-control'"}>
  </div>
  
  <div class="form-group">
    <label for="Startlag"><{$smarty.const._MD_NEWBB_SELECT_STARTLAG}></label>
    <input type="text" name="selectstartlag" value="<{$selectstartlag_select}>" class="form-control" id="Suchbergriff" placeholder="<{$smarty.const._MD_NEWBB_SELECT_STARTLAG_DESC}>">
  </div>
  
  <div class="form-group">
    <label for="lenght"><{$smarty.const._MD_NEWBB_SELECT_LENGTH}></label>
    <input type="text" name="selectlength" value="<{$selectlength_select}>" class="form-control" id="Suchbergriff" placeholder="<{$smarty.const._MD_NEWBB_SELECT_LENGTH}>">
  </div>
  
  <div class="form-group">
    <label for="Html"><{$smarty.const._MD_NEWBB_SELECT_HTML}></label><br>
    <{$selecthtml_radio}>
  </div>
  
  <div class="form-group">
    <label for="Tags"><{$smarty.const._MD_NEWBB_SELECT_EXCLUDE}></label><br>
    <{$selectexclude_check_box}>
  </div>
  
  <div class="form-group">
    <label for="ShowSearch"><{$smarty.const._MD_NEWBB_SHOWSEARCH}></label><br>
    <{$show_search_radio}>
  </div>
  
  <{if isset($search_rule)}>
  <p class="bg-info" style="padding: 15px"><{$smarty.const._SR_SEARCHRULE}>: <{$search_rule}></p>
  <{/if}>

    <input class="btn btn-success" type="submit" value="<{$smarty.const._MD_NEWBB_SEARCH}>" >


</form>
