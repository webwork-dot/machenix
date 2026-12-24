<style>
	.text-right {
		text-align: right;
	}

	.dis-input-1 {
		margin-top: 0px;
		width: 200px !important;
		float: right !important;
		margin-left: 5px !important;
	}

	.fx-border {
		border: 1px solid #e0e0e0;
		padding: 5px 5px;
		box-shadow: 0 4px 24px 0 rgb(34 41 47 / 10%);
		background: #f4f8ff;
		position: relative;
		margin-bottom: 10px;
	}

	.select2-results__option[aria-selected] {
		cursor: pointer;
		font-weight: 800;
	}

	.mn-table td {
		padding: 0px 10px !important;
	}

	.mn-table td .td-blank {
		margin: 5px !important;
	}

	input {
		height: 30px;
	}

	.compact-table th, .compact-table td {
		padding: 4px !important;
		vertical-align: middle;
	}
	.compact-table thead th {
		background-color: #f3f6f9 !important;
		color: #3f4254 !important;
		font-weight: 700;
		text-transform: uppercase;
		font-size: 11px;
		letter-spacing: 0.5px;
		border-bottom: 2px solid #ebedf3 !important;
		padding: 10px 6px !important;
		white-space: nowrap;
	}
	.compact-table .form-control {
		height: 32px;
		min-height: 32px;
		padding: 4px 8px;
		font-size: 13px;
		border-radius: 4px;
		border: 1px solid #e4e6ef;
		transition: all 0.2s ease-in-out;
	}
	.compact-table .form-control:focus {
		border-color: #3699ff;
		box-shadow: 0 0 0 0.2rem rgba(54, 153, 255, 0.15);
	}
	.compact-table .form-control[readonly] {
		background-color: transparent !important;
		border-color: transparent !important;
		font-weight: 600;
		color: #3f4254;
		padding: 0;
		box-shadow: none;
	}
	.compact-table .input-group-text {
		height: 32px;
		min-height: 32px;
		padding: 0 8px !important;
		background: transparent;
		border: none;
		color: #a1a5b7;
	}
	.compact-table select.form-control {
		width: 100%;
	}
	.sales-line-item {
		background-color: #ffffff;
		border-bottom: 1px solid #ebedf3;
	}
	.sales-line-item td {
		padding: 8px 6px !important;
	}
	.batch-row {
		background-color: #f8f9fa !important;
		border-bottom: 1px dashed #e4e6ef;
	}
	.batch-row td {
		padding: 8px 6px !important;
	}
	.batch-row td:first-child {
		position: relative;
		padding-left: 28px !important;
	}
	.batch-row td:first-child::before {
		content: '';
		position: absolute;
		left: 12px;
		top: -1px;
		bottom: 50%;
		width: 12px;
		border-left: 2px solid #b5b5c3;
		border-bottom: 2px solid #b5b5c3;
		border-bottom-left-radius: 4px;
	}
	.btn-add-batch-row:focus {
		box-shadow: 0 0 0 0.2rem rgba(115, 103, 240, 0.5) !important;
		outline: none;
	}
	.btn-remove-batch-row:focus {
		box-shadow: 0 0 0 0.2rem rgba(234, 84, 85, 0.5) !important;
		outline: none;
	}

	/* Other charges adjustments */
	#charges_area tr .btn-add-charge {
		display: none;
	}
	#charges_area tr:last-child .btn-add-charge {
		display: inline-flex;
	}
	.gap-25 {
		gap: 0.25rem !important;
	}
</style>

