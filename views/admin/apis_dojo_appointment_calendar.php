<!-- end head contents -->

<!---wysiwyg editor script -->

<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->
<style>
.nylass_webhook_create{width: 15%;margin-left: 20px;text-align: center;background-color: blueviolet !important;}
</style>
<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>

<script language="javascript">
$(window).load(function(){
	
});
$(document).ready(function(){
	
	if($('#dojo_appointment_calendar .hidden_cb').val() == 0){
		$('#dojo_appointment_calendar .DetailBoxInfo').hide();
		$('#dojo_appointment_calendar .DetailBox').hide();
	}
	
	if($('#dojo_appointment_calendar .multi_kicksite_hidden_cb').val() == 1){
		$('#dojo_appointment_calendar .DetailBox').hide();
	}
	
	$('#dojo_appointment_calendar .mailchimpTemplateBox').hide();
	if($('#dojo_appointment_calendar .calendar_mailchimp_checkbox_hidden_cb').val() == 1){
		$('#dojo_appointment_calendar .mailchimpTemplateBox').show();
	}
	
$("#dojo_appointment_calendar .form-light-holder1 .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents("#dojo_appointment_calendar .form-light-holder1").children("#dojo_appointment_calendar .hidden_cb").val("0");
		$('#dojo_appointment_calendar .DetailBoxInfo').hide();
		$('#dojo_appointment_calendar .DetailBox').hide();
		$('#dojo_appointment_calendar .multi_kicksite_hidden_cb').val(0);
		$('#dojo_appointment_calendar .multi_kicksite_checkbox').removeClass("check-on");
		$('#dojo_appointment_calendar .multi_kicksite_checkbox').addClass("check-off");
		$('#dojo_appointment_calendar .kicksiteFields').attr('required',false);
		$('#dojo_appointment_calendar .multi_nylas_email_checkbox,#dojo_appointment_calendar .multi_calendar_allowed_checkbox,#dojo_appointment_calendar .multi_location_allowed_checkbox,#dojo_appointment_calendar .calendar_active_campaign_checkbox,#dojo_appointment_calendar .calendar_mailchimp_checkbox,#dojo_appointment_calendar .exclude_programs_checkbox').removeClass("check-on");
		$('#dojo_appointment_calendar .multi_nylas_email_checkbox,#dojo_appointment_calendar .multi_calendar_allowed_checkbox,#dojo_appointment_calendar .multi_location_allowed_checkbox,#dojo_appointment_calendar .calendar_active_campaign_checkbox,#dojo_appointment_calendar .calendar_mailchimp_checkbox,#dojo_appointment_calendar .exclude_programs_checkbox').addClass("check-off");
		
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents("#dojo_appointment_calendar .form-light-holder1").children("#dojo_appointment_calendar .hidden_cb").val("1");
		$('#dojo_appointment_calendar .DetailBoxInfo').show();
		$('#dojo_appointment_calendar .DetailBox').show();
		$('#dojo_appointment_calendar .kicksiteFields').attr('required',true);
	}
	
	
})


$("#dojo_appointment_calendar .multi_kicksite .multi_kicksite_checkbox").click(function(){
	var kicksite = $('#dojo_appointment_calendar .hidden_cb').val();
	if(kicksite == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#dojo_appointment_calendar .multi_kicksite").children("#dojo_appointment_calendar .multi_kicksite_hidden_cb").val("0");
				$('#dojo_appointment_calendar .DetailBox').show();
				$('#dojo_appointment_calendar .kicksiteFields').attr('required',true);
				$('#dojo_appointment_calendar .multi_nylas_email_checkbox,#dojo_appointment_calendar .multi_calendar_allowed_checkbox,#dojo_appointment_calendar .multi_location_allowed_checkbox,,#dojo_appointment_calendar .exclude_programs_checkbox').removeClass("check-on");
				$('#dojo_appointment_calendar .multi_nylas_email_checkbox,#dojo_appointment_calendar .multi_calendar_allowed_checkbox,#dojo_appointment_calendar .multi_location_allowed_checkbox,#dojo_appointment_calendar .exclude_programs_checkbox').addClass("check-off");
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#dojo_appointment_calendar .multi_kicksite").children("#dojo_appointment_calendar .multi_kicksite_hidden_cb").val("1");
				$('#dojo_appointment_calendar .DetailBox').hide();
				$('#dojo_appointment_calendar .kicksiteFields').attr('required',false);
			}
		}
})



