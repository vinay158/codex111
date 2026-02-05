
<div class="content_box">
	<div class="row custom-section">
		<div class="form-row">
			<div class="col-sm-12 <?php echo (!empty($page_type) && $record_type == "custom_contents") ? ' col-xl-12' : ' col-xl-4'; ?>">
			  <label><?php echo (!empty($page_type) && $record_type == "custom_contents") ? 'Question' : 'Title'; ?> <span class="required_sign">*</span></label>
			  <input type="text" class="form-control required_field_content content_title_field" name="title" placeholder="<?php echo (!empty($page_type) && $record_type == "custom_contents") ? 'Question' : 'Title'; ?>" value="<?php echo !empty($detail) ? $detail->title : '' ?>" >
			</div>
			<div class="col-sm-12 col-xl-8" style="display:<?php echo (!empty($page_type) && $record_type == "custom_contents") ? 'none' : 'block'; ?>">
				<label>Short Description</label>
				<input type="text" class="form-control " name="short_description"  placeholder="Short Description"  value="<?php echo !empty($detail) ? $detail->short_description : '' ?>" >
			</div>
		</div>
		
		<div class="form-row">
			<div class="col-sm-12 col-xl-12">
			  <label><?php echo (!empty($page_type) && $record_type == "custom_contents") ? 'Answer' : 'Extra Prompt'; ?> <span class="required_sign">*</span></label>
			   <textarea class="form-control required_field_content content_extra_prompt_field" rows="8" name="extra_prompt" placeholder="<?php echo (!empty($page_type) && $record_type == "custom_contents") ? 'Answer' : 'Extra Prompt'; ?>"><?php echo !empty($custom_extra_prompt) ? $custom_extra_prompt : ''; ?></textarea>
			</div>
		</div>
		
		<div class="form-row">
			<div class="col-sm-12 col-xl-12">
				<div class="col-sm-12 col-xl-12"><label>Common Keywords:</label></div>
				<?php 
				
					$keywords = array('{school_name}','{city}','{state}','{city_state}','{nearby_location1}','{nearby_location2}','{county}','{main_martial_arts_style}','{martial_arts_style}','{locations_number}','{trial_offer1}','{trial_offer2}','{main_instructor}','{est_year}','{current_location}','{url}','{street}','{suite}','{zip}','{phone}','{CITY, ST}','{currency}'); 
					
					foreach($keywords as $keyword){
				?>
				<div class="col-sm-3 col-xl-3 float-left">
					<p style="margin-bottom:5px;"><?php echo $keyword; ?></p>
				</div>
				<?php } ?>
			</div>
		</div>
		
	</div>
</div>

<input type="hidden" name="record_type" id="content_field_record_type" value="<?php echo $record_type; ?>">
<input type="hidden" name="record_id" id="content_field_record_id"  value="<?php echo $record_id; ?>">
<input type="hidden" name="page_type" id="content_field_page_type"  value="<?php echo $page_type; ?>">
<input type="hidden" name="id" value="<?php echo !empty($detail) ? $detail->id : '' ?>">