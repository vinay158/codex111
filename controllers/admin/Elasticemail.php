<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Elasticemail extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model("elastic_mail_model");
		
		
		
		$data['user_level']=$this->session->userdata['user_level'];
		
		if($data['user_level'] != 1){
			$userPermissions = $this->query_model->getUserPermission($this->session->userdata('userid'));
			if(!empty($userPermissions) && strstr($userPermissions[0]->slug, 'admin/elasticemail')){
				
			}else{
				redirect('admin/dashboard');
			}
			
		}
		
	}
	
	public function index(){
		
		$elasticemail_api_is_active = $this->query_model->checkElasticemailApiIsActive();
		if($elasticemail_api_is_active == 0){
			redirect('/admin');
		}
		
		//die('passs');
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');

		if(!empty($is_logged_in) && $is_logged_in == true){
			$data['title'] = 'Email Autoresponder Flows';
			$data['link_type'] = 'elasticemail';
			
			$data['template_types'] = array('day_1'=>'Day 1','day_2'=>'Day 2','day_3'=>'Day 3','day_4'=>'Day 4','day_5'=>'Day 5','day_6'=>'Day 6','paid_trial_purchased'=>'Paid Trial Purchased','free_trial_purchased'=>'Free Trial Purchased');
			
			$data['calendar_template_types'] = array('sent_immediately'=>'Sent immediately','before_24_hours'=>'Before 24 Hours', 'before_1_hour' => 'Before 1 Hour', 'cancel_event' => 'Cancel Event', 'reschedule_event' => 'Reschedule Event');
			
			$this->db->where('is_calendar_flow !=',1);
			$data['elastic_mail_flows'] = $this->query_model->getByTable('tbl_elastic_mail_flows');

			
			if(!empty($data['elastic_mail_flows'])){
				foreach($data['elastic_mail_flows'] as $sparkpost_flow){
					
					$this->db->order_by('template_type','ASC');
					$this->db->select(array('id','title','mail_flow_id','status','pos','created','template_id','template_type','send_email_time','calendar_template_type','email_channel_name'));
					$this->db->where('template_type !=','paid_trial_purchased');
					$this->db->where('template_type !=','free_trial_purchased');
					$this->db->where('template_type !=','cancel_event');
					$this->db->where('template_type !=','reschedule_event');
					$data['elastic_email_templates']['days_template'][$sparkpost_flow->id] = $this->query_model->getbySpecific('tbl_elastic_mail_templates', 'mail_flow_id',$sparkpost_flow->id);
					
					$this->db->order_by('pos','ASC');
					$this->db->select(array('id','title','mail_flow_id','status','pos','created','template_id','template_type','send_email_time','calendar_template_type','email_channel_name'));
					for($i = 1; $i<= 6; $i++){
						$this->db->where('template_type !=','day_'.$i);
					}
					//$this->db->where('template_type','paid_trial_purchased');
					//$this->db->or_where('template_type','free_trial_purchased');
					$data['elastic_email_templates']['paid_template'][$sparkpost_flow->id] = $this->query_model->getbySpecific('tbl_elastic_mail_templates', 'mail_flow_id',$sparkpost_flow->id);
					
				}
			}
			
			$this->db->select(array('id','mail_flow_id','email_channel_name','title'));
			$this->db->where('email_channel_name',NULL);
			$email_templates = $this->query_model->getByTable('tbl_elastic_mail_templates');
			
			if(!empty($email_templates)){
				foreach($email_templates as $email_template){
					
					$this->db->select('title');
					$emailFlowDetail = $this->query_model->getBySpecific('tbl_elastic_mail_flows','id',$email_template->mail_flow_id); 
					
					$email_channel_name = !empty($emailFlowDetail) ? $emailFlowDetail[0]->title : '';
					$email_channel_name .= !empty($email_channel_name) ? ' - '.$email_template->title : $email_template->title;
					$email_channel_name .= ' ~ '.$email_template->mail_flow_id.'.'.$email_template->id;
					$email_channel_name = trim($email_channel_name);
					
					$postData = array();
					$postData['email_channel_name'] = $email_channel_name;
					$this->query_model->updateData('tbl_elastic_mail_templates','id',$email_template->id, $postData);
				}
			}
			
			
			$requestData = array('search'=>'all channels');
			$metrics_result = $this->elastic_mail_model->requestSparkPostApi('metrics_templates',$requestData);
			
			$trackingArr = array();
			if(!empty($metrics_result)){
				foreach($metrics_result as $result){
					$trackingArr[$result['channel_name']]['recipients'] = $result['recipients'];
					$trackingArr[$result['channel_name']]['email_total'] = $result['email_total'];
					$trackingArr[$result['channel_name']]['delivered'] = $result['delivered'];
					$trackingArr[$result['channel_name']]['bounced'] = $result['bounced'];
					$trackingArr[$result['channel_name']]['in_progress'] = $result['in_progress'];
					$trackingArr[$result['channel_name']]['opened'] = $result['opened'];
					$trackingArr[$result['channel_name']]['clicked'] = $result['clicked'];
					$trackingArr[$result['channel_name']]['not_delivered'] = $result['not_delivered'];
					
				}
			}
			$data['trackingArr'] = $trackingArr;
		//	echo '<pre>metrics_result'; print_r($data['trackingArr']); die;
			$this->load->view("admin/elastic_mail_index", $data);
		}
	}
	
	
	
	
	public function edit_template(){
		
		$elasticemail_api_is_active = $this->query_model->checkElasticemailApiIsActive();
		if($elasticemail_api_is_active == 0){
			redirect('/admin');
		}
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if( $this->uri->segment(4) != NULL ){
				
				$data['title'] = "Edit: Email Autoresponder Template";
				$data['times'] = $this->get_hours_range();
				$data['details'] = $this->query_model->getbySpecific('tbl_elastic_mail_templates','id', $this->uri->segment(4));
				$data['details'] = $data['details'][0];
				
			//	$data['template_types'] = array('day_1'=>'Day 1','day_2'=>'Day 2','day_3'=>'Day 3','day_4'=>'Day 4','day_5'=>'Day 5','day_6'=>'Day 6','paid_trial_purchased'=>'Paid Trial Purchased');
				if($data['details']->template_type == "paid_trial_purchased"){
					$data['template_types'] = array('paid_trial_purchased'=>'Paid Trial Purchased');
				}elseif($data['details']->template_type == "free_trial_purchased"){
					$data['template_types'] = array('free_trial_purchased'=>'Free Trial Purchased');
				}else{
					
					$template_types = array('day_1'=>'Day 1','day_2'=>'Day 2','day_3'=>'Day 3','day_4'=>'Day 4','day_5'=>'Day 5','day_6'=>'Day 6');
					
					
					$this->db->where('template_type !=','');
					$this->db->where('template_type !=','paid_trial_purchased');
					$this->db->where('template_type !=','free_trial_purchased');
					$this->db->select(array('template_type'));
					$template_type_groups = $this->query_model->getBySpecific('tbl_elastic_mail_templates','mail_flow_id',$data['details']->mail_flow_id);
					
					$template_type_groups_data = array();
					if(!empty($template_type_groups)){
						foreach($template_type_groups as $template_type_group){
							if($template_type_group->template_type != $data['details']->template_type){
								$template_type_groups_data[$template_type_group->template_type] = $template_type_group->template_type;
							}
						}
					}
					
					if(!empty($template_types)){
						foreach($template_types as $template_type => $template_val){
							
							if(!empty($template_type_groups_data) && in_array($template_type, $template_type_groups_data)){
								
							}else{
								$data['template_types'][$template_type] = $template_types[$template_type];
							}
						}
					}
				}
			
			
				
				
				if(isset($_POST['update'])):
				
						$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
						$postData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
						$postData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
						$postData['created'] = date('Y-m-d h:i:s');
						$postData['mail_flow_id'] = (isset($_POST['mail_flow_id']) && !empty($_POST['mail_flow_id'])) ? $_POST['mail_flow_id'] : 0;
						$postData['template_type'] = (isset($_POST['template_type']) && !empty($_POST['template_type'])) ? $_POST['template_type'] : '';
						$postData['send_email_time'] = (isset($_POST['send_email_time']) && !empty($_POST['send_email_time'])) ? $_POST['send_email_time'] : 0;
						$this->query_model->updateData('tbl_elastic_mail_templates','id',$this->uri->segment(4), $postData);

						redirect("admin/elasticemail#email_flow_".$postData['mail_flow_id']);
				endif;		
				
				$this->load->view("admin/elastic_mail_edit_template", $data);
				
			}else{
				redirect($this->index());
			}
		}else{
		redirect("admin/login");
		}
	}
	
