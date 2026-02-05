

<?php 
	if($is_multi_calendar_allowed == 1){
				if(!empty($programsArr)){ 
					$selected_exclude_programs = (!empty($detail) && !empty($detail->exclude_programs)) ? json_decode($detail->exclude_programs, true) : array();
					
					$selected_exclude_program_ids = array();
					if(isset($selected_exclude_programs[$scheduler_id]) && !empty($selected_exclude_programs[$scheduler_id])){
						foreach($selected_exclude_programs[$scheduler_id] as $k => $val){
							$selected_exclude_program_ids[$val] = $val;
						}
					}
	?>
		<div class="col-sm-12 exclude_programs_multiple_box_<?php echo $scheduler_id; ?>">
			<div class="col-sm-12"><h1>Exclude Programs <?php //echo $scheduler_id; ?></h1></div>
			<?php foreach($programsArr as $key => $program){  ?>
			<div class="col-sm-6 float-left">
				<label>
					<input type="checkbox" name="exclude_programs[<?php echo $scheduler_id; ?>][<?php echo $program['id']; ?>]" value="<?php echo $program['id']; ?>" <?php echo (!empty($selected_exclude_program_ids) && in_array($program['id'],$selected_exclude_program_ids)) ? 'checked=checked' : ''; ?>> <?php echo $program['program']; ?>
				</label>
			</div>
			<?php } ?>
			<div class="col-sm-12"></div><div style="clear:both"></div>
			<hr/>
		</div>
		
	<?php 	
			}
			
	}else{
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
	<?php } }  ?>