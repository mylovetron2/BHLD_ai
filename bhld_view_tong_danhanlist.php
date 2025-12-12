<?php
namespace PHPMaker2020\projectBHLD;

// Autoload
include_once "autoload.php";

// Session
if (session_status() !== PHP_SESSION_ACTIVE)
	\Delight\Cookie\Session::start(Config("COOKIE_SAMESITE")); // Init session data

// Output buffering
ob_start();
?>
<?php

// Write header
WriteHeader(FALSE);

// Create page object
$bhld_view_tong_danhan_list = new bhld_view_tong_danhan_list();

// Run the page
$bhld_view_tong_danhan_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$bhld_view_tong_danhan_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$bhld_view_tong_danhan_list->isExport()) { ?>
<script>
var fbhld_view_tong_danhanlist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	fbhld_view_tong_danhanlist = currentForm = new ew.Form("fbhld_view_tong_danhanlist", "list");
	fbhld_view_tong_danhanlist.formKeyCountName = '<?php echo $bhld_view_tong_danhan_list->FormKeyCountName ?>';
	loadjs.done("fbhld_view_tong_danhanlist");
});
var fbhld_view_tong_danhanlistsrch;
loadjs.ready("head", function() {

	// Form object for search
	fbhld_view_tong_danhanlistsrch = currentSearchForm = new ew.Form("fbhld_view_tong_danhanlistsrch");

	// Dynamic selection lists
	// Filters

	fbhld_view_tong_danhanlistsrch.filterList = <?php echo $bhld_view_tong_danhan_list->getFilterList() ?>;
	loadjs.done("fbhld_view_tong_danhanlistsrch");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$bhld_view_tong_danhan_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($bhld_view_tong_danhan_list->TotalRecords > 0 && $bhld_view_tong_danhan_list->ExportOptions->visible()) { ?>
<?php $bhld_view_tong_danhan_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($bhld_view_tong_danhan_list->ImportOptions->visible()) { ?>
<?php $bhld_view_tong_danhan_list->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($bhld_view_tong_danhan_list->SearchOptions->visible()) { ?>
<?php $bhld_view_tong_danhan_list->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($bhld_view_tong_danhan_list->FilterOptions->visible()) { ?>
<?php $bhld_view_tong_danhan_list->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$bhld_view_tong_danhan_list->renderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if (!$bhld_view_tong_danhan_list->isExport() && !$bhld_view_tong_danhan->CurrentAction) { ?>
<form name="fbhld_view_tong_danhanlistsrch" id="fbhld_view_tong_danhanlistsrch" class="form-inline ew-form ew-ext-search-form" action="<?php echo CurrentPageName() ?>">
<div id="fbhld_view_tong_danhanlistsrch-search-panel" class="<?php echo $bhld_view_tong_danhan_list->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="bhld_view_tong_danhan">
	<div class="ew-extended-search">
<div id="xsr_<?php echo $bhld_view_tong_danhan_list->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
	<div class="ew-quick-search input-group">
		<input type="text" name="<?php echo Config("TABLE_BASIC_SEARCH") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?php echo HtmlEncode($bhld_view_tong_danhan_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo HtmlEncode($Language->phrase("Search")) ?>">
		<input type="hidden" name="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?php echo HtmlEncode($bhld_view_tong_danhan_list->BasicSearch->getType()) ?>">
		<div class="input-group-append">
			<button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?php echo $Language->phrase("SearchBtn") ?></button>
			<button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?php echo $bhld_view_tong_danhan_list->BasicSearch->getTypeNameShort() ?></span></button>
			<div class="dropdown-menu dropdown-menu-right">
				<a class="dropdown-item<?php if ($bhld_view_tong_danhan_list->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?php echo $Language->phrase("QuickSearchAuto") ?></a>
				<a class="dropdown-item<?php if ($bhld_view_tong_danhan_list->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?php echo $Language->phrase("QuickSearchExact") ?></a>
				<a class="dropdown-item<?php if ($bhld_view_tong_danhan_list->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?php echo $Language->phrase("QuickSearchAll") ?></a>
				<a class="dropdown-item<?php if ($bhld_view_tong_danhan_list->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?php echo $Language->phrase("QuickSearchAny") ?></a>
			</div>
		</div>
	</div>
</div>
	</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $bhld_view_tong_danhan_list->showPageHeader(); ?>
<?php
$bhld_view_tong_danhan_list->showMessage();
?>
<?php if ($bhld_view_tong_danhan_list->TotalRecords > 0 || $bhld_view_tong_danhan->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($bhld_view_tong_danhan_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> bhld_view_tong_danhan">
<?php if (!$bhld_view_tong_danhan_list->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$bhld_view_tong_danhan_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $bhld_view_tong_danhan_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $bhld_view_tong_danhan_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
<form name="fbhld_view_tong_danhanlist" id="fbhld_view_tong_danhanlist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="bhld_view_tong_danhan">
<div id="gmp_bhld_view_tong_danhan" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($bhld_view_tong_danhan_list->TotalRecords > 0 || $bhld_view_tong_danhan_list->isGridEdit()) { ?>
<table id="tbl_bhld_view_tong_danhanlist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$bhld_view_tong_danhan->RowType = ROWTYPE_HEADER;

// Render list options
$bhld_view_tong_danhan_list->renderListOptions();

// Render list options (header, left)
$bhld_view_tong_danhan_list->ListOptions->render("header", "left");
?>
<?php if ($bhld_view_tong_danhan_list->mavt->Visible) { // mavt ?>
	<?php if ($bhld_view_tong_danhan_list->SortUrl($bhld_view_tong_danhan_list->mavt) == "") { ?>
		<th data-name="mavt" class="<?php echo $bhld_view_tong_danhan_list->mavt->headerCellClass() ?>"><div id="elh_bhld_view_tong_danhan_mavt" class="bhld_view_tong_danhan_mavt"><div class="ew-table-header-caption"><?php echo $bhld_view_tong_danhan_list->mavt->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="mavt" class="<?php echo $bhld_view_tong_danhan_list->mavt->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $bhld_view_tong_danhan_list->SortUrl($bhld_view_tong_danhan_list->mavt) ?>', 1);"><div id="elh_bhld_view_tong_danhan_mavt" class="bhld_view_tong_danhan_mavt">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $bhld_view_tong_danhan_list->mavt->caption() ?></span><span class="ew-table-header-sort"><?php if ($bhld_view_tong_danhan_list->mavt->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($bhld_view_tong_danhan_list->mavt->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($bhld_view_tong_danhan_list->tenvt->Visible) { // tenvt ?>
	<?php if ($bhld_view_tong_danhan_list->SortUrl($bhld_view_tong_danhan_list->tenvt) == "") { ?>
		<th data-name="tenvt" class="<?php echo $bhld_view_tong_danhan_list->tenvt->headerCellClass() ?>"><div id="elh_bhld_view_tong_danhan_tenvt" class="bhld_view_tong_danhan_tenvt"><div class="ew-table-header-caption"><?php echo $bhld_view_tong_danhan_list->tenvt->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="tenvt" class="<?php echo $bhld_view_tong_danhan_list->tenvt->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $bhld_view_tong_danhan_list->SortUrl($bhld_view_tong_danhan_list->tenvt) ?>', 1);"><div id="elh_bhld_view_tong_danhan_tenvt" class="bhld_view_tong_danhan_tenvt">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $bhld_view_tong_danhan_list->tenvt->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($bhld_view_tong_danhan_list->tenvt->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($bhld_view_tong_danhan_list->tenvt->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($bhld_view_tong_danhan_list->dvt->Visible) { // dvt ?>
	<?php if ($bhld_view_tong_danhan_list->SortUrl($bhld_view_tong_danhan_list->dvt) == "") { ?>
		<th data-name="dvt" class="<?php echo $bhld_view_tong_danhan_list->dvt->headerCellClass() ?>"><div id="elh_bhld_view_tong_danhan_dvt" class="bhld_view_tong_danhan_dvt"><div class="ew-table-header-caption"><?php echo $bhld_view_tong_danhan_list->dvt->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="dvt" class="<?php echo $bhld_view_tong_danhan_list->dvt->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $bhld_view_tong_danhan_list->SortUrl($bhld_view_tong_danhan_list->dvt) ?>', 1);"><div id="elh_bhld_view_tong_danhan_dvt" class="bhld_view_tong_danhan_dvt">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $bhld_view_tong_danhan_list->dvt->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($bhld_view_tong_danhan_list->dvt->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($bhld_view_tong_danhan_list->dvt->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($bhld_view_tong_danhan_list->count_mavt->Visible) { // count_mavt ?>
	<?php if ($bhld_view_tong_danhan_list->SortUrl($bhld_view_tong_danhan_list->count_mavt) == "") { ?>
		<th data-name="count_mavt" class="<?php echo $bhld_view_tong_danhan_list->count_mavt->headerCellClass() ?>"><div id="elh_bhld_view_tong_danhan_count_mavt" class="bhld_view_tong_danhan_count_mavt"><div class="ew-table-header-caption"><?php echo $bhld_view_tong_danhan_list->count_mavt->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="count_mavt" class="<?php echo $bhld_view_tong_danhan_list->count_mavt->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $bhld_view_tong_danhan_list->SortUrl($bhld_view_tong_danhan_list->count_mavt) ?>', 1);"><div id="elh_bhld_view_tong_danhan_count_mavt" class="bhld_view_tong_danhan_count_mavt">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $bhld_view_tong_danhan_list->count_mavt->caption() ?></span><span class="ew-table-header-sort"><?php if ($bhld_view_tong_danhan_list->count_mavt->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($bhld_view_tong_danhan_list->count_mavt->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$bhld_view_tong_danhan_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($bhld_view_tong_danhan_list->ExportAll && $bhld_view_tong_danhan_list->isExport()) {
	$bhld_view_tong_danhan_list->StopRecord = $bhld_view_tong_danhan_list->TotalRecords;
} else {

	// Set the last record to display
	if ($bhld_view_tong_danhan_list->TotalRecords > $bhld_view_tong_danhan_list->StartRecord + $bhld_view_tong_danhan_list->DisplayRecords - 1)
		$bhld_view_tong_danhan_list->StopRecord = $bhld_view_tong_danhan_list->StartRecord + $bhld_view_tong_danhan_list->DisplayRecords - 1;
	else
		$bhld_view_tong_danhan_list->StopRecord = $bhld_view_tong_danhan_list->TotalRecords;
}
$bhld_view_tong_danhan_list->RecordCount = $bhld_view_tong_danhan_list->StartRecord - 1;
if ($bhld_view_tong_danhan_list->Recordset && !$bhld_view_tong_danhan_list->Recordset->EOF) {
	$bhld_view_tong_danhan_list->Recordset->moveFirst();
	$selectLimit = $bhld_view_tong_danhan_list->UseSelectLimit;
	if (!$selectLimit && $bhld_view_tong_danhan_list->StartRecord > 1)
		$bhld_view_tong_danhan_list->Recordset->move($bhld_view_tong_danhan_list->StartRecord - 1);
} elseif (!$bhld_view_tong_danhan->AllowAddDeleteRow && $bhld_view_tong_danhan_list->StopRecord == 0) {
	$bhld_view_tong_danhan_list->StopRecord = $bhld_view_tong_danhan->GridAddRowCount;
}

// Initialize aggregate
$bhld_view_tong_danhan->RowType = ROWTYPE_AGGREGATEINIT;
$bhld_view_tong_danhan->resetAttributes();
$bhld_view_tong_danhan_list->renderRow();
while ($bhld_view_tong_danhan_list->RecordCount < $bhld_view_tong_danhan_list->StopRecord) {
	$bhld_view_tong_danhan_list->RecordCount++;
	if ($bhld_view_tong_danhan_list->RecordCount >= $bhld_view_tong_danhan_list->StartRecord) {
		$bhld_view_tong_danhan_list->RowCount++;

		// Set up key count
		$bhld_view_tong_danhan_list->KeyCount = $bhld_view_tong_danhan_list->RowIndex;

		// Init row class and style
		$bhld_view_tong_danhan->resetAttributes();
		$bhld_view_tong_danhan->CssClass = "";
		if ($bhld_view_tong_danhan_list->isGridAdd()) {
		} else {
			$bhld_view_tong_danhan_list->loadRowValues($bhld_view_tong_danhan_list->Recordset); // Load row values
		}
		$bhld_view_tong_danhan->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$bhld_view_tong_danhan->RowAttrs->merge(["data-rowindex" => $bhld_view_tong_danhan_list->RowCount, "id" => "r" . $bhld_view_tong_danhan_list->RowCount . "_bhld_view_tong_danhan", "data-rowtype" => $bhld_view_tong_danhan->RowType]);

		// Render row
		$bhld_view_tong_danhan_list->renderRow();

		// Render list options
		$bhld_view_tong_danhan_list->renderListOptions();
?>
	<tr <?php echo $bhld_view_tong_danhan->rowAttributes() ?>>
<?php

// Render list options (body, left)
$bhld_view_tong_danhan_list->ListOptions->render("body", "left", $bhld_view_tong_danhan_list->RowCount);
?>
	<?php if ($bhld_view_tong_danhan_list->mavt->Visible) { // mavt ?>
		<td data-name="mavt" <?php echo $bhld_view_tong_danhan_list->mavt->cellAttributes() ?>>
<span id="el<?php echo $bhld_view_tong_danhan_list->RowCount ?>_bhld_view_tong_danhan_mavt">
<span<?php echo $bhld_view_tong_danhan_list->mavt->viewAttributes() ?>><?php echo $bhld_view_tong_danhan_list->mavt->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($bhld_view_tong_danhan_list->tenvt->Visible) { // tenvt ?>
		<td data-name="tenvt" <?php echo $bhld_view_tong_danhan_list->tenvt->cellAttributes() ?>>
<span id="el<?php echo $bhld_view_tong_danhan_list->RowCount ?>_bhld_view_tong_danhan_tenvt">
<span<?php echo $bhld_view_tong_danhan_list->tenvt->viewAttributes() ?>><?php echo $bhld_view_tong_danhan_list->tenvt->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($bhld_view_tong_danhan_list->dvt->Visible) { // dvt ?>
		<td data-name="dvt" <?php echo $bhld_view_tong_danhan_list->dvt->cellAttributes() ?>>
<span id="el<?php echo $bhld_view_tong_danhan_list->RowCount ?>_bhld_view_tong_danhan_dvt">
<span<?php echo $bhld_view_tong_danhan_list->dvt->viewAttributes() ?>><?php echo $bhld_view_tong_danhan_list->dvt->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($bhld_view_tong_danhan_list->count_mavt->Visible) { // count_mavt ?>
		<td data-name="count_mavt" <?php echo $bhld_view_tong_danhan_list->count_mavt->cellAttributes() ?>>
<span id="el<?php echo $bhld_view_tong_danhan_list->RowCount ?>_bhld_view_tong_danhan_count_mavt">
<span<?php echo $bhld_view_tong_danhan_list->count_mavt->viewAttributes() ?>><?php echo $bhld_view_tong_danhan_list->count_mavt->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$bhld_view_tong_danhan_list->ListOptions->render("body", "right", $bhld_view_tong_danhan_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$bhld_view_tong_danhan_list->isGridAdd())
		$bhld_view_tong_danhan_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$bhld_view_tong_danhan->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($bhld_view_tong_danhan_list->Recordset)
	$bhld_view_tong_danhan_list->Recordset->Close();
?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($bhld_view_tong_danhan_list->TotalRecords == 0 && !$bhld_view_tong_danhan->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $bhld_view_tong_danhan_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$bhld_view_tong_danhan_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$bhld_view_tong_danhan_list->isExport()) { ?>
<script>
loadjs.ready("load", function() {

	// Startup script
	// Write your table-specific startup script here
	// console.log("page loaded");

});
</script>
<?php } ?>
<?php include_once "footer.php"; ?>
<?php
$bhld_view_tong_danhan_list->terminate();
?>