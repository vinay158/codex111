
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


 
 
 <section id="program-main" class="program-trial-form custom-swipe-box" style="background-image:url('<?php echo 'upload/program_category/'.$category_detail->background_image; ?>')  !important;">
<span class="overlay" style=" <?php echo !empty($category_detail->background_color) ? 'background:'.$category_detail->background_color.'  !important' : ''; ?>"></span>
  <div class="container">
    <div class="row">
      
      
      <div class="col-sm-12 col-md-12 text-span4 hidden-xs mobile-tab-hidden ">
        	
		<?php 
		 if($category_detail->show_override_logo == 1){
			if($site_settings[0]->override_logo == 1){
				if($category_detail->override_logo != 1){
					
				$about_header_logo = $this->query_model->getbySpecific('tbloverride_logos','s_no', $category_detail->override_logo);
				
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
		 <?php } } ?>
		 
        <div class="program-desc program-heading">
          <?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($category_detail->header_title)); ?><p></p>
          <div class="subheading"> <p><?= $this->query_model->getDescReplace($category_detail->header_desc); ?></p></div>

        </div>
      </div>
     
	  
    
  </div>
</div>
</section>
	
	  <section id="steps-3" class="custom-step-section">
		  <div class="lg-container">
			  <div class="card-title-container">
					<div class="card-title">
					  <div class="icon">1</div>
					  <h3 class="heading"><?= $this->query_model->getDescReplace($category_detail->icon_row_1); ?></h3>
					</div>
					<div class="card-title">
						<div class="icon">2</div>
					  <h3 class="heading"><?= $this->query_model->getDescReplace($category_detail->icon_row_2); ?></h3>
					</div>
					<div class="card-title">
						<div class="icon">3</div>
						<h3  class="heading"><?= $this->query_model->getDescReplace($category_detail->icon_row_3); ?></h3>
					</div>
				</div>
			</div>
		  <div class="bg-primary red-stripe reveal" style="opacity: 1;">
			<div class="slideReveal-overlay"></div>
			</div>
		</div>
	</section>	
	<!--<section id="steps-3" class="custom-swipe-box">
         <div class="container-fluid">
                         <div class="row">
                           <div class="col-sm-4">
                             <div class="icon">1</div>
                             <h3><?php $this->query_model->getDescReplace($category_detail->icon_row_1); ?></h3>
                           </div>
                           <div class="col-sm-4">
                             <div class="icon">2</div>
                             <h3><?php $this->query_model->getDescReplace($category_detail->icon_row_2); ?></h3>
                           </div>
                           <div class="col-sm-4">
                             <div class="icon">3</div>
                             <h3><?php $this->query_model->getDescReplace($category_detail->icon_row_3); ?></h3>
                           </div>
                         </div>
                       </div>
      </section>-->
	  
	  <div class="programPageSection ">
		<section id="program-top" class="white_stripe_section custom-swipe-box">
		  <div class="container">
			<div class="row">
			  <div class="col-md-12 col-sm-12">
				<h2><?= $this->query_model->getDescReplace($this->custom_functions_model->lower_case_text($category_detail->body_title)); ?></h2>
			  </div>
			</div>
		  </div>
		</section>


