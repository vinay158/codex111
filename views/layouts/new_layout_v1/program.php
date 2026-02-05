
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
 
 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  

?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script>
	$(window).load(function(){
		var selected = $('input[name=call_or_schedule]:checked').val();
		
		if(selected == 'call'){
					$('.callDiv').hide();
		} else{
			$('.callDiv').show();
		}
	});
</script>

<style type="text/css">
	
	.programPageSection {
    display: flex;
    flex-direction: column;
	width:100%;
}
<?php if(!empty($allProgramSections)){
	foreach($allProgramSections as $program_section){
?>
.programPageSection > .<?php echo $program_section->section ?> {order: <?php echo $program_section->pos ?>; display: <?php echo ($program_section->published == 1) ? 'block' : 'none !important'; ?>; } 
<?php 
	}
} ?>

	</style>

<section id="program-main" class="program-trial-form program-header program_trial_top_form" style="background-image:url('<?php echo 'upload/programs/'.$program_detail->background_image; ?>')  !important;" >
	 <span class="overlay" style=" <?php echo !empty($program_detail->background_color) ? 'background:'.$program_detail->background_color.'  !important' : ''; ?>"></span>
	 
		
            
        <div class="left-column">
			<a href="javascript:void(0);" onclick="javascript:history.go(-1)" class="prev-page" style="background:red;z-index:9999 !important"><i class="fa fa-angle-left"></i> <?php echo $this->query_model->getStaticTextTranslation('back_to_previous_page'); ?></a>
			<?php 
				if($program_detail->header_image_video == "image"){ 
					$top_spacing_px = ($is_mobile_and_tablet == 0 && !empty($program_detail->header_image_top_spacing)) ? $program_detail->header_image_top_spacing : '0';
			?>
				<img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->header_image; ?>" alt="<?= $this->query_model->getDescReplace($program_detail->header_image_alt_text); ?>" style="top:<?php echo $top_spacing_px.'px'; ?>">
			 <?php } ?>
        </div>
	
        <div class="right-column"> 
			<!--<div class="col-md-12 hidden-xs mobile-tab-hidden">
			<a href="javascript:void(0);" onclick="javascript:history.go(-1)" class="prev-page"><i class="fa fa-angle-left"></i> <?php echo $this->query_model->getStaticTextTranslation('back_to_previous_page'); ?></a>
		  </div>--->
            <div class="program-header-content-text custom-swipe-box"> 
                <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->header_title)); ?></h2>
               <!-- <p><?= $this->query_model->getDescReplace($program_detail->header_desc); ?></p>-->
			  <div class="subheading"> <p ></p></div>
            </div>
            <div class="container">
                <div class="bottom-triangle"></div>
            </div>
            <div class="program-header-content-form"> 
               
                <?php if($program_detail->program_type == "birthday_page" || $program_detail->program_type == "summer_camp"){ ?>
					<div class="request-form-container">
						<div class="request-form-header-container">
							<?php $this->load->view('includes/sidebar/bday_form_new_layout_v1', array('program_detail'=>$program_detail)); ?>
						</div>
					</div>
				  <?php } else { ?>
					 <div class="request-form-container">
						<div class="request-form-header-container">
						<?php if($program_detail->show_full_form_1 == 0){ ?>
						  <h2><?= $this->query_model->getDescReplace($program_detail->opt1_text); ?></h2>
						  <?php }else{ ?>
							 <h2>Access Our Class Schedule & Exclusive Web Offer</h2>
						  <?php } ?>
						</div>
						<script>
				   
		$(document).ready(function(){
			
			
		$('.contactFormSubmit_6').click(function(){
		
					var err = 0
					
					
					
					<?php if($program_detail->show_full_form_1 == 1){ ?>
					
					var name=$('#first_name6').val();
					//alert(name); return false;
					if(name.length == 0){
						var err = 1;
						$('#first_name6').after('<div class="reds name_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
					}else{
						if(! /\s/g.test(name)){
							var err = 1;
							$('#first_name6').after('<div class="reds name_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						}
					}
					
					/*var last_name=$('#last_name6').val();
					if(last_name.length == 0){
						var err = 1;
						$('#last_name6').after('<div class="reds last_name_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
					}*/
					
										
										
					var telephoneId = 'telephone6';
					var phoneError = 'phone_error6';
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
				<?php } ?>		
						
					
					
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
							
					
					<?php /*if($this->query_model->get_gdpr_compliant() == 1){?>
						var gdpr_compliant_id= 'gdpr_compliant_6';
						var gdpr_compliant_error= 'gdpr_compliant_error6';
						if($('#'+gdpr_compliant_id).is(":checked")){
							$('.'+gdpr_compliant_error).hide();
						}else{
							var err = 1;
							$('#'+gdpr_compliant_id).after('<div class="reds '+gdpr_compliant_error+'"><?php echo $this->query_model->getStaticTextTranslation('receiving_information'); ?></div>');
						}
					<?php } */?>

					
					if(err == 0){
						<?php if($program_detail->show_full_form_1 == 1){ ?>
							$("#form_6").attr('action','<?=base_url().$trial_offer_slug->slug?>');
						<?php }else{ ?>
								$("#form_6").attr('action','<?=base_url()?>starttrial/saveLeadsByEmails');
						<?php } ?>
						
						return true;
					} else{
						$("#form_6").attr('action','#');
						return false;
					}
			
			});
			
			
			
				
		<?php if($program_detail->show_full_form_1 == 1){ ?>
			
			$('#first_name6').keyup(function(){
					if($(this).val().length > 0){
						$('.name_error6').hide();
					} else{
						$('#first_name6').after('<div class="reds name_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						
					}
			});
			
			$('#last_name6').keyup(function(){
					if($(this).val().length > 0){
						$('.last_name_error6').hide();
					} else{
						$('#last_name6').after('<div class="reds last_name_error6"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
						
					}
			});
			
			$('#telephone6').keyup(function(){
					
				$('.phone_error6').hide();
			});
		<?php } ?>
			
			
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
				
				
			<?php /* if($this->query_model->get_gdpr_compliant() == 1){?>
				var gdpr_compliant_id= 'gdpr_compliant_6';
				var gdpr_compliant_error= 'gdpr_compliant_error6';
				$('#'+gdpr_compliant_id).click(function(){
						if($(this).is(':checked')){
							$('.'+gdpr_compliant_error).hide();
						}else{
							$('.'+gdpr_compliant_error).show();
						}
					})
			<?php } */ ?>  
		});

	</script>
			<?php 
			$emailOnlyForm1 = 0;
			/*if(!empty($program_detail) && $program_detail->show_full_form_1 == 1){
				$emailOnlyForm1 = 0;
			}*/
		  ?>
		  
		  <?php if($emailOnlyForm1 == 0){ ?>
		  <form action="#"  method="post" class="get_started_form mini_form small_mini_form custom-program-form" id="form_6">
		  <?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
          
			<div class="request-form">
		 
			
			<?php if($program_detail->show_full_form_1 == 1){ ?>
						<div class="form-group position_relative">
						<label for="first_name6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
			 <input type="text" id="first_name6" name="name" class="form-control" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>" onfocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error6" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" >			</div>
					
					<?php if($multiLocation[0]->field_value == 0){ ?>
						</div>
						<div class="request-form">
					<?php } ?>
			
			 			<div class="form-group position_relative">
						<label for="telephone6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
			<input type="text" name="phone" id="telephone6" class="form-control <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>" onfocus="this.placeholder = ''" error_class="phone_error6" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>"   >			</div>
			<?php } ?>
			
			<label for="fax6"  class="wave-d-none">fax</label>
			<input type="text" id="fax6" name="fax" class="optinfax"   placeholder="Fax Number" value="">

			
			<?php if($multiSchoolOrLocation == 1 ){ ?>
			<?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>			
			<div class="form-group position_relative">
			<label for="school_6"  class="wave-d-none">School</label>
		    <select class=" form-control" name="school_interest" id="school_6">
               <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
					<?php foreach($form_allLocations as $location): ?>
						<option  value="<?=$location->id;?>" ><?=$location->name;?> </option>
					<?php endforeach;?>   
              </select>			</div>
			 <?php } ?>
			<?php } ?>						
			<div class="form-group position_relative">
			<label for="form_email_6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
               <input type="text" class="form-control" id="form_email_6" name="form_email_2" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>">			</div>
			
			</div>
			<?php if($program_detail->show_full_form_1 == 1){ ?>
			   <?php if(!empty($twilioApi)){?>
			   <div class=" twilio_checkbox" >
				  <input type="checkbox" class="form-control" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
			   </div>
				<?php } ?>
		   <?php } ?>
		   
		   <div class="buttons request-form"> 
		   <label for="comment6"  class="wave-d-none">comment</label>
		   <input type="text" id="comment6" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
		   <label for="optincheck6"  class="wave-d-none">contact me by phone</label>
<input type="checkbox" class="optincheck" id="optincheck6" name="contact_me_by_phone" value="1">
		    <?php if($this->query_model->get_gdpr_compliant() == 1){?>
			<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
				<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
				
				<label for="gdpr_compliant_6"  class="wave-d-none">gdpr compliant</label>
			  <input type="checkbox" class="form-control" id="gdpr_compliant_6" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
		   </div>
		 <?php } ?>
		 
		  <label for="last_name6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
			 <input type="text" name="last_name" id="last_name6" class="form-control optinlastname" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>"  onfocus="this.placeholder = ''" onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>"  >
		   
					 <input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
					 <input type="hidden" name="miniform" value="true" />
					 <input type="hidden" name="program_name" value="<?= $program_detail->program; ?>" />
					 <input type="hidden" name="program_id" value="<?= $program_detail->id; ?>" />
			
					 <input type="hidden" name="program_cat_id" value="<?= $category_detail[0]->cat_id; ?>" />
					 <input type="hidden" name="send_location" value="0" />
					<!-- <input type="hidden" name="trial_offer_id" value="<?= $trial_offer_id; ?>" /> --> 
					 <input type="hidden" name="redirection_type" value="<?= $program_detail->redirection_type; ?>" />
					 <?php if($program_detail->redirection_type == "dojocart"){ ?>
						<input type="hidden" name="dojocart_id" value="<?= $program_detail->dojocart_id; ?>" />
					 <?php }elseif($program_detail->redirection_type == "third_party_url"){ ?>
						 <input type="hidden" name="third_party_url" value="<?= $program_detail->third_party_url; ?>" />
					<?php }elseif($program_detail->redirection_type == "thankyou_page"){ ?>
						 <input type="hidden" name="thankyou_page_id" value="<?= $program_detail->thankyou_page_id; ?>" />
					 <?php }else{ ?>
						<input type="hidden" name="trial_offer_id" value="<?= $program_detail->trial_offer_id; ?>" />
					 <?php } ?>
            <!-- <a href="#" class="redeem-offer">View Web Specials!</a> -->
			<label for="website6"  class="wave-d-none">website</label>			
			<input type="text" id="website6" name="website" class="optinwebsite"  placeholder="Website" value="">
			 <label for="ywedobjeo6"  class="wave-d-none">ywedobjeo</label>
			<input type="text"  class="ywedobjeo" id="ywedobjeo6" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
			<input type="hidden" name="is_unique_trial" value="<?php echo ($this->query_model->isTrialOfferUnique() == 'unique_') ? 1 : 0; ?>" />
			
			
			<button  name="submitEmail" value="submitEmail" type="submit"  class="bg-primary submit-button text-white contactFormSubmit_6  submit ">
				  <?php echo !empty($program_detail->opt1_submit_btn_text) ? $program_detail->opt1_submit_btn_text :  $this->query_model->getStaticTextTranslation('view_web_specials'); ?>
				  <i class="button-icon-right fa-angle-right fas"></i>
				</button>
			</form>
			</div>
		  <?php } ?>
				  <?php } ?>
            </div>
           
            </div>
        </div>
	
	
	</section>


<section id="new_headline" class="new_headline_section custom-swipe-box" >
<div class="container">
	<div class="program-section-separator top-svg">
		<!--<svg class="" xmlns="http://www.w3.org/2000/svg" version="1.1" width="100%" height="100" viewBox="0 0 100 100" preserveAspectRatio="none" fill="rgba(254,178,176,1)">
			<path d="M0 100 L25 2 L100 100 Z"></path>
		</svg> -->
		
		<svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="100%" height="100" viewBox="0 0 100 100" preserveAspectRatio="none">
		<defs>
			<linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="0%">
				<stop offset="0%" style="stop-color:#ff0500; stop-opacity:1" />
				<stop offset="100%" style="stop-color:#fff; stop-opacity:1" />
			</linearGradient>
		</defs>
		<path d="M0 100 L25 2 L100 100 Z" fill="url(#gradient1)"></path>
	</svg>

	</div>
    <div class="row heading_section">
      <div class="col-sm-4 single_box">
		   <h3 class="title"><?= $this->query_model->getDescReplace($program_detail->new_headline_title_1); ?></h3>
		   <p class="desc"><?= $this->query_model->getDescReplace($program_detail->new_headline_desc_1); ?></p>
	  </div>
	   <div class="col-sm-4 single_box middle_box">
		   <h3 class="title"><?= $this->query_model->getDescReplace($program_detail->new_headline_title_2); ?></h3>
		   <p class="desc"><?= $this->query_model->getDescReplace($program_detail->new_headline_desc_2); ?></p>
	   </div>
	   <div class="col-sm-4 single_box">
			<h3 class="title"><?= $this->query_model->getDescReplace($program_detail->new_headline_title_3); ?></h3>
		   <p class="desc"><?= $this->query_model->getDescReplace($program_detail->new_headline_desc_3); ?></p>
	   </div>
    </div>
	<div class="program-section-separator bottom-svg">
		<!--<svg class="" xmlns="http://www.w3.org/2000/svg" version="1.1" width="100%" height="100" viewBox="0 0 100 100" preserveAspectRatio="none" fill="rgba(253,185,208,1)">
			<path d="M-1 -1 L75 99 L101 -1 Z"></path>
		</svg>-->
			<svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="100%" height="100" viewBox="0 0 100 100" preserveAspectRatio="none">
			<defs>
				<linearGradient id="gradient1" x1="0%" y1="0%" x2="100%" y2="0%">
					<stop offset="0%" style="stop-color:#ff0500; stop-opacity:1" />
					<stop offset="100%" style="stop-color:#fff; stop-opacity:1" />
				</linearGradient>
			</defs>
			<path d="M-1 -1 L75 99 L101 -1 Z" fill="url(#gradient1)"></path>
		</svg>

	</div>
  </div>
</section>

<div class="programPageSection">
<?php if(!empty($program_detail->html_editor)){ ?>
<section id="html-row" class="section  html_editor_section">
    <div class="row">
      <div class="col-md-12  col-sm-12">
	  <?= $this->query_model->getDescReplace($program_detail->html_editor); ?>
      </div>
    </div>
</section>
<?php } ?>

<?php /*if(!empty($program_detail->question_headline)){ ?>
<section id="question" class="question_headline_section custom-swipe-box" >
<div class="container">
    <div class="row heading_section">
      <?= $this->query_model->getDescReplace($program_detail->question_headline); ?>
    </div>
  </div>
</section>
<?php }*/ ?>


<!-- <section id="mom-dad" class="white_stripe_section content-section"  style="<?php echo !empty($program_detail->white_stripe_background_color) ? 'background:'.$program_detail->white_stripe_background_color.'  !important' : ''; ?>">
        <div class="content-image">
            <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->body_image; ?>"  alt="<?= $this->query_model->getDescReplace($program_detail->body_image_alt_text); ?>">
        </div>
        <div class="content-text">
            <div class="text-box">
               <?= $this->query_model->getDescReplace($program_detail->body_title); ?>
            <?= $this->query_model->getDescReplace($program_detail->body_desc); ?>
            </div>
        </div>
    </div>
</section>-->

<section id="mom-dad"  class="container white_stripe_section welcome_text custom-swipe-box  custom-owner-section">
      <div class="owner-section">
	  <?php //$bg_overlay_color =  !empty($about_us['background_color']) ? $about_us['background_color'] : '#fff'; ?>
        <div class="owner-image" style="<?php echo !empty($program_detail->white_stripe_background_color) ? 'background:'.$program_detail->white_stripe_background_color.'  !important' : ''; ?>">
          
		   <?php if(!empty($program_detail->body_image)){ ?>
			 <img data-src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->body_image; ?>" id="reveal-image-001" class="lazyload reveal-image" alt="<?= $this->query_model->getDescReplace($program_detail->body_image_alt_text); ?>">
			 <?php }  ?>
          <div class="slideReveal-overlay"></div> 
        </div>
        <div class="owner-text-section" >
          <div class="owner-text">
            
            <div class="owner-subheader">
				<?= $this->query_model->getDescReplace($program_detail->body_title); ?>
				<?= $this->query_model->getDescReplace($program_detail->body_desc); ?>
            </div>
          </div>
        </div>
      </div>
    </section>
	


<section id="life-skills" class="pos-rel benefits_1_section custom-swipe-box"  style="background-image:url('<?php echo 'upload/programs/'.$program_detail->benefits_background_image; ?>') ; <?php echo !empty($program_detail->benefits_background_color) ? 'background:'.$program_detail->benefits_background_color.'  !important' : ''; ?>">
 <!-- <span class="overlay" style=" <?php echo !empty($program_detail->benefits_background_color) ? 'background:'.$program_detail->benefits_background_color.'  !important' : ''; ?>"></span> -->
  <div class="container small-container">
    <div class="row heading_section">
      <h2><?= $this->query_model->getDescReplace($program_detail->benefits_title); ?></h2>
	  <p><?= $this->query_model->getDescReplace($program_detail->benefits_desc); ?></p>
    
	</div>
	
	<div class="row custom-row">
		<div class="col-sm-4">
        <?php if(!empty($program_detail->benefits_image_1)){ ?>
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_image_1; ?>" class=""   alt="<?= $this->query_model->getDescReplace($program_detail->benefits_image_1_alt_text); ?>"> 
		  <?php } ?>
        <p><?= $this->query_model->getDescReplace($program_detail->benefits_headline_1); ?></p>
      </div>
      <div class="col-sm-4">
        <?php if(!empty($program_detail->benefits_image_2)){ ?>
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_image_2; ?>" class=""   alt="<?= $this->query_model->getDescReplace($program_detail->benefits_image_2_alt_text); ?>"> 
		  <?php } ?>
        <p><?= $this->query_model->getDescReplace($program_detail->benefits_headline_2); ?></p>
        
      </div>
      <div class="col-sm-4">
        <?php if(!empty($program_detail->benefits_image_3)){ ?>
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_image_3; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->benefits_image_3_alt_text); ?>"> 
		  <?php } ?>
        <p><?= $this->query_model->getDescReplace($program_detail->benefits_headline_3); ?></p>
        
      </div>
    </div>
  </div>
</section>
	<?php if(!empty($program_detail->video_title) || !empty($program_detail->youtube_video) || !empty($program_detail->vimeo_video)){ ?>
      <section class="section video_row_section" id="discover"  style="background-image:url('<?php echo 'upload/programs/'.$program_detail->video_background_image; ?>')  !important;">
         <span class="overlay" style="<?php echo !empty($program_detail->video_background_color) ? 'background:'.$program_detail->video_background_color : ''; ?>"></span>
         <div class="container small-container">
            <div class="row">
               <div class="col-md-8 col-md-push-2">
			  <?php if(!empty($program_detail->video_title)){ ?> 
			   <h2>
			   <?= $this->query_model->getDescReplace($program_detail->video_title); ?>
			   </h2>
			  <?php } ?>
			  
			   <p><?= $this->query_model->getDescReplace($program_detail->video_desc); ?></p>
				 <?php if($program_detail->video_type == 'youtube_video'){ ?>
						<?php if(!empty($program_detail->youtube_video)){ ?>
								  <div class="video-inner">
									 <iframe  height="390" src="<?php echo $this->query_model->changeVideoPathHttp($program_detail->youtube_video); ?>?rel=0&amp;controls=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen ></iframe>
									 <span class="video-overlay">
										<div class=""></div>
									 </span>
								  </div>
								   <?php } } else{ ?>
							  <?php if(!empty($program_detail->vimeo_video)){ ?>
							  <div class="video-inner">
									 <iframe  height="390" src="<?php echo $this->query_model->changeVideoPathHttp($program_detail->vimeo_video); ?>?rel=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen ></iframe>
									 <span class="video-overlay">
										<div class=""></div>
									 </span>
								  </div>
								<?php } } ?> 
                  
               </div>
            </div>
         </div>
      </section>
	<?php } ?>
<?php 
	if(!empty($allProgramRows)){
		foreach($allProgramRows as $program_row){
			
			$body_img_position = 'leftImgBox';
			$body_text_position = 'pull-right';
			if($program_row->photo_side == "right"){
				$body_img_position = 'rightImgBox';
				$body_text_position = 'pull-left';
			}
	?>
<section id="toggle-block" class="clearfix blue-bg share-section full_width_row_section custom-swipe-box">

         <div class="content-box <?= $body_text_position ?>" style="<?php echo !empty($program_row->background_color) ? 'background:'.$program_row->background_color : ''; ?>">
		<div class="text-content-box"> 
			  <h2><?= $this->query_model->getDescReplace($program_row->title); ?></h2>
			 
			  <p><?= $this->query_model->getDescReplace($program_row->description); ?></p>
		</div>
            </div>
			
            <div class="relative-block <?= $body_img_position; ?>">
                <div class="full-bg-toggle-a" style="background-image:url('<?php echo 'upload/programs/'.$program_row->photo; ?>'); ">
                   <span class="cyan-overlay"></span>
                </div>
            </div>
       <div class="clearfix"></div>
  </section>
	<?php } } ?>

  <section id="get-started"  class="pos-rel call_to_action_section custom-swipe-box"  style="background-image:url('<?php echo 'upload/programs/'.$program_detail->action_background_image; ?>')  !important;">
  <span class="overlay" style="<?php echo !empty($program_detail->action_background_color) ? 'background:'.$program_detail->action_background_color : ''; ?>"></span>
  <div class="container  small-container">
    <div class="row heading_section">
	<?php if(!empty($program_detail->action_title)){ ?>
      <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->action_title)); ?></h2>
	<?php } ?>
	  <p><?= $this->query_model->getDescReplace($program_detail->action_desc); ?></p>
	  
	</div>
	
	<div class="row custom-row">
      <div class="col-sm-4">
        <?php 
			if(!empty($program_detail->action_image_1)){ 
			$action_link_url_1 = (isset($program_detail->action_link_url_1) && !empty($program_detail->action_link_url_1)) ? $program_detail->action_link_url_1 : base_url().$trial_offer_slug->slug.'/'.$trialCatSlug;
		?>
		<a href="<?=$action_link_url_1?>">
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->action_image_1; ?>" class=""   alt="<?= $this->query_model->getDescReplace($program_detail->action_image_1_alt_text); ?>"> 
		</a>
		  <?php } ?>
		<?php if(!empty($program_detail->action_headline_1)){ ?>
			<h3><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->action_headline_1)); ?></h3>
		<?php } ?>
        <p> <?= $this->query_model->getDescReplace($program_detail->action_desc_1); ?></p>
      </div>
      <div class="col-sm-4">
        <?php 
			if(!empty($program_detail->action_image_2)){ 
				$action_link_url_2 = (isset($program_detail->action_link_url_2) && !empty($program_detail->action_link_url_2)) ? $program_detail->action_link_url_2 : base_url().$trial_offer_slug->slug.'/'.$trialCatSlug;
		?>
		<a href="<?=$action_link_url_2?>">
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->action_image_2; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->action_image_2_alt_text); ?>"> 
			 </a>
		  <?php } ?>
		  
		<?php if(!empty($program_detail->action_headline_2)){ ?>
        <h3><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->action_headline_2)); ?></h3>
		<?php } ?>
        <p> <?= $this->query_model->getDescReplace($program_detail->action_desc_2); ?></p>
      </div>
	  
	   <div class="col-sm-4">
        <?php 
			if(!empty($program_detail->action_image_3)){ 
				$action_link_url_3 = (isset($program_detail->action_link_url_3) && !empty($program_detail->action_link_url_3)) ? $program_detail->action_link_url_3 : base_url().$trial_offer_slug->slug.'/'.$trialCatSlug;
		?>
		<a href="<?=$action_link_url_3?>">
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->action_image_3; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->action_image_3_alt_text); ?>"> 
		</a>
		  <?php } ?>
		<?php if(!empty($program_detail->action_headline_3)){ ?>
        <h3><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->action_headline_3)); ?></h3>
		<?php }?>
        <p> <?= $this->query_model->getDescReplace($program_detail->action_desc_3); ?></p>
      </div>
    </div>
  </div>
