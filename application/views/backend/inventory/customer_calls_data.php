<link rel="stylesheet" type="text/css" href="<?= base_url();?>app-assets/vendors/css/tables/datatable/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/datatables.buttons.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/jszip.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/pdfmake.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/vfs_fonts.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/buttons.html5.min.js"></script>
<script src="<?= base_url();?>app-assets/vendors/js/tables/datatable/buttons.print.min.js"></script>

<div class="row" id="table-bordered">
    <?php include('filter/customer_calls_filter.php'); ?>
    <?php include('nav/nav_leads.php'); ?>
    <div class="col-12">
      <div class="card" style="border-top-left-radius: 0px;">
        <div class="card-body">
          <div class="row">
              <div class="col-md-12 mt-10">
                <h5 class="mb-0"><b>Customer Calls <span id="total_count"> (0)</span></b></h5>
              </div>
          </div>
        </div>
        <div class="card-datatable d-report mb-2">
          <table class="table customer-calls-table" id="customer-calls-datatable">
            <thead>
              <tr>
                <th>#</th>
                <?php if (is_access('572')) { ?><th>Staff</th><?php } ?>
                <?php if (is_access('573')) { ?><th>Distributor</th><?php } ?>
                <?php if (is_access('574')) { ?><th>Company Name</th><?php } ?>
                <?php if (is_access('575')) { ?><th>Customer Name</th><?php } ?>
                <?php if (is_access('576')) { ?><th>Mobile/Whatsapp No</th><?php } ?>
                <?php if (is_access('577')) { ?><th>Type</th><?php } ?>
                <?php if (is_access('578')) { ?><th>Status</th><?php } ?>
                <?php if (is_access('579')) { ?><th>Remark</th><?php } ?>
                <?php if (is_access('580')) { ?><th>Follow Up Date</th><?php } ?>
                <?php if (is_access('581')) { ?><th>Added Date</th><?php } ?>
                <?php if (is_access('582')) { ?><th>Added By</th><?php } ?>
              </tr>
            </thead>
          </table>
        </div>
      </div>
    </div>
</div>

<script type="text/javascript">       
    $(document).ready(function($) {
    	dataTable = $('#customer-calls-datatable').DataTable({ 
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
                "url": "<?php echo base_url('inventory/get_customer_calls'); ?>",
                "dataType": "json",
                "type": "POST",
                "data": function(d) {
                    d.date = $('#filter_date').val();
                },
                "beforeSend": function() {
                  $('.loader').show();
                },
                "complete": function() {
                  $('.loader').hide();
                }
            },   
                     
            "columns": [
                { "data": "sr_no" },
                <?php if (is_access('572')) { ?>{ "data": "staff" },<?php } ?>
                <?php if (is_access('573')) { ?>{ "data": "distributor" },<?php } ?>
                <?php if (is_access('574')) { ?>{ "data": "name" },<?php } ?>
                <?php if (is_access('575')) { ?>{ "data": "owner_name" },<?php } ?>
                <?php if (is_access('576')) { ?>{ "data": "mobile_whatsapp" },<?php } ?>
                <?php if (is_access('577')) { ?>{ "data": "type" },<?php } ?>
                <?php if (is_access('578')) { ?>{ "data": "status" },<?php } ?>
                <?php if (is_access('579')) { ?>{ "data": "remark" },<?php } ?>
                <?php if (is_access('580')) { ?>{ "data": "follow_up_date" },<?php } ?>
                <?php if (is_access('581')) { ?>{ "data": "created_at" },<?php } ?>
                <?php if (is_access('582')) { ?>{ "data": "added_by_name" },<?php } ?>
            ], 
           
            "buttons": [
                <?php if (is_access('583')) { ?>
                {
                    "extend": 'excel',
                    "text": '<button class="btn btn-success waves-effect waves-float waves-light"><i class="fa fa-file-excel-o"></i> Excel</button>',
                },
                {
                    "extend": 'pdfHtml5',
                    "orientation": 'landscape',
                    "text": '<button class="btn btn-danger waves-effect waves-float waves-light"><i class="fa fa-file-pdf-o"></i> PDF</button>',  
                }
                <?php } ?>
            ], 
           
            "infoCallback": function( settings, start, end, max, total, pre ) {
                $(".loader").fadeOut("slow"); 
                $('#total_count').html('('+total+')');
                return 'Showing ' +start+ ' to ' + end + ' of '+ total + ' entries';
            },

            'columnDefs': [
                {
                    "targets": 0,
                    "className": "text-center",
                },
            ]
            
        }).on('draw.dt', function () { 
            $(".loader").fadeOut("slow"); 
        });
    });
</script>
