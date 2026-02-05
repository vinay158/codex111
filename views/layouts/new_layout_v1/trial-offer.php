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
<?php $sessionLeadData = $this->session->userdata('sessionLeadsData'); ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<?php if(!empty($header)){ ?>
<script>
   $(window).load(function(){
   $.each($('.trial_offer_checkbox_mobile'), function(){
   if($(this).is(':checked')){
   	var offer_id = $(this).attr('trial_cat_id');
   	//alert(offer_id); 
   	//var offer_id = $(this).attr('id');
   	var cat_slug = $(this).parent().parent().parent().parent().attr('cat_slug');
   	
   	$('#check_mobile'+offer_id).addClass('activeTrial_mobile');
   	$('#checkbox_mobile_'+offer_id).prop( "checked", true );
   	$('.selectedTrial_mobile'+offer_id).html('<?php echo $this->query_model->getStaticTextTranslation('selected') ?>');
   	$('.trialErrorMessage_mobile').html('');
   	$('.trial_cat_id_mobile').val(offer_id);
   	//$('.trial_cat_id_full_form').val(offer_id);
   	
   	//$('.mini_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
   	//$('.full_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
   		
   }
   });
   
   
   $.each($('.flex-box'),function(){
	   var child_box = $(this).children('.specialoffer_block').length;
	   if(child_box == 0 || child_box == 1 || child_box == 3){
		   $(this).addClass('odd-row');
	   }else{
		   $(this).addClass('even-row');
	   }
   })
   
   });
   $(document).ready(function(){
   
   
   $('.trialButton_mobile').click(function(){
   
   	$.each($('.activeTrial_mobile'), function(){
   		$(this).removeClass('activeTrial_mobile');
   	});
   	
   	$.each($('.trial_offer_checkbox_mobile'), function(){
   		$(this).attr("checked", false);
   	});
   	
   	$.each($('.selectedOffer_mobile'), function(){
   		$(this).html("<?php echo $this->query_model->getStaticTextTranslation('select') ?>");
   	});
   	
   	var offer_id = $(this).attr('id');
   	var cat_slug = $(this).attr('cat_slug');
   	
   	$('#check_mobile'+offer_id).addClass('activeTrial_mobile');
   	$('#checkbox_mobile_'+offer_id).prop( "checked", true );
   	$('.selectedTrial_mobile'+offer_id).html('<?php echo $this->query_model->getStaticTextTranslation('selected') ?>');
   	$('.trialErrorMessage_mobile').html('');
   	$('.trial_cat_id_mobile').val(offer_id);
   	//$('.trial_cat_id_full_form').val(offer_id);
   	
   	//$('.mini_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
   	//$('.full_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
   	
   });
   
   
   
   });
</script>

<section class="top-section" style="background-image:url('<?php echo 'upload/onlinespecial/'.$header->left_photo; ?>')  !important;">
   <span class="overlay" style="<?php echo !empty($header->background_color) ? 'background:'.$header->background_color : ''; ?>"></span>
   <div class="container">
      <div class="row">
         <div class="col-md-12">
            <div class="text-center top-block">
               <?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($header->description)); ?>
            </div>
         </div>
      </div>
   </div>
</section>
<?php } ?>

