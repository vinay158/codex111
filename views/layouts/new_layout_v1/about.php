<?php $this->load->view('includes/header'); ?>
<?php  $this->load->view('includes/header/masthead'); ?>
<?php $phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); 

	  $getPhoneNumberClass = $this->query_model->getPhoneNumberClass(); 
	  
	   $multiSchoolOrLocation = $this->query_model->checkMultiSchoolOrLocationIsOn();
	   
	   
	 
 /*** getting gdpr text **/
$gdprCompliantText = $this->query_model->getGdprCompliantText();
 $gdpr_compliant_txt1 = (isset($gdprCompliantText['gdpr_compliant_txt1'])) ? $gdprCompliantText['gdpr_compliant_txt1'] : '';
 $gdpr_compliant_txt2 = (isset($gdprCompliantText['gdpr_compliant_txt2'])) ? $gdprCompliantText['gdpr_compliant_txt2'] : '';
 $gdpr_compliant_submit_btn_text = (isset($gdprCompliantText['gdpr_compliant_submit_btn_text'])) ? $gdprCompliantText['gdpr_compliant_submit_btn_text'] : '';
?>
<?php 

$_URL = array();

$query = $this->db->get( 'tblmeta' );

$result = $query->result();

foreach( $result as $row )

{

	if(!empty($row->slug) && !empty($row->page)) {

		$_URL[trim($row->slug)] = trim($row->page);

	}

}



$_SLUG = array('ourschool', 'ourfacility', 'ourstaff' , 'ourphilosophy', 'schoolrules', 'schoolrules', 'faq', 'events', 'news', 'videogallery','photogallery', 'ourprograms' , 'starttrial' , 'testimonials' , 'signin');


foreach($_SLUG as $needle) {

	$slug = array_search($needle, $_URL);

	if($slug == false) { $$needle = $needle; } 

	else { $$needle = $slug; } 

}

?>

