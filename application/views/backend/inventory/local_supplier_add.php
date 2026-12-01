<div class="row">
  <div class="col-12">
    <!-- profile -->
    <div class="card">
      <div class="card-body py-1 my-0">

        <?php echo form_open('inventory/local-supplier/add_post', ['class' => 'add-ajax-ph-form','onsubmit' => 'return checkForm(this);']);?>

        <!-- Personal Info Section -->
        <div class="row mb-2">
          <div class="col-12">
            <h5 class="mb-2">Personal Info</h5>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Supplier Name <span class="required">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Supplier Name" name="name" required="">
            </div>
          </div>
          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group" style="margin-top: 30px;">
              <div class="form-check">
                <input type="checkbox" class="form-check-input" name="is_company_supplier" id="is_company_supplier" value="1">
                <label class="form-check-label" for="is_company_supplier">Company Supplier</label>
              </div>
            </div>
          </div>
          <div class="col-12 col-sm-4 mb-1" id="company_supplier_wrap" style="display:none;">
            <div class="form-group">
              <label>Select Company <span class="required">*</span></label>
              <select class="form-select select2" name="company_supplier_id" id="company_supplier_id">
                <option value="">Select Company</option>
                <?php foreach(($link_companies ?? []) as $link_company){ ?>
                  <option value="<?php echo $link_company['id']; ?>"><?php echo $link_company['name']; ?></option>
                <?php } ?>
              </select>
            </div>
          </div>
          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Contact Person Name </label>
              <input type="text" class="form-control" placeholder="Enter Contact Name" name="contact_name">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group d-flex flex-column">
              <label>Contact Person No</label>
                <input class="form-control cphone" style="padding-left: 84px;" type="text" name="contact_no" onkeypress="return isNumberKey(event,this)" minlength="10" maxlength="15" placeholder="Enter Contact No" autocomplete="off">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Email </label>
              <input type="email" class="form-control" placeholder="Enter Email" name="email">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group d-flex flex-column">
              <label>Telephone No </label>
              <input class="form-control tphone" style="padding-left: 84px;" type="text" name="tel_no" onkeypress="return isNumberKey(event,this)" minlength="10" maxlength="15" placeholder="Enter Telephone No" autocomplete="off">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Address 1 <span class="required">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Address 1" name="address" required="">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Address 2 <span class="required">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Address 2" name="address_2" required="">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Address 3 <span class="required">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Address 3" name="address_3" required="">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Pincode <span class="required">*</span></label>
              <input type="text" class="form-control" placeholder="Enter Pincode" name="pincode" required="">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>GST Name </label>
              <input type="text" class="form-control" placeholder="Enter GST Name" name="gst_name">
            </div>
          </div>
          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>GST No. </label>
              <input type="text" class="form-control" placeholder="Enter GST No." name="gst_no">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <label class="form-label" for="country">Select Country </label>
            <select class=" form-select select2 country_id" name="country_id" onchange="get_states_(this.value);">
              <option value="">Select Country</option>
              <?php foreach($countries as $country){?>
              <option value="<?php echo $country['id'];?>"><?php echo $country['name'];?></option>
              <?php }?>
            </select>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <label class="form-label" for="state">Select State </label>
            <select class=" form-select select2 state_id" name="state_id" id="state_id_" onchange="get_city_(this.value);">
              <option value="">Select State</option>
              <?php foreach($states as $state){?>
              <option value="<?php echo $state['id'];?>"><?php echo $state['name'];?></option>
              <?php }?>
            </select>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <label class="form-label" for="city">Select City </label>
            <select class=" form-select select2 city_id" name="city_id" id="states_">
              <option value="">Select City</option>
            </select>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>State Code </label>
              <input type="text" class="form-control" placeholder="Enter State Code" name="state_code">
            </div>
          </div>
        </div>

        <!-- Account Info Section -->
        <div class="row mb-2">
          <div class="col-12">
            <h5 class="mb-2">Account Info</h5>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Beneficiary </label>
              <input type="text" class="form-control" placeholder="Enter Beneficiary Name" name="beneficiary">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Account No </label>
              <input type="text" class="form-control" placeholder="Enter Account Number" name="account_no">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Advising Bank </label>
              <input type="text" class="form-control" placeholder="Enter Advising Bank" name="advising_bank">
            </div>
          </div>

          <div class="col-12 mb-1">
            <div class="form-group">
              <label>Bank Address </label>
              <textarea class="form-control" rows="3" placeholder="Enter Bank Address" name="bank_address"></textarea>
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>SWIFT Code </label>
              <input type="text" class="form-control" placeholder="Enter SWIFT Code" name="swift_code">
            </div>
          </div>

          <div class="col-12 col-sm-4 mb-1">
            <div class="form-group">
              <label>Opening Balance (INR) </label>
              <input type="number" step="0.01" class="form-control" placeholder="0.00" name="outstanding_inr" value="0.00">
            </div>
          </div>

          <div class="col-12 col-sm-3 mb-1 pr_img_div" id="pr_img_div">
            <div class="form-group">
              <label>Signature Image </label>
              <input type="file" name="signature_image" value="fileupload" id="fileupload" accept=".png,image/png" onchange="validatePNGFile(this)">
              <small class="text-muted d-block mt-1">Only PNG image files are allowed</small>
              <div id="file_error" class="text-danger mt-1" style="display:none;"></div>
            </div>
          </div>

        </div>

        <div class="col-12">
          <button type="submit"
            class="dt-button add-new btn btn-primary waves-effect waves-float waves-light mt-1 me-1 btnf btn_verify"
            name="btn_verify"><?php echo get_phrase('submit'); ?></button>
        </div>
      </div>
      <?php echo form_close(); ?>
      <!--/ form -->
    </div>
  </div>
