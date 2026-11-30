<?php
 $system_title ="RAPL CRM";
 $logged_in_user_role = strtolower($this->session->userdata('super_role'));
?>
<!DOCTYPE html>

<html class="loading <?= $phpvariable;?>" lang="en" data-textdirection="ltr">
   <head>
	  <!-- all the meta tags -->
      <?php include 'metas.php'; ?>
      <title><?php echo get_phrase($page_title); ?> | <?php echo $system_title; ?></title>
      <!-- all the css files -->
      <?php include 'includes_top.php'; ?>
	  <style>
	  .mtop-2 {margin-top: 2rem!important;}
	  .table-link {font-weight: 500; color: #2496f7 !important;}
	  .menu-collapsed .navbar-brand .sm-image{
	      display:none!important;
	  }
	  .menu-collapsed .main-menu{
	      display:none!important;
	  }
	  .navbar-brand .sm-image{
	      display:none !important;
	  }
	  .menu-collapsed .navbar-brand .bg-image{
	      display:none !important;
	  }
	  .navbar-brand .bg-image{
	      display:block !important;
	  }
	  html .menu-collapsed .content.app-content {
            padding: calc(0.5rem + 4.45rem + 1.3rem) 2rem 0;
        }
	  /* Sidebar scroll fix: flex column + native scrollbar (table-cell + PerfectScrollbar was clipping) */
	  body.vertical-layout .main-menu.menu-fixed {
	      display: flex !important;
	      flex-direction: column !important;
	      top: 0 !important;
	      bottom: 0 !important;
	      height: 100vh !important;
	      height: 100dvh !important;
	      max-height: 100vh !important;
	      max-height: 100dvh !important;
	      overflow: hidden !important;
	  }
	  body.vertical-layout .main-menu > .navbar-header {
	      flex: 0 0 auto !important;
	      width: 100% !important;
	  }
	  body.vertical-layout .main-menu > .shadow-bottom {
	      display: none !important;
	  }
	  body.vertical-layout .main-menu > .main-menu-content {
	      flex: 1 1 auto !important;
	      min-height: 0 !important;
	      height: auto !important;
	      max-height: none !important;
	      overflow-x: hidden !important;
	      overflow-y: scroll !important;
	      padding-bottom: 5rem !important;
	      -webkit-overflow-scrolling: touch;
	  }
	  body.vertical-layout .main-menu .navigation {
	      overflow: visible !important;
	      padding-bottom: 4rem !important;
	  }
	  </style>
   </head>
   
   <?php if($page_name == 'pending_orders_verification_details' || $page_name == 'hold_orders_details' || $page_name == 'revised_order_details' || $page_name == 'pending_orders_details' || $page_name == 'samman_samaroh_details' || $page_name == 'patient_orders_details' || $page_name == 'prepaid_orders_details' || $page_name == 'patient_orders_verification_details' || $page_name == 'pending_gift_orders_details'){;?>
        <body class="vertical-layout vertical-menu-modern navbar-floating footer-static menu-collapsed" data-open="click" data-menu="vertical-menu-modern" data-col="">
   <?php }else{ ?>
        <body class="vertical-layout vertical-menu-modern navbar-floating footer-static" data-open="click" data-menu="vertical-menu-modern" data-col="">
   <?php } ?>
   

<div class="preloader-message hidden">
   <div class="multichannel-preloader-box text-center pt-lg pb-lg pr">
      <div class="message text-left text-white ng-binding"> Please Wait.</div>
   </div>
</div>


  <div class="loader preloader-message">   
	<div class="multichannel-preloader-box text-center pt-lg pb-lg pr">
	  <div class="message text-left text-white ng-binding"> Please Wait.</div>
   </div>
  </div>
  
  <div class="invoice-loader preloader-invoice" style="display: none;">   
	<div class="multichannel-preloader-box text-center pt-lg pb-lg pr">
	  <div class="message text-left ng-binding"> Generating Invoice..<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span class="ms-25 align-middle"></div>
   </div>
  </div>

	   
	   
      <!-- HEADER -->
    <?php include 'header.php'; ?>

      <div class="main-menu menu-fixed menu-light menu-accordion menu-shadow menu-native-scroll" data-scroll-to-active="true">
         <div class="navbar-header">
            <ul class="nav navbar-nav flex-row">
               <li class="nav-item me-auto">
                  <a class="navbar-brand" href="<?php echo base_url();?>inventory/dashboard">
                  <img src="<?php echo base_url();?>app-assets/images/logo/logo.svg" class="bg-image">
                  <img src="<?php echo base_url();?>app-assets/images/logo/logo.svg" class="sm-image">
                  </a>
               </li>
            </ul>
         </div>
         <div class="shadow-bottom"></div>
         <div class="main-menu-content">
      
		 <!-- SIDEBAR -->
		 <?php include $logged_in_user_role.'/'.'navigation.php' ?>
         </div>
      </div>
	  
	  

      <div class="app-content content ">
         <div class="content-overlay"></div>
         <div class="header-navbar-shadow"></div>
         <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
            </div>
            <div class="content-body">
      
          
<?php if ($this->session->flashdata('info_message') != ""):?>
   <div id="alert" class="alert alert-primary alert-dismissible fade show error-shake" role="alert">
      <div class="alert-body"><?php echo $this->session->flashdata('info_message'); ?></div><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif;?>

<?php if ($this->session->flashdata('error_message') != ""):?>
   <div id="alert" class="alert alert-danger alert-dismissible fade show error-shake" role="alert">
      <div class="alert-body"><?php echo $this->session->flashdata('error_message'); ?></div><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif;?>

<?php if ($this->session->flashdata('flash_message') != ""):?>
   <div id="alert" class="alert alert-success alert-dismissible fade show error-shake" role="alert">
      <div class="alert-body"><?php echo $this->session->flashdata('flash_message'); ?></div><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif;?>      
                
               <!-- BEGIN PlACE PAGE CONTENT HERE -->
			
				
				<?php
				if($page_name == 'doctor_details_ledger' || $page_name == 'doctor_details_timeline' || $page_name == 'doctor_details_calls_timeline' || $page_name == 'doctor_details_field_force_timeline'){
				  include 'staff/'.$page_name.'.php';	
				}	
				elseif($page_name == 'patient_details_ledger'){
				  include 'patient_coordinator/'.$page_name.'.php';	
				}
				else{
					if(!isset($page_folder) && $page_folder==''){
						include $logged_in_user_role.'/'.$page_name.'.php';
					}
					else{
						include $logged_in_user_role.'/'.$page_folder.'/'.$page_name.'.php';  
					}
				}
				?>
				
			   <!-- END PLACE PAGE CONTENT HERE -->
			   
			   
			   
            </div>
         </div>
      </div>
  
      <div class="sidenav-overlay"></div>
      <div class="drag-target"></div>
      <!-- all the js files -->
    <?php include 'modal.php'; ?>
    <?php include 'includes_bottom.php'; ?>

    <?php include 'common_scripts.php'; ?>
   </body>
</html>

<script> 
var skin_layout=localStorage.getItem('light-layout-current-skin');
 $("html").addClass(skin_layout);
 if(skin_layout=='dark-layout'){
    $(".nav-link-style").find(".ficon").replaceWith(feather.icons.sun.toSvg({class: "ficon"	}));  
 }
 else{
    $(".nav-link-style").find(".ficon").replaceWith(feather.icons.moon.toSvg({class: "ficon"})); 
     
 }
 window.onbeforeunload = function () {
    window.scrollTo(0, 0);
}

/* Kill PerfectScrollbar so the flex + overflow-y:scroll CSS can work */
(function enableNativeMenuScroll() {
  function apply() {
    var menu = document.querySelector('.main-menu');
    var content = document.querySelector('.main-menu > .main-menu-content');
    if (!menu || !content) return;

    try {
      if (window.app && app.menu && app.menu.manualScroller) {
        if (app.menu.manualScroller.obj) {
          app.menu.manualScroller.obj.destroy();
          app.menu.manualScroller.obj = null;
        }
        app.menu.manualScroller.init = function () {};
        app.menu.manualScroller.update = function () {};
      }
    } catch (e) {}

    menu.classList.add('menu-native-scroll');
    content.classList.remove('ps');
    var rails = content.querySelectorAll('.ps__rail-x, .ps__rail-y');
    for (var i = 0; i < rails.length; i++) rails[i].parentNode.removeChild(rails[i]);

    content.style.setProperty('overflow-y', 'scroll', 'important');
    content.style.setProperty('overflow-x', 'hidden', 'important');
    content.style.setProperty('min-height', '0', 'important');
    content.style.setProperty('height', 'auto', 'important');
    content.style.setProperty('max-height', 'none', 'important');
    content.style.setProperty('flex', '1 1 auto', 'important');
  }

  if (window.jQuery) {
    $(window).on('load', function () {
      apply();
      setTimeout(apply, 50);
      setTimeout(apply, 500);
      setTimeout(apply, 1500);
    });
    $(apply);
  } else {
    window.addEventListener('load', function () {
      apply();
      setTimeout(apply, 500);
    });
  }
})();
</script>