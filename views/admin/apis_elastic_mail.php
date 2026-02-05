
<!---------- end head contents ---------------->

<!---------------wysiwyg editor script ------------>

<script language="javascript" type="text/javascript" src="<?=THEMEPATH;?>themes/global/js/jquery-1.7.2.js"></script>

<!--<script type="text/javascript" src="themes/global/js/tiny_mce/tiny_mce.js"></script>

-->

<script src="<?=THEMEPATH;?>themes/global/ckeditor/ckeditor.js"></script>

<script language="javascript">
$(window).load(function(){
	//if($('#elasticEmailApi .authorize_hidden_cb').val() == 0 || $('#elasticEmailApi .multi_twilio_hidden_cb').val() == 1){
	
	
	
	
	
});
$(document).ready(function(){
	
	if($('#elasticEmailApi .authorize_hidden_cb').val() == 0){
		$('#elasticEmailApi .AuthorizeDetailBox').hide();
		$('#elasticEmailApi .authorize').removeAttr('required');
	}
	
	if($('#elasticEmailApi .multi_twilio_hidden_cb').val() == 1){
		$('#elasticEmailApi .AuthorizeDetailBox').hide();
		$('#elasticEmailApi .authorize').removeAttr('required');
	}else{
		$('#elasticEmailApi .authorize').attr('required', 'required');
	}
	
$("#elasticEmailApi .form-light-holder1 .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.authorize').removeAttr('required');
		$(this).parents("#elasticEmailApi .form-light-holder1").children("#elasticEmailApi .authorize_hidden_cb").val("0");
		$('#elasticEmailApi .AuthorizeDetailBox').hide();
		
		$('#elasticEmailApi .multi_twilio_hidden_cb').val(0);
		$('#elasticEmailApi .multi_elastic_email_checkbox').removeClass("check-on");
		$('#elasticEmailApi .multi_elastic_email_checkbox').addClass("check-off");
		$('#elasticEmailApi .authorize').attr('required',false);
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#elasticEmailApi .authorize').attr('required', 'required');
		
		$(this).parents(".form-light-holder1").children("#elasticEmailApi .authorize_hidden_cb").val("1");
		$('#elasticEmailApi .AuthorizeDetailBox').show();
		
		
	}
})


$("#elasticEmailApi .multi_twilio .multi_elastic_email_checkbox").click(function(){
	var twilioApi = $('#elasticEmailApi .authorize_hidden_cb').val();
	if(twilioApi == 1){
			if($(this).hasClass("check-on")){
				$(this).removeClass("check-on");
				$(this).addClass("check-off");
				$(this).parents("#elasticEmailApi .multi_twilio").children("#elasticEmailApi .multi_twilio_hidden_cb").val("0");
				$('#elasticEmailApi .AuthorizeDetailBox').show();
				$('#elasticEmailApi .authorize').attr('required',true);
			}
			else
			{
				$(this).removeClass("check-off");
				$(this).addClass("check-on");
				$(this).parents("#elasticEmailApi .multi_twilio").children("#elasticEmailApi .multi_twilio_hidden_cb").val("1");
				$('#elasticEmailApi .AuthorizeDetailBox').hide();
				$('#elasticEmailApi .authorize').attr('required',false);
			}
		}
})

})
</script>



		<div class="panel-body" id="elasticEmailApi">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_elastic_mail" method="post" enctype="multipart/form-data">



<?php

	$chargify_checkbox_check = 'check-off';
	$multi_elastic_email_check = 'check-off';
	if(!empty($apis_elastic_mail['detail'])){
		if($apis_elastic_mail['detail']->type == 1){
			$chargify_checkbox_check = 'check-on';
		}else{
			$chargify_checkbox_check = 'check-off';
		}
		
		if($apis_elastic_mail['detail']->multi_elastic_email_check == 1){
				$multi_elastic_email_check = 'check-on';
			}else{
				$multi_elastic_email_check = 'check-off';
			}
	}
	
	
?>
 <div class="form-light-holder1   form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $chargify_checkbox_check; ?> " ></a>
	<h1 class="inline">Elastic Email Autoresponder Api</h1>
	<input type="hidden" value="<?php if(!empty($apis_elastic_mail['detail'])){ echo $apis_elastic_mail['detail']->type; } else{ echo 0; }?>" name="type" class="authorize_hidden_cb" />
</div>

<?php if($multi_location[0]->field_value == 1){ ?>
<div class="form-light-holder2 multi_twilio  form-new-holder">
	<a id="published" class="multi_elastic_email_checkbox <?php echo $multi_elastic_email_check; ?> " ></a>
	<h1 class="inline">Elastic Email for each location?</h1>
	<input type="hidden" value="<?php if(!empty($apis_elastic_mail['detail'])){ echo $apis_elastic_mail['detail']->multi_elastic_email_check; } else{ echo 0; }?>" name="multi_elastic_email_check" class="multi_twilio_hidden_cb" />
</div>
<?php } ?> 



<?php $api_server_urls = array(
							'https://api.elasticemail.com' => 'https://api.elasticemail.com',
						);
?>
<div class="form-new-holder">
		<h1>Api URL</h1>
		<select name="api_server_url" class="field ">
		<?php foreach($api_server_urls as $api_url => $api_url_title){ ?>
			<option value="<?php echo $api_url; ?>" <?php echo (!empty($apis_elastic_mail['detail']) && $apis_elastic_mail['detail']->api_server_url == $api_url) ? 'selected=selected' : '';?>><?php echo $api_url_title; ?></option>
		<?php } ?>
		</select>
</div>

<div class="  form-new-holder">
	<h1>Api Key</h1>
	<input type="text" value="<?php if(!empty($apis_elastic_mail['detail'])){ echo $apis_elastic_mail['detail']->api_key; }?>" name="api_key" class="field authorize"  placeholder="Enter Your ElasticEmail Key"  />
</div>
<div  class="AuthorizeDetailBox">
<div class="  form-new-holder">
	<h1>From Email Address</h1>
	<input type="text" value="<?php if(!empty($apis_elastic_mail['detail'])){ echo $apis_elastic_mail['detail']->from_email; }?>" name="from_email" class="field authorize"  placeholder="Enter Your From Email Address"  />
</div>

<div class="  form-new-holder">
	<h1>Reply To Email Address</h1>
	<input type="text" value="<?php if(!empty($apis_elastic_mail['detail'])){ echo $apis_elastic_mail['detail']->reply_to_email; }?>" name="reply_to_email" class="field authorize"  placeholder="Enter Your Reply To Email Address"  />
</div>


</div>







<div class="form-white-holder  form-new-holder">

	<input type="submit" name="elastic_email_update" value="Save" class="btn-save"  />

</div>

</form>
</div>
		</div>

		</div>
