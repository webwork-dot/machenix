<link rel="stylesheet" href="<?php echo base_url('assets/css/po.css'); ?>">
<style>
  .ledger-badge-due {
    display: inline-flex;
    align-items: center;
    font-size: 10px;
    font-weight: 600;
    color: #dc2626;
    background: #fef2f2;
    border: 1px solid #fecaca;
    border-radius: 3px;
    padding: 0 4px;
    line-height: 1.3;
  }
  .ledger-badge-advance {
    display: inline-flex;
    align-items: center;
    font-size: 10px;
    font-weight: 600;
    color: #16a34a;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-radius: 3px;
    padding: 0 4px;
    line-height: 1.3;
  }
  .ledger-badge-zero {
    display: inline-flex;
    align-items: center;
    font-size: 10px;
    font-weight: 500;
    color: #64748b;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 3px;
    padding: 0 4px;
    line-height: 1.3;
  }
  #customer_outstanding_info {
    margin-top: 4px;
    line-height: 1;
    min-height: 14px;
  }
</style>

<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body py-2 my-0">

        <?php echo form_open('inventory/payment_receipt/edit_post/' . $id, ['class' => 'add-ajax-redirect-form','onsubmit' => 'return checkForm(this);']);?>
        <input type="hidden" name="company_id" value="<?php echo $this->session->userdata('company_id'); ?>">

        <div class="row mb-1">
          <div class="col-12 col-md-6">
            <div class="form-group mb-0">
              <label>Customer <span class="required">*</span></label>
              <select class="form-control select2" name="customer_id" id="customer_id" required>
                <option value="">Select</option>
                <?php foreach ($customer_list as $key => $value): ?>
                  <option value="<?php echo $value['id'];?>" <?php if(($data['customer_id'] ?? '') == $value['id']) echo 'selected'; ?>>
                    <?php echo $value['company_name'];?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div id="customer_outstanding_info" class="d-none"></div>
            </div>
          </div>

          <div class="col-12 col-md-6">
            <div class="form-group">
              <label><?php echo get_phrase('invoice_no'); ?><span class="required">*</span></label>
              <input type="text" name="invoice_no" class="form-control" placeholder="Receipt / Invoice No" value="<?php echo htmlspecialchars($data['inv_no'] ?? ''); ?>" required>
            </div>
          </div>
        </div>

        <div class="row mb-1">
          <div class="col-12 col-md-3">
            <div class="form-group">
              <label class="control-label">Payment Date <span class="required">*</span></label>
              <input type="date" class="form-control" name="payment_date" value="<?php echo htmlspecialchars($data['date'] ?? date('Y-m-d')); ?>" id="date_picker" required>
            </div>
          </div>

          <div class="col-12 col-md-3">
            <div class="form-group">
              <label>Payment Mode <span class="required">*</span></label>
              <select class="form-control select2" name="payment_mode" id="payment_mode" required>
                <option value="payment" <?php if(($data['payment_mode'] ?? 'payment') == 'payment') echo 'selected'; ?>>Payment</option>
                <option value="return" <?php if(($data['payment_mode'] ?? '') == 'return') echo 'selected'; ?>>Return</option>
              </select>
            </div>
          </div>

          <div class="col-12 col-md-3">
            <div class="form-group">
              <label>Payment Type <span class="required">*</span></label>
              <select class="form-control select2" name="payment_type" id="payment_type" required>
                <option value="official" <?php if(($data['payment_type'] ?? '') == 'official') echo 'selected'; ?>>Official</option>
                <option value="unofficial" <?php if(($data['payment_type'] ?? '') == 'unofficial') echo 'selected'; ?>>Unofficial</option>
              </select>
            </div>
          </div>

          <div class="col-12 col-md-3">
            <div class="form-group">
              <label>Payment Method <span class="required">*</span></label>
              <select class="form-control select2" name="payment_method" id="payment_method" required>
                <option value="">Select</option>
                <option value="cash" <?php if(($data['payment_method'] ?? '') == 'cash') echo 'selected'; ?>>Cash</option>
                <option value="cheque" <?php if(($data['payment_method'] ?? '') == 'cheque') echo 'selected'; ?>>Cheque</option>
              </select>
            </div>
          </div>
        </div>

        <div class="row mb-1">
          <div class="col-12 col-md-6" id="bank_account_wrap" style="<?php echo (($data['payment_method'] ?? '') == 'cheque') ? '' : 'display:none;'; ?>">
            <div class="form-group">
              <label>Bank Account <span class="bank_required" style="<?php echo (($data['payment_method'] ?? '') == 'cheque') ? '' : 'display:none;'; ?>">*</span></label>
              <select class="form-control select2" name="company_bank" id="company_bank">
                <option value="">Select</option>
                <?php foreach ($bank_accounts as $key => $value): ?>
                  <option value="<?php echo $value['id'];?>" data-account-no="<?php echo htmlspecialchars($value['account_no']);?>" <?php if(($data['company_bank'] ?? '') == $value['id']) echo 'selected'; ?>>
                    <?php echo $value['bank_name'].' ('.$value['account_no'].')';?>
                  </option>
                <?php endforeach; ?>
              </select>
              <input type="hidden" name="company_bank_account" id="company_bank_account" value="<?php echo htmlspecialchars($data['company_bank_account'] ?? ''); ?>">
            </div>
          </div>

          <div class="col-12 col-md-<?php echo (($data['payment_method'] ?? '') == 'cheque') ? '6' : '12'; ?>" id="amount_wrap">
            <div class="form-group">
              <label>Amount (in INR) <span class="required">*</span></label>
              <input type="number" name="amount_rs" id="amount_rs" class="form-control" placeholder="0.00" min="0.01" step="0.01" value="<?php echo htmlspecialchars($data['amount'] ?? ''); ?>" required>
            </div>
          </div>
        </div>

        <div class="row mb-2">
          <div class="col-12">
            <div class="form-group">
              <label class="control-label">Narration</label>
              <textarea class="form-control" rows="2" placeholder="Narration / Remarks" name="narration"><?php echo htmlspecialchars($data['narration'] ?? ''); ?></textarea>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit"
              class="dt-button add-new btn btn-primary waves-effect waves-float waves-light btnf btn_verify"
              name="btn_verify"><?php echo get_phrase('update'); ?></button>
          </div>
        </div>

        <?php echo form_close(); ?>

      </div>
    </div>
  </div>
