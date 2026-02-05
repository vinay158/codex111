<?php 
	$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');
?>
<?php if($is_mobile_and_tablet == 1){ ?>
  <div class="sidebar">
	 <a href="javascript:void(0)" class="update_event_tabs active" action_type="event_info">
		Event Info
	 </a>
	
	 <a href="javascript:void(0)" class="update_event_tabs" action_type="opening_hours">
		Appointment Hours
	 </a>
  </div>
<?php } ?>


		<div class="content">
						<?php if($is_mobile_and_tablet == 0){ ?>
						  <div class="sidebar">
							 <a href="javascript:void(0)" class="update_event_tabs active" action_type="event_info">
								Event Info
							 </a>
							
							 <a href="javascript:void(0)" class="update_event_tabs" action_type="opening_hours">
								Appointment Hours
							 </a>
						  </div>
						<?php } ?>
					<form method="post" id="schedular_form" action="<?=base_url();?>admin/appointment-calendar/ajax-request">
						  <div class="main ">
							 <div class="EventInfoDetailBox">
								   
								   <input type="hidden" name="location_id" value="<?php echo $location_id;  ?>">
								   <input type="hidden" name="scheduler_id" value="<?php echo $scheduler_id;  ?>">
								   <input type="hidden" name="action_type" value="<?php echo $action_type;  ?>">
								   
								   <div class="textInputContainer">
										<h5 class="heading_label"><?php echo ($action_type == "add") ? 'What should new events be named?' : 'Event Name'; ?> 
										<?php if($action_type == "add"){ ?>
											<span>(Note: Will be Used as a slug)</span></h5>
										<?php } ?>
										
										<input name="title" label="Event Name" placeholder="Event Name" type="text" value="<?php echo !empty($scheduler_detail) ? $scheduler_detail->title : 'Meeting'; ?>">
									</div>
								<?php if($action_type != "add"){ ?>
								<div class="textInputContainer">
										<h5 class="heading_label">Event Slug <span>(Note: Don't use space)</span></h5></h5>
										<input name="slug" label="Event Slug"  placeholder="Event Slug" type="text" value="<?php echo !empty($scheduler_detail) ? $scheduler_detail->slug : ''; ?>">
									</div>
								<?php } ?>
								   <div class="textInputContainer">
										<h5 class="heading_label"><?php echo ($action_type == "add") ? 'Where do events take place?' : 'Event Location' ?></h5>
										<input name="location" label="Location"  placeholder="Event Location" type="text" value="<?php echo !empty($scheduler_detail) ? $scheduler_detail->location : $school_name; ?>">
									</div>
								
								   <div class="timeFieldSection">
									  <div style="flex: 1 1 0%;">
										 <div class="timeField">
											<label for="time-field">
											   Duration
											</label>
											<div class="timeFieldSelectContainer">
											   <select name="duration[minutes]" class="duration duration_minutes" >
												  <?php foreach($durations_minutes as $value){ ?>
												  <option value="<?php echo $value; ?>" <?php echo (!empty($scheduler_detail) && $scheduler_detail->duration_type == "minutes"  && $scheduler_detail->duration == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select  name="duration[hours]" class="duration duration_hours" style="display:none">
												  <?php foreach($durations_hours as $value){ ?>
												  <option value="<?php echo $value; ?>" <?php echo (!empty($scheduler_detail) && $scheduler_detail->duration_type == "hours"  && $scheduler_detail->duration == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   
											   <select  name="duration_type" class="schedular_types"  field_type="duration" style="margin-left: 5px;">
												<?php foreach($duration_types as $value){ ?>
												  <option value="<?php echo $value; ?>" <?php echo (!empty($scheduler_detail) && $scheduler_detail->duration_type == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											</div>
										 </div>
									  </div>
									  <div style="flex: 1.1 1 0%;">
										 <div class="timeField">
											<label for="time-field">
											   Min. Booking Notice 
											   
											</label>
											<div class="timeFieldSelectContainer">
											   <select name="min_booking_notice[hours]"  class="min_booking_notice min_booking_notice_hours" >
												  <?php foreach($min_booking_notice_hours as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo ((!empty($scheduler_detail) && $scheduler_detail->min_booking_notice_type == "hours"  && $scheduler_detail->min_booking_notice == $value) || (empty($scheduler_detail) && $value == 2)) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select name="min_booking_notice[days]"  class="min_booking_notice min_booking_notice_days" style="display:none">
												  <?php foreach($min_booking_notice_days as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo (!empty($scheduler_detail) && $scheduler_detail->min_booking_notice_type == "days"  && $scheduler_detail->min_booking_notice == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select class="schedular_types" name="min_booking_notice_type"  field_type="min_booking_notice"  style="margin-left: 5px;">
												  <?php foreach($min_booking_notice_types as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo ((!empty($scheduler_detail) && $scheduler_detail->min_booking_notice_type == $value ) || (empty($scheduler_detail) &&  $value == "hours")) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											</div>
										 </div>
									  </div>
									  <div style="flex: 1 1 0%;">
										 <div class="timeField">
											<label for="time-field">
											   Min. Cancel Notice 
											   
											</label>
											<div class="timeFieldSelectContainer">
											   <select name="min_cancel_notice[minutes]"  class="min_cancel_notice min_cancel_notice_minutes" >
												  <?php foreach($min_cancel_notice_minutes as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo (!empty($scheduler_detail) && $scheduler_detail->min_cancel_notice_type == "minutes"  && $scheduler_detail->min_cancel_notice == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select name="min_cancel_notice[hours]"  class="min_cancel_notice min_cancel_notice_hours" style="display:none">
												  <?php foreach($min_cancel_notice_hours as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo ((!empty($scheduler_detail) && $scheduler_detail->min_cancel_notice_type == "hours"  && $scheduler_detail->min_cancel_notice == $value) || (empty($scheduler_detail) && $value == 3) ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select name="min_cancel_notice[days]"  class="min_cancel_notice min_cancel_notice_days" style="display:none">
												  <?php foreach($min_cancel_notice_days as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo (!empty($scheduler_detail) && $scheduler_detail->min_cancel_notice_type == "days"  && $scheduler_detail->min_cancel_notice == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select class="schedular_types" name="min_cancel_notice_type"  field_type="min_cancel_notice"  style="margin-left: 5px;">
												   <?php foreach($min_cancel_notice_types as $value){ ?>
												  <option value="<?php echo $value; ?>" <?php echo ((!empty($scheduler_detail) && $scheduler_detail->min_cancel_notice_type == $value ) || (empty($scheduler_detail) &&  $value == "hours")) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											</div>
										 </div>
									  </div>
								   </div>
								   <div class="timeFieldSection">
									  <div style="flex: 1 1 0%;">
										 <div class="timeField">
											<label for="time-field">
											   Future Limit 
											   
											</label>
											<div class="timeFieldSelectContainer">
											    <select name="future_limit[days]"    class="future_limit future_limit_days" >
												  <?php foreach($future_limit_days as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo (!empty($scheduler_detail) && $scheduler_detail->future_limit_type == "days"  && $scheduler_detail->future_limit == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select name="future_limit[weeks]"    class="future_limit future_limit_weeks" style="display:none">
												  <?php foreach($future_limit_weeks as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo ((!empty($scheduler_detail) && $scheduler_detail->future_limit_type == "weeks"  && $scheduler_detail->future_limit == $value ) || (empty($scheduler_detail) && $value == 2)) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select name="future_limit[months]"   class="future_limit future_limit_months" style="display:none">
												  <?php foreach($future_limit_months as $value){ ?>
												  <option value="<?php echo $value; ?>"  <?php echo (!empty($scheduler_detail) && $scheduler_detail->future_limit_type == "months"  && $scheduler_detail->future_limit == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select name="future_limit_type"    class="schedular_types"  field_type="future_limit"   style="margin-left: 5px;">
												   <?php foreach($future_limit_types as $value){ ?>
													  <option value="<?php echo $value; ?>"  <?php echo ((!empty($scheduler_detail) && $scheduler_detail->future_limit_type == $value ) || (empty($scheduler_detail) &&  $value == "weeks")) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
													<?php } ?>
											   </select>
											</div>
										 </div>
									  </div>
									  <div style="flex: 1 1 0%;">
										 <div class="timeField">
											<label for="time-field">
											   Buffer Time 
											   
											</label>
											<div class="timeFieldSelectContainer">
											   <select name="buffer_time[minutes]" class="buffer_time buffer_time_minutes" >
												  <?php foreach($buffer_time_minutes as $value){ ?>
												  <option value="<?php echo $value; ?>" <?php echo ((!empty($scheduler_detail) && $scheduler_detail->buffer_time_type == "minutes"  && $scheduler_detail->buffer_time == $value ) || (empty($scheduler_detail) && $value == 30)) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select name="buffer_time[hours]"  class="buffer_time buffer_time_hours" style="display:none">
												  <?php foreach($buffer_time_hours as $value){ ?>
												  <option value="<?php echo $value; ?>" <?php echo (!empty($scheduler_detail) && $scheduler_detail->buffer_time_type == "hours"  && $scheduler_detail->buffer_time == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
												<?php } ?>
											   </select>
											   <select  class="schedular_types" name="buffer_time_type"  field_type="buffer_time"   style="margin-left: 5px;">
												  <?php foreach($buffer_time_types as $value){ ?>
													  <option value="<?php echo $value; ?>" <?php echo (!empty($scheduler_detail)  && $scheduler_detail->buffer_time_type == $value ) ? 'selected=selected' : ''; ?>><?php echo ucfirst($value); ?></option>
													<?php } ?>
											   </select>
											</div>
										 </div>
									  </div>
									  <div style="flex: 1 1 0%;"></div>
								   </div>
								   
								   <div class="attendeeCapacityContainer"><label for="attendeeCapacity">What is the maximum number of attendees for each event?</label><input name="attendee_capacity" label="Capacity" placeholder="Capacity" min="1" max="200" type="number" value="<?php echo !empty($scheduler_detail) ? $scheduler_detail->attendee_capacity : 150; ?>"></div>
								   
								   <div class="cancellationContainer">
									  <label for="cancellationPolicy">
										 Cancellation Policy
										 
									  </label>
									  <textarea name="cancellation_policy" id="cancellationPolicy" label="Cancellation Policy" placeholder="" type="text"><?php echo !empty($scheduler_detail) ? $scheduler_detail->cancellation_policy : ''; ?></textarea>
								   </div>
								   
								
							 </div>
								
								
							<div class="OpeningHoursDetailBox" style="display:none">
							   <h2 style="margin-bottom: 7px;">What is the event time zone?</h2>
							   <p style="margin-top: 0px; opacity: 0.6;">Time zone for appointment hours and new events. Your invitees will see your availability in their local time zone.</p>
							   <div class="TimezoneSelectView">
									<select class="country_code_dropdown" name="country_code">
											<?php 
												foreach($countries as $country_code => $country){
													$selected = '';
													if($action_type == "add"){
														$selected = ($site_setting_data->country_code == $country_code) ? 'selected=selected' : '';
													}else{
														if(!empty($scheduler_detail) && $scheduler_detail->country_code == $country_code){
															$selected = 'selected=selected';
														}
													}
													
											?>
												<option value="<?php echo $country_code; ?>" <?php echo $selected; ?>><?php echo $country; ?></option>
											<?php } ?>
										</select>
										<select name="timezone" id="" class="field timezone_dropdown">
											<?php  
												if($action_type == "edit"){
													if(isset($timezones) && !empty($timezones)){
														foreach($timezones as $timezone){
											?>
											<option value="<?php echo $timezone; ?>" <?php echo (!empty($scheduler_detail) && $scheduler_detail->timezone == $timezone) ? 'selected=selected' : ''; ?>><?php echo $timezone; ?></option>
												<?php } } } ?>
										</select>
							   </div>
							   <h2 style="margin-top: 40px;">
								  What are the appointment hours?
							   </h2>
							   
								 <div class="overlapping_sch_time alert-box warning" style="display:none">
								  <a class="close_overlapping_msg_btn" href="javascript:void(0)"> <i class="fa fa-times"></i></a>
								   <div class="alert-body">
									   <i class="fa fa-info-circle"></i>
									  <div>
										 <p class="heading">Overlapping Time Ranges</p>
									  </div>
								   </div>
								   <p class="text">Having overlapping time ranges can cause some unexpected behaviors. Update open hours by removing overlapping time ranges.</p>
								</div>

							   <div style="padding-bottom: 20px;">
								<div class="openingHoursBox">
								<?php 
									if(!empty($scheduler_times)){
										$i = 1;
										foreach($scheduler_times as $scheduler_time){ 
											$selected_days = !empty($scheduler_time->days) ? unserialize($scheduler_time->days) : '';
											
								?>
									<div class="OpeningHoursPickerBox opening_hours_<?php echo $i; ?>" box_number="<?php echo $i; ?>">
									 <div class="BoxSelectView undefined">
										 <div class="container week_day_box">
											<span class="empty_line"></span>
											 <?php foreach($week_days as $weekday=> $day){ ?>
											 
												<div class="opening_day action">
												   <label>
													  <input type="checkbox" class="opening_day_checkbox week_day_<?php echo $i; ?> " value="<?php echo $weekday; ?>" name="opening_time[<?php echo $i; ?>][week_day][<?php echo $weekday; ?>]" <?php echo (!empty($selected_days) && in_array($weekday,$selected_days)) ? 'checked=checked': ''; ?>  number="<?php echo $i; ?>"><span><?php echo $day; ?></span>
												   </label>
												</div>
											 <?php } ?>
										 </div>
									
									</div>
									
									 <div class="pickers-container">
										<div class="date_time_picker_box" >
											<select class="start_time_hours" name="opening_time[<?php echo $i; ?>][start_time][hours]">
												<?php foreach($open_hours as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo (date('h',strtotime($scheduler_time->start_time)) == $value) ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select> <select class="start_time_minutes" name="opening_time[<?php echo $i; ?>][start_time][minutes]">
												<?php foreach($open_minutes as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo (date('i',strtotime($scheduler_time->start_time)) == $value) ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select>
											<select class="start_time_type" name="opening_time[<?php echo $i; ?>][start_time][type]">
												<?php foreach($open_times as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo (date('A',strtotime($scheduler_time->start_time)) == $value) ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select>
										
										</div>
										<div class="until" style="padding: 0px 5px;">until</div>
										<div class="date_time_picker_box" >
											<select class="end_time_hours" name="opening_time[<?php echo $i; ?>][end_time][hours]">
												<?php foreach($open_hours as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo (date('h',strtotime($scheduler_time->end_time)) == $value) ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select> <select class="end_time_minutes" name="opening_time[<?php echo $i; ?>][end_time][minutes]">
												<?php foreach($open_minutes as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo (date('i',strtotime($scheduler_time->end_time)) == $value) ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select>
											<select class="end_time_type"  name="opening_time[<?php echo $i; ?>][end_time][type]">
												<?php foreach($open_times as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo (date('A',strtotime($scheduler_time->end_time)) == $value) ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select>
										</div>
										<?php if($i != 1){ ?>
											<div class="delete_opening_hours_box"><a href="javascript:void(0)" class="delete_opening_hours"  number="<?php echo $i; ?>"><i class="fa fa-times"></i></a></div>
										<?php } ?>
									 </div>
									
								  </div>
								<?php $i++; } } else{ ?>
								 <div class="OpeningHoursPickerBox opening_hours_1"  box_number="1">
									 <div class="BoxSelectView undefined">
										 <div class="container week_day_box">
											<span class="empty_line"></span>
											 <?php foreach($week_days as $weekday=> $day){ ?>
												
												<div class="opening_day  action" >
												   <label>
													  <input type="checkbox" class="opening_day_checkbox week_day_1"  number="1" value="<?php echo $weekday; ?>" name="opening_time[1][week_day][<?php echo $weekday; ?>]" <?php echo (!empty($working_days) && in_array($weekday,$working_days)) ? 'checked=checked': ''; ?> ><span><?php echo $day; ?></span>
												   </label>
												</div>
											 <?php } ?>
										 </div>
									
									</div>
									
									
									 <div class="pickers-container">
										<div class="date_time_picker_box" >
											<select class="start_time_hours" name="opening_time[1][start_time][hours]">
												<?php foreach($open_hours as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo ($value == '09') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select> <select class="start_time_minutes" name="opening_time[1][start_time][minutes]">
												<?php foreach($open_minutes as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo ($value == '00') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select>
											<select class="start_time_type" name="opening_time[1][start_time][type]">
												<?php foreach($open_times as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo ($value == 'AM') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select>
										
										</div>
										<div class="until" style="padding: 0px 5px;">until</div>
										<div class="date_time_picker_box" >
											<select class="end_time_hours" name="opening_time[1][end_time][hours]">
												<?php foreach($open_hours as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo ($value == '05') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select> <select class="end_time_minutes" name="opening_time[1][end_time][minutes]">
												<?php foreach($open_minutes as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo ($value == '00') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select>
											<select class="end_time_type"  name="opening_time[1][end_time][type]">
												<?php foreach($open_times as $value){ ?>
													<option value="<?php echo $value; ?>" <?php echo ($value == 'PM') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option>
												<?php } ?>
											</select>
										</div>
										<!--<div class="delete_opening_hours_box"><a href="javascript:void(0)" class="delete_opening_hours"><i class="fa fa-times"></i></a></div> -->
									 </div>
									
									
								  </div>
								<?php } ?>
								</div>  
								  
								  <input type="hidden" class="totalAddMoreOpeningTime" value="<?php echo !empty($scheduler_times) ? count($scheduler_times) : 1; ?>"  />
								  <a href="javascript:void(0)" class="add_more_opening_time">
									<i class="fa fa-plus" aria-hidden="true"></i> Add
								  </a>
							   </div>
							   <div style="height: 105px; flex-shrink: 0;"></div>
</div>

</div>
</form>
	   </div>
	   <div class="footer schedular_footer">
		  <div class="footer_box" >
			 <a class="view-page-link" href="<?php echo !empty($scheduler_detail) ? base_url().'appointment/'.$scheduler_detail->slug : 'javascript:void(0)'; ?>" target="__blank">
				<i class="fa fa-eye" ></i>
				View Page
			 </a>
			 <a href="javascript:void(0)" tabindex="0" class="delete-page-link" scheduler_id="<?php echo !empty($scheduler_detail) ? $scheduler_detail->id : 0; ?>">
				<i class="fa fa-times"></i>
				Delete Page
			 </a>
		  </div>
		  <div style="flex: 1 1 0%;"></div>
		  <button tabindex="0" class="Button default normal undefined save no-changes save_schedular">Save &amp; Exit</button>
	   </div>



								  
								  
<script>

	
	$('.add_more_opening_time').click(function(){ 
		var totalAddMoreOpeningTime = $('.totalAddMoreOpeningTime').val();
		//alert(totalAddMoreOpeningTime);
		var i = parseInt(totalAddMoreOpeningTime) + Number(1);
		$('.totalAddMoreOpeningTime').val(i);
		
			$('.openingHoursBox').append('<div class="OpeningHoursPickerBox opening_hours_'+i+'"   box_number="'+i+'"><div class="BoxSelectView undefined"><div class="container week_day_box"><span class="empty_line"></span><?php foreach($week_days as $weekday=> $day){ ?><div class="opening_day  action" ><label><input type="checkbox" class="opening_day_checkbox week_day_'+i+'" number="'+i+'" value="<?php echo $weekday; ?>" name="opening_time['+i+'][week_day][<?php echo $weekday; ?>]" <?php echo (!empty($working_days) && in_array($weekday,$working_days)) ? 'checked=checked': ''; ?>><span><?php echo $day; ?></span></label></div><?php } ?></div></div><div class="pickers-container"><div class="date_time_picker_box" ><select class="start_time_hours" name="opening_time['+i+'][start_time][hours]"><?php foreach($open_hours as $value){ ?><option value="<?php echo $value; ?>" <?php echo ($value == '09') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option><?php } ?></select> <select class="start_time_minutes" name="opening_time['+i+'][start_time][minutes]"><?php foreach($open_minutes as $value){ ?><option value="<?php echo $value; ?>" <?php echo ($value == '00') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option><?php } ?></select> <select class="start_time_type" name="opening_time['+i+'][start_time][type]"><?php foreach($open_times as $value){ ?><option value="<?php echo $value; ?>" <?php echo ($value == 'AM') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option><?php } ?></select></div><div class="until" style="padding: 0px 5px;">until</div><div class="date_time_picker_box" ><select class="end_time_hours" name="opening_time['+i+'][end_time][hours]"><?php foreach($open_hours as $value){ ?><option value="<?php echo $value; ?>" <?php echo ($value == '05') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option><?php } ?></select> <select class="end_time_minutes" name="opening_time['+i+'][end_time][minutes]"><?php foreach($open_minutes as $value){ ?><option value="<?php echo $value; ?>" <?php echo ($value == '00') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option><?php } ?></select> <select class="end_time_type"  name="opening_time['+i+'][end_time][type]" ><?php foreach($open_times as $value){ ?><option value="<?php echo $value; ?>" <?php echo ($value == 'PM') ? 'selected=selected' : ''; ?>><?php echo $value; ?></option><?php } ?></select></div><div class="delete_opening_hours_box"><a href="javascript:void(0)" class="delete_opening_hours"  number="'+i+'"><i class="fa fa-times"></i></a></div></div></div>');
			
			checkOverlappingSchedularTimes();
		
	});
	
	
</script>
						  