</section>


<section class="difference-block headling_section custom-swipe-box" id="difference" style="background-image:url('<?php echo 'upload/programs/'.$program_detail->headling_background_image; ?>')  !important;">
         <span class="overlay" style="<?php echo !empty($program_detail->headling_background_color) ? 'background:'.$program_detail->headling_background_color : ''; ?>"></span>
         <div class="container small-container">
            <div class="row text-center">
               <div class="col-sm-12 col-md-12">
                  <div class="text-center">
                     <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->headling_title)); ?></h2>
                     <p><?= $this->query_model->getDescReplace($program_detail->headling_desc); ?></p>
                  </div>   
               </div>
			</div>
			    <div class="row custom-row text-center ">
                  <div class="col-sm-4 col-md-4">
                     <div class="block-box">
                        <p><?= $this->query_model->getDescReplace($program_detail->headling_headline_1); ?></p>
                        
                     </div>
                  </div>  
                  <div class="col-sm-4 col-md-4">
                     <div class="block-box">
                        <p><?= $this->query_model->getDescReplace($program_detail->headling_headline_2); ?></p>
                     </div>
                  </div>  
                  <div class="col-sm-4 col-md-4">
                     <div class="block-box">
                        <p><?= $this->query_model->getDescReplace($program_detail->headling_headline_3); ?></p>
                     </div>
                  </div>   
               
            </div>
         </div>
      </section>
      <section id="parents" class="text-center statistics_section custom-swipe-box"  style="background-image:url('<?php echo 'upload/programs/'.$program_detail->statistics_background_image; ?>')  !important;">
         <span class="overlay" style="<?php echo !empty($program_detail->statistics_background_color) ? 'background:'.$program_detail->statistics_background_color : ''; ?>"></span>
         <div class="container small-container">
            <div class="row heading_section">
               <div class="col-md-12 col-sm-12">
                  <div class="text-center">
					<?php if(!empty($program_detail->statistics_title)){ ?>
                     <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->statistics_title)); ?></h2>
					<?php } ?>
                     
                  </div>
               </div>
			  </div>
			 <div class="row custom-row">
                  <div class="col-sm-4">
                    <?php if(!empty($program_detail->statistics_image_1)){ ?>
					 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->statistics_image_1; ?>" class=""   alt="<?= $this->query_model->getDescReplace($program_detail->statistics_image_1_alt_text); ?>"> 
				  <?php } ?>
				  <?php if(!empty($program_detail->statistics_headline_1)){ ?>
                    <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->statistics_headline_1)); ?></h2>
				  <?php } ?>
                    <p> <?= $this->query_model->getDescReplace($program_detail->statistics_desc_1); ?></p>
                  </div>
                 <div class="col-sm-4">
                    <?php if(!empty($program_detail->statistics_image_2)){ ?>
					 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->statistics_image_2; ?>" class=""   alt="<?= $this->query_model->getDescReplace($program_detail->statistics_image_2_alt_text); ?>"> 
				  <?php } ?>
				  
				  <?php if(!empty($program_detail->statistics_headline_2)){ ?>
                    <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->statistics_headline_2)); ?></h2>
				  <?php } ?>
				  
                    <p> <?= $this->query_model->getDescReplace($program_detail->statistics_desc_2); ?></p>
                  </div>
                 <div class="col-sm-4">
                    <?php if(!empty($program_detail->statistics_image_3)){ ?>
					 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->statistics_image_3; ?>" class=""   alt="<?= $this->query_model->getDescReplace($program_detail->statistics_image_3_alt_text); ?>"> 
				  <?php } ?>
				  <?php if(!empty($program_detail->statistics_headline_3)){ ?>
                    <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->statistics_headline_3)); ?></h2>
				  <?php } ?>
                    <p> <?= $this->query_model->getDescReplace($program_detail->statistics_desc_3); ?></p>
                  </div>
                  
            </div>
			<div class="row">
				<div class="col-md-10 col-md-push-1 col-sm-12 stats">
                   <p><?= $this->query_model->getDescReplace($program_detail->statistics_desc); ?></p>
                  </div>
            </div>
         </div>
      </section>
      <section id="life-skills" class="ways sky-bg benefits_2_section custom-swipe-box" style="background-image:url('<?php echo 'upload/programs/'.$program_detail->benefits_2_background_image; ?>')  !important;<?php echo !empty($program_detail->benefits_2_background_color) ? 'background:'.$program_detail->benefits_2_background_color : ''; ?>">
        <div class="container small-container">
          <div class="row heading_section">
            <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->benefits_2_title)); ?></h2>
            <p><?= $this->query_model->getDescReplace($program_detail->benefits_2_desc); ?></p>
			</div>
			<div class="row custom-row">
            <div class="col-sm-4">
               <?php if(!empty($program_detail->benefits_2_image_1)){ ?>
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_2_image_1; ?>" class=""   alt="<?= $this->query_model->getDescReplace($program_detail->benefits_2_image_1_alt_text); ?>"> 
		  <?php } ?>
              <h3><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->benefits_2_headline_1)); ?></h3>
              <p><?= $this->query_model->getDescReplace($program_detail->benefits_2_desc_1); ?></p>
            </div>
            <div class="col-sm-4">
               <?php if(!empty($program_detail->benefits_2_image_2)){ ?>
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_2_image_2; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->benefits_2_image_2_alt_text); ?>"> 
		  <?php } ?>
              <h3><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->benefits_2_headline_2)); ?></h3>
              <p><?= $this->query_model->getDescReplace($program_detail->benefits_2_desc_2); ?></p>
            </div>
             <div class="col-sm-4">
               <?php if(!empty($program_detail->benefits_2_image_3)){ ?>
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_2_image_3; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->benefits_2_image_3_alt_text); ?>"> 
		  <?php } ?>
              <h3><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->benefits_2_headline_3)); ?></h3>
              <p><?= $this->query_model->getDescReplace($program_detail->benefits_2_desc_3); ?></p>
            </div>
          </div>
        </div>
      </section>