<?php $current_company_id = (int)$this->session->userdata('company_id'); ?>
<div class="row">
	<div class="col-12">
		<div class="card">
			<div class="card-body py-1 my-0">

				<?php echo form_open('inventory/sales_order/approve_post/' . $id, ['class' => 'add-ajax-redirect-form', 'onsubmit' => 'return checkForm(this);']); ?>
				<div class="row">
					<div class="col-12 col-sm-3 mb-1">
						<div class="form-group">
							<label>Order No <span class="required">*</span></label>
							<input type="text" class="form-control" placeholder="Order No" name="order_no" value="<?php echo $data['order_no']; ?>" readonly>
						</div>
					</div>

					<div class="col-12 col-sm-3 mb-1">
						<div class="form-group">
							<label>Refrence Order No </label>
							<input type="text" class="form-control" placeholder="Enter Order No" name="refrence_no" value="<?php echo $data['refrence_no']; ?>">
						</div>
					</div>

					<div class="col-12 col-sm-3 mb-1">
						<div class="form-group">
							<label>Date <span class="required">*</span></label>
							<input type="date" class="form-control" name="date" max="<?php echo date('Y-m-d'); ?>" value="<?php echo $data['date']; ?>" id="date_picker">
						</div>
					</div>

					<div class="col-12 col-sm-3 mb-1">
						<label class="form-label" for="customer_id">Customer <span class="required">*</span></label>
						<select class="form-select select2" id="customer_id" disabled>
							<option value="">Select Customer </option>
							<?php foreach ($customer_list as $item) { ?>
								<option value="<?php echo $item['id']; ?>" <?php echo $data['customer_id'] == $item['id'] ? 'selected' : ''; ?>>
									<?php echo $item['company_name']; ?>
								</option>
							<?php } ?>
						</select>
						<input type="hidden" name="customer_id" value="<?php echo $data['customer_id']; ?>">
					</div>

					<div class="col-12 col-sm-3 mb-1">
						<label class="form-label" for="warehouse_id">Warehouse <span class="required">*</span></label>
						<select class="form-select select2" name="warehouse_id" id="warehouse_id" onchange="onWarehouseChange()" required>
							<option value="0">Select Warehouse</option>
							<?php foreach ($warehouse_list as $warehouse) { ?>
								<option value="<?php echo $warehouse->id; ?>" data-company-id="<?php echo $warehouse->company_id; ?>" <?php echo $data['warehouse_id'] == $warehouse->id ? 'selected' : ''; ?>>
									<?php echo $warehouse->name; ?>
								</option>
							<?php } ?>
						</select>
					</div>

					<div class="col-12 col-sm-3 mb-1" id="my_warehouse_container" style="display: none;">
						<label class="form-label" for="my_warehouse_id">My Warehouse <span class="required">*</span></label>
						<select class="form-select select2" name="my_warehouse_id" id="my_warehouse_id">
							<option value="">Select My Warehouse</option>
							<?php foreach ($warehouse_list as $warehouse) { 
								if ((int)$warehouse->company_id === (int)$current_company_id) { ?>
									<option value="<?php echo $warehouse->id; ?>" <?php echo (isset($data['my_warehouse_id']) && $data['my_warehouse_id'] == $warehouse->id) ? 'selected' : ''; ?>>
										<?php echo $warehouse->name; ?>
									</option>
							<?php } } ?>
						</select>
					</div>

					<input type="hidden" name="company_id" value="<?php echo $data['company_id']; ?>">
					<input type="hidden" name="narration" value="<?php echo htmlspecialchars($data['narration'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

					<div class="col-12 col-sm-6 mb-1">
						<div class="form-group">
							<label>Remark</label>
							<textarea class="form-control" placeholder="" rows="1" name="remark" id="remark"><?php echo $data['remark']; ?></textarea>
						</div>
					</div>

					<div class="col-6 mb-1">
						<div class="row">
							<h6 class="mb-1">Billing Address</h6>
							<div class="col-12 mb-1">
								<div class="form-group">
									<label>Address</label>
									<textarea class="form-control" placeholder="Billing Address" rows="2" name="billing_address" id="billing_address"><?php echo $data['billing_address'];?></textarea>
								</div>
							</div>
							<div class="col-4 mb-1">
								<label class="form-label" for="billing_state_id">Select State</label>
								<select class="form-select select2 billing_state_id" name="billing_state_id" id="billing_state_id" onchange="get_billing_city(this.value);">
									<option value="">Select State</option>
									<?php foreach($states as $state){?>
									<option value="<?php echo $state['id'];?>" <?php if($data['billing_state_id'] == $state['id']) echo 'selected'; ?>><?php echo $state['name'];?></option>
									<?php }?>
								</select>
							</div>
							<div class="col-4 mb-1">
								<label class="form-label" for="billing_city_id">Select City</label>
								<select class="form-select select2 billing_city_id" name="billing_city_id" id="billing_city_id">
									<option value="">Select City</option>
								</select>
							</div>
							<div class="col-4 mb-1">
								<div class="form-group">
									<label>Pincode</label>
									<input type="text" class="form-control" placeholder="Pincode" name="billing_pincode" id="billing_pincode" value="<?php echo $data['billing_pincode'];?>">
								</div>
							</div>
							<div class="col-6 mb-1">
								<div class="form-group">
									<label>GST Name</label>
									<input type="text" class="form-control" placeholder="GST Name" name="billing_gst" id="billing_gst" value="<?php echo isset($data['billing_gst']) ? htmlspecialchars($data['billing_gst']) : ''; ?>">
								</div>
							</div>
							<div class="col-6 mb-1">
								<div class="form-group">
									<label>GST No</label>
									<input type="text" class="form-control" placeholder="GST No" name="billing_gst_no" id="billing_gst_no" value="<?php echo isset($data['billing_gst_no']) ? htmlspecialchars($data['billing_gst_no']) : ''; ?>">
								</div>
							</div>
							
						</div>
					</div>

					<div class="col-6 mb-1">
						<div class="row">
							<h6 class="mb-1">Shipping Address</h6>
							<div class="col-12 mb-1">
								<div class="form-group">
									<label>Address</label>
									<textarea class="form-control" placeholder="Shipping Address" rows="2" name="shipping_address" id="shipping_address"><?php echo $data['shipping_address'];?></textarea>
								</div>
							</div>
							<div class="col-4 mb-1">
								<label class="form-label" for="shipping_state_id">Select State</label>
								<select class="form-select select2 shipping_state_id" name="shipping_state_id" id="shipping_state_id" onchange="get_shipping_city(this.value);">
									<option value="">Select State</option>
									<?php foreach($states as $state){?>
									<option value="<?php echo $state['id'];?>" <?php if($data['shipping_state_id'] == $state['id']) echo 'selected'; ?>><?php echo $state['name'];?></option>
									<?php }?>
								</select>
							</div>
							<div class="col-4 mb-1">
								<label class="form-label" for="shipping_city_id">Select City</label>
								<select class="form-select select2 shipping_city_id" name="shipping_city_id" id="shipping_city_id">
									<option value="">Select City</option>
								</select>
							</div>
							<div class="col-4 mb-1">
								<div class="form-group">
									<label>Pincode</label>
									<input type="text" class="form-control" placeholder="Pincode" name="shipping_pincode" id="shipping_pincode" value="<?php echo $data['shipping_pincode'];?>">
								</div>
							</div>
							<div class="col-6 mb-1">
								<div class="form-group">
									<label>GST Name</label>
									<input type="text" class="form-control" placeholder="GST Name" name="shipping_gst" id="shipping_gst" value="<?php echo isset($data['shipping_gst']) ? htmlspecialchars($data['shipping_gst']) : ''; ?>">
								</div>
							</div>
							<div class="col-6 mb-1">
								<div class="form-group">
									<label>GST No</label>
									<input type="text" class="form-control" placeholder="GST No" name="shipping_gst_no" id="shipping_gst_no" value="<?php echo isset($data['shipping_gst_no']) ? htmlspecialchars($data['shipping_gst_no']) : ''; ?>">
								</div>
							</div>
							
						</div>
					</div>

					
					<div class="col-12">
						<h6 class="mb-1">Products</h6>
						<div class="table-responsive">
							<table class="table table-bordered table-sm compact-table">
								<thead class="table-light text-center">
									<tr>
										<th style="min-width:100px;">Move Replace</th>
										<th style="min-width:200px;">Product <span class="text-danger">*</span></th>
										<th style="min-width:120px;">Qty <span class="text-danger">*</span></th>
										<th class="col-intercompany" style="min-width:120px; display: none;">Actual Price</th>
										<th class="col-intercompany" style="min-width:120px; display: none;">Official Price</th>
										<th style="min-width:140px;">Per Qty Amt <span class="text-danger">*</span></th>
										<th style="min-width:170px;">Remark</th>
										<th style="min-width:100px;">Total Amt</th>
										<th style="min-width:120px;">Per Qty Bill <span class="text-danger">*</span></th>
										<th style="min-width:170px;">Bill Remark</th>
										<th style="min-width:100px;">Total Bill</th>
										<th style="min-width:60px;">GST % <span class="text-danger">*</span></th>
										<th style="min-width:100px;">GST Amt</th>
										<th style="min-width:120px;">Total Bill GST</th>
										<th style="min-width:110px;">Per Qty Black</th>
										<th style="min-width:100px;">Total Black</th>
										<th style="min-width:120px;">Final Total</th>
										<th style="min-width:100px;">Act</th>
									</tr>
								</thead>
								<tbody id="requirement_area">
									<?php $k = 1; foreach ($data['products'] as $product) { ?>
									<?php
										$qty = (float) ($product['qty'] ?? 0);
										$amount = (float) ($product['amount'] ?? ($product['master_amount'] ?? 0));
										$total_amount = (float) ($product['total_amount'] ?? ($qty * $amount));
										$bill_amount = (float) ($product['bill_amount'] ?? ($product['white_amount'] ?? 0));
										$bill_total = (float) ($product['bill_total'] ?? ($product['white_total'] ?? 0));
										$gst = (float) ($product['gst'] ?? 0);
										$gst_amount = (float) ($product['gst_amount'] ?? 0);
										$total_bill_gst_amount = (float) ($product['total_bill_gst_amount'] ?? ($bill_total + $gst_amount));
										$black_amt = (float) ($product['black_amount'] ?? 0);
										$black_total = (float) ($product['black_total'] ?? ($product['black_amount'] ?? 0));
										$final_total = (float) ($product['final_total'] ?? ($total_bill_gst_amount + $black_total));
									?>
									<tr class="element-1 sales-line-item" id="product_<?php echo $k; ?>" data-id="<?php echo $k; ?>" data-parent-bill-amount="<?php echo clean_number($bill_amount); ?>">
										<td class="text-center">
											<?php
												$chk_query = $this->db->get_where('replace_products', ['order_prod_id' => $product['id']]);
												$is_checked = ($chk_query->num_rows() > 0) ? 'checked' : '';
											?>
											<input type="checkbox" class="form-check-input" name="replace_product_chk_<?php echo $k; ?>" value="1" <?php echo $is_checked; ?>>
										</td>
										<td>
											<input type="hidden" name="x_value[]" id="x_value_<?php echo $k; ?>" value="<?php echo $k; ?>">
											<input type="hidden" name="old_id[]" id="old_id_<?php echo $k; ?>" value="<?php echo $product['id']; ?>">
											<select class="form-control select2 product_id" id="product_id_<?php echo $k; ?>" disabled>
												<option value="">Select Product</option>
												<?php foreach ($products_list as $pl) { ?>
													<option value="<?php echo $pl['id']; ?>" <?php echo (string) $pl['id'] === (string) $product['product_id'] ? 'selected' : ''; ?>>
														<?php echo $pl['name']; ?>
													</option>
												<?php } ?>
											</select>
											<input type="hidden" name="product_id[]" value="<?php echo $product['product_id']; ?>">
											<div class="product-qty-info mt-25" id="product_qty_info_<?php echo $k; ?>" style="display: none;">
												<span class="badge" style="font-size: 10px; padding: 2px 4px; background-color: #28c76f !important; color: #ffffff !important; font-weight: bold;">Avail. White: <span class="avail-white-val">0</span></span>
												<span class="badge" style="font-size: 10px; padding: 2px 4px; background-color: #82868b !important; color: #ffffff !important; font-weight: bold; margin-left: 5px;">Avail. Black: <span class="avail-black-val">0</span></span>
											</div>
										</td>
										<td>
											<input type="number" step="any" id="quantity_<?php echo $k; ?>" name="quantity[]" value="<?php echo clean_number($qty); ?>" class="form-control text-center" readonly>
										</td>
										<td class="col-intercompany" style="display: none;"></td>
										<td class="col-intercompany" style="display: none;"></td>
										<td>
											<input type="number" step="any" id="master_amount_<?php echo $k; ?>" name="master_amount[]" value="<?php echo clean_number($amount); ?>" class="form-control text-center" readonly>
										</td>
										<td></td>
										<td>
											<input type="hidden" id="total_amount_<?php echo $k; ?>" name="total_amount[]" value="<?php echo clean_number($total_amount); ?>">
										</td>
										<td>
											<input type="number" step="any" id="bill_amount_<?php echo $k; ?>" name="bill_amount[]" value="<?php echo clean_number($bill_amount); ?>" class="form-control text-center" readonly data-manual="<?php echo $black_amt != 0 ? 'true' : 'false'; ?>">
											<input type="hidden" id="parent_bill_amount_<?php echo $k; ?>" value="<?php echo clean_number($bill_amount); ?>">
										</td>
										<td></td>
										<td>
											<input type="hidden" id="bill_total_<?php echo $k; ?>" name="bill_total[]" value="<?php echo clean_number($bill_total); ?>">
										</td>
										<td>
											<input type="number" step="any" id="gst_<?php echo $k; ?>" name="gst[]" value="<?php echo clean_number($gst); ?>" class="form-control text-center" readonly>
										</td>
										<td>
											<input type="hidden" id="gst_amount_<?php echo $k; ?>" name="gst_amount[]" value="<?php echo clean_number($gst_amount); ?>">
										</td>
										<td>
											<input type="hidden" id="total_bill_gst_amount_<?php echo $k; ?>" name="total_bill_gst_amount[]" value="<?php echo clean_number($total_bill_gst_amount); ?>">
										</td>
										<td>
											<input type="hidden" id="black_amount_per_unit_<?php echo $k; ?>" name="black_amt[]" value="<?php echo clean_number($black_amt); ?>">
										</td>
										<td>
											<input type="hidden" id="black_amount_<?php echo $k; ?>" name="black_total[]" value="<?php echo clean_number($black_total); ?>">
										</td>
										<td>
											<input type="hidden" id="final_total_<?php echo $k; ?>" name="final_total[]" value="<?php echo clean_number($final_total); ?>">
											<input type="hidden" id="available_<?php echo $k; ?>" name="available[]" value="<?php echo clean_number($product['available'] ?? 0); ?>">
										</td>
										<td class="text-center align-middle" style="white-space:nowrap;">
											<button type="button" class="btn btn-primary btn-sm waves-effect waves-float waves-light btn-add-batch" onclick="addBatch('<?php echo $k; ?>')">
												<i class="fa fa-plus"></i> Add Batch
											</button>
										</td>
									</tr>
									<?php $k++; } ?>
								</tbody>
							</table>
						</div>
					</div>

					<div class="col-12 mt-1">
						<h6 class="mb-1">Other Charges</h6>
						<div class="table-responsive">
							<table class="table table-bordered table-sm compact-table">
								<thead class="table-light text-center">
									<tr>
										<th style="min-width:200px;">Type</th>
										<th style="min-width:80px;">GST %</th>
										<th style="min-width:120px;">Amount</th>
										<th style="min-width:120px;">Total Amount</th>
										<th style="min-width:50px;">Act</th>
									</tr>
								</thead>
								<tbody id="charges_area">
									<?php 
									$c = 1; 
									if (!empty($data['other_charges'])) {
										foreach ($data['other_charges'] as $chg) { ?>
										<tr class="element-charge-<?php echo $c; ?> charge-line-item" id="charge_<?php echo $c; ?>" data-id="<?php echo $c; ?>">
											<td>
												<select class="form-control select2 charge_id" name="charge_id[]" id="charge_id_<?php echo $c; ?>" data-toggle="select2" onchange="get_charge_details(this.value, '<?php echo $c; ?>');">
													<option value="">Select Charges</option>
													<?php foreach ($other_charges as $charge) { ?>
														<option value="<?php echo $charge['id']; ?>" data-gst="<?php echo $charge['gst']; ?>" data-price="<?php echo $charge['price']; ?>" <?php echo $chg['type_id'] == $charge['id'] ? 'selected' : ''; ?>>
															<?php echo $charge['name']; ?>
														</option>
													<?php } ?>
												</select>
											</td>
											<td><input type="number" step="any" id="charge_gst_<?php echo $c; ?>" name="charge_gst[]" placeholder="GST %" class="form-control charge-input" onkeyup="calculate_charge('<?php echo $c; ?>')" value="<?php echo clean_number($chg['gst']); ?>"></td>
											<td><input type="number" step="any" id="charge_price_<?php echo $c; ?>" name="charge_price[]" placeholder="Amount" class="form-control charge-input" onkeyup="calculate_charge('<?php echo $c; ?>')" value="<?php echo clean_number($chg['amount']); ?>"></td>
											<td><input type="number" step="any" id="charge_total_<?php echo $c; ?>" name="charge_total[]" placeholder="Total Amount" class="form-control" tabindex="-1" readonly value="<?php echo clean_number($chg['total_amt']); ?>"></td>
											<td class="text-center align-middle" style="white-space:nowrap;">
												<button type="button" class="btn btn-primary btn-sm waves-effect waves-float waves-light btn-add-charge" onclick="appendCharge()"> <i class="fa fa-plus" aria-hidden="true"></i> </button>
												<button type="button" class="btn btn-danger btn-sm waves-effect waves-float waves-light btn-remove-charge" onclick="removeCharge(this, <?php echo $c; ?>)"> <i class="fa fa-times" aria-hidden="true"></i> </button>
											</td>
										</tr>
										<?php $c++; }
									} else { ?>
										<tr class="element-charge-1 charge-line-item" id="charge_1" data-id="1">
											<td>
												<select class="form-control select2 charge_id" name="charge_id[]" id="charge_id_1" data-toggle="select2" onchange="get_charge_details(this.value, '1');">
													<option value="">Select Charges</option>
													<?php foreach ($other_charges as $charge) { ?>
														<option value="<?php echo $charge['id']; ?>" data-gst="<?php echo $charge['gst']; ?>" data-price="<?php echo $charge['price']; ?>">
															<?php echo $charge['name']; ?>
														</option>
													<?php } ?>
												</select>
											</td>
											<td><input type="number" step="any" id="charge_gst_1" name="charge_gst[]" placeholder="GST %" class="form-control charge-input" onkeyup="calculate_charge('1')" value="0"></td>
											<td><input type="number" step="any" id="charge_price_1" name="charge_price[]" placeholder="Amount" class="form-control charge-input" onkeyup="calculate_charge('1')" value="0"></td>
											<td><input type="number" step="any" id="charge_total_1" name="charge_total[]" placeholder="Total Amount" class="form-control" tabindex="-1" readonly value="0"></td>
											<td class="text-center align-middle" style="white-space:nowrap;">
												<button type="button" class="btn btn-primary btn-sm waves-effect waves-float waves-light btn-add-charge" onclick="appendCharge()"> <i class="fa fa-plus" aria-hidden="true"></i> </button>
												<button type="button" class="btn btn-danger btn-sm waves-effect waves-float waves-light btn-remove-charge" onclick="removeCharge(this, 1)"> <i class="fa fa-times" aria-hidden="true"></i> </button>
											</td>
										</tr>
									<?php } ?>
								</tbody>
							</table>
						</div>
					</div>

					<div class="col-12 col-sm-12 mb-1">
						<div class="table-responsive">
							<div class="col-lg-12 no-pad">
								<table class="table table-striped table-bordered mn-table mt-1">
									<tbody>
										<tr>
											<td colspan="4" class="text-right" style="width:80%">
												<label style="float:right;display: contents;">Total Bill Amt (Exc GST)</label>
											</td>
											<td colspan="1">
												<p class="td-blank"><input type="number" step="any" name="basic_value" id="basic_value" value="<?php echo clean_number($data['basic_value'] ?? 0); ?>" placeholder="Total Bill Amt (Exc GST)" class="form-control" readonly></p>
											</td>
										</tr>

										<tr>
											<td colspan="4" class="text-right align-middle">
												<div class="d-flex flex-column align-items-end">
													<span class="mb-0 text-capitalize">Select GST</span>
													<select class="form-control" name="gst_type" id="gst_type" onchange="change_gst(this.value); recalculate();" style="width: 200px !important; float: right !important">
														<option value="Central GST / State GST" <?php echo (($data['gst_type'] ?? '') == 'IGST') ? '' : 'selected'; ?>>Central GST / State GST</option>
														<option value="IGST" <?php echo (($data['gst_type'] ?? '') == 'IGST') ? 'selected' : ''; ?>>IGST</option>
													</select>
												</div>
											</td>
											<td colspan="1">
												<div id="cgst_sgst_inputs">
													<p class="td-blank mb-25">
														<input type="number" step="any" name="central_gst" id="central_gst" value="<?php echo clean_number($data['central_gst'] ?? 0); ?>" placeholder="CGST Amount" class="form-control" readonly>
													</p>
													<p class="td-blank mb-0">
														<input type="number" step="any" name="state_gst" id="state_gst" value="<?php echo clean_number($data['state_gst'] ?? 0); ?>" placeholder="SGST Amount" class="form-control" readonly>
													</p>
												</div>
												<div id="igst_input" class="hidden">
													<p class="td-blank mb-0">
														<input type="number" step="any" name="igst" id="igst" value="<?php echo clean_number($data['igst'] ?? 0); ?>" placeholder="IGST Amount" class="form-control" readonly>
													</p>
												</div>
											</td>
										</tr>

										<tr>
											<td colspan="4" class="text-right">
												<label>Total Bill Amt (Incl GST)</label>
											</td>
											<td colspan="1">
												<p class="td-blank"><input type="number" step="any" name="net_sales_value_1" id="net_sales_value_1" value="<?php echo clean_number($data['net_sales_value_1'] ?? 0); ?>" placeholder="Total Bill Amt (Incl GST)" class="form-control" readonly></p>
											</td>
										</tr>
										<tr>
											<td colspan="4" class="text-right">
												<label>Total Black Amt</label>
											</td>
											<td colspan="1">
												<p class="td-blank"><input type="number" step="any" name="total_black_amount_summary" id="total_black_amount_summary" value="<?php echo clean_number($data['total_black_amt'] ?? 0); ?>" placeholder="Total Black Amt" class="form-control" readonly></p>
											</td>
										</tr>
										<tr>
											<td colspan="4" class="text-right">
												<label>Final Total</label>
											</td>
											<td colspan="1">
												<p class="td-blank"><input type="number" step="any" name="net_sales_value_2" id="net_sales_value_2" value="<?php echo clean_number($data['net_sales_value_2'] ?? 0); ?>" placeholder="Final Total" class="form-control" readonly></p>
											</td>
										</tr>
										<tr>
											<td colspan="4" class="text-right">
												<label>Other Charges</label>
											</td>
											<td colspan="1">
												<p class="td-blank"><input type="number" step="any" name="other_charges_amount" id="other_charges_amount" placeholder="Charge Amount" class="form-control" value="<?php echo clean_number($data['other_charges_amount'] ?? 0); ?>" readonly></p>
											</td>
										</tr>
										<tr>
											<td colspan="4" class="text-right">
												<label>Round Of</label>
											</td>
											<td colspan="1">
												<p class="td-blank"><input type="number" step="any" name="round_of" id="round_of" placeholder="Round Of" class="form-control" value="<?php echo clean_number($data['round_of'] ?? 0); ?>" onkeyup="recalculate()"></p>
											</td>
										</tr>
										<tr>
											<td colspan="4" class="text-right">
												<label>Grand Total</label>
											</td>
											<td colspan="1">
												<p class="td-blank"><input type="number" step="any" name="grand_total" id="grand_total" value="<?php echo clean_number($data['grand_total'] ?? 0); ?>" placeholder="" class="form-control" readonly></p>
											</td>
										</tr>
									</tbody>
								</table>
							</div>
						</div>
					</div>

					<div class="col-12">
						<button type="submit" class="dt-button add-new btn btn-primary waves-effect waves-float waves-light mt-1 me-1 btnf btn_verify" name="btn_verify"><?php echo get_phrase('submit'); ?></button>
					</div>
				</div>
				<?php echo form_close(); ?>
			</div>
		</div>
	</div>
