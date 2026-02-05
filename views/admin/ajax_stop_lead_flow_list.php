<?php 
if($res == 1){
	
	if(isset($user_current_flow) && !empty($user_current_flow)){
		//echo '<pre>user_current_flow'; print_r($user_current_flow); 
		//echo '<pre>currentFlowsData'; print_r($currentFlowsData); 
?>

<tr class="online_user_data ">
			<td>1</td>
			<td><?=$user_current_flow[0]->email?></td>
			<td>
				<?php 
					$flow_types = array();
					if(isset($currentFlowsData) && !empty($currentFlowsData)){
						foreach($currentFlowsData as $currentFlow){
							$flow_types[$currentFlow[0]->data_type] = $currentFlow[0]->data_type;
						}
					}
					echo !empty($flow_types) ? ucfirst(implode(' & ',$flow_types)) : '';
				?>
			</td>
			<td>
				<?php 
					$flow_last_connected = array();
					if(isset($currentFlowsData) && !empty($currentFlowsData)){
						foreach($currentFlowsData as $currentFlow){
							$flow_last_connected[strtolower($currentFlow[0]->data_type)] = strtotime($currentFlow[0]->last_updated_date);
							echo '<p style="margin:0px">'.strtoupper($currentFlow[0]->data_type).' - '.date('M d, Y', strtotime($currentFlow[0]->last_updated_date)).'</p>';
						}
					}
					//echo '<pre>flow_last_connected'; print_r($flow_last_connected); die;
				?>
			</td>
			<td>
				<div class="stop_flow_btn_box buttons">
				<!--<a href="javascript:void(0)" class="submitCsv btn-save search_btn" style="margin-top: 5px;">Stop Flow</a>-->
				
				<a class="submitCsv btn-save search_btn"  email_last_connected="<?php echo (isset($flow_last_connected['email']) && !empty($flow_last_connected['email'])) ? $flow_last_connected['email'] : ''; ?>" sms_last_connected="<?php echo (isset($flow_last_connected['sms']) && !empty($flow_last_connected['sms'])) ? $flow_last_connected['sms'] : ''; ?>">Stop Flow</a>
				
				</div> 
			</td>
			
		</tr>
		
<?php } ?>

<?php 	
	if(!empty($stop_lead_flows)){							
		$n = (isset($user_current_flow) && !empty($user_current_flow)) ? 2 : 1;
		foreach($stop_lead_flows as $user):
		
		$this->db->limit(1);
		$this->db->order_by('last_updated_date','desc');
		$twilio_sms_users_email = $this->query_model->getBySpecific('twilio_sms_users','email',$user->email);
		$user_phone = !empty($twilio_sms_users_email) ? $twilio_sms_users_email[0]->phone : '';
		
		
		
		?>
		
		<tr class="online_user_data ">
			<td><?=$n?></td>
			<td><?=$user->email?></td>
			<td>
				<?php 
					$flow_types = !empty($user->flow_types) ? unserialize($user->flow_types) : '';
					
					echo !empty($flow_types) ? ucfirst(implode(' & ',$flow_types)) : '';
				?>
			</td>
			<td>
				<?php 
					
					
					if(!empty($flow_types)){
						foreach($flow_types as $flow_type){
							if(strtolower($flow_type) == "email" && !empty($user->email_last_connected)){
								echo '<p style="margin:0px">'.strtoupper($flow_type).' - '.date('M d, Y', strtotime($user->email_last_connected)).'</p>';
							}
							
							if(strtolower($flow_type) == "sms" && !empty($user->sms_last_connected)){
								echo '<p style="margin:0px">'.strtoupper($flow_type).' - '.date('M d, Y', strtotime($user->sms_last_connected)).'</p>';
							}
						}
					}
					
				?>
			</td>
			<td><?=date('M d, Y  h:i A', strtotime($user->created))?></td>
			
		</tr>
		
		<?php 
				$n++; 
				endforeach;
			}else{
				if(empty($user_current_flow)){
					echo '<tr><td colspan="5" style="text-align:center"><b>No result found..</b></td></tr>';
				}
			}
}
		?>	