<!-- features program section -->
<section id="ata-ad" class="white_stripe_2_section custom-swipe-box">
  <div class="container small-container">
    <div class="row">
      <div class="col-md-12">
         <?php if(!empty($program_detail->white_stripe2_image)){ ?>
			 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->white_stripe2_image; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->white_stripe2_image_alt_text); ?>"> 
		  <?php } ?>
        <?= $this->query_model->getDescReplace($program_detail->white_stripe2_desc); ?>
      </div>
    </div>
  </div>
</section>
<?php 
if(!empty($allLittleProgramRows)){
		foreach($allLittleProgramRows as $program_row){
			$class1 = '';
				$class2 = '';
			if($program_row->photo_side == "right"){
				$class1 = ' col-md-push-8';
				$class2 = '  col-md-pull-4';
			}
?>
<section id="" class="cyan-bg little_row_section custom-swipe-box"  style="background:<?php echo !empty($program_row->background_color) ? $program_row->background_color : '#e6e6ed'; ?>">
  <div class="container small-container">
    <div class="row">
      <div class="col-md-10 col-md-push-1">
        <div class="row custom-row">
          <div class="col-md-4 img-over <?= $class1; ?>">
            <img src="<?php echo 'upload/programs/'.$program_row->photo; ?>" style="top:<?php echo !empty($program_row->img_top_spacing) ? $program_row->img_top_spacing : 0; ?>px;" alt="<?= $this->query_model->getDescReplace($program_row->photo_alt_text); ?>">
          </div>
          <div class="col-md-8 <?= $class2; ?>">
            <div class="text-block">
			<!--- commented by dev -->
           <!--<h2> -->
			<?= $this->query_model->getDescReplace($program_row->title); ?>
			<!--</h2>-->
            <p><?= $this->query_model->getDescReplace($program_row->description); ?></p>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php } }?>

	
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

	  
<?php if(!empty($allProgramFaqs)){ ?>
  <section id="faq" class="faq_section custom-swipe-box">
       <div class="container small-container">
         <div class="row">
          <div class="col-md-12 text-center">
            <h2><?php  !empty($program_detail->faqs_h2_text) ? $this->query_model->getDescReplace($program_detail->faqs_h2_text) : $this->query_model->getStaticTextTranslation('frequently_asked_questions'); ?></h2>
          </div>
		</div>  
		  <?php foreach($allProgramFaqs as $faq){ ?>
		  <div class="row single_faq_row">
           <div class="col-md-6 col-sm-6">
             <div class="faq-left">
               <h3><label><?= $this->query_model->getDescReplace($faq->title); ?></label></h3>
              <?= $this->query_model->getDescReplace($faq->description); ?>

             </div>
            
           </div>
           <div class="col-md-6 col-sm-6">
            
              <div class="faq-right">
               <h3><label><?= $this->query_model->getDescReplace($faq->title_2); ?></label></h3>
               <?= $this->query_model->getDescReplace($faq->description_2); ?>

             </div>
           </div>
		  </div>
		  <?php } ?>  
         
       </div>
     </section>
<?php } ?>