</div>

<?php
$intimation_qty_map = array();
$intimation_qty_rows = $this->db->query(
	"SELECT order_product_id, batch_id, SUM(white_qty) AS white_qty, SUM(black_qty) AS black_qty
	FROM sales_order_intimation_products
	WHERE sales_order_id = ? AND is_deleted = 0 AND batch_type = 'inventory'
	GROUP BY order_product_id, batch_id",
	array((int) $id)
)->result_array();
foreach ($intimation_qty_rows as $iq) {
	$intimation_qty_map[(int) $iq['order_product_id']][(int) $iq['batch_id']] = array(
		'white' => (int) $iq['white_qty'],
		'black' => (int) $iq['black_qty'],
	);
}
?>
<script>
var intimationQtyMap = <?php echo json_encode((object) $intimation_qty_map); ?>;

function labelIntimatedBatchOptions(select, index) {
	var orderProductId = $('#old_id_' + index).val();
	var productMap = intimationQtyMap[orderProductId];
	if (!productMap) return;
	$(select).find('option').each(function() {
		var qty = productMap[$(this).val()];
		if (!qty) return;
		var label = 'W: ' + qty.white + ' / B: ' + qty.black;
		$(this).text($(this).text() + ' (Intimation ' + label + ')');
	});
}

function subtotal_cal() {
	var gst_type = $('#gst_type').val();
	var total_bill_amt_ex_gst = 0;
	var total_gst_amount = 0;
	var total_bill_amt_in_gst = 0;
	var total_black_amount = 0;
	var final_total_sum = 0;

	// Total calculations coming from batch module fields
	$('.batch_bill_total').each(function() {
		total_bill_amt_ex_gst += parseFloat($(this).val()) || 0;
	});

	$('.batch_gst_amt').each(function() {
		total_gst_amount += parseFloat($(this).val()) || 0;
	});

	$('.batch_total_bill_gst_amount').each(function() {
		total_bill_amt_in_gst += parseFloat($(this).val()) || 0;
	});

	$('.batch_black_total_amt').each(function() {
		total_black_amount += parseFloat($(this).val()) || 0;
	});

	$('.batch_final_total').each(function() {
		final_total_sum += parseFloat($(this).val()) || 0;
	});

	$("#basic_value").val(cleanNum(total_bill_amt_ex_gst));
	$("#net_sales_value_1").val(cleanNum(total_bill_amt_in_gst));
	$("#total_black_amount_summary").val(cleanNum(total_black_amount));
	$("#net_sales_value_2").val(cleanNum(final_total_sum));

	if (gst_type === 'IGST') {
		$('#igst').val(cleanNum(total_gst_amount));
		$('#central_gst').val('0.00');
		$('#state_gst').val('0.00');
	} else {
		// Central GST / State GST: divide by 2
		$('#central_gst').val(cleanNum((total_gst_amount / 2)));
		$('#state_gst').val(cleanNum((total_gst_amount / 2)));
		$('#igst').val('0.00');
	}

	var total_charge_amt = 0;
	let chargeTotalArr = document.querySelectorAll('[name="charge_total[]"]');
	chargeTotalArr.forEach((element) => {
		total_charge_amt += Number(element.value) || 0;
	});

	$("#other_charges_amount").val(cleanNum(total_charge_amt));

	var round_of = parseFloat($("#round_of").val()) || 0;
	
	// Grand Total = Final Total + Add : Other Charges + Round Of
	var grand_total = final_total_sum + total_charge_amt + round_of;
	$('#grand_total').val(cleanNum(grand_total));
}


  function cleanNum(n, d) {
    d = (typeof d === 'undefined') ? 2 : d;
    var x = parseFloat(n);
    if (isNaN(x)) return 0;
    return parseFloat(x.toFixed(d));
  }

  function recalculate() {
	subtotal_cal();
} 

