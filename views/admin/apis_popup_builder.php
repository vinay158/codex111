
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
	
	if($('#popupBuilderApi .authorize_hidden_cb').val() == 0){
		$('#popupBuilderApi .AuthorizeDetailBox').hide();
		$('#popupBuilderApi .authorize').removeAttr('required');
	}else{
		$('#popupBuilderApi .AuthorizeDetailBox').show();
		$('#popupBuilderApi .authorize').attr('required', 'required');
	}
	
	
	
$("#popupBuilderApi .form-light-holder1 .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.authorize').removeAttr('required');
		$(this).parents("#popupBuilderApi .form-light-holder1").children("#popupBuilderApi .authorize_hidden_cb").val("0");
		$('#popupBuilderApi .AuthorizeDetailBox').hide();
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#popupBuilderApi .authorize').attr('required', 'required');
		
		$(this).parents(".form-light-holder1").children("#popupBuilderApi .authorize_hidden_cb").val("1");
		$('#popupBuilderApi .AuthorizeDetailBox').show();
		
		
	}
})

})
</script>



		<div class="panel-body" id="popupBuilderApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_popup_builder" method="post" enctype="multipart/form-data">



<?php

	$messenger_checkbox_check = 'check-off';
	if(!empty($apis_popup_builder['detail'])){
		if($apis_popup_builder['detail']->type == 1){
			$messenger_checkbox_check = 'check-on';
		}else{
			$messenger_checkbox_check = 'check-off';
		}
	}
	
	
?>
<div class="form-light-holder1  form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $messenger_checkbox_check; ?> " ></a>
	<h1 class="inline">Popup Builder?</h1>
	<input type="hidden" value="<?php if(!empty($apis_popup_builder['detail'])){ echo $apis_popup_builder['detail']->type; } else{ echo 0; }?>" name="type" class="authorize_hidden_cb" />
</div>

<div  class="AuthorizeDetailBox">

</div>





<div class="form-white-holder  form-new-holder">

	<input type="submit" name="popup_builder_update" value="Save" class="btn-save" />

</div>

</form>
</div>
		</div>

		</div>