<section id="get-started" class="gift benefits_3_section custom-swipe-box" style="background-image:url('<?php echo 'upload/programs/'.trim($program_detail->benefits_3_background_image); ?>')  !important;">
<span class="overlay" style="<?php echo !empty($program_detail->benefits_3_background_color) ? 'background:'.$program_detail->benefits_3_background_color : ''; ?>"></span>
  <div class="container small-container">
    <div class="row">
      <div class="col-sm-12 heading_section">
	  <?php if(!empty($program_detail->benefits_3_title)){ ?>
        <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->benefits_3_title)); ?></h2>
	  <?php } ?>
         <p><?= $this->query_model->getDescReplace($program_detail->benefits_3_desc); ?></p>
      </div>
      </div>
	<div class="row custom-row">
       <div class="col-sm-4 nopadding">
		   <?php if(!empty($program_detail->benefits_3_image_1)){ ?>
		   <a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
		 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_3_image_1; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->benefits_3_image_1_alt_text); ?>"> 
		 </a>
	  <?php } ?>
	  
	  <?php if(!empty($program_detail->benefits_3_headline_1)){ ?>
		  <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->benefits_3_headline_1)); ?></h2>
	  <?php } ?>
		 </div>
		 <div class="col-sm-4 nopadding">
		   <?php if(!empty($program_detail->benefits_3_image_2)){ ?>
		   <a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
		 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_3_image_2; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->benefits_3_image_2_alt_text); ?>"> 
		 </a>
	  <?php } ?>
	  
	   <?php if(!empty($program_detail->benefits_3_headline_2)){ ?>
		  <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->benefits_3_headline_2)); ?></h2>
	   <?php } ?>
	   
		 </div>
		 
		 <div class="col-sm-4 nopadding">
		   <?php if(!empty($program_detail->benefits_3_image_3)){ ?>
		   <a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
		 <img src="<?php echo base_url(); ?>upload/programs/<?= $program_detail->benefits_3_image_3; ?>" class=""  alt="<?= $this->query_model->getDescReplace($program_detail->benefits_3_image_3_alt_text); ?>"> 
		 </a>
	  <?php } ?>
	  
	  <?php if(!empty($program_detail->benefits_3_headline_3)){ ?>
		  <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($program_detail->benefits_3_headline_3)); ?></h2>
	  <?php } ?>
		 </div>
		 
		 
    </div>
  </div>
