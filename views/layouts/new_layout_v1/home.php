<?php $this->load->view('includes/header'); ?>
<?php $this->load->view('includes/header/masthead'); ?>

<?php   
$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');
 ?>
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
   ?>
<!-- Header Carousel -->
<?php 
   $site_settings = $this->query_model->getbyTable("tblsite");
   $mainLocation = $this->query_model->getMainLocation("tblcontact");
   ?>
<style type="text/css">
   .homePageSection {
   display: flex;
   flex-direction: column;
   width:100%;
   }
   <?php if(!empty($allHomepageSections)){
      foreach($allHomepageSections as $program_section){
		if($program_section->section == "advertisements" || $program_section->section == "our_locations"){
			
	?>
	.homePageSection > .<?php echo $program_section->section ?> {order: <?php echo $program_section->pos ?>; display: <?php echo ($program_section->published == 1) ? 'flex' : 'none'; ?>; } 
	<?php }else{ ?>
		
   .homePageSection > .<?php echo $program_section->section ?> {order: <?php echo $program_section->pos ?>; display: <?php echo ($program_section->published == 1) ? 'block' : 'none'; ?>; } 
		<?php 
				}
			}
		  } 
		?>
</style>


  
 <!-- BKG Wrapper -->
 <?php if($is_mobile_and_tablet == 1){ ?>
	</div>	
	</div>	
	<div
      class="background-wrapper mb-0 pb-0"
      style="background: #fff 0 0 / cover fixed"
    >
     
      <div class="container">
 <?php  } ?>
         <!-- Featured Programs -->
		<?php if(!empty($featuredprograms)){ ?>
        <section class="card-container featured_programs">
        <?php 
			$featureProData = array();
			  $i = 1;
			  foreach($featuredprograms as $featuredprogram){
				if($i <= 3){
					$base_url = base_url();
					$featured_pro_url = '';
					if($featuredprogram->custom_url_checkbox == 1){
						$featured_pro_url = $featuredprogram->custom_url;
					}else{
						if($featuredprogram->p_type == 'program'){	
							if($featuredprogram->program_id == 0)
								{
									$featured_pro_url = str_replace('http://','https://',$featuredprogram->program_category_url);
								} else{
									$featured_pro_url = str_replace('http://','https://',$featuredprogram->program_url);
								}
							if (preg_match('/^https?:\/\//', $featured_pro_url)) {	
								$path = parse_url($featured_pro_url, PHP_URL_PATH);
								$query = parse_url($featured_pro_url, PHP_URL_QUERY);
								if ($query) {
									$path .= '?' . $query;
								}
								$path = ltrim($path, '/');
								$featured_pro_url = base_url().$path;
							}
						} else{
							$featured_pro_url = $featuredprogram->url;
						}
					}
					
					$featureProData[$i]['title'] = $featuredprogram->program_title;
					$featureProData[$i]['description'] = $featuredprogram->program_description;
					$featureProData[$i]['featured_pro_url'] = $featured_pro_url;
					
			  ?>
			<div class="card single_featured_program">
				<div class="card-inner">
				  <div class="card-front delay-0">
					<img src="<?= str_replace(array('_thumb.jpg','thumb/'),array('.jpg',''),$featuredprogram->photo_thumb_layout_v1)?>" alt="<?php $this->query_model->getStrReplace($featuredprogram->image_alt); ?>" />
					<div class="title-box">
					  <h3><?php echo $this->query_model->getStrReplace($featuredprogram->program_title) ?></h3>
					  <p><?php echo $this->query_model->getStrReplace($featuredprogram->program_description) ?></p>
					</div>
				  </div>
				  <div class="card-back">
					<img src="<?= str_replace(array('_thumb.jpg','thumb/'),array('.jpg',''),$featuredprogram->photo_thumb_layout_v1)?>" alt="<?php $this->query_model->getStrReplace($featuredprogram->image_alt); ?>" />
					<div class="title-box"><?php $this->query_model->getStrReplace($featuredprogram->program_title); ?></div>
					<div class="rating-stars">
					  <i class="fa fa-star" aria-hidden="true"></i>
					  <i class="fa fa-star" aria-hidden="true"></i>
					  <i class="fa fa-star" aria-hidden="true"></i>
					  <i class="fa fa-star" aria-hidden="true"></i>
					  <i class="fa fa-star" aria-hidden="true"></i>
					</div>
					<div class="ages">Ages <?php $this->query_model->getStrReplace($featuredprogram->program_description); ?></div>
					<div class="description">
					 <?php 
					  $summary=str_ireplace('<p>','',$featuredprogram->summary);
					  $summary=str_ireplace('</p>','',$summary); 
					  $this->query_model->getDescReplace($summary);
					  ?>
					  <!--<ul>
						<li>courtesy</li>
						<li>respect</li>
						<li>discipline</li>
					  </ul>-->
					</div>
					<button  class="featured-button" ><a href="<?php echo $featured_pro_url; ?>" >Learn how it works<?php //echo $this->query_model->getStaticTextTranslation('learn_more'); ?></a></button>
				  </div>
				</div>
			  </div>
			<?php } $i++;  }  ?>   
			</section>
		

        <!-- Featured Programs Desktop Title -->
        <div class="lg-container">
          <div class="card-title-container">
			<?php 
				if(!empty($featureProData)){ 
					foreach($featureProData as $feature_program){
						
			?>
				<div class="card-title">
				  <a href="<?php echo $feature_program['featured_pro_url']; ?>">
					<h3><?php $this->query_model->getStrReplace($feature_program['title']); ?></h3>
					<p class="text-primary">Ages <?php $this->query_model->getStrReplace($feature_program['description']); ?></p>
				  </a>
				</div>
				<?php } }  ?>
          </div>
        </div>
		<?php } ?>
      </div>
    </div>
	
	
	
    <!-- Red Stripe -->
    <div class="bg-primary red-stripe">
      <div class="slideReveal-overlay"></div>
    </div>
