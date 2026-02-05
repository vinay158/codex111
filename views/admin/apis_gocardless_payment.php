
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
	
	if($('#gocardless .authorize_hidden_cb').val() == 0){
		$('#gocardless .AuthorizeDetailBox').hide();
		$('#gocardless .paypal_require').removeAttr('required');
	}else{
		$('#gocardless .AuthorizeDetailBox').show();
		$('#gocardless .paypal_require').attr('required', 'required');
	}
	
$("#gocardless .form-light-holder1 .authorizecheckbox").click(function(){
	if($(this).hasClass("check-on")){
		$(this).removeClass("check-on");
		$(this).addClass("check-off");
		$('.paypal_require').removeAttr('required');
		$(this).parents("#gocardless .form-light-holder1").children("#gocardless .authorize_hidden_cb").val("0");
		$('#gocardless .AuthorizeDetailBox').hide();
	}
	else
	{
		$(this).removeClass("check-off");
		$(this).addClass("check-on");
		$('#gocardless .paypal_require').attr('required', 'required');
		
		$(this).parents(".form-light-holder1").children("#gocardless .authorize_hidden_cb").val("1");
		$('#gocardless .AuthorizeDetailBox').show();
		
		
	}
})

})
</script>



		<div class="panel-body" id="gocardless">

		<div class="panel-body-holder">

		<div class="form-holder">



<form id="blog_form" action="<?php echo base_url(); ?>admin/apis_manager/apis_gocardless_payment" method="post" enctype="multipart/form-data">



<?php

	$paypal_checkbox_check = 'check-off';
	if(!empty($apis_gocardless_payment['detail'])){
		if($apis_gocardless_payment['detail']->gocardless_payment == 1){
			$paypal_checkbox_check = 'check-on';
		}else{
			$paypal_checkbox_check = 'check-off';
		}
	}
	
	
?>
<div class="form-light-holder1    form-new-holder">
	<a id="published" class="authorizecheckbox <?php echo $paypal_checkbox_check; ?> " ></a>
	<h1 class="inline">Gocardless Payment</h1>
	<input type="hidden" value="<?php if(!empty($apis_gocardless_payment['detail'])){ echo $apis_gocardless_payment['detail']->gocardless_payment; } else{ echo 0; }?>" name="gocardless_payment" class="authorize_hidden_cb" />
</div>

<div  class="AuthorizeDetailBox">
<div class="">
	<h1>Payment Mode</h1>
	<label class="rdiobox"><input type="radio" value="sandbox" name="gocardless_payment_mode" class="braintree" <?php echo (empty($apis_gocardless_payment['detail']->gocardless_payment_mode) || $apis_gocardless_payment['detail']->gocardless_payment_mode == "sandbox") ? 'checked=checked' : ''; ?> /><span>Sandbox</span>
			  </label>
	<label class="rdiobox"><input type="radio" value="live" name="gocardless_payment_mode" class="braintree"  <?php echo ($apis_gocardless_payment['detail']->gocardless_payment_mode == "live") ? 'checked=checked' : ''; ?> /><span>Production</span>
			  </label>
</div>

<div class="">
	<h1>Access Token</h1>
	<input type="text" value="<?php if(!empty($apis_gocardless_payment['detail'])){ echo $apis_gocardless_payment['detail']->gocardless_access_token; }?>" name="gocardless_access_token" class="field paypal_require"  placeholder="Enter Your Access Token"  />
</div>
<div class="">
	<h1>Webhook Endpoint Secret</h1>
	<input type="text" value="<?php if(!empty($apis_gocardless_payment['detail'])){ echo $apis_gocardless_payment['detail']->gocardless_webhook_secret; }?>" name="gocardless_webhook_secret" class="field paypal_require"  placeholder="Enter Webhook Endpoint Secret"  />
</div>
</div>





<div class="form-white-holder" style="padding-bottom:20px;">

	<input type="submit" name="gocardlessPaymentUpdate" value="Save" class="btn-save" style="float:left;" />

</div>

</form>
</div>
		</div>

		</div>