function change_gst(value) {
	let cgstSgstInputs = document.querySelector("#cgst_sgst_inputs");
	let igstInput = document.querySelector("#igst_input");

	if (value == "Central GST / State GST") {
		cgstSgstInputs.classList.remove('hidden');
		igstInput.classList.add('hidden');
	} else if (value == "IGST") {
		cgstSgstInputs.classList.add('hidden');
		igstInput.classList.remove('hidden');
	} else {
		cgstSgstInputs.classList.add('hidden');
		igstInput.classList.add('hidden');
	}
}

function markManual(index) {
	$('#bill_amount_' + index).attr('data-manual', 'true');
}

function calculate_amt(index) {
	var activeId = document.activeElement.id;
	var qty = Number($('#quantity_' + index).val()) || 0;
	var amount = Number($('#master_amount_' + index).val()) || 0;
	var bill_amt_el = $('#bill_amount_' + index);
	var is_manual = bill_amt_el.attr('data-manual') === 'true';

	var total_amount = qty * amount;
	if (!is_manual && activeId !== 'bill_amount_' + index) {
		bill_amt_el.val(cleanNum(amount));
	}

	var bill_amt = Number(bill_amt_el.val()) || 0;
	var gst_per = Number($('#gst_' + index).val()) || 0;
	var total_bill_amt = bill_amt * qty;
	var gst_amt = (total_bill_amt * gst_per) / 100;
	var total_bill_gst_amt = total_bill_amt + gst_amt;
	var black_amt = amount - bill_amt;
	var total_black_amt = total_amount - total_bill_amt;
	var final_total = total_black_amt + total_bill_gst_amt;

	$('#total_amount_' + index).val(cleanNum(total_amount));
	if (activeId !== 'bill_total_' + index) {
		$('#bill_total_' + index).val(cleanNum(total_bill_amt));
	}
	$('#black_amount_per_unit_' + index).val(cleanNum(black_amt));
	$('#black_amount_' + index).val(cleanNum(total_black_amt));
	$('#gst_amount_' + index).val(cleanNum(gst_amt));
	$('#total_bill_gst_amount_' + index).val(cleanNum(total_bill_gst_amt));
	$('#final_total_' + index).val(cleanNum(final_total));

	recalculate();
}

function calculate_amt_reverse(index) {
	var activeId = document.activeElement.id;
	var qty = Number($('#quantity_' + index).val()) || 0;
	var bill_total = Number($('#bill_total_' + index).val()) || 0;

	markManual(index);

	if (qty > 0) {
		var bill_amt = bill_total / qty;
		if (activeId !== 'bill_amount_' + index) {
			$('#bill_amount_' + index).val(cleanNum(bill_amt));
		}
	}

	calculate_amt(index);
}

function markBatchManual(element) {
	$(element).attr('data-manual', 'true');
}

function rollup_product_totals(index) {
	var total_white = 0;
	var total_black = 0;
	var total_bill_amt = 0;
	var total_gst_amt = 0;
	var total_bill_gst = 0;
	var total_black_amt = 0;
	var total_final = 0;

	$('.batch-row-' + index).each(function() {
		total_white += parseFloat($(this).find('.batch_white_qty_input').val()) || 0;
		total_black += parseFloat($(this).find('.batch_black_qty_input').val()) || 0;
		total_bill_amt += parseFloat($(this).find('.batch_bill_total').val()) || 0;
		total_gst_amt += parseFloat($(this).find('.batch_gst_amt').val()) || 0;
		total_bill_gst += parseFloat($(this).find('.batch_total_bill_gst_amount').val()) || 0;
		total_black_amt += parseFloat($(this).find('.batch_black_total_amt').val()) || 0;
		total_final += parseFloat($(this).find('.batch_final_total').val()) || 0;
	});

	var total_allocated = total_white + total_black;

	$('#bill_total_' + index).val(cleanNum(total_bill_amt));
	$('#gst_amount_' + index).val(cleanNum(total_gst_amt));
	$('#total_bill_gst_amount_' + index).val(cleanNum(total_bill_gst));
	$('#black_amount_' + index).val(cleanNum(total_black_amt));
	$('#final_total_' + index).val(cleanNum(total_final));

	if (total_allocated > 0) {
		$('#bill_amount_' + index).val(cleanNum((total_bill_amt / total_allocated)));
		$('#black_amount_per_unit_' + index).val(cleanNum((total_black_amt / total_allocated)));
	} else {
		// Reset if no allocation - preserve parent original bill amount
		var parent_orig = $('#parent_bill_amount_' + index).val() || $('#product_' + index).attr('data-parent-bill-amount') || '0.00';
		$('#bill_amount_' + index).val(cleanNum(parent_orig));
		$('#black_amount_per_unit_' + index).val('0.00');
	}
}

function calculate_batch_amt(element, index) {
	var row = $(element).closest('.batch-row');
	var activeId = document.activeElement.id;
	var batch_id = row.find('.batch_id').val();

	if (batch_id == '' || batch_id == null) {
		Swal.fire({
			title: "Error!",
			text: "Please select a batch first!",
			icon: "error",
			customClass: { confirmButton: "btn btn-primary" },
			buttonsStyling: !1
		});
		$(element).val(0);
		return;
	}

	var product_qty = parseFloat($('#quantity_' + index).val()) || 0;
	
	var white_qty = parseFloat(row.find('.batch_white_qty_input').val()) || 0;
	var black_qty = parseFloat(row.find('.batch_black_qty_input').val()) || 0;
	var rate_el = row.find('.batch_rate');
	var rate = parseFloat(rate_el.val()) || 0;
	var bill_amt_el = row.find('.batch_bill_amount');
	var is_manual = bill_amt_el.attr('data-manual') === 'true';

	var parent_bill_val = $('#parent_bill_amount_' + index).val() || $('#product_' + index).attr('data-parent-bill-amount');
	var has_parent_bill = (parent_bill_val !== undefined && parent_bill_val !== '' && !isNaN(parseFloat(parent_bill_val)));
	var parent_bill_amt = has_parent_bill ? parseFloat(parent_bill_val) : 0;

	if (activeId === rate_el.attr('id')) {
		if (!has_parent_bill) {
			bill_amt_el.val(cleanNum(rate));
			bill_amt_el.attr('data-manual', 'false');
		}
	} else if (!is_manual && activeId !== bill_amt_el.attr('id')) {
		if (has_parent_bill) {
			bill_amt_el.val(cleanNum(parent_bill_amt));
		} else if (bill_amt_el.val() === '' || parseFloat(bill_amt_el.val()) === 0) {
			bill_amt_el.val(cleanNum(rate));
		}
	}

	var bill_amt = parseFloat(bill_amt_el.val()) || 0;
	var gst_per = parseFloat(row.find('.batch_gst_per').val()) || 0;
	
	var available_white = parseFloat(row.find('.available_white_qty').val()) || 0;
	var available_black = parseFloat(row.find('.available_black_qty').val()) || 0;
	var pending_selected = parseFloat(row.find('.batch_pending_qty_input').val()) || 0;
	var white_max = available_white + pending_selected;
	var white_min = pending_selected > 0 ? pending_selected : 0;

	// Validation — pending-selected white can exceed available white up to white_max
	if (pending_selected > 0) {
		if (white_qty < white_min) {
			Swal.fire({
				title: "Warning!",
				text: "White Quantity cannot be less than selected pending quantity (" + white_min + ")",
				icon: "warning",
				customClass: { confirmButton: "btn btn-primary" },
				buttonsStyling: !1
			});
			row.find('.batch_white_qty_input').val(white_min);
			white_qty = white_min;
		} else if (white_qty > white_max) {
			Swal.fire({
				title: "Warning!",
				text: "White Quantity (" + white_qty + ") cannot exceed Available White + Pending (" + white_max + ")",
				icon: "warning",
				customClass: { confirmButton: "btn btn-primary" },
				buttonsStyling: !1
			});
			row.find('.batch_white_qty_input').val(white_max);
			white_qty = white_max;
		}
	} else if (white_qty > available_white) {
		Swal.fire({
			title: "Warning!",
			text: "White Quantity (" + white_qty + ") cannot exceed Available White Quantity (" + available_white + ")",
			icon: "warning",
			customClass: { confirmButton: "btn btn-primary" },
			buttonsStyling: !1
		});
		row.find('.batch_white_qty_input').val(0);
		white_qty = 0;
	}

	// Pending must come from available black; otherwise black may still draw from white via the total check below
	if (pending_selected > 0 && (black_qty + pending_selected) > available_black) {
		Swal.fire({
			title: "Warning!",
			text: "Black Quantity + Pending (" + (black_qty + pending_selected) + ") cannot exceed Available Black (" + available_black + ")",
			icon: "warning",
			customClass: { confirmButton: "btn btn-primary" },
			buttonsStyling: !1
		});
		var max_black = Math.max(0, available_black - pending_selected);
		row.find('.batch_black_qty_input').val(max_black);
		black_qty = max_black;
	}

	// Validation: Total Batch Qty vs Total Available in Batch (Allowing Black to take from White)
	if ((white_qty + black_qty) > (available_white + available_black)) {
		Swal.fire({
			title: "Warning!",
			text: "Total Batch Quantity (" + (white_qty + black_qty) + ") cannot exceed Available Total Quantity (" + (available_white + available_black) + ")",
			icon: "warning",
			customClass: { confirmButton: "btn btn-primary" },
			buttonsStyling: !1
		});
		row.find('.batch_black_qty_input').val(0);
		black_qty = 0;
	}

	// Validation: Total Batches White + Black Qty vs Product Qty
	var total_white_across_batches = 0;
	var total_black_across_batches = 0;
	$('.batch-row-' + index).each(function() {
		total_white_across_batches += parseFloat($(this).find('.batch_white_qty_input').val()) || 0;
		total_black_across_batches += parseFloat($(this).find('.batch_black_qty_input').val()) || 0;
	});

	if ((total_white_across_batches + total_black_across_batches) > product_qty) {
		Swal.fire({
			title: "Warning!",
			text: "Total Batch Quantity (" + (total_white_across_batches + total_black_across_batches) + ") cannot exceed Product Quantity (" + product_qty + ")",
			icon: "warning",
			customClass: { confirmButton: "btn btn-primary" },
			buttonsStyling: !1
		});
		$(element).val(0);
		white_qty = parseFloat(row.find('.batch_white_qty_input').val()) || 0;
		black_qty = parseFloat(row.find('.batch_black_qty_input').val()) || 0;
	}

	// Calculations
	var bill_total = bill_amt * white_qty;
	var gst_amt = (bill_total * gst_per) / 100;
	var total_bill_gst_amt = bill_total + gst_amt;
	var black_total_amt = ((rate * black_qty) + ((rate - bill_amt) * white_qty));
	var total_batch_qty = white_qty + black_qty;
	var black_amt_unit = total_batch_qty > 0 ? (black_total_amt / total_batch_qty) : 0;
	var final_total = total_bill_gst_amt + black_total_amt;
	var total_batch_amount_val = total_batch_qty * rate;

	row.find('.batch_total_amount').val(cleanNum(total_batch_amount_val));
	if (activeId !== row.find('.batch_bill_total').attr('id')) {
		row.find('.batch_bill_total').val(cleanNum(bill_total));
	}
	row.find('.batch_gst_amt').val(cleanNum(gst_amt));
	row.find('.batch_total_bill_gst_amount').val(cleanNum(total_bill_gst_amt));
	row.find('.batch_black_amt').val(cleanNum(black_amt_unit));
	row.find('.batch_black_total_amt').val(cleanNum(black_total_amt));
	row.find('.batch_final_total').val(cleanNum(final_total));

	checkBatchRemarkRequirement(element);
	checkBatchBillRemarkRequirement(element);
	rollup_product_totals(index);
	recalculate();
}