<div class="homePageSection">
    <!-- Text Section 1 -->
	<?php 
		$mission_statement_content = $this->query_model->getBySpecific('tbl_homepage_mission_statement','id',1);
		if(isset($mission_statement_content) && $mission_statement_content[0]->is_display == 1){
	?>
    <div class="bg-white container mission_statement">
      <div
        class="bottom-triangle center-content text-center text-section-1-container"
      >
        <div class="text-section-box">
          <h2>
            <?php $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($mission_statement_content[0]->title)); ?>
          </h2>
          <?php $this->query_model->getDescReplace($mission_statement_content[0]->description); ?>
        </div>
      </div>
    </div>
	<?php } ?>

 
    <!-- Form 1 -->
    <div class="bg-gray center-content container pt-2 optin-form-section" style="order: 1;">
      <div class="request-form-container">
        <div class="request-form-header-container">
          <h2><?php $this->query_model->getDescReplace($homePageEmailOption[0]->title);  ?></h2>
		  <p><?php $this->query_model->getDescReplace($homePageEmailOption[0]->text);  ?></p>
        </div>
        <div class="homepage-form-container">
		 <?php 
			   $emailOnlyForm1 = 1;
			   if(!empty($homePageEmailOption) && $homePageEmailOption[0]->show_full_form == 1){
				$emailOnlyForm1 = 0;
			   }
				?>
			<?php if($emailOnlyForm1 == 1){ ?>
				<script>
				  $(document).ready(function(){
					
					  $('.contactFormSubmit_6').click(function(){
					  
								var err = 0;
								
								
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
							//alert(email_resp); 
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
		 <form action="#"  method="post" id="form_6">
		 
		<?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
      <!--<div class="search-box <?php if($multiSchoolOrLocation == 1 && $multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ echo 'multi-search-box'; } ?>">-->
		
		
		<?php 
			$homeMiniForm = array();
			if($multiSchoolOrLocation == 1){ 
				if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ 
					$homeMiniForm[] = 'location';
				}
			 }
			 
			if($this->query_model->showProgramsListOnFroms() == 1){
				$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
				if(!empty($programsArr)){
					$homeMiniForm[] = 'program';
				} 
			}
		?>
		
		<?php 
			$email_single_input_cls = "";
			if($multiSchoolOrLocation == 1 && $multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1 && $this->query_model->showProgramsListOnFroms() == 1){
				$email_single_input_cls = "single_input_row-old";
			}elseif($multiLocation[0]->field_value == 0 && $this->query_model->showProgramsListOnFroms() == 0){
				$email_single_input_cls = "single_input_row-old";
			}
		?>
		
		<div class="request-form">
		<div class="form-group position_relative  <?php echo $email_single_input_cls; ?> <?php //echo !empty($homeMiniForm) ? 'col-md-6 col-md-offset-3' : 'col-md-12';  ?>">
			 
			 <label for="form_email_6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
			 <input type="text" class="form-control <?php echo ($this->query_model->get_gdpr_compliant() == 0) ? 'email_with_button' : ''; ?>" id="form_email_6" name="form_email_2" placeholder="<?php echo $this->query_model->getStaticTextTranslation('enter_your_email_address'); ?>">
		</div> 		
		
		
		
		<?php if($multiSchoolOrLocation == 1){ ?>
		
			<?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
			<div class="form-group position_relative <?php //echo (!empty($homeMiniForm) && count($homeMiniForm) == 1) ? 'col-md-6 col-md-offset-3' : 'col-md-6';  ?>">
				<label for="school_6"  class="wave-d-none">School</label>
                <select class="form-control form_location_dropdown" name="school_interest" id="school_6" number="1">
                     <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
                     <?php foreach($form_allLocations as $location): ?>
                     <option  value="<?=$location->id;?>" <?php //if($mainLocation[0]->id == $location->id){ echo 'selected=selected'; }?>><?=$location->name;?> </option>
                     <?php endforeach;?>   
                  </select>
			</div>
			
               <?php } ?>
		<?php } ?>
		 <?php if($this->query_model->showProgramsListOnFroms() == 1){
					$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
							if(!empty($programsArr)){	
			?>
			<div class="form-group position_relative <?php //echo (!empty($homeMiniForm) && count($homeMiniForm) == 1) ? 'col-md-6 col-md-offset-3' : 'col-md-6';  ?>">
				<label for="program_id_6"  class="wave-d-none">Program</label>
				<select class="form-control form_program_dropdown program_dropdown_1" name="program_id" id="program_id_6">
                     <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
                     <?php foreach($programsArr as $program): ?>
                     <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
                     <?php endforeach;?>   
                  </select>
			</div>
			
		 <?php } }  ?>
		 
		 </div>
		
		<div class="buttons request-form">   
		 <label for="last_name_6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
		 <input type="text" id="last_name_6"  name="last_name" class="optinlastname"   placeholder="Last Name" value="">
		
		
		
		
		<label for="fax_6"  class="wave-d-none">fax</label>
		<input type="text" id="fax_6" name="fax" class="optinfax"  placeholder="Fax Number" value="">
        
		 <?php if(!empty($twilioApi)){?>
		   <div class=" twilio_checkbox email_optin_twilio_checkbox" >
			  <input type="checkbox" class="form-control" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
		   </div>
		   <?php } ?>
		   
		   <?php if($this->query_model->get_gdpr_compliant() == 1){?>
			<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
				<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
				<label for="gdpr_compliant_6"  class="wave-d-none">gdpr_compliant</label>
				<input type="checkbox" class="form-control" id="gdpr_compliant_6" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
            
		   </div>
		 <?php } ?>
		 
		 <label for="comment_6"  class="wave-d-none">comment</label>
		 <input type="text" id="comment_6" name="comment" class="optincomment"  placeholder="Write your comment here..." value="">
		 
		 <label for="optincheck_6"  class="wave-d-none">contact_me_by_phone</label>
		 <input type="checkbox" class="optincheck" id="optincheck_6" name="contact_me_by_phone" value="1">
		   
         <input type="hidden" name="page_url" value="/" />
         <input type="hidden" name="send_location" value="0" />
         <input type="hidden" name="miniform" value="true" />
		  <label for="website_6"  class="wave-d-none">website</label>
		  <input type="text" id="website_6" name="website" class="optinwebsite" placeholder="Website" value="">
		  
		    <label for="ywedobjeo_6"  class="wave-d-none">ywedobjeo</label>
		<input type="text"  class="ywedobjeo" id="ywedobjeo_6" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>" placeholder="Serial Number"/>
        <!-- <button class="btn-red contactFormSubmit_6" name="submitEmail" value="submitEmail" type="submit" ><?php echo $gdpr_compliant_submit_btn_text; ?></button>-->
		 <button  name="submitEmail" value="submitEmail" type="submit"  class="bg-primary submit-button text-white contactFormSubmit_6">
		  <?php echo $gdpr_compliant_submit_btn_text; ?>
		  <i class="button-icon-right fa-angle-right fas"></i>
		</button>
		</div> 
      <!--</div>-->
   </form>
		  
			<?php }else{ ?>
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
						//alert(email); return false;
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
			<form action="<?=base_url().$trial_offer_slug->slug?>"  method="post" >
			<div class="request-form">
				<div class="form-group position_relative" >
				<label for="first_name" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
                  <input type="text" id="first_name" name="name" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>" onfocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" >
                  <!--<span class="fa fa-user form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span>-->
               </div>
			   
               <div class="form-group  position_relative" >
				   <label for="form_email" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
                  <input type="email" name="form_email_2" id="form_email" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>" onfocus="this.placeholder = ''" onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('email'); ?>'"  >
                  <!--<span class="fa fa-envelope form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span>--> 
               </div>
               <div class="form-group  position_relative <?php echo ($multiLocation[0]->field_value == 0 && $this->query_model->showProgramsListOnFroms() == 0) ? '' : ''; ?>" >
					<label for="telephone" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
                  <input type="text" name="phone" id="telephone" class="contact-form-line <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>" onfocus="this.placeholder = ''" error_class="phone_error" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>"   >
                  <!--<span class="fa fa-phone form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span>--> 
               </div>
			   
			    
			 
               <?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
               <div class="form-group  position_relative" >
					<label for="school"  class="wave-d-none">School</label>
                  <select class="locationBox contact-form-line form_location_dropdown" name="school_interest" id="school" number="2">
                     <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_location'); ?></option>
                     <?php foreach($form_allLocations as $location): ?>
                     <option  value="<?=$location->id;?>" <?php //if($mainLocation[0]->id == $location->id){ echo 'selected=selected'; }?>><?=$location->name;?> </option>
                     <?php endforeach;?>   
                  </select>
                  <!--<span class="fa fa-map-marker form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span>--> 
               </div>
               <?php } ?>
			   
			   <?php if($this->query_model->showProgramsListOnFroms() == 1){
					
						$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
							if(!empty($programsArr)){
					?>
					<div class="form-group  position_relative <?php echo ($multiLocation[0]->field_value == 1) ? '' : ''; ?>" >
					<label for="program_id"  class="wave-d-none">Program</label>
					<select class="contact-form-line form_program_dropdown program_dropdown_2" name="program_id" id="program_id">
						 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
						 <?php foreach($programsArr as $program): ?>
						 <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
						 <?php endforeach;?>   
					  </select>
					</div>
				<?php } } ?>
			</div>
		<!--	<fieldset>
				<legend style="display:none">Your address</legend>-->
			   <?php if(!empty($twilioApi)){?>
			   <div class=" twilio_checkbox" >
                  <input type="checkbox" class="" name="twilio_checkbox" value="1"> <?php echo $twilioApi->checkbox_text ?>
               </div>
			   <?php } ?>
			<div class="buttons request-form">   
			    <?php if($this->query_model->get_gdpr_compliant() == 1){?>
				
					<div class="gdpr_checkbox gdpr_compliant_checkbox" >
						<input type="hidden" name="ip_address" id="ia" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
					
					<label for="gdpr_compliant"  class="wave-d-none">gdpr_compliant</label>
					<input type="checkbox" class="form-control" name="gdpr_compliant_checkbox" id="gdpr_compliant" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
                  
				   </div>
				 <?php } ?>
				 
				 
               <div class=" optinlastname position_relative" >
				  <label for="last_name" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
                  <input type="text" name="last_name" id="last_name" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>"  onfocus="this.placeholder = ''" onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>"  >
                  <!--<span class="fa fa-user form-control-feedback move_input_icon site_theme_text" aria-hidden="true"></span>--> 
               </div>
				<label for="fax"  class="wave-d-none">fax</label>
			  <input type="text" id="fax" name="fax" class="optinfax"   placeholder="Fax Number" value="">
			  
				<label for="comment"  class="wave-d-none">comment</label>
				<input type="text" id="comment" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
				
				<label for="optincheck"  class="wave-d-none">contact_me_by_phone</label>
				<input type="checkbox" class="optincheck" id="optincheck" name="contact_me_by_phone" value="1" />
			<!--	</fieldset>   -->
			   
               <div class="<?php if($multiLocation[0]->field_value == 0){ echo ' singleLocationFormButton'; }?> started-btn" >
                  <input type="hidden" name="miniform" value="true" />
				  
				  <label for="website"  class="wave-d-none">website</label>
                 <input type="text" id="website" name="website" class="optinwebsite"  placeholder="Website" value="">
				 
				  <label for="ywedobjeo"  class="wave-d-none">ywedobjeo</label>
				<input type="text"  class="ywedobjeo" id="ywedobjeo" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
                  <input type="hidden" name="page_url" value="/" />
				  
                <!--  <input class="bg-primary submit-button text-white contactFormSubmit" type="submit" class="" value="<?php echo $this->query_model->getStaticTextTranslation('submit'); ?>" />--->
				 
               </div>
				<button type="submit" class="bg-primary submit-button text-white contactFormSubmit">
				  <?php echo $this->query_model->getStaticTextTranslation('submit'); ?>
				  <i class="button-icon-right fa-angle-right fas"></i>
				</button>
			</div>
			  </form>
			<?php } ?>
        </div>
      </div>
    </div>

    <!-- Owner Section -->
	 <?php if(!empty($about_us)){ ?>
    <div class="container welcome_text custom-swipe-box custom-owner-section">
      <div class="owner-section">
	  <?php 
	    $bg_overlay_color =  !empty($about_us['background_color']) ? $about_us['background_color'] : '#fff'; 
	    $background_image = !empty($about_us['background_image_layout_v1']) ? $about_us['background_image_layout_v1'] : $about_us['background_image'];
	   ?>
        <div class="owner-image" style="background:linear-gradient(0deg, <?php echo $bg_overlay_color; ?>, <?php echo $bg_overlay_color; ?>), url(<?php echo 'upload/welcome_text/'.$background_image; ?>);">
          
		   <?php //if($about_us['photo_layout_v1'] != '' ){ ?>
			 <img data-src="upload/welcome_text/<?= !empty($about_us['photo_layout_v1']) ? $about_us['photo_layout_v1'] : $about_us['photo'] ?>" id="reveal-image" class="lazyload reveal-image" alt="<?= $this->query_model->getStrReplace($about_us['image_alt']); ?>" style="top:<?php echo !empty($about_us['img_top_spacing']) ? $about_us['img_top_spacing'] : 0; ?>px;">
			 <?php //}  ?>
          <div class="slideReveal-overlay"></div>
        </div>
        <div class="owner-text-section" >
          <div class="owner-text">
            <div class="owner-header">
              <h2 ><?= $this->query_model->getStrReplace(str_replace(array('<h3>','</h3>'),array(''),$about_us['headline'])); ?></h2>
            </div>
            <div class="owner-subheader">
              <div>
                <?php $this->query_model->getDescReplace($about_us['content']);?>
              </div>
			  <?php 
				if($about_us['read_more_button'] == 1){ 
                $locationSlug = $this->query_model->getContactMainLocationSlug();
              ?>
              <a href="<?php echo $about_page_url[0]->slug.'/'.$locationSlug ?>" class="learn-more"><?php echo $this->query_model->getStaticTextTranslation('learn_more'); ?></a>
			<?php } ?>
            </div>
          </div>
        </div>
      </div>
    </div>
	 <?php } ?>

    <!-- Getting Started 123 Section -->
    <div class="lg-container getting_started">
      <div class="getting-started">
        <div class="getting-started-header text-center">
          <h2><?= $this->query_model->getDescReplace($homePageGettingStarted->headline); ?></h2>
        </div>
		
        <div class="getting-started-icon-section">
          <div class="row">
            <div class="col-12-xs col-4-sm">
              <div class="getting-started-icon center-content">
				<?php if($homePageGettingStarted->image_type_layout_v1 == "image"){ ?>
				<img data-src="<?php echo base_url(); ?>upload/welcome_text/<?= $homePageGettingStarted->image_1; ?>" class="lazyload" alt="<?= $this->query_model->getDescReplace($homePageGettingStarted->image_1_alt_text); ?>"> 
				<?php }else{ ?>
                <svg
                  id="svg-1"
                  class="custom-svg"
                  viewBox="0 0 428 428"
                  xmlns="http://www.w3.org/2000/svg"
                  style="
                    shape-rendering: geometricPrecision;
                    text-rendering: geometricPrecision;
                    image-rendering: optimizeQuality;
                    fill-rule: evenodd;
                    clip-rule: evenodd;
                  "
                >
                  <g>
                    <path
                      style="opacity: 0.008"
                      fill="var(--color1)"
                      d="M 58.5,-0.5 C 72.8333,-0.5 87.1667,-0.5 101.5,-0.5C 117.641,4.82872 131.474,13.8287 143,26.5C 145.358,29.2223 147.191,32.2223 148.5,35.5C 146.739,36.3127 145.072,37.3127 143.5,38.5C 136.81,29.9734 129.143,22.1401 120.5,15C 100.694,2.28144 79.3608,-1.05189 56.5,5C 28.3293,14.836 11.1626,34.336 5,63.5C 0.955377,94.4007 11.4554,118.901 36.5,137C 37.2524,137.671 37.5858,138.504 37.5,139.5C 36.2271,141.713 35.2271,144.046 34.5,146.5C 16.5771,134.239 4.91045,117.572 -0.5,96.5C -0.5,84.8333 -0.5,73.1667 -0.5,61.5C 8.22872,30.4377 27.8954,9.77099 58.5,-0.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 0.878"
                      fill="var(--color2)"
                      d="M 87.5,374.5 C 90.1667,374.5 92.8333,374.5 95.5,374.5C 138.556,409.441 187.889,423.941 243.5,418C 305.391,408.657 353.224,377.824 387,325.5C 423.459,260.563 424.792,194.896 391,128.5C 349.259,59.3691 287.759,25.8691 206.5,28C 184.875,29.5243 164.042,34.3576 144,42.5C 142.666,41.1221 142.499,39.7887 143.5,38.5C 145.072,37.3127 146.739,36.3127 148.5,35.5C 219.849,11.7135 285.515,22.2135 345.5,67C 410.657,124.485 432.824,195.652 412,280.5C 387.68,353.154 338.514,399.32 264.5,419C 198.057,432.473 139.057,417.64 87.5,374.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color3)"
                      d="M 143.5,38.5 C 142.499,39.7887 142.666,41.1221 144,42.5C 164.042,34.3576 184.875,29.5243 206.5,28C 287.759,25.8691 349.259,59.3691 391,128.5C 424.792,194.896 423.459,260.563 387,325.5C 353.224,377.824 305.391,408.657 243.5,418C 187.889,423.941 138.556,409.441 95.5,374.5C 119.422,375.679 143.089,373.846 166.5,369C 170.606,367.203 172.606,364.037 172.5,359.5C 171.499,352.157 170.499,344.824 169.5,337.5C 173.5,337.5 177.5,337.5 181.5,337.5C 181.5,335.833 181.5,334.167 181.5,332.5C 182.461,334.265 182.795,336.265 182.5,338.5C 231.168,338.667 279.834,338.5 328.5,338C 342.689,336.141 351.523,328.308 355,314.5C 355.986,250.456 355.652,186.456 354,122.5C 349.463,110.815 340.963,104.315 328.5,103C 267.833,102.333 207.167,102.333 146.5,103C 136.617,125.055 120.283,139.889 97.5,147.5C 96.503,166.659 96.1697,185.993 96.5,205.5C 96.1832,209.702 96.5166,213.702 97.5,217.5C 74.3861,230.779 68.8861,249.446 81,273.5C 85.4799,278.827 90.6465,283.16 96.5,286.5C 96.5,291.167 96.5,295.833 96.5,300.5C 89.9643,298.565 83.9643,295.565 78.5,291.5C 63.7445,299.002 55.4112,311.002 53.5,327.5C 23.0358,277.076 15.8691,223.41 32,166.5C 34.8351,157.341 38.3351,148.508 42.5,140C 41.0692,139.535 39.9025,138.701 39,137.5C 38.7216,138.416 38.2216,139.082 37.5,139.5C 37.5858,138.504 37.2524,137.671 36.5,137C 11.4554,118.901 0.955377,94.4007 5,63.5C 11.1626,34.336 28.3293,14.836 56.5,5C 79.3608,-1.05189 100.694,2.28144 120.5,15C 129.143,22.1401 136.81,29.9734 143.5,38.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color4)"
                      d="M 69.5,6.5 C 103.948,4.82023 128.448,19.4869 143,50.5C 154.529,91.5961 141.363,121.763 103.5,141C 62.3854,152.519 32.2188,139.353 13,101.5C 1.47068,60.4039 14.6373,30.2372 52.5,11C 58.175,8.99977 63.8417,7.49977 69.5,6.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      class=""
                      style="opacity: 1"
                      fill="var(--color5)"
                      d="M 73.5,39.5 C 77.8333,39.5 82.1667,39.5 86.5,39.5C 86.5,63.5 86.5,87.5 86.5,111.5C 81.8333,111.5 77.1667,111.5 72.5,111.5C 72.6666,93.4969 72.4999,75.4969 72,57.5C 67.2562,62.373 61.5895,65.7063 55,67.5C 54.5007,62.5111 54.3341,57.5111 54.5,52.5C 59.2931,51.7706 63.6264,49.9373 67.5,47C 70.4677,45.2067 72.4677,42.7067 73.5,39.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color6)"
                      d="M 181.5,332.5 C 181.677,328.766 181.344,325.099 180.5,321.5C 229.992,319.835 279.658,318.835 329.5,318.5C 332.056,317.457 334.223,315.79 336,313.5C 336.5,266.168 336.667,218.835 336.5,171.5C 263.167,171.5 189.833,171.5 116.5,171.5C 115.506,181.653 115.172,191.986 115.5,202.5C 111.629,202.185 107.962,202.518 104.5,203.5C 102.435,203.517 100.435,203.85 98.5,204.5C 97.503,185.674 97.1697,166.674 97.5,147.5C 120.283,139.889 136.617,125.055 146.5,103C 207.167,102.333 267.833,102.333 328.5,103C 340.963,104.315 349.463,110.815 354,122.5C 355.652,186.456 355.986,250.456 355,314.5C 351.523,328.308 342.689,336.141 328.5,338C 279.834,338.5 231.168,338.667 182.5,338.5C 182.795,336.265 182.461,334.265 181.5,332.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color7)"
                      d="M 169.5,126.5 C 178.106,127.388 181.606,132.054 180,140.5C 177.185,146.169 172.685,148.002 166.5,146C 160.818,142.469 159.318,137.635 162,131.5C 164.17,129.177 166.67,127.51 169.5,126.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color8)"
                      d="M 198.5,126.5 C 207.802,126.634 211.969,131.3 211,140.5C 207.723,146.109 202.89,147.942 196.5,146C 189.44,138.603 190.107,132.103 198.5,126.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color9)"
                      d="M 137.5,126.5 C 149.139,127.286 152.639,132.952 148,143.5C 144.319,146.36 140.152,147.193 135.5,146C 128.424,138.699 129.091,132.199 137.5,126.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color10)"
                      d="M 257.5,128.5 C 275.836,128.333 294.17,128.5 312.5,129C 320.5,134.333 320.5,139.667 312.5,145C 294.167,145.667 275.833,145.667 257.5,145C 249.535,139.418 249.535,133.918 257.5,128.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 0.883"
                      fill="var(--color11)"
                      d="M 53.5,327.5 C 53.7947,329.735 53.4614,331.735 52.5,333.5C 33.887,306.509 23.0536,276.509 20,243.5C 16.6072,209.864 21.4405,177.53 34.5,146.5C 35.2271,144.046 36.2271,141.713 37.5,139.5C 38.2216,139.082 38.7216,138.416 39,137.5C 39.9025,138.701 41.0692,139.535 42.5,140C 38.3351,148.508 34.8351,157.341 32,166.5C 15.8691,223.41 23.0358,277.076 53.5,327.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color12)"
                      d="M 97.5,147.5 C 97.1697,166.674 97.503,185.674 98.5,204.5C 98.1583,205.338 97.4916,205.672 96.5,205.5C 96.1697,185.993 96.503,166.659 97.5,147.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color13)"
                      d="M 116.5,171.5 C 189.833,171.5 263.167,171.5 336.5,171.5C 336.667,218.835 336.5,266.168 336,313.5C 334.223,315.79 332.056,317.457 329.5,318.5C 279.5,318.5 229.5,318.5 179.5,318.5C 179.263,319.791 179.596,320.791 180.5,321.5C 181.344,325.099 181.677,328.766 181.5,332.5C 181.5,334.167 181.5,335.833 181.5,337.5C 177.5,337.5 173.5,337.5 169.5,337.5C 170.386,319.954 164.053,305.787 150.5,295C 148.06,293.697 145.56,292.53 143,291.5C 128.84,301.554 113.34,304.554 96.5,300.5C 96.5,295.833 96.5,291.167 96.5,286.5C 116.012,292.386 131.512,287.053 143,270.5C 152.854,245.721 145.688,227.887 121.5,217C 113.422,214.842 105.422,215.008 97.5,217.5C 96.5166,213.702 96.1832,209.702 96.5,205.5C 97.4916,205.672 98.1583,205.338 98.5,204.5C 100.435,203.85 102.435,203.517 104.5,203.5C 108.5,203.5 112.5,203.5 116.5,203.5C 116.5,192.833 116.5,182.167 116.5,171.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color14)"
                      d="M 116.5,171.5 C 116.5,182.167 116.5,192.833 116.5,203.5C 112.5,203.5 108.5,203.5 104.5,203.5C 107.962,202.518 111.629,202.185 115.5,202.5C 115.172,191.986 115.506,181.653 116.5,171.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color15)"
                      d="M 177.5,200.5 C 211.254,200.014 244.92,200.514 278.5,202C 280.049,203.214 281.215,204.714 282,206.5C 282.982,233.92 282.649,261.253 281,288.5C 279.786,290.049 278.286,291.215 276.5,292C 242.748,292.986 209.081,292.652 175.5,291C 173.951,289.786 172.785,288.286 172,286.5C 171.333,259.833 171.333,233.167 172,206.5C 173.36,203.977 175.193,201.977 177.5,200.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color16)"
                      d="M 221.5,213.5 C 224.5,213.5 227.5,213.5 230.5,213.5C 230.5,216.167 230.5,218.833 230.5,221.5C 239.062,222.451 244.395,227.118 246.5,235.5C 242.878,236.659 239.211,236.825 235.5,236C 233.845,231.091 230.345,228.925 225,229.5C 217.989,229.533 216.156,232.533 219.5,238.5C 226.063,240.946 232.73,243.113 239.5,245C 242.333,246.5 244.5,248.667 246,251.5C 248.636,264.354 243.469,271.354 230.5,272.5C 230.5,275.167 230.5,277.833 230.5,280.5C 227.5,280.5 224.5,280.5 221.5,280.5C 221.5,277.833 221.5,275.167 221.5,272.5C 211.274,271.904 205.607,266.571 204.5,256.5C 208.167,256.5 211.833,256.5 215.5,256.5C 215.469,260.597 217.469,263.097 221.5,264C 226.229,264.996 230.729,264.496 235,262.5C 237.151,259.784 236.984,257.284 234.5,255C 228.225,252.847 221.892,250.847 215.5,249C 205.235,242.475 203.901,234.475 211.5,225C 214.561,222.965 217.895,221.799 221.5,221.5C 221.5,218.833 221.5,216.167 221.5,213.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color17)"
                      d="M 96.5,286.5 C 90.6465,283.16 85.4799,278.827 81,273.5C 68.8861,249.446 74.3861,230.779 97.5,217.5C 105.422,215.008 113.422,214.842 121.5,217C 145.688,227.887 152.854,245.721 143,270.5C 131.512,287.053 116.012,292.386 96.5,286.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color18)"
                      d="M 96.5,300.5 C 113.34,304.554 128.84,301.554 143,291.5C 145.56,292.53 148.06,293.697 150.5,295C 164.053,305.787 170.386,319.954 169.5,337.5C 170.499,344.824 171.499,352.157 172.5,359.5C 172.606,364.037 170.606,367.203 166.5,369C 143.089,373.846 119.422,375.679 95.5,374.5C 92.8333,374.5 90.1667,374.5 87.5,374.5C 76.7277,373.794 66.061,372.294 55.5,370C 53.3762,368.878 51.5429,367.378 50,365.5C 49.3808,354.684 50.2141,344.017 52.5,333.5C 53.4614,331.735 53.7947,329.735 53.5,327.5C 55.4112,311.002 63.7445,299.002 78.5,291.5C 83.9643,295.565 89.9643,298.565 96.5,300.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color19)"
                      d="M 329.5,318.5 C 279.658,318.835 229.992,319.835 180.5,321.5C 179.596,320.791 179.263,319.791 179.5,318.5C 229.5,318.5 279.5,318.5 329.5,318.5 Z"
                    />
                  </g>
                </svg>
				<?php } ?>
              </div>
              <div class="getting-started-text text-center">
                <div class="getting-started-text-header">
                  <h2><?= $this->query_model->getDescReplace($homePageGettingStarted->title_1); ?></h2>
                </div>
                <div class="getting-started-text-subheader">
                  <p><?= $this->query_model->getDescReplace($homePageGettingStarted->desc_1); ?></p>
                </div>
              </div>
            </div>

            <div class="col-12-xs col-4-sm">
              <div class="getting-started-icon center-content">
			  
				<?php if($homePageGettingStarted->image_type_layout_v1 == "image"){ ?>
					<img data-src="<?php echo base_url(); ?>upload/welcome_text/<?= $homePageGettingStarted->image_2; ?>" class="lazyload" alt="<?= $this->query_model->getDescReplace($homePageGettingStarted->image_2_alt_text); ?>"> 
				<?php }else{ ?>
			  
                <svg
                  id="svg-2"
                  class="custom-svg"
                  viewBox="0 0 428 428"
                  xmlns="http://www.w3.org/2000/svg"
                  style="
                    shape-rendering: geometricPrecision;
                    text-rendering: geometricPrecision;
                    image-rendering: optimizeQuality;
                    fill-rule: evenodd;
                    clip-rule: evenodd;
                  "
                >
                  <g>
                    <path
                      style="opacity: 0.008"
                      fill="var(--color1)"
                      d="M 58.5,-0.5 C 72.8333,-0.5 87.1667,-0.5 101.5,-0.5C 117.641,4.82872 131.474,13.8287 143,26.5C 145.358,29.2223 147.191,32.2223 148.5,35.5C 146.739,36.3127 145.072,37.3127 143.5,38.5C 136.81,29.9734 129.143,22.1401 120.5,15C 100.694,2.28144 79.3608,-1.05189 56.5,5C 28.3293,14.836 11.1626,34.336 5,63.5C 0.941158,94.6901 11.6078,119.357 37,137.5C 37.4828,138.448 37.6495,139.448 37.5,140.5C 35.9925,142.181 34.9925,144.181 34.5,146.5C 16.5771,134.239 4.91045,117.572 -0.5,96.5C -0.5,84.8333 -0.5,73.1667 -0.5,61.5C 8.22872,30.4377 27.8954,9.77099 58.5,-0.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 0.879"
                      fill="var(--color2)"
                      d="M 34.5,146.5 C 34.9925,144.181 35.9925,142.181 37.5,140.5C 38.5,140.5 39.5,140.5 40.5,140.5C 36.3802,152.696 32.5469,165.029 29,177.5C 13.2118,257.474 36.0451,323.974 97.5,377C 155.767,420.421 219.434,430.421 288.5,407C 357.131,378.364 398.631,327.531 413,254.5C 422.177,180.005 398.343,118.505 341.5,70C 280.775,25.0874 214.942,15.9207 144,42.5C 142.666,41.1221 142.499,39.7887 143.5,38.5C 145.072,37.3127 146.739,36.3127 148.5,35.5C 219.849,11.7135 285.515,22.2135 345.5,67C 410.657,124.485 432.824,195.652 412,280.5C 389.5,348.333 344.333,393.5 276.5,416C 194.97,436.417 125.47,416.251 68,355.5C 22.4289,299.662 8.76225,236.662 27,166.5C 29.0171,159.611 31.5171,152.944 34.5,146.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color3)"
                      d="M 143.5,38.5 C 142.499,39.7887 142.666,41.1221 144,42.5C 214.942,15.9207 280.775,25.0874 341.5,70C 398.343,118.505 422.177,180.005 413,254.5C 398.631,327.531 357.131,378.364 288.5,407C 219.434,430.421 155.767,420.421 97.5,377C 36.0451,323.974 13.2118,257.474 29,177.5C 32.5469,165.029 36.3802,152.696 40.5,140.5C 39.5,140.5 38.5,140.5 37.5,140.5C 37.6495,139.448 37.4828,138.448 37,137.5C 11.6078,119.357 0.941158,94.6901 5,63.5C 11.1626,34.336 28.3293,14.836 56.5,5C 79.3608,-1.05189 100.694,2.28144 120.5,15C 129.143,22.1401 136.81,29.9734 143.5,38.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color4)"
                      d="M 69.5,6.5 C 103.948,4.82023 128.448,19.4869 143,50.5C 154.529,91.5961 141.363,121.763 103.5,141C 62.3854,152.519 32.2188,139.353 13,101.5C 1.47068,60.4039 14.6373,30.2372 52.5,11C 58.175,8.99977 63.8417,7.49977 69.5,6.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color5)"
                      d="M 75.5,96.5 C 84.0816,97.499 93.415,97.8323 103.5,97.5C 103.5,101.167 103.5,104.833 103.5,108.5C 86.5,108.5 69.5,108.5 52.5,108.5C 52.1744,104.116 52.5078,99.7828 53.5,95.5C 63.4146,88.0899 72.5813,79.7566 81,70.5C 85.6065,65.295 87.2732,59.295 86,52.5C 80.1695,45.8818 74.1695,45.8818 68,52.5C 66.9914,54.0249 66.4914,55.6916 66.5,57.5C 61.5,57.5 56.5,57.5 51.5,57.5C 53.0445,46.787 59.0445,39.9536 69.5,37C 95.6876,33.181 105.854,44.0143 100,69.5C 97.9164,73.3359 95.583,77.0026 93,80.5C 86.9708,85.6992 81.1375,91.0326 75.5,96.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color6)"
                      d="M 159.5,87.5 C 168.167,87.5 176.833,87.5 185.5,87.5C 185.5,96.1667 185.5,104.833 185.5,113.5C 207.833,113.5 230.167,113.5 252.5,113.5C 252.5,104.833 252.5,96.1667 252.5,87.5C 261.5,87.5 270.5,87.5 279.5,87.5C 279.5,96.1667 279.5,104.833 279.5,113.5C 289.839,113.334 300.172,113.5 310.5,114C 321.237,115.744 328.737,121.577 333,131.5C 333.667,197.5 333.667,263.5 333,329.5C 329.224,339.609 322.057,345.776 311.5,348C 247.833,348.667 184.167,348.667 120.5,348C 108.817,344.981 101.984,337.481 100,325.5C 99.3333,265.833 99.3333,206.167 100,146.5C 117.351,140.737 130.851,130.07 140.5,114.5C 146.798,113.504 153.132,113.17 159.5,113.5C 159.5,104.833 159.5,96.1667 159.5,87.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color7)"
                      d="M 75.5,96.5 C 85.1667,96.5 94.8333,96.5 104.5,96.5C 104.817,100.702 104.483,104.702 103.5,108.5C 103.5,104.833 103.5,101.167 103.5,97.5C 93.415,97.8323 84.0816,97.499 75.5,96.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color8)"
                      d="M 125.5,179.5 C 186.167,179.5 246.833,179.5 307.5,179.5C 307.5,226.833 307.5,274.167 307.5,321.5C 246.833,321.5 186.167,321.5 125.5,321.5C 125.5,274.167 125.5,226.833 125.5,179.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color9)"
                      d="M 252.5,209.5 C 259.243,214.737 265.577,220.571 271.5,227C 251.32,247.347 230.986,267.514 210.5,287.5C 196.5,274.167 182.833,260.5 169.5,246.5C 175.167,240.5 180.833,234.5 186.5,228.5C 194.5,236.167 202.5,243.833 210.5,251.5C 224.854,237.812 238.854,223.812 252.5,209.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color10)"
                      d="M 125.5,179.5 C 186.331,178.501 247.331,178.168 308.5,178.5C 308.5,226.5 308.5,274.5 308.5,322.5C 247.331,322.832 186.331,322.499 125.5,321.5C 186.167,321.5 246.833,321.5 307.5,321.5C 307.5,274.167 307.5,226.833 307.5,179.5C 246.833,179.5 186.167,179.5 125.5,179.5 Z"
                    />
                  </g>
                </svg>
				<?php } ?>
              </div>
              <div class="getting-started-text text-center">
                <div class="getting-started-text-header">
                  <h2><?= $this->query_model->getDescReplace($homePageGettingStarted->title_2); ?></h2>
                </div>
                <div class="getting-started-text-subheader">
                  <p><?= $this->query_model->getDescReplace($homePageGettingStarted->desc_2); ?></p>
                </div>
              </div>
            </div>

            <div class="col-12-xs col-4-sm">
              <div class="getting-started-icon center-content">
			  <?php if($homePageGettingStarted->image_type_layout_v1 == "image"){ ?>
				<img data-src="<?php echo base_url(); ?>upload/welcome_text/<?= $homePageGettingStarted->image_3; ?>" class="lazyload" alt="<?= $this->query_model->getDescReplace($homePageGettingStarted->image_3_alt_text); ?>"> 
				<?php }else{ ?>
                <svg
                  id="svg-3"
                  class="custom-svg"
                  viewBox="0 0 428 428"
                  xmlns="http://www.w3.org/2000/svg"
                  style="
                    shape-rendering: geometricPrecision;
                    text-rendering: geometricPrecision;
                    image-rendering: optimizeQuality;
                    fill-rule: evenodd;
                    clip-rule: evenodd;
                  "
                >
                  <g>
                    <path
                      style="opacity: 0.008"
                      fill="var(--color1)"
                      d="M 58.5,-0.5 C 72.8333,-0.5 87.1667,-0.5 101.5,-0.5C 117.641,4.82872 131.474,13.8287 143,26.5C 145.358,29.2223 147.191,32.2223 148.5,35.5C 146.739,36.3127 145.072,37.3127 143.5,38.5C 136.81,29.9734 129.143,22.1401 120.5,15C 100.694,2.28144 79.3608,-1.05189 56.5,5C 28.3293,14.836 11.1626,34.336 5,63.5C 0.941158,94.6901 11.6078,119.357 37,137.5C 37.4828,138.448 37.6495,139.448 37.5,140.5C 35.9925,142.181 34.9925,144.181 34.5,146.5C 16.5771,134.239 4.91045,117.572 -0.5,96.5C -0.5,84.8333 -0.5,73.1667 -0.5,61.5C 8.22872,30.4377 27.8954,9.77099 58.5,-0.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 0.879"
                      fill="var(--color2)"
                      d="M 34.5,146.5 C 34.9925,144.181 35.9925,142.181 37.5,140.5C 38.5,140.5 39.5,140.5 40.5,140.5C 36.3802,152.696 32.5469,165.029 29,177.5C 13.2118,257.474 36.0451,323.974 97.5,377C 155.767,420.421 219.434,430.421 288.5,407C 357.131,378.364 398.631,327.531 413,254.5C 422.177,180.005 398.343,118.505 341.5,70C 280.775,25.0874 214.942,15.9207 144,42.5C 142.666,41.1221 142.499,39.7887 143.5,38.5C 145.072,37.3127 146.739,36.3127 148.5,35.5C 219.849,11.7135 285.515,22.2135 345.5,67C 410.657,124.485 432.824,195.652 412,280.5C 389.5,348.333 344.333,393.5 276.5,416C 194.97,436.417 125.47,416.251 68,355.5C 22.4289,299.662 8.76225,236.662 27,166.5C 29.0171,159.611 31.5171,152.944 34.5,146.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color3)"
                      d="M 143.5,38.5 C 142.499,39.7887 142.666,41.1221 144,42.5C 214.942,15.9207 280.775,25.0874 341.5,70C 398.343,118.505 422.177,180.005 413,254.5C 398.631,327.531 357.131,378.364 288.5,407C 219.434,430.421 155.767,420.421 97.5,377C 36.0451,323.974 13.2118,257.474 29,177.5C 32.5469,165.029 36.3802,152.696 40.5,140.5C 39.5,140.5 38.5,140.5 37.5,140.5C 37.6495,139.448 37.4828,138.448 37,137.5C 11.6078,119.357 0.941158,94.6901 5,63.5C 11.1626,34.336 28.3293,14.836 56.5,5C 79.3608,-1.05189 100.694,2.28144 120.5,15C 129.143,22.1401 136.81,29.9734 143.5,38.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color4)"
                      d="M 69.5,6.5 C 103.948,4.82023 128.448,19.4869 143,50.5C 154.529,91.5961 141.363,121.763 103.5,141C 62.3854,152.519 32.2188,139.353 13,101.5C 1.47068,60.4039 14.6373,30.2372 52.5,11C 58.175,8.99977 63.8417,7.49977 69.5,6.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color5)"
                      d="M 78.5,77.5 C 75.7131,76.5233 72.7131,76.19 69.5,76.5C 69.5,72.8333 69.5,69.1667 69.5,65.5C 73.9362,65.7899 78.2695,65.2899 82.5,64C 87.9877,58.2718 87.6544,52.9385 81.5,48C 73.2256,46.1317 68.2256,49.2984 66.5,57.5C 61.5,57.5 56.5,57.5 51.5,57.5C 54.3411,43.1728 63.1744,35.8394 78,35.5C 89.454,35.2157 97.454,40.2157 102,50.5C 103.298,58.9064 100.464,65.5731 93.5,70.5C 102.222,76.1443 105.389,84.1443 103,94.5C 100.33,101.835 95.1628,106.335 87.5,108C 75.4287,111.849 64.9287,109.349 56,100.5C 53.0907,96.2749 51.2574,91.6083 50.5,86.5C 55.456,85.5059 60.456,85.1725 65.5,85.5C 66.7044,95.7766 72.3711,99.6099 82.5,97C 84.5701,96.0524 86.0701,94.5524 87,92.5C 87.6667,89.1667 87.6667,85.8333 87,82.5C 85.3258,78.9114 82.4925,77.2447 78.5,77.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color6)"
                      d="M 69.5,65.5 C 69.5,69.1667 69.5,72.8333 69.5,76.5C 72.7131,76.19 75.7131,76.5233 78.5,77.5C 75.1667,77.5 71.8333,77.5 68.5,77.5C 68.1832,73.2984 68.5166,69.2984 69.5,65.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color7)"
                      d="M 194.5,90.5 C 215.9,90.0336 237.233,90.5336 258.5,92C 262.167,98.3333 265.833,104.667 269.5,111C 284.739,116.413 299.739,122.413 314.5,129C 330.448,139.717 340.282,154.55 344,173.5C 344.667,199.5 344.667,225.5 344,251.5C 341.64,262.862 334.806,270.029 323.5,273C 316.144,273.169 308.811,273.669 301.5,274.5C 306.679,295.549 312.012,316.549 317.5,337.5C 317.257,341.151 315.59,343.984 312.5,346C 254.833,346.667 197.167,346.667 139.5,346C 134.845,343.103 133.345,338.937 135,333.5C 140.028,313.524 144.861,293.524 149.5,273.5C 131.897,277.931 118.397,272.598 109,257.5C 108.178,255.212 107.511,252.878 107,250.5C 106.333,224.833 106.333,199.167 107,173.5C 112.042,150.463 125.209,133.963 146.5,124C 158.167,119.667 169.833,115.333 181.5,111C 184.714,106.074 187.548,100.907 190,95.5C 191.366,93.6383 192.866,91.9717 194.5,90.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color8)"
                      d="M 203.5,108.5 C 218.17,108.333 232.837,108.5 247.5,109C 249.294,112.088 250.961,115.254 252.5,118.5C 243.495,138.509 234.495,158.509 225.5,178.5C 216.905,159.218 208.405,139.885 200,120.5C 199.333,119.167 199.333,117.833 200,116.5C 201.454,113.929 202.62,111.262 203.5,108.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color9)"
                      d="M 192.5,254.5 C 185.5,254.5 178.5,254.5 171.5,254.5C 171.831,232.66 171.497,210.994 170.5,189.5C 168.452,183.142 164.119,180.975 157.5,183C 155.667,184.167 154.167,185.667 153,187.5C 152.5,210.164 152.333,232.831 152.5,255.5C 145.159,255.666 137.826,255.5 130.5,255C 127.619,253.749 125.786,251.583 125,248.5C 124.048,223.125 124.381,197.792 126,172.5C 129.398,161.107 135.898,151.94 145.5,145C 157.885,139.149 170.552,133.982 183.5,129.5C 194.836,153.342 205.503,177.509 215.5,202C 207.956,219.585 200.289,237.085 192.5,254.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color10)"
                      d="M 266.5,129.5 C 280.956,134.262 294.956,140.096 308.5,147C 316.411,153.571 321.911,161.738 325,171.5C 326.63,197.451 326.963,223.451 326,249.5C 324.74,252.428 322.573,254.261 319.5,255C 312.508,255.5 305.508,255.666 298.5,255.5C 298.667,232.831 298.5,210.164 298,187.5C 295.103,182.845 290.937,181.345 285.5,183C 283.622,184.543 282.122,186.376 281,188.5C 280.5,210.831 280.333,233.164 280.5,255.5C 257.824,255.833 235.157,255.5 212.5,254.5C 230.794,212.918 248.794,171.251 266.5,129.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color12)"
                      d="M 170.5,189.5 C 171.497,210.994 171.831,232.66 171.5,254.5C 178.5,254.5 185.5,254.5 192.5,254.5C 185.352,255.492 178.019,255.825 170.5,255.5C 170.5,233.5 170.5,211.5 170.5,189.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color13)"
                      d="M 274.5,262.5 C 274.5,263.833 274.5,265.167 274.5,266.5C 259.485,266.167 244.485,266.501 229.5,267.5C 229.624,268.107 229.957,268.44 230.5,268.5C 235.908,277.645 241.075,286.979 246,296.5C 246.667,298.5 246.667,300.5 246,302.5C 245.586,302.957 245.086,303.291 244.5,303.5C 236.743,291.746 229.41,279.746 222.5,267.5C 207.342,266.504 192.009,266.17 176.5,266.5C 176.5,265.167 176.5,263.833 176.5,262.5C 209.167,262.5 241.833,262.5 274.5,262.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color14)"
                      d="M 274.5,262.5 C 241.833,262.5 209.167,262.5 176.5,262.5C 176.5,263.833 176.5,265.167 176.5,266.5C 192.009,266.17 207.342,266.504 222.5,267.5C 206.833,267.5 191.167,267.5 175.5,267.5C 175.5,265.5 175.5,263.5 175.5,261.5C 208.671,261.168 241.671,261.502 274.5,262.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color15)"
                      d="M 274.5,262.5 C 275.451,263.919 275.784,265.585 275.5,267.5C 260.324,267.171 245.324,267.504 230.5,268.5C 229.957,268.44 229.624,268.107 229.5,267.5C 244.485,266.501 259.485,266.167 274.5,266.5C 274.5,265.167 274.5,263.833 274.5,262.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color16)"
                      d="M 282.5,274.5 C 268.656,274.171 254.99,274.504 241.5,275.5C 240.957,275.44 240.624,275.107 240.5,274.5C 254.661,273.174 268.661,273.174 282.5,274.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color17)"
                      d="M 241.5,275.5 C 254.99,274.504 268.656,274.171 282.5,274.5C 287.455,292.316 292.122,310.316 296.5,328.5C 249.33,328.832 202.33,328.499 155.5,327.5C 159.36,309.727 163.693,292.061 168.5,274.5C 182.5,273.167 196.5,273.167 210.5,274.5C 205.798,283.066 201.798,291.9 198.5,301C 199.887,309.361 204.554,312.028 212.5,309C 217.472,301.56 221.805,293.727 225.5,285.5C 229.627,292.921 233.627,300.421 237.5,308C 244.292,312.172 249.459,310.672 253,303.5C 253.667,301.833 253.667,300.167 253,298.5C 249.153,290.807 245.32,283.14 241.5,275.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color18)"
                      d="M 218.5,273.5 C 221,275.189 221.833,277.522 221,280.5C 217.333,287.5 213.667,294.5 210,301.5C 208.301,302.406 206.467,302.739 204.5,302.5C 204.34,300.801 204.506,299.134 205,297.5C 209.259,289.311 213.759,281.311 218.5,273.5 Z"
                    />
                  </g>
                  <g>
                    <path
                      style="opacity: 1"
                      fill="var(--color19)"
                      d="M 155.5,327.5 C 202.33,328.499 249.33,328.832 296.5,328.5C 249.332,329.831 201.998,329.831 154.5,328.5C 154.624,327.893 154.957,327.56 155.5,327.5 Z"
                    />
                  </g>
                </svg>
				<?php } ?>
              </div>
              <div class="getting-started-text text-center">
                <div class="getting-started-text-header">
                  <h2><?= $this->query_model->getDescReplace($homePageGettingStarted->title_3); ?></h2>
                </div>
                <div class="getting-started-text-subheader">
                  <p><?= $this->query_model->getDescReplace($homePageGettingStarted->desc_3); ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Video Section -->
	<?php
      $videoDisplay = 0;
      if(!empty($large_video)){
      	if($large_video[0]->video_type == "youtube_video"){
      		$videoDisplay = !empty($large_video[0]->youtube_video) ? 1 : 0;
      	}elseif($large_video[0]->video_type == "vimeo_video"){
      		$videoDisplay = !empty($large_video[0]->vimeo_video) ? 1 : 0;
      	}else{
      		$videoDisplay = 0;
      	}
      }
      ?>
   <?php if( $videoDisplay == 1){ ?>
    <div class="bg-gray container large_video">
      <div class="bg-gray tilt-bg" >
        <div class="container video-section">
				
				  
				  <div class="video-content">
					<div class="video-inner">
					 
					   <?php
							if(!empty($large_video[0]->video_type) && $large_video[0]->video_type == 'youtube_video'){ 
						?>
						 <?php if(!empty($large_video[0]->youtube_video)){  ?>
						 <iframe id="iframe_lazy_load"  height="390" aria-label="Youtube video" src="<?php echo $large_video[0]->cover_image_path; ?>" video_path="<?php echo $this->query_model->changeVideoImgPathHttp(trim($large_video[0]->youtube_video)); ?>?rel=0&amp;controls=0&amp;showinfo=0&amp;autoplay=0" width="840" height="477" frameborder="0" allowfullscreen ></iframe>
						 <?php }  } else{?>
						 <?php if(!empty($large_video[0]->vimeo_video)){ ?>
						 <iframe  id="iframe_lazy_load"  aria-label="Vimeo video"   src="<?php echo $large_video[0]->cover_image_path; ?>"  video_path="<?php echo $this->query_model->changeVideoImgPathHttp(trim($large_video[0]->vimeo_video)); ?>?title=0&byline=0&portrait=0" width="840" height="477" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
						 <?php } } ?>
						 
					</div>
					
					<div class="text-content visible">
						<div class="content-box">
						<?= $this->query_model->getStrReplace($large_video[0]->headline); ?>
					   
						<?php if($large_video[0]->show_button == 1){ ?>
								 
						 <?php 
							$multiLocationData = $this->query_model->getbyTable("tblconfigcalendar");
							$multiLocationData = isset($multiLocationData[0]) ? $multiLocationData[0]->field_value : 0;
							
							$button_link = (!empty($large_video) && !empty($large_video[0]->button_link)) ? $large_video[0]->button_link : '';
							if($multiLocationData == 0){
								$main_location_data = $this->query_model->getMainLocation("tblcontact");
								$about_us_slug_data = $this->query_model->getbySpecific('tblmeta', 'id', 21);
								$about_us_slug_data = $about_us_slug_data[0]->slug;
								$button_link = base_url().$about_us_slug_data.'/'.strtolower(str_replace(' ','-',$main_location_data[0]->city));
							}
						?>
						<a href="<?php echo $button_link ?>" target="<?php echo $large_video[0]->button_link_target ?>" class="learn-more"><?= $this->query_model->getStrReplace($large_video[0]->button_text); ?></a>
						<?php } ?>
					</div>
				  </div> 
				</div>
        </div>
      </div>
    </div>
   <?php } ?>
	
	<?php if(!empty($feature_box)){ ?>
	<div class="image-container advertisements">
	<?php 
			foreach($feature_box as $feat_box){ 
				$target = '';
				if(isset($feat_box->url) && !empty($feat_box->url)){
					$target=(!empty($feat_box->target)) ? 'target="'.$feat_box->target.'"' : 'target="_blank"';
				}
				
				$http = substr($feat_box->url, 0, 4);
				if($http!='http'){
					$url = 'http://'.$feat_box->url;
				}else{
					$url = $feat_box->url;
				}
				
				$url = $feat_box->url;
				
				
				$video_type = '';
				$video_class = '';
				$video_class_image = '';
				if($feat_box->image_video == 'video') { 
							if($feat_box->video_type == 'youtube_video'){
								$img_src = "http://i.ytimg.com/vi/".$feat_box->video_id."/0.jpg";
								$video_type = 'youtube';
								$video_class = 'youtubeVideoOnAds';
								$video_class_image = 'youtubeVideoOnAdsimage';
								$img_src = $this->query_model->changeVideoImgPathHttp($img_src);
									
							}
							
							elseif($feat_box->video_type == 'vimeo_video'){
								//$img_src=getThumbnailImage($feat_box->video_id);
								$img_src=$this->query_model->getViemoVideoImage($feat_box->video_id);
								//getThumbnailImage($feat_box->video_id);
								$video_type = 'vimeo';
								$video_class = 'vimeoVideoOnAds';
								$video_class_image = 'youtubeVideoOnAdsimage';
								$img_src = $this->query_model->changeVideoImgPathHttp($img_src);
							}
							
				 }
			
		?>
		<?php if($feat_box->image_video == 'image'){  ?>
		  <div class="image-wrapper">
			<img src="<?=($feat_box->photo_thumb_layout_v1)? $feat_box->photo_thumb_layout_v1:$feat_box->photo_thumb;?>" alt="<?php $this->query_model->getStrReplace($feat_box->image_alt); ?>" />
			<div class="overlay">
			  <div class="content">
				<h2><?= $this->query_model->getStrReplace($feat_box->title); ?></h2>
				<a href="<?=$url?>" <?=$target?> class="learn-more"><?php echo $this->query_model->getStaticTextTranslation('learn_more'); ?></a>
			  </div>
			</div>
			<div class="mobile-content">
			  <h2><?= $this->query_model->getStrReplace($feat_box->title); ?></h2>
			  <a href="<?=$url?>" <?=$target?> class="fp2-button"><?php echo $this->query_model->getStaticTextTranslation('learn_more'); ?></a>
			</div>
		  </div>
		<?php }else{ ?>
			<div class="image-wrapper effect-ming  videosLightbox <?= $video_class; ?>">
				
					<img data-src="<?=$img_src?>" src="<?=$img_src?>" class="img-responsive featuredImg <?= $video_class_image ?>" tabindex="0">
				 
				<div class="overlay">
				  <div class="content">
					<h2><?= $this->query_model->getStrReplace($feat_box->title); ?></h2>
					<a href="#" class="slvj-link-lightbox learn-more" data-videoid="<?= $feat_box->video_id ?>" data-videosite="<?= $video_type ?>"><?php echo $this->query_model->getStaticTextTranslation('learn_more'); ?>
						</a>
				  </div>
				</div>
				<div class="mobile-content">
				  <h2><?= $this->query_model->getStrReplace($feat_box->title); ?></h2>
				  <a href="<?=$url?>" <?=$target?> class="fp2-button"><?php echo $this->query_model->getStaticTextTranslation('learn_more'); ?></a>
				</div>
			  </div>
		<?php } ?>
	<?php } ?>
	
	 <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>lightbox/video_lightbox/css/lightbox.min.css">
		<script type="text/javascript" src="<?php echo base_url(); ?>lightbox/video_lightbox/js/lightbox.js"></script>
		<script type="text/javascript">
		
			$('.videosLightbox a').simpleLightboxVideo();
		</script>
      </div>
	
	<?php } ?>
   
	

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
	 
	 
<?php 
	if($multiSchool == 0){ 
		if($multiLocation[0]->field_value == 1){
			if(!empty($allLocations) && count($allLocations) > 1){
?>
    <!-- Locations Section -->
    <div class="locations-section our_locations">
      <div class="locations-header"><?php echo $this->query_model->getStaticTextTranslation('our_locations'); ?></div>
      <div class="locations-grid">
       <?php 
		$mapBoxClassArr = array(
								'2' => array('all_row' => 'col-lg-6 col-md-6 col-sm-6'),
								'3' => array('all_row' => 'col-lg-4 col-md-4 col-sm-4'),
								'4' => array('all_row' => 'col-lg-3 col-md-3 col-sm-6'),
								'5' => array('all_row' => 'col-md-13'),
								'6' => array('all_row' => 'col-lg-4 col-md-4 col-sm-4'),
								'7' => array('all_row' => 'col-lg-3 col-md-3 col-sm-6','last_row'=>'col-lg-4 col-md-4 col-sm-4'),
								'8' => array('all_row' => 'col-lg-3 col-md-3 col-sm-6'),
								'9' => array('all_row' => 'col-md-13','last_row'=>'col-lg-3 col-md-3 col-sm-6'),
								'10' => array('all_row' => 'col-md-13'),
								'11' => array('all_row' => 'col-lg-3 col-md-3 col-sm-6','last_row'=>'col-lg-4 col-md-4 col-sm-4'),
								'12' => array('all_row' => 'col-lg-3 col-md-3 col-sm-3'),
								'13' => array('all_row' => 'col-md-13','last_row'=>'col-lg-4 col-md-4 col-sm-4'),
								'14' => array('all_row' => 'col-md-13','last_row'=>'col-lg-3 col-md-3 col-sm-3'),
								'15' => array('all_row' => 'col-md-13')
							);
		
		$i = 1;
		foreach($allLocations as $location){
			
			$total_location = count($allLocations);
			$map_box_cls = 'col-lg-4 col-md-4 col-sm-4';
			
			if(isset($mapBoxClassArr[$total_location]['all_row'])){
				
				if(isset($mapBoxClassArr[$total_location]['last_row'])){
					
					$modules_number = ($total_location == 9 || $total_location == 13 || $total_location == 14) ? 5 : 4;
					
					$last_row_numbers =  $total_location - ($total_location % $modules_number);
					
					if($i > $last_row_numbers){
						$map_box_cls = $mapBoxClassArr[$total_location]['last_row'];
					}else{
						$map_box_cls = $mapBoxClassArr[$total_location]['all_row'];
					}
					
				}else{
					$map_box_cls = $mapBoxClassArr[$total_location]['all_row'];
				}
			}
			
		$address1 =  $this->query_model->getFullAddress($location->address,$location->suite,$location->city,$location->state,$location->zip);	
	?>
	   <div class="location location_mini_maps <?php echo $map_box_cls; ?> col-xs-12">
	   
          <div class="location-title"><a href="<?= $contact_slug->slug.'/'.$location->slug; ?>" ><?= $location->name; ?></a></div>
          <div class="map-container">
			<!--<div class="location_info">
				 <h2><a href="<?= $contact_slug->slug.'/'.$location->slug; ?>" class="contactMapTitle"><?= $location->name; ?></a></h2>
					  <p class="normal_text"><?php echo  $address1; ?></p>
					  <div class="map-btn">
						 <button class="btn btn-theme"> <a href="tel:<?= $location->phone ?>" class="callNow"><i class="fa fa-phone"> </i><?= $location->phone ?></a></button>
						 <a class="" href="<?php echo  $this->query_model->getFindUs($location->address,$location->suite,$location->city,$location->state,$location->zip); ?>"  target="_blank"> <button class="btn btn-theme"> <i class="fa fa-map-marker"></i> <?php echo $this->query_model->getStaticTextTranslation('find_us'); ?></button></a> 
						 <a href="<?php echo  $this->query_model->getMetaUrls(38).'/'.$location->slug; ?>"><button class="btn btn-theme"><?php echo $this->query_model->getStaticTextTranslation('contact_us'); ?></button> </a>
					  </div>
			</div>-->
            <div id="location_map_<?php echo $i; ?>" class="map_manage"></div>
          </div>
        </div>
		<?php $i++; } ?>
		
      </div>
    </div>
<?php } } }?>

</div>



<?php if($multiSchool == 1){ ?>
<section id="find-location" class="">
	<?php $formPageUrl = !empty($_SERVER['REDIRECT_QUERY_STRING']) ? ltrim($_SERVER['REDIRECT_QUERY_STRING'], '/') : ''; ?>
    <form method="get" class="inline-box" action="<?php echo base_url().$formPageUrl; ?>#map_div5" >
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

    <!-- Map Section -->
    <section class="map-main"  aria-hidden="true">
      <div id="location-map"  aria-hidden="true">
		<div id="map_div5"></div>
		</div>

      <!-- Map Form -->
      <div class="outer-form">
			<?php $this->load->view('includes/contact-form'); ?>
       </div>
    </section>
	
	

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
			
		
		
		 $.each($('.custom-swipe-box'), function() {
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
})
</script>

<?php if( $videoDisplay == 1){ ?>
<script>
<?php $files_loading_time = $this->query_model->files_loading_time(); ?>
setTimeout(
  function()
  { 
		var iframe = document.getElementById("iframe_lazy_load");
		var iframe_url = $('#iframe_lazy_load').attr('video_path');
		iframe.src = iframe_url;
  }, " 2000 <?php //echo $files_loading_time['other_loading_time'] ?>");
   
</script>
<?php } ?>
<?php $this->load->view('includes/footer'); ?>

<?php $forms = array('opt_in_form','contact_us_form');
echo $this->query_model->getGoogleCaptchaScript($forms); ?>