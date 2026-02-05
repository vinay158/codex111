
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
	
	if($('#dojoAIApi .authorize_hidden_cb').val() == 0){
		$('#dojoAIApi .AuthorizeDetailBox').hide();
		$('#dojoAIApi .authorize').removeAttr('required');
	}else{
		$('#dojoAIApi .AuthorizeDetailBox').show();
		$('#dojoAIApi .authorize').attr('required', 'required');
	}
	
$("#dojoAIApi .form-light-holder1 .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.authorize').removeAttr('required');
		$(this).parents("#dojoAIApi .form-light-holder1").children("#dojoAIApi .authorize_hidden_cb").val("0");
		$('#dojoAIApi .AuthorizeDetailBox').hide();
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#dojoAIApi .authorize').attr('required', 'required');
		
		$(this).parents(".form-light-holder1").children("#dojoAIApi .authorize_hidden_cb").val("1");
		$('#dojoAIApi .AuthorizeDetailBox').show();
		
		
	}
})


$("#dojoAIApi .dojo_chatbot .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.authorize').removeAttr('required');
		$(this).parents("#dojoAIApi .dojo_chatbot").children("#dojoAIApi .chatbot_hidden_cb").val("0");
		$('#dojoAIApi .AuthorizeDetailBox').hide();
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#dojoAIApi .authorize').attr('required', 'required');
		
		$(this).parents(".dojo_chatbot").children("#dojoAIApi .chatbot_hidden_cb").val("1");
		$('#dojoAIApi .AuthorizeDetailBox').show();
		
		
	}
})


})
</script>



		<div class="panel-body" id="dojoAIApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_dojo_ai" method="post" enctype="multipart/form-data">



<?php

	$messenger_checkbox_check = 'check-off';
	$chatbot_checkbox_check = 'check-off';
	if(!empty($apis_dojo_ai['detail'])){
		if($apis_dojo_ai['detail']->type == 1){
			$messenger_checkbox_check = 'check-on';
		}else{
			$messenger_checkbox_check = 'check-off';
		}
		
		if($apis_dojo_ai['detail']->dojo_chatbot_type == 1){
			$chatbot_checkbox_check = 'check-on';
		}else{
			$chatbot_checkbox_check = 'check-off';
		}
	}
	
	
?>
<div class="form-light-holder1  form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $messenger_checkbox_check; ?> " ></a>
	<h1 class="inline">Dojo A.I.</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_ai['detail'])){ echo $apis_dojo_ai['detail']->type; } else{ echo 0; }?>" name="type" class="authorize_hidden_cb" />
</div>

<div  class="AuthorizeDetailBox">



</div>

<div class="dojo_chatbot  form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $chatbot_checkbox_check; ?> " ></a>
	<h1 class="inline">Dojo Chatbot</h1>
	<input type="hidden" value="<?php if(!empty($apis_dojo_ai['detail'])){ echo $apis_dojo_ai['detail']->dojo_chatbot_type; } else{ echo 0; }?>" name="dojo_chatbot_type" class="chatbot_hidden_cb" />
</div>

<div class="  form-new-holder">
	<h1>Access Token</h1>
	<input type="text" value="<?php if(!empty($apis_dojo_ai['detail'])){ echo $apis_dojo_ai['detail']->access_token; }?>" name="access_token" class="field authorize" placeholder="Enter Your Access Token"  />
</div>



<div class="  form-new-holder">
	<h1>Chatbot Prompt</h1>
	<textarea class="form-control" rows="25" name="chatbot_prompt" placeholder="Write Chatbot Prompt...." ><?php if(!empty($apis_dojo_ai['detail'])){ echo $apis_dojo_ai['detail']->chatbot_prompt; }?></textarea>
	
</div>


<div class="form-white-holder  form-new-holder">

	<input type="submit" name="dojo_ai_update" value="Save" class="btn-save" />

</div>

</form>
</div>
		</div>

		</div>
