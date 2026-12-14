<div class="filter-accordion accordion mx-filter mb-1" id="accordionFilter">
   <div class="collapse-margin card">
      <div class="card-header" id="headingOne" data-toggle="collapse" role="button" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
         <span class="lead collapse-title">
            <h4 class="mb-0"><i class="feather icon-filter"></i> Filter</h4>
         </span>
      </div>
      <div id="collapseOne" class="pb-1 collapse show" aria-labelledby="headingOne" data-parent="#accordionFilter">
         <section class="filter-section">
            <div class="row match-height">
               <div class="col-12">
                  <div class="card mb-0">
                     <div class="card-content">
                        <div class="card-body">
                           <form class="form form-vertical" id="form_filter" method="GET" onsubmit="return false;">
                              <div class="form-body">
                                 <div class="row">
                                    <div class="col-md-4 col-12">
                                       <div class="form-group mb-0">   
                                          <label>Date</label>
                                          <div class="input-group">
                                             <button type="button" id="btn_prev_date" class="btn btn-outline-primary" title="Previous Day">
                                                <i class="fa fa-chevron-left"></i>
                                             </button>
                                             <input type="text" autocomplete="off" class="form-control bg-white flatpickr-max" name="date" id="filter_date" value="<?php echo isset($_GET['date']) && !empty($_GET['date']) ? $_GET['date'] : date('Y-m-d'); ?>" max="<?php echo date('Y-m-d'); ?>" placeholder="YYYY-MM-DD">
                                             <button type="button" id="btn_next_date" class="btn btn-outline-primary" title="Next Day">
                                                <i class="fa fa-chevron-right"></i>
                                             </button>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="col-md-3 col-12">
                                       <label style="display: block;">&nbsp; </label>
                                       <div class="form-group mb-0">
                                          <button type="submit" id="btn_search_filter" class="btn btn-primary mr-1 mb-0 waves-effect waves-float waves-light">Submit</button>
                                          <a href="<?php echo site_url('inventory/customer_calls'); ?>"><button type="button" class="btn btn-outline-danger mr-1">Reset</button></a>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </form>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>
   </div>
</div>

<script type="text/javascript">
    $(document).ready(function() {
        var maxDateStr = "<?php echo date('Y-m-d'); ?>";
        var fpInstance = null;

        function shiftDate(dateStr, deltaDays) {
            var base = (dateStr && /^\d{4}-\d{2}-\d{2}$/.test(dateStr)) ? dateStr : maxDateStr;
            var parts = base.split('-');
            var dt = new Date(parseInt(parts[0], 10), parseInt(parts[1], 10) - 1, parseInt(parts[2], 10) + deltaDays);
            var yyyy = dt.getFullYear();
            var mm = String(dt.getMonth() + 1).padStart(2, '0');
            var dd = String(dt.getDate()).padStart(2, '0');
            return yyyy + '-' + mm + '-' + dd;
        }

        function syncNextButtonState() {
            var currentVal = ($('#filter_date').val() || '').trim();
            $('#btn_next_date').prop('disabled', !currentVal || currentVal >= maxDateStr);
        }

        function applyDateFilter(newDateStr) {
            var fp = (document.getElementById('filter_date') && document.getElementById('filter_date')._flatpickr) || fpInstance;
            if (fp && typeof fp.setDate === 'function') {
                fp.setDate(newDateStr, false);
            }
            $('#filter_date').val(newDateStr);
            syncNextButtonState();
            if ($.fn.DataTable && $.fn.DataTable.isDataTable('#customer-calls-datatable')) {
                $('#customer-calls-datatable').DataTable().ajax.reload();
            } else if (typeof dataTable !== 'undefined') {
                dataTable.draw();
            }
        }

        if (typeof $.fn.flatpickr !== 'undefined') {
            fpInstance = $('#filter_date').flatpickr({
                dateFormat: "Y-m-d",
                maxDate: maxDateStr,
                defaultDate: "<?php echo isset($_GET['date']) && !empty($_GET['date']) ? $_GET['date'] : date('Y-m-d'); ?>",
                onChange: function() {
                    syncNextButtonState();
                }
            });
        }

        $('#filter_date').on('change', function() {
            syncNextButtonState();
        });

        $('#btn_prev_date').on('click', function() {
            var prevDate = shiftDate($('#filter_date').val(), -1);
            applyDateFilter(prevDate);
        });

        $('#btn_next_date').on('click', function() {
            var nextDate = shiftDate($('#filter_date').val(), 1);
            if (nextDate <= maxDateStr) {
                applyDateFilter(nextDate);
            }
        });

        syncNextButtonState();

        $('#form_filter').on('submit', function(e) {
            e.preventDefault();
            if (typeof dataTable !== 'undefined') {
                dataTable.draw();
            }
        });
    });
</script>
