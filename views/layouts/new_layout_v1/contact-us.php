<?php $this->load->view('includes/header'); ?>

<?php  $this->load->view('includes/header/masthead'); ?>
<?php $phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); 

	  $getPhoneNumberClass = $this->query_model->getPhoneNumberClass(); 
	  
	  /*** getting gdpr text **/
 $gdprCompliantText = $this->query_model->getGdprCompliantText();
 $gdpr_compliant_txt1 = (isset($gdprCompliantText['gdpr_compliant_txt1'])) ? $gdprCompliantText['gdpr_compliant_txt1'] : '';
 $gdpr_compliant_txt2 = (isset($gdprCompliantText['gdpr_compliant_txt2'])) ? $gdprCompliantText['gdpr_compliant_txt2'] : '';
 $gdpr_compliant_submit_btn_text = (isset($gdprCompliantText['gdpr_compliant_submit_btn_text'])) ? $gdprCompliantText['gdpr_compliant_submit_btn_text'] : '';
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>

<!--<section class="mobile-contact">
  <div class="container">
    <div class="row">
      <div class="col-sm-12 text-center"> <span class="no title-p"><?= $contactDetail->name; ?></span>
        <div class="row">
          <?php if($site_settings->hide_window != 'hide'): ?>
            <div class="col-xs-6 row-btn"> 
			<a class="btn btn-theme"  href="<?php echo $this->query_model->getTrialOfferUrl($site_settings->url_call_to_action); ?>" target="<?php if($site_settings->window == 'new'): echo '_blank'; endif; ?>"> 
			<?php $this->query_model->getStrReplace($site_settings->call_to_action); ?></a> 
			</div>
			<?php endif; ?><div class="col-xs-6 row-btn"> 
		  	<?php if($multiLocation[0]->field_value == 1 ){ ?>
				<a class="btn btn-theme" href="javascript:void(0);"  target="_blank"> <i class="fa fa-map-marker"></i> <?php echo ' '.count($allLocations).' '.$this->query_model->getStaticTextTranslation('locations'); ?></a>
			<?php } else{ ?>
		  	<a class="btn btn-theme" href="<?php echo  $this->query_model->getFindUs($contactDetail->address,$contactDetail->suite,$contactDetail->city,$contactDetail->state,$contactDetail->zip); ?>"  target="_blank"> <i class="fa fa-map-marker"></i> <?php echo $this->query_model->getStaticTextTranslation('find_us'); ?> </a> 
			<?php } ?> 
			
			</div>
        </div>
      </div>
      <div class="clearfix"></div>
    
    </div>
  </div>
</section> -->

