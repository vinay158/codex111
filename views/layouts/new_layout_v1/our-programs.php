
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


<style type="text/css">
	
	.programPageSection {
    display: flex;
    flex-direction: column;
	width:100%;
}
<?php if(!empty($allProgramSections)){
	foreach($allProgramSections as $program_section){
?>
.programPageSection > .<?php echo $program_section->section ?> {order: <?php echo $program_section->pos ?>; display: <?php echo ($program_section->published == 1) ? 'block' : 'none'; ?>; } 
<?php 
	}
} ?>

	</style>

	
<!--<div class="mobile-contact">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 text-center"> <span class="no title-p"> <?= $category_detail->cat_name; ?></span>
        <div class="row">
          <?php if($site_settings[0]->hide_window != 'hide'): ?>
            <div class="col-xs-6 row-btn"> 
			<a class="btn btn-theme"  href="<?php echo $this->query_model->getTrialOfferUrl($site_settings[0]->url_call_to_action); ?>" target="<?php if($site_settings[0]->window == 'new'): echo '_blank'; endif; ?>"> 
			<?php $this->query_model->getStrReplace($site_settings[0]->call_to_action); ?></a> 
			</div>
			<?php endif; ?>
		  <div class="col-xs-6 row-btn"> 
		   <?php if($multiLocation[0]->field_value == 1 ){ ?>
				<a class="btn btn-theme" href="javascript:void(0);"  target="_blank"> <i class="fa fa-map-marker"> </i><?php echo ' '.count($allLocations).' '.$this->query_model->getStaticTextTranslation('locations'); ?></a>
			<?php } else{ ?>
		  <a class="btn btn-theme" href="<?php echo  $this->query_model->getFindUs($mainLocation[0]->address,$mainLocation[0]->suite,$mainLocation[0]->city,$mainLocation[0]->state,$mainLocation[0]->zip); ?>"  target="_blank"> <i class="fa fa-map-marker"></i> <?php echo $this->query_model->getStaticTextTranslation('find_us'); ?> </a>
		   <?php } ?>
		   </div>
        </div>
      </div>
      <div class="clearfix"></div>
    </div>
  </div>
</div> -->
<section id="program-main" class="program-trial-form program-header program_cat_trial_top_form"  style="background-image:url('<?php echo 'upload/program_category/'.$category_detail->background_image; ?>')  !important;" >
<span class="overlay" style=" <?php echo !empty($category_detail->background_color) ? 'background:'.$category_detail->background_color.'  !important' : ''; ?>"></span>

 <div class="left-column"> 
	<?php if(!empty($category_detail->header_photo)){ ?>
	  <img src="<?php echo base_url(); ?>upload/program_category/<?= $category_detail->header_photo; ?>" class="img-responsive" alt="<?= $this->query_model->getDescReplace($category_detail->header_photo_alt_text); ?>"> 
	  <?php } else { ?>
	  	&nbsp;
	  <?php } ?>
</div>

