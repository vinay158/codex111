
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
	
	if($('#bulkEmailsApi .authorize_hidden_cb').val() == 0){
		$('#bulkEmailsApi .AuthorizeDetailBox').hide();
		$('#bulkEmailsApi .authorize').removeAttr('required');
	}else{
		$('#bulkEmailsApi .AuthorizeDetailBox').show();
		$('#bulkEmailsApi .authorize').attr('required', 'required');
	}
	
$("#bulkEmailsApi .form-light-holder1 .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.authorize').removeAttr('required');
		$(this).parents("#bulkEmailsApi .form-light-holder1").children("#bulkEmailsApi .authorize_hidden_cb").val("0");
		$('#bulkEmailsApi .AuthorizeDetailBox').hide();
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#bulkEmailsApi .authorize').attr('required', 'required');
		
		$(this).parents(".form-light-holder1").children("#bulkEmailsApi .authorize_hidden_cb").val("1");
		$('#bulkEmailsApi .AuthorizeDetailBox').show();
		
		
	}
})

})
</script>



		<div class="panel-body" id="bulkEmailsApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_bulk_emails" method="post" enctype="multipart/form-data">



<?php

	$messenger_checkbox_check = 'check-off';
	if(!empty($apis_bulk_emails['detail'])){
		if($apis_bulk_emails['detail']->send_bulk_mails == 1){
			$messenger_checkbox_check = 'check-on';
		}else{
			$messenger_checkbox_check = 'check-off';
		}
	}
	
	
?>
<div class="form-light-holder1  form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $messenger_checkbox_check; ?> " ></a>
	<h1 class="inline">Bulk Emails</h1>
	<input type="hidden" value="<?php if(!empty($apis_bulk_emails['detail'])){ echo $apis_bulk_emails['detail']->send_bulk_mails; } else{ echo 0; }?>" name="send_bulk_mails" class="authorize_hidden_cb" />
</div>





<div class="form-white-holder  form-new-holder">

	<input type="submit" name="bulk_emails_update" value="Save" class="btn-save" />

</div>

</form>
</div>
		</div>

		</div>
