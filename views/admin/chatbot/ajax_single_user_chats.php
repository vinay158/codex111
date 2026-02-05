<div class="contact_messages_box">
<?php 
	if(!empty($messages)){
		
		$user_contact_name = isset($user_detail->name) ? $user_detail->name : '';
		$user_short_name = $this->query_model->getUserShortName($user_contact_name);
		
		$last_msg_date = '';
		foreach($messages as $message){
			$user_image = ""; 
			if($message->sender_by == "bot"){
				
				$this->db->select(array('sitelogo'));
				$site_logo_setting = $this->query_model->getBySpecific('tblsite','id',1);
				$user_image = !empty($admin_avatar_img) ? $admin_avatar_img : base_url().$site_logo_setting[0]->sitelogo;
			}
			
			$msg_date = date('Y-m-d', strtotime($message->created));
			
			if($last_msg_date != $msg_date){ 
				
				$last_msg_date = $msg_date;
				
				$date_time_ago  = $this->query_model->getTimeAgo($msg_date, 'day_format');
?>
		<label class="az-chat-time"><span><?php echo $date_time_ago; ?> <?php echo ($date_time_ago != "Today" && $date_time_ago != "Yesterday") ? '( '.date('l, M d, Y ',strtotime($msg_date)).' )' : ''; ?></span></label>
	<?php } ?>
	
	
	<div class="media twilio_single_msg <?php echo ($message->sender_by == "bot") ? '' : 'flex-row-reverse'; ?>">
                <div class="az-img-user online   <?php echo !empty($user_image) ? "user_img_exist" : ''; ?>">
				<?php if(!empty($user_image)){ ?>
					<img src="<?php echo $user_image; ?>" alt="">
				<?php }else{  
						echo  $user_short_name; 
					  }
    			  ?>				
				</div>
                <div class="media-body">
				
					  <div class="az-msg-wrapper">
							<?php echo $message->message; ?>        
					</div><!-- az-msg-wrapper -->
													  
				<div>
				
				
				<span> <?php echo date('h:i a', strtotime($message->created)); ?></span>  
																  
					
					</div>
				</div><!-- media-body -->
			
			  </div>
			
<?php } } ?>

<div id="newchat_added"></div>

</div>