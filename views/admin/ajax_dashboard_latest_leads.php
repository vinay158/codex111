<label class="az-content-label tx-base mg-b-25">Most Recent Leads 
				
				<?php if(isset($most_recent_leads) && !empty($most_recent_leads)){ ?>
					<?php if(count($most_recent_leads) > $leads_showing_number){ ?>
					<div class="buttons_box">
						<a class="btn btn-outline-indigo btn-with-icon btn-inline button-header show_more_recent_leads" href="javascript:void(0)">Show More</a>
						<a class="btn btn-outline-indigo btn-with-icon btn-inline button-header show_less_recent_leads" href="javascript:void(0)">Show Less</a>
						<!-- <a class="button view_all_lead_recent_lead" href="<?php echo base_url().'admin/visual-leads-manager'; ?>" >View All Leads</a> -->
					</div>
					<?php } ?>
					
					<input type="hidden" class="total_showing_recent_leads" value="<?php echo $leads_showing_number; ?>">
					<input type="hidden" class="total_recent_leads" value="<?php echo !empty($most_recent_leads) ? count($most_recent_leads) : 0; ?>">
				<?php } ?></label>
				
				<ul>
				<?php 
					if(isset($most_recent_leads) && !empty($most_recent_leads)){
						$i = 1;
						foreach($most_recent_leads as $lead){
							
							$this->db->select(array('color_code','rgb_color_code'));
							$kanban_lead_status = $this->query_model->getBySpecific('tbl_kanban_lead_status','id',$lead->kanban_status_id);
							
							$status_color_code = !empty($kanban_lead_status) ? $kanban_lead_status[0]->color_code : 'red';
							$status_rgb_color_code = !empty($kanban_lead_status) ? $kanban_lead_status[0]->rgb_color_code : 'red';
							
							$created = strtotime($lead->created);
							
							$emailSuffix = !empty($lead->email) ? explode('@', $lead->email) : '';
							if (filter_var($lead->email, FILTER_VALIDATE_EMAIL)) {
								$field_name = 'username';
							}else{
								$field_name = 'userphone';
								$emailSuffix[0] = preg_replace('/\D/', '', $lead->email);
							}
						
							if($config_multilocation[0]->field_value == 1){
								$location_name = '';
								if(isset($lead->location_id) && !empty($lead->location_id)){
									$this->db->select(array('id','name'));
									$location_detail = $this->query_model->getBySpecific('tblcontact','id',$lead->location_id);
									
									$location_name = !empty($location_detail) ? $location_detail[0]->name : '';
								}
							}
						//if($i <= 5 && $lead->kanban_status_id == 1){
				?>
				<style>
					.newProspects ul .new_lead_<?php echo $lead->kanban_status_id.'_'.$lead->id; ?> .status::before{background:<?php echo $status_color_code; ?>}
					.newProspects ul .new_lead_<?php echo $lead->kanban_status_id.'_'.$lead->id; ?> .status{color:#000}
				</style>
					<li class="new_lead_<?php echo $lead->kanban_status_id.'_'.$lead->id; ?> most_recent_leads recent_lead_<?php echo $i; ?> <?php echo ($i <= $leads_showing_number) ? 'show' : 'hide'; ?>" showing_type="<?php echo ($i <= $leads_showing_number) ? 'show' : 'hide'; ?>" lead_number="<?php echo $i; ?>">
					
						<div class="icon">
							<a href="<?php echo base_url().'admin/visual-leads-manager?date_sort='.$selected_sort_date."&$field_name=".$emailSuffix[0]; ?>"><i class="fas fa-phone"></i></a>
							<?php 
								if($is_mobile_number_linked_twilio == 1){ 
									
									$this->db->select('id');
									$is_twilio_user_record = $this->query_model->getBySpecific('twilio_sms_users','phone',$lead->phone);
									
									if(!empty($is_twilio_user_record)){
										
							?>
							<?php 
									$latest_twilio_user_location_id = $this->query_model->getLatestUserInTwilioByPhone($lead->phone);
									$location_query = !empty($latest_twilio_user_location_id) ? '&location_id='.$latest_twilio_user_location_id : '';
								?>
								<a href="<?php echo base_url().'admin/dojo-sms-messenger?kanban_user_phone_number='.$lead->phone; ?><?php echo $location_query; ?>"><i class="fa-solid fa-comment-sms"></i></a>
							<?php }else{ ?>
									<a href="javascript:void(0)"><i class="fa-solid fa-comment-sms"></i></a>
								<?php } } ?>
							<a href="<?php echo base_url().'admin/visual-leads-manager?date_sort='.$selected_sort_date."&$field_name=".$emailSuffix[0]; ?>"><i class="fas fa-envelope"></i></a>
						</div>
						<div class="heading"><?php echo !empty($lead->name) ? $lead->name : $lead->email; ?> </div>
						
						<div class="day"><?php echo $this->query_model->getTimeAgo(date('Y-m-d H:i:s',$created)); ?></div>
						<?php if($config_multilocation[0]->field_value == 1){ ?>
							<div class="location"><span><?php echo ucfirst($location_name); ?> </span></div> 
						<?php } ?>
						<div class="status " style="background:<?php echo $status_rgb_color_code; ?>"><?php echo !empty($lead->kanban_status_id) ?  $this->query_model->getKanbanStatusNameByID($lead->kanban_status_id) : '';  ?></div>
						<a href="<?php echo base_url().'admin/visual-leads-manager?date_sort='.$selected_sort_date."&$field_name=".$emailSuffix[0]; ?>" class="action">View Lead <i class="fas fa-angle-right"></i></a>
					</li>
				<?php   $i++; } } //} ?>
				</ul>
				