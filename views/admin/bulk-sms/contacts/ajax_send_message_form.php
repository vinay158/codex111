<div class="row custom-section">
	<h2 class="sub_heading">Recipients:</h2>
	<div class="col-sm-12 col-xl-12 form_group_section contact-info">
		<div class="form-row">
			<div class="col-sm-12 col-xl-12">
			 <div class="contact_box">
				<p><?php echo $heading; ?></p>
			 </div>
			</div>
			
		</div>
		
	</div>
	
	<h2 class="sub_heading message_heading">Message:</h2>
	<div class="col-sm-12 col-xl-12 form_message_section">
		<div class="form-row">
			<textarea name="message" class="contact_message_textarea" rows="10" class="required_field_message" placeholder="Text message body..."></textarea>
		</div>
		
	</div>
	
	<div class="msg_keyword_box">
	<a href="javascript:void(0)" class="group_msg_keyword_btn show_msg_varibles">Click here to view >> Dynamic variables</a>
	<a href="javascript:void(0)" class="group_msg_keyword_btn hide_msg_varibles"  style="display:none">Click here to view >> Dynamic variables</a>
	</div>
			<div class="group_msg_keywords_list" style="display:none">
				<div class="row">
				<?php 
					$variablesArr = array(	
										'Common' => array('FIRSTNAME','LASTNAME','EMAIL','PHONE'),
										'School and Contact'=> array('SITE_TITLE','SCHOOL_OWNER_NAME','SCHOOL_URL','CONTACT_NAME','CONTACT_ADDRESS','CONTACT_SUITE','CONTACT_CITY','CONTACT_STATE','CONTACT_ZIP','CONTACT_PHONE','SCHOOL_FACEBOOK_URL')
									);
				?>
				<?php 
				$i = 0;
				foreach($variablesArr as $key => $variables){
					 foreach($variables as $variable){
				?>
					<div class="col-sm-3 col-xl-3 float-left single_keyword">
						<p>#<?php echo $variable; ?></p>
					</div>
				<?php } $i++;  }  ?>
			</div>
			
		</div>
</div>
<input type="hidden" name="contact_type" value="<?php echo $request_type; ?>">
<input type="hidden" name="group_id" value="<?php echo $group_id; ?>">
<textarea name="contact_ids"  class="contact_idss" style="display:none"><?php echo $contact_ids; ?></textarea>

<script>
  $(document).ready(function() {
	  
		$('body').on('click','.show_msg_varibles',function(){
			$('.group_msg_keywords_list').show('slow');
			$(this).hide();
			$('.hide_msg_varibles').show();
		})
		
		$('body').on('click','.hide_msg_varibles',function(){
			$('.group_msg_keywords_list').hide('slow');
			$(this).hide();
			$('.show_msg_varibles').show();
		})
		
  });

</script>