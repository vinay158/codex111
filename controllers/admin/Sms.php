<?php 
class Sms extends CI_Controller{
	

	function index(){
		
	}
	
	
	function chat(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			
			$data['title'] = "SMS messenger";
			$data['link_type'] = "twilio_sms_messenger";
			
			$this->db->where('id',1);
			$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
			$data['allLocations'] = array();
			
			$kanban_user_id = base64_decode(strtr($this->uri->segment(4), '-_', '+/'));
			//$kanban_user_id = $this->uri->segment(4);
			
			$location_query = ' and location_id = 0';
			$selected_location_slug = '';
			$selected_location_id = 0;
			
			$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
			if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
				if($twilioChatApi[0]->multi_twilio_check == 1){
					
					$this->db->select(array('id','name','slug'));
					$this->db->where("published", 1);
					$this->db->where("location_type", 'regular_link');
					$this->db->order_by('pos', 'asc');
					$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
					
					$this->db->select(array('id','location_id'));
					$user_detail = $this->query_model->getbySpecific('twilio_sms_users','id',$kanban_user_id);
					
					if(!empty($user_detail) && !empty($user_detail[0]->location_id)){
						
						$this->db->select(array('id','name','slug'));
						$location_detail = $this->query_model->getBySpecific('tblcontact','id',$user_detail[0]->location_id);
						
						if(!empty($location_detail)){
							$selected_location_slug = !empty($location_detail) ? $location_detail[0]->slug : '';
							$location_query = ' and location_id = '.$location_detail[0]->id;
							$selected_location_id = $location_detail[0]->id;
						}
						
					}
				}
			}
			
			$data['selected_location_slug'] = $selected_location_slug;
			$data['selected_location_id'] = $selected_location_id;
			
			
			$data['lead_users'] = $this->db->query("SELECT `id`,`name`,`phone`,`email`,`last_updated_date`, (select count(*) from twilio_sms_messenger where sms_users_id = twilio_sms_users.id and is_read_msg = 0  and sender_by = 'student' ) as total_msgs FROM `twilio_sms_users` WHERE is_deleted = 0 and  conversation_type != 'admin' $location_query order by last_updated_date DESC")->result();
			
			
			$this->load->view('admin/twilio_sms_messenger',$data);
		
		}else{
			redirect("admin/login");
		}

	}
	
	

}