<section id="main-address" class="contact-address-section" style="">
  <div class="container small-container">
    <div class="row custom-row">
     
      <div class="col-md-8 col-xs-12 col-sm-6 content">
        <div class="address">
          <h2><?=  $this->query_model->getStrReplace($contactDetail->name); ?></h2>
          <h4><i class="fa fa-phone"></i><?=  $contactDetail->phone; ?></h4>
          <h4><i class="fa fa-map-marker"></i><?php if($contactDetail->address != ''){ echo $contactDetail->address.','; } ?>
				<?php if($contactDetail->suite != ''){ echo $contactDetail->suite.','; } ?>
				<?php if($contactDetail->city != ''){ echo $contactDetail->city.','; } ?>
				<?php if($contactDetail->state != ''){ echo $contactDetail->state.' '; } ?>
				<?php if($contactDetail->zip != ''){ echo $contactDetail->zip; } ?></h4>
          <p><?= $this->query_model->getDescReplace($contactDetail->content); ?></p>
        </div>
        <div class="social-ul pull-left">
		<?php 
		$social_contact_icon_details = $this->query_model->getSocialContactIcons($contactDetail);
		//echo '<pre>'; print_r($social_contact_icon_details); die;
		if(!empty($social_contact_icon_details)){
				
					$social_contact_twitter = $social_contact_icon_details->twitter;
					$social_contact_fb = $social_contact_icon_details->fb;
				//	$social_contact_logo = $social_contact_icon_details->sitelogo;		
					$social_contact_gplus = $social_contact_icon_details->gplus;
					$social_contact_youtube = $social_contact_icon_details->youtube;
					$social_contact_instagram = $social_contact_icon_details->instagram;
					$social_contact_yelp = $social_contact_icon_details->yelp;
					$social_contact_linkedIn = $social_contact_icon_details->linkedIn;
					$social_contact_vimeo = $social_contact_icon_details->vimeo;
					$google_reviews = $social_contact_icon_details->google_reviews;
					$facebook_reviews = $social_contact_icon_details->facebook_reviews;
	
		?>
           <ul>
		    
			
			
			<?php if($facebook_reviews != ''): ?><li class="fb-review"><a href="<?= $facebook_reviews; ?>/reviews/" target="_blank"><img src="images/fbreviews.jpg" alt="Facebook Reviews"></a></li><?php endif; ?> 
			
			<?php if($google_reviews != ''): ?><li class="fb-review"><a href="https://search.google.com/local/writereview?placeid=<?= $google_reviews; ?>" target="_blank"><img src="images/googlereviews.jpg" alt="Google Reviews"></a></li><?php endif; ?> 
			
			<li class="empty"></li>
		    <?php if($social_contact_fb != ''): ?><li class="social-facebook"><a href="<?= $social_contact_fb; ?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-facebook-f fab"></i></a></li><?php endif; ?>
            <?php if($social_contact_twitter != ''): ?><li class="social-twitter"><a href="<?= $social_contact_twitter; ?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-twitter fab"></i></a></li><?php endif; ?>
            <?php if($social_contact_instagram != ''): ?><li class="social-instagram"><a href="<?= $social_contact_instagram; ?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-instagram fab"></i></a></li><?php endif; ?>
            <?php /* if($social_contact_gplus != ''): ?><li class="social-google"><a href="<?= $social_contact_gplus; ?>" target="_blank"><i class="fa fa-google-plus"></i></a></li><?php endif; */ ?>
            <?php if($social_contact_youtube != ''): ?><li class="social-youtube"><a href="<?= $social_contact_youtube; ?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-youtube fab"></i></a></li><?php endif; ?>
            <?php if($social_contact_vimeo != ''): ?><li class="social-vimeo"><a href="<?= $social_contact_vimeo; ?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-vimeo fab"></i></a></li><?php endif; ?>
			<?php if($social_contact_yelp != ''): ?><li class="social-yelp"><a href="<?= $social_contact_yelp; ?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-yelp fab"></i></a></li><?php endif; ?>
			<?php if($social_contact_linkedIn != ''): ?><li class="social-linkedin"><a href="<?= $social_contact_linkedIn; ?>" target="_blank"><span  class="wave-d-none">social</span><i class="fa-linkedin-in fab"></i></a></li><?php endif; ?> 
			
       </ul>
		<?php } ?>
        </div>
      </div>
       <div class="col-md-4 col-xs-12 col-sm-6 ">
        <div class="working-hours">
          <h3><?php //echo $this->query_model->getStaticTextTranslation('hours_of_opreation'); ?></h3>
          <div class="clearfix"></div>
		  <?php $today = date('l'); ?>
		  <div class="working-box">
			<div class="clock-box"><i class="fa fa-clock"></i></div>
			<ul>
				<?php foreach($contactTime as $contact_time){ ?>
				 <li <?php if($today == $contact_time->week_day): echo 'class = active'; endif; ?>>
					<a href="#"><span class="day"><?= $contact_time->week_day ?> </span> <span class="timing">
						<?php if($contact_time->closed != 1 && $contact_time->custom_text_checkbox != 1){ 
								$start_time = $contact_time->start_hour.':'.$contact_time->start_min.''.strtolower($contact_time->start_am_pm);
								$start_time = str_replace(':00','',date('g:ia', strtotime($start_time)));
								
								$end_time = $contact_time->end_hour.':'.$contact_time->end_min.''.strtolower($contact_time->end_am_pm);
								$end_time = str_replace(':00','',date('g:ia', strtotime($end_time)));
								//$end_time = str_replace(':00','',$end_time);
								echo $start_time.' - '.$end_time;
							} else{
								if($contact_time->custom_text_checkbox == 1){
									if(!empty($contact_time->custom_text)){ echo $contact_time->custom_text; } else{ echo $this->query_model->getStaticTextTranslation('closed'); }
								}else{
									echo $this->query_model->getStaticTextTranslation('closed');
								}
								
							}
						?>
						
						</span> 
					</a> 
				</li>
				<?php } ?>
			  </ul>
		  </div>
          
        </div>
      </div>
    </div>
  </div>
</section>

	 
 <?php if($multiSchool == 1){ ?>   
<section id="find-location">
         <div class="container">
            <div class="row text-center">
               <div class="col-md-3">
                  <h2><?php echo $this->query_model->getStaticTextTranslation('find_location'); ?></h2>
				</div>
	<?php $formPageUrl = !empty($_SERVER['REDIRECT_QUERY_STRING']) ? ltrim($_SERVER['REDIRECT_QUERY_STRING'], '/') : ''; ?>
    <form method="get" class="inline-box" action="<?php echo base_url().$formPageUrl; ?>#map_div5">
	<div class="col-md-3">
               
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
	
    <div class="col-md-6">
               
      <div class=" inline-box ">

       <div id="ajax-dropdown-city"></div>
    </div>
	</div>
    </form> 
    
               </div>
            </div>
         </div>
      </section>
 <?php } ?>
 
<!-- Map Section -->
    <section class="map-main"  aria-hidden="true">
      <div id="location-map"  aria-hidden="true">
		<div id="map_div5"></div>
		</div>

      <!-- Map Form -->
      <div class="outer-form">
			<?php $this->load->view('includes/contact-form',array('page_type'=>'contact','contactDetail'=>$contactDetail)); ?>
       </div>
    </section>
<!-- map area -->
<?php if($multiSchool == 0){ ?>
 <?php if($multiLocation[0]->field_value == 1){ ?>
 <?php if(!empty($allLocations) && count($allLocations) >= 2): ?> 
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
<?php endif; ?>
<?php } } ?>

<?php if(!empty($contactDetail->seo_text)){ ?>
<div class="description-txt">
  <div class="container  small-container">
    <div class="row">
      <div class="inner-desc preColoums">
	  		
			<p class="preDescription"><?= $this->query_model->getDescReplace($contactDetail->seo_text); ?></p>
			
       </div>
    </div>
  </div>
</div>
<?php } ?>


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
})
</script>

<!--
<script src="js/new/jquery.maskedinput.js"></script>
<script type="text/javascript">
jQuery(function($){
   $(".phone_number").mask("999-999-9999",{placeholder:""});
});
</script>-->
<?php $this->load->view('includes/footer'); ?>

<?php $forms = array('contact_us_form');
echo $this->query_model->getGoogleCaptchaScript($forms); ?>