<?php //echo '<pre>onlinespecialRows'; print_r($onlinespecialRows); die;
		if(!empty($onlinespecialRows)){
			
			echo '<div id="toggle-block">';
			$a = 1;
			
			foreach($onlinespecialRows as $row){
				if($row->photo_side == "right"){
	?>
			<div  class="container share-section about-page-blocks custom-owner-section">
				  <div class="owner-section">
				  <div class="owner-image">
					  
					   <?php if(!empty($row->photo)){ ?>
						 <img data-src="upload/onlinespecial/<?= $row->photo ?>" id="reveal-image<?php echo ($a == 1) ? '' : $a; ?>" class="lazyload reveal-image" alt="<?= $this->query_model->getStrReplace($row->title); ?>" >
						 <?php }  ?>
					  <div class="slideReveal-overlay"></div>
					</div>
					<div class="owner-text-section" >
					  <div class="owner-text">
						<div class="owner-header">
						  <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($row->title)); ?></h2>
						</div>
						<div class="owner-subheader">
						  <div >
							<?= $this->query_model->getDescReplace($row->description); ?>
						  </div>
						  
						</div>
					  </div>
					</div>
				  </div>
				</div>
		<?php }else{ ?>
				<div class="container share-section about-page-blocks custom-owner-section">
				  <div class="owner-section">
				  <div class="owner-text-section" >
					  <div class="owner-text">
						<div class="owner-header">
						  <h2 ><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($row->title)); ?></h2>
						</div>
						<div class="owner-subheader">
						  <div>
							<?= $this->query_model->getDescReplace($row->description); ?>
						  </div>
						  
						</div>
					  </div>
					</div>
					
					<div class="owner-image">
					  
					   <?php if(!empty($row->photo)){ ?>
						 <img data-src="upload/onlinespecial/<?= $row->photo ?>" id="reveal-image<?php echo ($a == 1) ? '' : $a; ?>" class="lazyload reveal-image" alt="<?= $this->query_model->getStrReplace($row->title); ?>" >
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


<?php if(!empty($text_sections)){ ?>
<div class="container trial-offer-box welcome_text custom-swipe-box trial-offer-section custom-owner-section">
      <div class="owner-section">
	  <?php //$bg_overlay_color =  !empty($about_us['background_color']) ? $about_us['background_color'] : '#fff'; ?>
        <div class="owner-image" style="background:linear-gradient(0deg, <?php //echo $bg_overlay_color; ?>, <?php //echo $bg_overlay_color; ?>), url(<?php //echo 'upload/welcome_text/'.$about_us['background_image']; ?>);">
          
		   <?php if(!empty($text_sections->photo)){ ?>
			 <img data-src="<?php echo base_url().'upload/onlinespecial/'.$text_sections->photo;?>" id="reveal-image" class="lazyload image-effect reveal-image" alt="<?php $this->query_model->getDescReplace($text_sections->photo_alt_text) ?>">
			 <?php }  ?>
          <div class="slideReveal-overlay"></div>
        </div>
        <div class="owner-text-section" >
          <div class="owner-text">
            <div class="owner-header">
              <h2 ><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($text_sections->sub_title)); ?></h2>
            </div>
            <div class="owner-subheader">
				
              <div>
               <?= $this->query_model->getDescReplace($text_sections->description); ?>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
<!--<section class="ads feature-program clearfix school-owner-about custom-swipe-box" id="about-us">
	 <div class="container" id="">
		<div class="row">
		
		<?php  if(!empty($text_sections->photo)){ ?>
		   <div class="col-md-4 box">
			  <div class="relative">
				 <img src="<?php echo base_url().'upload/onlinespecial/'.$text_sections->photo;?>" class="reveal-image img-responsive school-owner-a" alt="<?php $this->query_model->getDescReplace($text_sections->photo_alt_text) ?>">
				 <div class="slideReveal-overlay"></div>
			  </div>
		   </div>
		<?php } ?>
		   <div class="col-md-8 owner-info box">
			   <h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($text_sections->sub_title)); ?></h2>
				<p><?= $this->query_model->getDescReplace($text_sections->description); ?></p>
			  
		   </div>
		</div>
	 </div>
  </section>-->
  
<?php } ?>	  
<?php if(!empty($trial_categories)){ ?>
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
   	$('.selectedTrial'+offer_id).html('<?php echo $this->query_model->getStaticTextTranslation('selected') ?>');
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
   	
   	$.each($('.selectedOffer'), function(){
   		$(this).html("<?php echo $this->query_model->getStaticTextTranslation('select') ?>");
   	});
   	
   	var offer_id = $(this).attr('id');
   	var cat_slug = $(this).attr('cat_slug');
   	
   	$('#check'+offer_id).addClass('activeTrial');
   	$('#checkbox_'+offer_id).prop( "checked", true );
   	$('.selectedTrial'+offer_id).html('<?php echo $this->query_model->getStaticTextTranslation('selected') ?>');
   	$('.trialErrorMessage').html('');
   	$('.trial_cat_id').val(offer_id);
   	//$('.trial_cat_id_full_form').val(offer_id);
   	
   	//$('.mini_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
   	//$('.full_trial_offer_form').attr('action','<?php echo base_url().$trial_offer_slug->slug.'/' ?>'+cat_slug);
   	
   });
   
   
   
   });
