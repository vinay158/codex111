<?php 
	$front_layout_type = $this->query_model->site_front_layout_type();
	$data['front_layout_type'] = $front_layout_type;
	if($front_layout_type == "new_layout_v1"){
		$this->load->view('includes/footer/footer_new_layouts/'.$front_layout_type.'/footer_bottom', $data);
	}else{
		$this->load->view('includes/footer/footer_nav');
		$this->load->view('includes/footer/footer_aside');
		$this->load->view('includes/footer/footer_bottom');
	}
?>
<script>
 $(document).ready(function() {
    $("input[name='name'],input[name='form_email_2'],input[name='email']").on("focus click blur", function() {
		$("input[name='last_name']").val("");
    });
	
	// Handle the "Enter" key press (keyCode 13 is for "Enter" key)
    $("input[name='name'], input[name='form_email_2'], input[name='email']").on("keydown", function(event) {
      if (event.keyCode === 13) {  // Enter key
        $("input[name='last_name']").val(""); 
      }
    });
  });
</script>


<script>
	var allowedEmailFormats = [];
	<?php 
		$this->db->select('allowed_email_formats');
		$allowed_email_formats = $this->query_model->getBySpecific('tbl_chargify','id',1); 
		if(!empty($allowed_email_formats)){
			$allowed_formats = explode(',',$allowed_email_formats[0]->allowed_email_formats);
			
			foreach($allowed_formats as $key => $email_format){
	?>
		//allowedEmailFormats.push('<?php echo strtolower(str_replace('.','',$email_format)); ?>');
		allowedEmailFormats.push('<?php echo trim(ltrim(str_replace(' ','',$email_format),'.')); ?>');
	<?php
			}
		}
	?>
	
	
	function checkEmailAddressIsValid(email){
		//alert('allowedEmailFormats==>'+allowedEmailFormats); return false;
		var result = 0;
		if(email.length > 0){
			var email_domain = email.substring(email.lastIndexOf("@") +1);
			var email_sub_domain = email_domain.substring(email_domain.indexOf(".") +1);
			
			var matched = [];
			$.each( allowedEmailFormats, function( key, value ) {
				//alert(value.toLowerCase());
				if(email_sub_domain.toLowerCase() == $.trim(value.toLowerCase())){
					matched.push(value.toLowerCase());
				}
			});
			
			if(matched.length == 0){
				result = 1; // get error
			}
			
		}
		
		return result;
	}
</script>
<?php 
	$this->db->select(array('allow_multilanguage','multilanguages'));
	$multi_langages_setting = $this->query_model->getByTable('tblsite');
	
	if($multi_langages_setting[0]->allow_multilanguage == 1 && !empty($multi_langages_setting[0]->multilanguages)){
		
		$multi_languages = implode(',',unserialize($multi_langages_setting[0]->multilanguages));
		
?>
<style>
body {top: 0px !important; }
</style>

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({pageLanguage: 'en', defaultLanguage: 'en',includedLanguages: "<?php echo $multi_languages; ?>" }, 'google_translate_element');
}

$(window).load(function(){
	$('.goog-te-combo option:first').text('English');
});
</script>
<?php } ?>
<script type="text/javascript">
<?php 
	if($_SERVER['HTTP_HOST'] != "localhost"){ 

		 $files_loading_time = $this->query_model->files_loading_time();  
		 $is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
?>
$(document).ready(function() {
	setTimeout(
	  function()
	  { 
	   $('.custom_google_lng').hide();
	   $('.custom_google_lng_box').css('padding-left','15px');
	   $('.custom_google_lng_box').css('padding-right','15px');
		var google_trans_script = document.createElement("script");
		google_trans_script.src = "https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit";
		google_trans_script.type = "text/javascript";
		document.getElementsByTagName("head")[0].appendChild(google_trans_script);
		
	   }, "3000<?php //echo $files_loading_time['js_loading_time'] ?>");
	   
	   
	 
	<?php /*if(!isset($this->uri->segments[1])){ ?>
	   setTimeout(
	  function()
	  { 
	  
	  <?php if($is_mobile_and_tablet == 1){ ?>
		if(document.createStyleSheet) {
			  document.createStyleSheet('<?php echo base_url(); ?>css/v5/bootstrap.min.css');
			}
			else {
			  var styles = "@import url('<?php echo base_url(); ?>css/v5/bootstrap.min.css');";
			  var bootstrap_css=document.createElement('link');
			  bootstrap_css.rel='stylesheet';
			  bootstrap_css.href='data:text/css,'+escape(styles);
			  document.getElementsByTagName("head")[0].appendChild(bootstrap_css);
			}
			
		
			if(document.createStyleSheet) {
			  document.createStyleSheet('<?php echo base_url(); ?>css/v5/main.css');
			}
			else {
			  var styles = "@import url('<?php echo base_url(); ?>css/v5/main.css');";
			  var main_css=document.createElement('link');
			  main_css.rel='stylesheet';
			  main_css.href='data:text/css,'+escape(styles);
			  document.getElementsByTagName("head")[0].appendChild(main_css);
			}
			
			if(document.createStyleSheet) {
			  document.createStyleSheet('<?php echo base_url(); ?>css/v5/master.css');
			}
			else {
			  var styles = "@import url('<?php echo base_url(); ?>css/v5/master.css');";
			  var master_css=document.createElement('link');
			  master_css.rel='stylesheet';
			  master_css.href='data:text/css,'+escape(styles);
			  document.getElementsByTagName("head")[0].appendChild(master_css);
			}
			
			
        	
	  <?php } ?>
	  
	      <?php 
        		$this->db->where('main_theme',1);
        		$active_theme = $this->query_model->getbyTable('tblthemes');
        			if(!empty($active_theme)){
        	?>
        	
        	    if(document.createStyleSheet) {
    			  document.createStyleSheet('<?php echo base_url()."upload/themes/".$active_theme[0]->files; ?>');
    			}
    			else {
    			  var styles = "@import url('<?php echo base_url()."upload/themes/".$active_theme[0]->files; ?>');";
    			  var theme_css=document.createElement('link');
    			  theme_css.rel='stylesheet';
    			  theme_css.href='data:text/css,'+escape(styles);
    			  document.getElementsByTagName("head")[0].appendChild(theme_css);
    			}
        	<?php } ?>
			
			if(document.createStyleSheet) {
			  document.createStyleSheet('<?php echo base_url(); ?>/custom.css');
			}
			else {
			  var styles = "@import url('<?php echo base_url(); ?>/custom.css');";
			  var custom_css=document.createElement('link');
			  custom_css.rel='stylesheet';
			  custom_css.href='data:text/css,'+escape(styles);
			  document.getElementsByTagName("head")[0].appendChild(custom_css);
			}
			
			
			if(document.createStyleSheet) {
			  document.createStyleSheet('<?php echo base_url(); ?>css/v5/jcarousel.responsive.css');
			}
			else {
			  var styles = "@import url('<?php echo base_url(); ?>css/v5/jcarousel.responsive.css');";
			  var jcarousel_css=document.createElement('link');
			  jcarousel_css.rel='stylesheet';
			  jcarousel_css.href='data:text/css,'+escape(styles);
			  document.getElementsByTagName("head")[0].appendChild(jcarousel_css);
			}
			
	   }, "<?php echo $files_loading_time['css_loading_time'] ?>");
	   
	   setTimeout(
		  function()
		  { 
			$('#custom_overlay').remove();
				
		   }, "<?php echo $files_loading_time['gif_loading_time'] ?>");
	   
	<?php }*/ ?>
	   
});

<?php } ?>
</script>
<?php if($_SERVER['HTTP_HOST'] == "localhost"){ ?>
<script type="text/javascript" src="https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async></script>
<?php } ?>


  <?php 
	$thankyouMessage = $this->session->userdata('thankyouMessage');
	$is_mat_api_apply = $this->session->userdata('is_mat_api_apply');
	if(!empty($thankyouMessage)){
		$this->query_model->saveFormDataOnMATApi($thankyouMessage);
	}
  ?>