public function add_template(){
	
	$elasticemail_api_is_active = $this->query_model->checkElasticemailApiIsActive();
		if($elasticemail_api_is_active == 0){
			redirect('/admin');
		}
		
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
		$data['title'] = "Add: Email Autoresponder Template";
		$data['times'] = $this->get_hours_range();
		$data['template_types'] = array();
		$template_types_arr = array('day_1'=>'Day 1','day_2'=>'Day 2','day_3'=>'Day 3','day_4'=>'Day 4','day_5'=>'Day 5','day_6'=>'Day 6','paid_trial_purchased'=>'Paid Trial Purchased','free_trial_purchased'=>'Free Trial Purchased');
		
		$sparkpost_flow_id = $this->uri->segment(4);
		
		$this->db->where('template_type !=','');
		$this->db->select(array('template_type'));
		$template_type_groups = $this->query_model->getBySpecific('tbl_elastic_mail_templates','mail_flow_id',$sparkpost_flow_id);
		$selectedTemplateTypes = array();
		if(!empty($template_type_groups)){
			foreach($template_type_groups as $template_type_group){
				$selectedTemplateTypes[$template_type_group->template_type] = $template_type_group->template_type;
			}
		}
		
		
		
		foreach($template_types_arr as $key => $template_type){
			if(!empty($selectedTemplateTypes)){
				if(!in_array($key,$selectedTemplateTypes)){
					$data['template_types'][$key] = $template_type;
				}
			}else{
				$data['template_types'] = $template_types_arr;
			}
		}
		
		//echo '<pre>template_types'; print_r($data['template_types']); die;
		
		if(isset($_POST['update'])):
			
				
				$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
				$postData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
				$postData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
				$postData['mail_flow_id'] = (isset($_POST['mail_flow_id']) && !empty($_POST['mail_flow_id'])) ? $_POST['mail_flow_id'] : 0;
				$postData['template_type'] = (isset($_POST['template_type']) && !empty($_POST['template_type'])) ? $_POST['template_type'] : '';
				$postData['created'] = date('Y-m-d h:i:s');
				$postData['status'] = 1;
				$postData['send_email_time'] = (isset($_POST['send_email_time']) && !empty($_POST['send_email_time'])) ? $_POST['send_email_time'] : 0;
				
				$this->query_model->insertData('tbl_elastic_mail_templates', $postData);
				$insert_template_id = $this->db->insert_id();
				
				//$this->addTemplateToSparkPostApi($insert_template_id);
				
				
				
				redirect("admin/elasticemail#email_flow_".$postData['mail_flow_id']);
			endif;
			$this->load->view("admin/elastic_mail_add_template", $data);
		
		}else{
		redirect("admin/login");
		}
	}

	 