<style type="text/css">.fancybox-custom .fancybox-skin {box-shadow: 0 0 50px #222;}</style>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

<script>
	$(window).load(function(){
			
			$('#loader').show();
			$.ajax({
			
					url: '<?=base_url();?>about/get_social_news_data/<?php echo $location_id; ?>',
					
					type: 'post',
					
					data: {type: 'social_news'},

					
					dataType: 'html',
					
					success: function(result) {
						$('#loader').hide();
						$('.socialNewsData').html(result);
						
						/*var $divs = $(".social_items");
						var numericallyOrderedDivs = $divs.sort(function (a, b) {
							return $(a).find("h2").text() < $(b).find("h2").text();
						});
						$("#social-news ul").html(numericallyOrderedDivs);*/
						
						$('#all_elements .social_items').sort(sortDescending).appendTo('#all_elements');
						
						function sortDescending(a, b) {
							var date1 = $(b).find("h2").text();
							var date2 = $(a).find("h2").text();
							 return (date1 < date2) ? -1 : (date1 > date2) ? 1 : 0;
						};
						
					}
				  
			});
	});
</script>

<style>
	.hidePosts{ display:none !important;}
</style>
<link rel="stylesheet" type="text/css" href="lightbox/jquery.fancybox.css?v=2.1.5" media="screen" />
	<script type="text/javascript" src="lightbox/lib/jquery-1.10.1.min.js"></script>
	<!-- Add fancyBox main JS and CSS files -->
	<script type="text/javascript" src="lightbox/jquery.fancybox.js?v=2.1.5"></script>

	<script type="text/javascript">
		$(document).ready(function() {
			/*
			 *  Simple image gallery. Uses default settings
			 */

			$('.fancybox').fancybox();

			/*
			 *  Different effects
			 */

			

			$('.fancybox').fancybox({
			  padding: 0,
			  helpers: {
				overlay: {
				  locked: false
				}
			  }
			});
		});
	</script>


      <section class="section custom-swipe-box" id="about-top" style="background-image:url('<?php echo !empty($aboutHeader) ? 'upload/about_header/'.$aboutHeader[0]->left_photo : ''; ?>')  !important;">
         <span class="overlay" style="<?php echo !empty($aboutHeader) ? 'background:'.$aboutHeader[0]->background_color : ''; ?>"></span>
         <div class="container">
            <div class="row">
               <div class="col-md-12 col-sm-12 text-center">
                  <?php 
					if($site_settings[0]->override_logo == 1){
						if(!empty($aboutHeader) && $aboutHeader[0]->override_logo != 1){
							
						$about_header_logo = $this->query_model->getbySpecific('tbloverride_logos','s_no', $aboutHeader[0]->override_logo);
							if(!empty($about_header_logo)){
							
					?>
					<img src="<?php echo base_url().'upload/override_logos/'.$about_header_logo[0]->logos; ?>" class="about-logo 1" alt="<?php $this->query_model->getStrReplace($about_header_logo[0]->logo_alt); ?>"> 
					<?php 
							} else { ?>
					<img src="<?php echo $site_settings[0]->sitelogo ?>" class="about-logo 2" alt="<?php $this->query_model->getStrReplace($site_settings[0]->logo_alt); ?>">		
					 <?php }
							
						} else{
							
					?>
					<img src="<?php echo $site_settings[0]->sitelogo ?>" class="about-logo 3" alt="<?php $this->query_model->getStrReplace($site_settings[0]->logo_alt); ?>">
					<?php } } else{ ?>
						<img src="<?php echo $site_settings[0]->sitelogo ?>" class="about-logo 4" alt="<?php $this->query_model->getStrReplace($site_settings[0]->logo_alt); ?>">
					<?php } ?>
					<div class="clearboth"></div>
                  <?php if(!empty($aboutHeader)){ $this->query_model->getStrReplace($this->custom_functions_model->lower_case_text($aboutHeader[0]->title)); }?>
                  <div class="clearboth"></div>
				   <?php if(!empty($mainLocation)){ ?>
				   <div class="clearboth"></div>
                  <h3><?= $mainLocation[0]->phone?></h3>          
					<div class="clearboth"></div>				  
				  <span class="address"><?php if($mainLocation[0]->address != ''){ echo $mainLocation[0]->address.','; } ?>
				<?php if($mainLocation[0]->suite != ''){ echo $mainLocation[0]->suite.','; } ?>
				<?php if($mainLocation[0]->city != ''){ echo $mainLocation[0]->city.','; } ?>
				<?php if($mainLocation[0]->state != ''){ echo $mainLocation[0]->state.' '; } ?>
				<?php if($mainLocation[0]->zip != ''){ echo $mainLocation[0]->zip; } ?></span>
				  <?php } ?>
               </div>
            </div>
         </div>
      </section>
      <header id="stick-nav">
         <div class="container">
            <div class="row">
               <div class="sub-navigation hidden-xs">
			   <?php front_menu(0, 8, '', ''); ?>
               </div>
            </div>
         </div>
      </header>
	  
	<?php /* ?>  
	  <div class="bg-gray center-content container pt-2 optin-form-section mobile-hidden about_trial_top_form"  id="about-trial-form">
			  <div class="request-form-container">
				<div class="request-form-header-container">
				  <h1>
					 <?php 
						if(!empty($aboutEmailOption) && !empty($aboutEmailOption[0]->opt1_text)) {
							$this->query_model->getDescReplace($aboutEmailOption[0]->opt1_text); 
						  }else{
							echo $this->query_model->getStaticTextTranslation('enter_email_view_current_web_specials');  
						  }  
					?>
				  </h1>
				</div>
				<div class="homepage-form-container">
					<?php 
						$emailOnlyForm1 = 1;
						if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_full_form_1 == 1){
							$emailOnlyForm1 = 0;
						}
					  ?>
						
					  <?php if($emailOnlyForm1 == 1){ ?>
						
					  
					 <script>
								   
						$(document).ready(function(){
							
							
						$('.contactFormSubmit_6').click(function(){
						
									var err = 0
									
									
									
									//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
									var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
									var email=$('#form_email_6').val();
									if(email.length == 0 || emailfilter.test($("#form_email_6").val()) == false){
										var err = 1;
										$('#form_email_6').after('<div class="reds email_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
									}else{
					
										var email_resp = checkEmailAddressIsValid(email); 
										if(email_resp == 1){
											var err = 1;
											$('#form_email_6').after('<div class="reds email_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
										}
									}
									
									<?php if($multiSchoolOrLocation == 1 ){ ?>
									var school=$('#school_6').val();
									if(school == '' || school == null){
										var err = 1;
										$('#school_6').after('<div class="reds school_name_error6"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
									}
									<?php } ?>
									
									

									if(err == 0){
										$("#form_6").attr('action','<?=base_url()?>starttrial/saveLeadsByEmails');
										return true;
									} else{
										$("#form_6").attr('action','#');
										return false;
									}
							
							});
							
							
							$('#form_email_6').keyup(function(){
									//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
									var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
									var email=$('#form_email_6').val();
									if($(this).val().length == 0 || emailfilter.test($("#form_email_6").val()) == false){
										$('#form_email_6').after('<div class="reds email_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
									} else{
											var email_resp = checkEmailAddressIsValid(email); 
											
											if(email_resp == 1){
												$('#form_email_6').after('<div class="reds email_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
											}else{
												$('.email_error6').hide();
											}
											
										}
							});
							
							<?php if($multiSchoolOrLocation == 1 ){ ?>
								$('#school_6').change(function(){
										if($(this).val() != ''){
											$('.school_name_error6').hide();
										} else{
											$('.school_name_error6').show();
											$('#school_6').after('<div class="reds school_name_error6"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
											
										}
								});
								<?php } ?>
								
							
							
						});

					</script>
					
					<form action="#"  method="post" class="get_started_form mini_form small_mini_form custom-program-form custom-mini-form" id="form_6">
					
							<?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
								<!--  <div class="search-box <?php if($multiSchoolOrLocation == 1 && $multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ echo " multi-search-box"; } ?>">-->
								
							<div class="request-form">
								  
								   <?php if($this->query_model->showProgramsListOnFroms() == 1){
									$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
											if(!empty($programsArr)){
										?>
											<!--<select class="form-control" name="program_id" id="">
												 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
												 <?php foreach($programsArr as $program): ?>
												 <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
												 <?php endforeach;?>   
											  </select>-->
									 
									 <?php } }  ?>
									 
									 
								   <?php if($multiSchoolOrLocation == 1){ ?>
									<?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
									<div class="form-group position_relative">
									<label for="school_6"  class="wave-d-none">School</label>
									<select class=" form-control" name="school_interest" id="school_6">
									   <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
											<?php foreach($form_allLocations as $location): ?>
												<option  value="<?=$location->id;?>" <?php if($mainLocation[0]->id == $location->id){ echo 'selected=selected'; }?>><?=$location->name;?> </option>
											<?php endforeach;?>   
									  </select>
									</div>
									
									 <?php } ?>
								  <?php } ?>
									

								<div class="form-group position_relative">
									<label for="form_email_6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
									 <input type="text" class="form-control <?php echo ($this->query_model->get_gdpr_compliant() == 0) ? 'email_with_button' : ''; ?>" id="form_email_6" name="form_email_2" placeholder="<?php echo $this->query_model->getStaticTextTranslation('enter_your_email_address'); ?>">
								</div>	

								 <?php if($this->query_model->get_gdpr_compliant() == 1){?>
										<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
											<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
											<label for="gdpr_compliant_6"  class="wave-d-none">gdpr compliant</label>
										    <input type="checkbox" class="form-control"  id="gdpr_compliant_6"  name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
									   </div>
									 <?php } ?>
								
								
									<label for="last_name_6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
									 <input type="text"  name="last_name" class="optinlastname" id="last_name_6" placeholder="Last Name" value="">
									 
									 <label for="fax_6"  class="wave-d-none">fax</label>
									 <input type="text" id="fax_6" name="fax" class="optinfax"   placeholder="Fax Number" value="">

									 <?php if(!empty($twilioApi)){?>
									   <div class=" twilio_checkbox email_optin_twilio_checkbox" >
										  <input type="checkbox" class="form-control" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
									   </div>
									   <?php } ?>
									
									<label for="comment_6"  class="wave-d-none">comment</label>
									<input type="text" id="comment_6" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
									<label for="optincheck_6"  class="wave-d-none">contact me by phone</label>
									<input type="checkbox" class="optincheck" id="optincheck_6" name="contact_me_by_phone" value="1">
									 
									   
									 <input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
									 
									  <?php if($multiSchoolOrLocation == 0){ ?>
									 <input type="hidden" name="school_interest" value="<?php echo !empty($page_location_id) ? $page_location_id : ''; ?>" />
									  <?php } ?>
									  
									 <input type="hidden" name="miniform" value="true" />
								
								<label for="website_6"  class="wave-d-none">website</label>
								<input type="text" id="website_6" name="website" class="optinwebsite"  placeholder="Website" value="">
								
								 <label for="ywedobjeo_6"  class="wave-d-none">ywedobjeo</label>
								<input type="text"  class="ywedobjeo" id="ywedobjeo_6" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
									 <button class="bg-primary submit-button text-white contactFormSubmit_6" name="submitEmail" value="submitEmail" type="submit" ><?php echo $gdpr_compliant_submit_btn_text; ?>
									  <i class="button-icon-right fa-angle-right fas"></i>
									 </button> 
								</div>
								 <!-- </div>-->
							  </form>
					  <?php } else { ?>
					    <script>
		$(document).ready(function(){
				
		$('.contactFormSubmit').click(function(){
		
					var err = 0
					var name=$('#first_name').val();
					//alert(name); return false;
					if(name.length == 0){
						var err = 1;
						$('#first_name').after('<div class="reds name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
					}else{
						if(! /\s/g.test(name)){
							var err = 1;
							$('#first_name').after('<div class="reds name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						}
					}
					
					
										
					var telephoneId = 'telephone';
					var phoneError = 'phone_error';
					var telephone=$('#'+telephoneId).val();
					<?php 
						if($site_settings[0]->international_phone_fields != 1){
							if($site_settings[0]->phone_required == 1){ ?>
						if(telephone.length <= <?php echo $phoneNumberMaxLength - 1; ?> || telephone.length == 0){
							var err = 1;
							$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
							
						} 
						<?php //}
						}else{ ?>
						
							if(telephone.length <= <?php echo $phoneNumberMaxLength - 1; ?> && telephone.length > 0){
									$('#'+telephoneId).after('<div class="reds '+phoneError+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
									var err = 1;
								}else{
									//var err = 0;
									$('.'+phoneError).hide();
								}
					<?php 	} 
						}else{
							if($site_settings[0]->phone_required == 1){
					?>
					
					
						var filter = /^[- +()]*[0-9][- +()0-9]*$/;
						if (filter.test(telephone)) {
							$('.'+phoneError).hide();
						}
						else {
							$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
							var err = 1;
						}	
					<?php }else{ ?>
							if(telephone.length == 0){
								$('.'+phoneError).hide();
							}else{
								var filter = /^[- +()]*[0-9][- +()0-9]*$/;
								if (filter.test(telephone)) {
									$('.'+phoneError).hide();
								}
								else {
									$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
									var err = 1;
								}	
							}	
					<?php		}	?> 
					
					<?php }?>
						
						
					
					//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#form_email').val();
					if(email.length == 0 || emailfilter.test($("#form_email").val()) == false){
						var err = 1;
						$('#form_email').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					}else{
	
						var email_resp = checkEmailAddressIsValid(email); 
						if(email_resp == 1){
							var err = 1;
							$('#form_email').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}
					}
					
					
					<?php if($multiLocation[0]->field_value == 1 ){ ?>
					var school=$('#school').val();
					if(school == '' || school == null){
						var err = 1;
						$('#school').after('<div class="reds school_name_error"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
					}
					<?php } ?>
					
					
					
					
					
					//alert(err); return false;
					if(err == 0){
						return true;
					} else{
						return false;
					}
			
			});
			
			
			$('#first_name').keyup(function(){
					if($(this).val().length > 0){
						$('.name_error').hide();
					} else{
						$('#first_name').after('<div class="reds name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						
					}
			});
			
			$('#last_name').keyup(function(){
					if($(this).val().length > 0){
						$('.last_name_error').hide();
					} else{
						$('#last_name').after('<div class="reds last_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
						
					}
			});
			
			$('#telephone').keyup(function(){
					
					
					$('.phone_error').hide();
			});
			
			
			$('#form_email').keyup(function(){
					//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#form_email').val();
					if($(this).val().length == 0 || emailfilter.test($("#form_email").val()) == false){
						
						$('#form_email').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					} else{
						var email_resp = checkEmailAddressIsValid(email); 
						//alert(email_resp); 
						if(email_resp == 1){
							$('#form_email').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}else{
							$('.email_error').hide();
						}
						
					}
			});
			
			<?php if($multiLocation[0]->field_value == 1 ){ ?>
			$('#school').change(function(){
					if($(this).val() != ''){
						$('.school_name_error').hide();
					} else{
						$('.school_name_error').show();
						$('#school').after('<div class="reds school_name_error"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
						
					}
			});
			<?php } ?>
			
			
			
		});

	</script>
    
        <form action="<?=base_url().$trial_offer_slug->slug?>"  method="post" class="get_started_form mini_form" >
		  <?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
		  <div class="request-form">
            <div class="form-group position_relative  " >
					<label for="first_name" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
				  <input type="text" id="first_name" name="name" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>" onfocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" >
				
			  </div>
          
            <div class="form-group position_relative  " >
				<label for="form_email" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
				  <input type="email" name="form_email_2" id="form_email" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>" onfocus="this.placeholder = ''" onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('email'); ?>'"  >
			</div>
			
            <div class="form-group position_relative  " >
				<label for="telephone" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
				<input type="text" name="phone" id="telephone" class="contact-form-line <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>" onfocus="this.placeholder = ''" error_class="phone_error" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>"   >
				
			</div>
			
            <?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
		    <div class="form-group position_relative  " >
				<label for="school"  class="wave-d-none">School</label>
				  <select class="locationBox contact-form-line form_location_dropdown" name="school_interest" id="school" number="3">
				   <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
						<?php foreach($form_allLocations as $location): ?>
							<option  value="<?=$location->id;?>" <?php if($mainLocation[0]->id == $location->id){ echo 'selected=selected'; }?>><?=$location->name;?> </option>
						<?php endforeach;?>   
				  </select>
			</div>
			 <?php } ?>
			 
			   
			<?php if($this->query_model->showProgramsListOnFroms() == 1){
					
					$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
						if(!empty($programsArr)){
				?>
				<div class="form-group position_relative  " >
					<label for="program_id"  class="wave-d-none">Program</label>
					<select class="contact-form-line  form_program_dropdown program_dropdown_3" name="program_id" id="program_id">
						 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
						 <?php foreach($programsArr as $program): ?>
						 <option  value="<?=$program->id;?>" ><?= $this->custom_functions_model->get_program_age($program->id);?> </option>
						 <?php endforeach;?>   
					  </select>
				</div>
				<?php } } ?>
			</div>
			
		<div class="buttons request-form">   	
			 <?php if(!empty($twilioApi)){?>
			   <div class="inline_mid_form twilio_checkbox" >
                  <input type="checkbox" class="" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
               </div>
			   <?php } ?>
			   
			   
				

				<label for="fax"  class="wave-d-none">fax</label>
				<input type="text" id="fax" name="fax" class="optinfax"   placeholder="Fax Number" value="">

				<label for="comment"  class="wave-d-none">comment</label>
				<input type="text" id="comment" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">

				<label for="optincheck"  class="wave-d-none">contact_me_by_phone</label>
				<input type="checkbox" class="optincheck" id="optincheck" name="contact_me_by_phone" value="1">

			<?php if($this->query_model->get_gdpr_compliant() == 1){?>
					<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
						<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
						<label for="gdpr_compliant"  class="wave-d-none">gdpr_compliant</label>
					  <input type="checkbox" class="form-control"  id="gdpr_compliant" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
				   </div>
				 <?php } ?>
				 
				<input type="hidden" name="miniform" value="true" />
				<label for="website"  class="wave-d-none">website</label>
				<input type="text" id="website" name="website" class="optinwebsite"  placeholder="Website" value="">

				<label for="ywedobjeo"  class="wave-d-none">ywedobjeo</label>
				<input type="text"  class="ywedobjeo" id="ywedobjeo" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
				<input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
			   
			   <label for="last_name" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
				<input type="text" name="last_name" id="last_name" class="optinlastname" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>"  onfocus="this.placeholder = ''" onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>"  >
			   <button  name="submitEmail" value="submitEmail" type="submit"  class="bg-primary submit-button text-white contactFormSubmit  submit ">
				  <?php echo $this->query_model->getStaticTextTranslation('submit'); ?>
				  <i class="button-icon-right fa-angle-right fas"></i>
				</button>
		
				<!--<div class="<?php if($multiLocation[0]->field_value == 0){ echo 'inline_mid_form singleLocationFormButton'; }?> started-btn" >
					
					<input class="mini_formSubmit contactFormSubmit  submit <?php if($multiLocation[0]->field_value == 0){ echo 'getStartedMargin'; } else { echo 'getStartedMarginAuto'; } ?>" type="submit" class="" value="<?php echo $this->query_model->getStaticTextTranslation('submit'); ?>" />
				</div>--->
            </div>
          </form>
		  
		  <?php } ?>
		  
		  
				</div>
			</div>
		</div>
		<?php */ ?>
	
     
      <div class="clearfix"></div>
	  
	  <?php if(!empty($aboutUs)){ ?>
    <div id="about-us" class="container welcome_text custom-swipe-box custom-owner-section">
      <div class="owner-section">
	  <?php $bg_overlay_color =  !empty($aboutUs[0]->background_color_layout_v1) ? $aboutUs[0]->background_color_layout_v1 : '#ffffff40'; ?>
        <div class="owner-image" style="background:linear-gradient(0deg, <?php echo $bg_overlay_color; ?>, <?php echo $bg_overlay_color; ?>), url(<?php echo 'upload/about_us/'.$aboutUs[0]->background_image_layout_v1; ?>);">
          
		   <?php if(!empty($aboutUs[0]->photo)){ ?>
			 <img class="reveal-image" data-src="<?php echo base_url().'upload/about_us/'.$aboutUs[0]->photo;?>" src="<?php echo base_url().'upload/about_us/'.$aboutUs[0]->photo;?>" id="reveal-image" class="lazyload" alt="<?php $this->query_model->getDescReplace($aboutUs[0]->photo_alt_text) ?>" style="top:<?php echo !empty($aboutUs[0]->img_top_spacing) ? $aboutUs[0]->img_top_spacing : 0; ?>px;">
			 <?php }  ?>
          <div class="slideReveal-overlay"></div>
        </div>
        <div class="owner-text-section" >
          <div class="owner-text">
            <div class="owner-header">
              <h2 ><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($aboutUs[0]->title)); ?></h2>
            </div>
            <div class="owner-subheader">
				<div><h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($aboutUs[0]->sub_title)); ?></h2></div>
              <div>
               <?= $this->query_model->getDescReplace($aboutUs[0]->description); ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
	 <?php } ?>
	 
	 <?php if(isset($aboutHeader[0]->mission_statement) && $aboutHeader[0]->mission_statement == 1){ ?>
		<section class="about_mission_statement custom-swipe-box" id="about-mission-statement">
			<div class="mission-statement-box">
				<?php echo $this->query_model->getDescReplace($aboutHeader[0]->mission_statement_description) ?>
			</div>
			
		</section>
		<div class="about-section-separator">
			  <svg class="" xmlns="http://www.w3.org/2000/svg" version="1.1" width="100%" viewBox="0 0 1024 178" preserveAspectRatio="none" fill="rgba(252,79,109,1)">
				<path class="layer_0" d="M1024 177.193L507.699 43.254 0 177.193V.041h1024v177.152z"></path>
				<path class="layer_1" d="M1024 138.076L507.699 43.152 0 138.076V-.266h1024v138.342z"></path>
				<path class="layer_2" d="M1024 67.728L507.699 43.152 0 67.728V-.266h1024v67.994z"></path>
				<path class="layer_3" d="M1024 3.625L507.699 43.152 0 3.625V-.266h1024v3.891z"></path>
			  </svg>
			</div>
	 <?php } ?>
	 
	  <?php /*if(!empty($aboutUs)){ ?>
	  <section class="ads feature-program clearfix school-owner-about custom-swipe-box" id="about-us">
         <div class="container" id="">
            <div class="row">
			<?php 
				if(empty($aboutUs[0]->photo)){
					$colClass = 'col-md-12 col-sm-12 text-center';
				}else{
					$colClass = 'col-md-8 ';
				}
			?>
			<?php  if(!empty($aboutUs[0]->photo)){ ?>
               <div class="col-md-4 box">
                  <div class="relative">
                     <img src="<?php echo base_url().'upload/about_us/'.$aboutUs[0]->photo;?>" class="reveal-image img-responsive school-owner-a" style="left:40px; top:<?php echo !empty($aboutUs[0]->img_top_spacing) ? $aboutUs[0]->img_top_spacing : 0; ?>px;" alt="<?php $this->query_model->getDescReplace($aboutUs[0]->photo_alt_text) ?>">
					 <div class="slideReveal-overlay"></div>
                  </div>
               </div>
			<?php } ?>
               <div class="<?php echo $colClass; ?> owner-info box">
                  <h3><?= $this->query_model->getDescReplace($aboutUs[0]->title); ?></h3>
                  <h2><?= $this->query_model->getDescReplace(strtolower($aboutUs[0]->sub_title)); ?></h2>
                  <p><?= $this->query_model->getDescReplace($aboutUs[0]->description); ?></p>
                  
               </div>
            </div>
         </div>
      </section>
	  <?php }*/ ?>
	  
	
		<?php 
			if(!empty($aboutusRows)){
				echo '<div id="toggle-block" class="about-block-rows">';
				$a = 1;
					foreach($aboutusRows as $aboutus_row){
						if($aboutus_row->photo_side == "right"){
		?>
			<div  class="container share-section about-page-blocks custom-owner-section">
				  <div class="owner-section">
				  <?php $bg_overlay_color =  !empty($aboutus_row->background_color) ? $aboutus_row->background_color : '#fff'; ?>
					<div class="owner-image">
					  
					   <?php if(!empty($aboutus_row->photo)){ ?>
						 <img data-src="upload/about_us/<?= $aboutus_row->photo ?>" id="reveal-image<?php echo ($a == 1) ? '' : $a; ?>" class="lazyload reveal-image" alt="<?= $this->query_model->getStrReplace($aboutus_row->title); ?>" >
						 <?php }  ?>
					  <div class="slideReveal-overlay"></div>
					</div>
					<div class="owner-text-section" >
					  <div class="owner-text">
						<div class="owner-header">
						  <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($aboutus_row->title)); ?></h2>
						</div>
						<div class="owner-subheader">
						  <div >
							<?= $this->query_model->getDescReplace($aboutus_row->description); ?>
						  </div>
						  <?php if(!empty($aboutus_row->button_text) && !empty($aboutus_row->button_url)){ ?>
						  <a href="<?php echo $aboutus_row->button_url; ?>" class="learn-more"><?php echo $aboutus_row->button_text; ?></a>
						<?php } ?>
						</div>
					  </div>
					</div>
				  </div>
				</div>
		<?php }else{ ?>
				<div class="container share-section about-page-blocks custom-owner-section">
				  <div class="owner-section">
				  <?php $bg_overlay_color =  !empty($aboutus_row->background_color) ? $aboutus_row->background_color : '#fff'; ?>
					
					<div class="owner-text-section" >
					  <div class="owner-text">
						<div class="owner-header">
						  <h2 ><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($aboutus_row->title)); ?></h2>
						</div>
						<div class="owner-subheader">
						  <div>
							<?= $this->query_model->getDescReplace($aboutus_row->description); ?>
						  </div>
						  <?php if(!empty($aboutus_row->button_text) && !empty($aboutus_row->button_url)){ ?>
						  <a href="<?php echo $aboutus_row->button_url; ?>" class="learn-more"><?php echo $aboutus_row->button_text; ?></a>
						<?php } ?>
						</div>
					  </div>
					</div>
					
					<div class="owner-image">
					  
					   <?php if(!empty($aboutus_row->photo)){ ?>
						 <img data-src="upload/about_us/<?= $aboutus_row->photo ?>" id="reveal-image<?php echo ($a == 1) ? '' : $a; ?>" class="lazyload reveal-image" alt="<?= $this->query_model->getStrReplace($aboutus_row->title); ?>" >
						 <?php }  ?>
					  <div class="slideReveal-overlay"></div>
					</div>
					
				  </div>
				</div>	
		<?php 
					} 
					$a++; 
				}
				echo '</div>';
			}
		?>

		
	 
	  
	  
      <div class="clearfix"></div>
      <!-- feature section -->
	  <?php 
	 
		$videoSection = (!empty($aboutContent) && $aboutContent[0]->video_section == 1) ? 1 : 0 ;
	  ?>
	  <?php if($videoSection == 1){ ?>
      <section class="section" id="facility">

         <div class="container">
            <div class="row">
               <div class="col-md-8 col-md-push-2">
			
			   
					<?php if(!empty($aboutContent) && $aboutContent[0]->image_video == 'video'){  ?>
						 <?php if($aboutContent[0]->video_type == 'youtube_video'){ ?>
								<?php if(!empty($aboutContent[0]->youtube_video)){ ?>
					 <div class="video-inner">
                     <iframe  height="390" src="<?php echo $this->query_model->changeVideoPathHttp($aboutContent[0]->youtube_video); ?>?rel=0&amp;controls=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen ></iframe>
                     <span class="video-overlay">
                        <div class=""></div>
                     </span>
                  </div>
				  <?php } } else{ ?>
				  <?php if(!empty($aboutContent[0]->vimeo_video)){ ?>
				   <div class="video-inner">
                     <iframe  height="390" src="<?php echo $this->query_model->changeVideoPathHttp($aboutContent[0]->vimeo_video); ?>?rel=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen ></iframe>
                     <span class="video-overlay">
                        <div class=""></div>
                     </span>
                  </div>
				  <?php } } ?> 
					 <?php } else { ?>
							<?php if(!empty($aboutContent) && !empty($aboutContent[0]->photo)){ ?>
							<img class="img-responsive center-block" src="<?php echo base_url().'upload/about_us/'.$aboutContent[0]->photo; ?>"  alt="<?= $this->query_model->getDescReplace($aboutContent[0]->image_alt); ?>" />
							<?php } ?>
					 
					 <?php } ?>
	 
	  
				<?php if(!empty($aboutContent)){ ?>
                  <div class="video-block text-center">
                     <h2><?= $this->query_model->getStrReplace($aboutContent[0]->title); ?></h2>
                     <p><?= $this->query_model->getDescReplace($aboutContent[0]->sub_title); ?></p>
                  </div>
				  <?php } ?>
				  
               </div>
            </div>
         </div>
      </section>
      <div class="clearfix"></div>
	  <?php } ?>
	  
	  <?php if(!empty($aboutTheAta)){ ?>
      <section class="difference-block" id="difference" style="background-image:url('<?php echo 'upload/about_the_ata/'.$aboutTheAta[0]->left_photo; ?>')  !important;">
         <span class="overlay"  id="about-ata" style="<?php echo !empty($aboutTheAta[0]->background_color) ? 'background:'.$aboutTheAta[0]->background_color : ''; ?>"></span>
         <div class="container small-container">
            <div class="row text-center">
               <div class="col-sm-12 col-md-12">
                  <div class="text-center">
                     <h2><?php $this->query_model->getDescReplace($aboutTheAta[0]->title); ?></h2>
                  </div>   
                  <div class="col-sm-4 col-md-4 nopadding">
                     <div class="block-box">
                        <?php $this->query_model->getDescReplace($aboutTheAta[0]->box_1_text); ?>
                        <!-- <img src="images/logo.png"> -->
                     </div>
                  </div>  
                  <div class="col-sm-4 col-md-4 nopadding">
                     <div class="block-box">
                        <?php $this->query_model->getDescReplace($aboutTheAta[0]->box_2_text); ?>
                     </div>
                  </div>  
                  <div class="col-sm-4 col-md-4 nopadding">
                     <div class="block-box">
                        <?php $this->query_model->getDescReplace($aboutTheAta[0]->box_3_text); ?>
                     </div>
                  </div>   
               </div>
            </div>
         </div>
      </section>
      <section class="features-list-about">
		<h2><?php $this->query_model->getDescReplace($aboutTheAta[0]->full_box_title); ?></h2>
         <div class="row">
            <div class="col-md-4 col-sm-4 nopadding">
               <div class="block-a">
                  <h3><?php $this->query_model->getDescReplace($aboutTheAta[0]->full_box_1_text); ?></h3>
               </div>
            </div>
            <div class="col-md-4 col-sm-4 nopadding">
               <div class="block-b">
                  <h3><?php $this->query_model->getDescReplace($aboutTheAta[0]->full_box_2_text); ?></h3>
               </div>
            </div>
            <div class="col-md-4 col-sm-4 nopadding">
               <div class="block-c">
                  <h3><?php $this->query_model->getDescReplace($aboutTheAta[0]->full_box_3_text); ?></h3>
               </div>
            </div>
         </div>
      </section>
	  
     <section class="web-special">
         <div class="container  small-container">
            <div class="row">
               <div class="col-md-12 col-sm-12">
                  <div class="text-center">
                     <?php $this->query_model->getDescReplace($aboutTheAta[0]->description); ?>
                     <div class="ata-timeline-block">
					
					<?php if(!empty($aboutTheAta) && $aboutTheAta[0]->show_timeline == 1){ ?>
                     <h2 class="timeline-heading"><?php 
					 if(!empty($aboutTheAta[0]->timeline_title)){
						$this->query_model->getDescReplace($aboutTheAta[0]->timeline_title);
					 }else{
						 echo 'ATA History';
					 }
						?></h2>
                     <p>
						<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
						<div id="example2.1" style="height: 100px;"></div>
						  
						<script type="text/javascript">
						  google.charts.load("current", {packages:["timeline"]});
						  google.charts.setOnLoadCallback(drawChart);
						  function drawChart() {
						    var container = document.getElementById('example2.1');
						    var chart = new google.visualization.Timeline(container);
						    var dataTable = new google.visualization.DataTable();

						    dataTable.addColumn({ type: 'string', id: 'Term' });
						    dataTable.addColumn({ type: 'string', id: 'Name' });
						   dataTable.addColumn({ type: 'string', role: 'tooltip' });
						    dataTable.addColumn({ type: 'date', id: 'Start' });
						    dataTable.addColumn({ type: 'date', id: 'End' });

						    dataTable.addRows([
						      [ 'ATA History', 'Grand Master Haeng Ung Lee earns 1st degree black belt in Korea', 'Grand Master Haeng Ung Lee earns 1st degree black belt in Korea', new Date(1954, 1, 1), new Date(1962, 1, 1) ],
						      [ 'ATA History', 'Grand Master Lee arrives in the US and starts teaching Taekwondo', 'Grand Master Lee arrives in the US and starts teaching Taekwondo', new Date(1962, 1, 1), new Date(1969, 1, 1) ],
						      [ 'ATA History', 'ATA Is founded in Omaha, NE', 'ATA Is founded in Omaha, NE', new Date(1969, 1, 1), new Date(1983, 1, 1) ],
						      [ 'ATA History', 'Grand Master Lee creates and introduces the Songahm Taekwondo curriculum', 'Grand Master Lee creates and introduces the Songahm Taekwondo Curriculum', new Date(1983, 1, 1), new Date(1986, 1, 1) ],
						      [ 'ATA History', 'ATA initiates the Karate for Kids program', 'ATA initiates the Karate for Kids program', new Date(1986, 1, 1), new Date(2006, 1, 1) ],
						      [ 'ATA History', 'ATA records a major milestone, with over 1 million students taught', 'ATA records a major milestone, with over 1 million students taught',  new Date(2006, 1, 1),  new Date(2017, 1, 1) ]]);

						     
						   var options = {
						     colors: ['#de0404', '#3395a1', '#304076','#de0404', '#3395a1', '#304076'],
						    };
						   
						   chart.draw(dataTable, options);
						  }
						</script></p>
					<?php } ?>
						</div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      
	  <?php } ?>

	  
	  <section class="trial-form trial-form-about-footer" id="register">
         <div class="container">
            <div class="row">
               <div class="col-md-12 text-center">
           		  <h2><?php 
				  if(!empty($aboutEmailOption)){
					 $this->query_model->getDescReplace($aboutEmailOption[0]->opt_2_title); 
				  }else{
					 echo $this->query_model->getStaticTextTranslation('imagine_yourself'); 
				  }
				    ?><?php //echo $this->query_model->getStaticTextTranslation('imagine_yourself'); ?></h2>
                  <p><?php 
				  if(!empty($aboutEmailOption)){
					$this->query_model->getDescReplace($aboutEmailOption[0]->opt_2_text);
				  }else{
					  echo $this->query_model->getStaticTextTranslation('price_with_no_commitments');
				  }
				  ?><?php //echo $this->query_model->getStaticTextTranslation('price_with_no_commitments'); ?></p>
                  <h3 class="head-one"><?php if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_email_opt_form == 1){ ?> 1: <?php } ?>
				  <?php echo $this->custom_functions_model->lower_case_text($this->query_model->getStaticTextTranslation('choose_program_of_interest')); ?> <?php if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_email_opt_form == 0){ ?> : <?php } ?></h3>
                 
                  <div class="select-program">
				  
				    <script>
	  $(window).load(function(){
		$.each($('.trial_offer_checkbox'), function(){
		if($(this).is(':checked')){
				var offer_id = $(this).attr('trial_cat_id');
				//alert(offer_id); 
				//var offer_id = $(this).attr('id');
				var cat_slug = $(this).parent().parent().parent().parent().attr('cat_slug');
				
				$('#check'+offer_id).addClass('activeTrial');
				$('#checkbox_'+offer_id).prop( "checked", true );
				//$('.selectedTrial'+offer_id).html('Selected');
				$('.trialErrorMessage').html('');
				$('.trial_cat_id').val(offer_id);
				//$('.trial_cat_id_full_form').val(offer_id);
				
				//$('.mini_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
				//$('.full_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
					
		}
	});
	});
	  $(document).ready(function(){
		
		
		$('.trialButton').click(function(){
			
				$.each($('.activeTrial'), function(){
					$(this).removeClass('activeTrial');
				});
				
				$.each($('.trial_offer_checkbox'), function(){
					$(this).attr("checked", false);
				});
				
				/*$.each($('.selectedOffer'), function(){
					$(this).html("Select");
				}); */
				
				var offer_id = $(this).attr('id');
				var cat_slug = $(this).attr('cat_slug');
				
				$('#check'+offer_id).addClass('activeTrial');
				$('#checkbox_'+offer_id).prop( "checked", true );
				//$('.selectedTrial'+offer_id).html('Selected');
				$('.trialErrorMessage').html('');
				$('.trial_cat_id').val(offer_id);
				//$('.trial_cat_id_full_form').val(offer_id);
				
				//$('.mini_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
				//$('.full_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
				
			});
		
		
		
	  });
	  </script>
	 
			<?php 
				$i = 0;
				foreach($trial_categories as $trial_cat){
					
					if($i % 2 == 0){
						$block_class = 'left-block';
						$box_class = ' left-g';
					}else{
						$block_class = 'right-block';
						$box_class = ' right-g';
					}
					
			?>	  
                
				  <div  id="<?=$trial_cat->id; ?>" cat_slug="<?=$trial_cat->slug; ?>"  class="check-select trialButton">
				  <?php if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_email_opt_form == 1){ ?> 
                     <a  id="check<?=$trial_cat->id; ?>"  href="javascript:void(0)" class="check-left ">
                   <div class="control-group -g">
					
                         <label class="control control-checkbox">
                            <span class="selectedOffer selectedTrial<?=$trial_cat->id; ?>">  <?php $this->query_model->getDescReplace($trial_cat->name); ?></span>
                                 <input id="checkbox_<?=$trial_cat->id; ?>"   trial_cat_id="<?=$trial_cat->id; ?>"   type="checkbox"  class="trial_offer_checkbox" />
                             <div class="control_indicator"></div>
                         </label>
                        
                     </div>
                     </a>
				  <?php } else{?>
					
						<a  id="check<?=$trial_cat->id; ?>"  href="javascript:void(0)" class="check-left trial_offer_button" url="<?php echo base_url().$trial_offer_slug->slug.'/'.$trial_cat->slug; ?>">
						
							<div class="control-group g">
								<label class="control ">
									<?php $this->query_model->getDescReplace($trial_cat->name); ?>
								</label>
							</div>
						</a>
					
				  <?php } ?>
                  </div>
				<?php } ?>
				<div class="clearfix"></div>
				<?php if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_email_opt_form == 1){ ?> 
                  <h3>2: <?php echo $this->query_model->getStaticTextTranslation('redeem_trial_offer'); ?></h3>
				<?php } ?>
				
				<form id="trial_offer_link_form" method="post" action="<?php echo base_url().'site/set_location_id_form'; ?>"  style="display:none">
					<input type="hidden" name="school_interest" value="<?php echo $location_id; ?>">
					<input type="hidden" name="redirect_url" class="redirect_url" value="">
				</form>
				<p class="trialErrorMessage"></p>
				  
				  <!-- <div  id="2" class="check-select trialButton">
                     <a href="javascript:void(0)" class="check-left ">
                   <div class="control-group -g">
                         <label class="control control-checkbox">
                            <span class="selectedOffer selectedTrial2"> Adult Programs</span>
                                 <input id="checkbox_2" type="checkbox"  class="trial_offer_checkbox" />
                             <div class="control_indicator"></div>
                         </label>
                        
                     </div>
                     </a>
                  </div> -->
                  
                  </div>
               </div>
            
    
	
	
	  <?php 
		$emailOnlyForm2 = 1;
		//echo '<pre>aboutEmailOption'; print_R($aboutEmailOption); die;
		if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_full_form_2 == 1){
			$emailOnlyForm2 = 0;
		}
	  ?>
	  		
	<div class="bg-gray center-content container pt-2 optin-form-section mobile-hidden about_trial_bottom_form "  id="about-trial-form">
			  <div class="request-form-container">
				
				<div class="homepage-form-container">
	  <?php if($emailOnlyForm2 == 1){ ?>
	  
	  <?php if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_email_opt_form == 1){ ?> 
				  <?php //if($multiSchoolOrLocation == 1){ ?>
					<?php //if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
	  
	   
	   <?php if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_email_opt_form == 1){ ?>
				   <script>
				   
		$(document).ready(function(){
			
			
		$('.contactFormSubmit_7').click(function(){
		
					var err = 0
					var trial_id = $('.trial_cat_id').val();
					if(trial_id == 0){
						//$('.trialErrorMessage').html('<h3><?php echo $this->query_model->getStaticTextTranslation('choose_trial_offer_category'); ?></h3>');
						$('#form_email_7').after('<div class="reds email_error7"><?php echo $this->query_model->getStaticTextTranslation('choose_trial_offer_category'); ?></div>');
						return false;
					}else{
						$('.email_error7').hide();
					}
					
					//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#form_email_7').val();
					if(email.length == 0 || emailfilter.test($("#form_email_7").val()) == false){
						var err = 1;
						$('#form_email_7').after('<div class="reds email_error7"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					}else{
	
						var email_resp = checkEmailAddressIsValid(email); 
						if(email_resp == 1){
							var err = 1;
							$('#form_email_7').after('<div class="reds email_error7"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}
					}
					
					<?php if($multiSchoolOrLocation == 1 ){ ?>
					var school=$('#school_7').val();
					if(school == '' || school == null){
						var err = 1;
						$('#school_7').after('<div class="reds school_name_error7"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
					}
					<?php } ?>
					
					<?php /*if($this->query_model->get_gdpr_compliant() == 1){?>
						var gdpr_compliant_id= 'gdpr_compliant_7';
						var gdpr_compliant_error= 'gdpr_compliant_error7';
						if($('#'+gdpr_compliant_id).is(":checked")){
							$('.'+gdpr_compliant_error).hide();
						}else{
							var err = 1;
							$('#'+gdpr_compliant_id).after('<div class="reds '+gdpr_compliant_error+'"><?php echo $this->query_model->getStaticTextTranslation('receiving_information'); ?></div>');
						}
					<?php }*/ ?>

					
					if(err == 0){
						$("#form_7").attr('action','<?=base_url()?>starttrial/saveLeadsByEmails');
						return true;
					} else{
						$("#form_7").attr('action','#');
						return false;
					}
			
			});
			
			
			$('#form_email_7').keyup(function(){
					//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#form_email_7').val();
					if($(this).val().length > 0 || emailfilter.test($("#form_email_7").val()) == false){
						$('#form_email_7').after('<div class="reds email_error7"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					} else{
						var email_resp = checkEmailAddressIsValid(email); 
		
						if(email_resp == 1){
							$('#form_email_7').after('<div class="reds email_error7"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}else{
							$('.email_error7').hide();
						}
						
					}
			});
			
			<?php if($multiSchoolOrLocation == 1 ){ ?>
            	$('#school_7').change(function(){
            			if($(this).val() != ''){
            				$('.school_name_error7').hide();
            			} else{
            				$('.school_name_error7').show();
            				$('#school_7').after('<div class="reds school_name_error7"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
            				
            			}
            	});
            	<?php } ?>
				
			<?php /*if($this->query_model->get_gdpr_compliant() == 1){?>
				var gdpr_compliant_id= 'gdpr_compliant_7';
				var gdpr_compliant_error= 'gdpr_compliant_error7';
				$('#'+gdpr_compliant_id).click(function(){
						if($(this).is(':checked')){
							$('.'+gdpr_compliant_error).hide();
						}else{
							$('.'+gdpr_compliant_error).show();
						}
					})
			<?php }*/ ?>   
			
			
		});

	</script>
	<?php }else{?>
	 <script>
				   
		$(document).ready(function(){
			$('.contactFormSubmit_7').click(function(){
				var trial_id = $('.trial_cat_id').val();
					if(trial_id == 0){
						$('.trialErrorMessage').html('<h3><?php echo $this->query_model->getStaticTextTranslation('choose_trial_offer_category'); ?></h3>');
						return false;
					}
			});
			
			
		});

	</script>
	<?php } ?>
	
	<?php
		$form_action_url = "#";
		$goBtnClass = "";
		if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_email_opt_form == 0){
			$form_action_url = base_url()."starttrial/redirectEmailOptinForm";
			$goBtnClass = "only-go-button";
		}
	?>
	<form action="<?php echo $form_action_url; ?>"  method="post" class="get_started_form mini_form mini_trial_offer_form small_mini_form  custom-program-form custom-mini-form" id="form_7">
	<?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
                 
				<div class="request-form">  
				   <?php if($this->query_model->showProgramsListOnFroms() == 1){
					$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
							if(!empty($programsArr)){
						?>
							<!-- <select class="form-control" name="program_id" id="">
								 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
								 <?php foreach($programsArr as $program): ?>
								 <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
								 <?php endforeach;?>   
							  </select> -->
					 
					 <?php } }  ?>
					 
				<?php if(!empty($aboutEmailOption) && $aboutEmailOption[0]->show_email_opt_form == 1){ ?> 
				  <?php if($multiSchoolOrLocation == 1){ ?>
					<?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
					<div class="form-group position_relative">
					<label for="school_7"  class="wave-d-none">School</label>
					<select class=" form-control" name="school_interest" id="school_7">
					   <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
							<?php foreach($form_allLocations as $location): ?>
								<option  value="<?=$location->id;?>" <?php if($mainLocation[0]->id == $location->id){ echo 'selected=selected'; }?>><?=$location->name;?> </option>
							<?php endforeach;?>   
					  </select>
					 </div>
					
					 <?php } ?>
				  <?php } ?>
					<div class="form-group position_relative">
					
						<label for="form_email_7" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
						 <input type="text" class="form-control  <?php echo ($this->query_model->get_gdpr_compliant() == 0) ? 'email_with_button' : ''; ?>" id="form_email_7" name="form_email_2" placeholder="<?php echo $this->query_model->getStaticTextTranslation('enter_your_email_address'); ?>">
					 </div>
					
					 
					 
					<label for="fax_7"  class="wave-d-none">fax</label>
					<input type="text" id="fax_7" name="fax" class="optinfax"   placeholder="Fax Number" value="">

					 <?php if(!empty($twilioApi)){?>
					   <div class=" twilio_checkbox email_optin_twilio_checkbox" >
						  <input type="checkbox" class="form-control" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
					   </div>
				   <?php } ?>
				   
				   <label for="comment_7"  class="wave-d-none">comment</label>
				   <input type="text" id="comment_7" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
				   
				   <label for="optincheck_7"  class="wave-d-none">contact me by phone</label>
				   <input type="checkbox" class="optincheck" id="optincheck_7" name="contact_me_by_phone" value="1">
				   <?php if($this->query_model->get_gdpr_compliant() == 1){?>
						<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
							<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
							
							<label for="gdpr_compliant_7"  class="wave-d-none">gdpr compliant</label>
						  <input type="checkbox" class="form-control" id="gdpr_compliant_7" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
					   </div>
					 <?php } ?>
					 
				    <input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
					 <input type="hidden" name="miniform" value="true" />
					
					<?php if($multiSchoolOrLocation == 0){ ?>
					 <input type="hidden" name="school_interest" value="<?php echo !empty($page_location_id) ? $page_location_id : ''; ?>" />
					 <?php } ?>
					 <label for="last_name_7" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
					 <input type="text"  name="last_name" id="last_name_7" class="optinlastname" placeholder="Last Name" value="">
				
					 <input type="hidden" name="redirection_type" value="trial_offer" />
					 <input type="hidden" class="trial_cat_id" name="trial_offer_id" value="0" />
					 <input name="send_trial_cat_tag_ac" value="1" type="hidden">
					 <label for="website_7"  class="wave-d-none">website</label>
					 <input type="text" id="website_7" name="website" class="optinwebsite"  placeholder="Website" value="">
					  <label for="ywedobjeo_7"  class="wave-d-none">ywedobjeo</label>
					<input type="text"  class="ywedobjeo" id="ywedobjeo_7" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
					
					 
					 <button class="bg-primary submit-button text-white contactFormSubmit_7" name="submitEmail" value="submitEmail" type="submit" ><?php echo $gdpr_compliant_submit_btn_text; ?>
									  <i class="button-icon-right fa-angle-right fas"></i>
									 </button> 
									 
					</div>
				<?php } ?>
					
					 
                 
			  </form>
			

				  
		  <?php //} ?>
		  <?php //} ?>
		  <?php } ?>
      
	  <?php } else{ ?>
		

			
            <script>
		$(document).ready(function(){
			
			
		$('.contactFormSubmit1').click(function(){
		
					var err = 0
					var trial_id = $('.trial_cat_id').val();
					if(trial_id == 0){
						$('.trialErrorMessage').html('<h3><?php echo $this->query_model->getStaticTextTranslation('choose_trial_offer_category'); ?></h3>');
						return false;
					}
					
					var name=$('#first_name1').val();
					//alert(name); return false;
					if(name.length == 0){
						var err = 1;
						$('#first_name1').after('<div class="reds name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
					}else{
						if(! /\s/g.test(name)){
							var err = 1;
							$('#first_name1').after('<div class="reds name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						}
					}
					
					/*var last_name=$('#last_name1').val();
					if(last_name.length == 0){
						var err = 1;
						$('#last_name1').after('<div class="reds last_name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
					}*/
					
					/*var telephone=$('#telephone1').val();
					<?php if($site_settings[0]->phone_required == 1){ ?>
                                                 <?php if($site_settings[0]->international_phone_fields != 1){ ?>
					if(telephone.length <= 11 || telephone.length == 0){
						var err = 1;
						$('#telephone1').after('<div class="reds phone_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
						
					}
                                        <?php } } ?>  */
										
										
					var telephoneId = 'telephone1';
					var phoneError = 'phone_error1';
					var telephone=$('#'+telephoneId).val();
					<?php 
						if($site_settings[0]->international_phone_fields != 1){
							if($site_settings[0]->phone_required == 1){ ?>
						if(telephone.length <= <?php echo $phoneNumberMaxLength - 1; ?> || telephone.length == 0){
							var err = 1;
							$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
							
						} 
						<?php //}
						}else{ ?>
						
							if(telephone.length <= <?php echo $phoneNumberMaxLength - 1; ?> && telephone.length > 0){
									$('#'+telephoneId).after('<div class="reds '+phoneError+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
									var err = 1;
								}else{
									//var err = 0;
									$('.'+phoneError).hide();
								}
					<?php 	} 
						}else{
							if($site_settings[0]->phone_required == 1){
					?>
					
					
						var filter = /^[- +()]*[0-9][- +()0-9]*$/;
						if (filter.test(telephone)) {
							$('.'+phoneError).hide();
						}
						else {
							$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
							var err = 1;
						}	
					<?php }else{ ?>
							if(telephone.length == 0){
								$('.'+phoneError).hide();
							}else{
								var filter = /^[- +()]*[0-9][- +()0-9]*$/;
								if (filter.test(telephone)) {
									$('.'+phoneError).hide();
								}
								else {
									$('#'+telephoneId).after('<div class="reds '+phoneError+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
									var err = 1;
								}	
							}	
					<?php		}	?> 
					
					<?php }?>
						
						
					
					//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#form_email1').val();
					if(email.length == 0 || emailfilter.test($("#form_email1").val()) == false){
						var err = 1;
						$('#form_email1').after('<div class="reds email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					}else{
	
						var email_resp = checkEmailAddressIsValid(email); 
						if(email_resp == 1){
							var err = 1;
							$('#form_email1').after('<div class="reds email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}
					}
					
					
					<?php if($multiLocation[0]->field_value == 1 ){ ?>
					var school=$('#school1').val();
					if(school == '' || school == null){
						var err = 1;
						$('#school1').after('<div class="reds school_name_error1"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
					}
					<?php } ?>
					
					<?php /*if($this->query_model->get_gdpr_compliant() == 1){?>
						var gdpr_compliant_id= 'gdpr_compliant_1';
						var gdpr_compliant_error= 'gdpr_compliant_error1';
						if($('#'+gdpr_compliant_id).is(":checked")){
							$('.'+gdpr_compliant_error).hide();
						}else{
							var err = 1;
							$('#'+gdpr_compliant_id).after('<div class="reds '+gdpr_compliant_error+'"><?php echo $this->query_model->getStaticTextTranslation('receiving_information'); ?></div>');
						}
					<?php }*/ ?>

					
					if(err == 0){
						return true;
					} else{
						return false;
					}
			
			});
			
			
			$('#first_name1').keyup(function(){
					if($(this).val().length > 0){
						$('.name_error1').hide();
					} else{
						$('#first_name1').after('<div class="reds name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						
					}
			});
			
			$('#last_name1').keyup(function(){
					if($(this).val().length > 0){
						$('.last_name_error1').hide();
					} else{
						$('#last_name1').after('<div class="reds last_name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
						
					}
			});
			
			$('#telephone1').keyup(function(){
					/*if($(this).val().length <= 11){
						
						<?php if($site_settings[0]->phone_required == 0){ ?>
							if($(this).val().length == 0){
								$('.phone_error1').hide();
							}else{
                                                               <?php if($site_settings[0]->international_phone_fields == 1){ ?>
                                                                $('.phone_error1').hide();
                                                            <?php  }else{ ?>
								$('#telephone1').after('<div class="reds phone_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
                                                            <?php  } ?>
							}
						<?php }else{ ?>
                                                            <?php if($site_settings[0]->international_phone_fields == 1){ ?>
                                                                $('.phone_error1').hide();
                                                            <?php  }else{ ?>
								$('#telephone1').after('<div class="reds phone_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
                                                             <?php  } ?>
						<?php } ?>
					} 
					
					if($(this).val().length == 12){
						$('.phone_error1').hide();
						
					}*/
					
				$('.phone_error1').hide();
			});
			
			
			$('#form_email1').keyup(function(){
					//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#form_email1').val();
					if($(this).val().length == 0 || emailfilter.test($("#form_email1").val()) == false){
						$('#form_email1').after('<div class="reds email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					} else{
						var email_resp = checkEmailAddressIsValid(email); 
		
						if(email_resp == 1){
							$('#form_email1').after('<div class="reds email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}else{
							$('.email_error1').hide();
						}
						
					}
			});
			
			<?php if($multiLocation[0]->field_value == 1 ){ ?>
			$('#school1').change(function(){
					if($(this).val() != ''){
						$('.school_name_error1').hide();
					} else{
						$('.school_name_error1').show();
						$('#school1').after('<div class="reds school_name_error1"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
						
					}
			});
			<?php } ?>
			
			<?php /*if($this->query_model->get_gdpr_compliant() == 1){?>
				var gdpr_compliant_id= 'gdpr_compliant_1';
				var gdpr_compliant_error= 'gdpr_compliant_error1';
				$('#'+gdpr_compliant_id).click(function(){
						if($(this).is(':checked')){
							$('.'+gdpr_compliant_error).hide();
						}else{
							$('.'+gdpr_compliant_error).show();
						}
					})
			<?php }*/ ?>
			
		});

	</script>
         <form action="<?=base_url().$trial_offer_slug->slug?>"  method="post" class="get_started_form mini_form_2">
		 <?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
		 <div class="request-form">
          <div class="form-group position_relative   " >
				<label for="first_name1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
              <input type="text" id="first_name1" name="name" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>"
                            onfocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error1" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" >
               </div>
          
            <div class="form-group position_relative   " >
			<label for="form_email1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
              <input type="text" name="form_email_2" id="form_email1" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>"
                            onfocus="this.placeholder = ''" onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('email'); ?>'"  
                            >
              </div>
            <div class="form-group position_relative   " >
			
			<label for="telephone1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
			<input type="text" name="phone" id="telephone1" class="contact-form-line  <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>"
                            onfocus="this.placeholder = ''"  error_class="phone_error1" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>" 
                            >
			
               </div>
			  
				
            <?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
		    <div class="form-group position_relative   " >
			<label for="school1"  class="wave-d-none">School</label>
              <select class="locationBox contact-form-line form_location_dropdown" name="school_interest" id="school1" number="4">
               <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
					<?php foreach($form_allLocations as $location): ?>
						<option  value="<?=$location->id;?>" <?php if($selectedLocaiton == $location->id){ echo 'selected=selected'; } ?>><?=$location->name;?> </option>
					<?php endforeach;?>   
              </select>
              </div>
			 <?php } ?>
			 
			 <?php if($this->query_model->showProgramsListOnFroms() == 1){
					
						$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
							if(!empty($programsArr)){
					?>
					<div class="form-group position_relative   " >
					<label for="program_id1"  class="wave-d-none">Program</label>
					<select class="contact-form-line  form_program_dropdown program_dropdown_4" name="program_id" id="program_id1">
						 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
						 <?php foreach($programsArr as $program): ?>
						 <option  value="<?=$program->id;?>" ><?= $this->custom_functions_model->get_program_age($program->id);?></option>
						 <?php endforeach;?>   
					  </select>
					</div>
				<?php } } ?>
			</div>
			<div class="buttons request-form">
			 <?php if(!empty($twilioApi)){?>
			   <div class="inline_mid_form twilio_checkbox" >
                  <input type="checkbox" class="" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
               </div>
			   <?php } ?>
			   
			   <label for="last_name1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
              <input type="text" name="last_name" id="last_name1" class="optinlastname contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>" onfocus="this.placeholder = ''" onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error1" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>"
				>
							
			   <label for="comment1"  class="wave-d-none">comment</label>
			   <input type="text" id="comment1" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
			   
			   <label for="optincheck1"  class="wave-d-none">contact me by phone</label>
	<input type="checkbox" class="optincheck" id="optincheck1" name="contact_me_by_phone" value="1">
			    <?php if($this->query_model->get_gdpr_compliant() == 1){?>
				<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
					<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
					
					<label for="gdpr_compliant_1"  class="wave-d-none">gdpr compliant</label>
				  <input type="checkbox" class="form-control" id="gdpr_compliant_1" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
			   </div>
			 <?php } ?>
			   
           
				  <label for="fax1"  class="wave-d-none">fax</label>
			 <input type="text" id="fax1" name="fax" class="optinfax"   placeholder="Fax Number" value="">

			
				<input type="hidden" name="miniform" value="true" />
				<label for="website1"  class="wave-d-none">website</label>
                <input type="text" id="website1" name="website" class="optinwebsite"  placeholder="Website" value="">
				 <label for="ywedobjeo1"  class="wave-d-none">ywedobjeo</label>
<input type="text"  class="ywedobjeo" id="ywedobjeo1" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
				<input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
				  <input type="hidden" name="redirection_type" value="trial_offer" />
				<input type="hidden" class="trial_cat_id" name="trial_offer_id" value="0" />
				<input name="send_trial_cat_tag_ac" value="1" type="hidden">
              <!--<input class="mini_formSubmit contactFormSubmit1 submit <?php if($multiLocation[0]->field_value == 0){ echo 'getStartedMargin'; } else { echo 'getStartedMarginAuto'; } ?>" type="submit" class="" value="<?php echo $gdpr_compliant_submit_btn_text; ?>" /> -->
			  
			  <button  name="submitEmail" value="<?php echo $gdpr_compliant_submit_btn_text; ?>" type="submit"  class="bg-primary submit-button text-white contactFormSubmit1  submit ">
				  <?php echo $gdpr_compliant_submit_btn_text; ?>
				  <i class="button-icon-right fa-angle-right fas"></i>
				</button>
         
		  </div>
        </form>
      

	  
	  <?php } ?>
	  
	  </div>
    </div>
  </div>
	  </section>
	  
	  <?php if(!empty($ourStaffs)){ ?>
      <section id="staff">
         <div class="container">
            <div class="row">
               <div class="col-sm-12 col-md-12">
                  <div class="staff-block">
                     <ul>
					 <?php foreach($ourStaffs as $staff){ ?>
                        <li>
					 <?php  if($staff->not_linked == 1){ ?>
                       <?php if($staff->lightbox_or_url == 'url'){ ?>
					   <a href="<?php echo $staff->url ?>" target="<?php echo $staff->target; ?>">
					   <?php }else{ ?>
						<a class="staffInfoPopUp" href="javascript:void(0)" number="<?= $staff->id?>"  data-toggle="modal" data-target=".staff-popup">
						
					   <?php } ?>
                           <img  src="<?php base_url(); ?>upload/staff/thumb/<?= $staff->photo; ?>" alt="<?= $this->query_model->getStrReplace($staff->photo_alt_text); ?>">
					 		<div class="staff-hover">
					 			<button class="btn btn-theme btn-bio"><?php echo $this->query_model->getStaticTextTranslation('read_bio'); ?></button>
					 			
					 		</div>
                        </a>
					 <?php }else{ ?>
							<img  src="<?php base_url(); ?>upload/staff/thumb/<?= $staff->photo; ?>" alt="<?= $this->query_model->getStrReplace($staff->photo_alt_text); ?>">
					 <?php } ?>
                          <h3><?= $this->query_model->getStrReplace($staff->name); ?></h3>
                          <h4><?= $this->query_model->getStrReplace($staff->position); ?></h4>
                          <p><?= $this->query_model->getStrReplace($staff->belt); ?></p> 
						  
						</li>
					 <?php } ?>
					 
						</ul>
                  </div>
               </div>
            </div>
         </div>
      </section>
	  
	  <?php } ?>
	  
	  
<?php 
/*$apiKeys =$this->query_model->getbySpecific('tblapikey','location_id', $location_id);
if(!empty($apiKeys)){
		$apiKeys = $apiKeys[0];
	} else{
		$apiKeys = '';
	}
if(!empty($apiKeys->instragram_user_id) && !empty($apiKeys->instragram_access_token)){ 

 $instragram_images = $this->query_model->userMedia($apiKeys->instragram_user_id, $apiKeys->instragram_access_token); 

?>
      <section id="instagram-feeds">
	  <style>
			.instragramImages{ float:left;}
		</style>
	  <script>
				$(window).load(function(){
					$('.ShowMoreIntImg').hide();
					$('.countIntImages').val(10)
				});
				
				$(document).ready(function(){
					$('.showMoreInstragram').click(function(){
						//$('.ShowMoreIntImg').show();
						var countImages = $('.countIntImages').val();
						var showImages = parseInt(countImages) + Number(5);
						$('.countIntImages').val(showImages);
						$.each( $( ".instragramImages" ), function() {
							 var number = $(this).attr('number');
							
							 if(number > 10 && number <= showImages){
							 	$(this).css('display', 'inline-block');
								
							 }
						});
					});
					
				});
			</script>
			<input type="hidden" class="countIntImages" value="10"  />
		
         <div class="feed-list">
            <ul>
			
			 <?php
				$ins_media = $instragram_images; 
				if(isset($ins_media['data'])){
				$i = 1; 
				foreach ($ins_media['data'] as $vm): 
				$ShowMoreIntImg = '';
					if($i > 10){
						$ShowMoreIntImg = 'ShowMoreIntImg';
					}
					
					//$img = $vm['images']['thumbnail']['url'];
					$img = $vm['images']['standard_resolution']['url'];
					$img = str_replace('s150x150','s320x320',$img);
					$main_img = $vm['images']['standard_resolution']['url'];
					$link = $vm["link"];
				?>
               <li class="<?php echo $ShowMoreIntImg; ?> instragramImages"  number="<?php echo $i; ?>">
                  <a href="javascript:void(0)">
                     <img src="<?php echo $img; ?>"  class="intImage">
                     <span class="overlay"></span>
                  </a>
				  
				  
				 <div class="insta-caption" >
					<div class="review-detail manage_lightboxthumb">
					   <a href="<?php echo $main_img; ?>" class="fancybox"  data-fancybox-group="gallery" title="<?php echo $this->query_model->getStaticTextTranslation('likes'); ?>: <?php echo $vm['likes']['count']; ?> &nbsp; <?php echo $this->query_model->getStaticTextTranslation('comments'); ?>: <?php echo $vm['comments']['count']; ?>"> 
					  <p><span>
					 
					  <i class="fa fa-heart"></i> <?php echo $this->query_model->getStaticTextTranslation('likes'); ?>:<?php echo $vm['likes']['count']; ?></span> <span><i class="fa fa-comment"></i> <?php echo $this->query_model->getStaticTextTranslation('comments'); ?>: <?php echo $vm['comments']['count']; ?></span> </p>
					</a>
					</div>
				  </div> 
               </li>
                <?php $i++; endforeach; ?>
            </ul>
			<?php } ?>
         </div>
		 <div class="clearfix"></div>
         <div class="action-btn-block">
		 <?php if(isset($ins_media['data']) && count($ins_media['data']) > 5){ ?>
        	<a href="javascript:void(0);" class="load-more showMoreInstragram"><?php echo $this->query_model->getStaticTextTranslation('load_more'); ?></a> 
		<?php } ?>
		<?php if(isset($ins_media['data'])) { ?>
            <a href="#" class="follow-btn"><i class="fa fa-instagram"></i> <?php echo $this->query_model->getStaticTextTranslation('follow'); ?> </a>
		<?php } ?>
         </div>

      </section>
<?php }*/ ?>

     <!-- <section id="fb-feed">
         <div class="container-fluid">
            <div class="row text-center">
               <div class="col-md-12">
                  <h2>Facebook feed here</h2>
               </div>
            </div>
         </div>
      </section> -->
	  
	  <?php 
	/*$apiKeys =$this->query_model->getbySpecific('tblapikey','location_id', $location_id);
	
	if(!empty($apiKeys)){
		$apiKeys = $apiKeys[0];
	} else{
		$apiKeys = '';
	}
	
	//echo '<pre>'; print_r($apiKeys); die;
	$blank = 0;
	
	
	if(empty($apiKeys->twitter_user_name) || empty($apiKeys->twitter_consumer_key) || empty($apiKeys->twitter_consumer_secret) || empty($apiKeys->twitter_access_token) || empty($apiKeys->twitter_access_token_secret)){
		$blank += 1;
	}
	
	if(empty($apiKeys->facebook_user_id) || empty($apiKeys->facebook_access_token)){
		$blank += 1;
	}
	
	if(empty($apiKeys->google_plus_id) || empty($apiKeys->google_plus_api_key)){ 
		$blank += 1;
	} 
	
	
	if(empty($apiKeys->youtube_channel_id) || empty($apiKeys->youtube_api_key)){
		$blank += 1;
	}
	
	
?>
<?php if($blank < 4){ ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.isotope/2.2.2/isotope.pkgd.js"></script>
<section id="news" class="socialNewsData">

    	<div id="loader" style="margin-left: 45%"><img src="images/ajax_loader.gif" /></div> 

</section>
<?php }*/ ?>

       <div class="clearfix"></div>
	   
	     <!-- Testimonial Section -->
	 <?php if(!empty($myTestimonials)){ ?>
    <section class="testimonial testimonial_section" id="testi-block"  style="background-image:url('<?php echo  !empty($site_settings[0]->testimonial_background)? $site_settings[0]->testimonial_background:'';?>')">
      <div class="slideReveal-overlay"></div>
      <span class="overlay"></span>
      <div class="center-content container">
        <div class="custom-carousel" id="carousel-container">
          <div class="carousel-inner">
			<?php 
				if(!empty($myTestimonials)){ 
		  
					$n = 1;
					foreach($myTestimonials as $testimonial){
			 ?>
            <div class="carousel-item">
              <div class="slide-text">
                <div class="quote"><i class="fa fa-3x fa-quote-right"></i></div>
                <div class="testimonial-desc">
                  <h4 class="f-name"><?= $this->query_model->getStrReplace($testimonial->name); ?></h4>
                  <h5 class="d-txt"><?= $this->query_model->getStrReplace($testimonial->title); ?></h5>
                  
                  <div class="desc">
                   <?php $this->query_model->getStrReplace(strip_tags(html_entity_decode($testimonial->content))); ?> 
                  </div>
                </div>
              </div>
            </div>
			<?php 
						$n++;
					}
				}
			?>
          </div>
          <ol class="custom-carousel-indicators">
		   <?php 
			 $m = 0;
			 $totalTestimonials = count($myTestimonials);
			 if($totalTestimonials > 1){
			 foreach($myTestimonials as $testimonial){
			 
			 ?>
            <li data-slide-to="<?= $m ?>" class="<?php if($m == 0){ echo 'active'; } ?>" aria-label="Testimonials"></li>
			 <?php 
						$m++;
					}
				}
			?>
	 
          </ol>
          <div class="custom-carousel-controls">
            <button class="prev" aria-label="Previous slide">&#10094;</button>
            <button class="next" aria-label="Next slide">&#10095;</button>
          </div>
        </div>
      </div>
    </section>
	 <?php } ?>
	 
<?php if($multiSchool == 1){ ?> 

<section id="find-location" class="">
	<?php $formPageUrl = !empty($_SERVER['REDIRECT_QUERY_STRING']) ? ltrim($_SERVER['REDIRECT_QUERY_STRING'], '/') : ''; ?>
    <form method="get" class="inline-box" action="<?php echo base_url().$formPageUrl; ?>#map_div5">
         <div class="lg-container">
            <div class="row text-center">
               <div class="col-md-3 heading">
                  <h2><?php echo $this->query_model->getStaticTextTranslation('find_location'); ?></h2>
				</div>
	
				<div class="col-md-3 search_field">
						   
					<div class="inline_mid_form ">
						<select id="dropdown-states" name="state" class="contact-form-line">
							<option><?php echo $this->query_model->getStaticTextTranslation('choose_state'); ?></option>
							<?php

							if(!empty($uniqueStatesList)){
								$state = '';
								 if(isset($_GET['state']) && !empty($_GET['state'])){
										$state = $_GET['state'];

									  }
								foreach ($uniqueStatesList as $states) {
									?>
									<option value="<?php echo $states->state ;?>"  <?php if($state == $states->state ){ echo 'selected=selected'; } ?>  ><?php echo $states->state ;?></option>
						<?php
								}
							}
						?>
						  
						</select> 
					</div>
				</div>
	
				<div class="col-md-5">
						   
				  <div class=" inline-box ">

					   <div id="ajax-dropdown-city" class="row"></div>
					   
					</div>
				</div>
				
				<input type="submit" class="btn-theme wave-d-none" value="Submit" role="button">
				
    
               </div>
            </div>
         </div>
		 </form> 
      </section>
	  

<?php } ?>


<section class="map-main" id="direction"  aria-hidden="true">
  <div id="location-map"  aria-hidden="true">
	<div id="map_div5"></div>
	</div>

  <!-- Map Form -->
  <div class="outer-form">
		<?php $this->load->view('includes/contact-form'); ?>
  </div>
</section>
<?php if(!empty($seoContent['seo_text'])){ ?>
<div class="description-txt">
  <div class="container">
    <div class="row">
      <div class="inner-desc preColoums">
	  		
			<p class="preDescription"><?= $this->query_model->getDescReplace($seoContent['seo_text']); ?></p>
			
       </div>
    </div>
  </div>
</div>
<?php } ?>


<script>
	$(document).ready(function(){
		$('.staffInfoPopUp').click(function(){
			var number = $(this).attr('number');
				
				$.ajax({
			
					url: '<?=base_url();?>about/get_staff_detail',
					
					type: 'post',
					
					data: {staff_id: number},

					
					dataType: 'html',
					
					success: function(result) {
						$('#staffDetail').html(result);
						
					}
				  
			});
		});
		
	
	});
	
	
</script>
<div class="modal fade bs-example-modal-lg staff-popup" id="staffDetail"  tabindex="-1" role="dialog" >
	
</div>

<script>
   // DOM ready
   $(function() {
     
      // Create the dropdown base
      $("<select />").appendTo("#stick-nav");
      
      // Create default option "Go to..."
      $("<option />", {
         "selected": "selected",
         "value"   : "",
         "text"    : "Select Menu"
      }).appendTo("#stick-nav select");
      
      // Populate dropdown with menu items
      $("#stick-nav a").each(function() {
       var el = $(this);
       $("<option />", {
           "value"   : el.attr("href"),
           "text"    : el.text()
       }).appendTo("#stick-nav select");
      });
      
     // To make dropdown actually work
     // To make more unobtrusive: http://css-tricks.com/4064-unobtrusive-page-changer/
      $("#stick-nav select").change(function() {
	  	var value = $(this).val();
		
		var pathname = window.location.pathname; // Returns path only
		var url = window.location.href;
		//window.location = pathname +'?<?php echo $contactDetail->slug; ?>' +  $(this).find("option:selected").val()
		window.location = pathname +  $(this).find("option:selected").val()
      });
   
   });
  </script> 
<!-- fix nav script --> 
<script>
   $(document).ready(function(){
     $(window).bind('scroll', function() {
        var scroll = $(window).scrollTop();
        if (scroll >= 200) {
        $(".main-header").addClass("fixed");
    } else {
        $(".main-header").removeClass("fixed");
    }
    });
  });
</script> 
<script>
   $(document).ready(function(){
    $('.sub-navigation li a').click(function(){
      var $this = $(this);
      $('.sub-navigation li').removeClass('active');
         $this.parent('li').addClass('active');
    });

     $(window).bind('scroll', function() {
        var scroll = $(window).scrollTop();
        if (scroll >= 350) { 
          $('#stick-nav').addClass('fixed');/*
           $('section').addClass('set-space')*/
    } else {
         $('#stick-nav').removeClass('fixed');/*
           $('section').removeClass('set-space')*/
    }
    
    });
  });
</script> 
<script type="text/javascript">
jQuery(' a[href^="#"]').click(function(e) {
 
    jQuery('html,body').animate({ scrollTop: jQuery(this.hash).offset().top - 100}, 1000);
 
    return false;
 
    e.preventDefault();
 
});



</script>


<?php 
	$city = '';
	 if(isset($_GET['city']) && !empty($_GET['city'])){
			$city = $_GET['city'];

	}
?>
<script>
$(window).load(function(){

		// get cities, on click dropdown states
			var stateName = $( "#dropdown-states option:selected" ).val();
			//alert(stateName);
			if(stateName != 'Choose State'){
					$.ajax({

						url : '<?php echo base_url("site/getCityData"); ?>',
						type : 'POST',
						data :{stateName:stateName, cityName:'<?php echo $city; ?>'},
						success:function(data){
	                    $('#ajax-dropdown-city').html(data);
	                	}

				});
			}
			
				

	});
$(document).ready(function(){
	// get cities, on click dropdown states
			$('#dropdown-states').change(function(){
				var stateName = $(this).val();
				//$('.map_div5').removeAttr('id');
				//$('.map_div5').attr('id', 'map_div5_new'); 
				//alert(newid);
				$.ajax({

						url : '<?php echo base_url("site/getCityData"); ?>',
						type : 'POST',
						data :{stateName:stateName},
						success:function(data){
	                    $('#ajax-dropdown-city').html(data);
	                	}

				});

			});
			
			
	 $.each($('.about-page-blocks'), function() {
        setTimeout(() => {
            const $elements = {
                h1: $(this).find('.owner-text-section .owner-header h1'),
                h2: $(this).find('.owner-text-section .owner-header h2'),
                p: $(this).find('.owner-text-section .owner-subheader p'),
                btn: $(this).find('.owner-text-section .learn-more'),
                imageOverlay: $(this).find('.owner-section .slideReveal-overlay'),
                image: $(this).find('.reveal-image')
            };

            $.each($elements, function(_, $element) {
                if (!$element.hasClass('visible')) {
                    $element.addClass('visible');
                }
            });
        }, 500);
    });
	
	
	$.each($('.custom-swipe-box'), function() {
        setTimeout(() => {
            const $elements = {
                h1: $(this).find('h1'),
                h2: $(this).find('h2'),
                h3: $(this).find('h3'),
                h2: $(this).find('h2'),
                p: $(this).find('p'),
                //span: $(this).find('span'),
                imageOverlay: $(this).find('.slideReveal-overlay'),
                image: $(this).find('.reveal-image')
            };

            $.each($elements, function(_, $element) {
                if (!$element.hasClass('visible')) {
                    $element.addClass('visible');
                }
            });
        }, 500);
    });
	
	//school-owner-about
})
</script>

<?php $forms = array('opt_in_form','contact_us_form');
echo $this->query_model->getGoogleCaptchaScript($forms); ?>

<!--<script src="js/new/jquery.maskedinput.js"></script>
<script type="text/javascript">
jQuery(function($){
   $(".phone_number").mask("999-999-9999",{placeholder:""});
});
</script>-->
<?php $this->load->view('includes/footer'); ?> 
