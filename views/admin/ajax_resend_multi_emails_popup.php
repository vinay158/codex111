<div class="modal-body edit-form">
<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">

	<div class="gen-panel">

		

		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">

<div class="row section_1">
	<div class="col-md-12">
		<h1>Email Address</h1>
	</div>
	
	<div class="col-md-12 email_addresses_box" >
	<?php 
	
		if(!empty($mail_records)){ 
		$i = 1;
			foreach($mail_records as $mail_record){
	?>
		<p class="email_address <?php echo ($i == 1) ? 'first_record' : ''; ?>"><span class="serial_number"><?php echo $i; ?>.</span><span class="single_email_id"> <?php echo $mail_record->email; ?></span>
			<input type="hidden" name="email_address[<?php echo $mail_record->id; ?>]" value="<?php echo $mail_record->email; ?>">
		</p>
		
		
		<?php $i++; } } ?>
	</div>
	
</div>


<input type="hidden" name="update" value="Save" class="" />
<input type="hidden" name="channel_id" value="<?php echo $channel_id; ?>" class="" />
 </div>
          <div class="modal-footer">
            <div class=" form_error_msg" style="display:none"></div>
			<a href="javascript:void(0)" class="btn btn-indigo resend_mail_btn">Resend</a>
          </div>



		</div>

		</div>

		</div>

	</div>

	</div>




<!------------ recent items ----------------->

<script language="javascript" type="text/javascript">
 	
	
	
$(document).ready(function(){

$(".required_mapping_fields_checkbox").click(function(){

	if($(this).hasClass("check-on")){

		$(this).removeClass("check-on");

		$(this).addClass("check-off");

		$(this).parents(".form-light-holder").children(".required_mapping_fields_hidden_cb").val("0");
		
		$(this).attr('checkbox_value',0);
	}

	else

	{

		$(this).removeClass("check-off");

		$(this).addClass("check-on");

		$(this).parents(".form-light-holder").children(".required_mapping_fields_hidden_cb").val("1");
		
		$(this).attr('checkbox_value',1);
		
	}

	});
	

})
</script>