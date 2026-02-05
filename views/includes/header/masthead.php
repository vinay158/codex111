<?php
$front_layout_type = $this->query_model->site_front_layout_type(); 
$this->load->helper('url');	
$_URL = array();
$query = $this->db->get( 'tblmeta' );
$result = $query->result();
foreach( $result as $row )
{
	if(!empty($row->slug) && !empty($row->page)) {
		$_URL[trim($row->slug)] = trim($row->page);
	}
}
$multilocation = $this->query_model->getbyTable("tblconfigcalendar");
$multilocation = $multilocation[0];
$studentSection = $this->query_model->getbyTable("tblconfigcalendar");
$studentSection = $studentSection[7];
$password_setting = $this->query_model->getbyTable("tbl_password_pro");
$virtual_training = $this->query_model->getbyTable("tbl_virtual_training");
$virtual_classes_button_url = '';
//$virtual_classes_button_url = 'javascript:void(0)';
if($virtual_training[0]->without_login_virtual_training == 1){
	
	$virtual_training_slug = $this->query_model->getbySpecific('tblmeta', 'id', 54);
	$virtual_training_slug = $virtual_training_slug[0];
	$virtual_classes_button_url = base_url().$virtual_training_slug->slug;
}else{
	$virtual_classes_button_url = !empty($virtual_training[0]->virtual_classes_button_url) ? $virtual_training[0]->virtual_classes_button_url : $virtual_classes_button_url;
}



$multilocation = $multilocation->field_value;
$query = $this->db->get_where('tblconfigcalendar', array('field_name' => 'multi_location'));
$result = $query->result();
$multi_location = $result[0]->field_value;
$_SLUG = array('ourschool', 'ourfacility', 'ourstaff' , 'ourphilosophy', 'schoolrules', 'schoolrules', 'faq', 'events', 'news', 'videogallery','photogallery', 'ourprograms' , 'starttrial' , 'testimonials', 'contactus');
foreach($_SLUG as $needle) {
	$slug = array_search($needle, $_URL);
	if($slug == false) { 
		if($needle=='events'){
			$events_url=$needle;
		}else{
			$$needle = $needle;
		}	
	} 
	else { 
		if($needle=='events'){
			$events_url=$slug;
		}else{		
			$$needle = $slug;
		 }
	} 
}
$settings = $this->query_model->getbyTable("tblsite");

	if(!empty($settings)):

		foreach($settings as $settings):

			$twitter = $settings->twitter;

			$fb = $settings->fb;

			$logo = $settings->sitelogo;
			
			$gplus = $settings->gplus;
			
			$youtube = $settings->youtube;

			$phone = $settings->phone;

			$address = $settings->address.", ".$settings->city.", ".$settings->state.", ".$settings->zip;
			
			

		endforeach; 

	endif;

$mainLocation = $this->query_model->getMainLocation("tblcontact");

$multi_student_section = $this->query_model->getbySpecific("tblconfigcalendar", 'id',8);

?>
<?php 
 	$pageurl = '';
 	if(isset($_SERVER['REQUEST_URI'])){
		$pageurl = explode('/',$_SERVER['REQUEST_URI']);
		if(isset($pageurl[1])){
			$pageurl = $pageurl[1];
		}
	}
	
	
$this->db->limit(1);
$this->db->select(array('id'));
$this->db->where('published',1);
$virtual_training_rows = $this->query_model->getbyTable('tbl_virtual_training_rows');
	
 ?>

