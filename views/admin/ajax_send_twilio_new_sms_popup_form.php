<div class="modal-body edit-form">
<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">

	<div class="gen-panel">

		

		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">




<div class=" form_error_msg" style="display:none">Please fill required fields and save again..</div>

<div class="form-light-holder">
	<h1>Name</h1>
	<input type="text" value="<?php echo $name; ?>" name="name" id="" class="field full_width_input" readonly />
</div>
<div class="form-light-holder">
	<h1>Phone</h1>
	<input type="text" value="<?php echo $phone; ?>" name="phone" id="" class="field full_width_input" readonly />
</div>
<div class="form-light-holder">
	<h1>Message</h1>
	<textarea type="text" name="message" class="field  full_width_input required_field" placeholder="Type your message here..."  style=""/></textarea>
</div>


<input type="hidden" name="update" value="Save" class="" />

<input type="hidden" name="lead_type" value="<?php echo $lead_type; ?>" class="" />
<input type="hidden" name="lead_id" value="<?php echo $lead_id; ?>" class="" />
<input type="hidden" name="action_type" value="<?php echo $action_type; ?>" class="" />
<input type="hidden" name="lead_phone" value="<?php echo $phone; ?>" class="" />
<input type="hidden" name="lead_email" value="<?php echo $email; ?>" class="" />
<input type="hidden" name="table_name" value="<?php echo $table_name; ?>" class="" />
<input type="hidden" name="form_type" id="alt_row_form_type" value="<?php echo $form_type; ?>" class="" />
<input type="hidden" name="location_id" id="location_id" value="<?php echo $location_id; ?>" class="" />
 </div>
          <div class="modal-footer">
            <div class=" form_error_msg" style="display:none">Please fill required fields and save again..</div>
			<a href="javascript:void(0)" class="btn btn-indigo send_twilio_user_msg">Send</a>
          </div>



		</div>

		</div>

		</div>

	</div>

	</div>



