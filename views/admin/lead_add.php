<?php $this->load->view("admin/include/header"); ?>
<!---------- end head contents ---------------->
<!---------------wysiwyg editor script ------------>
<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>
<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>

<?php 
	$website_settings = $this->query_model->getbySpecific('tblsite','id', 1); 
	$phoneNumberMaxLength = $this->query_model->phoneNumberMaxLength(); 
   $getPhoneNumberClass = $this->query_model->getPhoneNumberClass(); 
?>

<div class="az-content-body-left advanced_page custom_full_page" >
	<div class="az-content-header d-block d-md-flex">
		<div class="az-dashboard-one-title">
			<div>
			  <h2 class="az-dashboard-title">Add: <?php echo $title; ?></h2>
			</div>
			
		  </div>
	  </div>
	   <div class="row row-sm program-cat-page">

          <div class="col-sm-12 col-xl-12 az-content-body-contacts"  >
			<div class="card pd-sm-20 edit-form">
			
			
<div class="gen-holder">
	<div class="gen-panel-holder"  style="width: 100% !important;">
	<div class="gen-panel">
		
		<div class="panel-body">
		<div class="panel-body-holder">
		<div class="form-holder">
<div class="mb-3 main-content-label page_main_heading">Add: <?php echo $title; ?></div>
<form id="blog_form" action="" method="post" enctype="multipart/form-data">


<div class="form-light-holder    d-md-flex ">
		<div class="adsUrl form-group">
			<h1>Name</h1>
			<input type="text" value="" name="name"  class="field " placeholder="Enter Name" style="" required />
		</div>
		<div class="linkTarget form-group">
			<h1>Email</h1>
			<input type="email" value="" name="email"  class="field " placeholder="Enter Email" style="" required />	
		</div>
</div>

<div class="form-light-holder    d-md-flex ">
		<div class="adsUrl form-group">
			<h1>Phone</h1>
			<input type="text" value="" name="phone"  class="field <?php echo $getPhoneNumberClass; ?>" placeholder="Enter Phone" style="" maxlength="<?php echo $phoneNumberMaxLength; ?>"   required  />
		</div>
		
		<div class="linkTarget form-group">
		<?php if($multiLocation[0]->field_value == 1 && isset($allLocations) && !empty($allLocations)){ ?>
			<h1>School</h1>
			<select class="field" name="location_id">
				<option value="">-Select Location -</option>
				<?php foreach($allLocations as $location){	?>
					<option value="<?php echo $location->id; ?>"><?php echo $location->name; ?></option>
				<?php } ?>
			</select>
			<?php } ?>
		</div>
		
</div>
<div class="form-light-holder    d-md-flex ">
		<div class="adsUrl form-group">
			<?php if(!empty($programs)){ ?>
			<h1>Program</h1>
			<select class="field" name="program_id">
				<option value="">-Select Program -</option>
				<?php foreach($programs as $program){	?>
					<option value="<?php echo $program->id; ?>"><?php echo $program->program; ?></option>
				<?php } ?>
			</select>
			<?php } ?>
		</div>
		<div class="linkTarget form-group">
			<?php if(!empty($lead_sources)){ ?>
			<h1>Lead Source</h1>
			<select class="field" name="lead_source">
				<?php foreach($lead_sources as $key => $lead_source){	?>
					<option value="<?php echo $key; ?>"><?php echo $lead_source; ?></option>
				<?php } ?>
			</select>
			<?php } ?>
			
			
			<?php /*if(!empty($kanban_lead_all_status)){ ?>
			<h1>Status</h1>
			<select class="field" name="kanban_status_id">
				<option value="">-Select Status -</option>
				<?php foreach($kanban_lead_all_status as $kanban_status){	?>
					<option value="<?php echo $kanban_status->id; ?>"><?php echo $kanban_status->title; ?></option>
				<?php } ?>
			</select>
			<?php }*/ ?>
		</div>
</div>

<div class="form-light-holder    d-md-flex ">
		<div class="adsUrl form-group">
			<?php if(!empty($lead_types)){ ?>
			<h1>Lead Type</h1>
			<select class="field lead_type" name="lead_type" >
				<option value="">-Select Lead Type -</option>
				<?php foreach($lead_types as $key => $lead_type){	?>
					<option value="<?php echo $key; ?>"><?php echo $lead_type; ?></option>
				<?php } ?>
			</select>
			<?php } ?>
		</div>
		<div class="linkTarget form-group">
			<div class="trial_offer_box">
			<h1>Trial Offer</h1>
			<select class="field trial_id" name="trial_id" >
				<option value="">- Select Trial Offer -</option>
				
			</select>
			</div>
		</div>
</div>
<div class="form-light-holder    d-md-flex amount_box">
		<div class="adsUrl form-group">
			<h1><?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?> Trial Amount</h1>
			<input type="text" value="" name="amount" id="amount"  class="field " placeholder="Enter Amount" style="" /><br/>
			<span>"Please enter the amount in decimal form.  Do not use any characters such as "<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>". Example: <b>49.99<b/> "</span>
		</div>
		<div class="linkTarget form-group">
			
		</div>
</div>

<input type="hidden" name="redirect" value="<?php echo (isset($_GET['redirect']) && !empty($_GET['redirect'])) ? $_GET['redirect'] : 'lead'; ?>">
<div class="form-white-holder" style="padding-bottom:20px;">
	<input type="submit" name="update" value="Save" class="btn-save" style="float:left;" />
</div>
</form>



	
		</div>

		</div>

		</div>

	</div>

	</div>

</div>
</div>
</div>
</div>

<script>
	$(window).load(function(){
		
		var lead_type = $('.lead_type').val();
			
		ajax_get_trial_offers(lead_type);
	})
	
	$(document).ready(function(){
		$('body').on('change','.lead_type',function(){
			
			var lead_type = $(this).val();
			
			ajax_get_trial_offers(lead_type);
		})
		
		$('input#amount').blur(function(){			
				var	val=$(this).val();			
				if(!val.match(/^(?:[1-9]\d*(?:\.\d\d?)?|0\.[1-9]\d?|0\.0[1-9])$/))			
				{
				  alert('Oops! You have entered invalid characters in the trial amount field. Please enter the amount in decimal form. Do not use any characters such as "<?php echo $this->query_model->getSiteCurrencyTypeForAdmin() ?>". Example: "49.99"');
				  $(this).val('');				  
				  return false;
				}				    
		    });	
			
	})
	
	function ajax_get_trial_offers(lead_type){
		
		$('.amount_box').hide();
		
		$('.trial_id').empty();
							
		$('.trial_id').append('<option value="">-Select Trial Offer-</option>');
		if(lead_type == "free_trial" || lead_type == "paid_trial"){
			
			$('.trial_offer_box').show();
			
			$.ajax({

				url : '<?php echo base_url("admin/leads/ajax_get_trial_offers"); ?>',
					type : 'POST',
					dataType :'json',
					data :{lead_type:lead_type, action : 'trial_offer_by_type'},
					success:function(data){
						if(data.res == 1){
							
							
							$.each(data.trial_offers, function(index, element) {
								$('.trial_id').append('<option value="'+element.id+'">'+element.title+'</option>');
							});
							
							if(lead_type == "paid_trial"){
								$('.amount_box').show();
							}
							
						}
					}

			});
		}else{
			$('.trial_offer_box').hide();
		}
		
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
  	
  });
  
   
</script>


<!------------ recent items ----------------->
<?php $this->load->view("admin/include/footer");?>