<?php if($front_layout_type == "default_layout"){ ?>
	
<header class="main-header   <?php if($pageurl == 'programs' || $pageurl == 'ourprograms')?>">
	
		 <?php if($settings->hide_window != 'hide'): ?>
        <span class="fixed-text mobile-visible">
		<a href="<?php echo $settings->url_call_to_action; ?>" target="<?php if($settings->window == 'new'): echo '_blank'; endif; ?>">
		<?php $this->query_model->getStrReplace($settings->call_to_action); ?></a>
		</span>
		<?php endif; ?>
         <div class="container-fluid">
            <div class="row">
               <div class="col-md-8 col-sm-12 col-lg-8">
                  <h1 class="title-h" role="main" aria-label="Website name"> <a href="<?php echo base_url(); ?>" ><?php echo $this->query_model->get_site_title($settings->title); ?></a>
                    <span class="title-sub hidden-xs"><?php $this->query_model->getStrReplace($settings->h1_tag); ?>
                    </span>
                  </h1>
               </div>
			<?php 
				$this->db->select(array('allow_multilanguage','multilanguages'));
				$multi_langages_setting = $this->query_model->getByTable('tblsite');
				$is_multi_language_allow = ($multi_langages_setting[0]->allow_multilanguage == 1 && !empty($multi_langages_setting[0]->multilanguages)) ? 1 : 0;
			?> 
               <div class="col-md-4 col-sm-6 col-lg-4  hidden-xs hidden-sm">
			    <div class="<?php echo ($is_multi_language_allow == 1) ? 'col-md-10' : ''; ?>">
                  <h2 class="contact-top">
				  
				    <?php 
					$payment_gateway_is_active = $this->custom_functions_model->checkAnyPaymentGatewayIsActive();
					$shopping_cart_is_active = $this->custom_functions_model->shopping_cart_is_active();
					if($payment_gateway_is_active == 1 && $shopping_cart_is_active == 1){
				?>			
					<a href="<?php echo base_url().'cart'; ?>" class="top_cart_icon">
						<?php 
							$cart_items = $this->session->userdata('cart'); 
							$total_cart_items = !empty($cart_items) ? count($cart_items) : 0;
						?>
						<i class="fa fa-shopping-cart" aria-hidden="true"></i><div class="badge badge-circle badge-primary position-absolute absolute-top-right cart_count_icon blink_me" style="display:<?php echo ($total_cart_items > 0) ?'inline-flex' : 'none'; ?>"><?php echo $total_cart_items; ?></div>
					</a>
				<?php } ?>
				
			<?php if($settings->ss_login_btn_position == "header"){ ?>
				 <?php if($studentSection->field_value == 1){ ?>
				    <?php if($this->session->userdata('student_session_login') == 1){ ?>
								<a href="<?php echo base_url().'students' ?>" class="login-top"> 
								<i class="fa fa-user"></i><?php echo $settings->ss_login_text; ?></a>
						<?php } else { ?>
							<?php if($settings->st_sec_external_link == 1){ ?>
								<a href="<?php echo $settings->st_sec_button_url; ?>"  class="student_section_login_btn login-top"> <i class="fa fa-user"></i> <?php echo $settings->st_sec_button_text; ?></a> 
							<?php } else{ ?>

					<?php if($settings->login_check_fields == 0){
						$student_session_login = array('student_session_login' => 1);
						$this->session->set_userdata($student_session_login);

					 ?>
					<a href="<?php echo base_url().'students' ?>" class="login-top"> <i class="fa fa-user"></i> <?php echo $settings->ss_login_text; ?></a>
					<?php }else{ ?>
							<?php if($password_setting[0]->password_protection_type == "single"){ ?>
								<!--<a href="javascript:void('0')" data-toggle="modal" data-target="#loginmodal" data-whatever="@mdo" class="student_section_login_btn login-top"> <i class="fa fa-user"></i> <?php echo $settings->ss_login_text; ?></a> -->
								<a href="<?php echo base_url().'students/onlinedojo' ?>" class="login-top"> <i class="fa fa-user"></i> <?php echo $settings->ss_login_text; ?></a>
							<?php } elseif($password_setting[0]->password_protection_type == "multiple"){ ?>
								<a href="<?php echo base_url().'students/onlinedojo' ?>" class="login-top"> <i class="fa fa-user"></i> <?php echo $settings->ss_login_text; ?></a>
							<?php } ?>
							<?php }} ?>
						<?php } ?>
				<?php }  ?>
				<?php }  ?>
			 
				
                    	<?php if($multilocation == 1){ ?>
						<?php 
							$contactSlugUrl = $this->query_model->getbySpecific('tblmeta', 'id', 38);
							$contactSlugUrl = !empty($contactSlugUrl) ? base_url().$contactSlugUrl[0]->slug : 'javascript:void(0)';
							
						?>
						<!-- <a href="<?php echo $contactSlugUrl; ?>"><?php $this->query_model->getStrReplace($settings->top_bar_text); ?></a> -->
						<span class="multi_location_text"><?php $this->query_model->getStrReplace($settings->top_bar_text); ?></span>
					<?php } else{  ?>
						<span  class="wave-d-none">phone</span><i class="fa fa-phone"  role="none"></i>
						<span class="consult"><?php $this->query_model->getStrReplace($settings->phone_number_text); ?></span> 
						<span class="phone-top"><?php echo !empty($mainLocation)  ? $mainLocation[0]->phone : 0; ?></span>
					<?php } ?>

					<?php if($virtual_training[0]->hide_virtual_classes_button == 0 && (!empty($virtual_training_rows) || !empty($virtual_classes_button_url))){ ?>
					<span class="virtual-training-button"><a href="<?php echo $virtual_classes_button_url; ?>">Virtual Classes</a></span>
					<?php } ?>
					
                  </h2>
				  </div>
			<?php if($is_multi_language_allow == 1){ ?>
				<div class="col-md-2 custom_google_lng_box">
					<div class="custom_google_lng"><a href="javascript:void(0)">Select Language</a></div>
					
					<div id="google_translate_element"></div>
			   </div>
			<?php } ?>
               </div>
            </div>
         </div>
      </header>
	
	<?php if($virtual_training[0]->hide_virtual_classes_button == 0 && (!empty($virtual_training_rows) || !empty($virtual_classes_button_url))){ ?>	
		 <header class="virtual-training-row">
		<div class="container-fluid">
				<div class="row">
				   <div class="col-md-8 col-sm-12 col-lg-8">
					  <h2 class="title-h"><a href="<?php echo $virtual_classes_button_url; ?>">Virtual Classes Available!</a></h2>
				   </div>
				</div>
			 </div>
		  </header> 
	<?php } ?>
			
<?php include_once('main_nav.php'); ?>


<!------------------------------------new_layout_v1 -------------------------------------------------------->

<?php }elseif($front_layout_type == "new_layout_v1"){ ?>
	<?php 
		$is_website_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile'); 
		if($is_website_mobile_and_tablet == 1){
	?>
	<div class="mobile_top_bar">
		<h3 class="mobile-site-title"><?php echo $this->query_model->get_site_title($settings->title); ?></h3>
	</div>
	<?php } ?>
	
	<nav class="top-navbar">
      <div class="navbar-text">
       
		<h1 class="title-h" role="main" aria-label="Website name"> <a href="<?php echo base_url(); ?>" class=" hidden-xs"><?php echo $this->query_model->get_site_title($settings->title); ?></a>
		<span class="title-sub "><?php $this->query_model->getStrReplace($settings->h1_tag); ?>
		</span>
	  </h1>
      </div>
	  <?php 
			$this->db->select(array('allow_multilanguage','multilanguages'));
			$multi_langages_setting = $this->query_model->getByTable('tblsite');
			$is_multi_language_allow = ($multi_langages_setting[0]->allow_multilanguage == 1 && !empty($multi_langages_setting[0]->multilanguages)) ? 1 : 0;
		?>
	  <?php 
		$icon_sections_col_class = 12;
		
		
		if($virtual_training[0]->hide_virtual_classes_button == 0 && (!empty($virtual_training_rows) || !empty($virtual_classes_button_url))){
			$icon_sections_col_class = $icon_sections_col_class - 4;
		}
		
		if($is_multi_language_allow == 1){
			$icon_sections_col_class = $icon_sections_col_class - 2;
		}
		
		if($virtual_training[0]->hide_virtual_classes_button == 1 && $is_multi_language_allow == 0){
			$icon_sections_col_class = 11;
		}
		
	  ?>
	 <div class="row top-header-right">
	  <div class="col <?php //echo $icon_sections_col_class; ?> icon_sections <?php echo ($icon_sections_col_class == 12) ? 'extra_space' : ''; ?>">
      <div class="nav-links top-nav-links" style="display:  ruby;">
		
		
	
	<?php if($settings->ss_login_btn_position == "header"){ ?>
	 <?php if($studentSection->field_value == 1){ ?>
		<?php if($this->session->userdata('student_session_login') == 1){ ?>
					<a  href="<?php echo base_url().'students' ?>" class="top-link"> 
					<i class="fa fa-user"></i><span class="mobile_hide"><?php echo $settings->ss_login_text; ?></span></a>
			<?php } else { ?>
				<?php if($settings->st_sec_external_link == 1){ ?>
					<a href="<?php echo $settings->st_sec_button_url; ?>"  class="student_section_login_btn top-link"> <i class="fa fa-user"></i> <span class="mobile_hide"><?php echo $settings->st_sec_button_text; ?></span></a> 
				<?php } else{ ?>

		<?php if($settings->login_check_fields == 0){
			$student_session_login = array('student_session_login' => 1);
			$this->session->set_userdata($student_session_login);

		 ?>
		<a href="<?php echo base_url().'students' ?>" class="top-link"> <i class="fa fa-user"></i> <span class="mobile_hide"><?php echo $settings->ss_login_text; ?></span></a>
		<?php }else{ ?>
				<?php if($password_setting[0]->password_protection_type == "single"){ ?>
					
					<a href="<?php echo base_url().'students/onlinedojo' ?>" class="top-link"> <i class="fa fa-user"></i> <span class="mobile_hide"><?php echo $settings->ss_login_text; ?></span></a>
				<?php } elseif($password_setting[0]->password_protection_type == "multiple"){ ?>
					<a href="<?php echo base_url().'students/onlinedojo' ?>" class="top-link"> <i class="fa fa-user"></i> <span class="mobile_hide"><?php echo $settings->ss_login_text; ?></span></a>
				<?php } ?>
				<?php }} ?>
			<?php } ?>
	<?php }  ?>
	<?php }  ?>
	
	
	<?php if($multilocation == 1){ ?>
		<?php 
			$contactSlugUrl = $this->query_model->getbySpecific('tblmeta', 'id', 38);
			$contactSlugUrl = !empty($contactSlugUrl) ? base_url().$contactSlugUrl[0]->slug : 'javascript:void(0)';
			
		?>
		<!-- <a href="<?php echo $contactSlugUrl; ?>"><?php $this->query_model->getStrReplace($settings->top_bar_text); ?></a> -->
		<a href="javascript:void(0)" class="top-link"><!--<i class="fa fa-map-marker" aria-hidden="true"></i>--> <span class="mobile_hide"><?php $this->query_model->getStrReplace($settings->top_bar_text); ?></span></a>
	<?php } else{  ?>
		<a class="telephone_number top-link" href="tel:<?php echo !empty($mainLocation)  ? $mainLocation[0]->phone : 'javascript:void(0)'; ?>">
			<i class="fa-phone fas text-primary"></i> <span class="consult mobile_hide"> <?php  $this->query_model->getStrReplace($settings->phone_number_text); ?></span> 
			<span class="phone-top mobile_hide"><?php echo !empty($mainLocation)  ? $mainLocation[0]->phone : 0; ?></span>
		</a>
	<?php } ?>

	
		
		<?php 
			$payment_gateway_is_active = $this->custom_functions_model->checkAnyPaymentGatewayIsActive();
			$shopping_cart_is_active = $this->custom_functions_model->shopping_cart_is_active();
			if($payment_gateway_is_active == 1 && $shopping_cart_is_active == 1){
		?>			
		<a href="<?php echo base_url().'cart'; ?>" class="top_cart_icon top-link">
			<?php 
				$cart_items = $this->session->userdata('cart'); 
				$total_cart_items = !empty($cart_items) ? count($cart_items) : 0;
			?>
			<i class="fa fa-shopping-cart" aria-hidden="true"></i><div class="badge badge-circle badge-primary position-absolute absolute-top-right cart_count_icon blink_me" style="display:<?php echo ($total_cart_items > 0) ?'inline-flex' : 'none'; ?>"><?php echo $total_cart_items; ?></div>
		</a>
	<?php } ?>
	
	<?php if($virtual_training[0]->hide_virtual_classes_button == 0 && (!empty($virtual_training_rows) || !empty($virtual_classes_button_url))){ ?>
			<div class="col  text-right header-virtual-class-section <?php echo ($is_multi_language_allow == 1) ? 'multi_lang_exists' : ''; ?>"><a href="<?php echo $virtual_classes_button_url; ?>" style="color:#fff"><span class="virtual-training-button">Virtual Classes</span></a></div>
		<?php } ?>
		<?php if($is_multi_language_allow == 1){ ?>
				<div class="col header-multi-lang-section">
					<div class="custom_google_lng_box">
						<div class="custom_google_lng" style="display:none"><a href="javascript:void(0)">Select Language</a></div>
						
						<div id="google_translate_element"></div>
				   </div>
			   </div>
			<?php } ?>
	</div>
	</div>
		
		</div>
           
      
    </nav>
	
	<?php include_once('header_new_layouts/'.$front_layout_type.'/main_nav.php'); ?>
	
<?php } ?>