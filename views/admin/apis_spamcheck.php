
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
	if($('#spamcheck .hidden_cb').val() == 0){
		$('#spamcheck .DetailBox').hide();
	}
	
	if($('#spamcheck .multi_rainmaker_hidden_cb').val() == 1){
		//$('#spamcheck .DetailBox').hide();
	}
$("#spamcheck .form-light-holder1 .checkbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$(this).parents("#spamcheck .form-light-holder1").children("#spamcheck .hidden_cb").val("0");
		$('#spamcheck .DetailBox').hide();
		$('#spamcheck .multi_rainmaker_hidden_cb').val(0);
		$('#spamcheck .multi_rainmaker_checkbox').removeClass("check-on");
		$('#spamcheck .multi_rainmaker_checkbox').addClass("check-off");
		$('#spamcheck .rainmakerFeild').attr('required',false);
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$(this).parents("#spamcheck .form-light-holder1").children("#spamcheck .hidden_cb").val("1");
		$('.DetailBox').show();
		$('#spamcheck .rainmakerFeild').attr('required',true);
	}
	
	
})


$("#spamcheck .multi_rainmaker .multi_rainmaker_checkbox").click(function(){
	var rainmaker = $('#spamcheck .hidden_cb').val();
	if(rainmaker == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#spamcheck .multi_rainmaker").children("#spamcheck .multi_rainmaker_hidden_cb").val("0");
				//$('#spamcheck .DetailBox').show();
				$('#spamcheck .rainmakerFeild').attr('required',true);
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#spamcheck .multi_rainmaker").children("#spamcheck .multi_rainmaker_hidden_cb").val("1");
				//$('#spamcheck .DetailBox').hide();
				$('#spamcheck .rainmakerFeild').attr('required',false);
			}
		}
})

})
</script>



		<div class="panel-body" id="spamcheck">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_spamcheck" method="post" enctype="multipart/form-data">



<?php
	$checkbox_check = 'check-off';
	
	$multi_rainmaker_check = 'check-off';
	
	if(!empty($apis_spamcheck['detail'])){
		if($apis_spamcheck['detail']->type == 1){
			$checkbox_check = 'check-on';
		}else{
			$checkbox_check = 'check-off';
		}
		
		if($apis_spamcheck['detail']->is_email_check == 1){
			$multi_rainmaker_check = 'check-on';
		}else{
			$multi_rainmaker_check = 'check-off';
		}

		
	}
	
	
?>


<div class="form-light-holder1   form-new-holder">
	<a id="published" class="checkbox <?php echo $checkbox_check; ?> " ></a>
	<h1 class="inline">Spam Check Api</h1>
	<input type="hidden" value="<?php if(!empty($apis_spamcheck['detail'])){ echo $apis_spamcheck['detail']->type; } else{ echo 0; }?>" name="type" class="hidden_cb" />
</div>

<div class="form-light-holder2 multi_rainmaker   form-new-holder  mobile_on_off_btn long">
	<a id="published" class="multi_rainmaker_checkbox <?php echo $multi_rainmaker_check; ?> " ></a>
	<h1 class="inline">Spam Email Check</h1>
	<input type="hidden" value="<?php if(!empty($apis_spamcheck['detail'])){ echo $apis_spamcheck['detail']->is_email_check; } else{ echo 0; }?>" name="is_email_check" class="multi_rainmaker_hidden_cb" />
</div>


<div  class="DetailBox">
<h1>Api Key</h1>
	<input type="text" value="<?php if(!empty($apis_spamcheck['detail'])){ echo $apis_spamcheck['detail']->api_key; }?>" name="api_key" class="api_key" />
</div>


<div class="form-white-holder   form-new-holder">

	<input type="submit" name="spamcheck_update" value="Save" class="btn-save"  />

</div>

</form>

		</div>

		</div>

		</div>
 

<!------------ recent items ----------------->


