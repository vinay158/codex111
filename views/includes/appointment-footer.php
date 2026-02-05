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
  
  
  
   
</script>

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
  
   
</script>


</body>
</html>