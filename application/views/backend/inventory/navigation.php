<?php 
    $user_id = $this->session->userdata('super_user_id');
    if($user_id != 4){
        $new_where = "id='$user_id'";
        $usr_det = $this->common_model->getRowById('sys_users','staff_access',$new_where);
        $access_id = $usr_det['staff_access'];
        $access_array = $this->common_model->getBulkNameIds('access','access_id',$access_id);
        $access_array = explode(',',$access_array);
    } else {
        $access_array = array();
    }

    $navigation = isset($navigation) ? $navigation : '';
?>

    <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
        <li class="nav-item <?php if ($page_name == 'dashboard' || $page_name == 'sales_dashboard' || $page_name == 'purchase_dashboard' || $page_name == 'pnl_report') echo 'active';?>">
        	<a class="d-flex align-items-center" href="<?php echo site_url('inventory/dashboard'); ?>">
        	    <i data-feather="home"></i>
        	    <span class="menu-title text-truncate fw-bolder" data-i18n="Dashboard">Dashboard</span>
            </a>
        </li>
        
        <?php if($user_id == 4) { ?>
            <li class="nav-item <?php if($navigation == 'manage_access') echo 'active'; ?>">
                <a class="d-flex align-items-center " href="<?php echo site_url('inventory/manage-access'); ?>">
                    <i data-feather="align-left"></i>
                    <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Access Management</span>
                </a>
            </li>
             
            <li class="nav-item <?php if($page_name == 'manage_staff' || $page_name == 'staff_add' || $page_name == 'staff_edit' || $page_name ==  'staff_password') echo 'active'; ?>">
                <a class="d-flex align-items-center " href="<?php echo site_url('inventory/manage-staff'); ?>">
                    <i data-feather="align-left"></i>
                    <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Staff Management</span>
                </a>
            </li>
        <?php } ?>

        <?php if($user_id == 4 || in_array('19', $access_array) || in_array('20', $access_array) || in_array('21', $access_array) || in_array('22', $access_array)) { ?>
		<!-- <li class="nav-item <?php if($page_name == 'raw_products' || $page_name == 'product_color' || $page_name == 'product_color_add' || $page_name == 'product_color_edit' || $page_name == 'categories' || $page_name == 'category_add' || $page_name == 'category_edit' || $page_name == 'product_size_add' || $page_name == 'product_size_edit' || $page_name == 'raw_products_import') echo 'active'; ?>">   
            <a class="d-flex align-items-center" href="#">
                <i class="feather icon-layers"></i>
               <span class="menu-title text-truncate" data-i18n="Orders">Product Master</span>
            </a>
            <ul class="menu-content"> -->
                
                <?php if($user_id == 4 || in_array('20',$access_array)) {?>
                    <!-- <li class="nav-item <?php if($page_name == 'product_size' || $page_name == 'product_size_add' || $page_name == 'product_size_edit') echo 'active'; ?>">
                       <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/product-size">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Sizes</span>
                       </a>
                    </li> -->
                <?php } ?>
                <?php if($user_id == 4 || in_array('21',$access_array)) {?>
                    <!-- <li class="nav-item <?php if($page_name == 'product_color' || $page_name == 'product_color_add' || $page_name == 'product_color_edit') echo 'active'; ?>">
                       <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/product-color">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Color</span>
                       </a>
                    </li> -->
                <?php } ?>
                
            <!-- </ul>
        </li> -->
        <?php } ?>
        
        <?php if(is_access('4') || is_access('58') || is_access('77')) {?>
            <li class="nav-item <?php if($page_name == 'raw_products' || $page_name == 'raw_products_add' || $page_name == 'raw_products_edit' || $page_name == 'raw_products_import' || $page_name == 'local_products' || $page_name == 'local_products_add' || $page_name == 'local_products_edit' || $page_name == 'product_formula' || $page_name == 'product_formula_add' || $page_name == 'product_formula_edit') echo 'active'; ?>">   
                <a class="d-flex align-items-center" href="#">
                    <i class="feather icon-layers"></i>
                <span class="menu-title text-truncate" data-i18n="Orders">Product Master</span>
                </a>
                <ul class="menu-content">
                    <?php if(is_access('4')) {?>
                    <li class="nav-item <?php if($page_name == 'raw_products' || $page_name == 'raw_products_add' || $page_name == 'raw_products_edit' || $page_name == 'raw_products_import') echo 'active'; ?>">
                        <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/raw-products">
                            <i class="feather icon-circle"></i>
                            <span class="menu-title text-truncate">Import Products</span>
                        </a>
                    </li>
                    <?php } ?>
                    <?php if(is_access('58')) {?>
                    <li class="nav-item <?php if($page_name == 'local_products' || $page_name == 'local_products_add' || $page_name == 'local_products_edit') echo 'active'; ?>">
                        <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/local-products">
                            <i class="feather icon-circle"></i>
                            <span class="menu-title text-truncate">Local Products</span>
                        </a>
                    </li>
                    <?php } ?>
                    <?php if(is_access('77')) {?>
                    <li class="nav-item <?php if($page_name == 'product_formula' || $page_name == 'product_formula_add' || $page_name == 'product_formula_edit') echo 'active'; ?>">
                        <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/product-formula">
                            <i class="feather icon-circle"></i>
                            <span class="menu-title text-truncate">Product Formula</span>
                        </a>
                    </li>
                    <?php } ?>
                </ul>
            </li>
        <?php } ?>
        
        <?php if(is_access('86') || is_access('184') || is_access('197')) {?>
            <li class="nav-item <?php if($navigation == 'import_purchase_order' || $navigation == 'purchase_order' || $navigation == 'formula_product_order') echo 'active'; ?>">   
                <a class="d-flex align-items-center" href="#">
                    <i class="feather icon-layers"></i>
                <span class="menu-title text-truncate" data-i18n="Orders">Purchase</span>
                </a>
                <ul class="menu-content">
                    <?php if(is_access('86')) {
                        $url = base_url() . 'inventory/imp-purchase-order';
                        if(is_access('87')) {
                            $url = base_url() . 'inventory/imp-purchase-order';
                        } elseif (is_access('88')) {
                            $url = base_url() . 'inventory/priority-po';
                        } elseif (is_access('89')) {
                            $url = base_url() . 'inventory/loading-list-po';
                        } elseif (is_access('90')) {
                            $url = base_url() . 'inventory/po-purchase-in';
                        } elseif (is_access('91')) {
                            $url = base_url() . 'inventory/po-expense';
                        } elseif (is_access('92')) {
                            $url = base_url() . 'inventory/pending-po';
                        } 
                    ?>
                        <li class="nav-item <?php if($navigation == 'import_purchase_order') echo 'active'; ?>">
                            <a class="d-flex align-items-center " href="<?php echo $url; ?>">
                                <i class="feather icon-circle"></i>
                                <span class="menu-title text-truncate">Import PO</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(is_access('184')) {?>
                        <li class="nav-item <?php if($navigation == 'purchase_order') echo 'active'; ?>">
                            <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/purchase-order">
                                <i class="feather icon-circle"></i>
                                <span class="menu-title text-truncate">Local Purchase In</span>
                            </a>
                        </li>
                    <?php } ?>
                    <?php if(is_access('197')) {?>
                        <li class="nav-item <?php if($navigation == 'formula_product_order') echo 'active'; ?>">
                            <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/formula-product-order">
                                <i class="feather icon-circle"></i>
                                <span class="menu-title text-truncate">Formula Product In</span>
                            </a>
                        </li>
                    <?php } ?>
                </ul>
            </li>
        <?php } ?>

        <?php if(is_access('208')) {?>
            <li class="nav-item <?php if($page_name == 'batch_detail' || $page_name == 'batch_detail_new') echo 'active'; ?>">
                <a class="d-flex align-items-center " href="<?php echo site_url('inventory/batch-detail'); ?>">
                    <i data-feather="database"></i>
                    <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Batch Detail</span>
                </a>
            </li>
        <?php } ?>
        

	    <li class="nav-item <?php if($page_name == 'my_stock' || $page_name == 'qc_pending' || $page_name == 'my_stock_history' || $page_name == 'stock_history' || $page_name == 'my_stock_batch' || $page_name == 'overall_stock' || $page_name == 'low_stock' || $page_name == 'overall_low_stock') echo 'active'; ?>">
           <a class="d-flex align-items-center" href="#">
               <i data-feather="database"></i>
               <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Stock</span>
           </a>
           <ul class="menu-content">
               <li class="nav-item <?php if($page_name == 'my_stock' || $page_name == 'qc_pending' || $page_name == 'my_stock_history' || $page_name == 'stock_history' || $page_name == 'my_stock_batch') echo 'active'; ?>">
                  <a class="d-flex align-items-center" href="<?php echo site_url('inventory/my-stock'); ?>">
                      <i class="feather icon-circle"></i>
                      <span class="menu-title text-truncate">My Stock</span>
                  </a>
               </li>
               <li class="nav-item <?php if($page_name == 'overall_stock') echo 'active'; ?>">
                  <a class="d-flex align-items-center" href="<?php echo site_url('inventory/overall-stock'); ?>">
                      <i class="feather icon-circle"></i>
                      <span class="menu-title text-truncate">Overall Stock</span>
                  </a>
               </li>
               <li class="nav-item <?php if($page_name == 'low_stock') echo 'active'; ?>">
                  <a class="d-flex align-items-center" href="<?php echo site_url('inventory/low-stock'); ?>">
                      <i class="feather icon-circle"></i>
                      <span class="menu-title text-truncate">Low Stock</span>
                  </a>
               </li>
               <li class="nav-item <?php if($page_name == 'overall_low_stock') echo 'active'; ?>">
                  <a class="d-flex align-items-center" href="<?php echo site_url('inventory/overall-low-stock'); ?>">
                      <i class="feather icon-circle"></i>
                      <span class="menu-title text-truncate">Overall Low Stock</span>
                  </a>
               </li>
           </ul>
        </li>
        
        <?php if(is_access('209') || is_access('348') || is_access('364') || is_access('379') || is_access('392') || is_access('419') || is_access('443') || is_access('453')) {?>
        <li class="nav-item <?php if($navigation == 'sales_order' || $page_name == 'sales_order' || $page_name == 'sales_order_invoice' || $page_name == 'sales_order_complete' || $page_name == 'sales_order_all' || $page_name == 'sales_order_cancelled' || $page_name == 'sales_order_add_salesman' || $page_name == 'sales_order_view' || $page_name == 'sales_order_products' || $page_name == 'sales_order_edit' || $page_name == 'sales_order_edit_salesman' || $page_name == 'conversion_order' || $page_name == 'company_sales' || $page_name == 'company_sales_add' || $navigation == 'company_sales' || $page_name == 'black_order' || $page_name == 'black_order_edit' || $page_name == 'sales_commission' || $page_name == 'goods_return' || $page_name == 'goods_return_add' || $page_name == 'goods_return_view' || $page_name == 'replace_products' || $navigation == 'customer_quotations' || $page_name == 'customer_quotations' || $page_name == 'customer_quotation_add' || $page_name == 'customer_quotation_edit') echo 'active'; ?>">
           <a class="d-flex align-items-center" href="#">
               <i data-feather="align-left"></i>
               <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Sales</span>
           </a>
           <ul class="menu-content">
               <?php if(is_access('209')) {
                    $sales_url = site_url('inventory/sales-order');
                    if(is_access('210')) {
                        $sales_url = site_url('inventory/sales-order');
                    } elseif (is_access('211')) {
                        $sales_url = site_url('inventory/sales-order-invoice');
                    } elseif (is_access('212')) {
                        $sales_url = site_url('inventory/sales-order-complete');
                    } elseif (is_access('213')) {
                        $sales_url = site_url('inventory/sales-order-all');
                    } elseif (is_access('214')) {
                        $sales_url = site_url('inventory/sales-order-cancelled');
                    }
               ?>
                   <li class="nav-item <?php if($navigation == 'sales_order' || $page_name == 'sales_order' || $page_name == 'sales_order_intimation' || $page_name == 'sales_order_invoice' || $page_name == 'sales_order_complete' || $page_name == 'sales_order_all' || $page_name == 'sales_order_cancelled' || $page_name == 'sales_order_add_salesman' || $page_name == 'sales_order_view' || $page_name == 'sales_order_products' || $page_name == 'sales_order_edit' || $page_name == 'sales_order_edit_salesman') echo 'active'; ?>">
                       <a class="d-flex align-items-center" href="<?php echo $sales_url; ?>">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Sales Booking</span>
                       </a>
                   </li>
               <?php } ?>
               <?php if(is_access('348')) {?>
                   <li class="nav-item <?php if($navigation == 'customer_quotations' || $page_name == 'customer_quotations' || $page_name == 'customer_quotation_add' || $page_name == 'customer_quotation_edit') echo 'active'; ?>">
                       <a class="d-flex align-items-center" href="<?php echo site_url('inventory/customer-quotations'); ?>">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Customer Quotations</span>
                       </a>
                   </li>
               <?php } ?>
               <?php if(is_access('364')) {?>
                   <li class="nav-item <?php if($page_name == 'conversion_order') echo 'active'; ?>">
                       <a class="d-flex align-items-center" href="<?php echo site_url('inventory/conversion-order'); ?>">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Sales Conversion</span>
                       </a>
                   </li>
               <?php } ?>
               <?php if(is_access('379')) {?>
                   <li class="nav-item <?php if($navigation == 'company_sales' || $page_name == 'company_sales' || $page_name == 'company_sales_add') echo 'active'; ?>">
                       <a class="d-flex align-items-center" href="<?php echo site_url('inventory/company-sales'); ?>">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Company Sales</span>
                       </a>
                   </li>
               <?php } ?>
               <?php if(is_access('392')) {
                    $black_order_url = site_url('inventory/black-order');
                    if(is_access('393')) {
                        $black_order_url = site_url('inventory/black-order');
                    } elseif (is_access('1017')) {
                        $black_order_url = site_url('inventory/black-order?status=received');
                    } elseif (is_access('394')) {
                        $black_order_url = site_url('inventory/black-order?status=completed');
                    } elseif (is_access('1048')) {
                        $black_order_url = site_url('inventory/black-order?status=cancelled');
                    }
               ?>
                   <li class="nav-item <?php if($page_name == 'black_order' || $page_name == 'black_order_edit') echo 'active'; ?>">
                       <a class="d-flex align-items-center" href="<?php echo $black_order_url; ?>">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Black Order</span>
                       </a>
                   </li>
               <?php } ?>
               <?php if(is_access('419')) {
                    $commission_url = site_url('inventory/sales-commission');
                    if(is_access('420')) {
                        $commission_url = site_url('inventory/sales-commission?status=pending');
                    } elseif (is_access('421')) {
                        $commission_url = site_url('inventory/sales-commission?status=complete');
                    }
               ?>
                   <li class="nav-item <?php if($page_name == 'sales_commission') echo 'active'; ?>">
                       <a class="d-flex align-items-center" href="<?php echo $commission_url; ?>">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Sales Commission</span>
                       </a>
                   </li>
               <?php } ?>
               <?php if(is_access('443')) {?>
                   <li class="nav-item <?php if($page_name == 'goods_return' || $page_name == 'goods_return_add' || $page_name == 'goods_return_view') echo 'active'; ?>">
                       <a class="d-flex align-items-center" href="<?php echo site_url('inventory/goods-return'); ?>">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Sales Return</span>
                       </a>
                   </li>
               <?php } ?>
               <?php if(is_access('453')) {
                    $replace_url = site_url('inventory/replace-products?status=pending');
                    if(is_access('454')) {
                        $replace_url = site_url('inventory/replace-products?status=pending');
                    } elseif (is_access('455')) {
                        $replace_url = site_url('inventory/replace-products?status=po');
                    } elseif (is_access('456')) {
                        $replace_url = site_url('inventory/replace-products?status=loading');
                    } elseif (is_access('457')) {
                        $replace_url = site_url('inventory/replace-products?status=received');
                    }
               ?>
                   <li class="nav-item <?php if($page_name == 'replace_products') echo 'active'; ?>">
                       <a class="d-flex align-items-center" href="<?php echo $replace_url; ?>">
                           <i class="feather icon-circle"></i>
                           <span class="menu-title text-truncate">Replace Products</span>
                       </a>
                   </li>
               <?php } ?>
           </ul>
        </li>
        <?php } ?>

        <?php if($user_id == 4 || in_array('28',$access_array)) {?>
		<!-- <li class="nav-item hidden <?php if($page_name == 'payment_reconceliation' || $page_name == 'payment_reconceliation_add' || $page_name == 'payment_reconceliation_view') echo 'active'; ?>">
           <a class="d-flex align-items-center " href="<?php echo site_url('inventory/payment-reconceliation'); ?>">
               <i data-feather="align-left"></i>
               <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Payment Reconceliation</span>
           </a>
        </li> -->
        <?php } ?>
        
        <?php if($user_id == 4 || in_array('4',$access_array)) {?>
		<!-- <li class="nav-item hidden <?php if($page_name == 'purchase_return' || $page_name == 'purchase_return_add' || $page_name == 'purchase_return_view') echo 'active'; ?>">
           <a class="d-flex align-items-center " href="<?php echo site_url('inventory/purchase-return'); ?>">
               <i data-feather="align-left"></i>
               <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Purchase Return</span>
           </a>
        </li> -->
        <?php } ?>
        
        <?php if($user_id == 4 || in_array('29',$access_array)) {?>
		<!-- <li class="nav-item hidden <?php if($page_name == 'scrap_product' || $page_name == 'damage_stock_product' || $page_name == 'damage_stock' || $page_name == 'damage_stock_add' || $page_name == 'damage_stock_view') echo 'active'; ?>">
           <a class="d-flex align-items-center " href="<?php echo site_url('inventory/damage-stock'); ?>">
               <i data-feather="align-left"></i>
               <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Damage Stock</span>
           </a>
        </li> -->
        <?php } ?>
		
        <?php if($user_id == 4 || in_array('7',$access_array)) {?>
		<!-- <li class="nav-item hidden <?php if($page_name == 'reserved_order' || $page_name == 'reserved_order_add' ) echo 'active'; ?>">
           <a class="d-flex align-items-center " href="<?php echo site_url('inventory/reserved-order'); ?>">
               <i data-feather="clipboard"></i>
               <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Reserved Stock</span>
           </a>
        </li> -->
        <?php } ?>
     
        <?php if($user_id == 4 || in_array('9',$access_array)) {?>
	    <!-- <li class="nav-item hidden <?php if($page_name == 'stock_transfer_list' || $page_name == 'stock_transfer') echo 'active'; ?>">
           <a class="d-flex align-items-center " href="<?php echo site_url('inventory/stock-transfer-list'); ?>">
               <i data-feather="database"></i>
               <span class="menu-title text-truncate fw-bolder" data-i18n="admin">Stock Transfer</span>
           </a>
        </li> -->
        <?php } ?>
        
        <?php if(is_access('494')) {?>
        <li class="nav-item <?php if($page_name == 'warehouse' || $page_name == 'warehouse_add' || $page_name == 'warehouse_edit') echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/warehouse">
                <i class="feather icon-layers"></i>
                <span class="menu-title text-truncate">Warehouses</span>
            </a>
        </li>
        <?php } ?>
        
        <?php if(is_access('500') || is_access('518')) {?>
        <li class="nav-item <?php if($navigation == 'customer' || $page_name == 'customer_adjustment' || $page_name == 'customer_adjustment_add' || $page_name == 'customer_adjustment_edit') echo 'active'; ?>">
            <a class="d-flex align-items-center" href="#">
                <i class="feather icon-layers"></i>
                <span class="menu-title text-truncate">Customer Master</span>
            </a>
            <ul class="menu-content">
                <?php if(is_access('500')) {?>
                <li class="nav-item <?php if($navigation == 'customer' && !in_array($page_name, ['customer_adjustment', 'customer_adjustment_add', 'customer_adjustment_edit'])) echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/customer">
                        <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">Customer</span>
                    </a>
                </li>
                <?php } ?>
                <?php if(is_access('518')) {?>
                <li class="nav-item <?php if($page_name == 'customer_adjustment' || $page_name == 'customer_adjustment_add' || $page_name == 'customer_adjustment_edit') echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/customer-adjustment">
                        <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">Adjustment</span>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </li>
        <?php } ?>

        <?php if(is_access('530')) {
            $leads_url = base_url() . 'inventory/leads/all';
            if(is_access('531')) {
                $leads_url = base_url() . 'inventory/leads/all';
            } elseif (is_access('532')) {
                $leads_url = base_url() . 'inventory/leads/new';
            } elseif (is_access('533')) {
                $leads_url = base_url() . 'inventory/customer_calls';
            } elseif (is_access('534')) {
                $leads_url = base_url() . 'inventory/leads/today';
            } elseif (is_access('535')) {
                $leads_url = base_url() . 'inventory/leads/upcoming';
            } elseif (is_access('536')) {
                $leads_url = base_url() . 'inventory/leads/missed';
            } elseif (is_access('537')) {
                $leads_url = base_url() . 'inventory/leads/lost';
            } elseif (is_access('538')) {
                $leads_url = base_url() . 'inventory/leads/moved';
            }
        ?>
        <li class="nav-item <?php if($navigation == 'leads' || in_array($page_name, ['leads_all', 'leads_new', 'leads_today', 'leads_upcoming', 'leads_missed', 'leads_lost', 'leads_moved', 'customer_calls_data', 'customer_add', 'customer_edit', 'leads_move', 'leads_import'])) echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo $leads_url; ?>">
                <i class="feather icon-layers"></i>
                <span class="menu-title text-truncate">Leads</span>
            </a>
        </li>
        <?php } ?>

        <?php if(is_access('663') || is_access('673')) {?>
        <li class="nav-item <?php if($page_name == 'my_company' || $page_name == 'my_company_add' || $page_name == 'my_company_edit' || $page_name == 'vendor_adjustment' || $page_name == 'vendor_adjustment_add' || $page_name == 'vendor_adjustment_edit') echo 'active'; ?>">
            <a class="d-flex align-items-center" href="#">
                <i class="feather icon-layers"></i>
                <span class="menu-title text-truncate">Vendor Master</span>
            </a>
            <ul class="menu-content">
                <?php if(is_access('663')) {?>
                <li class="nav-item <?php if($page_name == 'my_company' || $page_name == 'my_company_add' || $page_name == 'my_company_edit') echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/my-company">
                        <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">My Vendors</span>
                    </a>
                </li>
                <?php } ?>
                <?php if(is_access('673')) {?>
                <li class="nav-item <?php if($page_name == 'vendor_adjustment' || $page_name == 'vendor_adjustment_add' || $page_name == 'vendor_adjustment_edit') echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/vendor-adjustment">
                        <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">Adjustment</span>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </li>
        <?php } ?>

        <?php if(is_access('687') || is_access('697') || is_access('707')) {?>
        <li class="nav-item <?php if($page_name == 'supplier' || $page_name == 'supplier_add' || $page_name == 'supplier_edit' || $page_name == 'local_supplier' || $page_name == 'local_supplier_add' || $page_name == 'local_supplier_edit' || $page_name == 'supplier_adjustment' || $page_name == 'supplier_adjustment_add' || $page_name == 'supplier_adjustment_edit') echo 'active'; ?>">   
            <a class="d-flex align-items-center" href="#">
                <i class="feather icon-layers"></i>
            <span class="menu-title text-truncate" data-i18n="Orders">Supplier Master</span>
            </a>
            <ul class="menu-content">
                <?php if(is_access('687')) {?>
                <li class="nav-item <?php if($page_name == 'supplier' || $page_name == 'supplier_add' || $page_name == 'supplier_edit') echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/supplier">
                        <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">Import Supplier</span>
                    </a>
                </li>
                <?php } ?>
                <?php if(is_access('697')) {?>
                <li class="nav-item <?php if($page_name == 'local_supplier' || $page_name == 'local_supplier_add' || $page_name == 'local_supplier_edit') echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/local-supplier">
                        <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">Local Supplier</span>
                    </a>
                </li>
                <?php } ?>
                <?php if(is_access('707')) {?>
                <li class="nav-item <?php if($page_name == 'supplier_adjustment' || $page_name == 'supplier_adjustment_add' || $page_name == 'supplier_adjustment_edit') echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/supplier-adjustment">
                        <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">Adjustment</span>
                    </a>
                </li>
                <?php } ?>
            </ul>
        </li>
        <?php } ?>

		<?php if(is_access('721') || is_access('734')) {?>
        <li class="nav-item <?php if($navigation == 'payments' || $navigation == 'vendor_payments') echo 'active'; ?>">   
            <a class="d-flex align-items-center" href="#">
                <i class="feather icon-layers"></i>
               <span class="menu-title text-truncate" data-i18n="Orders">Payments</span>
           </a>
           <ul class="menu-content">
                <?php if(is_access('721')) {?>
                <li class="nav-item <?php if($navigation == 'payments') echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/payments">
                        <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">Supplier Payments</span>
                    </a>
                </li>
                <?php } ?>
                <?php if(is_access('734')) {?>
                <li class="nav-item <?php if($navigation == 'vendor_payments') echo 'active'; ?>">
                    <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/vendor-payments">
                         <i class="feather icon-circle"></i>
                        <span class="menu-title text-truncate">Vendor Payments</span>
                    </a>
                </li>
                <?php } ?>
           </ul>
        </li>
        <?php } ?>

        <?php if($user_id == 4 || in_array('30',$access_array) || in_array('31',$access_array) || in_array('32',$access_array)) { ?>
		<li class="nav-item <?php if($page_name == 'purchase_reports') echo 'active'; ?>">   
		   <a class="d-flex align-items-center" href="#">
				<i class="feather icon-layers"></i>
			   <span class="menu-title text-truncate" data-i18n="Orders">Reports</span>
		   </a>
		   <ul class="menu-content">
		       
               <?php if($user_id == 4 || in_array('30',$access_array)) {?>
				<li class="nav-item <?php if($page_name == 'purchase_reports') echo 'active'; ?>">
				   <a class="d-flex align-items-center " href="<?php echo site_url('inventory/purchase-reports'); ?>">
					   <i class="feather icon-circle"></i>
					   <span class="menu-title text-truncate">Purchase</span>
				   </a>
			    </li>
               <?php } ?>
               <?php if($user_id == 4 || in_array('16',$access_array)) {?>
				<li class="nav-item hidden">
				   <a class="d-flex align-items-center " href="#">
					   <i class="feather icon-circle"></i>
					   <span class="menu-title text-truncate">Purchase Return</span>
				   </a>
			    </li>
               <?php } ?>
               <?php if($user_id == 4 || in_array('31',$access_array)) {?>
				<li class="nav-item hidden">
				   <a class="d-flex align-items-center " href="<?php echo site_url('inventory/sales-reports'); ?>">
					   <i class="feather icon-circle"></i>
					   <span class="menu-title text-truncate">Sales</span>
				   </a>
			    </li>
               <?php } ?>
               <?php if($user_id == 4 || in_array('32',$access_array)) {?>
				<li class="nav-item hidden">
				   <a class="d-flex align-items-center " href="<?php echo site_url('inventory/sales-return-reports'); ?>">
					   <i class="feather icon-circle"></i>
					   <span class="menu-title text-truncate">Sales Return</span>
				   </a>
			    </li>
               <?php } ?>
               <?php if($user_id == 4 || in_array('37',$access_array)) {?>
				<li class="nav-item hidden">
				   <a class="d-flex align-items-center " href="<?php echo site_url('inventory/stock-reports'); ?>">
					   <i class="feather icon-circle"></i>
					   <span class="menu-title text-truncate">Stock Report</span>
				   </a>
			    </li>
               <?php } ?>
		   </ul>
		</li>
        <?php } ?>
        

        <?php if(is_access('746')) {?>
        <li class="nav-item <?php if($page_name == 'payment_receipt' || $page_name == 'payment_receipt_add' || $page_name == 'payment_receipt_edit') echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/payment-receipt">
                <i class="feather icon-layers"></i>
                <span class="menu-title text-truncate">Payment Receipt</span>
            </a>
        </li>
        <?php } ?>
        <?php if(is_access('761')) {?>
        <li class="nav-item <?php if($page_name == 'manual_payment' || $page_name == 'manual_payment_add' || $page_name == 'manual_payment_edit') echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/manual-payment">
                <i class="feather icon-credit-card"></i>
                <span class="menu-title text-truncate">Manual Payment</span>
            </a>
        </li>
        <?php } ?>
        <?php /* Convert Payment - hidden for now
        <li class="nav-item <?php if($page_name == 'convert_payment' || $page_name == 'convert_payment_add' || $page_name == 'convert_payment_edit') echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo base_url();?>inventory/convert-payment">
                <i class="feather icon-refresh-cw"></i>
                <span class="menu-title text-truncate">Convert Payment</span>
            </a>
        </li>
        */ ?>
        <?php if(is_access('773')) {
            $cash_book_url = base_url() . 'inventory/cash-book';
            if(is_access('774')) {
                $cash_book_url = base_url() . 'inventory/cash-book?tab=cash';
            } elseif (is_access('775')) {
                $cash_book_url = base_url() . 'inventory/cash-book?tab=pending_transfer';
            } elseif (is_access('776')) {
                $cash_book_url = base_url() . 'inventory/cash-book?tab=transferred';
            }
            $pending_cash_transfer_count = is_access('775')
                ? $this->counter_model->pending_cash_transfer($this->session->userdata('company_id'))
                : 0;
        ?>
        <li class="nav-item <?php if($page_name == 'petty_cash' || $page_name == 'petty_cash_add' || $page_name == 'petty_cash_edit' || $page_name == 'cash_book') echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo $cash_book_url; ?>">
                <i class="feather icon-book"></i>
                <span class="menu-title text-truncate">Cash Book <?php if ($pending_cash_transfer_count > 0) { ?><span class="badge bg-danger rounded-pill"><?= $pending_cash_transfer_count; ?></span><?php } ?></span>
            </a>
        </li>
        <?php } ?>
        <?php if(is_access('810')) {
            $bank_book_url = base_url() . 'inventory/bank-book';
            if(is_access('811')) {
                $bank_book_url = base_url() . 'inventory/bank-book?tab=bank';
            } elseif (is_access('812')) {
                $bank_book_url = base_url() . 'inventory/bank-book?tab=pending_transfer';
            } elseif (is_access('813')) {
                $bank_book_url = base_url() . 'inventory/bank-book?tab=transferred';
            }
            $pending_bank_transfer_count = is_access('812')
                ? $this->counter_model->pending_bank_transfer($this->session->userdata('company_id'))
                : 0;
        ?>
        <li class="nav-item <?php if($page_name == 'bank_book') echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo $bank_book_url; ?>">
                <i class="feather icon-credit-card"></i>
                <span class="menu-title text-truncate">Bank Book <?php if ($pending_bank_transfer_count > 0) { ?><span class="badge bg-danger rounded-pill"><?= $pending_bank_transfer_count; ?></span><?php } ?></span>
            </a>
        </li>
        <?php } ?>

        <?php if(is_access('847')) {
            $recon_url = base_url() . 'inventory/payment-reconciliation';
            if(is_access('848')) {
                $recon_url = base_url() . 'inventory/payment-reconciliation?status=pending';
            } elseif (is_access('849')) {
                $recon_url = base_url() . 'inventory/payment-reconciliation?status=approved';
            }
            $pending_reconciliation_count = $this->counter_model->pending_payment_reconciliation($this->session->userdata('company_id'));
        ?>
        <li class="nav-item <?php if($page_name == 'payment_reconciliation') echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo $recon_url; ?>">
                <i class="feather icon-check-square"></i>
                <span class="menu-title text-truncate">Payment Reconcilation <?php if ($pending_reconciliation_count > 0) { ?><span class="badge bg-danger rounded-pill"><?= $pending_reconciliation_count; ?></span><?php } ?></span>
            </a>
        </li>
        <?php } ?>
        <?php if(is_access('869')) {
            $collection_url = base_url() . 'inventory/payment-collection';
            if(is_access('870')) {
                $collection_url = base_url() . 'inventory/payment-collection?status=pending';
            } elseif (is_access('871')) {
                $collection_url = base_url() . 'inventory/payment-collection?status=received';
            }
            $pending_collection_count = $this->counter_model->pending_payment_collection($this->session->userdata('company_id'));
        ?>
        <li class="nav-item <?php if($page_name == 'cash_collection') echo 'active'; ?>">
            <a class="d-flex align-items-center " href="<?php echo $collection_url; ?>">
                <i class="feather icon-inbox"></i>
                <span class="menu-title text-truncate">Payment Collection <?php if ($pending_collection_count > 0) { ?><span class="badge bg-danger rounded-pill"><?= $pending_collection_count; ?></span><?php } ?></span>
            </a>
        </li>
        <?php } ?>

    </ul>
