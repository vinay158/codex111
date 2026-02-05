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
	if($('#appointment_calendar .hidden_cb').val() == 0){
		$('#appointment_calendar .DetailBoxInfo').hide();
		$('#appointment_calendar .DetailBox').hide();
	}
	
	if($('#appointment_calendar .multi_kicksite_hidden_cb').val() == 1){
		$('#appointment_calendar .DetailBox').hide();
	}
	
$("#appointment_calendar .form-light-holder1 .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents("#appointment_calendar .form-light-holder1").children("#appointment_calendar .hidden_cb").val("0");
		$('#appointment_calendar .DetailBoxInfo').hide();
		$('#appointment_calendar .DetailBox').hide();
		$('#appointment_calendar .multi_kicksite_hidden_cb').val(0);
		$('#appointment_calendar .multi_kicksite_checkbox').removeClass("check-on");
		$('#appointment_calendar .multi_kicksite_checkbox').addClass("check-off");
		$('#appointment_calendar .kicksiteFields').attr('required',false);
		$('#appointment_calendar .multi_nylas_email_checkbox').removeClass("check-on");
		$('#appointment_calendar .multi_nylas_email_checkbox').addClass("check-off");
		
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents("#appointment_calendar .form-light-holder1").children("#appointment_calendar .hidden_cb").val("1");
		$('#appointment_calendar .DetailBoxInfo').show();
		$('#appointment_calendar .DetailBox').show();
		$('#appointment_calendar .kicksiteFields').attr('required',true);
	}
	
	
})


$("#appointment_calendar .multi_kicksite .multi_kicksite_checkbox").click(function(){
	var kicksite = $('#appointment_calendar .hidden_cb').val();
	if(kicksite == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#appointment_calendar .multi_kicksite").children("#appointment_calendar .multi_kicksite_hidden_cb").val("0");
				$('#appointment_calendar .DetailBox').show();
				$('#appointment_calendar .kicksiteFields').attr('required',true);
				$('#appointment_calendar .multi_nylas_email_checkbox').removeClass("check-on");
				$('#appointment_calendar .multi_nylas_email_checkbox').addClass("check-off");
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#appointment_calendar .multi_kicksite").children("#appointment_calendar .multi_kicksite_hidden_cb").val("1");
				$('#appointment_calendar .DetailBox').hide();
				$('#appointment_calendar .kicksiteFields').attr('required',false);
			}
		}
})



$("#appointment_calendar .multi_nylas_email .multi_nylas_email_checkbox").click(function(){ 
	var kicksite = $('#appointment_calendar .hidden_cb').val();
	var kicksite_multi = $('#appointment_calendar .multi_kicksite_hidden_cb').val();
	if(kicksite == 1 && kicksite_multi == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#appointment_calendar .multi_nylas_email").children("#appointment_calendar .multi_nylas_email_checkbox_hidden_cb").val("0");
				
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#appointment_calendar .multi_nylas_email").children("#appointment_calendar .multi_nylas_email_checkbox_hidden_cb").val("1");
			}
		}
})

})
</script>


		<div class="panel-body" id="appointment_calendar">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_appointment_calendar" method="post" enctype="multipart/form-data">



<?php
	$checkbox_check = 'check-off';
	
	$multi_calendar_check = 'check-off';
	$multi_contact_email_checkbox = 'check-off';
	
	if(!empty($apis_appointment_calendar['detail'])){
		if($apis_appointment_calendar['detail']->type == 1){
			$checkbox_check = 'check-on';
		}else{
			$checkbox_check = 'check-off';
		}
		
		
		
		if($apis_appointment_calendar['detail']->multi_calendar_check == 1){
			$multi_calendar_check = 'check-on';
		}else{
			$multi_calendar_check = 'check-off';
		}
		
		if($apis_appointment_calendar['detail']->multi_contact_email_checkbox == 1){
			$multi_contact_email_checkbox = 'check-on';
		}else{
			$multi_contact_email_checkbox = 'check-off';
		}
	
		
	}
	
	
?>


<div class="form-light-holder1   form-new-holder">
	<a id="published" class="checkbox <?php echo $checkbox_check; ?> " ></a>
	<h1 class="inline">Nylas Calendar API</h1>
	<input type="hidden" value="<?php if(!empty($apis_appointment_calendar['detail'])){ echo $apis_appointment_calendar['detail']->type; } else{ echo 0; }?>" name="type" class="hidden_cb" />
</div>

