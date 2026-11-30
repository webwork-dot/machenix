<link rel="stylesheet" type="text/css"
  href="<?= base_url();?>app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/jszip.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>
<script src="//cdn.ckeditor.com/4.13.0/standard/ckeditor.js"></script>

<style>
  .fixedElement {
    background: white;
    border-radius: .428rem;
  }
  .nav-pills.nav-justified .nav-item {
    display: flex;
    align-items: center;
  }
  .new-form .nav-pills .nav-link.active,
  .nav-pills .show > .nav-link {
    color: #1e652e;
    border: 1px solid #1e652e !important;
    background: white;
    box-shadow: initial;
    font-weight: 600;
  }
  .sub-link {
    border-top-left-radius: 15px;
    border-top-right-radius: 15px;
    margin-right: 4px;
    background: white;
    padding: 8px 18px;
    min-width: 100px;
    text-align: center;
    text-decoration: none;
    font-weight: 600;
    color: #5e5873;
    display: inline-block;
    transition: all 0.2s ease;
  }
  .sub-link:hover { color: #5a79c0; }
  .sub-link.active { background: #5a79c0 !important; color: white !important; }
  .pr-table-title-row {
    gap: 10px;
    margin-bottom: 4px;
  }
  .pr-table-title-row .stock-filter-dropdown {
    position: relative;
    z-index: 5;
  }
  .pr-table-title-row .stock-filter-menu {
    min-width: 320px;
    max-width: 360px;
  }
  #report-datatable tr.pr-total-row td {
    background: #eef3ff !important;
    font-weight: 700;
  }
</style>

<?php
  $status = (isset($_GET['status']) && $_GET['status'] == 'approved') ? 'approved' : 'pending';
  if ($status == 'pending' && !is_access('848') && is_access('849')) {
    $status = 'approved';
  } elseif ($status == 'approved' && !is_access('849') && is_access('848')) {
    $status = 'pending';
  }

  $scope = (isset($_GET['scope']) && $_GET['scope'] == 'all') ? 'all' : 'current';
  if ($scope == 'current' && !is_access('1040') && is_access('1041')) {
    $scope = 'all';
  } elseif ($scope == 'all' && !is_access('1041') && is_access('1040')) {
    $scope = 'current';
  }

  $date_range_param = (isset($_GET['date_range']) && $_GET['date_range'] != '') ? '&date_range=' . urlencode($_GET['date_range']) : '';
  $scope_param = '&scope=' . $scope;
  $status_param = '&status=' . $status;
  $company_id = (int) ($this->session->userdata('company_id') ?: 0);
  $show_company_col = ($scope == 'all') && (($status == 'pending') ? is_access('1042') : is_access('1043'));

  $total_overall_amount = 0;
  $rec_sql = "SELECT IFNULL(SUM(amount), 0) as total_amt
              FROM customer_payment
              WHERE (type = 'customer' OR type IS NULL OR type = '')
              AND is_deleted = 0";
  if ($scope != 'all' && $company_id > 0) {
    $rec_sql .= " AND company_id = '" . $company_id . "'";
  }
  if ($status == 'approved') {
    $rec_sql .= " AND is_approved = 1";
  } else {
    $rec_sql .= " AND (is_approved = 0 OR is_approved IS NULL)";
  }
  $res = $this->db->query($rec_sql)->row_array();
  $total_overall_amount = (float)($res['total_amt'] ?? 0);

  $show_actions = ($status == 'pending')
    ? (is_access('857') || is_access('858'))
    : is_access('867');
  $show_export = ($status == 'pending') ? is_access('859') : is_access('868');
  $pending_reconciliation_count = ($scope == 'all')
    ? $this->counter_model->pending_payment_reconciliation_all()
    : $this->counter_model->pending_payment_reconciliation($company_id);

  if ($status == 'pending') {
    $has_col_filters = is_access('1028') || is_access('850') || is_access('851') || is_access('852')
      || ($show_company_col) || is_access('853') || is_access('1029') || is_access('1030') || is_access('854')
      || is_access('855') || is_access('1031') || is_access('1032') || is_access('856');
  } else {
    $has_col_filters = is_access('1033') || is_access('860') || is_access('861') || is_access('862')
      || ($show_company_col) || is_access('863') || is_access('1034') || is_access('1035') || is_access('864')
      || is_access('865') || is_access('1036') || is_access('1037') || is_access('866');
  }
?>

<div class="row" id="table-bordered">
  <?php include('filter/date_range.php'); ?>

  <?php if (is_access('1040') || is_access('1041')) { ?>
  <div class="col-md-12 mb-1">
    <div class="fixedElement new-form" id="fixedElement">
      <ul class="nav nav-pills bg-nav-pills nav-justified">
        <?php if (is_access('1040')) { ?>
        <li class="nav-item">
          <a href="<?php echo base_url('inventory/payment-reconciliation?scope=current' . $status_param . $date_range_param); ?>" class="nav-link <?php echo ($scope == 'current') ? 'active' : ''; ?>">
            <i class="feather icon-home d-md-none d-block"></i>
            <span class="d-none d-md-block">Current</span>
          </a>
        </li>
        <?php } ?>
        <?php if (is_access('1041')) { ?>
        <li class="nav-item">
          <a href="<?php echo base_url('inventory/payment-reconciliation?scope=all' . $status_param . $date_range_param); ?>" class="nav-link <?php echo ($scope == 'all') ? 'active' : ''; ?>">
            <i class="feather icon-globe d-md-none d-block"></i>
            <span class="d-none d-md-block">All Payment</span>
          </a>
        </li>
        <?php } ?>
      </ul>
    </div>
  </div>
  <?php } ?>

  <div class="col-12 d-flex">
    <?php if (is_access('848')) { ?>
    <a href="<?php echo base_url('inventory/payment-reconciliation?status=pending' . $scope_param . $date_range_param); ?>" class="sub-link <?php echo ($status == 'pending') ? 'active' : ''; ?>">Pending <?php if ($pending_reconciliation_count > 0) { ?><span class="badge bg-danger rounded-pill"><?= $pending_reconciliation_count; ?></span><?php } ?></a>
    <?php } ?>
    <?php if (is_access('849')) { ?>
    <a href="<?php echo base_url('inventory/payment-reconciliation?status=approved' . $scope_param . $date_range_param); ?>" class="sub-link <?php echo ($status == 'approved') ? 'active' : ''; ?>">Approved</a>
    <?php } ?>
  </div>

  <div class="col-12">
    <div class="card" style="border-top-left-radius: 0;">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 pr-table-title-row">
          <div class="d-flex align-items-center flex-wrap gap-1">
            <h5 class="mb-0"><b>Total <?= ($status == 'approved') ? 'Approved' : 'Pending'; ?> Payments<span id="total_count"> (0)</span></b></h5>
            <?php if ($has_col_filters) { ?>
            <div class="dropdown stock-filter-dropdown ms-50">
              <button class="btn-filter-dropdown dropdown-toggle" type="button" id="reconFilterDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                <i class="feather icon-filter"></i>
                <span>Filters</span>
                <span class="filter-count-badge" id="filter-active-count">0</span>
              </button>
              <div class="dropdown-menu stock-filter-menu" aria-labelledby="reconFilterDropdown">
                <div class="filter-menu-header"><span class="title">Table Filters</span></div>
                <div class="filter-menu-body" id="column-filters-container">
                  <div class="filter-menu-label">Columns</div>
                  <?php if ($status == 'pending') { ?>
                    <?php if (is_access('1028')) { ?>
                    <label class="filter-chip active" for="toggle-status"><input type="checkbox" id="toggle-status" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Status</span></label>
                    <?php } ?>
                    <?php if (is_access('850')) { ?>
                    <label class="filter-chip active" for="toggle-date"><input type="checkbox" id="toggle-date" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Date</span></label>
                    <?php } ?>
                    <?php if (is_access('851')) { ?>
                    <label class="filter-chip active" for="toggle-inv-no"><input type="checkbox" id="toggle-inv-no" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Inv No</span></label>
                    <?php } ?>
                    <?php if (is_access('852')) { ?>
                    <label class="filter-chip active" for="toggle-customer-name"><input type="checkbox" id="toggle-customer-name" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Customer Name</span></label>
                    <?php } ?>
                    <?php if ($show_company_col) { ?>
                    <label class="filter-chip active" for="toggle-company-name"><input type="checkbox" id="toggle-company-name" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Company Name</span></label>
                    <?php } ?>
                    <?php if (is_access('853')) { ?>
                    <label class="filter-chip active" for="toggle-debit"><input type="checkbox" id="toggle-debit" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Debit Amt</span></label>
                    <?php } ?>
                    <?php if (is_access('1029')) { ?>
                    <label class="filter-chip active" for="toggle-credit"><input type="checkbox" id="toggle-credit" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Credit Amt</span></label>
                    <?php } ?>
                    <?php if (is_access('1030')) { ?>
                    <label class="filter-chip active" for="toggle-mode"><input type="checkbox" id="toggle-mode" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Mode</span></label>
                    <?php } ?>
                    <?php if (is_access('854')) { ?>
                    <label class="filter-chip active" for="toggle-type"><input type="checkbox" id="toggle-type" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Type</span></label>
                    <?php } ?>
                    <?php if (is_access('855')) { ?>
                    <label class="filter-chip active" for="toggle-method"><input type="checkbox" id="toggle-method" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Method</span></label>
                    <?php } ?>
                    <?php if (is_access('1031')) { ?>
                    <label class="filter-chip" for="toggle-bank"><input type="checkbox" id="toggle-bank" class="column-filter-checkbox"><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Bank Name & AC No</span></label>
                    <?php } ?>
                    <?php if (is_access('1032')) { ?>
                    <label class="filter-chip" for="toggle-narration"><input type="checkbox" id="toggle-narration" class="column-filter-checkbox"><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Narration</span></label>
                    <?php } ?>
                    <?php if (is_access('856')) { ?>
                    <label class="filter-chip active" for="toggle-added-by"><input type="checkbox" id="toggle-added-by" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Added By</span></label>
                    <?php } ?>
                  <?php } else { ?>
                    <?php if (is_access('1033')) { ?>
                    <label class="filter-chip active" for="toggle-status"><input type="checkbox" id="toggle-status" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Status</span></label>
                    <?php } ?>
                    <?php if (is_access('860')) { ?>
                    <label class="filter-chip active" for="toggle-date"><input type="checkbox" id="toggle-date" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Date</span></label>
                    <?php } ?>
                    <?php if (is_access('861')) { ?>
                    <label class="filter-chip active" for="toggle-inv-no"><input type="checkbox" id="toggle-inv-no" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Inv No</span></label>
                    <?php } ?>
                    <?php if (is_access('862')) { ?>
                    <label class="filter-chip active" for="toggle-customer-name"><input type="checkbox" id="toggle-customer-name" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Customer Name</span></label>
                    <?php } ?>
                    <?php if ($show_company_col) { ?>
                    <label class="filter-chip active" for="toggle-company-name"><input type="checkbox" id="toggle-company-name" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Company Name</span></label>
                    <?php } ?>
                    <?php if (is_access('863')) { ?>
                    <label class="filter-chip active" for="toggle-debit"><input type="checkbox" id="toggle-debit" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Debit Amt</span></label>
                    <?php } ?>
                    <?php if (is_access('1034')) { ?>
                    <label class="filter-chip active" for="toggle-credit"><input type="checkbox" id="toggle-credit" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Credit Amt</span></label>
                    <?php } ?>
                    <?php if (is_access('1035')) { ?>
                    <label class="filter-chip active" for="toggle-mode"><input type="checkbox" id="toggle-mode" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Mode</span></label>
                    <?php } ?>
                    <?php if (is_access('864')) { ?>
                    <label class="filter-chip active" for="toggle-type"><input type="checkbox" id="toggle-type" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Type</span></label>
                    <?php } ?>
                    <?php if (is_access('865')) { ?>
                    <label class="filter-chip active" for="toggle-method"><input type="checkbox" id="toggle-method" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Method</span></label>
                    <?php } ?>
                    <?php if (is_access('1036')) { ?>
                    <label class="filter-chip" for="toggle-bank"><input type="checkbox" id="toggle-bank" class="column-filter-checkbox"><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Bank Name & AC No</span></label>
                    <?php } ?>
                    <?php if (is_access('1037')) { ?>
                    <label class="filter-chip" for="toggle-narration"><input type="checkbox" id="toggle-narration" class="column-filter-checkbox"><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Narration</span></label>
                    <?php } ?>
                    <?php if (is_access('866')) { ?>
                    <label class="filter-chip active" for="toggle-added-by"><input type="checkbox" id="toggle-added-by" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Added By</span></label>
                    <?php } ?>
                  <?php } ?>
                </div>
                <div class="filter-menu-footer">
                  <button type="button" class="btn-reset-filters" id="btn-reset-col-filters"><i class="feather icon-rotate-ccw"></i> Reset Filters</button>
                </div>
              </div>
            </div>
            <?php } ?>
          </div>
          <h5 class="mb-0"><b>Total <?= ($status == 'approved') ? 'Approved' : 'Pending'; ?> Amount: <span id="total_reconciliation_amount" class="text-primary">₹ <?= number_format($total_overall_amount, 2); ?></span></b></h5>
        </div>
      </div>
      <div class="card-datatable d-report mb-2">
        <table class="table leads-table" id="report-datatable">
          <thead>
            <tr>
              <th>#</th>
              <?php if ($status == 'pending') { ?>
                <?php if (is_access('1028')) { ?><th class="text-center">Status</th><?php } ?>
                <?php if (is_access('850')) { ?><th>Date</th><?php } ?>
                <?php if (is_access('851')) { ?><th>Inv No</th><?php } ?>
                <?php if (is_access('852')) { ?><th>Customer Name</th><?php } ?>
                <?php if ($show_company_col) { ?><th>Company Name</th><?php } ?>
                <?php if (is_access('853')) { ?><th>Debit Amt</th><?php } ?>
                <?php if (is_access('1029')) { ?><th>Credit Amt</th><?php } ?>
                <?php if (is_access('1030')) { ?><th>Mode</th><?php } ?>
                <?php if (is_access('854')) { ?><th>Type</th><?php } ?>
                <?php if (is_access('855')) { ?><th>Method</th><?php } ?>
                <?php if (is_access('1031')) { ?><th>Bank Name & AC No</th><?php } ?>
                <?php if (is_access('1032')) { ?><th>Narration</th><?php } ?>
                <?php if (is_access('856')) { ?><th>Added By</th><?php } ?>
              <?php } else { ?>
                <?php if (is_access('1033')) { ?><th class="text-center">Status</th><?php } ?>
                <?php if (is_access('860')) { ?><th>Date</th><?php } ?>
                <?php if (is_access('861')) { ?><th>Inv No</th><?php } ?>
                <?php if (is_access('862')) { ?><th>Customer Name</th><?php } ?>
                <?php if ($show_company_col) { ?><th>Company Name</th><?php } ?>
                <?php if (is_access('863')) { ?><th>Debit Amt</th><?php } ?>
                <?php if (is_access('1034')) { ?><th>Credit Amt</th><?php } ?>
                <?php if (is_access('1035')) { ?><th>Mode</th><?php } ?>
                <?php if (is_access('864')) { ?><th>Type</th><?php } ?>
                <?php if (is_access('865')) { ?><th>Method</th><?php } ?>
                <?php if (is_access('1036')) { ?><th>Bank Name & AC No</th><?php } ?>
                <?php if (is_access('1037')) { ?><th>Narration</th><?php } ?>
                <?php if (is_access('866')) { ?><th>Added By</th><?php } ?>
              <?php } ?>
              <?php if ($show_actions) { ?><th style="width: 80px;" class="text-center">Action</th><?php } ?>
            </tr>
          </thead>
        </table>
      </div>
    </div>
  </div>
</div>

<script type="text/javascript">
$(document).ready(function($) {
  if ($('#form_filter').length && !$('#form_filter input[name="status"]').length) {
    $('#form_filter').append('<input type="hidden" name="status" value="<?php echo $status; ?>">');
  }
  if ($('#form_filter').length && !$('#form_filter input[name="scope"]').length) {
    $('#form_filter').append('<input type="hidden" name="scope" value="<?php echo $scope; ?>">');
  }

  function fmtAmt(val) {
    var n = parseFloat(val) || 0;
    return '₹ ' + Math.abs(n).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
  }

  <?php
    $ci = 0;
    $col_status = $col_date = $col_inv = $col_customer = $col_company = $col_debit = $col_credit = 0;
    $col_mode = $col_type = $col_method = $col_bank = $col_narration = $col_added = 0;
    if ($status == 'pending') {
      if (is_access('1028')) { $ci++; $col_status = $ci; }
      if (is_access('850')) { $ci++; $col_date = $ci; }
      if (is_access('851')) { $ci++; $col_inv = $ci; }
      if (is_access('852')) { $ci++; $col_customer = $ci; }
      if ($show_company_col) { $ci++; $col_company = $ci; }
      if (is_access('853')) { $ci++; $col_debit = $ci; }
      if (is_access('1029')) { $ci++; $col_credit = $ci; }
      if (is_access('1030')) { $ci++; $col_mode = $ci; }
      if (is_access('854')) { $ci++; $col_type = $ci; }
      if (is_access('855')) { $ci++; $col_method = $ci; }
      if (is_access('1031')) { $ci++; $col_bank = $ci; }
      if (is_access('1032')) { $ci++; $col_narration = $ci; }
      if (is_access('856')) { $ci++; $col_added = $ci; }
    } else {
      if (is_access('1033')) { $ci++; $col_status = $ci; }
      if (is_access('860')) { $ci++; $col_date = $ci; }
      if (is_access('861')) { $ci++; $col_inv = $ci; }
      if (is_access('862')) { $ci++; $col_customer = $ci; }
      if ($show_company_col) { $ci++; $col_company = $ci; }
      if (is_access('863')) { $ci++; $col_debit = $ci; }
      if (is_access('1034')) { $ci++; $col_credit = $ci; }
      if (is_access('1035')) { $ci++; $col_mode = $ci; }
      if (is_access('864')) { $ci++; $col_type = $ci; }
      if (is_access('865')) { $ci++; $col_method = $ci; }
      if (is_access('1036')) { $ci++; $col_bank = $ci; }
      if (is_access('1037')) { $ci++; $col_narration = $ci; }
      if (is_access('866')) { $ci++; $col_added = $ci; }
    }
  ?>

  var dataTable = $('#report-datatable').DataTable({
    "dom": '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l B><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
    "ordering": false,
    "pagingType": "simple_numbers",
    "processing": true,
    'scrollX': true,
    "serverSide": true,
    "createdRow": function(row, data) {
      if (data && data.is_total) {
        $(row).addClass('pr-total-row');
      }
    },
    "ajax": {
      "url": "<?php echo base_url('inventory/get_payment_reconciliation_ajax'); ?>",
      "dataType": "json",
      "type": "POST",
      "data": function(data) {
        data.date_range = <?php echo json_encode(isset($_GET['date_range']) ? $_GET['date_range'] : ''); ?>;
        data.status = <?php echo json_encode($status); ?>;
        data.scope = <?php echo json_encode($scope); ?>;
      },
      "dataSrc": function(json) {
        if (!json || typeof json !== 'object') {
          return [];
        }
        if (json.total_amount !== undefined) {
          $('#total_reconciliation_amount').html(json.total_amount);
        }
        var rows = json.data || [];
        var debitTotal = 0;
        var creditTotal = 0;
        for (var i = 0; i < rows.length; i++) {
          debitTotal += parseFloat(rows[i].debit_raw) || 0;
          creditTotal += parseFloat(rows[i].credit_raw) || 0;
        }
        if (rows.length > 0) {
          rows.push({
            is_total: 1,
            sr_no: '',
            status: '',
            date: '<span class="fw-bold">TOTAL</span>',
            inv_no: '',
            customer_name: '',
            company_name: '',
            debit_amt: '<span class="fw-bold">' + fmtAmt(debitTotal) + '</span>',
            credit_amt: '<span class="fw-bold">' + fmtAmt(creditTotal) + '</span>',
            debit_raw: 0,
            credit_raw: 0,
            payment_mode: '',
            payment_type: '',
            payment_method: '',
            bank_detail: '',
            narration: '',
            added_by_name: '',
            actions: ''
          });
        }
        return rows;
      },
      "error": function() {
        $('#total_count').html('(0)');
      },
      "beforeSend": function() { $('.loader').show(); },
      "complete": function() { $('.loader').hide(); }
    },
    "columns": [
      { "data": "sr_no", "className": "text-center" },
      <?php if ($status == 'pending') { ?>
        <?php if (is_access('1028')) { ?>{ "data": "status", "className": "text-center" },<?php } ?>
        <?php if (is_access('850')) { ?>{ "data": "date", "className": "text-center" },<?php } ?>
        <?php if (is_access('851')) { ?>{ "data": "inv_no" },<?php } ?>
        <?php if (is_access('852')) { ?>{ "data": "customer_name" },<?php } ?>
        <?php if ($show_company_col) { ?>{ "data": "company_name" },<?php } ?>
        <?php if (is_access('853')) { ?>{ "data": "debit_amt", "className": "text-end" },<?php } ?>
        <?php if (is_access('1029')) { ?>{ "data": "credit_amt", "className": "text-end" },<?php } ?>
        <?php if (is_access('1030')) { ?>{ "data": "payment_mode", "className": "text-center" },<?php } ?>
        <?php if (is_access('854')) { ?>{ "data": "payment_type", "className": "text-center" },<?php } ?>
        <?php if (is_access('855')) { ?>{ "data": "payment_method", "className": "text-center" },<?php } ?>
        <?php if (is_access('1031')) { ?>{ "data": "bank_detail", "visible": false },<?php } ?>
        <?php if (is_access('1032')) { ?>{ "data": "narration", "visible": false },<?php } ?>
        <?php if (is_access('856')) { ?>{ "data": "added_by_name" },<?php } ?>
      <?php } else { ?>
        <?php if (is_access('1033')) { ?>{ "data": "status", "className": "text-center" },<?php } ?>
        <?php if (is_access('860')) { ?>{ "data": "date", "className": "text-center" },<?php } ?>
        <?php if (is_access('861')) { ?>{ "data": "inv_no" },<?php } ?>
        <?php if (is_access('862')) { ?>{ "data": "customer_name" },<?php } ?>
        <?php if ($show_company_col) { ?>{ "data": "company_name" },<?php } ?>
        <?php if (is_access('863')) { ?>{ "data": "debit_amt", "className": "text-end" },<?php } ?>
        <?php if (is_access('1034')) { ?>{ "data": "credit_amt", "className": "text-end" },<?php } ?>
        <?php if (is_access('1035')) { ?>{ "data": "payment_mode", "className": "text-center" },<?php } ?>
        <?php if (is_access('864')) { ?>{ "data": "payment_type", "className": "text-center" },<?php } ?>
        <?php if (is_access('865')) { ?>{ "data": "payment_method", "className": "text-center" },<?php } ?>
        <?php if (is_access('1036')) { ?>{ "data": "bank_detail", "visible": false },<?php } ?>
        <?php if (is_access('1037')) { ?>{ "data": "narration", "visible": false },<?php } ?>
        <?php if (is_access('866')) { ?>{ "data": "added_by_name" },<?php } ?>
      <?php } ?>
      <?php if ($show_actions) { ?>{ "data": "actions", "className": "text-center" },<?php } ?>
    ],
    "buttons": [
      <?php if ($show_export) { ?>
      { "extend": 'excel', "text": '<button class="btn btn-success"><i class="fa fa-file-excel-o"></i> Excel</button>' },
      { "extend": 'pdfHtml5', "orientation": 'landscape', "text": '<button class="btn btn-danger"><i class="fa fa-file-pdf-o"></i> PDF</button>' }
      <?php } ?>
    ],
    "infoCallback": function(settings, start, end, max, total, pre) {
      $('#total_count').html('(' + total + ')');
      return 'Showing ' + start + ' to ' + end + ' of ' + total + ' entries';
    }
  });

  function updateFilterCount() {
    var defaults = {
      'toggle-status': true, 'toggle-date': true, 'toggle-inv-no': true, 'toggle-customer-name': true,
      'toggle-company-name': true, 'toggle-debit': true, 'toggle-credit': true, 'toggle-mode': true, 'toggle-type': true,
      'toggle-method': true, 'toggle-bank': false, 'toggle-narration': false, 'toggle-added-by': true
    };
    var count = 0;
    $.each(defaults, function (id, defaultOn) {
      if ($('#' + id).length && $('#' + id).is(':checked') !== defaultOn) count++;
    });
    $('#filter-active-count').text(count).toggleClass('has-count', count > 0);
  }

  function applyColumnFilters() {
    <?php if ($col_status) { ?>dataTable.column(<?php echo (int)$col_status; ?>).visible($('#toggle-status').is(':checked'), false);<?php } ?>
    <?php if ($col_date) { ?>dataTable.column(<?php echo (int)$col_date; ?>).visible($('#toggle-date').is(':checked'), false);<?php } ?>
    <?php if ($col_inv) { ?>dataTable.column(<?php echo (int)$col_inv; ?>).visible($('#toggle-inv-no').is(':checked'), false);<?php } ?>
    <?php if ($col_customer) { ?>dataTable.column(<?php echo (int)$col_customer; ?>).visible($('#toggle-customer-name').is(':checked'), false);<?php } ?>
    <?php if ($col_company) { ?>dataTable.column(<?php echo (int)$col_company; ?>).visible($('#toggle-company-name').is(':checked'), false);<?php } ?>
    <?php if ($col_debit) { ?>dataTable.column(<?php echo (int)$col_debit; ?>).visible($('#toggle-debit').is(':checked'), false);<?php } ?>
    <?php if ($col_credit) { ?>dataTable.column(<?php echo (int)$col_credit; ?>).visible($('#toggle-credit').is(':checked'), false);<?php } ?>
    <?php if ($col_mode) { ?>dataTable.column(<?php echo (int)$col_mode; ?>).visible($('#toggle-mode').is(':checked'), false);<?php } ?>
    <?php if ($col_type) { ?>dataTable.column(<?php echo (int)$col_type; ?>).visible($('#toggle-type').is(':checked'), false);<?php } ?>
    <?php if ($col_method) { ?>dataTable.column(<?php echo (int)$col_method; ?>).visible($('#toggle-method').is(':checked'), false);<?php } ?>
    <?php if ($col_bank) { ?>dataTable.column(<?php echo (int)$col_bank; ?>).visible($('#toggle-bank').is(':checked'), false);<?php } ?>
    <?php if ($col_narration) { ?>dataTable.column(<?php echo (int)$col_narration; ?>).visible($('#toggle-narration').is(':checked'), false);<?php } ?>
    <?php if ($col_added) { ?>dataTable.column(<?php echo (int)$col_added; ?>).visible($('#toggle-added-by').is(':checked'), false);<?php } ?>
    dataTable.columns.adjust();
    updateFilterCount();
  }

  $('.column-filter-checkbox').on('change', function() {
    $(this).closest('.filter-chip').toggleClass('active', $(this).is(':checked'));
    applyColumnFilters();
  });

  $('#btn-reset-col-filters').on('click', function(e) {
    e.preventDefault();
    e.stopPropagation();
    $('#toggle-status,#toggle-date,#toggle-inv-no,#toggle-customer-name,#toggle-company-name,#toggle-debit,#toggle-credit,#toggle-mode,#toggle-type,#toggle-method,#toggle-added-by')
      .prop('checked', true).closest('.filter-chip').addClass('active');
    $('#toggle-bank,#toggle-narration').prop('checked', false).closest('.filter-chip').removeClass('active');
    applyColumnFilters();
  });

  applyColumnFilters();
});
</script>
