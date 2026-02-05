<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Stop_lead_flows extends CI_Controller {

	
	function __construct(){
		parent::__construct();
		$this->load->model('pagination_model');
		$this->load->library('pagination');
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }		
	}
	
	public function index(){
		$is_logged_in = $this->session->userdata('is_logged_in');
		$admin_user_id = $this->session->userdata('userid');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			$data = array();
			$data['title'] = 'Remove Lead from Flows';
			$data['link_type'] = 'stop_lead_flows';
			
			$email_ids = array();
			$user_emails = array();
			$user_flows = array();
			$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
		
			if(!empty($twilioChatApi)){
			
				if($twilioChatApi[0]->type == 1 && !empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token)){
					
					$appointment_calendar_flow_id = '';
					$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
					$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','appointment_calendar_sms');
					
					$appointment_calendar_flow_id = !empty($twilio_sms_flows) ? $twilio_sms_flows[0]->id : '';
					
					$this->db->select(array('id','email','last_updated_date','msg_template_type','sms_flow_id'));
					$this->db->group_by('email');
					$this->db->order_by('id','desc');
					$this->db->where('conversation_type','user');
					//$this->db->where('sms_flows_status','pending');
					$this->db->where('sms_flow_id !=',0);
					$this->db->where('email !=','');
					if(!empty($appointment_calendar_flow_id)){
						$this->db->where('sms_flow_id !=',$appointment_calendar_flow_id);
					}
					//$twilio_sms_users_email = $this->query_model->getBySpecific('twilio_sms_users','is_msg_sent_by_phone',0);
					$twilio_sms_users_email = $this->query_model->getByTable('twilio_sms_users');
					
					
					if(!empty($twilio_sms_users_email)){
						foreach($twilio_sms_users_email as $user){
							$user_flows[$user->email]['id'] = $user->id;
							$user_flows[$user->email]['email'] = $user->email;
							$user_flows[$user->email]['template_type'] = $user->msg_template_type;
							$user_flows[$user->email]['last_updated_date'] = $user->last_updated_date;
							
							$user_emails[$user->email] = $user->email;
						}
					}
				}
			}
			
			$check_active_email_api = $this->query_model->checkActiveEmailApi();
	
			$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
			
			$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
			$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);


			$is_email_api_active = 0;
			if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
				$is_email_api_active = 1;
			}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
				$is_email_api_active = 1;
			}
		
			if($is_email_api_active == 1){
						
				if($is_email_api_active == 1){
					
					$sparkpost_calendar_flow = $this->query_model->getBySpecific($flow_table_name,'is_calendar_flow',1);
	
					$this->db->order_by('id','desc');
					$this->db->select(array('id','email','last_updated_date','mail_template_type','mail_flow_id'));
					$this->db->group_by('email');
					if(!empty($sparkpost_calendar_flow)){
						$this->db->where('mail_flow_id !=',$sparkpost_calendar_flow[0]->id);
					}
					$this->db->where('email_api',$check_active_email_api['active_api']);
					$sparkpost_users = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','is_stop_mail',0);
					
					if(!empty($sparkpost_users)){
						foreach($sparkpost_users as $user){
							$user_flows[$user->email]['id'] = $user->id;
							$user_flows[$user->email]['email'] = $user->email;
							$user_flows[$user->email]['template_type'] = $user->mail_template_type;
							$user_flows[$user->email]['last_updated_date'] = $user->last_updated_date;
							
							$user_emails[$user->email] = $user->email;
						}
					}
				}
			}
			
			
			
			//echo '<prE>sparkpost_users'; print_r($email_ids); die;
			$data['user_flows'] = $user_flows;
			$data['user_emails'] = $user_emails;
			
			$this->load->view('admin/stop_lead_flows', $data);
		}
	}

