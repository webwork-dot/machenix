<link rel="stylesheet" type="text/css" href="<?= base_url();?>app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/jszip.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>

<style>
    .table-error td{
    	background: #febdb9;
        color: #3c3a3a;
        font-weight: 600 !important;
    }

	.fixedElement{
		background : white;
		border-radius: .428rem;
	}
    .so-table-title-row {
        gap: 10px;
        margin-bottom: 4px;
    }
    .so-table-title-row .stock-filter-dropdown {
        position: relative;
        z-index: 5;
    }
    .so-table-title-row .stock-filter-menu {
        min-width: 320px;
        max-width: 360px;
    }
    .so-table-title-row .stock-pill-nav {
        margin-left: auto;
    }
</style>

<?php include('filter/sales_order_filter.php'); ?>
	
<div class="row" id="table-bordered">
    <?php include('nav/nav_sales_order.php'); ?>

   <div class="col-12">
      <div class="card" style="border-top-left-radius: 0;">
         <?php
            $so_can_scope = is_access('1047');
            $so_scope = ($so_can_scope && isset($_GET['scope']) && $_GET['scope'] === 'all') ? 'all' : 'mine';
         ?>
         <div class="card-body pb-0">
             <div class="d-flex align-items-center flex-wrap gap-1 so-table-title-row">
                   <h5 class="mb-0">
                       <b>Total Intimation Sales Order <span id="total_count"> (0)</span></b>
				  </h5>

                <?php if (is_access('1032') || is_access('1033') || is_access('1038') || is_access('1042')) { ?>
                <div class="dropdown stock-filter-dropdown ms-50">
                    <button class="btn-filter-dropdown dropdown-toggle" type="button" id="soFilterDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                        <i class="feather icon-filter"></i>
                        <span>Filters</span>
                        <span class="filter-count-badge" id="filter-active-count">0</span>
                    </button>
                    <div class="dropdown-menu stock-filter-menu" aria-labelledby="soFilterDropdown">
                        <div class="filter-menu-header">
                            <span class="title">Table Filters</span>
                        </div>
                        <div class="filter-menu-body" id="column-filters-container">
                            <div class="filter-menu-label">Columns</div>
                            <?php if (is_access('1032')) { ?>
                            <label class="filter-chip active" for="toggle-booking-date" title="Toggle Booking Date column">
                                <input type="checkbox" id="toggle-booking-date" class="column-filter-checkbox" checked>
                                <span class="chip-box"><i class="feather icon-check"></i></span>
                                <span class="chip-text">Booking Date</span>
                            </label>
                            <?php } ?>
                            <?php if (is_access('1033')) { ?>
                            <label class="filter-chip active" for="toggle-delivery-date" title="Toggle Delivery Date column">
                                <input type="checkbox" id="toggle-delivery-date" class="column-filter-checkbox" checked>
                                <span class="chip-box"><i class="feather icon-check"></i></span>
                                <span class="chip-text">Delivery Date</span>
                            </label>
                            <?php } ?>
                            <?php if (is_access('1038')) { ?>
                            <label class="filter-chip" for="toggle-warehouse" title="Toggle Warehouse column">
                                <input type="checkbox" id="toggle-warehouse" class="column-filter-checkbox">
                                <span class="chip-box"><i class="feather icon-check"></i></span>
                                <span class="chip-text">Warehouse</span>
                            </label>
                            <?php } ?>
                            <?php if (is_access('1042')) { ?>
                            <label class="filter-chip active" for="toggle-sales-person" title="Toggle Sales Person column">
                                <input type="checkbox" id="toggle-sales-person" class="column-filter-checkbox" checked>
                                <span class="chip-box"><i class="feather icon-check"></i></span>
                                <span class="chip-text">Sales Person</span>
                            </label>
                            <?php } ?>
                        </div>
                        <div class="filter-menu-footer">
                            <button type="button" class="btn-reset-filters" id="btn-reset-col-filters" title="Reset column filters to default">
                                <i class="feather icon-rotate-ccw"></i> Reset Filters
                            </button>
                        </div>
                    </div>
                </div>
                <?php } ?>
                <?php if ($so_can_scope) { ?>
                <div class="stock-pill-nav" id="so-intimation-scope-pills" role="tablist" aria-label="Intimation Scope">
                    <button type="button" class="stock-pill-btn<?php echo $so_scope === 'mine' ? ' active' : ''; ?>" data-so-scope="mine" title="My Intimation">
                        <span class="pill-dot dot-all"></span> My Intimation
                    </button>
                    <button type="button" class="stock-pill-btn<?php echo $so_scope === 'all' ? ' active' : ''; ?>" data-so-scope="all" title="Show all intimation orders">
                        <span class="pill-dot dot-white"></span> All
                    </button>
                </div>
                <?php } ?>
             </div>
         </div>
        <div class="card-datatable d-report mb-2">
            <table class="table leads-table" id="report-datatable">
               <thead>
                  <tr>
					<th>#</th>
					<?php if (is_access('1032')) { ?><th>Booking Date</th><?php } ?>
					<?php if (is_access('1033')) { ?><th>Delivery Date</th><?php } ?>
					<?php if (is_access('1034')) { ?><th>Booking Days</th><?php } ?>
					<?php if (is_access('1035')) { ?><th>Company</th><?php } ?>
					<?php if (is_access('1036')) { ?><th>Customer Name</th><?php } ?>
					<?php if (is_access('1037')) { ?><th>Order No</th><?php } ?>
					<?php if (is_access('1038')) { ?><th>Warehouse</th><?php } ?>
					<?php if (is_access('1046')) { ?><th>Total Qty</th><?php } ?>
					<?php if (is_access('1039')) { ?><th>Intimation Quantity</th><?php } ?>
					<?php if (is_access('1040')) { ?><th>Tot Product</th><?php } ?>
					<?php if (is_access('1041')) { ?><th>Tot Amt</th><?php } ?>
					<?php if (is_access('1042')) { ?><th>Sales Person</th><?php } ?>
					<?php if (is_access('1043')) { ?><th>Status</th><?php } ?>
					<?php if (is_access('1044')) { ?><th>Remark</th><?php } ?>
					<?php if (is_access('1045')) { ?><th>Actions</th><?php } ?>
                  </tr>
               </thead>
            </table>
         </div>
      </div>
   </div>