$("#dojo_appointment_calendar .multi_nylas_email .multi_nylas_email_checkbox").click(function(){
	
	var kicksite = $('#dojo_appointment_calendar .hidden_cb').val();
	var kicksite_multi = $('#dojo_appointment_calendar .multi_kicksite_hidden_cb').val();
	//alert(kicksite +'===>'+kicksite_multi);
	if(kicksite == 1 && kicksite_multi == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#dojo_appointment_calendar .multi_nylas_email").children("#dojo_appointment_calendar .multi_nylas_email_checkbox_hidden_cb").val("0");

				
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#dojo_appointment_calendar .multi_nylas_email").children("#dojo_appointment_calendar .multi_nylas_email_checkbox_hidden_cb").val("1");
			}
		}
})



$("#dojo_appointment_calendar .multi_calendar_allowed  .multi_calendar_allowed_checkbox").click(function(){
	
	var kicksite = $('#dojo_appointment_calendar .hidden_cb').val();
	var kicksite_multi = $('#dojo_appointment_calendar .multi_kicksite_hidden_cb').val();
	//alert(kicksite +'===>'+kicksite_multi);
	if(kicksite == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#dojo_appointment_calendar .multi_calendar_allowed").children("#dojo_appointment_calendar .multi_calendar_allowed_checkbox_hidden_cb").val("0");

				
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#dojo_appointment_calendar .multi_calendar_allowed").children("#dojo_appointment_calendar .multi_calendar_allowed_checkbox_hidden_cb").val("1");
			}
		}
})



$("#dojo_appointment_calendar .multi_location_allowed  .multi_location_allowed_checkbox").click(function(){
	
	var kicksite = $('#dojo_appointment_calendar .hidden_cb').val();
	var kicksite_multi = $('#dojo_appointment_calendar .multi_kicksite_hidden_cb').val();
	//alert(kicksite +'===>'+kicksite_multi);
	if(kicksite == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#dojo_appointment_calendar .multi_location_allowed").children("#dojo_appointment_calendar .multi_location_allowed_checkbox_hidden_cb").val("0");

				
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#dojo_appointment_calendar .multi_location_allowed").children("#dojo_appointment_calendar .multi_location_allowed_checkbox_hidden_cb").val("1");
			}
		}
})



$("#dojo_appointment_calendar .exclude_programs  .exclude_programs_checkbox").click(function(){
	
	var kicksite = $('#dojo_appointment_calendar .hidden_cb').val();
	var kicksite_multi = $('#dojo_appointment_calendar .multi_kicksite_hidden_cb').val();
	//alert(kicksite +'===>'+kicksite_multi);
	if(kicksite == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#dojo_appointment_calendar .exclude_programs").children("#dojo_appointment_calendar .exclude_programs_checkbox_hidden_cb").val("0");

				
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#dojo_appointment_calendar .exclude_programs").children("#dojo_appointment_calendar .exclude_programs_checkbox_hidden_cb").val("1");
			}
		}
})



$("#dojo_appointment_calendar .google_calendar_sync  .google_calendar_sync_checkbox ").click(function(){
	
	var kicksite = $('#dojo_appointment_calendar .hidden_cb').val();
	//var kicksite_multi = $('#dojo_appointment_calendar .multi_kicksite_hidden_cb').val();
	
	if(kicksite == 1){
		if($(this).hasClass("check-on")){
			$(this).removeClass("check-on");
			$(this).addClass("check-off");
			$(this).parents("#dojo_appointment_calendar .google_calendar_sync").children("#dojo_appointment_calendar .google_calendar_sync_checkbox_hidden_cb").val("0");

			
		}
		else
		{
			$(this).removeClass("check-off");
			$(this).addClass("check-on");
			$(this).parents("#dojo_appointment_calendar .google_calendar_sync").children("#dojo_appointment_calendar .google_calendar_sync_checkbox_hidden_cb").val("1");
		}
	}
})

$("#dojo_appointment_calendar .calendar_active_campaign .calendar_active_campaign_checkbox").click(function(){
	
	var kicksite = $('#dojo_appointment_calendar .hidden_cb').val();
	if(kicksite == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#dojo_appointment_calendar .calendar_active_campaign").children("#dojo_appointment_calendar .calendar_active_campaign_checkbox_hidden_cb").val("0");
				
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#dojo_appointment_calendar .calendar_active_campaign").children("#dojo_appointment_calendar .calendar_active_campaign_checkbox_hidden_cb").val("1");
				
				$('#dojo_appointment_calendar .calendar_mailchimp_checkbox').removeClass("check-on");
				$('#dojo_appointment_calendar .calendar_mailchimp_checkbox').addClass("check-off");
				$('#dojo_appointment_calendar .calendar_mailchimp_checkbox_hidden_cb').val(0);
				$('.mailchimpTemplateBox').hide();
			}
		}
})



