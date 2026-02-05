<?php if($action_type == "edit"){ ?>
<div class="col-sm-12 col-xl-12 top_buttons"><a href="javascript:void(0)" class="contact_button_type active" request_type="contact_info">Contact Info</a><a href="javascript:void(0)" class="contact_button_type" request_type="contact_messages">Messages</a></div>
<?php } ?>

<div class="contact_info_box">
<form id="contactAddForm"  action="" method="post" enctype="multipart/form-data">
<div class="row custom-section">
	<h2 class="sub_heading">Contact Info:</h2>
	<div class="col-sm-12 col-xl-12 form_group_section">
		<div class="form-row">
			<div class="col-sm-6 col-xl-6">
			  <label>First Name <span class="required_sign">*</span></label>
			  <input type="text" class="form-control required_field_contact" name="first_name" placeholder="First name" value="<?php echo !empty($detail) ? $detail->first_name : '' ?>" >
			</div>
			<div class="col-sm-6 col-xl-6">
				<label>Last Name<!-- <span class="required_sign">*</span>--></label>
				<input type="text" class="form-control" name="last_name"  placeholder="Last Name"  value="<?php echo !empty($detail) ? $detail->last_name : '' ?>" >
			</div>
		</div>
		<div class="form-row">
			<div class="col-sm-6 col-xl-6">
				<label>Email<!-- <span class="required_sign">*</span>--></label>
				<input type="text" class="form-control " name="email"  placeholder="Email Address" value="<?php echo !empty($detail) ? $detail->email : '' ?>" >
			</div>
			<div class="col-sm-6 col-xl-6">
				<label>Mobile Number <span class="required_sign">*</span></label>
				<input type="text" class="form-control required_field_contact custom_phone_number" name="phone"  placeholder="6666666666" value="<?php echo !empty($detail) ? $detail->phone : '' ?>" maxlength="11">
				<p class="note_msg">Note: Don't enter country code</p>
			</div>
			
		</div>
	</div>
</div>

<div class="row  custom-section">
	<div class="col-sm-12 col-xl-12 form_group_section">
		<div class="form-row">
		
		<?php 
			$this->db->select(array('id','name'));
			$groups = $this->query_model->getByTable('bulk_sms_groups');
			if(!empty($groups)){
				
				$selected_group_ids = array();
				if(!empty($record_id)){
					$this->db->select('group_id');
					$selected_groups = $this->query_model->getBySpecific('bulk_sms_group_contacts','contact_id',$record_id);
					if(!empty($selected_groups)){
						foreach($selected_groups as $selected_group){
							$selected_group_ids[$selected_group->group_id] = $selected_group->group_id;
						}
					}
				}
			
		?>
			<div class="col-sm-12 col-xl-12">
			  <label>Groups</label><br/>
			   <select class="form-control groups_dropdown" name="group_ids[]" multiple="multiple">
			   <?php foreach($groups as $group){ ?>
                <option value="<?php echo $group->id; ?>" <?php echo (!empty($selected_group_ids) && in_array($group->id ,$selected_group_ids)) ? 'selected=selected' : ''; ?>><?php echo $group->name; ?></option>
			   <?php } ?>
              </select>
			</div>
			<?php } ?>
		</div>
	</div>
</div>



<div class="row  custom-section">
	<div class="col-sm-12 col-xl-12 form_group_section">
		<div class="form-row">
		
		<?php 
			$this->db->select(array('id','title'));
			$campaigns = $this->query_model->getByTable('bulk_sms_campaigns');
			if(!empty($campaigns)){
				
				$selected_campaigns_ids = array();
				if(!empty($record_id)){
					$this->db->select('campaign_id');
					$selected_campaigns = $this->query_model->getBySpecific('bulk_sms_campaign_contacts','contact_id',$record_id);
					if(!empty($selected_campaigns)){
						foreach($selected_campaigns as $selected_campaign){
							$selected_campaigns_ids[$selected_campaign->campaign_id] = $selected_campaign->campaign_id;
						}
					}
				}
			
		?>
			<div class="col-sm-12 col-xl-12">
			  <label>Campaigns</label><br/>
			   <select class="form-control groups_dropdown" name="campaign_ids[]" multiple="multiple">
			   <?php foreach($campaigns as $campaign){ ?>
                <option value="<?php echo $campaign->id; ?>" <?php echo (!empty($selected_campaigns_ids) && in_array($campaign->id ,$selected_campaigns_ids)) ? 'selected=selected' : ''; ?>><?php echo $campaign->title; ?></option>
			   <?php } ?>
              </select>
			</div>
			<?php } ?>
		</div>
	</div>
