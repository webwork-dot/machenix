<div class="row">
  <div class="col-12">
    <!-- profile -->
    <div class="card">
      <div class="card-body py-1 my-0">
          <?php echo form_open('inventory/local-supplier/edit_post/'.$id, ['class' => 'add-ajax-ph-form','onsubmit' => 'return checkForm(this);']);?>   
              
           <div class="row">
            
            <!-- Personal Info Section -->
            <div class="col-12 mb-2">
              <h5 class="mb-2">Personal Info</h5>
            </div>
            
            <?php
              $is_company_supplier = (int) ($data['is_company_supplier'] ?? 0);
              $linked_supplier_company_id = (int) ($data['company_supplier_id'] ?? 0);
              $linked_supplier_company_name = $data['company_supplier_name'] ?? '';
            ?>
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Supplier Name <span class="required">*</span></label>
                    <input type="text" class="form-control" placeholder="Enter Supplier Name" name="name" value="<?php echo $data['name']; ?>" required="">
                </div>
            </div>
            <div class="col-12 col-sm-4 mb-1">
              <div class="form-group" style="margin-top: 30px;">
                <div class="form-check">
                  <input type="checkbox" class="form-check-input" name="is_company_supplier" id="is_company_supplier" value="1"
                    <?php echo $is_company_supplier === 1 ? 'checked disabled' : ''; ?>>
                  <?php if ($is_company_supplier === 1) { ?>
                    <input type="hidden" name="is_company_supplier" value="1">
                  <?php } ?>
                  <label class="form-check-label" for="is_company_supplier">Company Supplier</label>
                </div>
              </div>
            </div>
            <div class="col-12 col-sm-4 mb-1" id="company_supplier_wrap" style="<?php echo $is_company_supplier === 1 ? '' : 'display:none;'; ?>">
              <div class="form-group">
                <label>Select Company <span class="required">*</span></label>
                <?php if ($is_company_supplier === 1) { ?>
                  <input type="hidden" name="company_supplier_id" value="<?php echo $linked_supplier_company_id; ?>">
                  <input type="text" class="form-control" value="<?php echo htmlspecialchars($linked_supplier_company_name); ?>" readonly>
                <?php } else { ?>
                  <select class="form-select select2" name="company_supplier_id" id="company_supplier_id">
                    <option value="">Select Company</option>
                    <?php foreach(($link_companies ?? []) as $link_company){ ?>
                      <option value="<?php echo $link_company['id']; ?>"><?php echo $link_company['name']; ?></option>
                    <?php } ?>
                  </select>
                <?php } ?>
              </div>
            </div>
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Contact Person Name </label>
                     <input type="text" class="form-control" placeholder="Enter Contact Name" name="contact_name" value="<?php echo $data['contact_name']; ?>">
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group d-flex flex-column">
                    <label>Contact Person No </label>
                     <input type="text" class="form-control cphone" style="padding-left: 84px;" onkeypress="return isNumberKey(event,this)"
                      minlength="10" maxlength="15" placeholder="Enter Contact No" name="contact_no" value="<?php echo $data['contact_no']; ?>" 
                      data-code="<?php echo isset($data['c_code']) ? $data['c_code'] : ''; ?>" autocomplete="off">
                </div>
            </div>

            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Email </label>
                     <input type="email" class="form-control" placeholder="Enter Email" name="email" value="<?php echo isset($data['email']) ? $data['email'] : ''; ?>">
                </div>
            </div>

            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group d-flex flex-column">
                    <label>Telephone No </label>
                     <input type="text" class="form-control tphone" style="padding-left: 84px;" onkeypress="return isNumberKey(event,this)"
                      maxlength="15" placeholder="Enter Telephone No" name="tel_no" value="<?php echo isset($data['tel_no']) ? $data['tel_no'] : ''; ?>" 
                      data-code="<?php echo isset($data['t_code']) ? $data['t_code'] : ''; ?>" autocomplete="off">
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Address 1 <span class="required">*</span></label>
                     <input type="text" class="form-control" placeholder="Enter Address 1" name="address" value="<?php echo $data['address']; ?>" required="">
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Address 2 <span class="required">*</span></label>
                     <input type="text" class="form-control" placeholder="Enter Address 2" name="address_2" value="<?php echo $data['address_2']; ?>" required="">
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Address 3 <span class="required">*</span></label>
                     <input type="text" class="form-control" placeholder="Enter Address 3" name="address_3" value="<?php echo $data['address_3']; ?>" required="">
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Pincode <span class="required">*</span></label>
                     <input type="text" class="form-control" placeholder="Enter Pincode" name="pincode" value="<?php echo $data['pincode']; ?>" required="">
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>GST Name </label>
                     <input type="text" class="form-control" placeholder="Enter GST Name" name="gst_name" value="<?php echo $data['gst_name']; ?>">
               </div>
            </div>
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>GST No. </label>
                     <input type="text" class="form-control" placeholder="Enter GST No." name="gst_no" value="<?php echo $data['gst_no']; ?>">
               </div>
            </div>

            <div class="col-12 col-sm-4 mb-1">
              <label class="form-label" for="country">Select Country </label>
              <select class=" form-select select2 country_id" name="country_id" onchange="get_states_(this.value);">
                <option value="">Select Country</option>
                <?php foreach($countries as $country){?>
                <option value="<?php echo $country['id'];?>" <?php if($country['id'] == $data['country_id']){ echo 'selected'; } ?>><?php echo $country['name'];?></option>
                <?php }?>
              </select>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
              <label class="form-label" for="state">Select State </label>
              <select class="form-select select2 state_id" name="state_id" id="state_id_" onchange="get_city_(this.value);"  >
                <option value="">Select State</option>
                <?php foreach($states as $state){?>
                <option value="<?php echo $state['id']; ?>" <?php if($state['id']== $data['state_id']) { echo 'selected';} ?>><?php echo $state['name'] ?></option>';
                <?php }?>
              </select>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
              <label class="form-label" for="city">Select City </label>
              <select class="form-select select2 city_id" name="city_id"  id="states_" >
                <option value="">Select City</option>
                <?php foreach($citys as $cit){?>
                <option value="<?php echo $cit['id'];?>" <?php if($cit['id'] == $data['city_id']){ echo 'selected'; } ?>><?php echo $cit['name'];?></option>
                <?php }?>
              </select>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>State Code </label>
                     <input type="text" class="form-control" placeholder="Enter State Code" name="state_code" value="<?php echo $data['state_code']; ?>">
                </div>
            </div>

            <!-- Account Info Section -->
            <div class="col-12 mb-2 mt-2">
              <h5 class="mb-2">Account Info</h5>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Beneficiary </label>
                    <input type="text" class="form-control" placeholder="Enter Beneficiary Name" name="beneficiary" value="<?php echo isset($data['beneficiary']) ? $data['beneficiary'] : ''; ?>">
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Account No </label>
                    <input type="text" class="form-control" placeholder="Enter Account Number" name="account_no" value="<?php echo isset($data['account_no']) ? $data['account_no'] : ''; ?>">
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Advising Bank </label>
                    <input type="text" class="form-control" placeholder="Enter Advising Bank" name="advising_bank" value="<?php echo isset($data['advising_bank']) ? $data['advising_bank'] : ''; ?>">
                </div>
            </div>
            
            <div class="col-12 mb-1">
                <div class="form-group">
                    <label>Bank Address </label>
                    <textarea class="form-control" rows="3" placeholder="Enter Bank Address" name="bank_address" ><?php echo isset($data['bank_address']) ? $data['bank_address'] : ''; ?></textarea>
                </div>
            </div>
            
            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>SWIFT Code </label>
                    <input type="text" class="form-control" placeholder="Enter SWIFT Code" name="swift_code" value="<?php echo isset($data['swift_code']) ? $data['swift_code'] : ''; ?>">
                </div>
            </div>

            <div class="col-12 col-sm-4 mb-1">
                <div class="form-group">
                    <label>Opening Balance (INR) </label>
                    <input type="number" step="0.01" class="form-control" placeholder="0.00" name="outstanding_inr" value="<?php echo isset($data['outstanding_inr']) ? number_format($data['outstanding_inr'], 2, '.', '') : '0.00'; ?>">
                </div>
            </div>

            <div class="col-12 col-sm-3 mb-1 pr_img_div" id="pr_img_div">
            <div class="form-group">
              <label>Signature Image </label>
              <?php if($data['signature_image']!='' && $data['signature_image']!=null ) { ?> <a
                href="<?php echo base_url().$data['signature_image'] ?>" target="_blank"> <b>(View Old File)</b> </a><?php } ?>
              <input type="file" name="signature_image" value="fileupload" id="fileupload" accept=".png,image/png" onchange="validatePNGFile(this)">
              <small class="text-muted d-block mt-1">Only PNG image files are allowed</small>
              <div id="file_error" class="text-danger mt-1" style="display:none;"></div>
            </div>
          </div>
              
            <div class="col-12">
                <button type="submit" class="dt-button add-new btn btn-primary waves-effect waves-float waves-light mt-1 me-1 btnf btn_verify" name= "btn_verify"><?php echo get_phrase('submit'); ?></button>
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
    var locked = $('#is_company_supplier').is(':disabled');
    if (locked) {
      return;
    }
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