</script>
<div class="mobile-hidden">
<section id="web-offers">

   <div class="label-option">
   <?php if(!empty($email_options) && $email_options->require_opt_in == 1){ ?>
      <h3> 1: <?php echo $this->custom_functions_model->lower_case_text($this->query_model->getStaticTextTranslation('choose_program_of_interest')); ?></h3>
	<?php }else{ ?>
	<h3> <?php echo $this->custom_functions_model->lower_case_text($this->query_model->getStaticTextTranslation('choose_program_of_interest')); ?> : </h3>
	<?php } ?>
   </div>

   <div class="flex-box">
      <?php 
         $i = 0;
		 $p = 1;
		 
		 $totalCatArr = array();
		 $total_cats = 0;
		 foreach($trial_categories as $trial_cat){
			 if($trial_cat->hide_from_trial_page == 0){
				$totalCatArr[$trial_cat->id] = $trial_cat->id;
			 }
		 }
		 $total_cats = count($totalCatArr);
		$y = 0;
         foreach($trial_categories as $trial_cat){
         	
         	if($trial_cat->hide_from_trial_page == 0){
         	
			$isUniqueTrial = $this->query_model->isTrialOfferUnique();
			$special_offer_table = ($isUniqueTrial == "unique_") ? '_unique_specialoffer' : 'specialoffer';
			
         	$this->db->where("display_trial", 1);
         	$this->db->where("cat_id", $trial_cat->id);
         	$offers = $this->query_model->getbyTable('tbl'.$special_offer_table);
         
			$number = 3;
			if(in_array($total_cats,array(2,4))){
				$number = 2;
			}
			
			
			
			if($total_cats == 6){
				if($number != 3){
					if($i % $number == 0){
						$y = 1-$y;
					}
				}
			}else{
				if($i % $number == 0){
					$y = 1-$y;
				}
			}
			
			
			if($y == 1){
				if($total_cats == 6){
					$block_class = 'right-block 1';
					$box_class = ' right-g';
				}else{
					$block_class = 'left-block 0';
					$box_class = ' left-g';
				}
				
				$y = 1-$y;
			}else{
				if($total_cats == 6){
					$block_class = 'left-block 0';
					$box_class = ' left-g';
				}else{
					$block_class = 'right-block 1';
					$box_class = ' right-g';
				}
				
				$y = 1-$y;
			}
			
         	/*if($i % $number == 0){
         		$block_class = 'left-block 0';
         		$box_class = ' left-g';
         	}else{
				$last_box = $p / 3;
				if (is_float($last_box)) {
					$block_class = 'right-block 1';
					$box_class = ' right-g';
				} else {
					$block_class = 'left-block 2';
					$box_class = ' left-g';
				}
         		
         	}*/
         ?>
	<?php if($isUniqueTrial == ""){?>
	<div class="<?=$block_class ?> specialoffer_block 1  random-trial-<?=$trial_cat->slug; ?>">
         <h3> <?php $this->query_model->getDescReplace($trial_cat->heading); ?></h3>
         <h2> <?php $this->query_model->getDescReplace($trial_cat->name); ?></h2>
         <?php if(count($offers) > 0){ ?>
         <p><?php echo count($offers); ?>  <?php echo (count($offers) >1) ? $this->query_model->getStaticTextTranslation('web_specials') : $this->query_model->getStaticTextTranslation('web_special') ?>  <?php echo $this->query_model->getStaticTextTranslation('available'); ?></p>
         <div id="<?=$trial_cat->id; ?>" cat_slug="<?=$trial_cat->slug; ?>" class="check-select trialButton">
            <?php  if((!empty($email_options)) && ($email_options->require_opt_in == 1)){ ?>
            <a  id="check<?=$trial_cat->id; ?>"  href="javascript:void(0)" class="btn-animate  white-btn check ">
               <div class="control-group <?php echo $box_class; ?>">
                  <label class="control control-checkbox">
                     <span class="selectedOffer selectedTrial<?=$trial_cat->id; ?>"> <?php echo $this->query_model->getStaticTextTranslation('select'); ?></span>
                     <input id="checkbox_<?=$trial_cat->id; ?>"  trial_cat_id="<?=$trial_cat->id; ?>"  type="checkbox" class="trial_offer_checkbox" />
                     <div class="control_indicator"></div>
                  </label>
               </div>
            </a>
            
            <!-- <a href="<?php echo $trial_offer_slug->slug.'/'.$trial_cat->slug; ?>" class="btn-animate white-btn check ">
               <div class="control-group <?php echo $box_class; ?>">
                  <label class="control control-checkbox text-center">
                  <span class="selectedTrial<?=$trial_cat->id; ?>"> Select</span>
                  </label>
               </div>
            </a> -->
            <?php  }else{ ?>
				
				<?php 
					$view_special_url = base_url().$trial_offer_slug->slug.'/'.$trial_cat->slug;
					if($isUniqueTrial == "unique_"){
						$view_special_url = $this->query_model->getViewSpecialUrl($trial_cat);
					}
				?>
				<a  id="check<?=$trial_cat->id; ?>"  href="<?php echo $view_special_url; ?>" class="btn-animate  white-btn check ">
				   <div class="control-group <?php echo $box_class; ?>">
						  <label class="control "> <?php echo $this->query_model->getStaticTextTranslation('view_specials'); ?>
							<?php // $this->query_model->getDescReplace($trial_cat->name); ?>
						</label>
				   </div>
				</a>
			<?php } ?>
         </div>
         <?php }else{?>
         <p><?php echo $this->query_model->getStaticTextTranslation('no_web_special_available'); ?></p>
         <?php } ?>
      </div>
	<?php }else{ ?>
	<div class="<?=$block_class ?> specialoffer_block 1  random-trial-<?=$trial_cat->slug; ?>">
         <h3> <?php $this->query_model->getDescReplace($trial_cat->heading); ?></h3>
         <h2> <?php $this->query_model->getDescReplace($trial_cat->name); ?></h2>
         <p> <?php $this->query_model->getDescReplace($trial_cat->box_web_special); ?></p>
         <div id="<?=$trial_cat->id; ?>" cat_slug="<?=$trial_cat->slug; ?>" class="check-select trialButton">
		 <?php 
					$view_special_url = base_url().$trial_offer_slug->slug.'/'.$trial_cat->slug;
					if($isUniqueTrial == "unique_"){
						$view_special_url = $this->query_model->getViewSpecialUrl($trial_cat);
					}
				?>
				<a  id="check<?=$trial_cat->id; ?>"  href="<?php echo $trial_cat->box_button_url; ?>" class="btn-animate  white-btn check ">
				   <div class="control-group <?php echo $box_class; ?>">
						  <label class="control ">  <?php $this->query_model->getDescReplace($trial_cat->box_button_text); ?>
							
						</label>
				   </div>
				</a>
				
         </div>
         
      </div>
	<?php } ?>
      
      <?php $i++; $p++; 
			 if($i%$number == 0){
				echo "</div><div class='flex-box'>";
			}
	  } } ?>
   </div>
   </div>
