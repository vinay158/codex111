<?php $this->load->view('includes/header'); ?>

<?php  $this->load->view('includes/header/masthead'); ?>
<?php $phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); 

	  $getPhoneNumberClass = $this->query_model->getPhoneNumberClass(); 
	  
	  $twilioApi = $this->query_model->getTwilioApiType();
	  
	/*** getting gdpr text **/
 $gdprCompliantText = $this->query_model->getGdprCompliantText();
 $gdpr_compliant_txt1 = (isset($gdprCompliantText['gdpr_compliant_txt1'])) ? $gdprCompliantText['gdpr_compliant_txt1'] : '';
 $gdpr_compliant_txt2 = (isset($gdprCompliantText['gdpr_compliant_txt2'])) ? $gdprCompliantText['gdpr_compliant_txt2'] : '';
 $gdpr_compliant_submit_btn_text = (isset($gdprCompliantText['gdpr_compliant_submit_btn_text'])) ? $gdprCompliantText['gdpr_compliant_submit_btn_text'] : '';
 
 $front_layout_type = $this->query_model->site_front_layout_type();
?>


<?php

	$contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 21);
	$contact_slug = $contact_slug[0];

	$site_settings = $this->query_model->getbyTable("tblsite");
	
	$this->db->where("published", 1);
	$this->db->where("location_type", 'regular_link');
	$this->db->order_by("pos","asc");
	$allLocations = $this->query_model->getbyTable("tblcontact");
	
	
	$this->db->where("published", 1);
	$this->db->order_by("pos","asc");
	$form_allLocations = $this->query_model->getbyTable("tblcontact");
	
	$mainLocation = $this->query_model->getMainLocation("tblcontact");
	
	$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
	
?>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script>
$(document).ready(function(){
			
		// disble browser go back button 	
		window.history.pushState(null, "", window.location.href);        
        window.onpopstate = function() {
			//setTimeout("window.location.href='<?php echo base_url().'starttrial/distoryTrialSession'; ?>'",500);
            window.history.pushState(null, "", window.location.href);
        };
		
		if (performance.navigation.type == 1) {
			setTimeout("window.location.href='<?php echo base_url(); ?>'",500);
		  }
		
});
</script>
<?php if ($this->session->userdata('cart')) {	$this->session->unset_userdata('cart');}if ($this->session->userdata('paymentResponseSession')) {	$this->session->unset_userdata('paymentResponseSession');}?>
<section class="success ">
    <div class="container small-custom-container">
      <div class="row">
        <div class="col-sm-12">
          <h2><?php echo (isset($result) && $result == 1) ? $this->query_model->getStaticTextTranslation('success') : $this->query_model->getStaticTextTranslation('failed'); ?></h2>
        </div>
      </div>
    </div>
  </section>
<section class="section " id="upgrade">
         <div class="container small-custom-container">
            <div class="row">
               <div class="col-md-10 col-md-push-1">
                  <div class="upgrade-block">
                   <?php 
						if(!empty($thankyou_msg)){
						$this->query_model->getDescReplace($thankyou_msg);
						}
					?>
				   
				   <p>
				   <?php if(isset($result) && $result == 0){ echo $error_msg;  } ?>
				   </p>
                  </div>
                  
                  <div class="upgrade-btn">
                    <a href="<?php echo base_url(); ?>" class="no-thanks"><?php echo $this->query_model->getStaticTextTranslation('go_back_homepage'); ?></a>
                  </div>
               </div>
            </div>
         </div>
 </section>
 
 
 
	

	<section class="map-main" id="direction"  aria-hidden="true">
  <div id="location-map"  aria-hidden="true">
	<div id="map_div5"></div>
	</div>

  <!-- Map Form -->
  <div class="outer-form">
		<?php $this->load->view('includes/contact-form'); ?>
   </div>
</section>
  
	
	 
<?php $this->load->view('includes/footer'); ?> 

<?php $forms = array('contact_us_form');
echo $this->query_model->getGoogleCaptchaScript($forms); ?>
