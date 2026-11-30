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
  .pc-table-title-row {
    gap: 10px;
    margin-bottom: 4px;
  }
  .pc-table-title-row .stock-filter-dropdown {
    position: relative;
    z-index: 5;
  }
  .pc-table-title-row .stock-filter-menu {
    min-width: 320px;
    max-width: 360px;
  }
  #report-datatable tr.pc-total-row td {
    background: #eef3ff !important;
    font-weight: 700;
  }
</style>

<?php
  $status = (isset($_GET['status']) && $_GET['status'] == 'received') ? 'received' : 'pending';
  if ($status == 'pending' && !is_access('870') && is_access('871')) {
    $status = 'received';
  } elseif ($status == 'received' && !is_access('871') && is_access('870')) {
    $status = 'pending';
  }
  $date_range_param = (isset($_GET['date_range']) && $_GET['date_range'] != '') ? '&date_range=' . urlencode($_GET['date_range']) : '';
  $company_id = $this->session->userdata('company_id');

  $total_overall_amount = 0;
  $coll_sql = "SELECT IFNULL(SUM(amount), 0) as total_amt FROM transferred_cash WHERE 1=1";
  if (!empty($company_id)) {
    $coll_sql .= " AND company_to_id = '$company_id'";
  }
  $coll_sql .= " AND is_deleted = 0";
  if ($status == 'received') {
    $coll_sql .= " AND is_approved = 1";
  } else {
    $coll_sql .= " AND (is_approved = 0 OR is_approved IS NULL)";
  }
  $res = $this->db->query($coll_sql)->row_array();
  $total_overall_amount = (float)($res['total_amt'] ?? 0);

  $show_actions = ($status != 'received') && (is_access('881') || is_access('882') || is_access('883'));
  $show_export = ($status == 'pending') ? is_access('884') : is_access('895');
  $pending_collection_count = $this->counter_model->pending_payment_collection($company_id);

  if ($status == 'pending') {
    $has_col_filters = is_access('879') || is_access('872') || is_access('873') || is_access('874')
      || is_access('875') || is_access('876') || is_access('1038') || is_access('877') || is_access('878');
  } else {
    $has_col_filters = is_access('894') || is_access('885') || is_access('886') || is_access('887')
      || is_access('888') || is_access('889') || is_access('1039') || is_access('890')
      || is_access('891') || is_access('892') || is_access('893');
  }
?>