</section>
</div>
<?php } ?>  

<div class="mobile-hidden">
<?php 
   $showMiniform = 0;
   if(!empty($email_options)){
		if($email_options->show_full_form == 1){
   			$showMiniform = 2;
   		}else{
   			$showMiniform = 1;
   		}
   }
    ?>
<?php if(!empty($email_options) && $email_options->require_opt_in == 1){ ?>	
<?php if($showMiniform != 0){ ?>
<section class="trial-form inner-trial">
    <span class="vert-set"></span>
   <div class="container">
      <div class="row">
	 
         <div class="col-md-12 text-center">
            <h2> 2: Opt-in to redeem current trial offers and view pricing & details:</h2>
            <!-- <h2>
               <?php if(!empty($email_options) && !empty($email_options->title)) {
                  $this->query_model->getDescReplace($email_options->title); 
                  }else{
                  //echo 'Opt-in to redeem current trial offers and view pricing & details:';  
                  }  ?>
               </h2>
               
                           <p>
               <?php if(!empty($email_options) && !empty($email_options->text)) {
                  $this->query_model->getDescReplace($email_options->text); 
                  }else{
                  echo 'Opt-in to redeem current trial offers and view pricing & details:';  
                  }  ?>
               </p> -->
            <p class="trialErrorMessage"></p>
			
			<div class="bg-gray center-content pt-2 container optin-form-section mobile-hidden trial_offer_bottom_form"  id="about-trial-form">
			
				  <div class="request-form-container">
					
					<div class="homepage-form-container">
					
            <?php if($showMiniform == 1){ ?>
            
			   <?php if(!empty($email_options) && $email_options->require_opt_in == 1){ ?> 
               <script>
                  $(document).ready(function(){
                  	
                  	
                  $('.contactFormSubmit_6').click(function(){
                  
                  			var err = 0
                  			var trial_id = $('.trial_cat_id').val();
                  			if(trial_id == 0){
                  				$('#form_email_6').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('select_trial_offer_cat_above'); ?></div>');
                  				//$('.trialErrorMessage').html('<h3><?php echo $this->query_model->getStaticTextTranslation('choose_trial_offer_category'); ?></h3>');
                  				return false;
                  			}
                  			$('.email_error').hide();
							
                  			//var emailfilter=/^\w+[\+\.\w-]*@([\w-]+\.)*\w+[\w-]*\.([a-z]{2,4}|\d+)$/i;
							var emailfilter=/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/;
                  			var email=$('#form_email_6').val();
                  			if(email.length == 0 || emailfilter.test($("#form_email_6").val()) == false){
                  				var err = 1;
                  				$('#form_email_6').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
                  			}else{
	
								var email_resp = checkEmailAddressIsValid(email); 
								if(email_resp == 1){
									var err = 1;
									$('#form_email_6').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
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
                  				$('#form_email_6').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
                  			} else{
                  				var email_resp = checkEmailAddressIsValid(email); 
		
								if(email_resp == 1){
									$('#form_email_6').after('<div class="reds email_error"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_email_address'); ?></div>');
								}else{
									$('.email_error').hide();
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
			<?php }else{ ?>
			 <script>
							   
					$(document).ready(function(){
						$('.contactFormSubmit_6').click(function(){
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
				if(!empty($email_options) && $email_options->require_opt_in == 0){
					$form_action_url = base_url()."starttrial/redirectEmailOptinForm";
					$goBtnClass = "only-go-button";
				}
			?>
			
               <form action="<?php echo $form_action_url; ?>"  method="post" class="get_started_form mini_form mini_trial_offer_form small_mini_form custom-program-form custom-mini-form" id="form_6">
			    <?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
                  <div class="request-form">
						 
					  <?php if(!empty($email_options) && $email_options->require_opt_in == 1){ ?> 
					   <?php if($multiSchoolOrLocation == 1 ){ ?>
					   <?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
					   <div class="form-group position_relative">
					   <label for="school_6"  class="wave-d-none">School</label>
							  <select class="form-control form_location_dropdown" name="school_interest" id="school_6" number="3">
									 <option value=""><?php echo $this->query_model->getStaticTextTranslation('Choose a Location'); ?></option>
									 <?php foreach($form_allLocations as $location): ?>
									 <option  value="<?=$location->id;?>" <?php echo (isset($sessionLeadData['school_interest']) && $sessionLeadData['school_interest'] == $location->id) ? 'selected=selected' : ''; ?>><?=$location->name;?> </option>
									 <?php endforeach;?>   
								  </select>
						</div>
						
							   <?php } ?>
					 <?php  } ?>
					 
					 
					   <?php if($this->query_model->showProgramsListOnFroms() == 1){
						$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
								if(!empty($programsArr)){
							?>
							<div class="form-group position_relative">
							<label for="program_id_6"  class="wave-d-none">Program</label>
								<select class="form-control  form_program_dropdown program_dropdown_3" name="program_id" id="program_id_6">
									 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
									 <?php foreach($programsArr as $program): ?>
									 <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
									 <?php endforeach;?>   
								  </select>
							</div>
							
						 <?php } }  ?>
						 
						
						<div class="form-group position_relative">
							<label for="form_email_6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
							 <input type="text" class="form-control  <?php echo ($this->query_model->get_gdpr_compliant() == 0) ? 'email_with_button' : ''; ?>" id="form_email_6" name="form_email_2" placeholder="Enter your email address" value="<?php echo (isset($sessionLeadData['form_email_2'])) ? $sessionLeadData['form_email_2'] : ''; ?>">
							 
						</div>
					</div>
					<div class="buttons request-form">	
					   <?php if($this->query_model->get_gdpr_compliant() == 1){?>
								<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
									<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
									
									<label for="gdpr_compliant_6"  class="wave-d-none">gdpr compliant</label>
								  <input type="checkbox" class="form-control" id="gdpr_compliant_6" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
							   </div>
							 <?php } ?>
				   
						  <?php } ?>
						
						
						 <label for="last_name_6" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
						  <input type="text"  name="last_name" id="last_name_6" class="optinlastname" placeholder="Last Name" value="">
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

						<input type="hidden" class="trial_cat_id" name="trial_offer_id" value="0" />
						<input type="hidden" name="redirection_type" value="trial_offer" />
						<input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
						<input type="hidden" name="send_location" value="0" />
						<input name="send_trial_cat_tag_ac" value="1" type="hidden">
						<label for="website_6"  class="wave-d-none">website</label>
						<input type="text" id="website_6" name="website" class="optinwebsite"  placeholder="Website" value="">
						<label for="ywedobjeo_6"  class="wave-d-none">ywedobjeo</label>
						<input type="text"  class="ywedobjeo" id="ywedobjeo_6" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
						<input type="hidden" name="miniform" value="true" />
						 
						
						  <button class="bg-primary submit-button text-white contactFormSubmit_6" name="submitEmail" value="submitEmail" type="submit" >GO<?php //echo $gdpr_compliant_submit_btn_text; ?>
									  <i class="button-icon-right fa-angle-right fas"></i>
									 </button> 
					  
                  </div>
               </form>
            
            <?php } if($showMiniform == 2){ ?>
            
                 
                     <script>
                        $(document).ready(function(){
                        		
                        $('.contactFormSubmit').click(function(){
                        		
                        			var err = 0;
                        			var trial_id = $('.trial_cat_id').val();
                        			if(trial_id == 0){
                        				$('.trialErrorMessage').html('<h3><?php echo $this->query_model->getStaticTextTranslation('choose_trial_offer_category'); ?></h3>');
                        				return false;
                        			}
                        			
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
                        			
                        			/*var last_name=$('#last_name').val();
                        			if(last_name.length == 0){
                        				var err = 1;
                        				$('#last_name').after('<div class="reds last_name_error"><?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?></div>');
                        			}*/
                        			
                        			
                        								
                        			var telephoneId = 'telephone';
                        			var phoneError = 'phone_error';
                        			var telephone=$('#'+telephoneId).val();
                        			<?php 
                           if($site_settings->international_phone_fields != 1){
                           	if($site_settings->phone_required == 1){ ?>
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
                           	if($site_settings->phone_required == 1){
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
                        			
                        			<?php /*if($this->query_model->get_gdpr_compliant() == 1){?>
										var gdpr_compliant_id= 'gdpr_compliant';
										var gdpr_compliant_error= 'gdpr_compliant_error';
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
							
							<?php /*if($this->query_model->get_gdpr_compliant() == 1){?>
								var gdpr_compliant_id= 'gdpr_compliant';
								var gdpr_compliant_error= 'gdpr_compliant_error';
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
                 
                  
                        <form action="<?=base_url().$trial_offer_slug->slug?>"  method="post" class="get_started_form mini_form online-trial-fullform full_trial_offer_form" >
						 <?php echo $this->query_model->getCaptchaInputFields('opt_in_form'); ?>
						 
						 <div class="request-form">
                           <div class="form-group position_relative " >
						    <label for="first_name" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('first_name'); ?></label>
                              <input type="text" id="first_name" name="name" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('first_name'); ?>" onfocus="this.placeholder = ''"   onBlur="textAlphabatic(this)" maxlength="<?php echo $this->query_model->fullNameInputMaxLength(); ?>" error_class="name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_first_name'); ?>" value="<?php echo (isset($sessionLeadData['name'])) ? $sessionLeadData['name'] : ''; ?>">
                            
                           </div>
                          
                           <div class="form-group position_relative " >
						   <label for="form_email" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('email'); ?></label>
                              <input type="email" name="form_email_2" id="form_email" class="contact-form-line" placeholder="<?php echo $this->query_model->getStaticTextTranslation('email'); ?>" onfocus="this.placeholder = ''" onBlur="this.placeholder = '<?php echo $this->query_model->getStaticTextTranslation('email'); ?>'"   value="<?php echo (isset($sessionLeadData['form_email_2'])) ? $sessionLeadData['form_email_2'] : ''; ?>" >
                              
                           </div>
                           <div class="form-group position_relative " >
						   <label for="telephone" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('phone'); ?></label>
                              <input type="text" name="phone" id="telephone" class="contact-form-line <?php echo $getPhoneNumberClass; ?>" placeholder="<?php echo $this->query_model->getStaticTextTranslation('phone'); ?>" onfocus="this.placeholder = ''" error_class="phone_error" onBlur="phoneValidation(this)" maxlength="<?php echo $phoneNumberMaxLength; ?>"    value="<?php echo (isset($sessionLeadData['phone'])) ? $sessionLeadData['phone'] : ''; ?>"  >
                              
                           </div>
						 
						   
							
                           <?php if($multiLocation[0]->field_value == 1  && count($form_allLocations) >= 1){ ?>
                           <div class="form-group position_relative " >
						   <label for="school"  class="wave-d-none">School</label>
                              <select class="locationBox contact-form-line form_location_dropdown" name="school_interest" id="school" number="4">
                                 <option value=""><?php echo $this->query_model->getStaticTextTranslation('Choose a Location'); ?></option>
                                 <?php foreach($form_allLocations as $location): ?>
                                 <option  value="<?=$location->id;?>" <?php echo (isset($sessionLeadData['school_interest']) && $sessionLeadData['school_interest'] == $location->id) ? 'selected=selected' : ''; ?>><?=$location->name;?> </option>
                                 <?php endforeach;?>   
                              </select>
                              
                           </div>
                           <?php } ?>
						   
						    <?php if($this->query_model->showProgramsListOnFroms() == 1){
								
									$programsArr =  $this->query_model->programsListOnFromDropdowns(); 
										if(!empty($programsArr)){
								?>
								<div class="form-group position_relative " >
								<label for="program_id"  class="wave-d-none">Program</label>
								<select class="contact-form-line  form_program_dropdown program_dropdown_4" name="program_id" id="program_id">
									 <option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>
									 <?php foreach($programsArr as $program): ?>
									 <option  value="<?=$program->id;?>" ><?=$program->program;?> </option>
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
						   
						
							 <?php if($this->query_model->get_gdpr_compliant() == 1){?>
								<div class="gdpr_checkbox email_optin_gdpr_compliant_checkbox" >
									<input type="hidden" name="ip_address" value="<?php echo $_SERVER['REMOTE_ADDR']; ?>">
									
									<label for="gdpr_compliant"  class="wave-d-none">gdpr compliant</label>
								  <input type="checkbox" class="form-control" id="gdpr_compliant" name="gdpr_compliant_checkbox" value="1"><?php echo $gdpr_compliant_txt2; ?><span><?php echo $gdpr_compliant_txt1; ?></span>
							   </div>
							 <?php } ?>
							
						
						 <label for="last_name" class="wave-d-none"><?php echo $this->query_model->getStaticTextTranslation('last_name'); ?></label>
                              <input type="text" name="last_name" id="last_name" class="contact-form-line optinlastname" placeholder="<?php echo $this->query_model->getStaticTextTranslation('last_name'); ?>"  onfocus="this.placeholder = ''" onBlur="textAlphabatic(this)" maxlength="25" error_class="last_name_error" error_msg="<?php echo $this->query_model->getStaticTextTranslation('enter_your_last_name'); ?>"   value="<?php echo (isset($sessionLeadData['last_name'])) ? $sessionLeadData['last_name'] : ''; ?>">
							  
						<label for="fax"  class="wave-d-none">fax</label>
						  <input type="text" id="fax" name="fax" class="optinfax"   placeholder="Fax Number" value="">
							<label for="comment"  class="wave-d-none">comment</label>
						   <input type="text" id="comment" name="comment" class="optincomment"   placeholder="Write your comment here..." value="">
						   
						   <label for="optincheck"  class="wave-d-none">contact me by phone</label>
							<input type="checkbox" class="optincheck" id="optincheck" name="contact_me_by_phone" value="1">
 
                           
                              <input type="hidden" name="miniform" value="true" />
							  <label for="website"  class="wave-d-none">website</label>
                              <input type="text" id="website" name="website" class="optinwebsite"  placeholder="Website" value="">
							   <label for="ywedobjeo"  class="wave-d-none">ywedobjeo</label>
								<input type="text"  class="ywedobjeo" id="ywedobjeo" name="x2o3d_<?php echo $this->query_model->setAndGetUniqueNumberForCustomField(); ?>" value="<?php echo time(); ?>"  placeholder="Serial Number"/>
                              <input type="hidden" name="page_url" value="<?php echo isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';  ?>" />
                              <input type="hidden" class="trial_cat_id" name="trial_offer_id" value="0" />
							    <input type="hidden" name="redirection_type" value="trial_offer" />
                              <input name="send_trial_cat_tag_ac" value="1" type="hidden">
                              <!--<input class="mini_formSubmit contactFormSubmit  submit <?php if($multiLocation[0]->field_value == 0){ echo 'getStartedMargin'; } else { echo 'getStartedMarginAuto'; } ?>" type="submit" class="" value="GO" />-->
							  
							  <button  name="submitEmail" value="<?php echo $gdpr_compliant_submit_btn_text; ?>" type="submit"  class="bg-primary submit-button text-white contactFormSubmit  submit ">
								  GO
								  <i class="button-icon-right fa-angle-right fas"></i>
								</button>
								
                           </div>
                        </form>
                     
               
            <?php } ?>
         </div>
         </div>
         </div>
         </div>
      </div>
   </div>
</section>
<?php } ?>
<?php } ?>
</div>

 <?php if(!empty($myTestimonials)){ ?>
    <section class="testimonial testimonial_section" id="testi-block"  style="background-image:url('<?php echo  !empty($site_settings->testimonial_background)? $site_settings->testimonial_background:'';?>')">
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
<!--<script src="js/new/jquery.maskedinput.js"></script>
   <script type="text/javascript">
   jQuery(function($){
      $(".phone_number").mask("999-999-9999",{placeholder:""});
   });
   </script>-->
   
 <script>

$(document).ready(function(){
	
			
	 $.each($('.about-page-blocks'), function() {
        setTimeout(() => {
            const $elements = {
                h2: $(this).find('.owner-text-section .owner-header h2'),
               // h3: $(this).find('.owner-text-section .owner-header h3'),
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
                h2: $(this).find('h2'),
                h3: $(this).find('h3'),
                h2: $(this).find('h2'),
                p: $(this).find('p'),
                imageOverlay: $(this).find('.slideReveal-overlay'),
                image: $(this).find('.image-effect')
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

<?php $this->load->view('includes/footer'); ?>


<?php $forms = array('opt_in_form','contact_us_form');
echo $this->query_model->getGoogleCaptchaScript($forms); ?>