<div class="right-column"> 
			
            <div class="program-header-content-text custom-swipe-box"> 
                <h2><?= $this->query_model->getDescReplace($category_detail->header_title); ?></h2>
               
			    <div class="subheading"> <?= $this->query_model->getDescReplace($category_detail->header_desc); ?></div>
            </div>
            <div class="container">
                <div class="bottom-triangle"></div>
            </div>
            <div class="program-header-content-form"> 
			
				<div class="request-form-container">
						<div class="request-form-header-container">
						  
						<?php if($category_detail->show_full_form_1 == 0){ ?>
						  <h3><?= $this->query_model->getDescReplace($category_detail->opt1_text); ?></h3>
						<?php }else{ ?>
						<h2>Access Our Class Schedule & Exclusive Web Offer</h2>
						  <?php } ?>
						</div>
					<div class="homepage-form-container">	
						 <script>
				   
		$(document).ready(function(){
			
			
		$('.contactFormSubmit_6').click(function(){
		
					var err = 0
					
					<?php if($category_detail->show_full_form_1 == 1){ ?>
					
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
					<?php }*/ ?>

					
					if(err == 0){
						<?php if($category_detail->show_full_form_1 == 1){ ?>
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
			
			
		<?php if($category_detail->show_full_form_1 == 1){ ?>
			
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
				
			<?php /*if($this->query_model->get_gdpr_compliant() == 1){?>
				var gdpr_compliant_id= 'gdpr_compliant_6';
				var gdpr_compliant_error= 'gdpr_compliant_error6';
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
			<?php 
			$emailOnlyForm1 = 0;
			/*if(!empty($category_detail) && $category_detail->show_full_form_1 == 1){
				$emailOnlyForm1 = 0;
			}*/
		  ?>
		  <?php if($emailOnlyForm1 == 0){ ?>
		  <form action="#"  method="post" class="get_started_form mini_form small_mini_form custom-program-form" id="form_6">
			<?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
			<div class="request-form">
			
			<?php if($category_detail->show_full_form_1 == 1){ ?>
						<div class="form-group position_relative">
						<label for="first_name6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
			 <input type="text" id="first_name6" name="name" class="form-control" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>" onfocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error6" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" >			</div>
			 
			 			<div class="form-group position_relative">
						<label for="telephone6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
			<input type="text" name="phone" id="telephone6" class="form-control <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>" onfocus="this.placeholder = ''" error_class="phone_error6" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>"   >			</div>
			<?php } ?>
			
						<div class="form-group position_relative">
						<label for="form_email_6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
               <input type="text" class="form-control" id="form_email_6" name="form_email_2" placeholder="<?php echo $this->query_model->getStaticTextTranslation('enter_your_email_address'); ?>">			</div>
			
			   
			 <?php //if($this->query_model->showProgramsListOnFroms() == 1){
					$programsArr =  $this->query_model->programsListOnFromDropdowns($category_detail->cat_id); 
						if(!empty($programsArr)){
			?>			<div class="form-group position_relative">
			<label for="program_id6"  class="wave-d-none">Program</label>
				<select class="form-control cat_form_program_dropdown" name="program_id" id="program_id6" number="1">
					 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
					 <?php foreach($programsArr as $program): ?>
					 <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
					 <?php endforeach;?>   
				  </select>
		 </div>
		 <?php } //}  ?>
		 
			<?php if($multiSchoolOrLocation == 1 ){ ?>
			<?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>			<div class="form-group position_relative">
			<label for="school_6"  class="wave-d-none">School</label>
		    <select class=" form-control cat_form_location_dropdown cat_location_dropdown_1" name="school_interest" id="school_6" >
               <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
					<?php foreach($form_allLocations as $location): ?>
						<option  value="<?=$location->id;?>" ><?=$location->name;?> </option>
					<?php endforeach;?>   
              </select>			</div>
			 <?php } ?>
			<?php } ?>
			 
			   
			 </div>
		
			<div class="buttons request-form"> 		
			<?php if($category_detail->show_full_form_1 == 1){ ?>
			   <?php if(!empty($twilioApi)){?>
			   <div class=" twilio_checkbox" >
				  <input type="checkbox" class="form-control" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
			   </div>
				<?php } ?>	
		   <?php } ?>
		   
		   <label for="fax6"  class="wave-d-none">fax</label>
			<input type="text" id="fax6" name="fax" class="optinfax"   placeholder="Fax Number" value="">

			 <label for="last_name6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
			 <input type="text" name="last_name" id="last_name6" class="form-control optinlastname" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>"  onfocus="this.placeholder = ''" onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>"  >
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
		   
					 <input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
					 <input type="hidden" name="miniform" value="true" />
					 <input type="hidden" name="category_name" value="<?= $category_detail->cat_name; ?>" />
					 <input type="hidden" name="send_location" value="0" />
					 <input type="hidden" name="program_cat_id" value="<?= $category_detail->cat_id; ?>" />
					 <label for="website6"  class="wave-d-none">website</label>
					 <input type="text" id="website6" name="website" class="optinwebsite"  placeholder="Website" value="">
					  <label for="ywedobjeo6"  class="wave-d-none">ywedobjeo</label>
<input type="text"  class="ywedobjeo" id="ywedobjeo6" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
					 
					 <input type="hidden" name="redirection_type" value="<?= $category_detail->redirection_type; ?>" />
					 <?php if($category_detail->redirection_type == "dojocart"){ ?>
						<input type="hidden" name="dojocart_id" value="<?= $category_detail->dojocart_id; ?>" />
					 <?php }elseif($category_detail->redirection_type == "third_party_url"){ ?>
						 <input type="hidden" name="third_party_url" value="<?= $category_detail->third_party_url; ?>" />
					 <?php }elseif($category_detail->redirection_type == "thankyou_page"){ ?>
						 <input type="hidden" name="thankyou_page_id" value="<?= $category_detail->thankyou_page_id; ?>" />
					 <?php }else{ ?>
						<input type="hidden" name="trial_offer_id" value="<?= $category_detail->trial_offer_id; ?>" />
					 <?php } ?>
					 
					<input type="hidden" name="is_unique_trial" value="<?php echo ($this->query_model->isTrialOfferUnique() == 'unique_') ? 1 : 0; ?>" />
					
            
            <!-- <a href="#" class="redeem-offer">View Web Specials!</a> -->
			
			<button  name="submitEmail" value="submitEmail" type="submit"  class="bg-primary submit-button text-white contactFormSubmit_6  submit ">
				  <?php echo !empty($category_detail->opt1_submit_btn_text) ? $category_detail->opt1_submit_btn_text : $this->query_model->getStaticTextTranslation('view_web_specials'); ?>
				  <i class="button-icon-right fa-angle-right fas"></i>
				</button>
			</div>
			</form>
		  <?php } ?>

					</div>
					</div>
				</div>
			</div>
		</section>
					


<div class="programPageSection">

<section id="program-top" class="white_stripe_section">

 <div class="container small-container">
	<div class="row">
	   <div class="col-md-12 col-sm-12">
		<h2><?= $this->query_model->getDescReplace($category_detail->body_title); ?></h2>
        <p><?= $this->query_model->getDescReplace($category_detail->body_desc); ?></p>
		<?php if($category_detail->video_type == 'youtube_video'){ ?>
		<?php if(!empty($category_detail->youtube_video)){ ?>
				  <div class="video-inner">
					 <iframe  height="510" src="<?php echo $this->query_model->changeVideoPathHttp($category_detail->youtube_video); ?>?rel=0&amp;controls=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen ></iframe>
					 <span class="video-overlay">
						<div class=""></div>
					 </span>
				  </div>
				   <?php } } else{ ?>
			  <?php if(!empty($category_detail->vimeo_video)){ ?>
			  <div class="video-inner">
					 <iframe  height="390" src="<?php echo $this->query_model->changeVideoPathHttp($category_detail->vimeo_video); ?>?rel=0&amp;showinfo=0&amp;autoplay=0" frameborder="0" allowfullscreen ></iframe>
					 <span class="video-overlay">
						<div class=""></div>
					 </span>
				  </div>
				<?php } } ?> 
		  
	   </div>
	</div>
 </div>
</section>


<?php 
		if(!empty($programCatRows)){
				foreach($programCatRows as $program_cat_row){
					
					$body_img_position = 'leftImgBox';
					$body_text_position = 'pull-right';
					if($program_cat_row->photo_side == "right"){
						$body_img_position = 'rightImgBox';
						$body_text_position = 'pull-left';
					}
					
		?>			

					
				
				<section id="toggle-block" class="clearfix blue-bg share-section full_width_row_section custom-swipe-box">

					 <div class="content-box <?= $body_text_position ?>">
					 
					   <h2><?= $this->query_model->getDescReplace($program_cat_row->title); ?></h2>
						<p><?= $this->query_model->getDescReplace($program_cat_row->description); ?></p>
						<?php if(!empty($program_cat_row->button_text) && !empty($program_cat_row->button_url)){ ?>
						 <a href="<?php echo $program_cat_row->button_url; ?>" class="btn-theme"><?php echo $program_cat_row->button_text; ?> <i class="fa fa-angle-right"></i></a>
						<?php } ?>
						</div>
						
						<div class="relative-block <?= $body_img_position; ?>">
							<div class="full-bg-toggle-a" style="background-image:url('<?php echo 'upload/program_category/'.$program_cat_row->photo; ?>')  !important;">
							   <span class="cyan-overlay"></span>
							</div>
						</div>
				   <div class="clearfix"></div>
			  </section>
			  
		
		<?php } } ?>
	  

  <section class="section images_text_section custom-swipe-box" id="get-started">
         <div class="container  small-container">
            <div class="row heading_section">
               <div class="col-md-12 col-sm-12 text-center">
                 <?= $this->query_model->getDescReplace($category_detail->img_text_headline); ?>
               </div>
              
            </div>
            <div class="row bod steps text-center custom-row">
                  <div class="col-md-4 col-sm-4">
                     <div class="icon">
                        <?php if(!empty($category_detail->img_text_image_1)){ ?>
						<a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
						 <img src="<?php echo base_url(); ?>upload/program_category/<?= $category_detail->img_text_image_1; ?>" class=""  alt="<?= $this->query_model->getDescReplace($category_detail->img_text_image_1_alt_text); ?>">
						</a>
					  <?php } ?>
                     </div>
                     <h3><?= $this->query_model->getDescReplace($category_detail->img_text_title_1); ?> </h3>
                     <p><?= $this->query_model->getDescReplace($category_detail->img_text_desc_1); ?></p>
                  </div>
                  <div class="col-md-4 col-sm-4">
                     <div class="icon">
                        <?php if(!empty($category_detail->img_text_image_2)){ ?>
						<a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
						 <img src="<?php echo base_url(); ?>upload/program_category/<?= $category_detail->img_text_image_2; ?>" class="" alt="<?= $this->query_model->getDescReplace($category_detail->img_text_image_2_alt_text); ?>"> 
						 </a>
					  <?php } ?>
                     </div>
                     <h3><?= $this->query_model->getDescReplace($category_detail->img_text_title_2); ?> </h3>
                     <p><?= $this->query_model->getDescReplace($category_detail->img_text_desc_2); ?></p>
                  </div>
                  <div class="col-md-4 col-sm-4">
                     <div class="icon">
                        <?php if(!empty($category_detail->img_text_image_3)){ ?>
						<a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
						 <img src="<?php echo base_url(); ?>upload/program_category/<?= $category_detail->img_text_image_3; ?>" class=""  alt="<?= $this->query_model->getDescReplace($category_detail->img_text_image_3_alt_text); ?>"> 
						 </a>
					  <?php } ?>
                     </div>
                     <h3><?= $this->query_model->getDescReplace($category_detail->img_text_title_3); ?> </h3>
                     <p><?= $this->query_model->getDescReplace($category_detail->img_text_desc_3); ?></p>
                  </div>
            </div>
         </div>
      </section>
<?php 
	if(!empty($programs)){
		$p = 1;
		foreach($programs as $program){
			$backgroundClass = 'gray-bg';
			$imageBoxClass = 'pull-left';
			$contentBoxClass = 'pull-right';
			$programalternating = '';
			if($p % 2 == 0){
				//$programalternating = ' hidden-md hidden-lg';
				$programalternating = '';
				$backgroundClass = 'white-bg';
				$imageBoxClass = 'pull-right';
				$contentBoxClass = 'pull-left';
			}	
?>
<section  id="<?php echo  str_replace(' ','-',trim($program->program)); ?>" class="<?= $backgroundClass; ?> program_listing_section   custom-swipe-box">
  <div class="container small-container">
    <div class="row">
      <div class="col-md-12">
        <div class="row custom-row">
          <div class="col-md-4  <?= $imageBoxClass ?>">
          	<div class="programs-img-over">
            <?php if(!empty($program->program_cat_image)){ ?>
				<img src="<?php echo base_url(); ?>upload/programs/<?=$program->program_cat_image;?>" class="image-effect" style="top:<?php echo !empty($program->program_cat_img_top_spacing) ? $program->program_cat_img_top_spacing.'px' : '';?>" alt="<?= $this->query_model->getDescReplace($program->program_cat_image_alt_text); ?>">
			<?php } ?>
          </div>
          </div>
          <div class="col-md-8 <?= $contentBoxClass ?>">
            <div class="programs-text-block">
            <h2><?= $this->query_model->getStrReplace($program->program); ?></h2>
           <?php if(!empty($program->ages)){  ?> <h3><?php echo $this->query_model->getStaticTextTranslation('ages'); ?>
: <?= $this->query_model->getStrReplace($program->ages); ?></h3><?php } ?>
            <p><?= $this->query_model->getDescReplace($program->program_cat_summary); ?></p>
            <div class="program-btn-block">
              
			  <?php if($program->show_learn_more == 1){ ?>
		 <?php 
		 			$program_url = '';
						if($program->landing_checkbox == 1){
							if(!empty($program->landing_program)){
								$program_url = $program->landing_program;
							}elseif(!empty($program->landing_page_url)){
								$program_url = $program->landing_page_url;
							}
						}else{
							$program_url = base_url().$program_slug.'/'.$category_detail->cat_slug.'/'.$program->program_slug;
						}
		 ?>
		
		  <a class="load-more custom-btn" href="<?php echo $program_url; ?>"><?php echo $this->query_model->getStaticTextTranslation('learn_more'); ?></a> 
		 <?php } ?>
		   <?php if($program->receive_class_button == 1){ ?>
		  <a href="<?php echo $program->receive_button_link ?>" class="follow-btn custom-btn"><?= $this->query_model->getDescReplace($program->receive_button_text); ?></a> 
                  <?php } ?>
              
            </div>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?php $p++; } } ?>

<section id="get-started" class="gift call_to_action_section custom-swipe-box"  style="background-image:url('<?php echo 'upload/program_category/'.$category_detail->action_background_image; ?>')  !important;">
<span class="overlay" style=" <?php echo !empty($category_detail->action_background_color) ? 'background:'.$category_detail->action_background_color : ''; ?>"></span>
  <div class="container small-container">
    <div class="row heading_section">
      <div class="col-sm-12">
        <h2><?= $this->query_model->getDescReplace($category_detail->action_title); ?></h2>
        <p><?= $this->query_model->getDescReplace($category_detail->action_desc); ?></p>
      </div>
      </div>
	 <div class="row custom-row">
      <div class="col-sm-4">
	  <?php if(!empty($category_detail->action_image_1)){ ?>
	  <a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
         <img src="<?php echo base_url(); ?>upload/program_category/<?= $category_detail->action_image_1; ?>" class=""  alt="<?= $this->query_model->getDescReplace($category_detail->action_image_1_alt_text); ?>"> 
		 </a>
	  <?php } ?>
        <h2><?= $this->query_model->getDescReplace($category_detail->action_headline_1); ?></h2>
      </div>
      <div class="col-sm-4">
        <?php if(!empty($category_detail->action_image_2)){ ?>
		  <a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
         <img src="<?php echo base_url(); ?>upload/program_category/<?= $category_detail->action_image_2; ?>" class=""  alt="<?= $this->query_model->getDescReplace($category_detail->action_image_2_alt_text); ?>">
		</a>		 
	  <?php } ?>
        <h2><?= $this->query_model->getDescReplace($category_detail->action_headline_2); ?></h2>
      </div>
      <div class="col-sm-4">
        <?php if(!empty($category_detail->action_image_3)){ ?>
		  <a href="<?=base_url().$trial_offer_slug->slug.'/'.$trialCatSlug?>">
         <img src="<?php echo base_url(); ?>upload/program_category/<?= $category_detail->action_image_3; ?>" class=""   alt="<?= $this->query_model->getDescReplace($category_detail->action_image_3_alt_text); ?>"> 
		 </a>
	  <?php } ?>
        <h2><?= $this->query_model->getDescReplace($category_detail->action_headline_3); ?></h2>
      </div>
    </div>
  </div>
</section>
</div>


<div class="bg-gray center-content container pt-2 optin-form-section mobile-hidden program_cat_trial_bottom_form"  id="about-trial-form">
	  <div class="request-form-container">
			<div class="request-form-header-container">
			  <h2>
				  <?php if(!empty($category_detail->opt_2_title)){
					  $this->query_model->getDescReplace($category_detail->opt_2_title);
				  }else{ 
						$this->query_model->getDescReplace($category_detail->cat_name);
						echo ' '.$this->query_model->getStaticTextTranslation('exclusive_web_offer');
				  } ?>
				  </h2>
                  <h2> <?php if(!empty($category_detail->opt_2_text)) { $this->query_model->getDescReplace($category_detail->opt_2_text);  } else { echo $this->query_model->getStaticTextTranslation('act_now'); }?> </h2>
			</div>
		<div class="homepage-form-container">
		
		
	  <?php 
		$emailOnlyForm2 = 1;
		if(!empty($category_detail) && $category_detail->show_full_form_2 == 1){
			$emailOnlyForm2 = 0;
		}
	  ?>
	  <?php if($emailOnlyForm2 == 1){ ?>
	  
	  
				   <script>
				   
		$(document).ready(function(){
			
			
		$('.contactFormSubmit_7').click(function(){
		
					var err = 0
					
					
				//	var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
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
						var gdpr_compliant_id= 'gdpr_compliant_6';
						var gdpr_compliant_error= 'gdpr_compliant_error6';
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
			<?php } */?>   
							
							
		});

	</script>
	<form action="#"  method="post" class="get_started_form mini_form small_mini_form" id="form_7">
	<?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
                 <div class="request-form">
				
					<?php //if($this->query_model->showProgramsListOnFroms() == 1){
							$programsArr =  $this->query_model->programsListOnFromDropdowns($category_detail->cat_id); 
								if(!empty($programsArr)){
					?>
					<div class="form-group position_relative">
						<select class="form-control cat_form_program_dropdown" name="program_id" id="" number="2">
							 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
							 <?php foreach($programsArr as $program): ?>
							 <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
							 <?php endforeach;?>   
						  </select>
					</div>
				 <?php } //}  ?>				
				  <?php if($multiSchoolOrLocation == 1 ){ ?>
			<?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
			<div class="form-group position_relative">
				<label for="school_7"  class="wave-d-none">School</label>
				<select class=" form-control cat_form_location_dropdown cat_location_dropdown_2" name="school_interest" id="school_7">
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
					 <input type="hidden" name="category_name" value="<?= $category_detail->cat_name; ?>" />
           
					  <input type="hidden" name="program_cat_id" value="<?= $category_detail->cat_id; ?>" />
					
					  <input type="hidden" name="redirection_type" value="<?= $category_detail->redirection_type; ?>" />
					 <?php if($category_detail->redirection_type == "dojocart"){ ?>
						<input type="hidden" name="dojocart_id" value="<?= $category_detail->dojocart_id; ?>" />
					 <?php }elseif($category_detail->redirection_type == "third_party_url"){ ?>
						 <input type="hidden" name="third_party_url" value="<?= $category_detail->third_party_url; ?>" />
					 <?php }elseif($category_detail->redirection_type == "thankyou_page"){ ?>
						 <input type="hidden" name="thankyou_page_id" value="<?= $category_detail->thankyou_page_id; ?>" />
					 <?php }else{ ?>
						<input type="hidden" name="trial_offer_id" value="<?= $category_detail->trial_offer_id; ?>" />
					 <?php } ?>
					 <input type="hidden" name="is_unique_trial" value="<?php echo ($this->query_model->isTrialOfferUnique() == 'unique_') ? 1 : 0; ?>" />
					 
					 <label for="website_7"  class="wave-d-none">website</label>
					 <input type="text" id="website_7" name="website" class="optinwebsite"  placeholder="Website" value="">
					 
					  <label for="ywedobjeo_7"  class="wave-d-none">ywedobjeo</label>
						<input type="text"  class="ywedobjeo" id="ywedobjeo_7" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
                     
					 
					 <button  name="submitEmail" value="<?php echo $this->query_model->getStaticTextTranslation('submit'); ?>" type="submit"  class="bg-primary submit-button text-white contactFormSubmit_7  submit ">
				 <?php echo $gdpr_compliant_submit_btn_text; ?>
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
					var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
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
			<?php } */?> 
			
			
		});

	</script>
         <form action="<?=base_url().$trial_offer_slug->slug?>"  method="post" class="get_started_form mini_form_2">
		 <?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
		 <div class="request-form">
          <div class="form-group position_relative   " >
			<label for="first_name1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
              <input type="text" id="first_name1" name="name" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>"
                            onfocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error1" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" ></div>
         
            <div class="form-group position_relative   " >
			<label for="form_email1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
              <input type="text" name="form_email_2" id="form_email1" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>"
                            onfocus="this.placeholder = ''" onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('email'); ?>'"  
                            > </div>
            <div class="form-group position_relative   " >
			
			<label for="telephone1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
			<input type="text" name="phone" id="telephone1" class="contact-form-line  <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>"
                            onfocus="this.placeholder = ''"  error_class="phone_error1" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>" 
                            >
			 </div>
			
			  
			 <?php //if($this->query_model->showProgramsListOnFroms() == 1){
					
						$programsArr =  $this->query_model->programsListOnFromDropdowns($category_detail->cat_id); 
							if(!empty($programsArr)){
					?>
					<div class="form-group position_relative   " >
					<label for="program_id1"  class="wave-d-none">Program</label>
					<select class="contact-form-line cat_form_program_dropdown" name="program_id" id="program_id1" number="3">
						 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
						 <?php foreach($programsArr as $program): ?>
						 <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
						 <?php endforeach;?>   
					  </select>
					</div>
				<?php } //} ?>
				
            <?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
		    <div class="form-group position_relative   " >
			<label for="school1"  class="wave-d-none">School</label>
              <select class="locationBox cat_form_location_dropdown cat_location_dropdown_3 contact-form-line" name="school_interest" id="school1">
               <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
					<?php foreach($form_allLocations as $location): ?>
						<option  value="<?=$location->id;?>" ><?=$location->name;?> </option>
					<?php endforeach;?>   
              </select></div>
			 <?php } ?>
		</div>
		<div class="buttons request-form">	 
			 <?php if(!empty($twilioApi)){?>
			   <div class="inline_mid_form twilio_checkbox" >
                  <input type="checkbox" class="" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
               </div>
			   <?php } ?>
			   <label for="comment1"  class="wave-d-none">comment</label>
			   <input type="text" id="comment1" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
			     <label for="fax1"  class="wave-d-none">fax</label>
			  <input type="text" id="fax1" name="fax" class="optinfax"   placeholder="Fax Number" value="">

			   <label for="optincheck1"  class="wave-d-none">contact me by phone</label>
<input type="checkbox" class="optincheck" id="optincheck1" name="contact_me_by_phone" value="1">
			   <?php if($this->query_model->get_gdpr_compliant() == 1){?>
					<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
						<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
						
						<label for="gdpr_compliant_1"  class="wave-d-none">gdpr compliant</label>
					  <input type="checkbox" class="form-control" id="gdpr_compliant_1" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
				   </div>
				 <?php } ?>
				 
			 <label for="last_name1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
              <input type="text" name="last_name" id="last_name1" class="contact-form-line optinlastname" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>"
                            onfocus="this.placeholder = ''" onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>"
                            >   
           
				<input type="hidden" name="miniform" value="true" />
				<label for="website1"  class="wave-d-none">website</label>
               <input type="text" id="website1" name="website" class="optinwebsite"  placeholder="Website" value="">
			   
			    <label for="ywedobjeo1"  class="wave-d-none">ywedobjeo</label>
<input type="text"  class="ywedobjeo" id="ywedobjeo1" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
				<input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
				<input type="hidden" name="category_name" value="<?= $category_detail->cat_name; ?>" />
				<input type="hidden" name="program_cat_id" value="<?= $category_detail->cat_id; ?>" />
				
				 <input type="hidden" name="redirection_type" value="<?= $category_detail->redirection_type; ?>" />
					 <?php if($category_detail->redirection_type == "dojocart"){ ?>
						<input type="hidden" name="dojocart_id" value="<?= $category_detail->dojocart_id; ?>" />
					 <?php }elseif($category_detail->redirection_type == "third_party_url"){ ?>
						 <input type="hidden" name="third_party_url" value="<?= $category_detail->third_party_url; ?>" />
					 <?php }elseif($category_detail->redirection_type == "thankyou_page"){ ?>
						 <input type="hidden" name="thankyou_page_id" value="<?= $category_detail->thankyou_page_id; ?>" />
					 <?php }else{ ?>
						<input type="hidden" name="trial_offer_id" value="<?= $category_detail->trial_offer_id; ?>" />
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
	
$(window).load(function(){
	$('.cat_form_location_dropdown').attr('disabled',true);
})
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
			
			
			$('.cat_form_program_dropdown').change(function(){
				var program_id = $(this).val();
				var number = $(this).attr('number');
				if(program_id != '' || program_id != null){
					$.ajax({

						url : '<?php echo base_url("site/get_location_ids_by_program_id"); ?>',
							type : 'POST',
							dataType :'json',
							data :{program_id:program_id},
							success:function(data){
								if(data != ''){
									//alert($(this).closest('div').attr('class'));
									$('.cat_location_dropdown_'+number).empty();
									
									$('.cat_location_dropdown_'+number).append('<option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>');
									$.each(data, function(index, element) {
										$('.cat_location_dropdown_'+number).append('<option value="'+element.id+'">'+element.name+'</option>');
									});
									
									$('.cat_location_dropdown_'+number).removeAttr('disabled');
								}
							}

					});
				}
				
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
					img: $element.find('.image-effect'),
                    custom_btn: $element.find('.custom-btn'),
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

})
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