function get_hours_range( $start = 0, $end = 86400, $step = 3600, $format = 'g:i a' ) {
        $times = array();
        foreach ( range( $start, $end, $step ) as $timestamp ) {
                $hour_mins = gmdate( 'H:i', $timestamp );
                if ( ! empty( $format ) )
                        $times[$hour_mins] = gmdate( $format, $timestamp );
                else $times[$hour_mins] = $hour_mins;
        }
        return $times;
}
	
	public function ajax_update_flow_title(){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		$flow_id = (isset($_POST['flow_id']) && !empty($_POST['flow_id'])) ? $_POST['flow_id'] : '';
		$title = (isset($_POST['title']) && !empty($_POST['title'])) ? $_POST['title'] : '';
		
		if(!empty($action) && !empty($flow_id) && !empty($title)){
			$updateData = array();
			$updateData['title'] = $title;
			$this->query_model->updateData('tbl_elastic_mail_flows','id',$flow_id, $updateData);
		}
		
		echo 1;
	}
	
	public function duplicate_form(){
		
		parse_str($_POST['formData'], $searcharray);
		
		$_POST = $searcharray;
		//echo '<pre>_POST'; print_r($_POST); die;
		$item_id =  (isset($_POST['item_id']) && !empty($_POST['item_id'])) ? $_POST['item_id'] : '';
		$table_name =  (isset($_POST['table_name']) && !empty($_POST['table_name'])) ? $_POST['table_name'] : '';
		$action =  (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		$result = 0;
		if(isset($action) && $action == "duplicate_record"){
			
			if(isset($item_id) && !empty($item_id) ){
				
				$details = $this->query_model->getbySpecific($table_name,'id', $item_id);
				
				if(!empty($details)){
					
					$postData  = array();
					unset($details[0]->id);
				//	echo '<pre>POST'; print_R($_POST);
					$title = (isset($_POST['title']) && !empty($_POST['title'])) ? $_POST['title'] : '';
					$title = !empty($title) ? $title : $details[0]->title;
					$postData['title'] = trim($title);
					//
					foreach($details[0] as $key => $detail){
						if($key == "title"){
							if($detail == $title){
								$postData[$key] = $title .' Duplicate';
							}
						}elseif($key == "template_type"){
							$postData[$key] = '';
						}elseif($key == "send_email_time"){
							$postData[$key] = '';
						}elseif($key == "email_channel_name"){
							$postData[$key] = NULL;
						}elseif($key == "is_default_program_cat_flow"){
							$postData[$key] = 0;
						}elseif($key == "is_calendar_flow"){
							if($title == "Appointment Calendar Email"){
								$postData[$key] = 1;
							}
						}else{
							$postData[$key] = $detail;
						}
						
					}
					//echo '<pre>postData'; print_r($postData); die;
					$this->query_model->insertData($table_name, $postData);
					$duplicate_id = $this->db->insert_id();
					
					if($table_name == "tbl_elastic_mail_flows"){
						
						$flow_detail = $this->query_model->getbySpecific($table_name,'id', $duplicate_id);
						
						// saving  code other tables
						$tables = array('tbl_elastic_mail_templates');
						foreach($tables as $table_name){
							
							if(!empty($flow_detail) && $flow_detail[0]->is_calendar_flow == 1){
								$this->db->where('template_type !=', 'paid_trial_purchased');
								$this->db->where('template_type !=', 'free_trial_purchased');
							}
							$records = $this->query_model->getbySpecific($table_name,'mail_flow_id', $item_id);
							
							if(!empty($records)){
								foreach($records as $record){
									$dataArr = array();
										
									foreach($record as $key => $val){
										if($key == "id"){
											unset($key);
										}elseif($key == "mail_flow_id"){
											$dataArr[$key] = $duplicate_id;
										}elseif($key == "email_channel_name"){
											$postData[$key] = NULL;
										}else{
											$dataArr[$key] = $val;
										}
									}
									
									$this->query_model->insertData($table_name, $dataArr);
									$template_duplicate_id = $this->db->insert_id();
									
									//$this->addTemplateToSparkPostApi($template_duplicate_id);
									
								}
								
							}
						}
						$result = 1;
					}elseif($table_name == "tbl_elastic_mail_templates"){
						$result = $duplicate_id;
						//$this->addTemplateToSparkPostApi($item_id);
						
					}
					
				}
				
			}
		}
		
		echo $result;
		//redirect("admin/".$this->controller_name);
		
	}
	
	
	public function addTemplateToSparkPostApi($template_duplicate_id){
		
									
		$template_detail = $this->query_model->getBySpecific('tbl_elastic_mail_templates','id',$template_duplicate_id);
		
		if(!empty($template_detail)){
			$flow_detail = $this->query_model->getBySpecific('tbl_elastic_mail_flows','id',$template_detail[0]->mail_flow_id);
			
			if(!empty($flow_detail)){
				
				$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($template_detail[0]->subject);
				$mail_template = $this->query_model->replaceSparkpostEmailVaribles($template_detail[0]->description);
								
				$requestData = array(
									'title'=>$flow_detail[0]->title.' ~ '. $template_detail[0]->title,
									'subject'=>$mail_subject,
									'description'=>$mail_template
								);
			
				
				/*$request_result = $this->sparkpost_mail_model->requestSparkPostApi('add_template',$requestData);
				
				if(isset($request_result['response']) && $request_result['response'] == 1){
					
					if(isset($request_result['template_id']) && !empty($request_result['template_id'])){
						$updateData = array();
						$updateData['template_id'] = $request_result['template_id'];
						
						$this->query_model->updateData('tbl_elastic_mail_templates','id',$template_duplicate_id, $updateData);
					}
				}*/
				
				
			}
		}
	}
	

	
	public function edit_calendar_email_template(){
		
		$elasticemail_api_is_active = $this->query_model->checkElasticemailApiIsActive();
		$active_local_email = $this->query_model->is_active_local_email_autoresponder();
		if($elasticemail_api_is_active == 0 && $active_local_email == 0){
			redirect('/admin');
		}
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if( $this->uri->segment(4) != NULL ){
				if($active_local_email == 1){
					$data['title'] = "Edit: Local Autoresponder Template";
				}else{
					$data['title'] = "Edit: Email Autoresponder Template";
				}
				
				//$data['times'] = $this->get_hours_range();
				$data['details'] = $this->query_model->getbySpecific('tbl_elastic_mail_templates','id', $this->uri->segment(4));
				$data['details'] = $data['details'][0];
				
				$data['template_types'] = array('sent_immediately'=>'Sent immediately','before_24_hours'=>'Before 24 Hours', 'before_1_hour' => 'Before 1 Hour', 'cancel_event' => 'Cancel Event', 'reschedule_event' => 'Reschedule Event');
				
				
				if(isset($_POST['update'])):
				
						$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
						$postData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
						$postData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
						$postData['admin_description'] = isset($_POST['admin_description']) ? trim($_POST['admin_description']) : '';
						$postData['admin_subject'] = isset($_POST['admin_subject']) ? trim($_POST['admin_subject']) : '';
						$postData['created'] = date('Y-m-d h:i:s');
						$postData['mail_flow_id'] = (isset($_POST['mail_flow_id']) && !empty($_POST['mail_flow_id'])) ? $_POST['mail_flow_id'] : 0;
						$postData['calendar_template_type'] = (isset($_POST['template_type']) && !empty($_POST['template_type'])) ? $_POST['template_type'] : '';
						
						if($postData['calendar_template_type'] == "sent_immediately"){
							$postData['template_type'] = 'day_1';
						}elseif($postData['calendar_template_type'] == "before_24_hours"){
							$postData['template_type'] = 'day_2';
						}elseif($postData['calendar_template_type'] == "before_1_hour"){
							$postData['template_type'] = 'day_3';
						}else{
							$postData['template_type'] = $postData['calendar_template_type'];
						}
						
						$postData['send_email_time'] = (isset($_POST['send_email_time']) && !empty($_POST['send_email_time'])) ? $_POST['send_email_time'] : 0;
						
						
						$this->query_model->updateData('tbl_elastic_mail_templates','id',$this->uri->segment(4), $postData);


						
						/*$flow_detail = $this->query_model->getBySpecific('tbl_elastic_mail_flows','id',$postData['mail_flow_id']);
						
						if(!empty($flow_detail) && !empty($this->uri->segment(4))){
							
							if(!empty($data['details']->template_id)){
								
								$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($postData['subject']);
								$mail_template = $this->query_model->replaceSparkpostEmailVaribles($postData['description']);
								
								$requestData = array('title'=>$flow_detail[0]->title.' ~ '. $postData['title'],
											'subject'=>$mail_subject,
											'description'=>$mail_template,
											'template_id' => $data['details']->template_id
										);
							
									
								$request_result = $this->sparkpost_mail_model->requestSparkPostApi('edit_template',$requestData);
								
								
								
							}else{
								
								$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($postData['subject']);
								$mail_template = $this->query_model->replaceSparkpostEmailVaribles($postData['description']);
								
								$requestData = array('title'=>$flow_detail[0]->title.' ~ '. $postData['title'],
											'subject'=>$mail_subject,
											'description'=>$mail_template
										);
							
								
								$request_result = $this->sparkpost_mail_model->requestSparkPostApi('add_template',$requestData);
								
								if(isset($request_result['response']) && $request_result['response'] == 1){
									
									if(isset($request_result['template_id']) && !empty($request_result['template_id'])){
										$updateData = array();
										$updateData['template_id'] = $request_result['template_id'];
										
										$this->query_model->updateData('tbl_elastic_mail_templates','id',$this->uri->segment(4), $updateData);
									}
								}
							}
							
							if(!empty($data['details']->admin_template_id)){
								
								$admin_mail_subject = $this->query_model->replaceSparkpostEmailVaribles($postData['subject']);
								$admin_mail_subject = $admin_mail_subject.' - Admin';
								$admin_mail_template = $this->query_model->replaceSparkpostEmailVaribles($postData['admin_description']);
								
								$requestData = array('title'=>$flow_detail[0]->title.' ~ '. $postData['title'].' - Admin',
											'subject'=>$admin_mail_subject,
											'description'=>$admin_mail_template,
											'template_id' => $data['details']->admin_template_id
										);
							
									
								$request_result = $this->sparkpost_mail_model->requestSparkPostApi('edit_template',$requestData);
								
								
								
							}else{
								
								$admin_mail_subject = $this->query_model->replaceSparkpostEmailVaribles($postData['subject']);
								$admin_mail_subject = $admin_mail_subject.' - Admin';
								$admin_mail_template = $this->query_model->replaceSparkpostEmailVaribles($postData['admin_description']);
								
								$requestData = array('title'=>$flow_detail[0]->title.' ~ '. $postData['title'].' - Admin',
											'subject'=>$admin_mail_subject,
											'description'=>$admin_mail_template
										);
							
								
								$request_result = $this->sparkpost_mail_model->requestSparkPostApi('add_template',$requestData);
								
								if(isset($request_result['response']) && $request_result['response'] == 1){
									
									if(isset($request_result['template_id']) && !empty($request_result['template_id'])){
										$updateData = array();
										$updateData['admin_template_id'] = $request_result['template_id'];
										
										$this->query_model->updateData('tbl_elastic_mail_templates','id',$this->uri->segment(4), $updateData);
									}
								}
								
							}
							
						}*/
						
						redirect("admin/appointment-calendar/flows#email_flow_".$postData['mail_flow_id']);
				endif;		
				
				$this->load->view("admin/elastic_mail_edit_calendar_template", $data);
				
			}else{
				redirect($this->index());
			}
		}else{
		redirect("admin/login");
		}
	}
	

	
}