<?php $phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); ?>
<?php $this->query_model->generatingUniqueIds();  ?>
<input type="hidden" id="site_currency_type" value="<?php echo $this->query_model->getSiteCurrencyType(); ?>" >
<?php 
  $website_settings = $this->query_model->getbySpecific('tblsite','id', 1);
  //if($website_settings[0]->phone_required == 0){
  if($website_settings[0]->international_phone_fields != 1){ ?>
<script>
  function set(elem)
  {
  	var x = '';
  	var error_class = $(elem).attr("error_class");
  	var value = $(elem).val();
  	value = value.replace(/\s+/g, '');
  	if (!$.isNumeric(value )) { 
  		$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  		$(elem).val('');
  	}
  	
  	if($(elem).val().length <= 3){
  		$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  	}else if($(elem).val().length <= 5 && $(elem).val().length > 3){
  		x = $(elem).val().replace(/\D/g, '').match(/(\d{3})/);
  		$(elem).val('' + x[1] + ' ');
  		$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  	}
  	else if($(elem).val().length <= 9 && $(elem).val().length > 3){
  		x = $(elem).val().replace(/\D/g, '').match(/(\d{3})(\d{3})/);
  		$(elem).val('' + x[1] + ' ' + x[2] + ' ');
  		$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  	}
  	else if($(elem).val().length <= 11 && $(elem).val().length > 9){
  		x = $(elem).val().replace(/\D/g, '').match(/(\d{3})(\d{3})(\d{4})/);
  		$(elem).val('' + x[1] + ' ' + x[2] + ' ' + x[3]);
  		$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  	}else{
  		x = $(elem).val().replace(/\D/g, '').match(/(\d{3})(\d{3})(\d{4})/);
  		$(elem).val('' + x[1] + ' ' + x[2] + ' ' + x[3]);
  	}
  	
  	
  	if($(elem).val().length <= 11){
  		$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  	  }else{
  		
  		$(elem).removeClass('phone_number');
  		
  		$('.'+error_class).hide();
  		
  	  }
     }
</script>
<?php } //} ?>
<script>
  function textAlphabatic(elem){
  	var error_class = $(elem).attr("error_class");
  	var error_msg = $(elem).attr("error_msg");
  	var field_name = $(elem).attr("name");
	
  	var value = $.trim($(elem).val());
  	if(/^\s*$/.test(value)){
  		value = '';
  	}
  	
  	if (! /^[a-zA-Z ]+$/.test(value)) {
  		$(elem).after('<div class="reds '+error_class+' ">'+error_msg+'</div>');
  		$(elem).val('');
  	}else{
  		if(value.length > 25){
  			$(elem).after('<div class="reds '+error_class+' ">'+error_msg+'</div>');
  			$(elem).val('');
  		}else{
			if(field_name == "name"){
				if(! /\s/g.test(value)){
					$(elem).after('<div class="reds '+error_class+' ">'+error_msg+'</div>');
					$(elem).val(value);
				}
			}else{
				$(elem).val(value);
				$('.'+error_class).hide();
			}
  			
  		}
  	}
  }
  
  function phoneValidation(elem){
  	var error_class = $(elem).attr("error_class");
  	var value = $(elem).val();
  	//var int_value = (int)value;
  	//alert(int_value);
  	<?php 
    if($website_settings[0]->international_phone_fields != 1){
    	if($website_settings[0]->phone_required == 1){ ?>
  			if(value.length <= <?php echo $phoneNumberMaxLength - 1; ?>){
  				$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  				$(elem).val(value);
  			}else if(value.length > <?php echo $phoneNumberMaxLength; ?>){
  				$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  				$(elem).val(value);
  			}else{
  				$('.'+error_class).hide();
  			}
  			<?php }else{ ?>
  			if(value.length <= <?php echo $phoneNumberMaxLength - 1; ?> && value.length > 0){
  				$(elem).after('<div class="reds '+error_class+' "><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  				$(elem).val(value);
  			}else{
  				$('.'+error_class).hide();
  			}
  		<?php } } else{ 
				if($website_settings[0]->phone_required == 1){
				?>
  				<?php if($website_settings[0]->international_phone_masking == 0){ ?> 
					var filter = /^[- +()]*[0-9][- +()0-9]*$/;
					
					if (filter.test(value)) {
						<?php $country_phone_code = $this->query_model->getCountryPhoneCode($website_settings[0]->country_code); ?>
						if(value.slice(0,1) == 0){
							$(elem).val(value.substring(1));
						}else if(value.slice(0,1) == '+'){
							var country_code = "+"+"<?php echo $country_phone_code; ?>";
							$(elem).val(value.substring(country_code.length));
						}
						$('.'+error_class).hide();
					}
					else {
						$(elem).after('<div class="reds '+error_class+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
						$(elem).val(value);
					}
				<?php }else{ ?>
					var filter = /^[- +()]*[0-9][- +()0-9]*$/;
					if (filter.test(value)) {
						$('.'+error_class).hide();
					}
					else {
						$(elem).after('<div class="reds '+error_class+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
						$(elem).val(value);
					}

				<?php } ?>
				
  			  	
  					 
  				<?php 		}else{ ?>
  					if(telephone.length == 0){
  						$('.'+error_class).hide();
  					}else{
						//alert('testing');
  						var filter = /^[- +()]*[0-9][- +()0-9]*$/;
  						if (filter.test(value)) {
  							$('.'+error_class).hide();
  						}
  						else {
  							$(elem).after('<div class="reds '+error_class+'"><?php echo $this->query_model->getStaticTextTranslation('enter_valid_phone_number'); ?></div>');
  							$(elem).val(value);
  						}	
  					}
  							
  				<?php		}	?> 
  				
  				<?php }?>
  	
  	
  }
  
  
  
  $('body').on('keyup','.international_phone_number',function(){
	  <?php 
		if($website_settings[0]->international_phone_fields == 1){ 
			if($website_settings[0]->phone_required == 1){
				if($website_settings[0]->international_phone_masking == 1){
					$country_phone_code = $this->query_model->getCountryPhoneCode($website_settings[0]->country_code);
	?>
		<?php if($country_phone_code == 44){ ?>
			var country_code = "+"+"<?php echo $country_phone_code; ?>";
		<?php }else{ ?>
			var country_code = "<?php echo $country_phone_code; ?>";
		<?php } ?>
		
		var phoneNumber = $(this).val();
		 
		/*if (phoneNumber.startsWith(country_code) && phoneNumber.charAt(country_code.length) === '0') {
            // Remove the 0 after the country code
            var newPhoneNumber = country_code + phoneNumber.substring(country_code.length + 1);
           
            // Update the input field with the modified phone number
            $(this).val(newPhoneNumber);
        }*/
		
		var cleanedNumber = phoneNumber.replace(/[^\d+]/g, '');
    
		// Check if the phone number starts with +44 and the first character after +44 is '0'
		if (cleanedNumber.startsWith(country_code) && cleanedNumber.charAt(country_code.length) === '0') {
			// Remove the first '0' after +44
			var newPhoneNumber = country_code + cleanedNumber.substring(country_code.length + 1);
			
			 $(this).val(newPhoneNumber);
		}
		
	<?php
				}
			}
		}
	  ?>
  })
  
  
  /*function phoneValidation(elem){
  	var error_class = $(elem).attr("error_class");
  	var value = $(elem).val();
  	//var int_value = (int)value;
  	//alert(int_value);
  	if (!$.isNumeric(value ) && value != '') {
  		//alert(1);
  		$(elem).after('<div class="reds '+error_class+' ">Enter a valid phone number</div>');
  		$(elem).val(value);
  	}else{
  		//alert(2);
  		<?php 
    if($website_settings[0]->international_phone_fields != 1){
    	if($website_settings[0]->phone_required == 1){ ?>
  			if(value.length <= 9){
  				$(elem).after('<div class="reds '+error_class+' ">Enter a valid phone number</div>');
  				$(elem).val(value);
  			}else if(value.length > 10){
  				$(elem).after('<div class="reds '+error_class+' ">Enter a valid phone number</div>');
  				$(elem).val(value);
  			}else{
  				$('.'+error_class).hide();
  			}
  			<?php }else{ ?>
  			if(value.length <= 9 && value.length > 0){
  				$(elem).after('<div class="reds '+error_class+' ">Enter a valid phone number</div>');
  				$(elem).val(value);
  			}else{
  				$('.'+error_class).hide();
  			}
  		<?php } }  ?>
  		
  	}
  	
  	
  } */
   
</script>


<!-- <script src="js/jquery.maskedinput_new.js" type="text/javascript"></script> -->
<script src="js/v5/jquery.mask_new2.js" type="text/javascript"></script>
<script>
  $(document).ready(function(){
  	$('.phone_number').mask('(000) 000-0000');
	
	<?php if($website_settings[0]->international_phone_masking == 1 && !empty($website_settings[0]->international_phone_masking_format)){ ?>
		var international_phone_masking_format = "<?php echo $website_settings[0]->international_phone_masking_format; ?>";
		$('.international_phone_number').mask(international_phone_masking_format);
	<?php } ?>
  	
  	// getting contact slug onchange location dropdown
  	$('body').on('change','.getContactPageUrl', function()
  	{
  		if($(this).val() != '')
  		{
  			
  			var location_slug = $('option:selected', this).attr('slug');
  			
  			<?php $contact_slug = $this->query_model->getbySpecific('tblmeta', 'id', 38); ?>
  			
  			var contact_url = '/<?php echo !empty($contact_slug) ? $contact_slug[0]->slug : ''; ?>/'+location_slug;
  			
  			$('.conatct_page_url').val(contact_url);
  		}
  	})
  });
  /*jQuery(function($){
     $(".phone_number").mask("(999) 999-9999",{placeholder:"(XXX) XXX-XXXX"});
  });*/
   /*$('.phone_number')
          
  	.keydown(function (e) {
  		var key = e.charCode || e.keyCode || 0;
  		$phone = $(this);
                  <?php 
    $international_phone_validation = $this->query_model->checkInternationalPhoneField();
        
        if($international_phone_validation == 'off'){
    ?> 
                 
  		// Auto-format- do not expose the mask as the user begins to type
  		if (key !== 8 && key !== 9) {
  			if ($phone.val().length === 3) {
  				$phone.val($phone.val() + ' ');
  			}
  						
  			if ($phone.val().length === 7) {
  				$phone.val($phone.val() + ' ');
  			}
  		}
                      <?php } ?>
  		// Allow numeric (and tab, backspace, delete) keys only
  		return (key == 8 || 
  				key == 9 ||
  				key == 46 ||
  				(key >= 48 && key <= 57) ||
  				(key >= 96 && key <= 105));
                         
  	})
  	
  	.bind('focus click', function () {
  		$phone = $(this);
  		
  		if ($phone.val().length === 0) {
  			$phone.val('');
  		}
  		else {
  			var val = $phone.val();
  			//$phone.val('').val(val); // Ensure cursor remains at the end
  		}
  	})
  	
  	.blur(function () {
  		$phone = $(this);
  		
  		if ($phone.val() === '(') {
  			$phone.val('');
  		}
  	}); */
  	
  	
  	
  	/*function getContactPageUrl(location_name){
  		var location  = $(location_name).attr('slug');
  		alert(location); return false;
  		
  	} */
  	
  	
  
   
</script>


	
<?php 
  $currentpageurl = '';
   if(isset($_SERVER['REQUEST_URI']) && $_SERVER['REQUEST_URI'] != '/'){
   $folder_name = $_SERVER['CONTEXT_PREFIX'];
   $_SERVER['REQUEST_URI'] = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
   
   $currentpageurl = explode('/',$_SERVER['REQUEST_URI']);
   
   $currentpageurl = $currentpageurl[1];
  
   
   $contactMetaUrl = $this->query_model->getbySpecific('tblmeta', 'id', 38);
   
   $contactMetaUrl = $contactMetaUrl[0];
   if($contactMetaUrl->slug == $currentpageurl){
    $currentpageurl = $contactMetaUrl->slug;
   } else {
    $currentpageurl = '';
   }
   
  } 
  
  
  $home_program_map_zoom = '';
  $multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
  if($multiLocation[0]->field_value == 1){
  $site_set = $this->query_model->getbyTable("tblsite");
  $folder_name = $_SERVER['CONTEXT_PREFIX'];
  $_SERVER['REQUEST_URI'] = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
  $page_slug = explode('/',$_SERVER['REQUEST_URI']);
  //echo '<pre>'; print_r($page_slug); die;
  $program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
  if(!empty($page_slug[1])){
  	if( $page_slug[1] == $program_slug[0]->slug){
  		$home_program_map_zoom = $site_set[0]->home_program_map_zoom;	
  	}else{
  		$home_program_map_zoom = '';
  	}
  }else{
  	$home_program_map_zoom = $site_set[0]->home_program_map_zoom;	
  }
  }
  
  
  
  ?>
<!-- jQuery -->
<!-- <script src="js/new/jquery.js"></script>
  --> <script src="js/new/main.js" type="text/javascript"></script>
<!-- Bootstrap Core JavaScript -->
<script src="js/new/bootstrap.min.js" type="text/javascript"></script>
<!-- Script to Activate the Carousel -->
<script>
$('.carousel_testi').carousel({
      interval: 6000 //changes the speed
  
  })
  
  $('.carousel_slider').carousel({
      interval: 5000 //changes the speed
  
  })
  
  $('.carousel').carousel({
      interval: false //changes the speed
  
  })
</script>
<script type="text/javascript">
  $(document).ready(function(){
      $('.google-maps').click(function () {
          $('.google-maps iframe').css("pointer-events", "auto");
      });
  });
</script>
<script src="js/v5/imagesloaded.pkgd.min.js" type="text/javascript"></script> 
<script src="js/v5/plugins.js" type="text/javascript"></script> 
<script type="text/javascript" src="js/v5/jquery.jcarousel.min.js"></script> 
<script type="text/javascript" src="js/v5/jcarousel.responsive.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async></script>
		
	<?php if($this->query_model->get_gdpr_compliant() == 1){ ?>	
		<link rel="stylesheet" href="cookie_disclamier/css/cookieDisclaimer.css">
       <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"  type="text/javascript"></script>
        <script src="cookie_disclamier/jquery.cookieDisclaimer.js" type="text/javascript"></script>

		<script>
			$(function() {
				$('body').cookieDisclaimer({
                    style: "dark",
                    text: '<?php echo $this->query_model->getStaticTextTranslation('cookies_disclimer'); ?>',
                    policyBtn: {
                        active: false,
                        text: "Click Here",
                        link: "http://www.jqueryscript.net/privacy/"
                    },
					acceptBtn: {
                         text: "Close",
                    }
				});
                var cd = $('body').data('plugin_cookieDisclaimer');
                cd.cookiesList('html','#cookieList');
			});

		</script>
	<?php } ?>
	
<?php $cronJobs = $this->query_model->checkCronJobsForCoupons(); ?>


<script>
$(window).load(function(){
	<?php  
		if($this->query_model->showProgramsListOnFroms() == 1){
			$this->db->where('id',1);
			$multiLocation = $this->query_model->getByTable('tblconfigcalendar');
			
			if($multiLocation[0]->field_value == 1){
	?>
		$('.form_program_dropdown').attr('disabled',true);
		<?php } } ?>
		

	$.each($('.form_location_dropdown'), function(){
		var location_id  = $(this).val();
		var number = $(this).attr('number');
		
		if(location_id != ''){
			
			$.ajax({

						url : '<?php echo base_url("site/get_program_ids_by_location_id"); ?>',
							type : 'POST',
							dataType :'json',
							data :{location_id:location_id},
							success:function(data){
								if(data != ''){
									
									$('.program_dropdown_'+number).empty();
									
									$('.program_dropdown_'+number).append('<option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>');
									$.each(data, function(index, element) {
										$('.program_dropdown_'+number).append('<option value="'+element.id+'">'+element.program+'</option>');
									});
									
									$('.program_dropdown_'+number).removeAttr('disabled');
									
								}
							}

					});
		}
	})
})
	$(document).ready(function(){
		<?php if(isset($cronJobs['trial_offer']) && $cronJobs['trial_offer'] == 1){ ?>
		$.ajax({ 					
				type: 'POST',						
				url: '<?php echo base_url(); ?>site/checkExpiredTrialOfferCoupons',
				data: { type : "checkExpiredTrialOffer"}
				
				}).done(function(msg){
				
			});
		<?php } ?>	
		
		<?php if(isset($cronJobs['trial_offer']) && $cronJobs['trial_offer'] == 1){ ?>
		$.ajax({ 					
				type: 'POST',						
				url: '<?php echo base_url(); ?>site/checkExpiredDojocartCoupons',
				data: { type : "checkExpiredDojocart"}
				
				}).done(function(msg){
				
				
			});
		<?php } ?>
		
		
		$('.form_location_dropdown').change(function(){
				var location_id = $(this).val();
				var number = $(this).attr('number');
				//alert(number); return false;
				if(location_id != '' || location_id != null){
					$.ajax({

						url : '<?php echo base_url("site/get_program_ids_by_location_id"); ?>',
							type : 'POST',
							dataType :'json',
							data :{location_id:location_id},
							success:function(data){
								if(data != ''){
									
									$('.program_dropdown_'+number).empty();
									
									$('.program_dropdown_'+number).append('<option value=""><?php echo $this->query_model->getStaticTextTranslation('choose_a_program'); ?></option>');
									$.each(data, function(index, element) {
										$('.program_dropdown_'+number).append('<option value="'+element.id+'">'+element.program+'</option>');
									});
									
									$('.program_dropdown_'+number).removeAttr('disabled');
									//$(this).parent().parent('form').find('.form_program_dropdown').removeAttr('disabled');
								//	$('.form_location_dropdown').removeAttr('disabled');
									
								}
							}

					});
				}
				
			})
			
			
		$('.trial_offer_button').click(function(){
			var redirect_url = $(this).attr('url');
			
			$('.redirect_url').val(redirect_url);
			$('#trial_offer_link_form').submit();
			
			
		})
		
		$('.nestedSchoolLocation').click(function(){
			var location_id = $(this).attr('location_id');
			
			if(location_id != '' && location_id > 0){
				$.ajax({

						url : '<?php echo base_url("site/ajaxPopupForNestedSchool"); ?>',
							type : 'POST',
							dataType :'html',
							data :{location_id:location_id},
							success:function(data){
								//alert(data);
								$('.nestedSchoolPopup').html(data);
							}
					});
			}
		})
	})
</script>
<div class="nestedSchoolPopup"></div>

		
<?php $site_settings = $this->query_model->getbyTable("tblsite"); ?>
<?php if($_SERVER['SERVER_NAME'] != 'dojoservers.com'){ ?>
<script src="https://maps.googleapis.com/maps/api/js?key=<?php echo $site_settings[0]->map_api_key; ?>&libraries=places&callback=initMap"></script>
<?php }else{ ?>
<script type="text/javascript" src="https://maps.googleapis.com/maps/api/js?v=3.exp"></script>
<?php } ?> 
<!-- AIzaSyAKxOnTZybksn5qmhRCKoslYLQN0gB8XnE -->
<!-- script for small map 1 -->
<?php if(!empty($allLocations) && count($allLocations) > 1): ?> 

<?php 
	$i = 1;
	foreach($allLocations as $location){
		 $map_marker_info = $this->query_model->getMapPinAddress($location->slug, $location->name, $location->address, $location->suite, $location->city, $location->state, $location->zip, $currentpageurl);
?>
<script type="text/javascript">
  function initialize() {
  	
  	/****** Change latitude and longitude here ******/
  	
  	
   		var myLatlng = new google.maps.LatLng(<?= $location->latitude ?>, <?= $location->longitude ?>);
  		
  	
  	/****** Map Options *******/
   		var mapOptions = {
     			zoom: <?= $location->map_zoom_level ?>,
  			mapTypeId: google.maps.MapTypeId.ROADMAP,
  			disableDefaultUI: true,
  			scrollwheel: false,
  			navigationControl: false,
  			mapTypeControl: false,
  			scaleControl: false,
  			draggable: true,
     			center: myLatlng,
  			
  			
  			
   			};
  	
  	
   		var map = new google.maps.Map(document.getElementById('location_map_'+'<?php echo $i; ?>'), mapOptions);
  	
  	
  	map.set('styles', [
   {
     featureType: 'administrative',
     elementType: 'labels.text.fill',
     stylers: [
       { color: '#444444' }
     ]
   }, {
     featureType: 'landscape',
     elementType: 'all',
     stylers: [
       {  color: '#f2f2f2'  }
     ]
   }, {
     featureType: 'poi',
     elementType: 'all',
     stylers: [
       { visibility:"off" }
     ]
   }, {
     featureType: 'road',
     elementType: 'all',
     stylers: [
       { saturation:-100 },
       { lightness: 45 }
     ]
   }
   
   
   , {
     featureType: 'road.highway',
     elementType: 'all',
     stylers: [
       { visibility:'simplified' }
     ]
   }, {
     featureType: 'road.arterial',
     elementType: 'labels.icon',
     stylers: [
       { visibility:"off" }
     ]
   }, {
     featureType: 'transit',
     elementType: 'all',
     stylers: [
       { visibility:"off" }
     ]
   }, {
     featureType: 'water',
     elementType: 'all',
     stylers: [
       { color:"#91d5e4" },
       { visibility:"on" }
     ]
   }
   
   
   , {
     featureType: 'water',
     elementType: 'geometry.fill',
     stylers: [
       { lightness:"55" }
     ]
   }
   , {
     featureType: 'water',
     elementType: 'labels.text.fill',
     stylers: [
       { color:"#ceedf3"},
       { visibility:"off" },
       {weight:"0.01"}
     ]
   }
   , {
     featureType: 'water',
     elementType: 'labels.text.stroke',
     stylers: [
       { color:"#ceedf3" }
     ]
   }
   
  ]);
  	/****** Info Window Contents *******/
   		var contentString = '<?= $map_marker_info ?>';
  	
  
  	var infowindow = new google.maps.InfoWindow({
  	  		content: contentString,
  			disableAutoPan: true,
  			
  			
  		});
  
  	
  	/****** Map Marker Options *******/
  	var marker = new google.maps.Marker({
  	  		position: myLatlng,
  	  		map: map,
  	  		title: '<?php echo $this->query_model->replaced_single_comma($location->name); ?>',
  			
  		});
  		map.panBy(0, -80);
   
  	/****** Info Window With Click *******/
  	google.maps.event.addListener(marker, 'click', function() {
  		infowindow.open(map,marker);
  	});
   
   		/****** Info Window Without Click *******/
     	infowindow.open(map,marker);
  }
  
  google.maps.event.addDomListener(window, 'load', initialize);
  
  
</script> 
<?php $i++; } ?>


<?php endif; ?>

<?php     

  if(isset($_GET['city']) && !empty($_GET['city'])){
    $allLocations = $this->query_model->getLocationsListByCity($_GET['city']);
	//echo '<pre>allLocations'; print_r($allLocations); die;
  }
?>


<script>
  var infowindow = null;
  google.maps.event.addDomListener(window, 'load', initialize);
  <?php 
    $zoomLevel = 14;
    
	$multiSchoolValue = $this->query_model->getbyTable("tblconfigcalendar");
	$multiSchoolValue = isset($multiSchoolValue[11]) ? $multiSchoolValue[11]->field_value : 0;

	if(empty($mainLocation)){
      $mainLocation = $this->query_model->getMainLocation("tblcontact");
     }
    //echo '<pre>'; print_r($about_ContactDetail); die;
    if(!empty($contactDetail) && empty($about_ContactDetail)){
    	if(!empty($home_program_map_zoom)){
    		$zoomLevel = $home_program_map_zoom;
    	}else{
    		$zoomLevel = $contactDetail->single_map_zoom_level;
    	}
    	$mainLat = $contactDetail->latitude;
    	$mainLong = $contactDetail->longitude;
    	$mainLoca_id = $contactDetail->id;
    }elseif(!empty($about_ContactDetail)){
    		if(!empty($home_program_map_zoom)){
    			$zoomLevel = $home_program_map_zoom;
    		}else{
    			$zoomLevel = $about_ContactDetail[0]->single_map_zoom_level;
    		}
    		$mainLat = $about_ContactDetail[0]->latitude;
    		$mainLong = $about_ContactDetail[0]->longitude;
    		$mainLoca_id = $about_ContactDetail[0]->id;
    		
    } else {
    	$mainLat = $mainLocation[0]->latitude;
    	$mainLong = $mainLocation[0]->longitude;
    	if(!empty($multiLocation)){
    		if($multiLocation[0]->field_value == 0){
    			$mainLoca_id = $mainLocation[0]->id;
    		}else{
    			$mainLoca_id = 0;
    		}
    	}
    	
    	if(!empty($home_program_map_zoom)){
    		$zoomLevel = $home_program_map_zoom;
    	}else{
    		$zoomLevel = $mainLocation[0]->single_map_zoom_level;
    	}
    }
	
	if(isset($_GET['city']) && !empty($_GET['city'])){
			if(!empty($allLocations)){
				$mainLat = $allLocations[0]->latitude;
				$mainLong = $allLocations[0]->longitude;
				$zoomLevel = $allLocations[0]->single_map_zoom_level;
			}
	}else{
		if($multiSchoolValue == 1){
			$mainLat = $mainLocation[0]->latitude;
            $mainLong = $mainLocation[0]->longitude;
			$zoomLevel = 4;
			
			if(preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"])){
				$mainLat = $mainLocation[0]->latitude;
                $mainLong = $mainLocation[0]->longitude;
			}
		}
	}
	
	
		if(preg_match("/(android|avantgo|blackberry|bolt|boost|cricket|docomo|fone|hiptop|mini|mobi|palm|phone|pie|tablet|up\.browser|up\.link|webos|wos)/i", $_SERVER["HTTP_USER_AGENT"])){
			$zoomLevel = $zoomLevel - 1;
		}

    
    //home_program_map_zoom
    
    
    ?>
  function initialize() {
    var centerMap = new google.maps.LatLng(<?= $mainLat; ?>, <?= $mainLong; ?>);
  var isDraggable = $(document).width() > 768 ? true : false;
     var myOptions = {
   draggable: isDraggable,
      zoom: <?= $zoomLevel; ?>,
      center: centerMap,
      scrollwheel: false,
      mapTypeId: 'roadmap', 
  zoomControlOptions: true,
      zoomControlOptions : {
           position    : google.maps.ControlPosition.RIGHT_TOP,
      },
    }
  
    var map = new google.maps.Map(document.getElementById("map_div5"), myOptions);
	map.set('styles', [
  {
  featureType: 'administrative',
  elementType: 'labels.text.fill',
  stylers: [
    { color: '#444444' }
  ]
  }, {
  featureType: 'landscape',
  elementType: 'all',
  stylers: [
    {  color: '#f2f2f2'  }
  ]
  }, {
  featureType: 'poi',
  elementType: 'all',
  stylers: [
    { visibility:"off" }
  ]
  }, {
  featureType: 'road',
  elementType: 'all',
  stylers: [
    { saturation:-100 },
    { lightness: 45 }
  ]
  }
  
  
  , {
  featureType: 'road.highway',
  elementType: 'all',
  stylers: [
    { visibility:'simplified' }
  ]
  }, {
  featureType: 'road.arterial',
  elementType: 'labels.icon',
  stylers: [
    { visibility:"off" }
  ]
  }, {
  featureType: 'transit',
  elementType: 'all',
  stylers: [
    { visibility:"off" }
  ]
  }, {
  featureType: 'water',
  elementType: 'all',
  stylers: [
    { color:"#91d5e4" },
    { visibility:"on" }
  ]
  }
  
  
  , {
  featureType: 'water',
  
  elementType: 'geometry.fill',
  stylers: [
    { lightness:"55" }
  ]
  }
  , {
  featureType: 'water',
  elementType: 'labels.text.fill',
  stylers: [
    { color:"#ceedf3"},
    { visibility:"off" },
    {weight:"0.01"}
  ]
  }
  , {
  featureType: 'water',
  elementType: 'labels.text.stroke',
  stylers: [
    { color:"#ceedf3" }
  ]
  }
  
  ]);
    setMarkers(map, sites);
  
   
  }
  <?php //echo '<pre>'; print_r($mainLocation); die; ?>
  <?php if($multiLocation[0]->field_value == 0): 
   // $mainLocationAddress = $mainLocation[0]->address.' '.$mainLocation[0]->city.' '.$mainLocation[0]->zip.' '.$mainLocation[0]->state;
   
   if(!empty($location->large_map_url)){
			$viewLargeMapUrl = $location->large_map_url;
		}else{
			$mainLocationAddress = $mainLocation[0]->address.' '.$mainLocation[0]->city.' '.$mainLocation[0]->zip.' '.$mainLocation[0]->state;
			$viewLargeMapUrl = 'https://www.google.com/maps/place/'.urlencode($mainLocationAddress);
		}
    ?>
  var sites = [
      ["<?php echo  $mainLocation[0]->name; ?>", '<?php echo  $mainLocation[0]->latitude; ?>', '<?php echo  $mainLocation[0]->longitude; ?>', <?php echo  $mainLocation[0]->id; ?>, '<div id="content-map"><h3  id="firstHeading" class="firstHeading">'+"<?php  echo  $this->query_model->replaced_single_comma($mainLocation[0]->name); ?>"+'</h3><?= $this->query_model->replaced_single_comma($mainLocation[0]->address); ?><?php if($mainLocation[0]->suite != ''){ echo ', '.$this->query_model->replaced_single_comma($mainLocation[0]->suite); } ?></br><?php echo  $this->query_model->replaced_single_comma($mainLocation[0]->city).', '.$mainLocation[0]->state.' '.$mainLocation[0]->zip.'</br><a href="'.$viewLargeMapUrl.'" target="_blank">View Larger Map</a></div>'; ?>'],
  
  ];
  <?php endif; ?>
  
  <?php 	if($multiLocation[0]->field_value == 1): ?>
  var sites = [
  <?php
    $loc = 1;
    foreach($allLocations as $location): 
    	if($location->latitude != '' || $location->longitude != ''):
    	
		//$multiLvationAddress = $location->address.' '.$location->city.' '.$location->zip.' '.$location->state;
		
		if(!empty($location->large_map_url)){
			$viewLargeMapUrl = $location->large_map_url;
		}else{
			$multiLvationAddress = $location->address.' '.$location->city.' '.$location->zip.' '.$location->state;
			$viewLargeMapUrl = 'https://www.google.com/maps/place/'.urlencode($multiLvationAddress);
		}
		
    ?>
  ["<?php echo $location->name; ?>", '<?php echo  $location->latitude; ?>', '<?php echo  $location->longitude; ?>', <?php echo $location->id; ?>, '<div id="content-map"><h3  id="firstHeading" class="firstHeading">'+"<?php echo  $this->query_model->replaced_single_comma($location->name); ?>"+'</h3><?= $this->query_model->replaced_single_comma($location->address); ?><?php if($location->suite != ''){ echo ', '.$this->query_model->replaced_single_comma($location->suite); } ?></br><?php echo  $this->query_model->replaced_single_comma($location->city).', '.$this->query_model->replaced_single_comma($location->state).' '.$location->zip.'</br><a href="'.$viewLargeMapUrl.'" target="_blank">View Larger Map</a></div>'; ?>'],
  
  <?php endif; $loc++; endforeach; ?><?php echo '];'; ?><?php endif; ?>
  
  
  function setMarkers(map, markers) {
    for (var i = 0; i < markers.length; i++) {
      var sites = markers[i];
      var siteLatLng = new google.maps.LatLng(sites[1], sites[2]);
      var marker = new google.maps.Marker({
        position: siteLatLng,
        map: map,
        title: sites[0],
        zIndex: sites[3],
        html: sites[4]
      });
      var infowindow = new google.maps.InfoWindow({
        content: sites[4],
        maxWidth: 200
      });
  if(sites[3]==<?= $mainLoca_id; ?>)
      infowindow.open(map, marker);
  
      google.maps.event.addListener(marker, "click", function() {
        infowindow.setContent(this.html);
        infowindow.open(map, this);
      });
    }
  }
</script>


<style>
.map_manage .gm-style{top: 60px !important;}
.gm-style .gm-style-cc a, .gm-style .gm-style-cc button, .gm-style .gm-style-cc span, .gm-style .gm-style-cc div, .gm-style .gm-style-mtc div{font-size:14px !important}
</style>
<div class="gmap_hover_effect_box">
<style> 
.gm-ui-hover-effect { display: none !important; } /* remove infoWindow x */ 
</style>
</div>
<div id="map_classic" style="width: 100%; height: 0px !important;"></div>
 
  <script type="text/javascript">
   
    var locations = [
      ['Yukon', 65, -135, 1]
    ];
 
    var map = new google.maps.Map(document.getElementById('map_classic'), {
      zoom: 16,
      center: new google.maps.LatLng(40.7027497, -73.9870991),
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });
 
    var infowindow = new google.maps.InfoWindow();
    var marker, i;
    var bounds = new google.maps.LatLngBounds();   
 
    for (i = 0; i < locations.length; i++) { 
        marker = new google.maps.Marker({
          position: new google.maps.LatLng(locations[i][1], locations[i][2]),
          map: map
      });
 
	//map.panBy(0, -80);
      // click for info on each marker
      google.maps.event.addListener(marker, 'click', (function(marker, i) {
		  
		  
        return function() { 
		infowindow.setContent(locations[i][0]); 
		infowindow.open(map, marker); 
			
		}
      })(marker, i));
 
      // open info by default
      infowindow = new google.maps.InfoWindow({ content: locations[i][0], disableAutoPan: true, });
      infowindow.open(map, marker);
 
        bounds.extend(marker.position);     
    }
    map.fitBounds(bounds);
	
  </script>
   <script>
	$(window).load(function(){
		
		setTimeout(function() {
			
			$('.gm-ui-hover-effect').attr('style','background: rgba(0, 0, 0, 0) none repeat scroll 0% 0%;display: block !important;border: 0px none;margin: 0px;padding: 0px;text-transform: none;appearance: none;position: absolute;cursor: pointer;user-select: none;top: -6px;right: -6px;width: 30px;height: 30px;');
			
			$('.gmap_hover_effect_box').remove();
		 // alert('pass');
	}, 5000);
	})
</script>



<?php 
  $folder_name = $_SERVER['CONTEXT_PREFIX'];
    		$_SERVER['REQUEST_URI'] = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
  $events_slug = $this->query_model->getbySpecific('tblmeta', 'id', 27);
  		$events_slug = $events_slug[0];
                  
          $student_section_slug = $this->query_model->getbySpecific('tblmeta', 'id', 47);
  		$student_section_slug = $student_section_slug[0];
  		
  		
  	$pageurl = '';
  $action_url = '';
   	if(isset($_SERVER['REQUEST_URI'])){
  		$pageurl = explode('/',$_SERVER['REQUEST_URI']);
  		$pageurl_2 = explode('/',$_SERVER['REQUEST_URI']);
  		//echo '<pre>'; print_r($pageurl); die;
  		if(isset($pageurl[1])){
  			$pageurl = $pageurl[1];
  		}
  		if(isset($pageurl_2[2])){
  			$action_url = $pageurl_2[2];
  		}
  	}
  
  
  $folder_name = $_SERVER['CONTEXT_PREFIX'];
  $slug = str_replace($folder_name,'',$_SERVER['REQUEST_URI']);
  
  
   
  
  //$folder_name = $_SERVER['CONTEXT_PREFIX'];
  //$slug = str_replace('/dojo_demov3/','',$_SERVER['REQUEST_URI']);
  
  if(!empty($slug)){
  	
  	if($pageurl == $student_section_slug->slug && $action_url == 'videos'){
  			$video_slug = '/'.$student_section_slug->slug.'/videos';
  			$addCodeForCurrentPage = $this->query_model->getbySpecific('tbladdcode','page_slug',$video_slug);
  		}else{
  			$addCodeForCurrentPage = $this->query_model->getbySpecific('tbladdcode','page_slug',$slug);
  		}
  	
  	
  	//$addCodeForCurrentPage = $this->query_model->getbySpecific('tbladdcode','page_slug',$slug);
  	$override_code_footer = array();
  	if(!empty($addCodeForCurrentPage)){
  		foreach($addCodeForCurrentPage as $addCodeForCurrent){
  			if($addCodeForCurrent->header_code_placed == 'above_body_tag'){
  				if($addCodeForCurrent->code_checked == 1){
  					$override_code_footer[] = $addCodeForCurrent->id;
  				}
  				$this->query_model->getStrReplace($addCodeForCurrent->header_code);
  			 }
  		 }
  	}
  }
  
  
  if(empty($override_code_footer)){
  		$page_slug_type = 'ALL';
  		if($pageurl == $student_section_slug->slug || $pageurl == $events_slug->slug){
  			$page_slug_type = 'ALL_Student_Section';
  		}
  
  		$addCodeAllPages = $this->query_model->getbySpecific('tbladdcode','page_slug',$page_slug_type);
  		 foreach($addCodeAllPages as $addCodeAllPage){
  			if($addCodeAllPage->header_code_placed == 'above_body_tag'){
  				$this->query_model->getStrReplace($addCodeAllPage->header_code);
  			}
  		 }
  }		 
  ?>
  
  
   
  
 <?php
 $popup_builder_is_active = $this->custom_functions_model->popup_builder_is_active();
	
	if($popup_builder_is_active == 1){
	
	$layout_details = $this->popup_builder_model->getActivePopupLayout();
	
	if(!empty($layout_details)){
		
		foreach($layout_details as $layout_detail){
		
		//$layout_detail = $layout_detail[0];
		
		$frequency = $layout_detail->frequency;
		
		$is_already_viewed = 0;
		if($frequency == "show_once"){
			
			$client_ip_add= $_SERVER['REMOTE_ADDR'];
			
			$this->db->select('id');
			$this->db->where('layout_id',$layout_detail->id);
			$popup_view_detail = $this->query_model->getBySpecific('tbl_popup_views','ip_address',$client_ip_add);
			
			if(!empty($popup_view_detail)){
				$is_already_viewed = 1;
			}
		}
	
	if($is_already_viewed == 0){
		
		$trigger_on_page_load = (isset($layout_detail->trigger_on_page_load) && !empty($layout_detail->trigger_on_page_load)) ? $layout_detail->trigger_on_page_load : 0;
		$trigger_time_on_page = (isset($layout_detail->trigger_time_on_page) && !empty($layout_detail->trigger_time_on_page)) ? $layout_detail->trigger_time_on_page : 0;
		$time_on_page_duration = $layout_detail->time_on_page_duration;
		$show_on_pages = $layout_detail->show_on_pages;
		$specific_pages_list = $layout_detail->specific_pages_list;
		
		$current_page_url = (isset($_SERVER['REQUEST_URI']) && !empty($_SERVER['REQUEST_URI'])) ? $_SERVER['REQUEST_URI'] : '';
		$is_apply_on_page = 0;
		/*if($show_on_pages == "all_pages"){
			$is_apply_on_page = 1;
		}*/
		
		if($show_on_pages == "home"){
			if(!empty($current_page_url) && $current_page_url == '/'){
				$is_apply_on_page = 1;
			}
		}elseif($show_on_pages == "specific_pages"){
			$specific_pages = !empty($specific_pages_list) ?  json_decode($specific_pages_list) : '';
			//echo '<pre>specific_pages'; print_r($specific_pages); die;
			if(!empty($current_page_url)){
				if(!empty($current_page_url) && !empty($specific_pages) && in_array($current_page_url,$specific_pages)){
					$is_apply_on_page = 1;
				}
			}
		}
		
		$is_mobile_device =  $this->query_model->detectUserAgentDevice('', 'only_mobile');
		
	//$is_apply_on_page = 0;
	if($is_apply_on_page == 1){
?>
	<link href="<?php echo base_url().'assets_admin/popup_builder/frontend_popup_builder.css?v='.time(); ?>" rel="stylesheet">
	<script>
		$(document).ready(function(){
			//$("#previewLayoutModal").css("display", "none");
			//$('#previewLayoutModal').modal('hide');
			<?php 
				if($trigger_time_on_page == 1 && $time_on_page_duration){ 
					
					$seconds = preg_replace("/[^0-9]/", '', $time_on_page_duration);
					$seconds = (int)$seconds;
					$seconds = (!empty($seconds)) ?  $seconds * 1000 : 30000;
					
			?>
				setTimeout(function() {
					loadLayoutPopupView();
				}, <?php echo $seconds; ?>);
				
			<?php }else{ ?>
				
				loadLayoutPopupView();
				
			
			<?php } ?>
			
			function loadLayoutPopupView(){
				
				var request_type = "edit";
				var is_setting_page = "";
				var layout_id = '<?php echo $layout_detail->id; ?>';
				var front_layout_type = '<?php echo $this->query_model->site_front_layout_type(); ?>';
				var is_frontend = 1;
				 
				$.ajax({
						url: "<?php echo base_url(); ?>site/view_popup_layout_page",
						type: "post",
						dataType: "html",
						data: {request_type:request_type,layout_id:layout_id,is_setting_page:is_setting_page,front_layout_type:front_layout_type,is_frontend:is_frontend,'action':'view_layout_page'},
						success:function(data){
							// $('#previewLayoutModal').modal('show');
							 $('#previewLayoutModal').modal({backdrop: 'static', keyboard: false});
							 
							//$("#previewLayoutModal").css("display", "block");
							$('#previewLayoutModal').html(data);
							
							<?php if($is_mobile_device == 1){ ?>
								$('#previewLayoutModal').find('.view_layout_content_box').css('width', '96%');
								$('#previewLayoutModal').find('.view_layout_content_box').css('left', '2%');
								$('#previewLayoutModal').find('.view_layout_content_box').css('right', '2%');
							<?php } ?>
							
							<?php if($layout_detail->layout == "left_side_image" || $layout_detail->layout == "right_side_image" ){ ?>
								var view_layout_content_height = $(".layout_content_section").height();
								var view_layout_content_padding = $(".layout_content_section").css('padding');
								 view_layout_content_padding = parseInt(view_layout_content_padding, 10);
								var total_height = parseInt(view_layout_content_height) + parseInt(view_layout_content_padding);
								//alert(view_layout_content_height+'===>'+view_layout_content_padding);
								
								if(front_layout_type != "new_layout_v1"){
									//$('#previewLayoutModal').find('.layout_image_section').css('height',total_height+'px');
								}
								
								
								
								/*var view_layout_content_height = $(".view_layout_content_box").height();
								$('#previewLayoutModal').find('.layout_image_section').find('.bg_image').css('height',view_layout_content_height+'px')
								*/
							<?php } ?>
							
							$.each($('.block_type_text'), function(){
								var font_family = $(this).css('font-family');
								var font_size = $(this).css('font-size');
								if(font_family != ""){
									if(font_family == "Helvetica Neue"){
										$(this).find('p').css('font-family','');
										$(this).css('font-family','');
									}else{
										$(this).find('p').css('font-family',font_family);
									}
									
									$(this).find('p').css('font-size',font_size);
									$(this).find('p').css('line-height','normal');
								}
							})
						}
					});
			}
			
			
				
			
			$('body').on('click','.popup_close_btn',function(){
				//$('#previewLayoutModal').css("display", "none");
				$('#previewLayoutModal').modal('hide');
				
				<?php if($frequency == "show_once"){ ?>
					var layout_id = '<?php echo $layout_detail->id; ?>';
					var frequency = '<?php echo $frequency; ?>';
					$.ajax({
						url: "<?php echo base_url(); ?>site/save_viewed_popup_layout",
						type: "post",
						dataType: 'json',
						data: {layout_id:layout_id,frequency:frequency,'action':'save_viewed_popup'},
						success:function(data){
							/*if(data.res == 1){
								if(data.is_already_viewed ==1){
									
								}
							}*/
						}
					})
				<?php } ?>
			})
			
			
			/* $('#previewLayoutModal').on('click', '.modal-backdrop', function(event) {
				event.preventDefault();
				event.stopPropagation();
			  });*/
			
			$('body').on('mouseover','.click_to_copy_btn',function(){
				$(this).children('.copy_button_code').show('slowly');
			})
			$('body').on('mouseout','.click_to_copy_btn',function(){
				$(this).children('.copy_button_code').hide();
			})
			
			$('body').on('click','.click_to_copy_btn',function(){
				var block_unique_id = $(this).attr('unique_id');
				var originalContent = $(this).text();
				originalContent = originalContent.replace("CLICK TO COPY", "");
				originalContent = originalContent.trim();
				
					navigator.clipboard.writeText(originalContent)
						.then(function() {
							$('.preview_block_'+block_unique_id).find('.copy_button_code').hide();
							var tooltip = document.getElementById("toltip_copied_"+block_unique_id);
								tooltip.innerHTML = "COPIED";
							$('#toltip_copied_'+block_unique_id).css('visibility','inherit');
							 setTimeout(function () {
								 $('#toltip_copied_'+block_unique_id).css('visibility','hidden');
							 }, 3000);
							//alert('Content copied to clipboard!');
						})
						.catch(function() {
							//alert('Failed to copy content to clipboard.');
						});
			})
			
		})
	</script>
	
	<!--<div id="previewLayoutModal" class="modal">
													 		
	</div> -->
	
	<div class="modal fade" id="previewLayoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLongTitle" aria-hidden="true">
		
	</div>
<?php			
					}
				}
			}
		}
	}
?>


<?php
	$chatbot_api = $this->query_model->getbySpecific('tbl_dojo_ai_api', 'id', 1);
	if(!empty($chatbot_api)){
		if($chatbot_api[0]->dojo_chatbot_type == 1 && !empty($chatbot_api[0]->access_token)){
			
			
			$bot_info_step = "";
			$chat_username = "";
			$chatbot_last_message = array();
			$chatbot_user_id = (isset($_COOKIE['chatbot_user_id']) && !empty($_COOKIE['chatbot_user_id'])) ? $_COOKIE['chatbot_user_id'] : '';
			
			/*$chatbotUser  =  $this->query_model->getBySpecific('chatbot_users','ip_address',$_SERVER['REMOTE_ADDR']);
			if(!empty($chatbotUser)){
				$chatbot_user_id = $chatbotUser[0]->id;
				setcookie('chatbot_user_id', $chatbot_user_id, time() + (5 * 24 * 60 * 60), "/");
			}*/
			
			if(!isset($_COOKIE['chatbot_user_unique_id'])){
				$chatbot_user_unique_id = str_pad(mt_rand(0, 9999999999), 10, '0', STR_PAD_LEFT);
				setcookie('chatbot_user_unique_id', $chatbot_user_unique_id, time() + (5 * 24 * 60 * 60), "/");
			}else{
				$chatbot_user_unique_id = (isset($_COOKIE['chatbot_user_unique_id']) && !empty($_COOKIE['chatbot_user_unique_id'])) ? $_COOKIE['chatbot_user_unique_id'] : '';
			}
			
			if (!empty($chatbot_user_id)) {
				
				$current_chatbot_user = $this->query_model->getBySpecific('chatbot_users','id', $chatbot_user_id);
				
				$this->db->limit(1);
				$chat_history_exist = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
				
				if(!empty($current_chatbot_user)){
					$basic_info_arr = array('ask_name_phone','ask_name','ask_phone');
					if(in_array($current_chatbot_user[0]->current_info_step,$basic_info_arr)){
						$bot_info_step = $current_chatbot_user[0]->current_info_step;
					}
					
					$chat_username = $current_chatbot_user[0]->name;
				}
				
				
				/*$user_timezone = (isset($_COOKIE['user_timezone']) && !empty($_COOKIE['user_timezone'])) ? $_COOKIE['user_timezone'] : $this->query_model->getCurrentDateTimeZone();
				date_default_timezone_set($user_timezone);
				
				$two_hours_ago = date('Y-m-d H:i:s', strtotime('-2 hours'));
				
				$this->db->limit(1);
				$this->db->order_by('created', 'DESC');
				$this->db->where('unique_id',$chatbot_user_unique_id);
				$this->db->where('created >=', $two_hours_ago);
				$chatbot_last_message = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$chatbot_user_id);
				*/
				
			}
		
		
		$chatbot_locations = array();
		$is_multi_location = 0;
		$this->db->where("id", 1);
		$multi_location = $this->query_model->getbyTable("tblconfigcalendar");
		if($multi_location[0]->field_value == 1){
			$is_multi_location = 1;
			
			$this->db->select(array('id','name'));
			$this->db->where("published", 1);
			$this->db->where("location_type", 'regular_link');
			$chatbot_locations = $this->query_model->getbyTable("tblcontact");
		}
?>
<?php $front_layout_type = $this->query_model->site_front_layout_type();  ?>
<div class="custom-chatbot <?php echo $front_layout_type; ?> <?php echo ($is_multi_location == 1) ? 'multi-location-chatbot' : ''; ?> <?php echo empty($chatbot_user_id) ? 'main-window' : ''; ?>">
	<?php if($front_layout_type != "new_layout_v1"){ ?>
	<style>
		.message-text p,.message-text {    font-family: "Inter", sans-serif  !important;line-height: 1.3 !important;}
		.custom-chatbot .chat-body{/*margin-bottom:20px !important;*/    height: 450px !important; }
	   </style>
	<?php } ?>   
	<button id="chatbot-toggler">
	<?php if($front_layout_type == "new_layout_v1"){ ?>
	  <span class="material-symbols-rounded"><i class="fa fa-message" aria-hidden="true"></i></span>
      <span class="material-symbols-rounded"><i class="fa fa-close"></i></span>
	<?php }else{ ?>
		
		 <span class="material-symbols-rounded"><i class="fa fa-comments" aria-hidden="true"></i></span>
		  <span class="material-symbols-rounded"><i class="fa fa-close"></i></span>
	<?php } ?>
    </button>
    <div class="chatbot-popup">
      <!-- Chatbot Header -->
      <div class="chat-header">
        <div class="header-info">
          <svg class="chatbot-logo" xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 1024 1024">
            <path
              d="M738.3 287.6H285.7c-59 0-106.8 47.8-106.8 106.8v303.1c0 59 47.8 106.8 106.8 106.8h81.5v111.1c0 .7.8 1.1 1.4.7l166.9-110.6 41.8-.8h117.4l43.6-.4c59 0 106.8-47.8 106.8-106.8V394.5c0-59-47.8-106.9-106.8-106.9zM351.7 448.2c0-29.5 23.9-53.5 53.5-53.5s53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5-53.5-23.9-53.5-53.5zm157.9 267.1c-67.8 0-123.8-47.5-132.3-109h264.6c-8.6 61.5-64.5 109-132.3 109zm110-213.7c-29.5 0-53.5-23.9-53.5-53.5s23.9-53.5 53.5-53.5 53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5zM867.2 644.5V453.1h26.5c19.4 0 35.1 15.7 35.1 35.1v121.1c0 19.4-15.7 35.1-35.1 35.1h-26.5zM95.2 609.4V488.2c0-19.4 15.7-35.1 35.1-35.1h26.5v191.3h-26.5c-19.4 0-35.1-15.7-35.1-35.1zM561.5 149.6c0 23.4-15.6 43.3-36.9 49.7v44.9h-30v-44.9c-21.4-6.5-36.9-26.3-36.9-49.7 0-28.6 23.3-51.9 51.9-51.9s51.9 23.3 51.9 51.9z"
            />
          </svg>
          <h2 class="logo-text">Dojo Bot</h2>
        </div>
        <button id="close-chatbot" class="material-symbols-rounded">keyboard_arrow_down</button>
      </div>
      <!--
      <div class="chat-body">
		<?php   if (!isset($chatbot_user_id)) { ?>
		
        <div class="message bot-message">
          <svg class="bot-avatar" xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 1024 1024">
            <path
              d="M738.3 287.6H285.7c-59 0-106.8 47.8-106.8 106.8v303.1c0 59 47.8 106.8 106.8 106.8h81.5v111.1c0 .7.8 1.1 1.4.7l166.9-110.6 41.8-.8h117.4l43.6-.4c59 0 106.8-47.8 106.8-106.8V394.5c0-59-47.8-106.9-106.8-106.9zM351.7 448.2c0-29.5 23.9-53.5 53.5-53.5s53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5-53.5-23.9-53.5-53.5zm157.9 267.1c-67.8 0-123.8-47.5-132.3-109h264.6c-8.6 61.5-64.5 109-132.3 109zm110-213.7c-29.5 0-53.5-23.9-53.5-53.5s23.9-53.5 53.5-53.5 53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5zM867.2 644.5V453.1h26.5c19.4 0 35.1 15.7 35.1 35.1v121.1c0 19.4-15.7 35.1-35.1 35.1h-26.5zM95.2 609.4V488.2c0-19.4 15.7-35.1 35.1-35.1h26.5v191.3h-26.5c-19.4 0-35.1-15.7-35.1-35.1zM561.5 149.6c0 23.4-15.6 43.3-36.9 49.7v44.9h-30v-44.9c-21.4-6.5-36.9-26.3-36.9-49.7 0-28.6 23.3-51.9 51.9-51.9s51.9 23.3 51.9 51.9z"
            />
          </svg>
		  <?php 
		 
			$this->db->select('title');
			$setting_site = $this->query_model->getByTable('tblsite');
		  ?>
          <div class="message-text">Hey there — welcome to <?php echo $setting_site[0]->title; ?> 👋
							How can I help you today? <br/><br/>Are you looking for kids’ classes, adult programs, or just browsing for now?</div>
		 
        </div>
		<?php } ?>
      </div>
      <div class="chat-footer">
        <form action="#" class="chat-form">
          <textarea placeholder="Message..." class="message-input" required></textarea>
          <div class="chat-controls">
            <button type="button" id="emoji-picker" class="material-symbols-outlined"  style="display:none">sentiment_satisfied</button>
            <div class="file-upload-wrapper" style="display:none">
              <input type="file" accept="image/*" id="file-input" hidden />
              <img src="#" />
              <button type="button" id="file-upload" class="material-symbols-rounded">attach_file</button>
              <button type="button" id="file-cancel" class="material-symbols-rounded">close</button>
            </div>
			<input type="hidden" id="bot_info_step" value="<?php echo $bot_info_step; ?>" />
            <button type="submit" id="send-message" class="material-symbols-rounded">arrow_upward</button>
          </div>
        </form>
      </div>--->
	  
	  <div class="chat-body">
		<div class="user_information_box" style="display:<?php echo !empty($chatbot_user_id) ? 'none' : 'block'; ?>">
			<div class="message bot-message">
				  <svg class="bot-avatar" xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 1024 1024">
					<path
					  d="M738.3 287.6H285.7c-59 0-106.8 47.8-106.8 106.8v303.1c0 59 47.8 106.8 106.8 106.8h81.5v111.1c0 .7.8 1.1 1.4.7l166.9-110.6 41.8-.8h117.4l43.6-.4c59 0 106.8-47.8 106.8-106.8V394.5c0-59-47.8-106.9-106.8-106.9zM351.7 448.2c0-29.5 23.9-53.5 53.5-53.5s53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5-53.5-23.9-53.5-53.5zm157.9 267.1c-67.8 0-123.8-47.5-132.3-109h264.6c-8.6 61.5-64.5 109-132.3 109zm110-213.7c-29.5 0-53.5-23.9-53.5-53.5s23.9-53.5 53.5-53.5 53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5zM867.2 644.5V453.1h26.5c19.4 0 35.1 15.7 35.1 35.1v121.1c0 19.4-15.7 35.1-35.1 35.1h-26.5zM95.2 609.4V488.2c0-19.4 15.7-35.1 35.1-35.1h26.5v191.3h-26.5c-19.4 0-35.1-15.7-35.1-35.1zM561.5 149.6c0 23.4-15.6 43.3-36.9 49.7v44.9h-30v-44.9c-21.4-6.5-36.9-26.3-36.9-49.7 0-28.6 23.3-51.9 51.9-51.9s51.9 23.3 51.9 51.9z"
					/>
				  </svg>
				  <?php 
				 
					$this->db->select('title');
					$setting_site = $this->query_model->getByTable('tblsite');
				  ?>
				   <div class="message-text"><p>👋 Hey there!</p> <p>Welcome to <strong><?php echo $setting_site[0]->title; ?></strong> - where we help people build confidence, get fit, and learn real self-defense skills!</p>
				  
				   <p> 
				  <?php 
						if($is_multi_location == 1){
							echo "Please provide your first name and preferred location so I can help you better?";
					   }else{
							echo "Please provide your first name so I can help you better?";
					   }
					 ?>
				  </p>
				   
				   </div>
				 
				</div>
				
				
			<form class="row " id="chatbot_user_form" autocomplete="off">	
				<div class=" form-group first_name_box">
					 <div class="col-sm-12">
						<label>First Name <span class="required">*</span></label>
					</div>
					<div class="col-sm-12">
						
						<input type="text" name="fakeusernameremembered" style="display:none">
						<input type="text" value="" name="chatbot_name" class="chatbot_username_field " autocomplete="off">
					</div>
					<?php if($is_multi_location == 1){ ?>
					 <div class="col-sm-12 chatbot_location_heading_box">
						<label>Preferred Location <span class="required">*</span></label>
					</div>
					<div class="col-sm-12">
						<select class="chatbot_location_field">
						<option value="">-Select-</option>
						<?php foreach($chatbot_locations as $location){ ?>
							<option value="<?php echo $location->id; ?>"><?php echo $location->name; ?></option>
						<?php } ?>
						</select>
					</div>
					<?php } ?>
					
					<div class="col-sm-12">
						<div class="submit_btn_box"><a href="javascript:void(0)" class="submit_chabot_form" >Start Chat</a></div>
					</div>
				</div>
			</form>
		</div>
		
		
		<div class="user_chatbot_box" style="display:<?php echo (!empty($chatbot_user_id) ) ? 'block' : 'none'; ?>">
				<div class="message bot-message">
				  <svg class="bot-avatar" xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 1024 1024">
					<path
					  d="M738.3 287.6H285.7c-59 0-106.8 47.8-106.8 106.8v303.1c0 59 47.8 106.8 106.8 106.8h81.5v111.1c0 .7.8 1.1 1.4.7l166.9-110.6 41.8-.8h117.4l43.6-.4c59 0 106.8-47.8 106.8-106.8V394.5c0-59-47.8-106.9-106.8-106.9zM351.7 448.2c0-29.5 23.9-53.5 53.5-53.5s53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5-53.5-23.9-53.5-53.5zm157.9 267.1c-67.8 0-123.8-47.5-132.3-109h264.6c-8.6 61.5-64.5 109-132.3 109zm110-213.7c-29.5 0-53.5-23.9-53.5-53.5s23.9-53.5 53.5-53.5 53.5 23.9 53.5 53.5-23.9 53.5-53.5 53.5zM867.2 644.5V453.1h26.5c19.4 0 35.1 15.7 35.1 35.1v121.1c0 19.4-15.7 35.1-35.1 35.1h-26.5zM95.2 609.4V488.2c0-19.4 15.7-35.1 35.1-35.1h26.5v191.3h-26.5c-19.4 0-35.1-15.7-35.1-35.1zM561.5 149.6c0 23.4-15.6 43.3-36.9 49.7v44.9h-30v-44.9c-21.4-6.5-36.9-26.3-36.9-49.7 0-28.6 23.3-51.9 51.9-51.9s51.9 23.3 51.9 51.9z"
					/>
				  </svg>
				  <?php 
				 
					$this->db->select('title');
					$setting_site = $this->query_model->getByTable('tblsite');
				  ?>
				 <!-- <div class="message-text">Hey <span class="chat-user-name-text">there</span> — welcome to <?php echo $setting_site[0]->title; ?> 👋
									How can I help you today? <br/><br/>Are you looking for kids’ classes, adult programs, or just browsing for now?</div>--->
				<div class="message-text"><p><strong>Awesome <span class="chat-user-name-text"><?php echo !empty($chat_username) ? $chat_username : 'there'; ?></span>!</strong> 🥋</p>
				<p>I'm here to help you find the perfect martial arts program. What brings you to us today?</p>
				<p>🧒 <strong>Kids Classes</strong> - Build confidence & discipline</p>
				<p>👊 <strong>Adult Training</strong> - Get fit, learn self-defense, relieve stress</p>
				<p> ❓ <strong>Something else?</strong> Just ask - I'm here to help!</p>
				</div>					
									
				 
				</div>
			 </div>
		
      </div>
      <div class="chat-footer" style="display:<?php echo !empty($chatbot_user_id) ? 'block' : 'none'; ?>">
        <form action="#" class="chat-form">
          <textarea placeholder="Message..." class="message-input" required></textarea>
          <div class="chat-controls">
            <button type="button" id="emoji-picker" class="material-symbols-outlined"  style="display:none">sentiment_satisfied</button>
            <div class="file-upload-wrapper" style="display:none">
              <input type="file" accept="image/*" id="file-input" hidden />
              <img src="#" />
              <button type="button" id="file-upload" class="material-symbols-rounded">attach_file</button>
              <button type="button" id="file-cancel" class="material-symbols-rounded">close</button>
            </div>
			<input type="hidden" id="bot_info_step" value="<?php echo $bot_info_step; ?>" />
            <button type="submit" id="send-message" class="material-symbols-rounded">arrow_upward</button>
          </div>
        </form>
      </div>
	  
    </div>
</div>

<input type="hidden" id="site-base-url" value="<?php echo base_url(); ?>">
<?php 
	$chatbot_name = !empty($chatbot_api[0]->chatbot_name) ? $chatbot_api[0]->chatbot_name : 'Dojo'; 
	$typing_text = $chatbot_name . " is typing...";
	$chars = preg_split('//u', $typing_text, -1, PREG_SPLIT_NO_EMPTY);
?>
<input type="hidden" id="chatbot-typing-name" value="<?php echo $typing_text; ?>">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@48,400,0,0&family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@48,400,1,0" />
<link rel="stylesheet" href="<?php echo base_url(); ?>assets_admin/chatbot/chatbot.css?v=<?php echo time(); ?>" />
<script src="https://cdn.jsdelivr.net/npm/emoji-mart@latest/dist/browser.js"></script>
<script src="<?php echo base_url(); ?>assets_admin/chatbot/script-original.js?v=<?php echo time(); ?>"></script>




<script>
	$(document).ready(function(){
		$('body').on('keyup','.chatbot_username_field',function(){
			var chatbot_username  = $(this).val();
			//alert(chatbot_username);
			if(chatbot_username != ""){
				$('.chatbot_username_field').removeClass('error');
			}else{
				$('.chatbot_username_field').addClass('error');
			}
		})
		
		$('body').on('click', '.submit_chabot_form', function () {

				var chatbot_username = $('.chatbot_username_field').val().trim();
				var isValid = true;

				// Reset errors
				$('.chatbot_username_field').removeClass('error');
				$('.chatbot_location_field').removeClass('error');

				// Username validation
				if (chatbot_username === "") {
					$('.chatbot_username_field').addClass('error');
					isValid = false;
				}

				let chatbot_location = "";

				<?php if ($is_multi_location == 1) { ?>
					chatbot_location = $('.chatbot_location_field').val();

					// Location validation
					if (chatbot_location === "" || chatbot_location === null) {
						$('.chatbot_location_field').addClass('error');
						isValid = false;
					}
				<?php } ?>

				// Stop if validation fails
				if (!isValid) {
					return false;
				}

				// AJAX call only when everything is valid
				$.ajax({
					url: '<?= base_url(); ?>chatbot/update_chatbot_user_info',
					type: 'post',
					data: {
						chatbot_username: chatbot_username,
						chatbot_location: chatbot_location,
						action: "user_info"
					},
					dataType: 'json',
					success: function (result) {
						if (result.res == 1) {
							$('.chat-user-name-text').html(chatbot_username);
							$('.user_information_box').hide();
							$('.custom-chatbot').removeClass('multi-location-chatbot');
							$('.custom-chatbot').removeClass('main-window');
							$('.user_chatbot_box,.chat-footer').show();
						} else if (result.res == 2) {
							$('.custom-chatbot').hide();
						} else {
							$('.user_information_box').show();
							$('.user_chatbot_box,.chat-footer').hide();
						}
					}
				});

			});


		/*$('body').on('click','.submit_chabot_form',function(){
			var chatbot_username  = $('.chatbot_username_field').val();
			
			let chatbot_location = "main-location";
			<?php if($is_multi_location == 1){ ?>
			chatbot_location = $('.chatbot_location_field').val();
			<?php } ?>
			
			if(chatbot_username != ""){
				$('.chatbot_username_field').removeClass('error');
				
				$.ajax({
			
					url: '<?=base_url();?>chatbot/update_chatbot_user_info',
					
					type: 'post',
					
					data: {chatbot_username: chatbot_username, action:"user_info"},

					
					dataType: 'json',
					
					success: function(result) {
						if(result.res == 1){
							$('.chat-user-name-text').html(chatbot_username);
							$('.user_information_box').hide();
							$('.user_chatbot_box,.chat-footer').show();
						}else if(result.res == 2){
							$('.custom-chatbot').hide();
						}else{
							$('.user_information_box').show();
							$('.user_chatbot_box,.chat-footer').hide();
						}
					}
				  
			});
			
			}else{
				$('.chatbot_username_field').addClass('error');
			}
		})*/
		
		$(document).on('keydown', '.chatbot_username_field', function (e) {
			if (e.key === 'Enter' || e.which === 13) {
				e.preventDefault();                 // stop the form from submitting
				$('.submit_chabot_form').trigger('click');  // fire the Start Chat button
			}
		});


	})
</script>
<?php } } ?>

</body>
</html>