</div>
<input type="hidden" name="action_type" value="<?php echo isset($action_type) ? $action_type : ''; ?>">
<input type="hidden" name="record_id" value="<?php echo isset($record_id) ? $record_id : ''; ?>">
</form>
</div>

<div class="contact_messages_box" style="display:none">
	
<form id="messageAddForm"  action="" method="post" enctype="multipart/form-data">

	<div class="contact_messages_list">
		<?php //$contact_msg_data['message_data'] = array('messages' => $messages,'user_detail' => $detail); ?>
		<?php //$this->load->view('admin/bulk-sms/contacts/view_contact_messages', $contact_msg_data); ?>
	</div>
	<div class="row custom-section message_box">
	
		
			<div class="col-sm-12 col-xl-12 form_message_section">
			<div class="form-row">
				<textarea name="message" rows="10" class="required_field_contact_message" placeholder="Text message body..."></textarea>
			</div>
			<div class="msg_keyword_box">
				<a href="javascript:void(0)" class="group_msg_keyword_btn show_contact_msg_varibles">Click here to view >> Dynamic variables</a>
				<a href="javascript:void(0)" class="group_msg_keyword_btn hide_contact_msg_varibles"  style="display:none">Click here to view >> Dynamic variables</a>
			</div>
			<div class="msg_keywords_list" style="display:none">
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
		<div class="col-sm-12 col-xl-12 " style="display:flex;padding:0px">
		<button type="button" class="btn btn-primary save-btn float-right save_contact_btn message_btn">Send</button>
		</div>
	</div>
	<input type="hidden" name="contact_type" value="contact">
	<input type="hidden" name="form_request_type" value="edit_contact">
	<input type="hidden" name="contact_ids[<?php echo isset($record_id) ? $record_id : ''; ?>]" value="<?php echo isset($record_id) ? $record_id : ''; ?>">
	<input type="hidden" id="current_contact_id" name="current_contact_id" value="<?php echo isset($record_id) ? $record_id : 0; ?>">
	
</form>
</div>
<input type="hidden" name="request_type" class="contact_edit_form_request_type" value="update_contact_info">
	



<link href="<?=base_url();?>assets_admin/lib/select2/css/select2.min.css" rel="stylesheet">
<script src="<?=base_url();?>assets_admin/lib/select2/js/select2.min.js"></script>
<script>
  $(document).ready(function() {
	  $('.groups_dropdown').select2();
	  
	  $('body').on('click','.contact_button_type',function(){
			var request_type = $(this).attr('request_type');
			
			if(request_type == "contact_messages"){
				$('.contact_messages_box').show();
				$('.contact_info_box').hide();
				$('.contact_edit_form_request_type').val('contact_messages');
				$('#addContactPopup').find('.modal-footer').hide();
				/*$('#addContactPopup').find('.modal-footer .save_contact_btn').addClass('message_btn');
				$('#addContactPopup').find('.modal-footer .save_contact_btn').html('Send Message');*/
			}else{
				$('.contact_messages_box').hide();
				$('.contact_info_box').show();
				$('.contact_edit_form_request_type').val('update_contact_info');
				$('#addContactPopup').find('.modal-footer').show();
				/*$('#addContactPopup').find('.modal-footer .save_contact_btn').html('Save');
				$('#addContactPopup').find('.modal-footer .save_contact_btn').removeClass('message_btn');*/
			}
			$('.contact_button_type').removeClass('active');
			$(this).addClass('active');
			
		})
		
		$('body').on('click','.show_contact_msg_varibles',function(){
			$('.msg_keywords_list').show('slow');
			$(this).hide();
			$('.hide_contact_msg_varibles').show();
		})
		
		$('body').on('click','.hide_contact_msg_varibles',function(){
			$('.msg_keywords_list').hide('slow');
			$(this).hide();
			$('.show_contact_msg_varibles').show();
		})
		
  });

</script>