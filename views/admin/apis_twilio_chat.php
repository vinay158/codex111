
<!---------- end head contents ---------------->

<!---------------wysiwyg editor script ------------>

<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->

<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>

<script language="javascript">
$(window).load(function(){
	
	
});
$(document).ready(function(){
	
	//if($('#twilioChatApi .authorize_hidden_cb').val() == 0 || $('#twilioChatApi .multi_twilio_hidden_cb').val() == 1){
	
	
	if($('#twilioChatApi .authorize_hidden_cb').val() == 0){
		$('#twilioChatApi .AuthorizeDetailBox').hide();
		$('#twilioChatApi .authorize').removeAttr('required');
	}
	
	
	if($('#twilioChatApi .multi_twilio_hidden_cb').val() == 1){
		$('#twilioChatApi .AuthorizeDetailBox').hide();
		$('#twilioChatApi .authorize').removeAttr('required');
	}else{
		$('#twilioChatApi .authorize').attr('required', 'required');
	}
	
	
$("#twilioChatApi .form-light-holder1 .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.authorize').removeAttr('required');
		$(this).parents("#twilioChatApi .form-light-holder1").children("#twilioChatApi .authorize_hidden_cb").val("0");
		$('#twilioChatApi .AuthorizeDetailBox').hide();
		
		$('#twilioChatApi .multi_twilio_hidden_cb').val(0);
		$('#twilioChatApi .multi_twilio_checkbox').removeClass("check-on");
		$('#twilioChatApi .multi_twilio_checkbox').addClass("check-off");
		$('#twilioChatApi .authorize').attr('required',false);
		
		$('#twilioChatApi .twilio_webhook_hidden_cb').val(0);
		$('#twilioChatApi .twilio_webhook_checkbox').removeClass("check-on");
		$('#twilioChatApi .twilio_webhook_checkbox').addClass("check-off");
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#twilioChatApi .authorize').attr('required', 'required');
		
		$(this).parents(".form-light-holder1").children("#twilioChatApi .authorize_hidden_cb").val("1");
		$('#twilioChatApi .AuthorizeDetailBox').show();
		
		
	}
})


$("#twilioChatApi .multi_twilio .multi_twilio_checkbox").click(function(){
	var twilioApi = $('#twilioChatApi .authorize_hidden_cb').val();
	if(twilioApi == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#twilioChatApi .multi_twilio").children("#twilioChatApi .multi_twilio_hidden_cb").val("0");
				$('#twilioChatApi .AuthorizeDetailBox').show();
				$('#twilioChatApi .authorize').attr('required',true);
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#twilioChatApi .multi_twilio").children("#twilioChatApi .multi_twilio_hidden_cb").val("1");
				$('#twilioChatApi .AuthorizeDetailBox').hide();
				$('#twilioChatApi .authorize').attr('required',false);
			}
		}
})



$("#twilioChatApi .twilio_webhook  .twilio_webhook_checkbox").click(function(){
	var twilioApi = $('#twilioChatApi .authorize_hidden_cb').val();
	if(twilioApi == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#twilioChatApi .twilio_webhook").children("#twilioChatApi .twilio_webhook_hidden_cb").val("0");
				
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#twilioChatApi .twilio_webhook").children("#twilioChatApi .twilio_webhook_hidden_cb").val("1");
				
			}
		}
})

$("#admin_avatar_img").click(function(){

		var id=1;
		
		$.ajax({ 					
		type: 'POST',						
		url: 'admin/apis_manager/delete_twilio_admin_avatar_img',						
		data: { id : id}					
		}).done(function(msg){ 
		if(eval(msg) == 1){		
			$("#div_admin_avatar_img").hide();		
			$("#old_admin_avatar_img").val('');		
		}
		else{
			alert("Oops! Unable to Delete, Please check folder permission.");
			return false;					
		}
		});

	});

})
</script>



		<div class="panel-body" id="twilioChatApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_twilio_chat" method="post" enctype="multipart/form-data">



