<style>
	.schedular_checkbox, .schedular_program_checkbox{font-size: 15px;color: #000000a6;}
	.schedular_checkbox label, .schedular_program_checkbox label{margin-bottom: 5px;}
	.schedular_checkbox input,.schedular_program_checkbox input{margin-right: 10px;}
</style>
<div class="modal-body edit-form">
<div class="gen-holder">

	<div class="gen-panel-holder"  style="width: 100% !important;">

	<div class="gen-panel">

		
		<!--<div class="mb-3 main-content-label"><?php echo ucfirst($action_type); ?> Row</div> -->

		<div class="panel-body">

		<div class="panel-body-holder">

		<div class="form-holder">




<div class=" form_error_msg" style="display:none">Please fill required fields..</div>


<div class="form-light-holder">
		<h1>Dojo Pages</h1>

		<select name="page_slug" class="page_slug field full_width_input required_field schedular_page_slug">
			<option value="">-Select-</option>
			<!--<option value="ALL"  <?php echo (!empty($detail) && $detail->page_slug == "ALL") ? 'selected=selected' : ''; ?>>ALL Thankyou Pages</option>-->
			<?php foreach($PagesLists as $key => $value){ ?>
			<option value="<?php echo $key; ?>"  <?php echo (!empty($detail) && $detail->page_slug == $key) ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
			<?php } ?>
		</select>
	
<input type="hidden" class="page_title" name="title" value="<?php echo !empty($detail) ? $detail->title : ''; ?>" />
</div>
<div class="form-light-holder">

<?php if(isset($schedulingPages) && !empty($schedulingPages)){ ?>
		<h1>Calendar Schedule Pages</h1>
		<?php 
			if($appointment_calendar['multi_calendar_allowed_check'] == 1){ 
				foreach($schedulingPages as $key => $scheduling_page){
					$selected_schedules = (!empty($detail) && !empty($detail->schedular_data)) ? json_decode($detail->schedular_data) : '';
					$selected_schedule_ids = array();
					if(!empty($selected_schedules)){
						foreach($selected_schedules as $k => $val){
							$selected_schedule_ids[$val->scheduling_page_id] = $val->scheduling_page_id;
						}
					}
		?>
			<div class="col-sm-12 schedular_checkbox">
			<label>
				<input type="checkbox" class="multi_schedular_checkbox" name="schedular_info[<?php echo $scheduling_page['id']; ?>]" value="<?php echo $scheduling_page['id']; ?>~<?php echo $scheduling_page['name']; ?>~<?php echo $scheduling_page['slug']; ?>" <?php echo (!empty($selected_schedule_ids) && in_array($scheduling_page['id'],$selected_schedule_ids)) ? 'checked=checked' : ''; ?> scheduler_id="<?php echo $scheduling_page['id']; ?>"><?php echo $scheduling_page['name']; ?>
			</label>
			<?php if($appointment_calendar['is_exclude_programs'] == 1){ ?>
			<div class="exclude_program_list_multiple_<?php echo $scheduling_page['id']; ?>"></div>
			<?php } ?>
			<?php 
				/*if(!empty($programsArr)){ 
					$selected_exclude_programs = (!empty($detail) && !empty($detail->exclude_programs)) ? json_decode($detail->exclude_programs, true) : array();
					
					$selected_exclude_program_ids = array();
					if(isset($selected_exclude_programs[$scheduling_page['id']]) && !empty($selected_exclude_programs[$scheduling_page['id']])){
						foreach($selected_exclude_programs[$scheduling_page['id']] as $k => $val){
							$selected_exclude_program_ids[$val] = $val;
						}
					}
			?>
				<div class="col-sm-12">
					<div class="col-sm-12"><h1>Exclude Programs</h1></div>
					<?php foreach($programsArr as $key => $program){  ?>
					<div class="col-sm-6 float-left">
						<label>
							<input type="checkbox" name="exclude_programs[<?php echo $scheduling_page['id']; ?>][<?php echo $program['id']; ?>]" value="<?php echo $program['id']; ?>" <?php echo (!empty($selected_exclude_program_ids) && in_array($program['id'],$selected_exclude_program_ids)) ? 'checked=checked' : ''; ?>> <?php echo $program['program']; ?>
						</label>
					</div>
					<?php } ?>
					<div class="col-sm-12"></div><div style="clear:both"></div>
				</div>
				<hr/>
			<?php }*/ ?>
			</div>
			<input type="hidden" name="multi_calendar_allowed" value="1">
		<?php } }else{ ?>
			<select name="scheduling_page_id" class="field full_width_input required_field nylas_scheduling_page">
				<option value="">-Select-</option>
				<?php foreach($schedulingPages as $key => $scheduling_page){ ?>
				
				<option value="<?php echo $scheduling_page['id']; ?>" scheduling_page_name="<?php echo $scheduling_page['name']; ?>" scheduling_page_slug="<?php echo $scheduling_page['slug']; ?>" <?php echo (!empty($detail) && $detail->scheduling_page_id == $scheduling_page['id']) ? 'selected=selected' : ''; ?>><?php echo $scheduling_page['name']; ?></option>
				
				<?php } ?>
			</select>
			<?php if($appointment_calendar['is_exclude_programs'] == 1){ ?>
			<div class="exclude_program_list_single"></div>
			<?php } ?>
			<?php /*
				if(!empty($programsArr)){ 
					$selected_exclude_programs = (!empty($detail) && !empty($detail->exclude_programs)) ? json_decode($detail->exclude_programs, true) : array();
					
					$selected_exclude_program_ids = array();
					if(!empty($selected_exclude_programs)){
						foreach($selected_exclude_programs as $k => $val){
							if (!is_array($val)) {
								$selected_exclude_program_ids[$val] = $val;
							}
						}
					}
					
			?>
				<div class="col-sm-12" style="margin-top: 20px;border-top: 1px solid #ededed;padding-top: 20px;padding-left: 0px;">
					<div class="col-sm-12" style="margin-bottom: 10px;"><h1>Exclude Programs</h1></div>
					<?php foreach($programsArr as $key => $program){  ?>
					<div class="col-sm-6 float-left">
						<label style="font-size: 13px; color: #596882;">
							<input type="checkbox" name="exclude_programs[<?php echo $program['id']; ?>]" value="<?php echo $program['id']; ?>" <?php echo (!empty($selected_exclude_program_ids) && in_array($program['id'],$selected_exclude_program_ids)) ? 'checked=checked' : ''; ?>> <?php echo $program['program']; ?>
						</label>
					</div>
					<?php } ?>
					<div class="col-sm-12"></div><div style="clear:both"></div>
				</div>
			<?php }*/ ?>
			
			<input type="hidden" class="scheduling_page_name" name="scheduling_page_name" value="<?php echo !empty($detail) ? $detail->scheduling_page_name : ''; ?>" />
			<input type="hidden" class="scheduling_page_slug"  name="scheduling_page_slug" value="<?php echo !empty($detail) ? $detail->scheduling_page_slug : ''; ?>" />
		<?php } ?>
	<?php } ?>
</div>

<!--<div class="form-light-holder" style="border-bottom: none;">
<h1>Exclude Programs</h1>

	<?php 
	$selected_exclude_programs = (!empty($detail) && !empty($detail->exclude_programs)) ? json_decode($detail->exclude_programs) : array();
	$selected_exclude_program_ids = array();
	if(!empty($selected_exclude_programs)){
		foreach($selected_exclude_programs as $k => $val){
			$selected_exclude_program_ids[$val] = $val;
		}
	}
	
	foreach($programsArr as $key => $programs){  
	
	?>
	<div style="clear:both"></div>
	<div class="col-sm-12">
		<h2 style="font-size: 14px;color: #333 !important;text-decoration: underline;margin-top: 10px;"><?php echo (isset($programs['cat_name'])) ? $programs['cat_name'] : ''; ?></h2>
	</div>
	<?php foreach($programs['program'] as $program_id => $program_name){  ?>
		<div class="col-sm-6 float-left schedular_program_checkbox">
			<label>
				<input type="checkbox" name="exclude_programs[<?php echo $program_id; ?>]" value="<?php echo $program_id; ?>" <?php echo (!empty($selected_exclude_program_ids) && in_array($program_id,$selected_exclude_program_ids)) ? 'checked=checked' : ''; ?>> <?php echo $program_name; ?>
			</label>
		</div>
	<?php } ?>
	<?php } ?>
<div class="col-sm-12"></div>
</div> -->
<div style="clear:both"></div>
<input type="hidden" name="update" value="Save" class="" />
<?php if($action_type == "edit" && !empty($item_id)){ ?>
	<input type="hidden" name="item_id" value="<?php echo $item_id; ?>" class="" />
<?php } ?>
<input type="hidden" name="table_name" value="<?php echo $table_name; ?>" class="" />
<input type="hidden" name="form_type" id="alt_row_form_type" value="<?php echo $form_type; ?>" class="" />

<input type="hidden" class="is_multi_calendar_allowed" value="<?php echo (isset($appointment_calendar['multi_calendar_allowed_check']) && !empty($appointment_calendar['multi_calendar_allowed_check'])) ? $appointment_calendar['multi_calendar_allowed_check'] : 0 ; ?>">

<input type="hidden" class="request_item_id" value="<?php echo ($action_type == "edit" && !empty($item_id)) ? $item_id : 0 ; ?>" class="" />
<input type="hidden" class="request_action" value="<?php echo $action_type; ?>" class="" />
<input type="hidden" class="request_location_id" value="<?php echo $location_id; ?>" class="" />

 </div>
          <div class="modal-footer">
            
			<a href="javascript:void(0)" class="btn btn-indigo save_full_row_add_btn">Save</a>
          </div>



		</div>

		</div>

		</div>

	</div>

	</div>

<br style="clear:both" /><br />





<!------------ recent items ----------------->