public function ajax_stop_lead_flows(){
	
		$is_logged_in = $this->session->userdata('is_logged_in');
		$admin_user_id = $this->session->userdata('userid');
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$leadFlowData = array();
			$data = array();
			$data['res'] = 0;
			$is_flow_updated = 0;
			if(isset($_POST['action']) && $_POST['action'] == "get_user"){
				
				$user_email = (isset($_POST['user_email']) && !empty($_POST['user_email'])) ? $_POST['user_email'] : '';
				$email_last_connected = (isset($_POST['email_last_connected']) && !empty($_POST['email_last_connected'])) ? date('Y-m-d H:i:s',$_POST['email_last_connected']) : '';
				$sms_last_connected = (isset($_POST['sms_last_connected']) && !empty($_POST['sms_last_connected'])) ? date('Y-m-d H:i:s',$_POST['sms_last_connected']) : '';
				
				$flow_types = array();
				if(!empty($user_email)){
					
					$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
		
					if(!empty($twilioChatApi)){
					
						if($twilioChatApi[0]->type == 1 && !empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token)){
							
							$appointment_calendar_flow_id = '';
							$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
							$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','appointment_calendar_sms');
							
							$appointment_calendar_flow_id = !empty($twilio_sms_flows) ? $twilio_sms_flows[0]->id : '';
							
							$this->db->select(array('id','email','last_updated_date','msg_template_type','sms_flow_id'));
							//$this->db->group_by('email');
							$this->db->order_by('last_updated_date','desc');
							$this->db->where('conversation_type','user');
							$this->db->where('sms_flows_status','pending');
							$this->db->where('sms_flow_id !=',0);
							$this->db->where('email !=','');
							if(!empty($appointment_calendar_flow_id)){
								$this->db->where('sms_flow_id !=',$appointment_calendar_flow_id);
							}
							$this->db->where('email',$user_email);
							$twilio_sms_users_email = $this->query_model->getBySpecific('twilio_sms_users','is_msg_sent_by_phone',0);
							
							if(!empty($twilio_sms_users_email)){
								$updateUserData = array('sms_flows_status'=>'all_sent');
							
								$this->db->where('email',$user_email);
								if(!empty($appointment_calendar_flow_id)){
									$this->db->where('sms_flow_id !=',$appointment_calendar_flow_id);
								}
								$this->db->update('twilio_sms_users',$updateUserData);
								
								$flow_types['sms'] = "SMS";
								
								$is_flow_updated = 1;
							}
							
							
						}
					}	
					
					$check_active_email_api = $this->query_model->checkActiveEmailApi();
	
					$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
					
					$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
					$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
	
	
					$is_email_api_active = 0;
					if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
						$is_email_api_active = 1;
					}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
						$is_email_api_active = 1;
					}
					
					if($is_email_api_active == 1){
						
						if($is_email_api_active == 1){
							
							$sparkpost_calendar_flow = $this->query_model->getBySpecific($flow_table_name,'is_calendar_flow',1);
	
							$this->db->order_by('last_updated_date','desc');
							$this->db->select(array('id','email','last_updated_date','mail_template_type','mail_flow_id'));
							//$this->db->group_by('email');
							if(!empty($sparkpost_calendar_flow)){
								$this->db->where('mail_flow_id !=',$sparkpost_calendar_flow[0]->id);
							}
							$this->db->where('email',$user_email);
							$this->db->where('email_api',$check_active_email_api['active_api']);
							$sparkpost_user = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','is_stop_mail',0);
							
							if(!empty($sparkpost_user)){
								
								$updateUserData = array('email_flows_status'=>'all_sent','is_stop_mail'=>1);
								
								$this->db->where('email',$user_email);
								if(!empty($sparkpost_calendar_flow)){
									$this->db->where('mail_flow_id !=',$sparkpost_calendar_flow[0]->id);
								}
								$this->db->where('email_api',$check_active_email_api['active_api']);
								$this->db->update('tbl_sparkpost_mail_users',$updateUserData);
						
								
								$flow_types['email'] = "EMAIL";
								
								$is_flow_updated = 1;
							}
							
						}
					}
					

					$leadFlowData['email'] = $user_email;
					$leadFlowData['email_last_connected'] = $email_last_connected;
					$leadFlowData['sms_last_connected'] = $sms_last_connected;
					$leadFlowData['created'] = date('Y-m-d H:i:s');
					
					if(isset($flow_types) && !empty($flow_types)){
						
						$data['res'] = 1;
						
						$leadFlowData['flow_types'] = serialize($flow_types); 
						
						$this->query_model->insertData('tbl_stop_lead_flows', $leadFlowData);
						
						$this->db->order_by('id','desc');
						$data['stop_lead_flows'] = $this->query_model->getBySpecific('tbl_stop_lead_flows','email',$user_email);
						
					}
					
				}
				
			}
			
			echo $is_flow_updated; die;
			//$this->load->view('admin/ajax_stop_lead_flow_list',$data);
			
		}
		
}
	
	

