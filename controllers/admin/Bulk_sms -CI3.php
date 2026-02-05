<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bulk_sms extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('pagination_model');
		$this->load->library('pagination');
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model("elastic_mail_model");
		
		$is_active_bulk_sms_api = $this->query_model->is_active_bulk_sms_api();
		
		$data['user_level']=$this->session->userdata['user_level'];
		if($is_active_bulk_sms_api == 0){
			redirect('admin/dashboard');
		}else{
			if($data['user_level'] != 1){
				$userPermissions = $this->query_model->getUserPermission($this->session->userdata('userid'));
				if(!empty($userPermissions) && strstr($userPermissions[0]->slug, 'admin/bulk-emails')){
					
				}else{
					redirect('admin/dashboard');
				}
				
			}
		}
		
		
	}
	
	public function contacts($page = 1)
	{
		$data = array();
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0){
			redirect('/admin');
		}
		
		
		
		
		$data['title'] = "Contacts";
		$data['link_type'] = "bulk-sms/contacts";
		
		
		$this->load->view('admin/bulk-sms/contacts/index', $data);
		
	}
	
	public function archived_contacts($page = 1)
	{
		$data = array();
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0){
			redirect('/admin');
		}
		
		
		$data['title'] = "Archived Contacts";
		$data['link_type'] = "bulk-sms/contacts";
		
		
		$this->load->view('admin/bulk-sms/contacts/archived_contacts', $data);
		
	}
	
	
	public function groups($page = 1)
	{
		$data = array();
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0){
			redirect('/admin');
		}
		
		
		
		
		$data['title'] = "Groups";
		$data['link_type'] = "bulk-sms/groups";
		
		
		$this->load->view('admin/bulk-sms/groups/index', $data);
		
	}
	
	public function group_detail()
	{
		$data = array();
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0 && !empty($group_unique_id)){
			redirect('/admin');
		}
		
		$data['title'] = "Group";
		$data['link_type'] = "bulk-sms/group";
		
		$group_unique_id = $this->uri->segment(4);
		$group_detail = $this->query_model->getBySpecific('bulk_sms_groups','unique_id',$group_unique_id);
		$data['group_detail'] = !empty($group_detail) ? $group_detail[0] : '';
		
		if(empty($data['group_detail'])){
			redirect('/admin/bulk-sms/contacts');
		}
		
		$this->load->view('admin/bulk-sms/groups/group_detail', $data);
		
	}
	
	public function campaign_add(){
		$data = array();
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0 && !empty($group_unique_id)){
			redirect('/admin');
		}
		
		$data['title'] = "New Campaign";
		//$data['link_type'] = "bulk-sms/campaign";
		
		$this->load->view('admin/bulk-sms/campagins/add_campaign', $data);
	}
	
	public function campaign_save(){
		
		if(!isset($_POST['submit'])){
			$_POST['submit'] = (isset($_POST['submit_btn']) && !empty($_POST['submit_btn'])) ? $_POST['submit_btn'] : 'Save & Start Campaign';
		}
		
		if(isset($_POST['submit']) && !empty($_POST['submit'])){
			//echo '<pre>POST'; print_r($_POST); die;
			date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
			
			$campaign_id = (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
			$action_type = !empty($campaign_id) ? 'edit' : 'add';
			$campaignData = array();
			$campaignData['title'] = (isset($_POST['name']) && !empty($_POST['name'])) ? $_POST['name'] : '';
			$campaignData['description'] = (isset($_POST['description']) && !empty($_POST['description'])) ? $_POST['description'] : '';
			$campaignData['stop_campaign_after_msg'] = (isset($_POST['stop_campaign_after_msg']) && !empty($_POST['stop_campaign_after_msg'])) ? $_POST['stop_campaign_after_msg'] : 0;
			$campaignData['campaign_status'] = 'pending';
			
			$campaign_detail = $this->query_model->getBySpecific('bulk_sms_campaigns','id',$campaign_id);
				
			if(!empty($campaign_id) && !empty($campaign_detail)){
				
				$campaignData['is_start_campaign'] = (strtolower($_POST['submit']) == "save & start campaign") ? 1 : 0;
				$campaignData['updated'] = date('Y-m-d H:i:s');
				$this->query_model->updateData('bulk_sms_campaigns','id',$campaign_id, $campaignData);
				
				$unique_id = $campaign_detail[0]->unique_id;
			}else{
				$campaignData['created'] = date('Y-m-d H:i:s');
				$campaignData['updated'] = date('Y-m-d H:i:s');
				$unique_id =  $this->generateGroupUniqueId();
				$campaignData['unique_id'] =  $unique_id;
				$this->query_model->insertData('bulk_sms_campaigns', $campaignData);
				$campaign_id = $this->db->insert_id();
			}
			
			$scheduler_data =  (isset($_POST['scheduler_data']) && !empty($_POST['scheduler_data'])) ? $_POST['scheduler_data'] : '';
			
			$this->saveAndUpdateSchedulers($scheduler_data,$campaign_id);
			
			$submit_request =  (isset($_POST['submit']) && !empty($_POST['submit'])) ? $_POST['submit'] : '';
			
			if($action_type == "edit" && strtolower($submit_request) ==  "save & start campaign"){
				
				$last_scheduler_id = $this->custom_functions_model->get_campaign_last_scheduler($campaign_id);
				$first_scheduler_id = $this->custom_functions_model->get_campaign_first_scheduler($campaign_id);
				//echo '<pre>first_scheduler_id'; print_r($first_scheduler_id); die;
				$lstSchedulerData = array();
				$lstSchedulerData['last_scheduler_id'] = $last_scheduler_id;
				$lstSchedulerData['first_scheduler_id'] = $first_scheduler_id;
				$this->query_model->updateData('bulk_sms_campaigns','id',$campaign_id, $lstSchedulerData);
				
				$this->custom_functions_model->sendCampaignMessages($campaign_id);
				
				redirect('/admin/bulk-sms/campaign/view/'.$unique_id);
				
			}
			
			//die('passs');
			redirect('/admin/bulk-sms/campaign/edit/'.$unique_id);
		}
	}
	
	public function campaign_edit(){
		
		
		
		//echo $this->uri->segment(5); die;
		$data = array();
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0 && !empty($group_unique_id) ){
			redirect('/admin');
		}
		
		$campaign_unique_id = $this->uri->segment(5);
		
		if($campaign_unique_id != ""){
			$data['title'] = "Edit Campaign";
			
			$campaign = $this->query_model->getBySpecific('bulk_sms_campaigns','unique_id',$campaign_unique_id);
			
			if(!empty($campaign)){
				//echo '<pre>campaign'; print_r($campaign);
				$data['campaign'] = $campaign[0];
				
				$data['campaign_schedulers'] =  $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','campaign_id',$campaign[0]->id);
				//echo '<pre>'; print_r($data['campaign']); die;
				//$data['total_connected_records'] = $this->getCampaignTotalConnectedRecords($campaign[0]->id);
				
				$this->load->view('admin/bulk-sms/campagins/edit_campaign', $data);
			}else{
				redirect('/admin/bulk-sms/contacts');
			}
		}else{
			redirect('/admin/bulk-sms/contacts');
		}
	}
	
	public function campaign_view(){
		//echo $this->uri->segment(5); die;
		$data = array();
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0 && !empty($group_unique_id) ){
			redirect('/admin');
		}
		
		$campaign_unique_id = $this->uri->segment(5);
		
		if($campaign_unique_id != ""){
			$data['title'] = "view Campaign";
			
			$campaign = $this->query_model->getBySpecific('bulk_sms_campaigns','unique_id',$campaign_unique_id);
			
			if(!empty($campaign)){
				//echo '<pre>campaign'; print_r($campaign);
				$data['campaign'] = $campaign[0];
				
				$data['campaign_schedulers'] =  $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','campaign_id',$campaign[0]->id);
				
				$data['schedular_runned'] = $this->custom_functions_model->getfirstAndLastScheduler($campaign[0]->id);
				//echo '<pre>schedular_data'; print_r($schedular_data); die;
				
				$this->load->view('admin/bulk-sms/campagins/view_campaign', $data);
			}else{
				redirect('/admin/bulk-sms/contacts');
			}
		}else{
			redirect('/admin/bulk-sms/contacts');
		}
	}
	
	public function getCampaignTotalConnectedRecords($campaign_id){
		
		$result = array();
		
		$this->db->select('id');
		$this->db->where('type','contact');
		$total_contacts = $this->query_model->getBySpecific('bulk_sms_campaign_contacts','campaign_id',$campaign_id);
		$total_contacts = !empty($total_contacts) ? count($total_contacts) : 0;
		
		$this->db->select('group_id');
		$this->db->where('type','group');
		$total_groups_records = $this->query_model->getBySpecific('bulk_sms_campaign_contacts','campaign_id',$campaign_id);
		$total_groups = !empty($total_groups_records) ? count($total_groups_records) : 0;
		
		$total_records = $total_contacts + $total_groups;
		
		$group_ids = !empty($total_groups_records) ? array_column($total_groups_records,'group_id') : '';
		$groups = array();
		if(!empty($group_ids)){
			$groups = $this->db->from('bulk_sms_groups')
                   ->where_in('id', $group_ids)
                   ->select(array('id','name'))
                   ->get()
                   ->result();

		}
		
		$result['total_records'] = $total_records;
		$result['total_contacts'] = $total_contacts;
		$result['total_groups'] = $total_groups;
		$result['connected_groups'] = $groups;
		
		return $result;
		
	}
	
	public function saveAndUpdateSchedulers($scheduler_data = "", $campaign_id = ""){
		
		if(!empty($scheduler_data) && !empty($campaign_id)){
			foreach($scheduler_data as $scheduler){
				
				$is_new_scheduler =  (isset($scheduler['is_new_scheduler']) && !empty($scheduler['is_new_scheduler'])) ? $scheduler['is_new_scheduler'] : 0;
				$scheduler_id =  (isset($scheduler['scheduler_id']) && !empty($scheduler['scheduler_id'])) ? $scheduler['scheduler_id'] : '';
				
				$updateSchedulerData = array();
				$updateSchedulerData['title'] =  (isset($scheduler['title']) && !empty($scheduler['title'])) ? $scheduler['title'] : '';
				$updateSchedulerData['message'] =  (isset($scheduler['message']) && !empty($scheduler['message'])) ? $scheduler['message'] : '';
				$updateSchedulerData['type'] =  (isset($scheduler['type']) && !empty($scheduler['type'])) ? $scheduler['type'] : '';
				$scheduler_date =  (isset($scheduler['scheduler_date']) && !empty($scheduler['scheduler_date'])) ? $scheduler['scheduler_date'] : date('Y-m-d');
				//$scheduler_time =  (isset($scheduler['scheduler_time']) && !empty($scheduler['scheduler_time'])) ? $scheduler['scheduler_time'] : date('H:i');
				$scheduler_time_hour =  (isset($scheduler['scheduler_time_hour']) && !empty($scheduler['scheduler_time_hour'])) ? $scheduler['scheduler_time_hour'] : date('H');
				
				$scheduler_time_minute =  (isset($scheduler['scheduler_time_minute']) && !empty($scheduler['scheduler_time_minute'])) ? $scheduler['scheduler_time_minute'] : date('i');
				$updateSchedulerData['scheduler_datetime'] = date('Y-m-d H:i',strtotime($scheduler_date.' '.$scheduler_time_hour.':'.$scheduler_time_minute));
				
				
				if($is_new_scheduler == 0 && !empty($scheduler_id)){
					
					$this->query_model->updateData('bulk_sms_campaign_schedulers','id',$scheduler_id, $updateSchedulerData);
				}else{
					$updateSchedulerData['campaign_id'] = $campaign_id;
					$updateSchedulerData['created'] = date('Y-m-d H:i:s');
					$this->query_model->insertData('bulk_sms_campaign_schedulers', $updateSchedulerData);
				}
				
			}
		}
	}
	
	public function ajax_request(){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');

		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
			//echo '<pre>POST'; print_r($_POST); die;
			if($action == "contact_add"){
				
				$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : '';
				$record_id = (isset($_POST['record_id']) && !empty($_POST['record_id'])) ? $_POST['record_id'] : '';
				
				$records = array();
				$records['detail'] = array();
				$records['action_type'] = $request_type;
				$records['record_id'] = $record_id;
				$records['messages'] = array();
				
				if($request_type == "edit" && !empty($record_id)){
					
					$this->db->where("id", $record_id);
					$detail = $this->query_model->getbyTable('bulk_sms_contacts');
					if(!empty($detail)){
						$records['detail'] = $detail[0];
						
						$this->db->order_by('created_at','asc');
						$this->db->select(array('contact_id','message','contact_type','group_id','campaign_id','created_at','sender_by'));
						$records['messages'] = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$record_id);
						
					}
				}
				
				
				$this->load->view("admin/bulk-sms/contacts/ajax_form", $records);
				
			}elseif($action == "save_contact"){
				parse_str($_POST['formData'], $searcharray);
				
				$action_type = isset($searcharray['action_type']) ? $searcharray['action_type'] : '';
				$record_id = isset($searcharray['record_id']) ? $searcharray['record_id'] : '';
				
				$updateData  =array();
				$updateData['first_name'] =  isset($searcharray['first_name']) ? $searcharray['first_name'] : '';
				$updateData['last_name'] =  isset($searcharray['last_name']) ? $searcharray['last_name'] : '';
				$updateData['email'] =  isset($searcharray['email']) ? $searcharray['email'] : '';
				$updateData['phone'] =  isset($searcharray['phone']) ? $searcharray['phone'] : '';
				
				
				$result = array();
				if($action_type == "edit" && !empty($record_id)){
					//$updateData['created'] = date('Y-m-d H:i:s');
					$updateData['updated'] = date('Y-m-d H:i:s');
					$this->query_model->updateData('bulk_sms_contacts','id',$record_id, $updateData);
					$insert_id = $record_id;
					$result['form_action'] = 'edit';
				}else{
					$updateData['created'] = date('Y-m-d H:i:s');
					$updateData['updated'] = date('Y-m-d H:i:s');
					$this->query_model->insertData('bulk_sms_contacts', $updateData);
					$insert_id = $this->db->insert_id();
					$result['form_action'] = 'add';
				}
				
				$this->db->where("contact_id", $insert_id);
				$this->db->delete("bulk_sms_group_contacts");
				
				if(isset($searcharray['group_ids']) && !empty($searcharray['group_ids'])){
					foreach($searcharray['group_ids'] as $group_id){
						
						$insertGroupContact = array();
						$insertGroupContact['contact_id'] = $insert_id;
						$insertGroupContact['group_id'] = $group_id;
						$insertGroupContact['created'] = date('Y-m-d H:i:s');
						$this->query_model->insertData('bulk_sms_group_contacts', $insertGroupContact);
					}
				}
				
				$this->db->where("type", 'contact');
				$this->db->where("contact_id", $insert_id);
				$this->db->delete("bulk_sms_campaign_contacts");
				
				if(isset($searcharray['campaign_ids']) && !empty($searcharray['campaign_ids'])){
					foreach($searcharray['campaign_ids'] as $campaign_id){
						
						$insertGroupContact = array();
						$insertGroupContact['contact_id'] = $insert_id;
						$insertGroupContact['campaign_id'] = $campaign_id;
						$insertGroupContact['type'] = 'contact';
						$insertGroupContact['created'] = date('Y-m-d H:i:s');
						$insertGroupContact['updated'] = date('Y-m-d H:i:s');
						$this->query_model->insertData('bulk_sms_campaign_contacts', $insertGroupContact);
					}
				}
				
				
				$result['res'] = 1;
				$result['id'] = $insert_id;
				
				echo json_encode($result); 	
			}elseif($action == "check_contact_phone_number"){
				$result['res'] = 0;
				$phone_number = (isset($_POST['phone_number']) && !empty($_POST['phone_number'])) ? $_POST['phone_number'] : '';
				
				$this->db->limit(1);
				$record_exits = $this->query_model->getBySpecific('bulk_sms_contacts','phone',$phone_number);
				if(!empty($record_exits)){
					$result['res'] = 1;
				}
				
				echo json_encode($result); 
				
			}/*elseif($action == "get_all_contacts"){
				
				$result['res'] = 0;
				$published = (isset($_POST['published']) && !empty($_POST['published'])) ? $_POST['published'] : 0;
				
				$this->db->order_by('id','desc');
				$this->db->where('published',$published);
				$contacts = $this->query_model->getByTable('bulk_sms_contacts');
				if(!empty($contacts)){
					$result['res'] = 1;
					$result['contacts'] = $contacts;
				}
				
				$result['res'] = 1;
				$contacts = array();
				for($i = 1; $i <= 100; $i++){
					$contacts[$i]['id'] = $i;
					$contacts[$i]['first_name'] = $i.' dojo';
					$contacts[$i]['last_name'] = $i.' developer';
					$contacts[$i]['email'] = 'dojo'.$i.'@gmail.com';
					$contacts[$i]['phone'] = '6666666666';
					$contacts[$i]['created'] = date('Y-m-d H:i:s');
				}
				$result['contacts'] = $contacts;
				echo json_encode($result); 	
				
			}*/
			elseif($action == "get_all_contacts") {
				
				$result = array();
				
				// Ensure that draw is passed in the request, it's important for DataTables synchronization
				$published = (isset($_POST['published']) && !empty($_POST['published'])) ? $_POST['published'] : 0;
				$group_id = (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : '';
				$campaign_id = (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
				$record_type = (isset($_POST['record_type']) && !empty($_POST['record_type'])) ? $_POST['record_type'] : '';
				$record_type_cls = ($record_type == "add_to_group") ? 'contact_add_to_group_checkbox' : $record_type;
				
				$search_fields = array('first_name','last_name','email','phone');
				$where_conditions = array('published'=>$published);
				$response = $this->getDatatableRecords('bulk_sms_contacts',$_POST,$search_fields,$where_conditions);
				
				// Prepare data in the expected format
				$contact_records = array();
				$i = $response['start'] + 1;
				if(isset($response['contacts'])){
					foreach ($response['contacts'] as $contact) {
						$contact_id = $contact->id;
						
						$total_connected_groups = $this->db->from('bulk_sms_group_contacts')->where('contact_id', $contact_id)->count_all_results();
						$total_connected_campaigns = $this->db->from('bulk_sms_campaign_contacts')->where('type','contact')->where('contact_id', $contact_id)->count_all_results();
						
						$checkbox = '<input type="checkbox" class="checkbox_list '.$record_type_cls.'" name="contact_ids['.$contact_id.']" value="'.$contact_id.'">';
						
						$action_buttons = '<a href="javascript:void(0)" class="contact_btn action_btn"  action_type="edit" record_id="'.$contact_id.'" role="button" data-toggle="modal" data-target="#addContactPopup"><i class="fas fa-edit"></i> Edit</a>&nbsp; <a href="javascript:void(0)" class="delete_contact_btn"  action_type="delete" record_id="'.$contact_id.'" ><i class="fas fa-remove"></i> Delete</a>';
						
						if(!empty($group_id)){
							
							$this->db->select('id');
							$this->db->where('group_id',$group_id);
							$contact_group_record = $this->query_model->getBySpecific('bulk_sms_group_contacts','contact_id',$contact_id);
							
							if(!empty($contact_group_record)){
								$checkbox = "";
								$action_buttons = '<a href="javascript:void(0)" class="single_contact_remove_from_group" group_id="'.$group_id.'" record_id="'.$contact_id.'" >Remove From Group</a>';
							}else{
								$action_buttons = "";
							}
						}
						
						
						if(!empty($campaign_id)){
							
							$this->db->select('id');
							$this->db->where('campaign_id',$campaign_id);
							$this->db->where('type','contact');
							$contact_campaign_record = $this->query_model->getBySpecific('bulk_sms_campaign_contacts','contact_id',$contact_id);
							
							if(!empty($contact_campaign_record)){
								$checkbox = "";
								$action_buttons = '<a href="javascript:void(0)" class="single_contact_remove_from_campaign" campaign_id="'.$campaign_id.'" record_id="'.$contact_id.'" >Remove From Campaign</a>';
							}else{
								$action_buttons = "";
							}
						}
						
						
						$this->db->limit(1);
						$this->db->order_by('id','asc');
						$this->db->select('created_at');
						$first_contact_msg_sent = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$contact_id);
						
						$first_conneted_date = !empty($first_contact_msg_sent) ? $first_contact_msg_sent[0]->created_at : '';
						$last_in = (!empty($first_contact_msg_sent) && $this->getTimeAgoToDate($first_conneted_date) > 0)  ?  $this->getTimeAgoToDate($first_conneted_date) : '-';
						
						$this->db->limit(1);
						$this->db->order_by('id','desc');
						$last_contact_msg_sent = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$contact_id);
						$last_conneted_date = !empty($last_contact_msg_sent) ? $last_contact_msg_sent[0]->created_at : '';
						
						$last_out = (!empty($last_contact_msg_sent) && $this->getTimeAgoToDate($last_conneted_date) > 0)  ?  $this->getTimeAgoToDate($last_conneted_date) : '-';
						
						
						$contact_records[] = array(
							'checkbox' => $checkbox,
							'id' => $i,
							'name' => '<a href="javascript:void(0)" class="contact_btn contact_name"  action_type="edit" record_id="'.$contact_id.'" role="button" data-toggle="modal" data-target="#addContactPopup">'.$contact->first_name.' '.$contact->last_name.'</a>',
							'email' => $contact->email,
							'phone' => $contact->phone,
							'total_connected_groups' => $total_connected_groups,
							'total_connected_campaigns' => $total_connected_campaigns,
							'last_in' => $last_in,
							'last_out' => $last_out,
							'created' => date('M d, Y h:i A', strtotime($contact->created)),
							'action' => $action_buttons
						);
						
						$i++;
					}
				}
					
				
				$result = array(
					'draw' => $response['draw'],
					'recordsTotal' => $response['total_contacts'],
					'recordsFiltered' => $response['total_contacts'], // If you have a filter, use a different count for this
					'data' => $contact_records
				);
				
				echo json_encode($result);
			
			}elseif($action == "archive_contacts"){
				
				$result['res'] = 0;
				
				parse_str($_POST['formData'], $searcharray);
				
				$contact_ids =  (isset($searcharray['contact_ids']) && !empty($searcharray['contact_ids'])) ? $searcharray['contact_ids'] : '';
				
				$published = (isset($_POST['published']) && !empty($_POST['published'])) ? $_POST['published'] : 0;
				if(!empty($contact_ids)){
					$updateData = array('published'=>$published);
					foreach($contact_ids as $contact_id){
						$this->query_model->updateData('bulk_sms_contacts','id',$contact_id, $updateData);
					}
					$result['res'] = 1;
				}
				echo json_encode($result);
				
			}elseif($action == "upload_contacts"){
				
				$result['res'] = 0;
				$contact_groups = (isset($_POST['contact_groups']) && !empty($_POST['contact_groups'])) ? $_POST['contact_groups'] : '';
				
				$contact_file = (isset($_FILES['upload_file']) && !empty($_FILES['upload_file'])) ? $_FILES['upload_file'] : '';
				$this->importContacts($contact_file,$contact_groups);
				$result['res'] = 1;
				echo json_encode($result);
				
			}elseif($action == "upload_contacts_show_form"){
				$records = array();
				$this->load->view("admin/bulk-sms/contacts/ajax_upload_contacts_form", $records);
				
			}elseif($action == "group_add_form"){
				
				$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : '';
				$record_id = (isset($_POST['record_id']) && !empty($_POST['record_id'])) ? $_POST['record_id'] : '';
				
				$records = array();
				$records['detail'] = array();
				$records['action_type'] = $request_type;
				$records['record_id'] = $record_id;
				
				if($request_type == "edit" && !empty($record_id)){
					
					$this->db->where("id", $record_id);
					$detail = $this->query_model->getbyTable('bulk_sms_groups');
					if(!empty($detail)){
						$records['detail'] = $detail[0];
					}
				}
				
				
				$this->load->view("admin/bulk-sms/groups/ajax_form", $records);
				
			}elseif($action == "save_group"){
				
				parse_str($_POST['formData'], $searcharray);
				
				$action_type = isset($searcharray['action_type']) ? $searcharray['action_type'] : '';
				$record_id = isset($searcharray['record_id']) ? $searcharray['record_id'] : '';
				
				$updateData  =array();
				$updateData['name'] =  isset($searcharray['name']) ? $searcharray['name'] : '';
				
				
				$updateData['created'] = date('Y-m-d H:i:s');
				$updateData['updated'] = date('Y-m-d H:i:s');
				
				$result = array();
				if($action_type == "edit" && !empty($record_id)){
					if(!empty($updateData['name'])){
						$this->db->where('id !=',$record_id);
						$exit_group = $this->query_model->getBySpecific('bulk_sms_groups','name',$updateData['name']);
						
						if(!empty($exit_group)){
							$result['res'] = 2;
							$result['error_msg'] = 'Group Name has already been taken';
						}else{
							$this->query_model->updateData('bulk_sms_groups','id',$record_id, $updateData);
							$insert_id = $record_id;
							$result['form_action'] = 'edit';
							$result['group_title'] = $updateData['name'];
							$result['res'] = 1;
							$result['id'] = $insert_id;
						}
					}
					
				}else{
					if(!empty($updateData['name'])){
						$exit_group = $this->query_model->getBySpecific('bulk_sms_groups','name',$updateData['name']);
						
						if(!empty($exit_group)){
							$result['res'] = 2;
							$result['error_msg'] = 'Group Name has already been taken';
						}else{
							$updateData['unique_id'] =  $this->generateGroupUniqueId();
							$this->query_model->insertData('bulk_sms_groups', $updateData);
							$insert_id = $this->db->insert_id();
							$result['form_action'] = 'add';
							$result['group_title'] = $updateData['name'];
							$result['res'] = 1;
							$result['id'] = $insert_id;
						}
					}
					
					
				}
				
				
				
				echo json_encode($result); 	
				
			}elseif($action == "get_groups_lists"){
				
				$records = array();
				$this->db->select(array('id','name','unique_id'));
				$records['groups'] = $this->query_model->getByTable('bulk_sms_groups');
				
				$this->load->view("admin/bulk-sms/groups/ajax_group_lists_top", $records);
				
			}elseif($action == "get_sidebar_groups_lists"){
				
				$records = array();
				$this->db->select(array('id','name','unique_id'));
				$records['groups'] = $this->query_model->getByTable('bulk_sms_groups');
				
				$this->load->view("admin/bulk-sms/groups/ajax_sidebar_groups_lists", $records);
				
			}elseif($action == "delete_group"){
				
				$result['res'] = 0;
				
				$group_id = (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : '';
				
				if(!empty($group_id)){
					
					$this->db->where("id", $group_id);
					$this->db->delete("bulk_sms_groups");
					
					$result['res'] = 1;
				}
				
				echo json_encode($result);
				
			}elseif($action == "contact_added_from_single_group"){
				
				$result['res'] = 0;
				
				parse_str($_POST['formData'], $searcharray);
				
				$contact_ids =  (isset($searcharray['contact_ids']) && !empty($searcharray['contact_ids'])) ? $searcharray['contact_ids'] : '';
				$group_id =  (isset($searcharray['group_id']) && !empty($searcharray['group_id'])) ? $searcharray['group_id'] : '';
				
				if(!empty($contact_ids) && !empty($group_id)){
					foreach($contact_ids as $contact_id){
						
						$this->db->where('group_id',$group_id);
						$record_exists = $this->query_model->getBySpecific('bulk_sms_group_contacts','contact_id',$contact_id);
						if(empty($record_exists)){
							$insertData = array();
							$insertData['group_id'] = $group_id;
							$insertData['contact_id'] = $contact_id;
							$insertData['created'] = date('Y-m-d H:i:s');
							$this->query_model->insertData('bulk_sms_group_contacts', $insertData);
						}
					}
					
				}
				
				$result['res'] = 1;
				
				echo json_encode($result);
				
			}elseif($action == "get_all_group_contacts") {
				
				$result = array();
				
				$group_id = (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : '';
				
				$this->db->select('contact_id');
				$this->db->where('group_id', $group_id);
				$query = $this->db->get('bulk_sms_group_contacts');
				$contact_ids = $query->result_array();
				$contact_ids = array_column($contact_ids, 'contact_id');
				
				
				// Ensure that draw is passed in the request, it's important for DataTables synchronization
				$published = (isset($_POST['published']) && !empty($_POST['published'])) ? $_POST['published'] : 0;
				$record_type = (isset($_POST['record_type']) && !empty($_POST['record_type'])) ? $_POST['record_type'] : '';
				$record_type_cls = ($record_type == "add_to_group") ? 'contact_add_to_group_checkbox' : '';
				$search_fields = array('first_name','last_name','email','phone');
				$where_conditions = array('published'=>$published);
				
				$where_in_conditions = array();
				$is_empty_record = "empty_record";
				if(!empty($contact_ids)){
					$where_in_conditions = array('id'=>$contact_ids);
					$is_empty_record = "";
				}
				$response = $this->getDatatableRecords('bulk_sms_contacts',$_POST,$search_fields,$where_conditions,$where_in_conditions,$is_empty_record);
				
				// Prepare data in the expected format
				$contact_records = array();
				$i = $response['start'] + 1;
				if(isset($response['contacts'])){
					foreach ($response['contacts'] as $contact) {
						$contact_id = $contact->id;
						$contact_records[] = array(
							'checkbox' => '<input type="checkbox" class="checkbox_list '.$record_type_cls.'" name="contact_ids['.$contact_id.']" value="'.$contact_id.'">',
							'id' => $i,
							'name' => '<a href="javascript:void(0)" class="contact_btn contact_name"  action_type="edit" record_id="'.$contact_id.'" role="button" data-toggle="modal" data-target="#addContactPopup">'.$contact->first_name.' '.$contact->last_name.'</a>',
							'email' => $contact->email,
							'phone' => $contact->phone,
							'created' => date('M d, Y h:i A', strtotime($contact->created)),
							'action' => '<a href="javascript:void(0)" class="contact_btn action_btn"  action_type="edit" record_id="'.$contact_id.'" role="button" data-toggle="modal" data-target="#addContactPopup"><i class="fas fa-edit"></i> Edit</a>'
						);
						
						$i++;
					}
				}
					
				
				$result = array(
					'draw' => $response['draw'],
					'recordsTotal' => $response['total_contacts'],
					'recordsFiltered' => $response['total_contacts'], // If you have a filter, use a different count for this
					'data' => $contact_records
				);
				
				echo json_encode($result);
			
			}elseif($action == "multi_contacts_remove_from_group"){
				
				$result['res'] = 0;
				
				parse_str($_POST['formData'], $searcharray);
				$group_id =  (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : '';
				$contact_ids =  (isset($searcharray['contact_ids']) && !empty($searcharray['contact_ids'])) ? $searcharray['contact_ids'] : '';
				
				if(!empty($contact_ids)){
					
					foreach($contact_ids as $contact_id){
						
						$this->db->where("group_id", $group_id);
						$this->db->where("contact_id", $contact_id);
						$this->db->delete("bulk_sms_group_contacts");
					}
					$result['res'] = 1;
				}
				echo json_encode($result);
				
			}elseif($action == "single_contact_remove_from_group"){
				
				$result['res'] = 0;
				
				
				$group_id =  (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : '';
				$contact_id =  (isset($_POST['contact_id']) && !empty($_POST['contact_id'])) ? $_POST['contact_id'] : '';
				
				if(!empty($contact_id) && !empty($group_id)){
					
					$this->db->where("group_id", $group_id);
					$this->db->where("contact_id", $contact_id);
					$this->db->delete("bulk_sms_group_contacts");
					
					$result['res'] = 1;
				}
				echo json_encode($result);
				
			}elseif($action == "get_sidebar_campaigns_lists"){
				
				$records = array();
				$this->db->select(array('id','title','unique_id','is_start_campaign','stop_campaign_after_msg'));
				$this->db->where('campaign_folder_id',0);
				$records['campaigns'] = $this->query_model->getByTable('bulk_sms_campaigns');
				
				$this->load->view("admin/bulk-sms/campagins/ajax_sidebar_campaigns_lists", $records);
				
			}elseif($action == "delete_single_scheduler"){
				
				$result['res'] = 0;
				$scheduler_id =  (isset($_POST['scheduler_id']) && !empty($_POST['scheduler_id'])) ? $_POST['scheduler_id'] : '';
				$campaign_id =  (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
				
				if(!empty($scheduler_id) && !empty($scheduler_id)){
					
					$this->db->where("id", $scheduler_id);
					$this->db->where("campaign_id", $campaign_id);
					$this->db->delete("bulk_sms_campaign_schedulers");
					
					$result['res'] = 1;
				}
				echo json_encode($result);
				
			}elseif($action == "get_all_groups") {
				
				$result = array();
				
				// Ensure that draw is passed in the request, it's important for DataTables synchronization
				$published = (isset($_POST['published']) && !empty($_POST['published'])) ? $_POST['published'] : 0;
				$campaign_id = (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
				$record_type = (isset($_POST['record_type']) && !empty($_POST['record_type'])) ? $_POST['record_type'] : '';
				$record_type_cls = ($record_type == "add_to_group") ? 'contact_add_to_group_checkbox' : $record_type;
				
				$search_fields = array('name');
				//$where_conditions = array('published'=>$published);
				$where_conditions = array();
				$response = $this->getDatatableRecords('bulk_sms_groups',$_POST,$search_fields,$where_conditions);
				
				// Prepare data in the expected format
				$contact_records = array();
				$i = $response['start'] + 1;
				if(isset($response['contacts'])){
					foreach ($response['contacts'] as $group) {
						$group_id = $group->id;
						
						$checkbox = '<input type="checkbox" class="checkbox_list '.$record_type_cls.'" name="group_ids['.$group_id.']" value="'.$group_id.'">';
						
						$action_buttons = '<a href="javascript:void(0)" class="contact_btn action_btn"  action_type="edit" record_id="'.$group_id.'" role="button" data-toggle="modal" data-target="#addContactPopup"><i class="fas fa-edit"></i> Edit</a>';
						
						if(!empty($campaign_id)){
							
							$this->db->select('id');
							$this->db->where('campaign_id',$campaign_id);
							$this->db->where('type','group');
							$contact_campaign_record = $this->query_model->getBySpecific('bulk_sms_campaign_contacts','group_id',$group_id);
							
							if(!empty($contact_campaign_record)){
								$checkbox = "";
								$action_buttons = '<a href="javascript:void(0)" class="single_group_remove_from_campaign" campaign_id="'.$campaign_id.'" record_id="'.$group_id.'" >Remove From Campaign</a>';
							}else{
								$action_buttons = "";
							}
						}
						
						$total_group_contacts = $this->db->from('bulk_sms_group_contacts')
                           ->where('group_id', $group->id)
                           ->count_all_results();
						   
						$contact_records[] = array(
							'checkbox' => $checkbox,
							'id' => $i,
							'name' => '<a href="javascript:void(0)" class="contact_btn contact_name"  action_type="edit" record_id="'.$group_id.'" role="button" data-toggle="modal" data-target="#addContactPopup">'.$group->name.'</a>',
							'created' => date('M d, Y h:i A', strtotime($group->created)),
							'contact_counts' => $total_group_contacts,
							'action' => $action_buttons
						);
						
						$i++;
					}
				}
					
				
				$result = array(
					'draw' => $response['draw'],
					'recordsTotal' => $response['total_contacts'],
					'recordsFiltered' => $response['total_contacts'], // If you have a filter, use a different count for this
					'data' => $contact_records
				);
				
				echo json_encode($result);
				
			}elseif($action == "contact_added_to_campaign"){
				
				$result['res'] = 0;
				
				parse_str($_POST['formData'], $searcharray);
				
				$contact_ids =  (isset($searcharray['contact_ids']) && !empty($searcharray['contact_ids'])) ? $searcharray['contact_ids'] : '';
				$campaign_id =  (isset($searcharray['campaign_id']) && !empty($searcharray['campaign_id'])) ? $searcharray['campaign_id'] : '';
				
				if(!empty($contact_ids) && !empty($campaign_id)){
					foreach($contact_ids as $contact_id){
						
						$this->db->where('type','contact');
						$this->db->where('contact_id',$contact_id);
						$record_exists = $this->query_model->getBySpecific('bulk_sms_campaign_contacts','campaign_id',$campaign_id);
						if(empty($record_exists)){
							$insertData = array();
							$insertData['campaign_id'] = $campaign_id;
							$insertData['type'] = 'contact';
							$insertData['contact_id'] = $contact_id;
							$insertData['created'] = date('Y-m-d H:i:s');
							$insertData['updated'] = date('Y-m-d H:i:s');
							$this->query_model->insertData('bulk_sms_campaign_contacts', $insertData);
						}
					}
					
				}
				
				$result['res'] = 1;
				
				echo json_encode($result);
				
			}elseif($action == "single_contact_remove_from_campaign"){
				
				$result['res'] = 0;
				
				
				$campaign_id =  (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
				$contact_id =  (isset($_POST['contact_id']) && !empty($_POST['contact_id'])) ? $_POST['contact_id'] : '';
				
				if(!empty($contact_id) && !empty($campaign_id)){
					
					$this->db->where("campaign_id", $campaign_id);
					$this->db->where("type", 'contact');
					$this->db->where("contact_id", $contact_id);
					$this->db->delete("bulk_sms_campaign_contacts");
					
					$result['res'] = 1;
				}
				echo json_encode($result);
				
			}elseif($action == "group_added_to_campaign"){
				
				$result['res'] = 0;
				
				parse_str($_POST['formData'], $searcharray);
				
				$group_ids =  (isset($searcharray['group_ids']) && !empty($searcharray['group_ids'])) ? $searcharray['group_ids'] : '';
				$campaign_id =  (isset($searcharray['campaign_id']) && !empty($searcharray['campaign_id'])) ? $searcharray['campaign_id'] : '';
				
				if(!empty($group_ids) && !empty($campaign_id)){
					foreach($group_ids as $group_id){
						
						$this->db->where('type','group');
						$this->db->where('group_id',$group_id);
						$record_exists = $this->query_model->getBySpecific('bulk_sms_campaign_contacts','campaign_id',$campaign_id);
						if(empty($record_exists)){
							$insertData = array();
							$insertData['campaign_id'] = $campaign_id;
							$insertData['type'] = 'group';
							$insertData['group_id'] = $group_id;
							$insertData['created'] = date('Y-m-d H:i:s');
							$insertData['updated'] = date('Y-m-d H:i:s');
							$this->query_model->insertData('bulk_sms_campaign_contacts', $insertData);
						}
					}
					
				}
				
				$result['res'] = 1;
				
				echo json_encode($result);
				
			}elseif($action == "single_group_remove_from_campaign"){
				
				$result['res'] = 0;
				
				
				$campaign_id =  (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
				$group_id =  (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : '';
				
				if(!empty($group_id) && !empty($campaign_id)){
					
					$this->db->where("campaign_id", $campaign_id);
					$this->db->where("type", 'group');
					$this->db->where("group_id", $group_id);
					$this->db->delete("bulk_sms_campaign_contacts");
					
					$result['res'] = 1;
				}
				echo json_encode($result);
				
			}elseif($action == "get_campaign_total_records"){
				
				$campaign_id =  (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
				$records['total_connected_records'] = $this->getCampaignTotalConnectedRecords($campaign_id);
				
				$this->load->view("admin/bulk-sms/campagins/ajax_campaign_total_connected_records", $records);
				
			}elseif($action == "get_campaign_total_contacts"){
				
				$campaign_id =  (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
				$result['total_connected_records'] = $this->getCampaignTotalConnectedRecords($campaign_id);
				$result['res'] = 1;
				
				echo json_encode($result);
				
			}elseif($action == "get_sidebar_campaigns_folders"){
				
				$records = array();
				$this->db->select(array('id','title','unique_id'));
				$records['campaign_folders'] = $this->query_model->getByTable('bulk_sms_campaign_folders');
				
				$this->load->view("admin/bulk-sms/campaign_folders/ajax_sidebar_campaigns_folders_list", $records);
				
			}elseif($action == "compaign_folder_add_form"){
				
				$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : '';
				$record_id = (isset($_POST['record_id']) && !empty($_POST['record_id'])) ? $_POST['record_id'] : '';
				
				$records = array();
				$records['detail'] = array();
				$records['action_type'] = $request_type;
				$records['record_id'] = $record_id;
				
				if($request_type == "edit" && !empty($record_id)){
					
					$this->db->where("id", $record_id);
					$detail = $this->query_model->getbyTable('bulk_sms_campaign_folders');
					if(!empty($detail)){
						$records['detail'] = $detail[0];
					}
				}
				
				$this->db->select(array('id','title','unique_id','campaign_folder_id'));
				$records['campaigns'] = $this->query_model->getByTable('bulk_sms_campaigns');
				
				$this->db->select(array('id','title'));
				$campaign_folders = $this->query_model->getByTable('bulk_sms_campaigns');
				$campaignFoldersArr = array();
				if(!empty($campaign_folders)){
					foreach($campaign_folders as $campaign_folder){
						$campaignFoldersArr[$campaign_folder->id] = $campaign_folder->title;
					}
				}
				$records['campaignFolders'] = $campaignFoldersArr;
				
				$this->load->view("admin/bulk-sms/campaign_folders/ajax_form", $records);
				
			}elseif($action == "save_campaign_folder"){
				
				parse_str($_POST['formData'], $searcharray);
				
				$action_type = isset($searcharray['action_type']) ? $searcharray['action_type'] : '';
				$record_id = isset($searcharray['record_id']) ? $searcharray['record_id'] : '';
				
				$updateData  =array();
				$updateData['title'] =  isset($searcharray['title']) ? $searcharray['title'] : '';
				
				
				$updateData['created'] = date('Y-m-d H:i:s');
				$updateData['updated'] = date('Y-m-d H:i:s');
				
				$result = array();
				if($action_type == "edit" && !empty($record_id)){
					if(!empty($updateData['title'])){
						$this->db->where('id !=',$record_id);
						$exit_group = $this->query_model->getBySpecific('bulk_sms_campaign_folders','title',$updateData['title']);
						
						if(!empty($exit_group)){
							$result['res'] = 2;
							$result['error_msg'] = 'Folder Name has already been taken';
						}else{
							$this->query_model->updateData('bulk_sms_campaign_folders','id',$record_id, $updateData);
							$insert_id = $record_id;
							$result['form_action'] = 'edit';
							$result['group_title'] = $updateData['title'];
							$result['res'] = 1;
							$result['id'] = $insert_id;
						}
					}
					
				}else{
					if(!empty($updateData['title'])){
						$exit_group = $this->query_model->getBySpecific('bulk_sms_campaign_folders','title',$updateData['title']);
						
						if(!empty($exit_group)){
							$result['res'] = 2;
							$result['error_msg'] = 'Folder Name has already been taken';
						}else{
							$updateData['unique_id'] =  $this->generateGroupUniqueId();
							$this->query_model->insertData('bulk_sms_campaign_folders', $updateData);
							$insert_id = $this->db->insert_id();
							$result['form_action'] = 'add';
							$result['group_title'] = $updateData['title'];
							$result['res'] = 1;
							$result['id'] = $insert_id;
						}
					}
					
					
				}
				
				$campaign_ids = isset($searcharray['campaign_ids']) ? $searcharray['campaign_ids'] : '';
				
				$campaignUpdate = array();
				$campaignUpdate['campaign_folder_id'] = 0;
				$this->query_model->updateData('bulk_sms_campaigns','campaign_folder_id',$insert_id, $campaignUpdate);
				
				if(!empty($campaign_ids)){
					foreach($campaign_ids as $campaign_id){
						$campaignUpdate = array();
						$campaignUpdate['campaign_folder_id'] = $insert_id;
						$this->query_model->updateData('bulk_sms_campaigns','id',$campaign_id, $campaignUpdate);
					}
				}
				
				echo json_encode($result);
				
			}elseif($action == "send_message_contacts"){
				
				$records['res'] = 0;
				
				parse_str($_POST['formData'], $searcharray);
				
				$contact_ids =  (isset($searcharray['contact_ids']) && !empty($searcharray['contact_ids'])) ? $searcharray['contact_ids'] : '';
				$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : 'contacts';
				$group_id = (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : '';
				
				$records['res'] = 1;
				$records['contact_ids'] = !empty($contact_ids) ? json_encode($contact_ids) : '';
				$records['request_type'] = !empty($request_type) ? $request_type : '';
				
				$heading = "";
				$total_records = !empty($contact_ids) ? count($contact_ids) : 0;
				if($request_type == "contacts"){
					
					$heading = $total_records." ".$request_type.' selected';
					
				}elseif($request_type == "group"){
					
					$heading = "1 ".$request_type.' selected';
				}
				$records['heading'] = $heading;
				$records['group_id'] = $group_id;
				
				
				$this->load->view("admin/bulk-sms/contacts/ajax_send_message_form", $records);
				//echo json_encode($result);
				
			}elseif($action == "send_message"){
				
				parse_str($_POST['formData'], $searcharray);
				
				$contact_ids =  (isset($searcharray['contact_ids']) && !empty($searcharray['contact_ids'])) ? $searcharray['contact_ids'] : '';
				
				$request_type = (isset($searcharray['contact_type']) && !empty($searcharray['contact_type'])) ? $searcharray['contact_type'] : 'contacts';
				$group_id = (isset($searcharray['group_id']) && !empty($searcharray['group_id'])) ? $searcharray['group_id'] : 0;
				$message = (isset($searcharray['message']) && !empty($searcharray['message'])) ? $searcharray['message'] : '';
				$form_request_type = (isset($searcharray['form_request_type']) && !empty($searcharray['form_request_type'])) ? $searcharray['form_request_type'] : '';
				
				
				$contact_id_records =  (isset($_POST['contact_id_records']) && !empty($_POST['contact_id_records'])) ? $_POST['contact_id_records'] : '';
				$contact_message =  (isset($_POST['contact_message']) && !empty($_POST['contact_message'])) ? $_POST['contact_message'] : '';
				$is_send_msg = 0;
				if((empty($contact_ids) || empty($contact_ids[0]))  && !empty($contact_id_records)){
					$decoded = json_decode($contact_id_records, true);

					// If decode failed, try removing slashes
					if ($decoded === null) {
						$decoded = json_decode(stripslashes($contact_id_records), true);
					}

					// Re-encode clean json
					$contact_ids = json_encode($decoded);
					$is_send_msg = 1;
					
					if(!empty($contact_message)){
						$message = $contact_message;
					}
					
				}
				
				
				
				
				if($request_type == "group" && !empty($group_id)){
					$this->db->select('contact_id');
					$group_contacts = $this->query_model->getBySpecific('bulk_sms_group_contacts','group_id',$group_id);
					$group_contact_ids = array_column($group_contacts, 'contact_id');
					
					if(!empty($group_contact_ids)){
						$this->db->select('id');
						$this->db->where('published',1);
						$this->db->where_in('id',$group_contact_ids);
						$contacts = $this->query_model->getByTable('bulk_sms_contacts');
						$contact_ids = array_column($contacts, 'id');
						$contact_ids = !empty($contact_ids) ? json_encode($contact_ids) : '';
					}
					
				}
				
				if($form_request_type == "edit_contact" && !empty($contact_ids) && $is_send_msg == 0){  
					$contact_ids = json_encode($contact_ids);
				}
				
				$campaign_id = 0;
				$requestData = array(
									'contact_ids' => $contact_ids,
									'request_type' => $request_type,
									'message' => $message,
									'group_id' => $group_id,
									'campaign_id' => $campaign_id,
									);
				
				//echo '<pre>requestData'; print_r($requestData); die;
				$this->custom_functions_model->send_twilio_contact_sms($requestData);
				
				$result['res'] = 1;
				echo json_encode($result);
				//echo '<pre>POST'; print_r($searcharray); die;
			}elseif($action == "get_single_contact_messages"){
				
				$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : '';
				$record_id = (isset($_POST['record_id']) && !empty($_POST['record_id'])) ? $_POST['record_id'] : '';
				
				$records = array();
				$records['detail'] = array();
				$records['action_type'] = $request_type;
				$records['record_id'] = $record_id;
				$records['messages'] = array();
				
				if($request_type == "edit" && !empty($record_id)){
					
					$this->db->where("id", $record_id);
					$detail = $this->query_model->getbyTable('bulk_sms_contacts');
					if(!empty($detail)){
						$records['user_detail'] = $detail[0];
						
						$this->db->order_by('created_at','asc');
						$this->db->select(array('contact_id','message','contact_type','group_id','campaign_id','created_at','sender_by','msg_status','response_text','scheduler_id'));
						$records['messages'] = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$record_id);
						
					}
				}
				
				
				$this->load->view('admin/bulk-sms/contacts/view_contact_messages', $records);
				
			}elseif($action == "archive_single_contact"){
				
				$result['res'] = 0;
				
				
				$request_type = (isset($_POST['request_type']) && !empty($_POST['request_type'])) ? $_POST['request_type'] : '';
				$record_id = (isset($_POST['record_id']) && !empty($_POST['record_id'])) ? $_POST['record_id'] : '';
				
				if($request_type == "delete" && !empty($record_id)){
					$result['res'] = 1;
					$published = 0;
					$updateData = array('published'=>$published);
					$this->query_model->updateData('bulk_sms_contacts','id',$record_id, $updateData);
				}
				
				
				echo json_encode($result);
				
			}elseif($action == "get_schedular_messages_report") {
				
				$result = array();
				
				// Ensure that draw is passed in the request, it's important for DataTables synchronization
				//$published = (isset($_POST['published']) && !empty($_POST['published'])) ? $_POST['published'] : 0;
				$scheduler_id = (isset($_POST['scheduler_id']) && !empty($_POST['scheduler_id'])) ? $_POST['scheduler_id'] : '';
				$campaign_id = (isset($_POST['campaign_id']) && !empty($_POST['campaign_id'])) ? $_POST['campaign_id'] : '';
				$record_type = (isset($_POST['record_type']) && !empty($_POST['record_type'])) ? $_POST['record_type'] : '';
				$record_type_cls = ($record_type == "add_to_group") ? 'contact_add_to_group_checkbox' : $record_type;
				
				//$search_fields = array('first_name','last_name','email','phone');
				//$where_conditions = array('published'=>$published);
				//$where_conditions = array('published'=>$published);
				$response = $this->getDatatableRecordsMessages($_POST, $campaign_id, $scheduler_id);
				//echo '<pre>response'; print_r($response); die;
				// Prepare data in the expected format
				$contact_records = array();
				$i = $response['start'] + 1;
				if(isset($response['contacts'])){
					foreach ($response['contacts'] as $contact) {
						$contact_id = $contact->id;
						
						$total_connected_groups = $this->db->from('bulk_sms_group_contacts')->where('contact_id', $contact_id)->count_all_results();
						$total_connected_campaigns = $this->db->from('bulk_sms_campaign_contacts')->where('type','contact')->where('contact_id', $contact_id)->count_all_results();
						
						$checkbox = '<input type="checkbox" class="checkbox_list '.$record_type_cls.'" name="contact_ids['.$contact_id.']" value="'.$contact_id.'">';
						
						/*$action_buttons = '<a href="javascript:void(0)" class="contact_btn action_btn"  action_type="edit" record_id="'.$contact_id.'" role="button" data-toggle="modal" data-target="#addContactPopup"><i class="fas fa-edit"></i> Edit</a>&nbsp; <a href="javascript:void(0)" class="delete_contact_btn"  action_type="delete" record_id="'.$contact_id.'" ><i class="fas fa-remove"></i> Delete</a>';
						
						
						
						$this->db->limit(1);
						$this->db->order_by('id','asc');
						$this->db->select('created_at');
						$first_contact_msg_sent = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$contact_id);
						
						$first_conneted_date = !empty($first_contact_msg_sent) ? $first_contact_msg_sent[0]->created_at : '';
						$last_in = (!empty($first_contact_msg_sent) && $this->getTimeAgoToDate($first_conneted_date) > 0)  ?  $this->getTimeAgoToDate($first_conneted_date) : '-';
						
						$this->db->limit(1);
						$this->db->order_by('id','desc');
						$last_contact_msg_sent = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$contact_id);
						$last_conneted_date = !empty($last_contact_msg_sent) ? $last_contact_msg_sent[0]->created_at : '';
						
						$last_out = (!empty($last_contact_msg_sent) && $this->getTimeAgoToDate($last_conneted_date) > 0)  ?  $this->getTimeAgoToDate($last_conneted_date) : '-';*/
						
						
						$contact_records[] = array(
							'id' => $i,
							'name' => '<a href="javascript:void(0)" class="contact_btn contact_name"  action_type="edit" record_id="'.$contact_id.'" role="button" data-toggle="modal" data-target="#addContactPopup">'.$contact->first_name.' '.$contact->last_name.'</a>',
							'email' => $contact->email,
							'phone' => $contact->phone,
							'msg_status' => ucfirst($contact->msg_status),
							'response_text' => $contact->response_text,
							//'total_connected_groups' => $total_connected_groups,
							//'total_connected_campaigns' => $total_connected_campaigns,
							//'last_in' => $last_in,
							//'last_out' => $last_out,
							'created' => date('M d, Y h:i A', strtotime($contact->created)),
							//'action' => $action_buttons
						);
						
						$i++;
					}
				}
					
				
				$result = array(
					'draw' => $response['draw'],
					'recordsTotal' => $response['total_contacts'],
					'recordsFiltered' => $response['total_contacts'], // If you have a filter, use a different count for this
					'data' => $contact_records
				);
				
				echo json_encode($result);
			
			}
		}
	}
	
public function importContacts($contact_file,$contact_groups = ""){
	
	$_FILES['importCsv'] = $contact_file;
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	if(isset($_FILES['importCsv']['name']) && !empty($_FILES['importCsv']['name'])){
		
		$_FILES['importCsv']['name'] = time().$_FILES['importCsv']['name'];
		
		$ext = pathinfo($_FILES['importCsv']['name'], PATHINFO_EXTENSION);
		
		$allowedExt = array('csv','xls','xlsx');
		if(in_array($ext, $allowedExt)){
			
			if(is_uploaded_file($_FILES['importCsv']['tmp_name'])) {
				$sourcePath = $_FILES['importCsv']['tmp_name'];
				
				$targetPath = "upload/importCsv/".$_FILES['importCsv']['name'];
				
				if(move_uploaded_file($sourcePath,$targetPath)) {
					$csv_file = "upload/importCsv/".$_FILES['importCsv']['name'];
					
					$fileDataArr = array();
					if($ext == "csv"){
						$n = 0;
						if (($handle = fopen($csv_file, "r")) !== FALSE) {
							while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
								
								if(isset($row[1]) && !empty($row[1]) && (strtolower($row[1])) != "phone"){
									
									$fileDataArr[$n]['first_name'] = (isset($row[0]) && !empty($row[0])) ? $row[0] : '';
									//$fileDataArr[$n]['last_name'] = (isset($row[1]) && !empty($row[1])) ? $row[1] : '';
									$fileDataArr[$n]['phone'] = (isset($row[1]) && !empty($row[1])) ? $row[1] : '';
									//$fileDataArr[$n]['email'] = (isset($row[2]) && !empty($row[2])) ? $row[2] : '';
									
									
								}
							
							$n++;
							}
						}
						
					}elseif($ext == "xls" || $ext == "xlsx"){
						include('./vendor/PHPExcel.php');

						$objPHPExcel	=   new PHPExcel();
						
						$inputFileName = $csv_file;

						//  Read your Excel workbook
						try {
							$inputFileType = PHPExcel_IOFactory::identify($inputFileName);
							$objReader = PHPExcel_IOFactory::createReader($inputFileType);
							$objPHPExcel = $objReader->load($inputFileName);
						} catch(Exception $e) {
							die('Error loading file "'.pathinfo($inputFileName,PATHINFO_BASENAME).'": '.$e->getMessage());
						}

						//  Get worksheet dimensions
						$sheet = $objPHPExcel->getSheet(0); 
						$highestRow = $sheet->getHighestRow(); 
						$highestColumn = 'E'; //$sheet->getHighestColumn();
						
						$fileDataArr = array();
						//  Loop through each row of the worksheet in turn
						for ($row = 1; $row <= $highestRow; $row++){ 
						
							//  Read a row of data into an array
							$rowData = $sheet->rangeToArray('A' . $row . ':' . $highestColumn . $row,
															NULL,
															TRUE,
															FALSE);
															
							$rowData = (isset($rowData[0]) && !empty($rowData[0])) ? $rowData[0] : array();
							
							//  Insert row data array into your database of choice here
							if(!empty($rowData) && isset($rowData[1]) && $rowData[1] != "Phone"){
								
								$fileDataArr[$row]['first_name'] = (isset($rowData[0]) && !empty($rowData[0])) ? $rowData[0] : '';
								//$fileDataArr[$row]['last_name'] = (isset($rowData[1]) && !empty($rowData[1])) ? $rowData[1] : '';
								$fileDataArr[$row]['phone'] = (isset($rowData[1]) && !empty($rowData[1])) ? $rowData[1] : '';
								//$fileDataArr[$row]['email'] = (isset($rowData[3]) && !empty($rowData[3])) ? $rowData[3] : '';
							}
							
							
						}

					
					}
			
				
					if(!empty($fileDataArr)){
						$a = 1;
						foreach($fileDataArr as $file_data){
							
							$user_full_name = (isset($file_data['first_name']) && !empty($file_data['first_name'])) ? trim($file_data['first_name']) : '';

							$first_name = '';
							$last_name = '';

							if (!empty($user_full_name)) {
								$name_parts = explode(' ', $user_full_name);
								$first_name = $name_parts[0];
								
								if (count($name_parts) > 1) {
									// Remove first element and join the rest as last name
									$last_name = implode(' ', array_slice($name_parts, 1));
								}
							}

							
							$importDataArr = array();
							$importDataArr['first_name'] = $first_name;
							
							$importDataArr['last_name'] = $last_name;
							$importDataArr['phone'] = (isset($file_data['phone']) && !empty($file_data['phone'])) ? $file_data['phone'] : '';
							//$importDataArr['email'] = (isset($file_data['email']) && !empty($file_data['email'])) ? $file_data['email'] : '';
							$importDataArr['is_imported'] = 1;
							
							$importDataArr['created'] = date('Y-m-d H:i:s',time() + $a);
							$importDataArr['updated'] = date('Y-m-d H:i:s',time() + $a);
							
							
							//$this->db->where('is_imported',1);
							$this->db->select('id');
							$existRecord = $this->query_model->getbySpecific('bulk_sms_contacts','phone',$importDataArr['phone']);
							
							if(empty($existRecord)){
								$this->query_model->insertData('bulk_sms_contacts', $importDataArr);
								
								$contact_id = $this->db->insert_id();
								if(!empty($contact_groups)){
									foreach($contact_groups as $group_id){
										$importGroup = array();
										$importGroup['group_id'] = $group_id;
										$importGroup['contact_id'] = $contact_id;
										$importGroup['created'] = date('Y-m-d H:i:s');
										
										$this->query_model->insertData('bulk_sms_group_contacts', $importGroup);
										
									}
								}
								
							}
							
							$a++;
						}
					}
				
				}
			}
		}
		
			
	}
	
	
}
	
public function getDatatableRecords($table_name , $postData,$search_fields = "",$where_conditions = "",$where_in_conditions = "",$is_empty_record = ""){
	
	$result = array();
	
	$draw = isset($postData['draw']) ? $postData['draw'] : 1;
	$start = (isset($postData['start']) && !empty($postData['start'])) ? $postData['start'] : 0;
	$length = (isset($postData['length']) && !empty($postData['length'])) ? $postData['length'] : 10;
	$search_keyword = (isset($postData['search']['value']) && !empty($postData['search']['value'])) ? trim($postData['search']['value']) : '';
	
	$order_field = (isset($postData['columns'][$postData['order'][0]['column']]['name']) && !empty($postData['columns'][$postData['order'][0]['column']]['name'])) ? $postData['columns'][$postData['order'][0]['column']]['name'] : '';
	$order_value = (isset($postData['order'][0]['dir']) && !empty($postData['order'][0]['dir'])) ? $postData['order'][0]['dir'] : '';
	
	if(empty($order_field)){
		$order_field = "id";
		$order_value = "desc";
	}
	
	
	// Query to count total records
	
	if(!empty($search_fields) && !empty($search_keyword)){
		$this->db->group_start(); // Starts the group of LIKE conditions
		foreach ($search_fields as $field) {
			$this->db->or_like($field, $search_keyword);
		}
		$this->db->group_end(); // Ends the group of LIKE conditions
	}
	if(!empty($where_conditions)){
		foreach($where_conditions as $field_name => $field_value){
			$this->db->where($field_name, $field_value);
		}
	}
	if(!empty($where_in_conditions)){
		foreach($where_in_conditions as $field_name => $field_value){
			$this->db->where_in($field_name, $field_value);
		}
	}
	if(!empty($is_empty_record) && $is_empty_record == "empty_record"){
		$this->db->where('id', 0);
	}
	$total_contacts = $this->query_model->getByTable($table_name);
	$total_contacts = count($total_contacts);

	// Query to get filtered and paginated contacts
	$this->db->limit($length, $start); 
	if(!empty($search_fields) && !empty($search_keyword)){
		$this->db->group_start(); // Starts the group of LIKE conditions
		foreach ($search_fields as $field) {
			$this->db->or_like($field, $search_keyword);
		}
		$this->db->group_end(); // Ends the group of LIKE conditions
	}
	if(!empty($where_conditions)){
		foreach($where_conditions as $field_name => $field_value){
			$this->db->where($field_name, $field_value);
		}
	}
	if(!empty($where_in_conditions)){
		foreach($where_in_conditions as $field_name => $field_value){
			$this->db->where_in($field_name, $field_value);
		}
	}
	if(!empty($is_empty_record) && $is_empty_record == "empty_record"){
		$this->db->where('id', 0);
	}
	$this->db->order_by($order_field, $order_value);
	$contacts = $this->query_model->getByTable($table_name);
	
	$result['draw'] = $draw;
	$result['start'] = $start;
	$result['total_contacts'] = $total_contacts;
	$result['contacts'] = $contacts;
	
	return $result;
	
}

public function exportAllContacts(){
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	$export_file_type = (isset($_POST['export_file_type']) && !empty($_POST['export_file_type'])) ? $_POST['export_file_type'] : '';
	$export_type = (isset($_POST['export_type']) && !empty($_POST['export_type'])) ? $_POST['export_type'] : '';
	
	if(!empty($action) && !empty($export_file_type)){
		
		$published = ($export_type == "archive_contacts") ? 0 : 1;
		
		$this->db->order_by('created','desc');
		$this->db->select(array('first_name','last_name','phone','email','created'));
		$contacts = $this->query_model->getBySpecific('bulk_sms_contacts','published',$published);
		
		$file_name = ($export_type == "archive_contacts") ?  "archived-contacts-".date('m-d-Y') :  "contacts-".date('m-d-Y') ;
		
		if($export_file_type == "csv"){
			
			header("Content-type: text/csv");
			header("Content-Disposition: attachment; filename=$file_name.csv");
			header("Pragma: no-cache");
			header("Expires: 0");
			
			$file = fopen('php://output', 'w');
			
			fputcsv($file, array('Name', 'Phone', 'Created'));
			
			if(!empty($contacts)){
				foreach($contacts as $contact){
					
					$contactData = array();
					$contactData['first_name'] = $contact->first_name.' '.$contact->last_name;
					//$contactData['last_name'] = $contact->last_name;
					$contactData['phone'] = $contact->phone;
					//$contactData['email'] = $contact->email;
					$contactData['created'] = date('M d, Y h:i A', strtotime($contact->created));
					
					fputcsv($file, $contactData);	
				}
				
			}
			
			fclose($file);
			exit();	
			
		}elseif($export_file_type == "xls" || $export_file_type == "xlsx") {
			
			include('./vendor/PHPExcel.php');
			$objPHPExcel	=   new PHPExcel();
			
			$heading_fields = array('Name','Phone','Created');
			$field_keys = range('A', 'Z');
			
			
					
				$objPHPExcel->setActiveSheetIndex(0); 
				
				$payment_status_excel_key = '';
				
				foreach($heading_fields as $key => $field){
					
					$excel_key = (isset($field_keys[$key]) && !empty($field_keys[$key])) ? $field_keys[$key] : '';
					
					
					$objPHPExcel->getActiveSheet()->SetCellValue($excel_key.'1', $field);
					
					$objPHPExcel->getActiveSheet()->getStyle($excel_key.'1')->getFont()->setBold(true); // give bold style to cell
					
				}
				
			
				//echo '<pre>field_keys'; print_r($field_keys); die;
				if(!empty($contacts)){
					$rowCount   =   2;
					foreach($contacts as $key => $contact){
						$contactArr = array();
						$contactArr['name'] = $contact->first_name.' '.$contact->last_name;
						$contactArr['phone'] = $contact->phone;
						$contactArr['created'] = date('M d, Y h:i A', strtotime($contact->created));
						$n = 0;
						foreach($contactArr as $k => $val){
							$excel_key = (isset($field_keys[$n]) && !empty($field_keys[$n])) ? $field_keys[$n] : '';
							$objPHPExcel->getActiveSheet()->SetCellValue($excel_key.$rowCount, $val);
							
							$n++;
						}
						$rowCount++;
					}
					
				}
			
			
			header('Content-Type: application/vnd.ms-excel'); //mime type
			header('Content-Disposition: attachment;filename="'.$file_name.'.'.$export_file_type.'"'); //tell browser what's the file name
			header('Cache-Control: max-age=0'); //no cache

			//for write make a library object
			$objWriter  =   new PHPExcel_Writer_Excel2007($objPHPExcel);
			ob_end_clean();
			//Or you can also use this library object for write
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007'); 
			$objWriter->save('php://output');
		}
	}
	
}



public function exportAllGroupContacts(){
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	$export_file_type = (isset($_POST['export_file_type']) && !empty($_POST['export_file_type'])) ? $_POST['export_file_type'] : '';
	$group_id = (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : '';
	
	if(!empty($action) && !empty($export_file_type)){
		
		$this->db->select(array('id','name'));
		$group_detail = $this->query_model->getBySpecific('bulk_sms_groups','id',$group_id);
		$group_name = !empty($group_detail) ? $group_detail[0]->name : '';
		
		$this->db->select('contact_id');
		$this->db->where('group_id', $group_id);
		$query = $this->db->get('bulk_sms_group_contacts');
		$contact_ids = $query->result_array();
		$contact_ids = array_column($contact_ids, 'contact_id');
		
		if(!empty($contact_ids)){
			$this->db->order_by('created','desc');
			$this->db->where_in('id', $contact_ids);
			$this->db->select(array('first_name','last_name','phone','email','created'));
			$contacts = $this->query_model->getBySpecific('bulk_sms_contacts','published',1);
		}
		
		$file_name = $group_name."-group-contacts-".date('m-d-Y');
		
		if($export_file_type == "csv"){
			
			header("Content-type: text/csv");
			header("Content-Disposition: attachment; filename=$file_name.csv");
			header("Pragma: no-cache");
			header("Expires: 0");
			
			$file = fopen('php://output', 'w');
			
			fputcsv($file, array('Name', 'Phone', 'Created'));
			
			if(!empty($contacts)){
				foreach($contacts as $contact){
					
					$contactData = array();
					$contactData['first_name'] = $contact->first_name.' '.$contact->last_name;
					//$contactData['last_name'] = $contact->last_name;
					$contactData['phone'] = $contact->phone;
					//$contactData['email'] = $contact->email;
					$contactData['created'] = date('M d, Y h:i A', strtotime($contact->created));
					
					fputcsv($file, $contactData);	
				}
				
			}
			
			fclose($file);
			exit();	
			
		}elseif($export_file_type == "xls" || $export_file_type == "xlsx") {
			
			include('./vendor/PHPExcel.php');
			$objPHPExcel	=   new PHPExcel();
			
			$heading_fields = array('Name','Phone','Created');
			$field_keys = range('A', 'Z');
			
			
					
				$objPHPExcel->setActiveSheetIndex(0); 
				
				$payment_status_excel_key = '';
				
				foreach($heading_fields as $key => $field){
					
					$excel_key = (isset($field_keys[$key]) && !empty($field_keys[$key])) ? $field_keys[$key] : '';
					
					
					$objPHPExcel->getActiveSheet()->SetCellValue($excel_key.'1', $field);
					
					$objPHPExcel->getActiveSheet()->getStyle($excel_key.'1')->getFont()->setBold(true); // give bold style to cell
					
				}
				
			
				//echo '<pre>field_keys'; print_r($field_keys); die;
				if(!empty($contacts)){
					$rowCount   =   2;
					foreach($contacts as $key => $contact){
						$contactArr = array();
						$contactArr['name'] = $contact->first_name.' '.$contact->last_name;
						$contactArr['phone'] = $contact->phone;
						$contactArr['created'] = date('M d, Y h:i A', strtotime($contact->created));
						
						$n = 0;
						foreach($contactArr as $k => $val){
							$excel_key = (isset($field_keys[$n]) && !empty($field_keys[$n])) ? $field_keys[$n] : '';
							$objPHPExcel->getActiveSheet()->SetCellValue($excel_key.$rowCount, $val);
							
							$n++;
						}
						$rowCount++;
					}
					
				}
			
			
			header('Content-Type: application/vnd.ms-excel'); //mime type
			header('Content-Disposition: attachment;filename="'.$file_name.'.'.$export_file_type.'"'); //tell browser what's the file name
			header('Cache-Control: max-age=0'); //no cache

			//for write make a library object
			$objWriter  =   new PHPExcel_Writer_Excel2007($objPHPExcel);
			ob_end_clean();
			//Or you can also use this library object for write
			$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007'); 
			$objWriter->save('php://output');
		}
	}
	
}


public function generateGroupUniqueId() {
    $randomString = bin2hex(random_bytes(10)); // Generate a random string
    $uuid = uniqid($randomString . '-', true);  // Prefix with random string

    // Format the UUID to match the pattern `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxxs`
    return substr($uuid, 0, 8) . '-' . substr($uuid, 8, 4) . '-' . substr($uuid, 12, 4) . '-' . substr($uuid, 16, 4) . '-' . substr($uuid, 20, 12) . 's';
}


public function send_programble_twilio_sms(){
	$contact_ids = array(10020,10019);
	$contact_ids = json_encode($contact_ids);
	$this->custom_functions_model->send_twilio_contact_sms($contact_ids,'hello');
	
}


public function getTimeAgoToDate($date){
	
	$createdDate = new DateTime($date);
	$currentDate = new DateTime();
	
	$interval = $currentDate->diff($createdDate);
	
	$days_ago = ($interval->days > 0) ? $interval->days . "days ago" : '';
	
	return  $days_ago;
}


public function duplicate_campaign(){
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		$result = array();
		$result['res'] = 0;
		
		parse_str($_POST['formData'], $searcharray);
		$_POST = $searcharray;
		//echo '<pre>POST'; print_r($_POST); die;
		if(isset($_POST['action']) && $_POST['action'] == "duplicate_record"){
			$item_id = (isset($_POST['item_id']) && !empty($_POST['item_id'])) ? $_POST['item_id'] : '';
			if(!empty($item_id)){
				$details = $this->query_model->getbySpecific('bulk_sms_campaigns','id', $item_id);
				
				if(!empty($details)){
					$campaignArr  = array();
					$unique_id =  $this->generateGroupUniqueId();
							
					unset($details[0]->id);
					
					$campaign_title = (isset($_POST['campaign_title']) && !empty($_POST['campaign_title'])) ? $_POST['campaign_title'] : '';
					$campaign_title = !empty($campaign_title) ? $campaign_title : $details[0]->title;
					$campaignArr['title'] = trim($campaign_title);
					
					foreach($details[0] as $key => $detail){
						if($key == "title"){
							if($detail == $campaign_title){
								$campaignArr[$key] = $campaign_title .' Copy';
							}
						}elseif($key == "unique_id"){
							$campaignArr[$key] = $unique_id;
						}elseif($key == "is_start_campaign"){
							$campaignArr[$key] = 0;
						}elseif($key == "last_scheduler_id"){
							$campaignArr[$key] = 0;
						}elseif($key == "campaign_status"){
							$campaignArr[$key] = 'pending';
						}elseif($key == "created"){
							$campaignArr[$key] = date('Y-m-d H:i:s');
						}elseif($key == "updated"){
							$campaignArr[$key] = date('Y-m-d H:i:s');
						}else{
							$campaignArr[$key] = $detail;
						}
						
					}
					
					//echo '<pre>campaignArr'; print_r($campaignArr); die;
					
					$this->query_model->insertData('bulk_sms_campaigns', $campaignArr);
					$duplicate_campaign_id = $this->db->insert_id();
					
					
					// saving  code other tables
					$tables = array('bulk_sms_campaign_contacts','bulk_sms_campaign_schedulers');
					foreach($tables as $table_name){
						
						$records = $this->query_model->getbySpecific($table_name,'campaign_id', $item_id);
						
						if(!empty($records)){
							foreach($records as $record){
								
								$dataArr = array();
									
								foreach($record as $key => $val){
									if($key == "id"){
										unset($key);
									}elseif($key == "campaign_id"){
										$dataArr[$key] = $duplicate_campaign_id;
									}elseif($key == "is_scheduler_runned"){
										$dataArr[$key] = 0;
									}elseif($key == "created"){
										$dataArr[$key] = date('Y-m-d H:i:s');
									}elseif($key == "updated"){
										$dataArr[$key] = date('Y-m-d H:i:s');
									}else{
										$dataArr[$key] = $val;
									}
								}
								
								$this->query_model->insertData($table_name, $dataArr);
							}
							
						}
					}
					
					$result['res'] = 1;
					$result['unique_id'] = $unique_id;
				}
			}
			
			echo json_encode($result); die;
		}
}

public function delete_campaign(){
	
		parse_str($_POST['formData'], $searcharray);
		
		
		$id = isset($searcharray['delete-item-id']) ? $searcharray['delete-item-id'] : 0;
		$table_name = isset($searcharray['table_name']) ? $searcharray['table_name'] : '';
		$category_id = isset($searcharray['category_id']) ? $searcharray['category_id'] : '';
		
		$field_name = 'id';
		
		if(!empty($id) && !empty($table_name)){
			$this->db->where($field_name, $id);
			if($this->db->delete($table_name))
			{
				
				$tables = array('bulk_sms_campaign_contacts','bulk_sms_campaign_schedulers');
				foreach($tables as $table){
					
					$this->query_model->deletebySpecific($table,'campaign_id', $id);
				}
				echo 1;
			}
			else
			{
				echo 0;
			}
		}
		exit();
}

public function campaign_report(){
	
	$campaign_unique_id = $this->uri->segment(5);
	$data = array();
	$data['scheduler_report'] = array();
	if(!empty($campaign_unique_id)){
		
		$campaign_detail =  $this->query_model->getBySpecific('bulk_sms_campaigns','unique_id',$campaign_unique_id);
		
		if(!empty($campaign_detail)){
			$data['campaign'] = $campaign_detail;
			$campaign_id = $campaign_detail[0]->id;
			
			/*$this->db->order_by('id','asc');
			$this->db->select(array('id','message','scheduler_id'));
			$this->db->group_by('scheduler_id');
			$this->db->where('scheduler_id !=',0);
			$this->db->where('contact_type','campaign');
			$campaign_schedulers = $this->query_model->getBySpecific('bulk_sms_sent_messages','campaign_id',$campaign_id);
			echo '<pre>campaign_schedulers'; print_r($campaign_schedulers); die;*/
			
			$campaign_schedulers = $this->custom_functions_model->get_campaign_schedular_for_report($campaign_id);
			
			if(!empty($campaign_schedulers)){
				foreach($campaign_schedulers as $scheduler){
						
						$data['scheduler_report'][$scheduler->id]['scheduler'] = $scheduler;
						//$data['scheduler_report'][$scheduler->id]['message'] = $scheduler->message;
						
						$this->db->where('msg_status','success');
						$this->db->where('scheduler_id',$scheduler->id);
						$this->db->where('campaign_id', $campaign_id);
						$data['scheduler_report'][$scheduler->id]['successed_messages'] =   $this->db->count_all_results('bulk_sms_sent_messages'); 
						
						
						//$this->db->where('msg_status','success');
						$this->db->where('scheduler_id',$scheduler->id);
						$this->db->where('campaign_id', $campaign_id);
						$data['scheduler_report'][$scheduler->id]['total_contacts'] =   $this->db->count_all_results('bulk_sms_sent_messages'); 
					
				}
			}
			
			$data['campaign_unique_id'] = $campaign_unique_id;
			//echo '<pre>data'; print_r($data); die;
			$this->load->view('admin/bulk-sms/campagins/report', $data);
		}
		
	}
	
	
	
}


public function campaign_activities(){
	
	$this->db->select(array('id','unique_id','title','campaign_status'));
	$this->db->order_by('updated','desc');
	$campaigns = $this->query_model->getBySpecific('bulk_sms_campaigns','is_start_campaign',1);
	$activityArr = array();
	if(!empty($campaigns)){
		foreach($campaigns as $campaign){
			$activityArr[$campaign->id]['campaign'] = $campaign;
			$activityArr[$campaign->id]['connected_records'] = $this->getCampaignTotalConnectedRecords($campaign->id);
			
			$this->db->limit(1);
			$this->db->select(array('id','created_at'));
			$this->db->order_by('created_at','asc');
			$this->db->where('contact_type','campaign');
			$first_sent_msg = $this->query_model->getBySpecific('bulk_sms_sent_messages','campaign_id',$campaign->id);
			
			$this->db->limit(1);
			$this->db->select(array('id','created_at'));
			$this->db->order_by('created_at','desc');
			$this->db->where('contact_type','campaign');
			$last_sent_msg = $this->query_model->getBySpecific('bulk_sms_sent_messages','campaign_id',$campaign->id);
			
			$activityArr[$campaign->id]['first_sent_msg'] = !empty($first_sent_msg) ? $first_sent_msg[0]->created_at : '';
			$activityArr[$campaign->id]['last_sent_msg'] = !empty($last_sent_msg) ? $last_sent_msg[0]->created_at : '';
			
			
			$activityArr[$campaign->id]['total_successed_msgs'] = $this->db->from('bulk_sms_sent_messages')
                           ->where('contact_type','campaign')
                           ->where('campaign_id', $campaign->id)
                           ->where('msg_status', 'success')
                           ->count_all_results();
						   
			$activityArr[$campaign->id]['total_failed_msgs'] = $this->db->from('bulk_sms_sent_messages')
                           ->where('contact_type','campaign')
                           ->where('campaign_id', $campaign->id)
                           ->where('msg_status', 'failed')
                           ->count_all_results();
		}
	}
	//echo '<pre>activityArr'; print_r($activityArr); die;
	$data['campaign_activites'] = $activityArr;
	$this->load->view('admin/bulk-sms/campagins/activites', $data);
	
}


public function sms_messenger(){
	
	$data['contacts'] = $this->db->query("SELECT sm.id, sm.contact_id, sm.created_at, c.first_name, c.last_name, c.phone, COUNT(CASE WHEN sm.is_read_msg = 0 THEN 1 END) AS unread_msgs  FROM bulk_sms_sent_messages sm LEFT JOIN bulk_sms_contacts c ON sm.contact_id = c.id group by sm.contact_id ORDER BY `sm`.`created_at` DESC ")->result();
	
	$this->load->view('admin/bulk-sms/contacts/bulk_sms_chats',$data);
	
}

public function get_bulk_sms_user_msgs(){
	
		
		$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if(isset($_POST['action']) && $_POST['action'] == "get_user_msgs" ){
				
				$user_id = (isset($_POST['user_id']) && !empty($_POST['user_id'])) ? $_POST['user_id'] : '';
				$user_number = (isset($_POST['user_number']) && !empty($_POST['user_number'])) ? $_POST['user_number'] : '';
				
				if(!empty($user_id)){
					
					$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
					$is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
					
					if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){
						//$right_side_redirect_url = array('right_side_redirect_url' => $user_number);
						//$this->session->set_userdata($right_side_redirect_url);
					}
					
				
					$this->db->set('is_read_msg',1);
					$this->db->where('contact_id',$user_id);
					$this->db->update('bulk_sms_sent_messages');
					
					$this->db->where("id", $user_id);
					$detail = $this->query_model->getbyTable('bulk_sms_contacts');
					if(!empty($detail)){
						$data['user_detail'] = $detail[0];
						
						$this->db->order_by('created_at','asc');
						$this->db->select(array('contact_id','message','contact_type','group_id','campaign_id','created_at','sender_by','msg_status','response_text','scheduler_id'));
						$data['messages'] = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$user_id);
						
					}
					
					$this->load->view('admin/bulk-sms/contacts/ajax_bulk_sms_contact_msgs', $data);
					
				}
			}
		}
}


public function save_text_message(){
	
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$contact_ids =  (isset($_POST['user_id']) && !empty($_POST['user_id'])) ? $_POST['user_id'] : '';
		$request_type = (isset($_POST['contact_type']) && !empty($_POST['contact_type'])) ? $_POST['contact_type'] : 'contact';
		//$group_id = (isset($_POST['group_id']) && !empty($_POST['group_id'])) ? $_POST['group_id'] : 0;
		$message = (isset($_POST['message']) && !empty($_POST['message'])) ? $_POST['message'] : '';
		//$form_request_type = (isset($_POST['form_request_type']) && !empty($_POST['form_request_type'])) ? $_POST['form_request_type'] : '';
		
		
		
		if(!empty($contact_ids)){
			
			$this->db->select(array('first_name','last_name'));
			$contact_detail = $this->query_model->getBySpecific('bulk_sms_contacts','id',$contact_ids);
			
			$user_contact_name = isset($contact_detail[0]->first_name) ? $contact_detail[0]->first_name.' '.$contact_detail[0]->last_name : '';
			
			
			$contact_ids = array($contact_ids=>$contact_ids);
			$contact_ids = json_encode($contact_ids);
			
			$campaign_id = 0;
			$group_id = 0;
			$requestData = array(
								'contact_ids' => $contact_ids,
								'request_type' => $request_type,
								'message' => $message,
								'group_id' => $group_id,
								'campaign_id' => $campaign_id,
								);
			
			
			$this->custom_functions_model->send_twilio_contact_sms($requestData);
			
			$user_image = base_url().'assets_admin/img/lead_blank_profile_img.png';
			$user_short_name = $this->query_model->getUserShortName($user_contact_name);
			$responseData = array('message' => $message,'new_created'=> date('h:i a'),'user_image'=>$user_image,'user_short_name'=>$user_short_name);
			
			echo json_encode($responseData); die;
				
		}
					
}


public function get_bulk_sms_user_records(){
	
	$contacts = $this->db->query("SELECT sm.id, sm.contact_id, sm.created_at, COUNT(CASE WHEN sm.is_read_msg = 0 THEN 1 END) AS unread_msgs  FROM bulk_sms_sent_messages sm LEFT JOIN bulk_sms_contacts c ON sm.contact_id = c.id group by sm.contact_id ORDER BY `sm`.`created_at` DESC ")->result();
	
	$result = array();
	$result['response'] = 0;
	if(!empty($contacts)){
		
		foreach($contacts as $contact){
			
			if($contact->unread_msgs > 0){
				$result['record'][$contact->id]['id'] = $contact->contact_id;
				$result['record'][$contact->id]['total_msgs'] = $contact->unread_msgs;
				$result['record'][$contact->id]['last_updated_date'] = $this->query_model->getTimeAgo($contact->created_at);
				
			}
		}
	}
	
	if(isset($result['record']) && !empty($result['record'])){
		$result['response'] = 1;
	
	}
	
	$current_user_id = (isset($_POST['current_user_id']) && !empty($_POST['current_user_id'])) ? $_POST['current_user_id'] : '';
	
	$this->db->limit(1);
	$this->db->order_by('created_at','desc');
	$this->db->select('created_at');
	$current_user_record = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$current_user_id);
	
	$result['current_user_last_updated_date'] = !empty($current_user_record) ? $current_user_record[0]->created_at : '';
	
	echo json_encode($result); die;
	
}

public function ajax_delete_twilio_user_sms(){
	$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			$result = 0;
			parse_str($_POST['formData'], $searcharray);
		
			$contact_id = isset($searcharray['delete-item-id']) ? $searcharray['delete-item-id'] : 0;
			
			if(!empty($contact_id)){
				
				$this->db->select('id');
				$user_detail = $this->query_model->getBySpecific('bulk_sms_contacts','id',$contact_id);
				
				if(!empty($user_detail)){
					
					$this->db->where('contact_id', $contact_id);
					$this->db->delete('bulk_sms_sent_messages');
					
					$result = 1;
					
				}
			}
			
			echo $result; die;
			
		}else{
			redirect("admin/login");
		}
		
}


public function scheduler_report(){
		
		$data = array();
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0 && !empty($group_unique_id) ){
			redirect('/admin');
		}
		
		$campaign_unique_id = $this->uri->segment(5);
		$scheduler_id = $this->uri->segment(6);
		
		if($campaign_unique_id != "" && $scheduler_id != ""){
			
			$campaign = $this->query_model->getBySpecific('bulk_sms_campaigns','unique_id',$campaign_unique_id);
			
			if(!empty($campaign)){
				//echo '<pre>campaign'; print_r($campaign);
				
				
				$this->db->where('id',$scheduler_id);
				$scheduler =  $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','campaign_id',$campaign[0]->id);
				
				if(!empty($scheduler)){
					
					$data['campaign'] = $campaign[0];
					$data['scheduler'] = !empty($scheduler) ?  $scheduler[0] : '';
					
					$this->db->from('bulk_sms_sent_messages');
					$this->db->where('campaign_id', $campaign[0]->id);
					$this->db->where('scheduler_id', $scheduler[0]->id);
					$total_messages = $this->db->count_all_results();
					
					$this->db->from('bulk_sms_sent_messages');
					$this->db->where('campaign_id', $campaign[0]->id);
					$this->db->where('scheduler_id', $scheduler[0]->id);
					$this->db->where('msg_status', 'failed');
					$total_failed_messages = $this->db->count_all_results();
					
					$total_succes_messages = $total_messages - $total_failed_messages;
					
					$data['total_messages'] = $total_messages;
					$data['total_failed_messages'] = $total_failed_messages;
					$data['total_succes_messages'] = $total_succes_messages;
					$data['scheduler_id'] = $scheduler[0]->id;
					$data['campaign_id'] = $campaign[0]->id;
					
					/*$this->db->select('
						bulk_sms_sent_messages.*, 
						bulk_sms_contacts.first_name, 
						bulk_sms_contacts.last_name, 
						bulk_sms_contacts.phone
					');
					$this->db->from('bulk_sms_sent_messages');
					$this->db->where('campaign_id',$campaign[0]->id);
					$this->db->where('scheduler_id',$scheduler[0]->id);
					$this->db->join('bulk_sms_contacts', 'bulk_sms_contacts.id = bulk_sms_sent_messages.contact_id', 'left');
					// left join is better so you don't miss records

					$query = $this->db->get();
					$scheduler_messages = $query->result();
					echo '<pre>scheduler_messages'; print_r($scheduler_messages); die;*/
					
					$this->load->view('admin/bulk-sms/campagins/scheduler-contacts-report', $data);
				}else{
					redirect('/admin/bulk-sms/contacts');
				}
				
			}else{
				redirect('/admin/bulk-sms/contacts');
			}
		}else{
			redirect('/admin/bulk-sms/contacts');
		}
	}
	
public function getDatatableRecordsMessages($postData, $campaign_id, $scheduler_id){
	
    $result = array();

    $draw   = isset($postData['draw']) ? $postData['draw'] : 1;
    $start  = isset($postData['start']) ? $postData['start'] : 0;
    $length = isset($postData['length']) ? $postData['length'] : 10;
    $search_keyword = isset($postData['search']['value']) ? trim($postData['search']['value']) : '';

    $order_field = isset($postData['columns'][$postData['order'][0]['column']]['name']) 
        ? $postData['columns'][$postData['order'][0]['column']]['name'] 
        : 'bulk_sms_sent_messages.id';

    $order_value = isset($postData['order'][0]['dir']) ? $postData['order'][0]['dir'] : 'desc';

    /*--------------------------------------
        1️⃣ TOTAL RECORDS (NO SEARCH)
    --------------------------------------*/
    $this->db->select('bulk_sms_sent_messages.id');
    $this->db->from('bulk_sms_sent_messages');
    $this->db->where('bulk_sms_sent_messages.campaign_id', $campaign_id);
    $this->db->where('bulk_sms_sent_messages.scheduler_id', $scheduler_id);
    $total_records = $this->db->count_all_results();

    /*--------------------------------------
        2️⃣ FILTERED + PAGINATED DATA
    --------------------------------------*/
    $this->db->select('
        bulk_sms_sent_messages.id,
        bulk_sms_sent_messages.msg_status,
        bulk_sms_sent_messages.response_text,
        bulk_sms_sent_messages.created_at,
        bulk_sms_sent_messages.contact_id,
        bulk_sms_contacts.first_name,
        bulk_sms_contacts.last_name,
        bulk_sms_contacts.email,
        bulk_sms_contacts.phone,
        bulk_sms_contacts.created
    ');
    $this->db->from('bulk_sms_sent_messages');
    $this->db->join(
        'bulk_sms_contacts',
        'bulk_sms_contacts.id = bulk_sms_sent_messages.contact_id',
        'left'
    );

    // Apply filters
    $this->db->where('bulk_sms_sent_messages.campaign_id', $campaign_id);
    $this->db->where('bulk_sms_sent_messages.scheduler_id', $scheduler_id);

    // Search filter
    if (!empty($search_keyword)) {
        $this->db->group_start();
        $this->db->like('bulk_sms_contacts.first_name', $search_keyword);
        $this->db->or_like('bulk_sms_contacts.last_name', $search_keyword);
        $this->db->or_like('bulk_sms_contacts.phone', $search_keyword);
        $this->db->or_like('bulk_sms_sent_messages.message', $search_keyword);
        $this->db->group_end();
    }

    // Ordering
    if (!empty($order_field)) {
        $this->db->order_by($order_field, $order_value);
    }

    // Pagination
    $this->db->limit($length, $start);

    $records = $this->db->get()->result();

    /*--------------------------------------
        3️⃣ FILTERED COUNT
    --------------------------------------*/
    $this->db->select('bulk_sms_sent_messages.id');
    $this->db->from('bulk_sms_sent_messages');
    $this->db->join('bulk_sms_contacts','bulk_sms_contacts.id = bulk_sms_sent_messages.contact_id','left');
    $this->db->where('bulk_sms_sent_messages.campaign_id', $campaign_id);
    $this->db->where('bulk_sms_sent_messages.scheduler_id', $scheduler_id);

    if (!empty($search_keyword)) {
        $this->db->group_start();
        $this->db->like('bulk_sms_contacts.first_name', $search_keyword);
        $this->db->or_like('bulk_sms_contacts.last_name', $search_keyword);
        $this->db->or_like('bulk_sms_contacts.phone', $search_keyword);
        $this->db->or_like('bulk_sms_sent_messages.message', $search_keyword);
        $this->db->group_end();
    }

    $filtered_count = $this->db->count_all_results();

    /*--------------------------------------
        RETURN FORMAT FOR DATATABLE
    --------------------------------------*/
    return [
        "draw" => intval($draw),
        "start" => intval($start),
        "total_contacts" => intval($total_records),
       // "recordsFiltered" => intval($filtered_count),
        "contacts" => $records
    ];
}

	
}