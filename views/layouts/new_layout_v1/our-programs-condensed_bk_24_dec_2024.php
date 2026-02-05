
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
          <?= $this->query_model->getDescReplace($category_detail->header_title); ?><p></p>
          <div class="subheading"> <p><?= $this->query_model->getDescReplace($category_detail->header_desc); ?></p></div>

        </div>
      </div>
     
	  
    
  </div>
</div>
</section>

<section id="steps-3" class="custom-swipe-box">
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
      </section>
	  
	  <div class="programPageSection ">
		<section id="program-top" class="white_stripe_section custom-swipe-box">
		  <div class="container">
			<div class="row">
			  <div class="col-md-12 col-sm-12">
				<h2><?= $this->query_model->getDescReplace($category_detail->body_title); ?></h2>
			  </div>
			</div>
		  </div>
		</section>


<?php 
	if(!empty($programs)){
		$p = 1;
		foreach($programs as $program){
			//echo '<pre>program'; print_r($program); die;
			/*$backgroundClass = 'gray-bg';
			$imageBoxClass = 'pull-left';
			$contentBoxClass = 'pull-right';*/
			
			$backgroundClass = 'gray-bg';
			if(!empty($program->program_cat_image)){
				if($program->cat_photo_side == "left"){
					$result = 1;
					$display_img = 1;
					$contentBoxClass = 'right-text';
				}elseif($program->cat_photo_side == "right"){
					$result = 0;
					$display_img = 1;
					$contentBoxClass = 'left-text';
				}
			}else{
				$result = 2;
				$display_img = 0;
				$contentBoxClass = 'center-text';
			}
			
			/*if($p % 3 == 0){
				$result = 0;
				$display_img = 1;
				$contentBoxClass = 'left-text';
			}elseif($p % 3 == 1){
				$result = 1;
				$display_img = 1;
				$contentBoxClass = 'right-text';
			}elseif($p % 3 == 2){
				$result = 2;
				$display_img = 0;
				$contentBoxClass = 'center-text';
			}*/

			if($p % 2 == 0){
				$backgroundClass = 'white-bg';
			}
?>
<section  id="<?php echo  str_replace(' ','-',trim($program->program)); ?>" class="<?= $backgroundClass; ?> program_listing_section  <?php echo $contentBoxClass; ?>  custom-swipe-box">
  <div class="container small-container">
    <div class="row">
      <div class="col-md-12">
        <div class="row">
		<?php if($display_img == 1){ ?>
          <div class="col-md-4  image-box">
          	<div class="programs-img-over">
            <?php if(!empty($program->program_cat_image)){ ?>
				<img src="<?php echo base_url(); ?>upload/programs/<?=$program->program_cat_image;?>" class="image-effect" style="top:<?php echo !empty($program->program_cat_img_top_spacing) ? $program->program_cat_img_top_spacing.'px' : '';?>" alt="<?= $this->query_model->getDescReplace($program->program_cat_image_alt_text); ?>">
			<?php } ?>
          </div>
          </div>
		<?php } ?>
          <div class="col-md-8 text-content">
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
		  <a href="<?php echo $program->receive_button_link ?>" class="load-more custom-btn"><?= $this->query_model->getDescReplace($program->receive_button_text); ?></a> 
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
    $('.custom-swipe-box').each(function() {
        observer.observe(this);
    });
});

	
	//school-owner-about
})
</script>

<?php $this->load->view('includes/footer'); ?>



<?php $forms = array('contact_us_form');
echo $this->query_model->getGoogleCaptchaScript($forms); ?>