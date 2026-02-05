<?php 
	$phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); 
	$getPhoneNumberClass = $this->query_model->getPhoneNumberClass(); 

	$multiSchoolOrLocation = $this->query_model->checkMultiSchoolOrLocationIsOn();

	/*** getting gdpr text **/
	$gdprCompliantText = $this->query_model->getGdprCompliantText();
	$gdpr_compliant_txt1 = (isset($gdprCompliantText['gdpr_compliant_txt1'])) ? $gdprCompliantText['gdpr_compliant_txt1'] : '';
	$gdpr_compliant_txt2 = (isset($gdprCompliantText['gdpr_compliant_txt2'])) ? $gdprCompliantText['gdpr_compliant_txt2'] : '';
	$gdpr_compliant_submit_btn_text = (isset($gdprCompliantText['gdpr_compliant_submit_btn_text'])) ? $gdprCompliantText['gdpr_compliant_submit_btn_text'] : '';
	
	$web_settings = $this->query_model->getbyTable("tblsite");
	$web_settings = $web_settings[0];
	
	$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
	$form_allLocations = $this->query_model->getFormAllLocations();
	
	//$mainLocation = $this->query_model->getMainLocation("tblcontact");
 ?>
 
 <script>
         $(document).ready(function(){
         		
         $('.contactCustomFormSubmit1').click(function(){
         
         			var err = 0
         			var name=$('#contct_first_name1').val();
         			//alert(name); return false;
         			if(name.length == 0){
         				var err = 1;
         				$('#contct_first_name1').after('<div class="reds contct_name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
         			}else{
						if(! /\s/g.test(name)){
							var err = 1;
							$('#contct_first_name1').after('<div class="reds contct_name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
						}
					}
         			
         			/*var last_name=$('#last_name1').val();
         			if(last_name.length == 0){
         				var err = 1;
         				$('#last_name1').after('<div class="reds last_name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
         			}*/
         			
         			/*var telephone=$('#telephone1').val();
         			<?php if($web_settings->phone_required == 1 ){ ?>
                                                       <?php if($web_settings->international_phone_fields != 1){ ?>
         				if(telephone.length <= 11 || telephone.length == 0){
         					var err = 1;
         					$('#telephone1').after('<div class="reds phone_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
         					
         				} 
                           <?php } } ?> */
         			var telephoneId = 'contct_telephone1';
         			var phoneError = 'contct_phone_error1';
         			var telephone=$('#'+telephoneId).val();
         			<?php 
            if($web_settings->international_phone_fields != 1){
            	if($web_settings->phone_required == 1){ ?>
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
            	if($web_settings->phone_required == 1){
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
         			var email=$('#contct_form_email1').val();
         			if(email.length == 0 || emailfilter.test($("#contct_form_email1").val()) == false){
         				var err = 1;
         				$('#contct_form_email1').after('<div class="reds contct_email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
         			}else{
	
						var email_resp = checkEmailAddressIsValid(email); 
						if(email_resp == 1){
							var err = 1;
							$('#contct_form_email1').after('<div class="reds contct_email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}
					}
         			//school1
         			
         			<?php if($multiLocation[0]->field_value == 1 ){ ?>
         			var school=$('#contct_school1').val();
         			if(school == '' || school == null){
         				var err = 1;
         				$('#contct_school1').after('<div class="reds contct_school_name_error1"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
         			}
         			<?php } ?>
         			
         			var message=$('#contct_message1').val();
         			//alert(name); return false;
         			if(message.length == 0){
         				var err = 1;
         				$('#contct_message1').after('<div class="message_error contct_message_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_message'); ?></div>');
         			}
					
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
         			
         			
         			//alert(err); return false;
         			if(err == 0){
         				return true;
         			} else{
         				return false;
         			}
         	
         	});
         	
         	
         	$('#contct_first_name1').keyup(function(){
         			if($(this).val().length > 0){
         				$('.contct_name_error1').hide();
         			} else{
         				$('#contct_first_name1').after('<div class="reds contct_name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
         				
         			}
         	});
         	
         	$('#contct_last_name1').keyup(function(){
         			if($(this).val().length > 0){
         				$('.contct_last_name_error1').hide();
         			} else{
         				$('#contct_last_name1').after('<div class="reds contct_last_name_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
         				
         			}
         	});
         	
         	
         
         	$('#contct_telephone1').keyup(function(){
         			/*if($(this).val().length <= 11){
         				
         				<?php if($web_settings->phone_required == 0){ ?>
         					if($(this).val().length == 0){
         						$('.phone_error1').hide();
         					}else{
                                                                    <?php if($web_settings->international_phone_fields == 1){ ?>
                                                                       $('.phone_error1').hide();
                                                                   <?php  }else{ ?>
         						$('#telephone1').after('<div class="reds phone_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
                                                                   <?php  } ?>
         					}
         				<?php }else{ ?>
                                                                    <?php if($web_settings->international_phone_fields == 1){ ?>
                                                                       $('.phone_error1').hide();
                                                                   <?php  }else{ ?>
         						$('#telephone1').after('<div class="reds phone_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
         				 <?php  } ?>
                                                       <?php } ?>
         				
         			}
         			
         			if($(this).val().length == 12){
         				$('.phone_error1').hide();
         				
         			} */
         			
         			$('.contct_phone_error1').hide();
         	});
         	
         	
         	$('#contct_form_email1').keyup(function(){
         			
					var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
					var email=$('#contct_form_email1').val();
					if($(this).val().length == 0 || emailfilter.test($("#contct_form_email1").val()) == false){
						$('#contct_form_email1').after('<div class="reds contct_email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
					} else{
						var email_resp = checkEmailAddressIsValid(email); 
						//alert(email_resp); 
						if(email_resp == 1){
							$('#contct_form_email1').after('<div class="reds contct_email_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
						}else{
							$('.contct_email_error1').hide();
						}
						
					}
         	});
         	
         	<?php if($multiLocation[0]->field_value == 1 ){ ?>
         	$('#contct_school1').change(function(){
         			if($(this).val() != ''){
         				$('.contct_school_name_error1').hide();
         			} else{
         				$('.contct_school_name_error1').show();
         				$('#contct_school1').after('<div class="reds contct_school_name_error1"><?php echo $this->query_model->getStaticTextTranslation('select_your_location'); ?></div>');
         				
         			}
         	});
         	<?php } ?>
         	
         	$('#contct_message1').keyup(function(){
         			if($(this).val().length > 0){
         				$('.contct_message_error1').hide();
         			} else{
         				$('#contct_message1').after('<div class="message_error contct_message_error1"><?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?></div>');
         				
         			}
         	});
			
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
	  
 <form class="contact-form content_contact_form" action="contactus/send" method="post" >
		<?php echo $this->query_model->getCaptchaInputFields('contact_us_form'); ?>
         <input type="hidden" name="hid_location" value="<?= !empty($contactDetail) ? $contactDetail->id : '' ?>" />
         <div class="message">
            <div id="alert"></div>
         </div>
         <div class="form-group" style="position:relative;">
			<label for="first_name1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
            <input type="text" name="name" id="contct_first_name1"  class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>" onFocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error1" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" >
            <span class="fa fa-user form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span> 
         </div>
         <div class="form-group optinlastname" style="position:relative;" >
			<label for="last_name1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
            <input type="text" name="last_name" id="contct_last_name1" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>" onFocus="this.placeholder = ''"  onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error1" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>" >
            <span class="fa fa-user form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span> 
         </div>
         <div class="form-group"  style="position:relative;">
			<label for="telephone1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
            <input type="text" name="phone"id="contct_telephone1" class="contact-form-line <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>" onFocus="this.placeholder = ''"  error_class="phone_error1" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>" >
            <span class="fa fa-phone form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span> 
         </div>
		 
		 <label for="fax1" class="wave-d-none">fax</label>
		 <input type="text" id="fax1" name="fax" class="optinfax"   placeholder="Fax Number" value="">
         <div class="form-group" style="position:relative;">
			<label for="form_email1" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
            <input type="email"  name="form_email_2" id="contct_form_email1"  class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>" onFocus="this.placeholder = ''" onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('email'); ?>'">
            <span class="fa fa-envelope form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span> 
         </div>
		 <?php if($multiLocation[0]->field_value == 1 ){ ?>
         <div class="form-group" style="position:relative;">
            
			<label for="school1"  class="wave-d-none">School</label>
            <select class="locationBox contact-form-line getContactPageUrl" id="contct_school1" name="school">
               <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
               <?php foreach($form_allLocations as $location): ?>
               <option  value="<?=$location->name;?>" <?php if(isset($page_type) && $page_type == "contact" && $contactDetail->id == $location->id){ echo 'selected=selected'; }?> slug="<?=$location->slug;?>"><?=$location->name;?> </option>
               <?php endforeach;?>   
            </select>
            
            <span class="fa fa-map-marker form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span> 
         </div>
		 <?php } ?>
         <div class="form-group"  style="position:relative;"> 
			<span class="site_theme_text fa fa-comment form-control-feedback move_input_icon" aria-hidden="true"></span>
            <label for="message1"  class="wave-d-none">message</label>
			<textarea  name="message" id="contct_message1" class="contact-form-area" placeholder="<?php echo $this->query_model->getStaticTextTranslation('message'); ?>" onFocus="this.placeholder = ''" onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('message'); ?>'"></textarea>
         </div>
		 
		 <label for="comment1"  class="wave-d-none">School</label>
		<input type="text" id="comment1" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
		
		<label for="optincheck_1"  class="wave-d-none">contact_me_by_phone</label>
<input type="checkbox" class="optincheck" name="contact_me_by_phone" id="optincheck_1" value="1">
				
		 <?php if(!empty($twilioApi)){?>
		<div  class="form-group" style="position:relative;"> 
		   <div class=" twilio_checkbox" >
			  <input type="checkbox" class="contact-form-line" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
		   </div>
		 </div>
		 <?php } ?>
		 
		  <?php if($this->query_model->get_gdpr_compliant() == 1){?>
		   <div  class="form-group" style="position:relative;">
			<div class="email_optin_gdpr_compliant_checkbox" >
				<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
				
				<label for="gdpr_compliant_1"  class="wave-d-none">gdpr_compliant</label>
				<input type="checkbox" class="form-control" id="gdpr_compliant_1" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
		   </div>
		   </div>
		 <?php } ?>
		   
		   
		<input type="hidden" value="" name='email' id='email' class="submit button" style="display:none" />
		<label for="website_1"  class="wave-d-none">website</label>
		<input type="text" id="website_1" name="website" class="optinwebsite"  placeholder="Website" value="">

		<label for="ywedobjeo_1"  class="wave-d-none">ywedobjeo</label>
		<input type="text"  class="ywedobjeo" id="ywedobjeo_1" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
         <?php  
			if(isset($page_type) && $page_type == "contact"){
				$contact_page_slug = $this->query_model->getConatctPageSlug($contactDetail->id);
			}else{
				$contact_page_slug = $this->query_model->getConatctPageSlug();
			}
			
			?>
         <input type="hidden" class="conatct_page_url" name="page_url" value="<?php echo !empty($contact_page_slug) ? $contact_page_slug : '/'; ?>" />
		<input type="submit" value="<?php echo $this->query_model->getStaticTextTranslation('send_message'); ?>" class="btn button--primary contactCustomFormSubmit1">
		
</form>
		
