<?php
$gst_type = !empty($invoice['gst_type']) ? $invoice['gst_type'] : 'Central GST / State GST';
$has_returns = false;
foreach ($lines as $line) {
	if ($line['return_qty'] > 0) {
		$has_returns = true;
	}
}
?>
<style>
	.boe-form .text-right { text-align: right; }
	.boe-form .mn-table td { padding: 4px 10px !important; }
	.boe-form .mn-table td .td-blank { margin: 5px !important; }
	.boe-form .compact-table th, .boe-form .compact-table td {
		padding: 6px 8px !important;
		vertical-align: middle;
	}
	.boe-form .compact-table thead th {
		background-color: #f3f6f9 !important;
		color: #3f4254 !important;
		font-weight: 700;
		font-size: 11px;
		text-transform: uppercase;
		border-bottom: 2px solid #ebedf3 !important;
	}
	.boe-form .compact-table .form-control {
		height: 30px;
		padding: 2px 6px;
		font-size: 13px;
	}
	.boe-form .hidden { display: none !important; }
</style>

<div class="row boe-form">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <?php echo form_open('inventory/black-order/edit_post/' . $invoice['id'], ['id' => 'black_order_edit_form', 'onsubmit' => 'return submitBlackOrderEdit(event);']); ?>

        <div class="d-flex justify-content-between align-items-center mb-1">
          <h5 class="mb-0"><b>Edit Black Order</b></h5>
          <a href="<?php echo site_url('inventory/black-order?status=completed'); ?>" class="btn btn-outline-secondary btn-sm">Back</a>
        </div>

        <?php if ($has_returns) { ?>
          <div class="alert alert-warning p-1">This invoice has sale returns. Delete the sale return entry before editing.</div>
        <?php } ?>

        <div class="row mb-2">
          <div class="col-md-2 mb-1">
            <label class="form-label">Order No</label>
            <input type="text" class="form-control form-control-sm" value="<?php echo htmlspecialchars($invoice['order_no']); ?>" readonly>
          </div>
          <div class="col-md-2 mb-1">
            <label class="form-label">Reference No</label>
            <input type="text" name="refrence_no" class="form-control form-control-sm" value="<?php echo htmlspecialchars($invoice['refrence_no'] ?? ''); ?>" placeholder="Reference No">
          </div>
          <div class="col-md-2 mb-1">
            <label class="form-label">Date <span class="text-danger">*</span></label>
            <input type="date" name="date" class="form-control form-control-sm" value="<?php echo htmlspecialchars($invoice['date']); ?>" required>
          </div>
          <div class="col-md-2 mb-1">
            <label class="form-label">Invoice No</label>
            <input type="text" class="form-control form-control-sm font-monospace" value="<?php echo htmlspecialchars($invoice['invoice_no']); ?>" readonly>
          </div>
          <div class="col-md-2 mb-1">
            <label class="form-label">Invoice Date <span class="text-danger">*</span></label>
            <input type="date" name="invoice_date" class="form-control form-control-sm" value="<?php echo htmlspecialchars($invoice['invoice_date']); ?>" required>
          </div>
          <div class="col-md-2 mb-1">
            <label class="form-label">Customer <span class="text-danger">*</span></label>
            <select class="form-select form-select-sm" name="customer_id" id="boe_customer_id" required>
              <option value="">Select Customer</option>
              <?php if (!in_array((int) $invoice['customer_id'], array_map('intval', array_column($customer_list, 'id')), true)) { ?>
                <option value="<?php echo (int) $invoice['customer_id']; ?>" selected><?php echo htmlspecialchars($invoice['customer_name']); ?></option>
              <?php } ?>
              <?php foreach ($customer_list as $item) { ?>
                <option value="<?php echo $item['id']; ?>" <?php echo ((int) $item['id'] === (int) $invoice['customer_id']) ? 'selected' : ''; ?>><?php echo $item['company_name']; ?></option>
              <?php } ?>
            </select>
          </div>
          <div class="col-md-6 mb-1">
            <label class="form-label">Remark</label>
            <textarea name="remark" class="form-control form-control-sm" rows="1" placeholder="Remark"><?php echo htmlspecialchars($invoice['remark'] ?? ''); ?></textarea>
          </div>
          <div class="col-md-6 mb-1">
            <label class="form-label">Narration</label>
            <textarea name="narration" class="form-control form-control-sm" rows="1" placeholder="Narration"><?php echo htmlspecialchars($invoice['narration'] ?? ''); ?></textarea>
          </div>
        </div>

        <div class="row mb-2">
          <?php foreach (array('shipping' => 'Shipping Address', 'billing' => 'Billing Address') as $prefix => $title) { ?>
          <div class="col-md-6">
            <div class="card border p-2 mb-1">
              <h6 class="fw-bold mb-2"><?php echo $title; ?></h6>
              <div class="row g-2">
                <div class="col-6">
                  <label class="form-label small mb-0">State</label>
                  <select class="form-select form-select-sm" name="<?php echo $prefix; ?>_state_id" id="boe_<?php echo $prefix; ?>_state_id" onchange="boeLoadCities('<?php echo $prefix; ?>', this.value, '');">
                    <option value="">Select State</option>
                    <?php foreach ($states as $state) { ?>
                      <option value="<?php echo $state['id']; ?>" <?php echo ((int) ($invoice[$prefix . '_state_id'] ?? 0) === (int) $state['id']) ? 'selected' : ''; ?>><?php echo $state['name']; ?></option>
                    <?php } ?>
                  </select>
                </div>
                <div class="col-6">
                  <label class="form-label small mb-0">City</label>
                  <select class="form-select form-select-sm" name="<?php echo $prefix; ?>_city_id" id="boe_<?php echo $prefix; ?>_city_id">
                    <option value="">Select City</option>
                  </select>
                </div>
                <div class="col-6">
                  <label class="form-label small mb-0">Pincode</label>
                  <input type="text" class="form-control form-control-sm" name="<?php echo $prefix; ?>_pincode" id="boe_<?php echo $prefix; ?>_pincode" value="<?php echo htmlspecialchars($invoice[$prefix . '_pincode'] ?? ''); ?>">
                </div>
                <div class="col-6">
                  <label class="form-label small mb-0">GST Name</label>
                  <input type="text" class="form-control form-control-sm" name="<?php echo $prefix; ?>_gst" id="boe_<?php echo $prefix; ?>_gst" value="<?php echo htmlspecialchars($invoice[$prefix . '_gst'] ?? ''); ?>">
                </div>
                <div class="col-12">
                  <label class="form-label small mb-0">GST No</label>
                  <input type="text" class="form-control form-control-sm" name="<?php echo $prefix; ?>_gst_no" id="boe_<?php echo $prefix; ?>_gst_no" value="<?php echo htmlspecialchars($invoice[$prefix . '_gst_no'] ?? ''); ?>">
                </div>
                <div class="col-12">
                  <label class="form-label small mb-0">Address</label>
                  <textarea class="form-control form-control-sm" name="<?php echo $prefix; ?>_address" id="boe_<?php echo $prefix; ?>_address" rows="2"><?php echo htmlspecialchars($invoice[$prefix . '_address'] ?? ''); ?></textarea>
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>

        <div class="row mb-2">
          <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <h6 class="fw-bold mb-0">Invoice Products</h6>
              <button type="button" class="btn btn-primary btn-sm" onclick="openBoeAddModal();"><i class="fa fa-plus"></i> Add Product</button>
            </div>
            <div class="table-responsive border rounded bg-white">
              <table class="table table-bordered mb-0 compact-table">
                <thead>
                  <tr>
                    <th>Original Order</th>
                    <th>Product Name</th>
                    <th>Batch No</th>
                    <th class="text-center" style="width: 90px;">Qty</th>
                    <th class="text-center" style="width: 120px;">Received Qty</th>
                    <th class="text-center" style="width: 120px;">Price</th>
                    <th class="text-center" style="width: 100px;">GST %</th>
                    <th class="text-center" style="width: 120px;">Total Exc GST</th>
                    <th class="text-center" style="width: 110px;">GST Amt</th>
                    <th class="text-center" style="width: 130px;">Total Incl GST</th>
                    <th class="text-center" style="width: 50px;"></th>
                  </tr>
                </thead>
                <tbody id="boe_rows"></tbody>
              </table>
            </div>
          </div>
        </div>

        <div class="row">
          <div class="col-md-7"></div>
          <div class="col-md-5">
            <table class="table table-bordered table-striped mn-table mt-1 bg-white">
              <tbody>
                <tr>
                  <td class="text-right fw-bold" style="width: 60%;">Total Bill Amt (Exc GST)</td>
                  <td><input type="number" step="any" id="boe_basic_value" value="0.00" class="form-control text-end fw-bold" readonly></td>
                </tr>
                <tr>
                  <td class="text-right align-middle">
                    <div class="d-flex flex-column align-items-end">
                      <span class="fw-bold mb-1">Select GST</span>
                      <select class="form-select form-select-sm" name="gst_type" id="boe_gst_type" onchange="recalculateBoe();" style="width: 200px;">
                        <option value="Central GST / State GST" <?php echo $gst_type !== 'IGST' ? 'selected' : ''; ?>>Central GST / State GST</option>
                        <option value="IGST" <?php echo $gst_type === 'IGST' ? 'selected' : ''; ?>>IGST</option>
                      </select>
                    </div>
                  </td>
                  <td class="align-middle">
                    <div id="boe_cgst_sgst_inputs">
                      <p class="td-blank mb-1"><input type="number" step="any" id="boe_central_gst" value="0.00" class="form-control text-end" readonly></p>
                      <p class="td-blank mb-0"><input type="number" step="any" id="boe_state_gst" value="0.00" class="form-control text-end" readonly></p>
                    </div>
                    <div id="boe_igst_input" class="hidden">
                      <p class="td-blank mb-0"><input type="number" step="any" id="boe_igst" value="0.00" class="form-control text-end" readonly></p>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td class="text-right fw-bold">Total Bill Amt (Incl GST)</td>
                  <td><input type="number" step="any" id="boe_net_sales" value="0.00" class="form-control text-end fw-bold" readonly></td>
                </tr>
                <?php if ((float) ($invoice['other_charges_amount'] ?? 0) != 0) { ?>
                <tr>
                  <td class="text-right align-middle">Other Charges</td>
                  <td><input type="number" step="any" value="<?php echo number_format((float) $invoice['other_charges_amount'], 2, '.', ''); ?>" class="form-control text-end" readonly></td>
                </tr>
                <?php } ?>
                <tr>
                  <td class="text-right align-middle">Round Of</td>
                  <td><input type="number" step="any" name="round_of" id="boe_round_of" value="<?php echo htmlspecialchars((string) ($invoice['round_of'] ?? 0)); ?>" class="form-control text-end" oninput="recalculateBoe();"></td>
                </tr>
                <tr>
                  <td class="text-right fw-bold bg-primary text-white">Grand Total</td>
                  <td class="bg-primary text-white"><input type="number" step="any" id="boe_grand_total" value="0.00" class="form-control text-end fw-bold text-primary" readonly></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <button type="submit" id="boe_submit_btn" class="btn btn-primary mt-1" <?php echo $has_returns ? 'disabled' : ''; ?>>Update Invoice</button>
        <?php echo form_close(); ?>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="boeAddModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Pending Black Products</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive border rounded">
          <table class="table table-bordered mb-0 compact-table">
            <thead>
              <tr>
                <th style="width: 40px;"></th>
                <th>Order No</th>
                <th>Customer</th>
                <th>Product Name</th>
                <th>Batch No</th>
                <th class="text-center">Pending Qty</th>
              </tr>
            </thead>
            <tbody id="boe_add_rows">
              <tr><td colspan="6" class="text-center text-muted">Loading...</td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" onclick="addSelectedBoeBatches();">Add Selected</button>
      </div>
    </div>
  </div>
</div>

<script>
var boeInvoiceId = <?php echo (int) $invoice['id']; ?>;
var boeOtherCharges = <?php echo (float) ($invoice['other_charges_amount'] ?? 0); ?>;
var boeInitialLines = <?php echo json_encode($lines); ?>;
var boePendingCache = {};

function boeEscape(value) {
	return $('<div>').text(value == null ? '' : String(value)).html();
}

function boeRowHtml(line) {
	var id = parseInt(line.batch_id, 10);
	var qty = parseInt(line.qty, 10) || 0;
	var maxQty = parseInt(line.max_qty, 10) || 0;
	var rate = (parseFloat(line.rate) || 0).toFixed(2);
	var gst = (parseFloat(line.gst) || 0).toFixed(2);
	return `
		<tr class="boe-row" data-batch-id="${id}">
			<td>
				${boeEscape(line.order_no)}
				<input type="hidden" name="checked_batches[]" value="${id}">
			</td>
			<td>${boeEscape(line.product_name)}</td>
			<td>${boeEscape(line.batch_no)}</td>
			<td class="text-center">${maxQty}</td>
			<td><input type="number" step="1" min="1" max="${maxQty}" name="batch_qty[${id}]" value="${qty}" class="form-control form-control-sm text-center boe-qty" oninput="recalculateBoe();" required></td>
			<td><input type="number" step="any" min="0" name="batch_rate[${id}]" value="${rate}" class="form-control form-control-sm text-center boe-rate" oninput="recalculateBoe();" required></td>
			<td><input type="number" step="any" min="0" name="batch_gst[${id}]" value="${gst}" class="form-control form-control-sm text-center boe-gst" oninput="recalculateBoe();" required></td>
			<td class="text-end fw-semibold boe-basic-text">0.00</td>
			<td class="text-end boe-gst-text">0.00</td>
			<td class="text-end fw-bold text-primary boe-total-text">0.00</td>
			<td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" title="Remove" onclick="removeBoeRow(this);"><i class="fa fa-times"></i></button></td>
		</tr>
	`;
}

function renderBoeEmptyState() {
	if ($('#boe_rows .boe-row').length === 0) {
		$('#boe_rows').html('<tr class="boe-empty"><td colspan="11" class="text-center text-muted">No products. Add at least one product, or use Delete to remove the whole invoice.</td></tr>');
	} else {
		$('#boe_rows .boe-empty').remove();
	}
}

function removeBoeRow(btn) {
	$(btn).closest('.boe-row').remove();
	renderBoeEmptyState();
	recalculateBoe();
}

function recalculateBoe() {
	var basicTotal = 0;
	var gstTotal = 0;
	$('#boe_rows .boe-row').each(function() {
		var $row = $(this);
		var $qty = $row.find('.boe-qty');
		var maxQty = parseInt($qty.attr('max'), 10) || 0;
		var qty = parseInt($qty.val(), 10) || 0;
		if (qty > maxQty) {
			qty = maxQty;
			$qty.val(qty);
		}
		var rate = parseFloat($row.find('.boe-rate').val()) || 0;
		var gstPer = parseFloat($row.find('.boe-gst').val()) || 0;
		var basic = qty * rate;
		var gstAmt = (basic * gstPer) / 100;
		$row.find('.boe-basic-text').text(basic.toFixed(2));
		$row.find('.boe-gst-text').text(gstAmt.toFixed(2));
		$row.find('.boe-total-text').text((basic + gstAmt).toFixed(2));
		basicTotal += basic;
		gstTotal += gstAmt;
	});

	var isIgst = $('#boe_gst_type').val() === 'IGST';
	$('#boe_cgst_sgst_inputs').toggleClass('hidden', isIgst);
	$('#boe_igst_input').toggleClass('hidden', !isIgst);
	if (isIgst) {
		$('#boe_igst').val(gstTotal.toFixed(2));
		$('#boe_central_gst, #boe_state_gst').val('0.00');
	} else {
		$('#boe_central_gst').val((gstTotal / 2).toFixed(2));
		$('#boe_state_gst').val((gstTotal / 2).toFixed(2));
		$('#boe_igst').val('0.00');
	}

	var net = basicTotal + gstTotal;
	var roundOf = parseFloat($('#boe_round_of').val()) || 0;
	$('#boe_basic_value').val(basicTotal.toFixed(2));
	$('#boe_net_sales').val(net.toFixed(2));
	$('#boe_grand_total').val((net + boeOtherCharges + roundOf).toFixed(2));
}

function openBoeAddModal() {
	$('#boe_add_rows').html('<tr><td colspan="6" class="text-center text-muted">Loading...</td></tr>');
	$('#boeAddModal').modal('show');
	$.ajax({
		type: 'POST',
		url: '<?php echo base_url(); ?>inventory/get_black_order_pending_batches',
		data: { invoice_id: boeInvoiceId },
		dataType: 'json',
		success: function(res) {
			var inForm = {};
			$('#boe_rows .boe-row').each(function() {
				inForm[$(this).data('batch-id')] = true;
			});
			var html = '';
			boePendingCache = {};
			$.each(res.data || [], function(_, batch) {
				if (inForm[batch.batch_id]) return;
				boePendingCache[batch.batch_id] = batch;
				html += `
					<tr>
						<td class="text-center"><input type="checkbox" class="form-check-input boe-add-check" value="${batch.batch_id}"></td>
						<td>${boeEscape(batch.order_no)}</td>
						<td>${boeEscape(batch.customer_name)}</td>
						<td>${boeEscape(batch.product_name)}</td>
						<td>${boeEscape(batch.batch_no)}</td>
						<td class="text-center">${batch.max_qty}</td>
					</tr>
				`;
			});
			$('#boe_add_rows').html(html || '<tr><td colspan="6" class="text-center text-muted">No pending black products in this warehouse.</td></tr>');
		},
		error: function() {
			$('#boe_add_rows').html('<tr><td colspan="6" class="text-center text-danger">Could not load pending products.</td></tr>');
		}
	});
}

function addSelectedBoeBatches() {
	$('#boe_add_rows .boe-add-check:checked').each(function() {
		var batch = boePendingCache[$(this).val()];
		if (!batch || $('#boe_rows .boe-row[data-batch-id="' + batch.batch_id + '"]').length) return;
		$('#boe_rows').append(boeRowHtml($.extend({}, batch, { qty: batch.max_qty })));
	});
	$('#boeAddModal').modal('hide');
	renderBoeEmptyState();
	recalculateBoe();
}

function boeLoadCities(prefix, stateId, cityId) {
	if (!stateId) {
		$('#boe_' + prefix + '_city_id').html('<option value="">Select City</option>');
		return;
	}
	$.ajax({
		type: 'POST',
		url: '<?php echo base_url(); ?>admin/get_cities',
		data: { state_id: stateId },
		success: function(html) {
			$('#boe_' + prefix + '_city_id').html(html);
			if (cityId) {
				$('#boe_' + prefix + '_city_id').val(cityId);
			}
		}
	});
}

function submitBlackOrderEdit(event) {
	event.preventDefault();
	var error = '';
	if ($('#boe_rows .boe-row').length === 0) {
		error = 'Add at least one product, or use Delete to remove the whole invoice.';
	}
	$('#boe_rows .boe-row').each(function() {
		var $qty = $(this).find('.boe-qty');
		var qty = parseInt($qty.val(), 10) || 0;
		var maxQty = parseInt($qty.attr('max'), 10) || 0;
		if (!error && (qty < 1 || qty > maxQty)) {
			error = 'Received Qty must be between 1 and ' + maxQty + '.';
		}
	});
	if (error) {
		Swal.fire({ title: 'Error!', text: error, icon: 'error', customClass: { confirmButton: 'btn btn-primary' }, buttonsStyling: false });
		return false;
	}

	var $btn = $('#boe_submit_btn');
	var originalText = $btn.html();
	$btn.attr('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');
	$('.loader').show();

	$.ajax({
		type: 'POST',
		url: $('#black_order_edit_form').attr('action'),
		data: $('#black_order_edit_form').serialize(),
		dataType: 'json',
		success: function(res) {
			$('.loader').fadeOut('slow');
			if (res.status == 200) {
				Swal.fire({ title: 'Success!', text: res.message, icon: 'success', customClass: { confirmButton: 'btn btn-primary' }, buttonsStyling: false })
					.then(function() { window.location.href = res.url; });
			} else {
				Swal.fire({ title: 'Error!', text: res.message, icon: 'error', customClass: { confirmButton: 'btn btn-primary' }, buttonsStyling: false });
				$btn.html(originalText).attr('disabled', false);
			}
		},
		error: function() {
			$('.loader').fadeOut('slow');
			Swal.fire({ title: 'Error!', text: 'An error occurred while updating the invoice.', icon: 'error', customClass: { confirmButton: 'btn btn-primary' }, buttonsStyling: false });
			$btn.html(originalText).attr('disabled', false);
		}
	});
	return false;
}

$(document).ready(function() {
	$.each(boeInitialLines, function(_, line) {
		$('#boe_rows').append(boeRowHtml(line));
	});
	renderBoeEmptyState();
	boeLoadCities('shipping', '<?php echo (int) ($invoice['shipping_state_id'] ?? 0) ?: ''; ?>', '<?php echo (int) ($invoice['shipping_city_id'] ?? 0); ?>');
	boeLoadCities('billing', '<?php echo (int) ($invoice['billing_state_id'] ?? 0) ?: ''; ?>', '<?php echo (int) ($invoice['billing_city_id'] ?? 0); ?>');

	$('#boe_customer_id').on('change', function() {
		var customerId = $(this).val();
		if (!customerId) return;
		$.ajax({
			type: 'POST',
			url: '<?php echo base_url(); ?>inventory/get_customer_details_ajax',
			data: { customer_id: customerId },
			dataType: 'json',
			success: function(res) {
				if (res.status !== 200) return;
				var data = res.data;
				$.each(['shipping', 'billing'], function(_, prefix) {
					$('#boe_' + prefix + '_state_id').val(data.state_id);
					$('#boe_' + prefix + '_city_id').html(res.city_html).val(data.city_id);
					$('#boe_' + prefix + '_pincode').val(data.pincode);
					$('#boe_' + prefix + '_address').val(data.address);
					$('#boe_' + prefix + '_gst').val(data.gst_name);
					$('#boe_' + prefix + '_gst_no').val(data.gst_no);
				});
			}
		});
	});

	$('#black_order_edit_form').on('keydown', 'input', function(e) {
		if (e.key === 'Enter') {
			e.preventDefault();
		}
	});

	recalculateBoe();
});
</script>