function calculate_batch_amt_reverse(element, index) {
	var row = $(element).closest('.batch-row');
	var activeId = document.activeElement.id;
	var white_qty = parseFloat(row.find('.batch_white_qty_input').val()) || 0;
	var black_qty = parseFloat(row.find('.batch_black_qty_input').val()) || 0;
	var total_qty = white_qty + black_qty;
	var bill_total = parseFloat($(element).val()) || 0;

	markBatchManual(row.find('.batch_bill_amount'));

	var divisor_qty = white_qty > 0 ? white_qty : total_qty;
	if (divisor_qty > 0) {
		var bill_amt = bill_total / divisor_qty;
		if (activeId !== row.find('.batch_bill_amount').attr('id')) {
			row.find('.batch_bill_amount').val(cleanNum(bill_amt));
		}
	}

	calculate_batch_amt(element, index);
}

function clearAllBatches() {
	$('.batch-row').remove();
	$('.btn-add-batch').show();
	$('.sales-line-item').each(function() {
		var index = $(this).data('id');
		updateProductOverallQty(index);
	});
	recalculate();
}

function updateProductOverallQty(index) {
	var warehouse_id = $('#warehouse_id').val();
	var product_val = $('#product_id_' + index).val();
	var info_container = $('#product_qty_info_' + index);

	if (!warehouse_id || warehouse_id == '0' || !product_val) {
		info_container.hide();
		return;
	}

	var product_id = String(product_val).split('|')[0];

	$.ajax({
		type: "POST",
		url: "<?php echo base_url(); ?>inventory/get_warehouse_product_qty",
		data: { warehouse_id: warehouse_id, product_id: product_id },
		dataType: "json",
		success: function(res) {
			info_container.find('.avail-white-val').text(res.total_white);
			if (info_container.find('.avail-black-val').length > 0) {
				info_container.find('.avail-black-val').text(res.total_black);
			}
			info_container.show();
		}
	});
}

function showPriceHistory(index, batch_index) {
	var customer_id = $('[name="customer_id"]').val();
	var product_id = $('[name="product_id[]"]').eq(index - 1).val();

	if (!customer_id || !product_id) {
		alert('Customer and product must be selected.');
		return;
	}

	$.ajax({
		type: "POST",
		url: "<?php echo base_url() ?>inventory/get_last_selling_price",
		data: {
			customer_id: customer_id,
			product_id: product_id
		},
		success: function(res) {
			$('#priceHistoryModal').data('row-index', index);
			$('#priceHistoryModal').data('batch-index', batch_index);
			$('#priceHistoryModalContent').html(res);
			$('#priceHistoryModal').modal('show');
		}
	});
}

$(document).on('click', '#priceHistoryModal .apply-price-btn', function() {
	var price = $(this).data('price');
	var index = $('#priceHistoryModal').data('row-index');
	var batch_index = $('#priceHistoryModal').data('batch-index');
	if (index && batch_index) {
		var rate_el = $('#batch_rate_' + index + '_' + batch_index);
		rate_el.val(price);
		calculate_batch_amt(rate_el, index);
		$('#priceHistoryModal').modal('hide');
	}
});

// History button: open modal on Enter key
$(document).on('keydown', '.price-history-btn', function(e) {
	if (e.key === 'Enter') {
		e.preventDefault();
		var idx = $(this).data('row-index');
		var bidx = $(this).data('batch-index');
		showPriceHistory(idx, bidx);
	}
});

// Modal opened: focus first Apply button
$('#priceHistoryModal').on('shown.bs.modal', function() {
	var firstBtn = $(this).find('.apply-price-btn').first();
	if (firstBtn.length) { firstBtn.focus(); }
});

// Modal closed: return focus to Per Qty Bill (batch bill amount) input
$('#priceHistoryModal').on('hidden.bs.modal', function() {
	var index = $(this).data('row-index');
	var batch_index = $(this).data('batch-index');
	if (index && batch_index) { $('#batch_bill_amount_' + index + '_' + batch_index).focus(); }
});