<div class="row" id="table-bordered">
  <?php include('filter/date_range.php'); ?>

  <div class="col-12 d-flex">
    <?php if (is_access('870')) { ?>
    <a href="<?php echo base_url('inventory/payment-collection?status=pending' . $date_range_param); ?>" class="sub-link <?php echo ($status == 'pending') ? 'active' : ''; ?>">Pending <?php if ($pending_collection_count > 0) { ?><span class="badge bg-danger rounded-pill"><?= $pending_collection_count; ?></span><?php } ?></a>
    <?php } ?>
    <?php if (is_access('871')) { ?>
    <a href="<?php echo base_url('inventory/payment-collection?status=received' . $date_range_param); ?>" class="sub-link <?php echo ($status == 'received') ? 'active' : ''; ?>">Received</a>
    <?php } ?>
  </div>

  <div class="col-12">
    <div class="card" style="border-top-left-radius: 0;">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 pc-table-title-row">
          <div class="d-flex align-items-center flex-wrap gap-1">
            <h5 class="mb-0"><b>Total <?= ($status == 'received') ? 'Received' : 'Pending'; ?> Payment Collections<span id="total_count"> (0)</span></b></h5>
            <?php if ($has_col_filters) { ?>
            <div class="dropdown stock-filter-dropdown ms-50">
              <button class="btn-filter-dropdown dropdown-toggle" type="button" id="pcFilterDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                <i class="feather icon-filter"></i>
                <span>Filters</span>
                <span class="filter-count-badge" id="filter-active-count">0</span>
              </button>
              <div class="dropdown-menu stock-filter-menu" aria-labelledby="pcFilterDropdown">
                <div class="filter-menu-header"><span class="title">Table Filters</span></div>
                <div class="filter-menu-body" id="column-filters-container">
                  <div class="filter-menu-label">Columns</div>
                  <?php if ($status == 'pending') { ?>
                    <?php if (is_access('879')) { ?>
                    <label class="filter-chip active" for="toggle-status"><input type="checkbox" id="toggle-status" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Status</span></label>
                    <?php } ?>
                    <?php if (is_access('872')) { ?>
                    <label class="filter-chip active" for="toggle-date"><input type="checkbox" id="toggle-date" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Date</span></label>
                    <?php } ?>
                    <?php if (is_access('873')) { ?>
                    <label class="filter-chip active" for="toggle-from-company"><input type="checkbox" id="toggle-from-company" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">From Company</span></label>
                    <?php } ?>
                    <?php if (is_access('874')) { ?>
                    <label class="filter-chip active" for="toggle-method"><input type="checkbox" id="toggle-method" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Method</span></label>
                    <?php } ?>
                    <?php if (is_access('875')) { ?>
                    <label class="filter-chip active" for="toggle-type"><input type="checkbox" id="toggle-type" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Type</span></label>
                    <?php } ?>
                    <?php if (is_access('876')) { ?>
                    <label class="filter-chip active" for="toggle-amount"><input type="checkbox" id="toggle-amount" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Amount</span></label>
                    <?php } ?>
                    <?php if (is_access('1038')) { ?>
                    <label class="filter-chip" for="toggle-bank"><input type="checkbox" id="toggle-bank" class="column-filter-checkbox"><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Bank Name & AC No</span></label>
                    <?php } ?>
                    <?php if (is_access('877')) { ?>
                    <label class="filter-chip active" for="toggle-remark"><input type="checkbox" id="toggle-remark" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Remark / Narration</span></label>
                    <?php } ?>
                    <?php if (is_access('878')) { ?>
                    <label class="filter-chip active" for="toggle-transferred-by"><input type="checkbox" id="toggle-transferred-by" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Transferred By</span></label>
                    <?php } ?>
                  <?php } else { ?>
                    <?php if (is_access('894')) { ?>
                    <label class="filter-chip active" for="toggle-status"><input type="checkbox" id="toggle-status" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Status</span></label>
                    <?php } ?>
                    <?php if (is_access('885')) { ?>
                    <label class="filter-chip active" for="toggle-date"><input type="checkbox" id="toggle-date" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Date</span></label>
                    <?php } ?>
                    <?php if (is_access('886')) { ?>
                    <label class="filter-chip active" for="toggle-from-company"><input type="checkbox" id="toggle-from-company" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">From Company</span></label>
                    <?php } ?>
                    <?php if (is_access('887')) { ?>
                    <label class="filter-chip active" for="toggle-method"><input type="checkbox" id="toggle-method" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Method</span></label>
                    <?php } ?>
                    <?php if (is_access('888')) { ?>
                    <label class="filter-chip active" for="toggle-type"><input type="checkbox" id="toggle-type" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Type</span></label>
                    <?php } ?>
                    <?php if (is_access('889')) { ?>
                    <label class="filter-chip active" for="toggle-amount"><input type="checkbox" id="toggle-amount" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Amount</span></label>
                    <?php } ?>
                    <?php if (is_access('1039')) { ?>
                    <label class="filter-chip" for="toggle-bank"><input type="checkbox" id="toggle-bank" class="column-filter-checkbox"><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Bank Name & AC No</span></label>
                    <?php } ?>
                    <?php if (is_access('890')) { ?>
                    <label class="filter-chip active" for="toggle-remark"><input type="checkbox" id="toggle-remark" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Remark / Narration</span></label>
                    <?php } ?>
                    <?php if (is_access('891')) { ?>
                    <label class="filter-chip active" for="toggle-transferred-by"><input type="checkbox" id="toggle-transferred-by" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Transferred By</span></label>
                    <?php } ?>
                    <?php if (is_access('892')) { ?>
                    <label class="filter-chip active" for="toggle-approved-by"><input type="checkbox" id="toggle-approved-by" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Approved By</span></label>
                    <?php } ?>
                    <?php if (is_access('893')) { ?>
                    <label class="filter-chip active" for="toggle-approval-date"><input type="checkbox" id="toggle-approval-date" class="column-filter-checkbox" checked><span class="chip-box"><i class="feather icon-check"></i></span><span class="chip-text">Approval Date</span></label>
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
          <h5 class="mb-0"><b>Total <?= ($status == 'received') ? 'Received' : 'Pending'; ?> Amount: <span id="total_cash_collection_amount" class="text-primary">₹ <?= number_format($total_overall_amount, 2); ?></span></b></h5>
        </div>
      </div>
      <div class="card-datatable d-report mb-2">
        <?php if ($status != 'received' && is_access('880')): ?>
        <a href="javascript:void(0);" onclick="showAjaxModal('<?php echo base_url('modal/popup_inventory/modal_add_payment_collection'); ?>', 'Add Payment');" class="dt-button add-new desktop-tab add-btn btn btn-primary" tabindex="0"><span><i class="feather icon-plus"></i> Add Payment</span></a>
        <?php endif; ?>
        <table class="table leads-table" id="report-datatable">
          <thead>
            <tr>
              <th style="width: 50px;" class="text-center">#</th>
              <?php if ($status == 'pending') { ?>
                <?php if (is_access('879')) { ?><th>Status</th><?php } ?>
                <?php if (is_access('872')) { ?><th>Date</th><?php } ?>
                <?php if (is_access('873')) { ?><th>From Company</th><?php } ?>
                <?php if (is_access('874')) { ?><th>Method</th><?php } ?>
                <?php if (is_access('875')) { ?><th>Type</th><?php } ?>
                <?php if (is_access('876')) { ?><th>Amount</th><?php } ?>
                <?php if (is_access('1038')) { ?><th>Bank Name & AC No</th><?php } ?>
                <?php if (is_access('877')) { ?><th>Remark / Narration</th><?php } ?>
                <?php if (is_access('878')) { ?><th>Transferred By</th><?php } ?>
              <?php } else { ?>
                <?php if (is_access('894')) { ?><th>Status</th><?php } ?>
                <?php if (is_access('885')) { ?><th>Date</th><?php } ?>
                <?php if (is_access('886')) { ?><th>From Company</th><?php } ?>
                <?php if (is_access('887')) { ?><th>Method</th><?php } ?>
                <?php if (is_access('888')) { ?><th>Type</th><?php } ?>
                <?php if (is_access('889')) { ?><th>Amount</th><?php } ?>
                <?php if (is_access('1039')) { ?><th>Bank Name & AC No</th><?php } ?>
                <?php if (is_access('890')) { ?><th>Remark / Narration</th><?php } ?>
                <?php if (is_access('891')) { ?><th>Transferred By</th><?php } ?>
                <?php if (is_access('892')) { ?><th>Approved By</th><?php } ?>
                <?php if (is_access('893')) { ?><th>Approval Date</th><?php } ?>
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

  function fmtAmt(val) {
    var n = parseFloat(val) || 0;
    return '₹ ' + Math.abs(n).toLocaleString('en-IN', {minimumFractionDigits: 2, maximumFractionDigits: 2});
  }

  <?php
    $ci = 0;
    $col_status = $col_date = $col_from = $col_method = $col_type = $col_amount = 0;
    $col_bank = $col_remark = $col_transferred = $col_approved = $col_approval_date = 0;
    if ($status == 'pending') {
      if (is_access('879')) { $ci++; $col_status = $ci; }
      if (is_access('872')) { $ci++; $col_date = $ci; }
      if (is_access('873')) { $ci++; $col_from = $ci; }
      if (is_access('874')) { $ci++; $col_method = $ci; }
      if (is_access('875')) { $ci++; $col_type = $ci; }
      if (is_access('876')) { $ci++; $col_amount = $ci; }
      if (is_access('1038')) { $ci++; $col_bank = $ci; }
      if (is_access('877')) { $ci++; $col_remark = $ci; }
      if (is_access('878')) { $ci++; $col_transferred = $ci; }
    } else {
      if (is_access('894')) { $ci++; $col_status = $ci; }
      if (is_access('885')) { $ci++; $col_date = $ci; }
      if (is_access('886')) { $ci++; $col_from = $ci; }
      if (is_access('887')) { $ci++; $col_method = $ci; }
      if (is_access('888')) { $ci++; $col_type = $ci; }
      if (is_access('889')) { $ci++; $col_amount = $ci; }
      if (is_access('1039')) { $ci++; $col_bank = $ci; }
      if (is_access('890')) { $ci++; $col_remark = $ci; }
      if (is_access('891')) { $ci++; $col_transferred = $ci; }
      if (is_access('892')) { $ci++; $col_approved = $ci; }
      if (is_access('893')) { $ci++; $col_approval_date = $ci; }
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
        $(row).addClass('pc-total-row');
      }
    },
    "ajax": {
      "url": "<?php echo base_url('inventory/get_cash_collection_ajax'); ?>",
      "dataType": "json",
      "type": "POST",
      "data": function(data) {
        data.date_range = '<?php echo (isset($_GET['date_range'])) ? $_GET['date_range']:'' ?>';
        data.status = '<?php echo $status; ?>';
      },
      "dataSrc": function(json) {
        if (json.total_amount !== undefined) {
          $('#total_cash_collection_amount').html(json.total_amount);
        }
        var rows = json.data || [];
        var amountTotal = 0;
        for (var i = 0; i < rows.length; i++) {
          amountTotal += parseFloat(rows[i].amount_raw) || 0;
        }
        if (rows.length > 0) {
          rows.push({
            is_total: 1,
            sr_no: '',
            status: '',
            date: '<span class="fw-bold">TOTAL</span>',
            from_company: '',
            method_from: '',
            payment_type: '',
            amount: '<span class="fw-bold">' + fmtAmt(amountTotal) + '</span>',
            amount_raw: 0,
            bank_detail: '',
            remark: '',
            transferred_by: '',
            approved_by: '',
            approval_date: '',
            actions: ''
          });
        }
        return rows;
      },
      "beforeSend": function() { $('.loader').show(); },
      "complete": function() { $('.loader').hide(); }
    },
    "columns": [
      { "data": "sr_no", "className": "text-center" },
      <?php if ($status == 'pending') { ?>
        <?php if (is_access('879')) { ?>{ "data": "status", "className": "text-center" },<?php } ?>
        <?php if (is_access('872')) { ?>{ "data": "date", "className": "text-center" },<?php } ?>
        <?php if (is_access('873')) { ?>{ "data": "from_company" },<?php } ?>
        <?php if (is_access('874')) { ?>{ "data": "method_from", "className": "text-center" },<?php } ?>
        <?php if (is_access('875')) { ?>{ "data": "payment_type", "className": "text-center" },<?php } ?>
        <?php if (is_access('876')) { ?>{ "data": "amount", "className": "text-end" },<?php } ?>
        <?php if (is_access('1038')) { ?>{ "data": "bank_detail", "visible": false },<?php } ?>
        <?php if (is_access('877')) { ?>{ "data": "remark" },<?php } ?>
        <?php if (is_access('878')) { ?>{ "data": "transferred_by" },<?php } ?>
      <?php } else { ?>
        <?php if (is_access('894')) { ?>{ "data": "status", "className": "text-center" },<?php } ?>
        <?php if (is_access('885')) { ?>{ "data": "date", "className": "text-center" },<?php } ?>
        <?php if (is_access('886')) { ?>{ "data": "from_company" },<?php } ?>
        <?php if (is_access('887')) { ?>{ "data": "method_from", "className": "text-center" },<?php } ?>
        <?php if (is_access('888')) { ?>{ "data": "payment_type", "className": "text-center" },<?php } ?>
        <?php if (is_access('889')) { ?>{ "data": "amount", "className": "text-end" },<?php } ?>
        <?php if (is_access('1039')) { ?>{ "data": "bank_detail", "visible": false },<?php } ?>
        <?php if (is_access('890')) { ?>{ "data": "remark" },<?php } ?>
        <?php if (is_access('891')) { ?>{ "data": "transferred_by" },<?php } ?>
        <?php if (is_access('892')) { ?>{ "data": "approved_by" },<?php } ?>
        <?php if (is_access('893')) { ?>{ "data": "approval_date" },<?php } ?>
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
      'toggle-status': true, 'toggle-date': true, 'toggle-from-company': true, 'toggle-method': true,
      'toggle-type': true, 'toggle-amount': true, 'toggle-bank': false, 'toggle-remark': true,
      'toggle-transferred-by': true, 'toggle-approved-by': true, 'toggle-approval-date': true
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
    <?php if ($col_from) { ?>dataTable.column(<?php echo (int)$col_from; ?>).visible($('#toggle-from-company').is(':checked'), false);<?php } ?>
    <?php if ($col_method) { ?>dataTable.column(<?php echo (int)$col_method; ?>).visible($('#toggle-method').is(':checked'), false);<?php } ?>
    <?php if ($col_type) { ?>dataTable.column(<?php echo (int)$col_type; ?>).visible($('#toggle-type').is(':checked'), false);<?php } ?>
    <?php if ($col_amount) { ?>dataTable.column(<?php echo (int)$col_amount; ?>).visible($('#toggle-amount').is(':checked'), false);<?php } ?>
    <?php if ($col_bank) { ?>dataTable.column(<?php echo (int)$col_bank; ?>).visible($('#toggle-bank').is(':checked'), false);<?php } ?>
    <?php if ($col_remark) { ?>dataTable.column(<?php echo (int)$col_remark; ?>).visible($('#toggle-remark').is(':checked'), false);<?php } ?>
    <?php if ($col_transferred) { ?>dataTable.column(<?php echo (int)$col_transferred; ?>).visible($('#toggle-transferred-by').is(':checked'), false);<?php } ?>
    <?php if ($col_approved) { ?>dataTable.column(<?php echo (int)$col_approved; ?>).visible($('#toggle-approved-by').is(':checked'), false);<?php } ?>
    <?php if ($col_approval_date) { ?>dataTable.column(<?php echo (int)$col_approval_date; ?>).visible($('#toggle-approval-date').is(':checked'), false);<?php } ?>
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
    $('#toggle-status,#toggle-date,#toggle-from-company,#toggle-method,#toggle-type,#toggle-amount,#toggle-remark,#toggle-transferred-by,#toggle-approved-by,#toggle-approval-date')
      .prop('checked', true).closest('.filter-chip').addClass('active');
    $('#toggle-bank').prop('checked', false).closest('.filter-chip').removeClass('active');
    applyColumnFilters();
  });

  applyColumnFilters();
});
</script>