</div>

<script>
  $(function () {
    function formatMoney(n, decimals) {
      var num = parseFloat(n) || 0;
      return Math.abs(num).toLocaleString('en-IN', {
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals
      });
    }

    function renderCustomerOutstanding(data) {
      var $info = $('#customer_outstanding_info');
      var bal = parseFloat(data.balance) || 0;
      var html = '';
      if (bal > 0.005) {
        html = '<span class="ledger-badge-due"><i class="feather icon-alert-circle me-1"></i>Outstanding: ₹ ' + formatMoney(bal, 2) + '</span>';
      } else if (bal < -0.005) {
        html = '<span class="ledger-badge-advance"><i class="feather icon-check-circle me-1"></i>Advance: ₹ ' + formatMoney(Math.abs(bal), 2) + '</span>';
      } else {
        html = '<span class="ledger-badge-zero">Balance: ₹ 0.00</span>';
      }
      $info.removeClass('d-none').html(html);
    }

    function fetchCustomerOutstanding() {
      var customerId = $('#customer_id').val();
      var $info = $('#customer_outstanding_info');
      if (!customerId) {
        $info.empty().addClass('d-none');
        return;
      }

      $info.removeClass('d-none').html('<span class="text-muted" style="font-size:10px;"><i class="feather icon-loader fa-spin"></i> Loading...</span>');

      $.ajax({
        url: '<?= base_url('inventory/get_customer_ledger_summary_ajax') ?>',
        type: 'POST',
        dataType: 'json',
        data: { customer_id: customerId },
        success: function (res) {
          if (res.success && res.data) {
            renderCustomerOutstanding(res.data);
          } else {
            $info.html('<span class="text-muted" style="font-size:10px;">No ledger data</span>');
          }
        },
        error: function () {
          $info.html('<span class="text-danger" style="font-size:10px;">Failed to load</span>');
        }
      });
    }

    function toggleBankAccount(isInitial) {
      const paymentMethod = $('#payment_method').val();
      const showBank = (paymentMethod === 'cheque');

      $('#bank_account_wrap').toggle(showBank);
      $('#company_bank').prop('required', showBank);
      $('.bank_required').toggle(showBank);

      if (showBank) {
        $('#amount_wrap').removeClass('col-md-12').addClass('col-md-6');
        if (!isInitial) {
          updateAccountNo();
        }
      } else {
        if (!isInitial) {
          $('#company_bank').val('').trigger('change');
          $('#company_bank_account').val('');
        }
        $('#amount_wrap').removeClass('col-md-6').addClass('col-md-12');
      }
    }

    function updateAccountNo() {
      const accountNo = $('#company_bank').find(':selected').data('account-no') || '';
      $('#company_bank_account').val(accountNo);
    }

    $('#customer_id').on('change', fetchCustomerOutstanding);
    $('#payment_method').on('change', function () { toggleBankAccount(false); });
    $('#company_bank').on('change', updateAccountNo);
    toggleBankAccount(true);
    if ($('#customer_id').val()) {
      fetchCustomerOutstanding();
    }
  });
</script>