function addBatch(index) {
	var warehouse_id = $('#warehouse_id').val();
	var product_id = $('#product_' + index).find('input[name="product_id[]"]').val();

	if (warehouse_id == '0' || warehouse_id == '') {
		Swal.fire({
			title: "Error!",
			text: "Please select warehouse first",
			icon: "error",
			customClass: {
				confirmButton: "btn btn-primary"
			},
			buttonsStyling: !1
		});
		return;
	}

	var batch_index = 1;
	$('.batch-row-' + index).each(function() {
		var existing_id = $(this).find('.batch_id').attr('id') || '';
		var split_id = existing_id.split('_');
		var current_index = parseInt(split_id[split_id.length - 1], 10);
		if (!isNaN(current_index) && current_index >= batch_index) {
			batch_index = current_index + 1;
		}
	});

	var parent_bill_amt = $('#parent_bill_amount_' + index).val() || $('#product_' + index).attr('data-parent-bill-amount') || $('#bill_amount_' + index).val() || '';
	var parent_rate = $('#master_amount_' + index).val() || '';
	var parent_gst = $('#gst_' + index).val() || '0';

	var batch_row = `
		<tr class="batch-row batch-row-${index}" data-min-price="0" data-min-billing-price="0">
			<td></td>
			<td style="padding-left: 20px !important;">
				<select class="form-control select2 batch_id" name="batch_id[${index}][]" id="batch_id_${index}_${batch_index}" onchange="getBatchDetails(this, '${index}')">
					<option value="">Select Batch</option>
				</select>
			</td>
			<td>
				<div class="d-flex gap-25 align-items-center">
					<div class="d-flex flex-column align-items-center" style="flex: 1;">
						<span class="badge mb-25" style="font-size: 9px; padding: 2px 4px; background-color: #28c76f !important; color: #ffffff !important; font-weight: bold; display: inline-block;">Avail.<br> White: <span class="avail-white-text">0</span></span>
						<input type="number" step="any" class="form-control form-control-sm text-center batch_white_qty_input" name="batch_white_qty[${index}][]" id="batch_white_qty_${index}_${batch_index}" onkeyup="calculate_batch_amt(this, '${index}')" value="0" style="padding: 2px; height: 26px;">
						<input type="hidden" class="available_white_qty" name="available_white_qty[${index}][]" id="available_white_qty_${index}_${batch_index}" value="0">
					</div>
					<div class="d-flex flex-column align-items-center" style="flex: 1;">
						<span class="badge mb-25" style="font-size: 9px; padding: 2px 4px; background-color: #82868b !important; color: #ffffff !important; font-weight: bold; display: inline-block;">Avail.<br> Black: <span class="avail-black-text">0</span></span>
						<input type="number" step="any" class="form-control form-control-sm text-center batch_black_qty_input" name="batch_black_qty[${index}][]" id="batch_black_qty_${index}_${batch_index}" onkeyup="calculate_batch_amt(this, '${index}')" value="0" style="padding: 2px; height: 26px;">
						<input type="hidden" class="available_black_qty" name="available_black_qty[${index}][]" id="available_black_qty_${index}_${batch_index}" value="0">
					</div>
				</div>
				<div class="batch-pending-wrap mt-25 text-center" style="display: none;">
					<button type="button" class="btn btn-outline-warning btn-sm waves-effect btn-pending-black" onclick="openPendingBlackModal(this, '${index}')">
						Pending <span class="badge bg-warning text-dark batch-pending-badge">0</span>
					</button>
					<input type="hidden" class="batch_pending_qty_input" name="batch_pending_qty[${index}][]" value="0">
					<input type="hidden" class="pending_sources_json" name="pending_sources_json[${index}][]" value="[]">
				</div>
			</td>
			<td class="col-intercompany" style="${isOtherCompanyWarehouse() ? '' : 'display: none;'}">
				<input type="number" step="any" class="form-control batch_actual_price text-center" name="batch_actual_price[${index}][]" id="batch_actual_price_${index}_${batch_index}" readonly placeholder="Actual Price">
			</td>
			<td class="col-intercompany" style="${isOtherCompanyWarehouse() ? '' : 'display: none;'}">
				<input type="number" step="any" class="form-control batch_official_price text-center" name="batch_official_price[${index}][]" id="batch_official_price_${index}_${batch_index}" placeholder="Official Price">
			</td>
			<td>
				<div class="input-group">
					<input type="number" step="any" class="form-control batch_rate text-center" name="batch_rate[${index}][]" id="batch_rate_${index}_${batch_index}" onkeyup="calculate_batch_amt(this, '${index}')" value="${parent_rate !== '' ? cleanNum(parent_rate) : ''}">
					<span class="input-group-text p-0 price-history-btn" tabindex="0" style="cursor:pointer" data-row-index="${index}" data-batch-index="${batch_index}" onclick="showPriceHistory('${index}', '${batch_index}')"><i class="fa fa-history px-1"></i></span>
				</div>
			</td>
			<td style="min-width: 170px;">
				<div class="d-flex flex-column gap-25">
					<input type="text" class="form-control batch_remark" name="batch_remark[${index}][]" id="batch_remark_${index}_${batch_index}" placeholder="Remark" readonly>
					<span class="badge bg-light-danger text-danger border border-danger batch_remark_indicator d-none mt-25" id="batch_remark_indicator_${index}_${batch_index}" style="font-size: 10px; padding: 3px 5px; font-weight: bold; text-align: left; align-items: center; gap: 4px;" title="Product amount is lower than required minimum selling price!">
						<i class="fa fa-exclamation-triangle text-danger" style="font-size: 11px;"></i>
						<span>Price Alert: Below Min Price (<span class="min-price-val">0</span>)</span>
					</span>
				</div>
			</td>
			<td>
				<input type="number" step="any" class="form-control batch_total_amount text-center" id="batch_total_amount_${index}_${batch_index}" readonly tabindex="-1">
			</td>
			<td>
				<input type="number" step="any" class="form-control batch_bill_amount text-center" name="batch_bill_amount[${index}][]" id="batch_bill_amount_${index}_${batch_index}" onkeyup="markBatchManual(this); calculate_batch_amt(this, '${index}')" value="${parent_bill_amt !== '' ? cleanNum(parent_bill_amt) : ''}" data-manual="false">
			</td>
			<td style="min-width: 170px;">
				<div class="d-flex flex-column gap-25">
					<input type="text" class="form-control batch_bill_remark" name="batch_bill_remark[${index}][]" id="batch_bill_remark_${index}_${batch_index}" placeholder="Bill Remark" readonly>
					<span class="badge bg-light-danger text-danger border border-danger batch_bill_remark_indicator d-none mt-25" id="batch_bill_remark_indicator_${index}_${batch_index}" style="font-size: 10px; padding: 3px 5px; font-weight: bold; text-align: left; align-items: center; gap: 4px;" title="Billing amount is lower than required minimum billing price!">
						<i class="fa fa-exclamation-triangle text-danger" style="font-size: 11px;"></i>
						<span>Bill Alert: Below Min Billing (<span class="min-billing-price-val">0</span>)</span>
					</span>
				</div>
			</td>
			<td>
				<input type="number" step="any" class="form-control batch_bill_total text-center" name="batch_bill_total[${index}][]" id="batch_bill_total_${index}_${batch_index}" onkeyup="calculate_batch_amt_reverse(this, '${index}')">
			</td>
			<td>
				<input type="number" step="any" class="form-control batch_gst_per text-center" name="batch_gst_per[${index}][]" id="batch_gst_per_${index}_${batch_index}" onkeyup="calculate_batch_amt(this, '${index}')" value="${parent_gst !== '' ? cleanNum(parent_gst) : ''}">
			</td>
			<td>
				<input type="number" class="form-control batch_gst_amt text-center" name="batch_gst_amt[${index}][]" id="batch_gst_amt_${index}_${batch_index}" readonly tabindex="-1">
			</td>
			<td>
				<input type="number" class="form-control batch_total_bill_gst_amount text-center" name="batch_total_bill_gst_amount[${index}][]" id="batch_total_bill_gst_amount_${index}_${batch_index}" readonly tabindex="-1">
			</td>
			<td>
				<input type="number" class="form-control batch_black_amt text-center" name="batch_black_amt[${index}][]" id="batch_black_amt_${index}_${batch_index}" readonly tabindex="-1">
			</td>
			<td>
				<input type="number" class="form-control batch_black_total_amt" name="batch_black_total_amt[${index}][]" id="batch_black_total_amt_${index}_${batch_index}" readonly tabindex="-1">
			</td>
			<td>
				<input type="number" class="form-control batch_final_total text-center" name="batch_final_total[${index}][]" id="batch_final_total_${index}_${batch_index}" readonly tabindex="-1">
			</td>
			<td class="text-center align-middle" style="white-space:nowrap;">
				<button type="button" class="btn btn-primary btn-sm waves-effect waves-float waves-light btn-add-batch-row" onclick="addBatch('${index}')" title="Add another batch"><i class="fa fa-plus"></i></button>
				<button type="button" class="btn btn-danger btn-sm waves-effect waves-float waves-light btn-remove-batch-row" onclick="removeBatchRow(this, '${index}')" title="Remove batch"><i class="fa fa-times"></i></button>
			</td>
		</tr>
	`;

	var last_element = $('#product_' + index);
	var existing_batches = $('.batch-row-' + index);
	if (existing_batches.length > 0) {
		last_element = existing_batches.last();
	}
	last_element.after(batch_row);

	// Hide the main "Add Batch" button
	$('#product_' + index).find('.btn-add-batch').hide();

	var new_select = $('.batch-row-' + index + ':last .batch_id');
	
	$.ajax({
		type: "POST",
		url: "<?php echo base_url() ?>inventory/get_batches_by_warehouse_product",
		data: {
			warehouse_id: warehouse_id,
			product_id: product_id
		},
		success: function(res) {
			new_select.append(res);
			labelIntimatedBatchOptions(new_select, index);
			new_select.select2();
			new_select.select2('open');
		}
	});
}

function removeBatchRow(element, index) {
	$(element).closest('.batch-row').remove();
	
	var remaining = $('.batch-row-' + index);
	if (remaining.length === 0) {
		$('#product_' + index).find('.btn-add-batch').show();
	}
	
	rollup_product_totals(index);
	recalculate();
}

function checkBatchRemarkRequirement(element) {
	var row = $(element).closest('.batch-row');
	var min_price = parseFloat(row.attr('data-min-price')) || 0;
	var rate = parseFloat(row.find('.batch_rate').val()) || 0;
	var remark_input = row.find('.batch_remark');
	var indicator = row.find('.batch_remark_indicator');
	var min_price_span = row.find('.min-price-val');

	if (min_price > 0 && rate < min_price) {
		indicator.removeClass('d-none').addClass('d-inline-flex');
		min_price_span.text(cleanNum(min_price));
		remark_input.prop('readonly', false).attr('required', 'required').addClass('border-danger');
	} else {
		indicator.addClass('d-none').removeClass('d-inline-flex');
		remark_input.val('').prop('readonly', true).removeAttr('required').removeClass('border-danger');
	}
}

function checkBatchBillRemarkRequirement(element) {
	var row = $(element).closest('.batch-row');
	var min_billing_price = parseFloat(row.attr('data-min-billing-price')) || 0;
	var bill_amt = parseFloat(row.find('.batch_bill_amount').val()) || 0;
	var remark_input = row.find('.batch_bill_remark');
	var indicator = row.find('.batch_bill_remark_indicator');
	var min_billing_span = row.find('.min-billing-price-val');

	if (min_billing_price > 0 && bill_amt < min_billing_price) {
		indicator.removeClass('d-none').addClass('d-inline-flex');
		min_billing_span.text(cleanNum(min_billing_price));
		remark_input.prop('readonly', false).attr('required', 'required').addClass('border-danger');
	} else {
		indicator.addClass('d-none').removeClass('d-inline-flex');
		remark_input.val('').prop('readonly', true).removeAttr('required').removeClass('border-danger');
	}
}

function parsePendingSourcesJson(row) {
	try {
		var parsed = JSON.parse(row.find('.pending_sources_json').val() || '[]');
		return Array.isArray(parsed) ? parsed : [];
	} catch (e) {
		return [];
	}
}

function clearBatchPendingSelection(row) {
	row.find('.batch_pending_qty_input').val(0);
	row.find('.batch-pending-badge').text('0');
	row.find('.pending_sources_json').val('[]');
	row.find('.batch-pending-wrap').hide();
	row.find('.batch_white_qty_input').prop('readonly', false);
}

function getSiblingPendingUsage(productIndex, excludeRow) {
	var usage = {};
	$('.batch-row-' + productIndex).each(function() {
		if (excludeRow && this === excludeRow[0]) return;
		parsePendingSourcesJson($(this)).forEach(function(item) {
			var sourceId = String(item.id || '');
			var qty = parseFloat(item.qty) || 0;
			if (!sourceId || qty <= 0) return;
			usage[sourceId] = (usage[sourceId] || 0) + qty;
		});
	});
	return usage;
}

function refreshPendingButton(row, productIndex) {
	var available_black = parseFloat(row.find('.available_black_qty').val()) || 0;
	var warehouse_id = $('#warehouse_id').val();
	var product_val = $('#product_id_' + productIndex).val();
	var product_id = String(product_val || '').split('|')[0];

	if (available_black <= 0 || !warehouse_id || warehouse_id == '0' || !product_id) {
		clearBatchPendingSelection(row);
		return;
	}

	$.ajax({
		type: "POST",
		url: "<?php echo base_url(); ?>inventory/get_product_pending_black_qty",
		data: {
			product_id: product_id,
			warehouse_id: warehouse_id
		},
		dataType: 'json',
		success: function(res) {
			var rows = (res && res.data) ? res.data : [];
			var siblingUsage = getSiblingPendingUsage(productIndex, row);
			var hasRemaining = false;
			for (var i = 0; i < rows.length; i++) {
				var remaining = (parseFloat(rows[i].pending_qty) || 0) - (siblingUsage[String(rows[i].id)] || 0);
				if (remaining > 0.001) {
					hasRemaining = true;
					break;
				}
			}

			var currentPending = parseFloat(row.find('.batch_pending_qty_input').val()) || 0;
			if (!hasRemaining && currentPending <= 0) {
				clearBatchPendingSelection(row);
				return;
			}

			row.data('pendingRowsCache', rows);
			row.find('.batch-pending-wrap').show();
		},
		error: function() {
			if ((parseFloat(row.find('.batch_pending_qty_input').val()) || 0) <= 0) {
				clearBatchPendingSelection(row);
			}
		}
	});
}