$("#dojo_appointment_calendar .calendar_mailchimp .calendar_mailchimp_checkbox").click(function(){
	
	var kicksite = $('#dojo_appointment_calendar .hidden_cb').val();
	if(kicksite == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#dojo_appointment_calendar .calendar_mailchimp").children("#dojo_appointment_calendar .calendar_mailchimp_checkbox_hidden_cb").val("0");
				$('.mailchimpTemplateBox').hide();
				
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#dojo_appointment_calendar .calendar_mailchimp").children("#dojo_appointment_calendar .calendar_mailchimp_checkbox_hidden_cb").val("1");
				
				$('#dojo_appointment_calendar .calendar_active_campaign_checkbox').removeClass("check-on");
				$('#dojo_appointment_calendar .calendar_active_campaign_checkbox').addClass("check-off");
				$('#dojo_appointment_calendar .calendar_active_campaign_checkbox_hidden_cb').val(0);
				$('.mailchimpTemplateBox').show();
			}
		}
})

})
</script>


		<div class="panel-body" id="dojo_appointment_calendar">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_dojo_appointment_calendar" method="post" enctype="multipart/form-data">



<?php
	$checkbox_check = 'check-off';
	
	$multi_calendar_check = 'check-off';
	$multi_contact_email_checkbox = 'check-off';
	$is_active_campaign = 'check-off';
	$is_mailchimp = 'check-off';
	
	if(!empty($apis_dojo_appointment_calendar['detail'])){
		if($apis_dojo_appointment_calendar['detail']->type == 1){
			$checkbox_check = 'check-on';
		}else{
			$checkbox_check = 'check-off';
		}
		
		
		
		if($apis_dojo_appointment_calendar['detail']->multi_calendar_check == 1){
			$multi_calendar_check = 'check-on';
		}else{
			$multi_calendar_check = 'check-off';
		}
		
		if($apis_dojo_appointment_calendar['detail']->multi_contact_email_checkbox == 1){
			$multi_contact_email_checkbox = 'check-on';
		}else{
			$multi_contact_email_checkbox = 'check-off';
		}
	
		if($apis_dojo_appointment_calendar['detail']->is_active_campaign == 1){
			$is_active_campaign = 'check-on';
		}
		
		if($apis_dojo_appointment_calendar['detail']->is_mailchimp == 1){
			$is_mailchimp = 'check-on';
		}
		
		if($apis_dojo_appointment_calendar['detail']->multi_calendar_allowed_checkbox == 1){
			$multi_calendar_allowed_check = 'check-on';
		}else{
			$multi_calendar_allowed_check = 'check-off';
		}
		
		if($apis_dojo_appointment_calendar['detail']->multi_location_allowed_checkbox == 1){
			$multi_location_allowed_check = 'check-on';
		}else{
			$multi_location_allowed_check = 'check-off';
		}
		
		if($apis_dojo_appointment_calendar['detail']->is_exclude_programs == 1){
			$exclude_programs_check = 'check-on';
		}else{
			$exclude_programs_check = 'check-off';
		}
		
		if($apis_dojo_appointment_calendar['detail']->is_google_calendar_sync == 1){
			$google_calendar_sync_check = 'check-on';
		}else{
			$google_calendar_sync_check = 'check-off';
		}
	}
	
	
?>
<?php //echo '<pre>apis_dojo_appointment_calendar'; print_r($apis_dojo_appointment_calendar); die; ?>

<div class="form-light-holder1   form-new-holder">
	<a id="published" class="checkbox <?php echo $checkbox_check; ?> " ></a>
	<h1 class="inline">Dojo Calendar API</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->type; } else{ echo 0; }?>" name="type" class="hidden_cb" />
</div>

<?php if($multi_location[0]->field_value == 1){ ?>
<div class="form-light-holder1 multi_kicksite   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="multi_kicksite_checkbox <?php echo $multi_calendar_check; ?> " ></a>
	<h1 class="inline">Dojo Calendar accounts for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->multi_calendar_check; } else{ echo 0; }?>" name="multi_calendar_check" class="multi_kicksite_hidden_cb" />
</div>

<div class="form-light-holder2 multi_nylas_email   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="multi_nylas_email_checkbox <?php echo $multi_contact_email_checkbox; ?> " ></a>
	<h1 class="inline">Dojo Calendar Emails for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->multi_contact_email_checkbox; } else{ echo 0; }?>" name="multi_contact_email_checkbox" class="multi_nylas_email_checkbox_hidden_cb" />
</div>

<?php } ?>

