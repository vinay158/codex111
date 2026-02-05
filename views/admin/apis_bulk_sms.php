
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
	
	if($('#bulkSmsApi .authorize_hidden_cb').val() == 0){
		$('#bulkSmsApi .AuthorizeDetailBox').hide();
		$('#bulkSmsApi .authorize').removeAttr('required');
	}else{
		$('#bulkSmsApi .AuthorizeDetailBox').show();
		$('#bulkSmsApi .authorize').attr('required', 'required');
	}
	
	
$("#bulkSmsApi .form-light-holder1 .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.authorize').removeAttr('required');
		$(this).parents("#bulkSmsApi .form-light-holder1").children("#bulkSmsApi .authorize_hidden_cb").val("0");
		$('#bulkSmsApi .AuthorizeDetailBox').hide();
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#bulkSmsApi .authorize').attr('required', 'required');
		
		$(this).parents(".form-light-holder1").children("#bulkSmsApi .authorize_hidden_cb").val("1");
		$('#bulkSmsApi .AuthorizeDetailBox').show();
		
		
	}
})

})
</script>



		<div class="panel-body" id="bulkSmsApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_bulk_sms" method="post" enctype="multipart/form-data">



<?php

	$messenger_checkbox_check = 'check-off';
	if(!empty($apis_bulk_sms['detail'])){
		if($apis_bulk_sms['detail']->send_bulk_sms == 1){
			$messenger_checkbox_check = 'check-on';
		}else{
			$messenger_checkbox_check = 'check-off';
		}
	}
	
	
?>
<div class="form-light-holder1  form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $messenger_checkbox_check; ?> " ></a>
	<h1 class="inline">Bulk SMS</h1>
	<input type="hidden" value="<?php if(!empty($apis_bulk_sms['detail'])){ echo $apis_bulk_sms['detail']->send_bulk_sms; } else{ echo 0; }?>" name="send_bulk_sms" class="authorize_hidden_cb" />
</div>

<div class="form-light-holder1   form-new-holder">
		<h1 class="">Twilio SMS Webhook Url</h1>
		<p style="color:#000000c4; font-size:15px;"><?php echo base_url().'twilio-sms-webhook/'.md5('t0wilioSMS'.$_SERVER['HTTP_HOST']); ?></p>
</div>





<div class="form-white-holder  form-new-holder">

	<input type="submit" name="bulk_sms_update" value="Save" class="btn-save" />

</div>

</form>

	</div>
	</div>

		</div>