</div>

<script type="text/javascript">
    $(document).ready(function($) {
    	var dataTable = $('#report-datatable').DataTable({ 
    	    "dom": '<"d-flex justify-content-between align-items-center mx-0 row"<"col-sm-12 col-md-6"l B><"col-sm-12 col-md-6"f>>t<"d-flex justify-content-between mx-0 row"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6"p>>',
            "ordering": false,
            "sDom": 'rt<"dtPagination"lp><"clear">',
            "pagingType": "simple_numbers",
            "processing": true,
            'scrollX': true,
            "serverSide": true, 
            "lengthChange": true,  
            "language" : {
                sLengthMenu: "_MENU_",
                'processing': $('.loader').show()
            },	
            "drawCallback": function (settings, json) {
                $('[data-toggle="tooltip"]').tooltip('update');
            },
      
            "ajax":{
                "url": "<?php echo base_url('inventory/get_sales_order_intimation'); ?>",
                "dataType": "json",
                "type": "POST",
                "data": function(data){
                    data.date_range = '<?php echo (isset($_GET['date_range'])) ? $_GET['date_range']:'' ?>';	
                    data.delivery_date_range = '<?php echo (isset($_GET['delivery_date_range'])) ? $_GET['delivery_date_range']:'' ?>';
                    data.customer_id = '<?php echo (isset($_GET['customer_id'])) ? $_GET['customer_id']:'' ?>';	
                    data.scope = '<?php echo $so_scope; ?>';	
                },
                "beforeSend": function() {
                    $('.loader').show();
                },
                "complete": function() {
                    $('.loader').hide();
                }
            },   
                     
            "columns": [
                { "data": "sr_no", "className": "text-center" },
                <?php if (is_access('1032')) { ?>{ "data": "booking_date", "className": "text-center" },<?php } ?>
                <?php if (is_access('1033')) { ?>{ "data": "delivery_date", "className": "text-center" },<?php } ?>
                <?php if (is_access('1034')) { ?>{ "data": "booking_days", "className": "text-center" },<?php } ?>
                <?php if (is_access('1035')) { ?>{ "data": "company_name" },<?php } ?>
                <?php if (is_access('1036')) { ?>{ "data": "customer_name" },<?php } ?>
                <?php if (is_access('1037')) { ?>{ "data": "order_no" },<?php } ?>
                <?php if (is_access('1038')) { ?>{ "data": "warehouse_name", "visible": false },<?php } ?>
                <?php if (is_access('1046')) { ?>{ "data": "total_qty", "className": "text-center" },<?php } ?>
                <?php if (is_access('1039')) { ?>{ "data": "qty", "className": "text-center" },<?php } ?>
                <?php if (is_access('1040')) { ?>{ "data": "total_pro", "className": "text-center" },<?php } ?>
                <?php if (is_access('1041')) { ?>{ "data": "grand_total", "className": "text-center" },<?php } ?>
                <?php if (is_access('1042')) { ?>{ "data": "sales_person" },<?php } ?>
                <?php if (is_access('1043')) { ?>{ "data": "status", "className": "text-center" },<?php } ?>
                <?php if (is_access('1044')) { ?>{ "data": "remark" },<?php } ?>
                <?php if (is_access('1045')) { ?>{ "data": "action" },<?php } ?>
             ],
            
             "buttons": [], 
           
             "infoCallback": function( settings, start, end, max, total, pre ) {
                 $(".loader").fadeOut("slow"); 
                 $('#total_count').html('('+total+')');
                 return 'Showing ' +start+ ' to ' + end + ' of '+ total + ' entries';
             }, 
			createdRow: function (row, data, index) {
                   if(data['error']=='1'){
                    $(row).addClass('table-error');
                   }
            },
           
        }).on('draw.dt', function () { 
            $(".loader").fadeOut("slow"); 
        });

        <?php
            $ci = 0;
            $col_booking = $col_delivery = $col_warehouse = $col_sales = 0;
            if (is_access('1032')) { $ci++; $col_booking = $ci; }
            if (is_access('1033')) { $ci++; $col_delivery = $ci; }
            if (is_access('1034')) { $ci++; }
            if (is_access('1035')) { $ci++; }
            if (is_access('1036')) { $ci++; }
            if (is_access('1037')) { $ci++; }
            if (is_access('1038')) { $ci++; $col_warehouse = $ci; }
            if (is_access('1046')) { $ci++; }
            if (is_access('1039')) { $ci++; }
            if (is_access('1040')) { $ci++; }
            if (is_access('1041')) { $ci++; }
            if (is_access('1042')) { $ci++; $col_sales = $ci; }
        ?>
        var col_booking = <?php echo (int) $col_booking; ?>;
        var col_delivery = <?php echo (int) $col_delivery; ?>;
        var col_warehouse = <?php echo (int) $col_warehouse; ?>;
        var col_sales = <?php echo (int) $col_sales; ?>;

        function updateFilterCount() {
            var defaults = {
                <?php if (is_access('1032')) { ?>'toggle-booking-date': true,<?php } ?>
                <?php if (is_access('1033')) { ?>'toggle-delivery-date': true,<?php } ?>
                <?php if (is_access('1038')) { ?>'toggle-warehouse': false,<?php } ?>
                <?php if (is_access('1042')) { ?>'toggle-sales-person': true<?php } ?>
            };
            var count = 0;
            $.each(defaults, function (id, defaultOn) {
                if ($('#' + id).length && $('#' + id).is(':checked') !== defaultOn) {
                    count++;
                }
            });
            var $badge = $('#filter-active-count');
            $badge.text(count);
            $badge.toggleClass('has-count', count > 0);
        }

        function applyColumnFilters() {
            <?php if (is_access('1032')) { ?>dataTable.column(col_booking).visible($('#toggle-booking-date').is(':checked'), false);<?php } ?>
            <?php if (is_access('1033')) { ?>dataTable.column(col_delivery).visible($('#toggle-delivery-date').is(':checked'), false);<?php } ?>
            <?php if (is_access('1038')) { ?>dataTable.column(col_warehouse).visible($('#toggle-warehouse').is(':checked'), false);<?php } ?>
            <?php if (is_access('1042')) { ?>dataTable.column(col_sales).visible($('#toggle-sales-person').is(':checked'), false);<?php } ?>
            dataTable.columns.adjust();
            updateFilterCount();
        }

        $('.column-filter-checkbox').on('change', function() {
            var isChecked = $(this).is(':checked');
            $(this).closest('.filter-chip').toggleClass('active', isChecked);
            applyColumnFilters();
        });

        $('#btn-reset-col-filters').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            <?php if (is_access('1032')) { ?>$('#toggle-booking-date').prop('checked', true).closest('.filter-chip').addClass('active');<?php } ?>
            <?php if (is_access('1033')) { ?>$('#toggle-delivery-date').prop('checked', true).closest('.filter-chip').addClass('active');<?php } ?>
            <?php if (is_access('1038')) { ?>$('#toggle-warehouse').prop('checked', false).closest('.filter-chip').removeClass('active');<?php } ?>
            <?php if (is_access('1042')) { ?>$('#toggle-sales-person').prop('checked', true).closest('.filter-chip').addClass('active');<?php } ?>
            applyColumnFilters();
        });

        updateFilterCount();

        <?php if (!empty($so_can_scope)) { ?>
        $(document).on('click', '#so-intimation-scope-pills .stock-pill-btn', function () {
            var scope = $(this).attr('data-so-scope');
            var currentScope = '<?php echo $so_scope; ?>';
            if (!scope || scope === currentScope) {
                return;
            }
            var url = new URL(window.location.href);
            url.searchParams.set('scope', scope);
            window.location.href = url.toString();
        });
        <?php } ?>
    });
</script>