<?php if($multi_location[0]->field_value == 1){ ?>
<div class="form-light-holder1 multi_kicksite   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="multi_kicksite_checkbox <?php echo $multi_calendar_check; ?> " ></a>
	<h1 class="inline">Nylas Calendar accounts for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_appointment_calendar['detail'])){ echo $apis_appointment_calendar['detail']->multi_calendar_check; } else{ echo 0; }?>" name="multi_calendar_check" class="multi_kicksite_hidden_cb" />
</div>

<div class="form-light-holder2 multi_nylas_email   form-new-holder   mobile_on_off_btn long">
	<a id="published" class="multi_nylas_email_checkbox <?php echo $multi_contact_email_checkbox; ?> " ></a>
	<h1 class="inline">Nylas Calendar Emails for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_appointment_calendar['detail'])){ echo $apis_appointment_calendar['detail']->multi_contact_email_checkbox; } else{ echo 0; }?>" name="multi_contact_email_checkbox" class="multi_nylas_email_checkbox_hidden_cb" />
</div>
<?php } ?>

<div class="DetailBoxInfo">
<div class="form-new-holder">
		<h1>Client ID</h1>
		<input type="text" value="<?php if(!empty($apis_appointment_calendar['detail'])){ echo $apis_appointment_calendar['detail']->client_id; }?>" name="client_id" class="kicksiteFields" />
</div>
<div class="form-new-holder">
		<h1>Client Secret</h1>
		<input type="text" value="<?php if(!empty($apis_appointment_calendar['detail'])){ echo $apis_appointment_calendar['detail']->client_secret; }?>" name="client_secret" class="kicksiteFields" />
</div>

<?php $api_server_urls = array('https://api.nylas.com','https://canada.api.nylas.com',' https://ireland.api.nylas.com'); ?>
<div class="form-new-holder">
		<h1>Api URL</h1>
		<select name="api_server_url" class="field ">
		<?php foreach($api_server_urls as $api_url){ ?>
			<option value="<?php echo $api_url; ?>" <?php echo (!empty($apis_appointment_calendar['detail']) && $apis_appointment_calendar['detail']->api_server_url == $api_url) ? 'selected=selected' : '';?>><?php echo $api_url; ?></option>
		<?php } ?>
		</select>
</div>
</div>

<div  class="DetailBox-1">
<div class="form-new-holder">
		<h1>Account Name</h1>
		<?php 
			$this->db->select('title');
			$site_title = $this->query_model->getByTable('tblsite'); 
		?>
		<input type="text" value="<?php if(!empty($apis_appointment_calendar['detail']) && $apis_appointment_calendar['detail']->account_name){ echo $apis_appointment_calendar['detail']->account_name; }else{ echo $site_title[0]->title.' Appointment Scheduler';  }?>" name="account_name" class="api_key" />
</div>

<div class="form-new-holder">
		<h1>Account Email</h1>
		<input type="text" value="<?php if(!empty($apis_appointment_calendar['detail'])){ echo $apis_appointment_calendar['detail']->account_email; }?>" name="account_email" class="api_key" />
</div>

<div class="form-new-holder" style="display:none">
		<h1>School Owner Name</h1>
		<input type="text" value="<?php if(!empty($apis_appointment_calendar['detail']) && $apis_appointment_calendar['detail']->school_owner_name){ echo $apis_appointment_calendar['detail']->school_owner_name; } ?>" name="school_owner_name" class="api_key" />
</div>

</div>
<div class="DetailBoxInfo">
<div class="form-new-holder">
		<h1>Thankyou Text</h1>
		<input type="text" value="<?php if(!empty($apis_appointment_calendar['detail']) && $apis_appointment_calendar['detail']->thank_you_text){ echo $apis_appointment_calendar['detail']->thank_you_text; } ?>" name="thank_you_text" class="" />
</div>

<div class="form-new-holder">
		<h1>Thankyou Text Secondary</h1>
		<input type="text" value="<?php if(!empty($apis_appointment_calendar['detail']) && $apis_appointment_calendar['detail']->thank_you_text_secondary){ echo $apis_appointment_calendar['detail']->thank_you_text_secondary; } ?>" name="thank_you_text_secondary" class="" />
</div>
</div>


<div class="form-white-holder   form-new-holder">

	<input type="submit" name="appointment_calendar_update" value="Save" class="btn-save" />
	
	<?php if($apis_appointment_calendar['detail']->is_webhook_created == 0){ ?>
		<a class="nylass_webhook_create btn-save"  data-toggle="modal" data-target="#responseNylasPopup" href="javascript:void(0)">Create Webhook</a>
	<?php } ?>
</div>

</form>

		</div>

		</div>

		</div>