</div>
</div>

<script>
function get_states_(country_id) {
  $.ajax({
    type: "POST",
    url: "<?php echo base_url();?>admin/get_states",
    data: { country_id: country_id },
    success: function(response) {
      $("#state_id_").html(response);
      $("#states_").html('<option value="">Select City</option>'); // Clear cities
    }
  });
}

function get_city_(state_id) {
  $.ajax({
    type: "POST",
    url: "<?php echo base_url();?>admin/get_cities",
    data: { state_id: state_id },
    success: function(response) {
      $("#states_").html(response);
    }
  });
}

function validatePNGFile(input) {
  var fileError = document.getElementById('file_error');
  fileError.style.display = 'none';
  fileError.textContent = '';
  
  if (input.files && input.files[0]) {
    var file = input.files[0];
    var fileName = file.name.toLowerCase();
    var fileExtension = fileName.substring(fileName.lastIndexOf('.') + 1);
    
    // Check if file is PNG
    if (fileExtension !== 'png' && file.type !== 'image/png') {
      fileError.textContent = 'Only PNG image files are allowed. Please select a PNG file.';
      fileError.style.display = 'block';
      input.value = ''; // Clear the file input
      return false;
    }
  }
  return true;
}

  function toggleCompanySupplier() {
    var enabled = $('#is_company_supplier').is(':checked');
    if (enabled) {
      $('#company_supplier_wrap').show();
      $('#company_supplier_id').prop('required', true);
    } else {
      $('#company_supplier_wrap').hide();
      $('#company_supplier_id').prop('required', false).val('').trigger('change');
    }
  }

  $(document).ready(function () {
    $('#is_company_supplier').on('change', toggleCompanySupplier);
    toggleCompanySupplier();

    $(document).on('focus', '.state_id + .select2 .select2-selection', function () {
      $('.state_id').select2('open');
    });
    
    $(document).on('focus', '.city_id + .select2 .select2-selection', function () {
      $('.city_id').select2('open');
    });
  });
</script>
