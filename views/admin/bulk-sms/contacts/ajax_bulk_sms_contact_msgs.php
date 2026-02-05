<div class="contact_messages_box">
<?php 
	if(!empty($messages)){
		
		$user_contact_name = isset($user_detail->first_name) ? $user_detail->first_name.' '.$user_detail->last_name : '';
		$user_short_name = $this->query_model->getUserShortName($user_contact_name);
		
		$last_msg_date = '';
		foreach($messages as $message){
			$user_image = ""; 
			if($message->sender_by == "user"){
				 $this->db->select(array('sitelogo'));
				$site_logo_setting = $this->query_model->getBySpecific('tblsite','id',1);
				$user_image = !empty($admin_avatar_img) ? $admin_avatar_img : base_url().$site_logo_setting[0]->sitelogo;
			}
			
			$msg_date = date('Y-m-d', strtotime($message->created_at));
			
			if($last_msg_date != $msg_date){ 
				
				$last_msg_date = $msg_date;
				
				$date_time_ago  = $this->query_model->getTimeAgo($msg_date, 'day_format');
?>
		<label class="az-chat-time"><span><?php echo $date_time_ago; ?> <?php echo ($date_time_ago != "Today" && $date_time_ago != "Yesterday") ? '( '.date('l, M d, Y ',strtotime($msg_date)).' )' : ''; ?></span></label>
	<?php } ?>
	
	
	<div class="media twilio_single_msg <?php echo ($message->sender_by == "admin") ? 'flex-row-reverse' : ''; ?>">
                <div class="az-img-user online   <?php echo !empty($user_image) ? "user_img_exist" : ''; ?>">
				<?php if(!empty($user_image)){ ?>
					<img src="<?php echo $user_image; ?>" alt="">
				<?php }else{  
						echo  $user_short_name; 
					  }
    			  ?>				
				</div>
                <div class="media-body">
				<?php if(!empty($message->campaign_id)){ ?>
					<div class="campaign_info">
						<p>Campaign: 
						<?php 
							$campaign_detail =  $this->custom_functions_model->getCampaignInfoByID($message->campaign_id);
							$campaign_title = !empty($campaign_detail) ? $campaign_detail[0]->title : '';
							echo $campaign_title;
						?>
						</p>
					</div>
				<?php } ?>
					  <div class="az-msg-wrapper">
							<?php echo $message->message; ?>        
					</div><!-- az-msg-wrapper -->
													  
				<div>
				<?php /*if($message->msg_status == 'failed'){ ?>
				<span class="error"><?php echo $message->response_text; ?></span>
				<?php }*/ ?>
				
				<span> <?php echo date('h:i a', strtotime($message->created_at)); ?></span>  
																  
					
					</div>
				</div><!-- media-body -->
			
			  </div>
			  <?php if($message->msg_status == 'failed'){ ?>
			  <div class="error_msg_box"><span class="error"><?php echo $message->response_text; ?></span></div>
			  <?php } ?>
			  
			  <?php 
				if(!empty($message->campaign_id) && !empty($message->scheduler_id)){ 
					if(!empty($campaign_detail) && $campaign_detail[0]->last_scheduler_id == $message->scheduler_id){
			?>	
				<div class="campaign_finished_box"><p><?php echo $user_contact_name; ?> completed the campaign: <?php echo $campaign_title; ?></p></div>
			<?php } }  ?>
<?php } } ?>

<div id="newchat_added"></div>

</div>