</section>
</div>

	  
	  
	 <div class="bg-gray center-content container pt-2 optin-form-section mobile-hidden program_trial_bottom_form"  id="about-trial-form">
	  <div class="request-form-container">
		<div class="request-form-header-container">
		  <h2>
		  <?php if(!empty($program_detail->opt_2_title)){
			  $this->query_model->getDescReplace($program_detail->opt_2_title);
		  }else{ 
				$this->query_model->getDescReplace($program_detail->program);
				echo ' '.$this->query_model->getStaticTextTranslation('exclusive_web_offer');
		  } ?>
		  </h2>
		  
		  <h2> <?php if(!empty($program_detail->opt_2_text)) { $this->query_model->getDescReplace($program_detail->opt_2_text);  } else { echo $this->query_model->getStaticTextTranslation('act_now'); }?> </h2>
		  
		</div>
		<div class="homepage-form-container">
	  <?php 
		$emailOnlyForm2 = 1;
		if(!empty($program_detail) && $program_detail->show_full_form_2 == 1){
			$emailOnlyForm2 = 0;
		}
	  ?>
	  <?php if($emailOnlyForm2 == 1){ ?>
	  
	  
				   <script>
				   
		$(document).ready(function(){
			
			
		$('.contactFormSubmit_7').click(function(){
		
					var err = 0
					
					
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
					<?php } */ ?>
					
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
					if($(this).val().length == 0 || emailfilter.test($("#form_email_7").val()) == false){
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
	<form action="#"  method="post" class="get_started_form mini_form small_mini_form" id="form_7">
	<?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
           <div class="request-form">  
				  <?php if($multiSchoolOrLocation == 1 ){ ?>
			<?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
				<div class="form-group position_relative">
				<label for="school_7"  class="wave-d-none">School</label>
				<select class="form-control" name="school_interest" id="school_7">
				   <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
						<?php foreach($form_allLocations as $location): ?>
							<option  value="<?=$location->id;?>" ><?=$location->name;?> </option>
						<?php endforeach;?>   
				  </select>
				 </div>
			 <?php } ?>
			<?php } ?>
			
				<div class="form-group position_relative">
					<label for="form_email_7" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
                     <input type="text" class="form-control" id="form_email_7" name="form_email_2" placeholder="<?php echo $this->query_model->getStaticTextTranslation('enter_your_email_address'); ?>">
				</div>
			
			</div>
			<div class="buttons request-form">	
			
			<label for="last_name_7" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
			<input type="text"  name="last_name" id="last_name_7" class="optinlastname" placeholder="Last Name" value="">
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
					 <input type="hidden" name="program_name" value="<?= $program_detail->program; ?>" />
						 <input type="hidden" name="program_id" value="<?= $program_detail->id; ?>" />
			
					 <input type="hidden" name="program_cat_id" value="<?= $category_detail[0]->cat_id; ?>" />
					 <!--<input type="hidden" name="trial_offer_id" value="<?= $trial_offer_id; ?>" /> -->
					 <input type="hidden" name="redirection_type" value="<?= $program_detail->redirection_type; ?>" />
					 <?php if($program_detail->redirection_type == "dojocart"){ ?>
						<input type="hidden" name="dojocart_id" value="<?= $program_detail->dojocart_id; ?>" />
					 <?php }elseif($program_detail->redirection_type == "third_party_url"){ ?>
						 <input type="hidden" name="third_party_url" value="<?= $program_detail->third_party_url; ?>" />
					<?php }elseif($program_detail->redirection_type == "thankyou_page"){ ?>
						 <input type="hidden" name="thankyou_page_id" value="<?= $program_detail->thankyou_page_id; ?>" />
					 <?php }else{ ?>
						<input type="hidden" name="trial_offer_id" value="<?= $program_detail->trial_offer_id; ?>" />
					 <?php } ?>
					 
					 <input type="hidden" name="is_unique_trial" value="<?php echo ($this->query_model->isTrialOfferUnique() == 'unique_') ? 1 : 0; ?>" />
					 
					 <label for="website_7"  class="wave-d-none">website</label>
					 <input type="text" id="website_7" name="website" class="optinwebsite"  placeholder="Website" value="">
					 
					  <label for="ywedobjeo_7"  class="wave-d-none">ywedobjeo</label>
						<input type="text"  class="ywedobjeo" id="ywedobjeo_7" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
                     
					 
					 
					 <button class="bg-primary submit-button text-white contactFormSubmit_7" name="submitEmail" value="submitEmail" type="submit" ><?php echo $gdpr_compliant_submit_btn_text; ?>
									  <i class="button-icon-right fa-angle-right fas"></i>
									 </button> 
					 
                  </div>
			  </form>
				  
	  <?php } else{ ?>
	  

            <script>
		$(document).ready(function(){
			
			
		$('.contactFormSubmit1').click(function(){
		
					var err = 0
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
          <div class="form-group position_relative  " >
		  <label for="first_name1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
              <input type="text" id="first_name1" name="name" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>"
                            onfocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error1" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" >
             </div>
           
            <div class="form-group position_relative  " >
			<label for="form_email1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
              <input type="text" name="form_email_2" id="form_email1" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>"
                            onfocus="this.placeholder = ''" onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('email'); ?>'"  
                            >
            </div>
            <div class="form-group position_relative  " >
			
			<label for="telephone1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
			<input type="text" name="phone" id="telephone1" class="contact-form-line  <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>"
                            onfocus="this.placeholder = ''"  error_class="phone_error1" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>" 
                            >
			
            </div>
			  
			  

            <?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
		    <div class="form-group position_relative  " >
			<label for="school1"  class="wave-d-none">School</label>
              <select class="locationBox contact-form-line" name="school_interest" id="school1">
               <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
					<?php foreach($form_allLocations as $location): ?>
						<option  value="<?=$location->id;?>" ><?=$location->name;?> </option>
					<?php endforeach;?>   
              </select>
             </div>
			 <?php } ?>
			 </div>
			 
			<div class="buttons request-form">
			  <?php if(!empty($twilioApi)){?>
			   <div class="form-group position_relative  twilio_checkbox" >
                  <input type="checkbox" class="" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
               </div>
			   <?php } ?>
			   
			   
			   <input type="text" name="last_name" id="last_name1" class="contact-form-line optinlastname" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>"  onfocus="this.placeholder = ''" onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>"
                            >
			   <label for="fax1"  class="wave-d-none">fax</label>
			  <input type="text" id="fax1" name="fax" class="optinfax"   placeholder="Fax Number" value="">
			   <label for="comment1"  class="wave-d-none">comment</label>
			   <input type="text" id="comment1" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
			   <label for="optincheck1"  class="wave-d-none">contact me by phone</label>
<input type="checkbox" class="optincheck" id="optincheck1" name="contact_me_by_phone" value="1">
			   <?php if($this->query_model->get_gdpr_compliant() == 1){?>
					<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
						<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
						
						<label for="gdpr_compliant"  class="wave-d-none">gdpr compliant</label>
					  <input type="checkbox" class="form-control" id="gdpr_compliant_1" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
				   </div>
				 <?php } ?>
			   
            
				<input type="hidden" name="miniform" value="true" />
				<label for="website1"  class="wave-d-none">website</label>
				<input type="text" id="website1" name="website" class="optinwebsite"  placeholder="Website" value="">
				 <label for="ywedobjeo1"  class="wave-d-none">ywedobjeo</label>
				<input type="text"  class="ywedobjeo" id="ywedobjeo1" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
				<input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
				<input type="hidden" name="program_name" value="<?= $program_detail->program; ?>" />

				<input type="hidden" name="program_cat_id" value="<?= $category_detail[0]->cat_id; ?>" />
				<!-- <input type="hidden" name="trial_offer_id" value="<?= $trial_offer_id; ?>" /> -->
				<input type="hidden" name="redirection_type" value="<?= $program_detail->redirection_type; ?>" />
					 <?php if($program_detail->redirection_type == "dojocart"){ ?>
						<input type="hidden" name="dojocart_id" value="<?= $program_detail->dojocart_id; ?>" />
					 <?php }elseif($program_detail->redirection_type == "third_party_url"){ ?>
						 <input type="hidden" name="third_party_url" value="<?= $program_detail->third_party_url; ?>" />
					<?php }elseif($program_detail->redirection_type == "thankyou_page"){ ?>
						 <input type="hidden" name="thankyou_page_id" value="<?= $program_detail->thankyou_page_id; ?>" />
					 <?php }else{ ?>
						<input type="hidden" name="trial_offer_id" value="<?= $program_detail->trial_offer_id; ?>" />
					 <?php } ?>
					 
					 <input type="hidden" name="is_unique_trial" value="<?php echo ($this->query_model->isTrialOfferUnique() == 'unique_') ? 1 : 0; ?>" />
              
			  <button  name="submitEmail" value="<?php echo $this->query_model->getStaticTextTranslation('submit'); ?>" type="submit"  class="bg-primary submit-button text-white contactFormSubmit1  submit ">
				 <?php echo $this->query_model->getStaticTextTranslation('submit'); ?>
				  <i class="button-icon-right fa-angle-right fas"></i>
				</button>
				
          </div>
         
        </form>
	  <?php } ?>
	 </div>
  </div>
</div>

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

<script src="js/new/jquery-1.11.0.js"></script>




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
			
	
	/*$.each($('.custom-swipe-box,#program-list-details .program-inner-list'), function() {
        setTimeout(() => {
            const $elements = {
                h1: $(this).find('h1'),
                h3: $(this).find('h3'),
                h2: $(this).find('h2'),
                p: $(this).find('p'),
                //imageOverlay: $(this).find('.slideReveal-overlay'),
                //image: $(this).find('.reveal-image')
            };

            $.each($elements, function(_, $element) {
                if (!$element.hasClass('visible')) {
                    $element.addClass('visible');
                }
            });
        }, 500);
    });*/
	
})

$(document).ready(function() {
    // Function to handle the visibility toggle
    const handleVisibility = (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const $element = $(entry.target);
                const $elements = {
                    h1: $element.find('h1'),
                    h2: $element.find('h2'),
                    h3: $element.find('h3'),
                    p: $element.find('p'),
                    image: $element.find('.image-effect'),
					imageOverlay: $(this).find('.owner-section .slideReveal-overlay'),
                    // Uncomment if you need these
                    // imageOverlay: $element.find('.slideReveal-overlay'),
                    // image: $element.find('.reveal-image')
                };

                $.each($elements, function(_, $el) {
                    if (!$el.hasClass('visible')) {
                        $el.addClass('visible');
                    }
                });

                // Stop observing after it has become visible
                observer.unobserve(entry.target);
            }
        });
    };

    // Create the Intersection Observer
    const observer = new IntersectionObserver(handleVisibility, {
        root: null, // Use the viewport as the root
        threshold: 0.1 // Trigger when 10% of the element is visible
    });

    // Observe each target element
    $('.custom-swipe-box, #program-list-details .program-inner-list').each(function() {
        observer.observe(this);
    });
});

</script>


<!--<script src="js/new/jquery.maskedinput.js"></script>
<script type="text/javascript">
jQuery(function($){
   $(".phone_number").mask("999-999-9999",{placeholder:""});
});
</script>-->
<?php $this->load->view('includes/footer'); ?> 

<?php $forms = array('opt_in_form','contact_us_form');
echo $this->query_model->getGoogleCaptchaScript($forms); ?>