<div class="form-light-holder2 multi_calendar_allowed   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="multi_calendar_allowed_checkbox <?php echo $multi_calendar_allowed_check; ?> " ></a>
	<h1 class="inline">Multiple Calendar Allowed?</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->multi_calendar_allowed_checkbox; } else{ echo 0; }?>" name="multi_calendar_allowed_checkbox" class="multi_calendar_allowed_checkbox_hidden_cb" />
</div>

<div class="form-light-holder2 multi_location_allowed   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="multi_location_allowed_checkbox <?php echo $multi_location_allowed_check; ?> " ></a>
	<h1 class="inline">Show all regardless the location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->multi_location_allowed_checkbox; } else{ echo 0; }?>" name="multi_location_allowed_checkbox" class="multi_location_allowed_checkbox_hidden_cb" />
</div>


<div class="form-light-holder2 exclude_programs   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="exclude_programs_checkbox <?php echo $exclude_programs_check; ?> " ></a>
	<h1 class="inline">Exclude Programs?</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->is_exclude_programs; } else{ echo 0; }?>" name="is_exclude_programs" class="exclude_programs_checkbox_hidden_cb" />
</div>

<div class="form-light-holder2 google_calendar_sync   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="google_calendar_sync_checkbox <?php echo $google_calendar_sync_check; ?> " ></a>
	<h1 class="inline">Sync with Google Calendar</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->is_google_calendar_sync; } else{ echo 0; }?>" name="is_google_calendar_sync" class="google_calendar_sync_checkbox_hidden_cb" />
</div>

<?php /*if(!empty($active_campaign) && $active_campaign[0]->type == 1){ ?>
<div class="form-light-holder2 calendar_active_campaign   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="calendar_active_campaign_checkbox <?php echo $is_active_campaign; ?> " ></a>
	<h1 class="inline">Connect to Active Campaign?</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->is_active_campaign; } else{ echo 0; }?>" name="is_active_campaign" class="calendar_active_campaign_checkbox_hidden_cb" />
</div>
<?php }*/ ?>

<?php /*if(!empty($mailchimp) && $mailchimp[0]->type == 1){ ?>
<div class="form-light-holder2 calendar_mailchimp   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="calendar_mailchimp_checkbox <?php echo $is_mailchimp; ?> " ></a>
	<h1 class="inline">Connect to Mailchimp?</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_appointment_calendar['detail'])){ echo $apis_dojo_appointment_calendar['detail']->is_mailchimp; } else{ echo 0; }?>" name="is_mailchimp" class="calendar_mailchimp_checkbox_hidden_cb" />
</div>

<?php if(!empty($mailchimp_templates)){ ?>
	<div class="form-new-holder mailchimpTemplateBox">
			<h1>Email Provider List</h1>
			<select name="mailchimp_template_id" id="" class="field " >
				<option value="">-Select-</option>
				<?php foreach($mailchimp_templates as $template){ ?>
				<option value="<?= $template['id']; ?>"  <?php echo (isset($apis_dojo_appointment_calendar['detail']->mailchimp_template_id) && $apis_dojo_appointment_calendar['detail']->mailchimp_template_id == $template['id']) ? 'selected=selected' : '';?>><?= $template['name']; ?></option>
				<?php } ?>
			</select>
	</div>
<?php } ?>

<?php }*/ ?>



<div class="DetailBoxInfo">

<div class="form-new-holder">
		<h1>Thankyou Text</h1>
		<input type="text" value="<?php if(!empty($apis_dojo_appointment_calendar['detail']) && $apis_dojo_appointment_calendar['detail']->thank_you_text){ echo $apis_dojo_appointment_calendar['detail']->thank_you_text; } ?>" name="thank_you_text" class="field full_width_input" />
</div>

<div class="form-new-holder">
		<h1>Thankyou Text Secondary</h1>
		<input type="text" value="<?php if(!empty($apis_dojo_appointment_calendar['detail']) && $apis_dojo_appointment_calendar['detail']->thank_you_text_secondary){ echo $apis_dojo_appointment_calendar['detail']->thank_you_text_secondary; } ?>" name="thank_you_text_secondary" class="field full_width_input" />
</div>

<div class="form-new-holder">
		<h1>Google Calendar Application Credentials File Path</h1>
		<input type="text" value="<?php if(!empty($apis_dojo_appointment_calendar['detail']) && $apis_dojo_appointment_calendar['detail']->credentials_file_path){ echo $apis_dojo_appointment_calendar['detail']->credentials_file_path; } ?>" name="credentials_file_path" class="field full_width_input" />
</div>

</div>


<div class="form-white-holder   form-new-holder">

	<input type="submit" name="dojo_appointment_calendar_update" value="Save" class="btn-save" />
	
</div>

</form>

		</div>

		</div>

		</div>
