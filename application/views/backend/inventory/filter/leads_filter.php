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
                                    <input type="hidden" name="search" value="true">

                                    <div class="col-lg-3 col-md-4 col-sm-6 col-12">
                                       <div class="form-group mb-0">
                                          <label>Assigned Date</label>
                                          <input type="text" autocomplete="off" class="form-control bg-white datepicker_assigned_date" name="assigned_date_range" id="filter_assigned_date_range" placeholder="Search Assigned Date">
                                       </div>
                                    </div>

                                    <div class="col-lg-2 col-md-3 col-sm-6 col-12">
                                       <label style="display: block;">&nbsp;</label>
                                       <div class="form-group mb-0">
                                          <button type="button" id="btn_reset_filter" class="btn btn-outline-danger mr-1">Reset</button>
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

<script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
<script type="text/javascript">
   $(document).ready(function() {
      $('.datepicker_assigned_date').daterangepicker({
         autoUpdateInput: false,
         autoApply: true,
         locale: { format: 'DD-MM-YYYY' }
      });

      $('.datepicker_assigned_date').on('apply.daterangepicker', function(ev, picker) {
         $(this).val(picker.startDate.format('DD-MM-YYYY') + ' - ' + picker.endDate.format('DD-MM-YYYY'));
         if (typeof dataTable !== 'undefined') {
            dataTable.draw();
         }
      });

      $('.datepicker_assigned_date').on('cancel.daterangepicker', function(ev, picker) {
         $(this).val('');
         if (typeof dataTable !== 'undefined') {
            dataTable.draw();
         }
      });

      $(document).on('click', '#btn_reset_filter', function() {
         $('#filter_assigned_date_range').val('');
         if (typeof dataTable !== 'undefined') {
            dataTable.draw();
         }
      });
   });
</script>