<?php 
	if(!empty($programs)){
		$a = 1;
		foreach($programs as $program){
			
			$top_spacing_px = ($is_mobile_and_tablet == 0 && !empty($program->program_cat_img_top_spacing)) ? $program->program_cat_img_top_spacing : '0';
			
?>
<section  id="<?php echo  str_replace(' ','-',trim($program->program)); ?>" class="<?php //echo $backgroundClass; ?> program_listing_section condensed_cat_programs <?php //echo $contentBoxClass; ?>  custom-swipe-box custom-owner-section">

  <?php if($program->cat_photo_side == "left"){ ?>
  
		<div  class="container share-section about-page-blocks">
		  <div class="owner-section">
		  
			<div class="owner-image">
			  
			   <?php if(!empty($program->program_cat_image)){ ?>
				 <img data-src="<?php echo base_url(); ?>upload/programs/<?=$program->program_cat_image;?>" id="reveal-image<?php echo ($a == 1) ? '' : $a; ?>"  style="top:<?php echo $top_spacing_px.'px !important';?>"  class="lazyload reveal-image image-effect" alt="<?= $this->query_model->getDescReplace($program->program_cat_image_alt_text); ?>" >
				 <?php }  ?>
			  <div class="slideReveal-overlay"></div>
			</div>
			<div class="owner-text-section" >
			  <div class="owner-text">
				<div class="owner-header">
				  <h2><?= $this->query_model->getStrReplace($program->program); ?></h2>
				  <?php if(!empty($program->ages)){  ?> <h3 class="ages"><?php echo $this->query_model->getStaticTextTranslation('ages'); ?>
: <?= $this->query_model->getStrReplace($program->ages); ?></h3><?php } ?>
				</div>
				<div class="owner-subheader">
				  <div >
					<?= $this->query_model->getDescReplace($program->program_cat_summary); ?>
				  </div>
				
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
		
		  <a class="learn-more" href="<?php echo $program_url; ?>"><?php echo $this->query_model->getStaticTextTranslation('learn_more'); ?></a> 
		 <?php } ?>
		   <?php if($program->receive_class_button == 1){ ?>
		  <a href="<?php echo $program->receive_button_link ?>" class="learn-more"><?= $this->query_model->getDescReplace($program->receive_button_text); ?></a> 
                  <?php } ?>
				  
				</div>
			  </div>
			</div>
		  </div>
		</div>
  <?php }else{ ?>
		
		<div  class="container share-section about-page-blocks custom-owner-section">
		  <div class="owner-section">
		  
			
			<div class="owner-text-section" >
			  <div class="owner-text">
				<div class="owner-header">
				  <h2><?= $this->query_model->getStrReplace($program->program); ?></h2>
				  <?php if(!empty($program->ages)){  ?> <h3 class="ages"><?php echo $this->query_model->getStaticTextTranslation('ages'); ?>
: <?= $this->query_model->getStrReplace($program->ages); ?></h3><?php } ?>
				</div>
				<div class="owner-subheader">
				  <div >
					<?= $this->query_model->getDescReplace($program->program_cat_summary); ?>
				  </div>
				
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
		
		  <a class="learn-more" href="<?php echo $program_url; ?>"><?php echo $this->query_model->getStaticTextTranslation('learn_more'); ?></a> 
		 <?php } ?>
		   <?php if($program->receive_class_button == 1){ ?>
		  <a href="<?php echo $program->receive_button_link ?>" class="learn-more "><?= $this->query_model->getDescReplace($program->receive_button_text); ?></a> 
                  <?php } ?>
				  
				</div>
			  </div>
			</div>
			<div class="owner-image">
			  
			   <?php if(!empty($program->program_cat_image)){ ?>
				 <img data-src="<?php echo base_url(); ?>upload/programs/<?=$program->program_cat_image;?>" id="reveal-image<?php echo ($a == 1) ? '' : $a; ?>"  style="top:<?php echo $top_spacing_px.'px !important';?>"  class="lazyload reveal-image image-effect" alt="<?= $this->query_model->getDescReplace($program->program_cat_image_alt_text); ?>" >
				 <?php }  ?>
			  <div class="slideReveal-overlay"></div>
			</div>
		  </div>
		</div>
  <?php } ?>
  
</section>
<?php $a++; } } ?>

	  
	  </div>
	  
	  
<section class="map-main" id="direction"  aria-hidden="true">
      <div id="location-map"  aria-hidden="true">
		<div id="map_div5"></div>
		</div>

      <!-- Map Form -->
      <div class="outer-form">
			<?php $this->load->view('includes/contact-form'); ?>
      </div>
    </section>
	
	
<script>

$(document).ready(function(){
	
	/*$.each($('.custom-swipe-box'), function() {
        setTimeout(() => {
            const $elements = {
                h1: $(this).find('h1'),
                h3: $(this).find('h3'),
                h2: $(this).find('h2'),
                p: $(this).find('p'),
                button: $(this).find('.custom-btn'),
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
	
	
	
$(document).ready(function() {
    // Function to handle the visibility toggle
    const handleVisibility = (entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const $element = $(entry.target);
                const $elements = {
                    h2: $element.find('h2'),
                    h3: $element.find('h3'),
                    p: $element.find('p'),
                    img: $element.find('.image-effect'),
                    custom_btn: $element.find('.learn-more'),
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
    $('.custom-swipe-box').each(function() {
        observer.observe(this);
    });
	
	
	$.each($('.custom-step-section'), function() {
        setTimeout(() => {
            const $elements = {
                h2: $(this).find('h2'),
                h3: $(this).find('h3'),
                heading: $(this).find('.heading'),
                icon: $(this).find('.icon'),
                
            };

            $.each($elements, function(_, $element) {
                if (!$element.hasClass('visible')) {
                    $element.addClass('visible');
                }
            });
        }, 500);
    });
});

	
	//school-owner-about
})
</script>

<?php $this->load->view('includes/footer'); ?>



<?php $forms = array('contact_us_form');
echo $this->query_model->getGoogleCaptchaScript($forms); ?>