<?php

	$chargify_checkbox_check = 'check-off';
	$multi_twilio_check = 'check-off';
	$twilio_webhook_check = 'check-off';
	if(!empty($apis_twilio_chat['detail'])){
		if($apis_twilio_chat['detail']->type == 1){
			$chargify_checkbox_check = 'check-on';
		}else{
			$chargify_checkbox_check = 'check-off';
		}
		
		if($apis_twilio_chat['detail']->multi_twilio_check == 1){
				$multi_twilio_check = 'check-on';
			}else{
				$multi_twilio_check = 'check-off';
			}
			
		if($apis_twilio_chat['detail']->twilio_webhook_check == 1){
			$twilio_webhook_check = 'check-on';
		}else{
			$twilio_webhook_check = 'check-off';
		}
	}
	
	
?>
 <div class="form-light-holder1   form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $chargify_checkbox_check; ?> " ></a>
	<h1 class="inline">Twilio Chat Api</h1>
	<input type="hidden" value="<?php if(!empty($apis_twilio_chat['detail'])){ echo $apis_twilio_chat['detail']->type; } else{ echo 0; }?>" name="type" class="authorize_hidden_cb" />
</div>

<?php if($multi_location[0]->field_value == 1){ ?>
<div class="form-light-holder2 multi_twilio  form-new-holder">
	<a id="published" class="multi_twilio_checkbox <?php echo $multi_twilio_check; ?> " ></a>
	<h1 class="inline">Twilio Chat for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_twilio_chat['detail'])){ echo $apis_twilio_chat['detail']->multi_twilio_check; } else{ echo 0; }?>" name="multi_twilio_check" class="multi_twilio_hidden_cb" />
</div>
<?php } ?> 

<div class="form-light-holder2 twilio_webhook  form-new-holder">
	<a id="published" class="twilio_webhook_checkbox <?php echo $twilio_webhook_check; ?> " ></a>
	<h1 class="inline">Twilio Webhook?</h1>
	<input type="hidden" value="<?php if(!empty($apis_twilio_chat['detail'])){ echo $apis_twilio_chat['detail']->twilio_webhook_check; } else{ echo 0; }?>" name="twilio_webhook_check" class="twilio_webhook_hidden_cb" />
</div>

<?php 
	/*$api_server_urls = array(
			'https://conversations.twilio.com' => 'US - https://conversations.twilio.com',
			'https://conversations.sydney.us1.twilio.com' => 'Australia - https://conversations.sydney.us1.twilio.com',
			'https://conversations.sao-paulo.us1.twilio.com' => 'Brazil - https://conversations.sao-paulo.us1.twilio.com',
			'https://conversations.dublin.us1.twilio.com' => 'Ireland - https://conversations.dublin.us1.twilio.com',
			'https://conversations.frankfurt.us1.twilio.com' => 'Frankfurt - https://conversations.frankfurt.us1.twilio.com',
			'https://conversations.singapore.us1.twilio.com' => 'Singapore - https://conversations.singapore.us1.twilio.com',
			'https://conversations.roaming.us1.twilio.com' => 'Roaming (Global) - https://conversations.roaming.us1.twilio.com',
		); */
		
		$api_server_urls = array(
			'' => 'US - https://conversations.twilio.com',
			'sydney' => 'Australia - https://conversations.sydney.us1.twilio.com',
			'sao-paulo' => 'Brazil - https://conversations.sao-paulo.us1.twilio.com',
			'dublin' => 'Ireland - https://conversations.dublin.us1.twilio.com',
			'frankfurt' => 'Frankfurt - https://conversations.frankfurt.us1.twilio.com',
			'singapore' => 'Singapore - https://conversations.singapore.us1.twilio.com',
			'global' => 'Roaming (Global) - https://conversations.roaming.us1.twilio.com',
		); 
?>
<div class="form-new-holder">
		<h1>Api URL</h1>
		<select name="api_server_url" class="field ">
		<?php foreach($api_server_urls as $key => $api_url){ ?>
			<option value="<?php echo $key; ?>" <?php echo (!empty($apis_twilio_chat['detail']) && $apis_twilio_chat['detail']->api_server_url == $key) ? 'selected=selected' : '';?>><?php echo $api_url; ?></option>
		<?php } ?>
		</select>
</div>

<div class="">
	<h1>Twilio SID</h1>
	<input type="text" value="<?php if(!empty($apis_twilio_chat['detail'])){ echo $apis_twilio_chat['detail']->sid; }?>" name="sid" class="field authorize" placeholder="Enter Your Twilio SID"  />