function openPendingBlackModal(btn, productIndex) {
	var row = $(btn).closest('.batch-row');
	var available_black = parseFloat(row.find('.available_black_qty').val()) || 0;
	if (available_black <= 0) {
		Swal.fire({ title: "Error!", text: "No available black quantity on this batch.", icon: "error" });
		return;
	}

	var warehouse_id = $('#warehouse_id').val();
	var product_val = $('#product_id_' + productIndex).val();
	var product_id = String(product_val || '').split('|')[0];
	if (!warehouse_id || warehouse_id == '0' || !product_id) {
		Swal.fire({ title: "Error!", text: "Please select product and warehouse first.", icon: "error" });
		return;
	}

	$('#pendingBlackModal').data('targetRow', row);
	$('#pendingBlackModal').data('productIndex', productIndex);
	$('#pending_modal_avail_black').text(available_black);
	$('#pending_modal_tbody').html('<tr><td colspan="7" class="text-center text-muted">Loading...</td></tr>');
	$('#pendingBlackModal').modal('show');

	$.ajax({
		type: "POST",
		url: "<?php echo base_url(); ?>inventory/get_product_pending_black_qty",
		data: {
			product_id: product_id,
			warehouse_id: warehouse_id
		},
		dataType: 'json',
		success: function(res) {
			var rows = (res && res.data) ? res.data : [];
			row.data('pendingRowsCache', rows);
			renderPendingBlackModalRows(row, productIndex, rows, available_black);
		},
		error: function() {
			$('#pending_modal_tbody').html('<tr><td colspan="7" class="text-center text-danger">Failed to load pending quantities.</td></tr>');
		}
	});
}

function renderPendingBlackModalRows(row, productIndex, rows, available_black) {
	var siblingUsage = getSiblingPendingUsage(productIndex, row);
	var currentSelection = {};
	parsePendingSourcesJson(row).forEach(function(item) {
		var sourceId = String(item.id || '');
		var qty = parseFloat(item.qty) || 0;
		if (sourceId && qty > 0) currentSelection[sourceId] = qty;
	});

	if (!rows.length) {
		$('#pending_modal_tbody').html('<tr><td colspan="7" class="text-center text-muted">No pending quantity available for this product.</td></tr>');
		return;
	}

	var html = '';
	var anyVisible = false;
	rows.forEach(function(item) {
		var sourceId = String(item.id);
		var originalPending = parseFloat(item.pending_qty) || 0;
		var usedElsewhere = siblingUsage[sourceId] || 0;
		var remainingBase = Math.max(0, originalPending - usedElsewhere);
		var selectedHere = currentSelection[sourceId] || 0;
		var maxForRow = remainingBase;
		if (maxForRow <= 0 && selectedHere <= 0) {
			return;
		}
		anyVisible = true;
		var checked = selectedHere > 0 ? 'checked' : '';
		var qtyVal = selectedHere > 0 ? selectedHere : maxForRow;
		html += '<tr class="pending-modal-row" data-source-id="' + sourceId + '" data-max-qty="' + maxForRow + '">' +
			'<td class="text-center"><input type="checkbox" class="form-check-input pending-modal-check" ' + checked + '></td>' +
			'<td>' + (item.order_no || '-') + '</td>' +
			'<td>' + (item.product_name || '-') + '</td>' +
			'<td>' + (item.batch_no || '-') + '</td>' +
			'<td><input type="number" class="form-control form-control-sm pending-modal-original" value="' + originalPending + '" readonly style="width:80px;"></td>' +
			'<td class="text-center small">' + (usedElsewhere > 0 ? usedElsewhere : '-') + '</td>' +
			'<td><input type="number" step="any" min="0" max="' + maxForRow + '" class="form-control form-control-sm text-center pending-modal-received" value="' + qtyVal + '" ' + (selectedHere > 0 ? '' : 'disabled') + ' style="width:90px;"></td>' +
			'</tr>';
	});

	if (!anyVisible) {
		$('#pending_modal_tbody').html('<tr><td colspan="7" class="text-center text-muted">No remaining pending quantity (already selected on other batches).</td></tr>');
		return;
	}

	$('#pending_modal_tbody').html(html);
	$('#pending_modal_select_all').prop('checked', false);
	updatePendingModalSelectedTotal();
}

function updatePendingModalSelectedTotal() {
	var total = 0;
	$('#pending_modal_tbody .pending-modal-row').each(function() {
		if (!$(this).find('.pending-modal-check').is(':checked')) return;
		total += parseFloat($(this).find('.pending-modal-received').val()) || 0;
	});
	$('#pending_modal_selected_total').text(total);
	return total;
}

function applyPendingBlackSelection() {
	var row = $('#pendingBlackModal').data('targetRow');
	var productIndex = $('#pendingBlackModal').data('productIndex');
	if (!row || !row.length) return;

	var available_black = parseFloat(row.find('.available_black_qty').val()) || 0;
	var available_white = parseFloat(row.find('.available_white_qty').val()) || 0;
	var selected = [];
	var total = 0;

	$('#pending_modal_tbody .pending-modal-row').each(function() {
		if (!$(this).find('.pending-modal-check').is(':checked')) return;
		var sourceId = $(this).data('source-id');
		var maxQty = parseFloat($(this).data('max-qty')) || 0;
		var qty = parseFloat($(this).find('.pending-modal-received').val()) || 0;
		if (qty <= 0) return;
		if (qty > maxQty) qty = maxQty;
		selected.push({ id: sourceId, qty: qty });
		total += qty;
	});

	if (total > available_black + 0.001) {
		Swal.fire({
			title: "Warning!",
			text: "Selected pending (" + total + ") cannot exceed available black (" + available_black + ") on this batch.",
			icon: "warning"
		});
		return;
	}

	row.find('.pending_sources_json').val(JSON.stringify(selected));
	row.find('.batch_pending_qty_input').val(total);
	row.find('.batch-pending-badge').text(total);

	var whiteInput = row.find('.batch_white_qty_input');
	if (total > 0) {
		whiteInput.val(total);
		whiteInput.prop('readonly', available_white <= 0);
	} else {
		whiteInput.prop('readonly', false);
	}

	var black_qty = parseFloat(row.find('.batch_black_qty_input').val()) || 0;
	if (black_qty + total > available_black) {
		row.find('.batch_black_qty_input').val(Math.max(0, available_black - total));
	}

	$('#pendingBlackModal').modal('hide');
	calculate_batch_amt(whiteInput, productIndex);
}

function getBatchDetails(element, index) {
	var batch_id = $(element).val();
	var row = $(element).closest('.batch-row');

	if (batch_id == '') {
		row.attr('data-min-price', 0);
		row.attr('data-min-billing-price', 0);
		row.find('.available_white_qty').val(0);
		row.find('.available_black_qty').val(0);
		row.find('.avail-white-text').text(0);
		row.find('.avail-black-text').text(0);
		row.find('.batch_white_qty_input').val(0);
		row.find('.batch_black_qty_input').val(0);
		row.find('.batch_actual_price').val('');
		row.find('.batch_official_price').val('');
		var parent_bill_amt_reset = $('#parent_bill_amount_' + index).val() || $('#product_' + index).attr('data-parent-bill-amount') || $('#bill_amount_' + index).val() || 0;
		var main_rate_reset = $('#master_amount_' + index).val() || 0;
		var main_gst_reset = $('#gst_' + index).val() || 0;
		row.find('.batch_rate').val(cleanNum(main_rate_reset));
		row.find('.batch_bill_amount').val(cleanNum(parent_bill_amt_reset)).attr('data-manual', 'false');
		row.find('.batch_bill_total').val(0);
		row.find('.batch_gst_per').val(cleanNum(main_gst_reset));
		row.find('.batch_gst_amt').val(0);
		row.find('.batch_total_bill_gst_amount').val(0);
		row.find('.batch_black_amt').val(0);
		row.find('.batch_black_total_amt').val(0);
		row.find('.batch_final_total').val(0);
		row.find('.batch_total_amount').val(0);
		row.find('.batch_remark').val('');
		row.find('.batch_bill_remark').val('');
		clearBatchPendingSelection(row);
		checkBatchRemarkRequirement(element);
		checkBatchBillRemarkRequirement(element);
		rollup_product_totals(index);
		recalculate();
		return;
	}

	// Duplicate check within same product
	var is_duplicate = false;
	$('.batch-row-' + index + ' .batch_id').not(element).each(function() {
		if ($(this).val() == batch_id) {
			is_duplicate = true;
			return false;
		}
	});

	if (is_duplicate) {
		Swal.fire({
			title: "Error!",
			text: "Batch already selected for this product!",
			icon: "error",
			customClass: {
				confirmButton: "btn btn-primary"
			},
			buttonsStyling: !1
		});
		$(element).val('').trigger('change.select2');
		row.attr('data-min-price', 0);
		row.attr('data-min-billing-price', 0);
		row.find('.available_white_qty').val(0);
		row.find('.available_black_qty').val(0);
		row.find('.avail-white-text').text(0);
		row.find('.avail-black-text').text(0);
		row.find('.batch_white_qty_input').val(0);
		row.find('.batch_black_qty_input').val(0);
		row.find('.batch_actual_price').val('');
		row.find('.batch_official_price').val('');
		var parent_bill_amt_reset = $('#parent_bill_amount_' + index).val() || $('#product_' + index).attr('data-parent-bill-amount') || $('#bill_amount_' + index).val() || 0;
		var main_rate_reset = $('#master_amount_' + index).val() || 0;
		var main_gst_reset = $('#gst_' + index).val() || 0;
		row.find('.batch_rate').val(cleanNum(main_rate_reset));
		row.find('.batch_bill_amount').val(cleanNum(parent_bill_amt_reset)).attr('data-manual', 'false');
		row.find('.batch_bill_total').val(0);
		row.find('.batch_gst_per').val(cleanNum(main_gst_reset));
		row.find('.batch_gst_amt').val(0);
		row.find('.batch_total_bill_gst_amount').val(0);
		row.find('.batch_black_amt').val(0);
		row.find('.batch_black_total_amt').val(0);
		row.find('.batch_final_total').val(0);
		row.find('.batch_total_amount').val(0);
		row.find('.batch_remark').val('');
		row.find('.batch_bill_remark').val('');
		clearBatchPendingSelection(row);
		checkBatchRemarkRequirement(element);
		checkBatchBillRemarkRequirement(element);
		rollup_product_totals(index);
		recalculate();
		return;
	}

	$.ajax({
		type: "POST",
		url: "<?php echo base_url() ?>inventory/get_batch_qty_details",
		data: {
			batch_id: batch_id
		},
		dataType: 'json',
		success: function(res) {
			clearBatchPendingSelection(row);
			row.find('.available_white_qty').val(res.official_qty);
			row.find('.available_black_qty').val(res.black_qty);
			row.find('.avail-white-text').text(res.official_qty);
			row.find('.avail-black-text').text(res.black_qty);
			row.attr('data-min-price', res.min_selling_price || 0);
			row.attr('data-min-billing-price', res.min_billing_price || 0);
			
			row.find('.batch_actual_price').val(cleanNum(parseFloat(res.actual_cost_with_exp || 0)));
			row.find('.batch_official_price').val(cleanNum(parseFloat(res.off_sale_price || 0)));

			// Initialize Rate, Bill Amount, and GST from main product row
			var main_rate = $('#master_amount_' + index).val();
			var main_gst = $('#gst_' + index).val();
			var parent_bill_amt = $('#parent_bill_amount_' + index).val() || $('#product_' + index).attr('data-parent-bill-amount') || $('#bill_amount_' + index).val();
			var is_batch_manual = row.find('.batch_bill_amount').attr('data-manual') === 'true';

			row.find('.batch_rate').val(cleanNum(main_rate));
			if (!is_batch_manual) {
				row.find('.batch_bill_amount').val(cleanNum(parent_bill_amt));
			}
			row.find('.batch_gst_per').val(cleanNum(main_gst));
			
			calculate_batch_amt(row.find('.batch_white_qty_input'), index);
			refreshPendingButton(row, index);
		}
	});
}