public function ajax_get_stop_lead_flows_records(){
	
		$is_logged_in = $this->session->userdata('is_logged_in');
		$admin_user_id = $this->session->userdata('userid');
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data = array();
			$data['res'] = 0;
			if(isset($_POST['action']) && $_POST['action'] == "stop_lead_flows_records"){
				
				$user_email = (isset($_POST['user_email']) && !empty($_POST['user_email'])) ? $_POST['user_email'] : '';
				$flow_types = array();
				
				$data['res'] = 1;
				
				
				$this->db->order_by('id','desc');
				$data['stop_lead_flows'] = $this->query_model->getBySpecific('tbl_stop_lead_flows','email',$user_email);
				
				
				
				
				$user_email = (isset($_POST['user_email']) && !empty($_POST['user_email'])) ? $_POST['user_email'] : '';
				$flow_types = array();
				if(!empty($user_email)){
					$currentFlowData = array();
					$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
		
					if(!empty($twilioChatApi)){
					
						if($twilioChatApi[0]->type == 1 && !empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token)){
							
							$appointment_calendar_flow_id = '';
							$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
							$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','appointment_calendar_sms');
							
							$appointment_calendar_flow_id = !empty($twilio_sms_flows) ? $twilio_sms_flows[0]->id : '';
							
							$this->db->select(array('id','email','last_updated_date','msg_template_type','sms_flow_id'));
							$this->db->limit(1);
							//$this->db->group_by('email');
							$this->db->order_by('last_updated_date','desc');
							$this->db->where('conversation_type','user');
							$this->db->where('sms_flows_status','pending');
							$this->db->where('sms_flow_id !=',0);
							$this->db->where('email !=','');
							if(!empty($appointment_calendar_flow_id)){
								$this->db->where('sms_flow_id !=',$appointment_calendar_flow_id);
							}
							$this->db->where('email',$user_email);
							$twilio_sms_users_email = $this->query_model->getBySpecific('twilio_sms_users','is_msg_sent_by_phone',0);
							
							if(!empty($twilio_sms_users_email)){
								$twilio_sms_users_email[0]->data_type = "SMS";
								$currentFlowData[strtotime($twilio_sms_users_email[0]->last_updated_date)] = $twilio_sms_users_email;
							}
							
							
						}
					}	

					$check_active_email_api = $this->query_model->checkActiveEmailApi();
	
					$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
					
					$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
					$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
	
	
					$is_email_api_active = 0;
					if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
						$is_email_api_active = 1;
					}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
						$is_email_api_active = 1;
					}
			
					if($is_email_api_active == 1){
						
						if($is_email_api_active == 1){
							
							$sparkpost_calendar_flow = $this->query_model->getBySpecific($flow_table_name,'is_calendar_flow',1);
	
							$this->db->limit(1);
							$this->db->order_by('last_updated_date','desc');
							$this->db->select(array('id','email','last_updated_date','mail_template_type','mail_flow_id'));
							//$this->db->group_by('email');
							if(!empty($sparkpost_calendar_flow)){
								$this->db->where('mail_flow_id !=',$sparkpost_calendar_flow[0]->id);
							}
							$this->db->where('email',$user_email);
							$this->db->where('email_api',$check_active_email_api['active_api']);
							$sparkpost_user = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','is_stop_mail',0);
							
							if(!empty($sparkpost_user)){
								$sparkpost_user[0]->data_type = "Email";
								$email_last_connected =  date('Y-m-d H:i:s',strtotime($sparkpost_user[0]->last_updated_date. '+1 seconds'));
								
								$currentFlowData[strtotime($email_last_connected)] = $sparkpost_user;
								
							}
							
						}
					}
					
				//echo '<pre>currentFlowData'; print_r($currentFlowData); die;
				
					if(!empty($currentFlowData)){
						
						$data['currentFlowsData'] = $currentFlowData;
						
						ksort($currentFlowData);
						$data['user_current_flow'] = reset($currentFlowData);
						
					}
					
				}
				
				
			}
			
			$this->load->view('admin/ajax_stop_lead_flow_list',$data);
			
		}
		
}

}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */