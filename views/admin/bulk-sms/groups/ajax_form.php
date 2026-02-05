<div class="row">
	<h2 class="sub_heading">Group Info:</h2>
	<div class="col-sm-12 col-xl-12 form_group_section">
		<div class="form-row">
			<div class="col-sm-12 col-xl-12">
			  <label>Group Name <span class="required_sign">*</span></label>
			  <input type="text" class="form-control required_field_group" name="name" placeholder="Group Name" value="<?php echo !empty($detail) ? $detail->name : '' ?>" >
			</div>
			
		</div>
		<div class="form-row">
			
		</div>
	</div>
</div>

<input type="hidden" name="action_type" value="<?php echo isset($action_type) ? $action_type : ''; ?>">
<input type="hidden" name="record_id" value="<?php echo isset($record_id) ? $record_id : ''; ?>">