function get_charge_details(val, index) {
	if (val == "") {
		$('#charge_gst_' + index).val(0);
		$('#charge_price_' + index).val(0);
		calculate_charge(index);
	} else {
		var option = $('#charge_id_' + index).find('option:selected');
		var gst = option.data('gst') || 0;
		var price = option.data('price') || 0;
		$('#charge_gst_' + index).val(gst);
		$('#charge_price_' + index).val(price);
		calculate_charge(index);
	}
}

function calculate_charge(index) {
	var charge_id = $('#charge_id_' + index).val();
	var gst = parseFloat($('#charge_gst_' + index).val()) || 0;
	var price = parseFloat($('#charge_price_' + index).val()) || 0;
	
	if (charge_id == "" && (gst > 0 || price > 0)) {
		Swal.fire({
			title: "Error!",
			text: "select the charges first",
			icon: "error"
		});
		$('#charge_gst_' + index).val(0);
		$('#charge_price_' + index).val(0);
		$('#charge_total_' + index).val(0);
		recalculate();
		return;
	}
	
	var total = price + (price * gst / 100);
	$('#charge_total_' + index).val(cleanNum(total));
	recalculate();
}

function appendCharge() {
	var last_row = $("#charges_area .charge-line-item:last");
	var nextindex = 1;
	if (last_row.length > 0) {
		var currentId = last_row.data("id") || 0;
		nextindex = parseInt(currentId) + 1;
		
		var prev_charge = $('#charge_id_' + currentId).val();
		if (prev_charge == '') {
			Swal.fire({
				title: "Error!",
				text: "Please select previous charge !!",
				icon: "error"
			});
			return;
		}
	}
	
	$('#charges_area').append(`
		<tr class="element-charge-${nextindex} charge-line-item" id="charge_${nextindex}" data-id="${nextindex}">
			<td>
				<select class="form-control select2 charge_id" name="charge_id[]" id="charge_id_${nextindex}" data-toggle="select2" onchange="get_charge_details(this.value, '${nextindex}');">
					<option value="">Select Charges</option>
					<?php foreach($other_charges as $charge){ ?>
						<option value="<?php echo $charge['id']; ?>" data-gst="<?php echo $charge['gst']; ?>" data-price="<?php echo $charge['price']; ?>"><?php echo $charge['name']; ?></option>
					<?php } ?>
				</select>
			</td>
			<td><input type="number" step="any" id="charge_gst_${nextindex}" name="charge_gst[]" placeholder="GST %" class="form-control charge-input" onkeyup="calculate_charge('${nextindex}')" value="0"></td>
			<td><input type="number" step="any" id="charge_price_${nextindex}" name="charge_price[]" placeholder="Amount" class="form-control charge-input" onkeyup="calculate_charge('${nextindex}')" value="0"></td>
			<td><input type="number" step="any" id="charge_total_${nextindex}" name="charge_total[]" placeholder="Total Amount" class="form-control" tabindex="-1" readonly value="0"></td>
			<td class="text-center align-middle" style="white-space:nowrap;">
				<button type="button" class="btn btn-primary btn-sm waves-effect waves-float waves-light btn-add-charge" onclick="appendCharge()"> <i class="fa fa-plus" aria-hidden="true"></i> </button>
				<button type="button" class="btn btn-danger btn-sm waves-effect waves-float waves-light btn-remove-charge" onclick="removeCharge(this, ${nextindex})"> <i class="fa fa-times" aria-hidden="true"></i> </button>
			</td>
		</tr>
	`);
	
	$('#charge_id_' + nextindex).select2({ dropdownParent: $('body') });
	$('#charge_id_' + nextindex).select2('open');
}

function removeCharge(element, index) {
	if(document.querySelector('#charges_area').children.length > 1){
		$(element).closest('tr').remove();
		recalculate();
	} else {
		$('#charge_id_' + index).val("").trigger('change');
		$('#charge_gst_' + index).val(0);
		$('#charge_price_' + index).val(0);
		$('#charge_total_' + index).val(0);
		recalculate();
	}
}

function get_shipping_city(stateId) {
	$.ajax({
		type: "POST",
		url: "<?php echo base_url();?>admin/get_cities",
		data: { state_id: stateId },
		success: function (html) {
			$("#shipping_city_id").html(html);
		}
	});
}

function get_billing_city(stateId) {
	$.ajax({
		type: "POST",
		url: "<?php echo base_url();?>admin/get_cities",
		data: { state_id: stateId },
		success: function (html) {
			$("#billing_city_id").html(html);
		}
	});
}

const CURRENT_COMPANY_ID = <?php echo $current_company_id; ?>;

function isOtherCompanyWarehouse() {
	var selectedOption = $('#warehouse_id').find(':selected');
	var warehouse_id = $('#warehouse_id').val();
	var wh_company_id = parseInt(selectedOption.data('company-id'), 10);
	return (warehouse_id && warehouse_id != '0' && wh_company_id && wh_company_id !== CURRENT_COMPANY_ID);
}

function onWarehouseChange() {
	clearAllBatches();
	checkWarehouseCompany();
}

function checkWarehouseCompany() {
	var is_other = isOtherCompanyWarehouse();
	if (is_other) {
		$('#my_warehouse_container').show();
		$('#my_warehouse_id').prop('required', true);
		$('.col-intercompany').show();
	} else {
		$('#my_warehouse_container').hide();
		$('#my_warehouse_id').prop('required', false).val('').trigger('change.select2');
		$('.col-intercompany').hide();
	}
}

$(document).ready(function() {
	var s_state_id = "<?php echo $data['shipping_state_id']; ?>";
	var s_city_id = "<?php echo $data['shipping_city_id']; ?>";
	var b_state_id = "<?php echo $data['billing_state_id']; ?>";
	var b_city_id = "<?php echo $data['billing_city_id']; ?>";

	if (s_state_id) {
		$.ajax({
			type: "POST",
			url: "<?php echo base_url(); ?>admin/get_cities",
			data: { state_id: s_state_id },
			success: function(response) {
				$("#shipping_city_id").html(response).val(s_city_id).trigger("change");
			}
		});
	}

	if (b_state_id) {
		$.ajax({
			type: "POST",
			url: "<?php echo base_url(); ?>admin/get_cities",
			data: { state_id: b_state_id },
			success: function(response) {
				$("#billing_city_id").html(response).val(b_city_id).trigger("change");
			}
		});
	}

	<?php if ($this->session->userdata('super_type_id') == 7) : ?>
		$('#date_picker').prop('readonly', true);
		$('#date_picker').on('mousedown', function(e) {
			e.preventDefault();
		});
	<?php endif; ?>

	change_gst($('#gst_type').val());
	recalculate();
	$('.select2').select2();
	$('#charge_id_1').select2({ dropdownParent: $('body') });
	$('.sales-line-item').each(function() {
		var index = $(this).data('id');
		updateProductOverallQty(index);
	});

	checkWarehouseCompany();

	$(document).on('change', '#pending_modal_select_all', function() {
		var checked = $(this).is(':checked');
		$('#pending_modal_tbody .pending-modal-check').prop('checked', checked).trigger('change');
	});

	$(document).on('change', '.pending-modal-check', function() {
		var tr = $(this).closest('.pending-modal-row');
		var received = tr.find('.pending-modal-received');
		if ($(this).is(':checked')) {
			received.prop('disabled', false);
			if (!(parseFloat(received.val()) > 0)) {
				received.val(tr.data('max-qty') || 0);
			}
		} else {
			received.prop('disabled', true);
		}
		updatePendingModalSelectedTotal();
	});

	$(document).on('keyup change', '.pending-modal-received', function() {
		var tr = $(this).closest('.pending-modal-row');
		var maxQty = parseFloat(tr.data('max-qty')) || 0;
		var val = parseFloat($(this).val()) || 0;
		if (val > maxQty) {
			$(this).val(maxQty);
		}
		if (val < 0) {
			$(this).val(0);
		}
		updatePendingModalSelectedTotal();
	});
});
</script>

<div class="modal fade" id="pendingBlackModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Products with Pending Black Quantities</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="d-flex justify-content-between mb-1 small">
					<span>Available Black on selected batch: <strong id="pending_modal_avail_black">0</strong></span>
					<span>Selected: <strong id="pending_modal_selected_total">0</strong></span>
				</div>
				<div class="table-responsive border rounded bg-white">
					<table class="table table-bordered mb-0 compact-table">
						<thead>
							<tr>
								<th style="width:40px;" class="text-center">
									<input type="checkbox" class="form-check-input" id="pending_modal_select_all">
								</th>
								<th>Original Order</th>
								<th>Product Name</th>
								<th>Batch No</th>
								<th class="text-center" style="width:90px;">Qty</th>
								<th class="text-center" style="width:100px;">Used Elsewhere</th>
								<th class="text-center" style="width:120px;">Received Qty</th>
							</tr>
						</thead>
						<tbody id="pending_modal_tbody"></tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
				<button type="button" class="btn btn-primary" onclick="applyPendingBlackSelection()">Apply</button>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="priceHistoryModal" tabindex="-1" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title">Last Selling Prices</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body" id="priceHistoryModalContent"></div>
		</div>
	</div>
</div>