</div>
<div class="  form-new-holder">
	<h1>Twilio Token</h1>
	<input type="text" value="<?php if(!empty($apis_twilio_chat['detail'])){ echo $apis_twilio_chat['detail']->token; }?>" name="token" class="field authorize" placeholder="Enter Your Twilio Token"  />
</div>
<div class="  form-new-holder">
	<h1>Generated in Twilio</h1>
	<input type="text" value="<?php if(!empty($apis_twilio_chat['detail'])){ echo $apis_twilio_chat['detail']->from_phone_number; }?>" name="from_phone_number" class="field authorize" placeholder="Enter Your Twilio Phone Number"  />
	<br/><em>Eg: +19999999999, +449999999999 (Note: Don't use space in numbers)</em>
</div>
<div  class="AuthorizeDetailBox">



<div class="  form-new-holder">
	<h1>Client's Actual Phone Number</h1>
	<input type="text" value="<?php if(!empty($apis_twilio_chat['detail'])){ echo $apis_twilio_chat['detail']->twilio_admin_phone_number; }?>" name="twilio_admin_phone_number" class="field" placeholder="Enter Client's Actual Phone Number"  />
	<br/><em>Eg: +19999999999, +449999999999 (Note: Don't use space in numbers)</em>
</div>

<div class="  form-new-holder">
	<h1>Country Phone Code</h1>
	<input type="text" value="<?php if(!empty($apis_twilio_chat['detail'])){ echo $apis_twilio_chat['detail']->country_phone_code; }?>" name="country_phone_code" class="field authorize" placeholder="Enter Your Country Phone Code"  />
</div>
<?php 
	$timezones = array('America/Denver','America/New_York'); 
	//$timezones = DateTimeZone::listIdentifiers(DateTimeZone::ALL);
?>
<div class=" form-new-holder" style="display:none">
		<h1>Timezones</h1>
		<select name="timezone" id="" class="field ">
			<option value="">-Select-</option>
			<?php foreach($timezones as $timezone){ ?>
			<option value="<?php echo $timezone; ?>" <?php echo (isset($apis_twilio_chat['detail']->timezone) && $apis_twilio_chat['detail']->timezone == $timezone) ? 'selected=selected' : ''; ?>><?php echo $timezone; ?></option>
			<?php } ?>
		</select>
</div>

<?php $admin_avatar_img = (isset($apis_twilio_chat['detail']->admin_avatar_img) && !empty($apis_twilio_chat['detail']->admin_avatar_img)) ? $apis_twilio_chat['detail']->admin_avatar_img : ''; ?>
<div class="form-new-holder " >
		<h1>Upload Avatar Photo</h1>
		
		<div class="custom-file half_width_custom_file">
		<input type="file" name="admin_avatar_img"  class="custom-file-input" id="customFile2"  accept="image/*" />
		<label class="custom-file-label" for="customFile">Choose file</label></div>
		
		<p>Note: Image size should be 32x32px</p>
		
		<input type="hidden" name="old_admin_avatar_img" id="old_admin_avatar_img" value="<?=$admin_avatar_img?>" />
		
		<div id="div_admin_avatar_img"><?php if(!empty($admin_avatar_img)){ ?>
								<div><img src="upload/kanban_user_profiles/<?=$admin_avatar_img;?>" style="width: 100px; clear:both;" /></div>
								<?php } ?>	
			<?php if($admin_avatar_img){ 
				echo "<a href='javascript:void(0);' id='admin_avatar_img' class=' delete_image_btn_new'>Delete image</a>";
				}
		?>
		</div>
	
</div>
	
</div>



<div class="form-light-holder1   form-new-holder">
		<h1 class="">Twilio Webhook Url</h1>
		<p style="color:#000000c4; font-size:15px;"><?php echo base_url().'twilio-webhook/'.md5('t0wilioH0k'.$_SERVER['HTTP_HOST']); ?></p>
</div>





<div class="form-white-holder  form-new-holder">

	<input type="submit" name="twilio_chat_update" value="Save" class="btn-save"  />

</div>

</form>
</div>
		</div>

		</div>
