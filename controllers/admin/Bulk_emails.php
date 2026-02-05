<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Bulk_emails extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('pagination_model');
		$this->load->library('pagination');
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model("elastic_mail_model");
		
		$is_active_bulk_email_api = $this->query_model->is_active_bulk_email_api();
		
		$data['user_level']=$this->session->userdata['user_level'];
		if($is_active_bulk_email_api == 0){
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
	
	public function index($page = 1)
	{
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$elasticemail_api_is_active = $this->query_model->checkElasticemailApiIsActive();
		if($elasticemail_api_is_active == 0){
			redirect('/admin');
		}
		
		
		$data = array();
		
		$data['title'] = "Bulk Email Templates";
		$data['link_type'] = "bulk-emails";
		
		
		$config = array();
		$config['per_page']= 15;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/bulk_emails/index/'; 
		
		$config['total_rows'] = $this->pagination_model->record_count('tbl_bulk_email_templates');
		$data['total_records'] = $config['total_rows'];
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		
		$this->db->order_by('id', 'desc');
		$this->db->select(array('id','title','published'));
		$data['email_templates'] = $this->pagination_model->fetch_data('tbl_bulk_email_templates',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		
		
		$this->load->view('admin/bulk_email_templates_index', $data);
	}


public function add_template(){
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
		$data['title'] = "Email Template";
		$data['link_type'] = "bulk-emails";
		
		if(isset($_POST['update'])):
			
			$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
			$postData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
			$postData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
			$postData['created'] = date('Y-m-d h:i:s');
			$postData['updated'] = date('Y-m-d h:i:s');
			$postData['published'] = 1;
			
			
			$this->query_model->insertData('tbl_bulk_email_templates', $postData);
			//$insert_template_id = $this->db->insert_id();
			
			//redirect("admin/bulk-emails/edit/".$insert_template_id);
			redirect("admin/bulk-emails");
			
		endif;
		
		$this->load->view("admin/bulk_email_templates_add", $data);
	}
	else{
		redirect("admin/login");
	}
}


public function edit_template($page=1){
	
	
	/*if($this->uri->segment(5) != ""){
		$page = $this->uri->segment(5);
	}*/
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		$email_template_id = $this->uri->segment(4);
		
		if($email_template_id != NULL){
		$data['title'] = "Email Template";
		$data['email_template_id']=$email_template_id;
		$details = $this->query_model->getBySpecific('tbl_bulk_email_templates','id',$email_template_id);
		$data['details'] = !empty($details) ? $details[0] : array();
		
			if(isset($_POST['update'])):
				
				$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
				$postData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
				$postData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
				$postData['updated'] = date('Y-m-d h:i:s');
				
				$this->query_model->updateData('tbl_bulk_email_templates','id',$email_template_id, $postData);

				//redirect("admin/bulk-emails/edit/".$email_template_id);
				redirect("admin/bulk-emails");
			endif;
			
			$this->load->view("admin/bulk_email_templates_edit", $data);
		}else{
			redirect($this->index());
		}
	}else{
	redirect("admin/login");}
}



	public function campaigns_list($page = 1)
	{
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		if($this->uri->segment(4) != ""){
			$page = $this->uri->segment(4);
		}
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$elasticemail_api_is_active = $this->query_model->checkElasticemailApiIsActive();
		if($elasticemail_api_is_active == 0){
			redirect('/admin');
		}
		
		
		$data = array();
		
		$data['title'] = "Campaigns";
		$data['link_type'] = "campaigns";
		
		
		$config = array();
		$config['per_page']= 15;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/campaigns/index/'; 
		
		$config['total_rows'] = $this->pagination_model->record_count('tbl_bulk_email_campaigns');
		$data['total_records'] = $config['total_rows'];
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		
		$this->db->order_by('id', 'desc');
		$this->db->select(array('id','title'));
		$data['email_campaigns'] = $this->pagination_model->fetch_data('tbl_bulk_email_campaigns',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		
		
		sleep(1);
		
		$this->db->order_by('id','desc');
		$this->db->select('id');
		$this->db->where("DATE_FORMAT(last_cron_runned,'%Y-%m-%d') <= ", date('Y-m-d'));
		$this->db->where("DATE_FORMAT(created,'%Y-%m-%d') >= ", date('Y-m-d', strtotime('-1 month')));
		$all_campaigns = $this->query_model->getBySpecific('tbl_bulk_email_campaigns','published',1);
		//echo '<pre>all_campaigns'; print_r($all_campaigns); die;
		if(!empty($all_campaigns)){
			foreach($all_campaigns as $campaign){
				
				$this->db->select(array('id','channel_name'));
				$channel_records = $this->query_model->getBySpecific('tbl_bulk_email_channels','campaign_id',$campaign->id);
				
				if(!empty($channel_records)){
					foreach($channel_records as $channel_record){
						
						$requestData = array('channel_name'=>$channel_record->channel_name,'channel_id'=>$channel_record->id);
						$metrics_result = $this->elastic_mail_model->requestSparkPostApi('campaign_metrics_records',$requestData);
					}
				}
				
				$updateCampaignData = array();
				$updateCampaignData['last_cron_runned'] = date('Y-m-d');
					
				$this->query_model->updateData('tbl_bulk_email_campaigns','id',$campaign->id, $updateCampaignData);
			}
		}
		
		
		$this->load->view('admin/bulk_email_campaigns_index', $data);
}

public function add_campaign(){
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	$this->load->model("elastic_mail_model");
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
		$data['title'] = "Add: Campaign";
		$data['link_type'] = "bulk-emails";
		
		$this->db->select(array('id','title'));
		$data['email_templates'] = $this->query_model->getBySpecific('tbl_bulk_email_templates','published',1);
		
		$data['elastic_email_data'] = $this->elastic_mail_model->getMultiElasticFromEmailAddresses();		
		
		if(isset($_POST['update'])):
			
			date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
			
			$email_template_id= (isset($_POST['email_template_id']) && !empty($_POST['email_template_id']))? $_POST['email_template_id'] : '';
			
			
			$inserFileData = array();
			/*
				$file_name = $_FILES['importCsv']['name'];
				$inserFileData['file_name'] = $file_name;
				$inserFileData['file_type'] = 'csv';
				$inserFileData['current_channel_name'] = $this->generateChannelName();
				$inserFileData['is_sent_mail'] = 1;
			*/
			
			$inserFileData['title'] = (isset($_POST['title']) && !empty($_POST['title']))? $_POST['title'] : '';;
			$inserFileData['current_template_id'] = $email_template_id;
			$inserFileData['created'] = date('Y-m-d h:i:s');
			$inserFileData['updated'] = date('Y-m-d h:i:s');
			$inserFileData['last_cron_runned'] = date('Y-m-d', strtotime('-1 day'));
			$inserFileData['published'] = 1;
			
			
			$this->query_model->insertData('tbl_bulk_email_campaigns', $inserFileData);
			
			$inserted_campaign_id = $this->db->insert_id();
			
			$from_email_address = (isset($_POST['from_email_address']) && !empty($_POST['from_email_address']))? $_POST['from_email_address'] : '';
			
			$request_data = array('email_campaign_id'=>$inserted_campaign_id,'email_template_id'=>$email_template_id,'from_email_address'=>$from_email_address);
			$this->import_emails_csv('add',$request_data);
			
			redirect("admin/campaigns");
			
		endif;
		
		$this->load->view("admin/bulk_email_campaign_add", $data);
	}
	else{
		redirect("admin/login");
	}
}


public function edit_campaign(){
	
	die('something went wrong');
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		$email_campaign_id = $this->uri->segment(4);
		
		if($email_campaign_id != NULL){
			
		$data['title'] = "Edit: Campaign";
		$data['email_campaign_id']=$email_campaign_id;
		$details = $this->query_model->getBySpecific('tbl_bulk_email_campaigns','id',$email_campaign_id);
		$data['details'] = !empty($details) ? $details[0] : array();
		
		$this->db->select(array('id','title'));
		$data['email_templates'] = $this->query_model->getBySpecific('tbl_bulk_email_templates','published',1);
		
			if(isset($_POST['update'])):
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				$email_template_id= (isset($_POST['email_template_id']) && !empty($_POST['email_template_id']))? $_POST['email_template_id'] : '';
			
				$postData = array();
				$postData['title'] = (isset($_POST['title']) && !empty($_POST['title']))? $_POST['title'] : '';;
				$postData['current_template_id'] = $email_template_id;
				$postData['updated'] = date('Y-m-d h:i:s');
				
				$this->query_model->updateData('tbl_bulk_email_campaigns','id',$email_campaign_id, $postData);
				
				$request_data = array('email_campaign_id'=>$email_campaign_id,'email_template_id'=>$email_template_id);
				$this->import_emails_csv('edit',$request_data);
				
				redirect("admin/campaigns");
			endif;
			
			$this->load->view("admin/bulk_email_campaign_edit", $data);
		}else{
			redirect($this->index());
		}
	}else{
	redirect("admin/login");}
}



public function view_campaign(){
	
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		$email_campaign_id = $this->uri->segment(4);
		
		$data['title'] = "Edit: Campaign";
		$data['email_campaign_id'] = $email_campaign_id;
		$data['link_type'] = "campaigns";
		
		if($email_campaign_id != NULL){
			$campaign_detail = $this->query_model->getBySpecific('tbl_bulk_email_campaigns','id',$email_campaign_id);
			$campaign_detail =  !empty($campaign_detail) ? $campaign_detail[0] : array();
			
			
			$data['campaign'] = $campaign_detail;
			if(!empty($campaign_detail)){
				
				$query = $this->db->query("SELECT sum(`recipients`) as total_recipients, sum(`email_total`) as total_email_total, sum(`delivered`) as total_delivered, sum(`bounced`) as total_bounced, sum(`in_progress`) as total_in_progress, sum(`opened`) as total_opened, sum(`clicked`) as total_clicked, sum(`unsubscribed`) as total_unsubscribed, sum(`complaints`) as total_complaints, sum(`inbound`) as total_inbound, sum(`manual_cancel`) as total_manual_cancel, sum(`not_delivered`) as total_not_delivered from tbl_bulk_email_channels WHERE `campaign_id` = ".$campaign_detail->id);
				$channel_metrics = $query->result_array();
				
				$data['channel_metrics'] = (isset($channel_metrics) && !empty($channel_metrics)) ? $channel_metrics[0] : array();
				
				
				$this->db->select('id');
            	$channel_detail = $this->query_model->getBySpecific('tbl_bulk_email_channels','campaign_id',$email_campaign_id);
            	
            	$channel_id = !empty($channel_detail) ? $channel_detail[0]->id : 0;
            	
            	$email_records_query = $this->db->query("SELECT count(*) as total,`event_type`,`status` FROM `tbl_bulk_email_addresses`  WHERE `channel_id` = ".$channel_id." group by `status`");
                $email_records_metrics = $email_records_query->result_array();
                
                $emailRecordData = array();
                $total_records = 0;
                if(!empty($email_records_metrics)){
                    foreach($email_records_metrics as $email_record){
                        $email_status = (isset($email_record['status'])) ? $email_record['status'] : 'not_sent';
                        $email_count_record =  (isset($email_record['total'])) ? $email_record['total'] : '0';
                        $total_records += $email_count_record;
                        $emailRecordData[$email_status] = $email_count_record;
                    }
                }
                //
				//$data['channel_metrics']['total_records'] = $total_records;
				//$data['channel_metrics']['total_bounced'] = (isset($emailRecordData['Error'])) ? $emailRecordData['Error'] : 0;;
				//$data['channel_metrics']['total_mailbox_unavailable'] = (isset($emailRecordData['not_sent'])) ? $emailRecordData['not_sent'] : 0;
				
				/******** new code **********/
				$channel_id = $campaign_detail->id;
				$query = $this->db->query("SELECT count(*) as total, `event_type` FROM `tbl_bulk_email_addresses` WHERE `channel_id` = $channel_id group by `event_type` ");
				$email_matrics_record = $query->result_array();
				$matricsRecord = array();
				
				$total_records = 0;
				if(!empty($email_matrics_record)){
					foreach($email_matrics_record as $key => $value){
						$event_type = !empty($value['event_type']) ? $value['event_type'] : 'empty';
						$matricsRecord[$event_type] = $value['total'];
						$total_records += $value['total'];
					}
				}
				
				$data['channel_metrics']['total_records'] = $total_records;
				$data['channel_metrics']['total_recipients'] = $total_records;
				$total_opened = isset($matricsRecord['Open']) ? $matricsRecord['Open'] : 0;
				$total_submission = isset($matricsRecord['Submission']) ? $matricsRecord['Submission'] : 0;
				$total_unsubscribe = isset($matricsRecord['Unsubscribe']) ? $matricsRecord['Unsubscribe'] : 0;
				$total_bounce = isset($matricsRecord['Bounce']) ? $matricsRecord['Bounce'] : 0;
				$total_empty = isset($matricsRecord['empty']) ? $matricsRecord['empty'] : 0;
				
				$total_failedAttempt = isset($matricsRecord['FailedAttempt']) ? $matricsRecord['FailedAttempt'] : 0;
				$data['channel_metrics']['total_email_total'] = $total_opened + $total_submission + $total_unsubscribe + $total_bounce + $total_failedAttempt;
				$data['channel_metrics']['total_delivered'] = $total_opened + $total_submission + $total_unsubscribe;
				$data['channel_metrics']['total_opened'] = $total_opened;
				$data['channel_metrics']['total_bounced'] = $total_bounce;
				$data['channel_metrics']['total_unsubscribed'] = $total_unsubscribe;
				$data['channel_metrics']['total_not_delivered'] = $total_empty  + $total_failedAttempt;
				
				//echo '<pre>'; print_r($data); die;
				$data['statistics'] = array(
				                'total_records' => 'Total',
								//'total_recipients' => 'Recipients',
								'total_email_total' => 'Sent',
								'total_delivered' => 'Delivered',
								'total_opened' => 'Opened',
								'total_clicked' => 'Clicked',
								'total_unsubscribed' => 'Unsubscribed',
								'total_bounced' => 'Bounced',
								'total_not_delivered' => 'Not Delivered',
								//'total_mailbox_unavailable' => 'Mailbox unavailable',
								);
								
				//echo '<pre>$data'; print_r($data); die;
				if($_SERVER['HTTP_HOST'] == "localhost"){
					$data['resend_mail_status'] = array('Sent');
				}else{
					$data['resend_mail_status'] = array('Error');	
				}				
					
				
				$this->db->limit(1);
				$this->db->order_by('id','desc');
				$this->db->select(array('id','file_name','channel_name','created','template_id'));
				$this->db->group_by('channel_name');
				$channels = $this->query_model->getBySpecific('tbl_bulk_email_channels','campaign_id',$campaign_detail->id);
				
				if(!empty($channels)){
					
					$data['channel'] = $channels[0];
					
					$this->db->select(array('id','title'));
					$data['template'] = $this->query_model->getBySpecific('tbl_bulk_email_templates','id',$data['channel']->template_id);
					
					$this->cron_get_sent_email_status('view_campaign_page', $email_campaign_id);
					
					$this->db->select(array('id','email','first_name','last_name','status','status_name','date_sent','date_opened','date_clicked','error_message'));
					$email_addresses = $this->query_model->getBySpecific('tbl_bulk_email_addresses','channel_id',$channels[0]->id);
					
					
					$this->db->limit(1);
					$this->db->select(array('id'));
					$this->db->where('status','Error');
					$data['resend_email_addresses'] = $this->query_model->getBySpecific('tbl_bulk_email_addresses','channel_id',$channels[0]->id);
					
					$data['email_addresses'] = $email_addresses;
					
					$this->db->group_by('event_type');
					$this->db->limit(1);
					$this->db->where('event_type !=','');
					$mail_status = $this->query_model->getBySpecific('tbl_bulk_email_addresses','channel_id',$data['channel']->id);
					//echo '<pre>$mail_status'; print_r($mail_status); die;
					$data['is_email_ids_sent'] = !empty($mail_status) ? 1: 0;
					
				}
			}
			
			
			$this->load->view("admin/bulk_email_campaign_view", $data);
		}
		
		
	}
}

public function generateChannelName(){
	$prefix = "channel_";
	$uniqueIdentifier = uniqid();
	$timestamp = date("YmdHis");
	$channelName = $prefix . $uniqueIdentifier . $timestamp;
	
	return $channelName;
}


public function import_emails_csv($request_type = "add",$request_data = array()){
	
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$email_template_id = (isset($request_data['email_template_id']) && !empty($request_data['email_template_id'])) ? $request_data['email_template_id'] : '';
	$email_campaign_id = (isset($request_data['email_campaign_id']) && !empty($request_data['email_campaign_id'])) ? $request_data['email_campaign_id'] : '';
	$from_email_address = (isset($request_data['from_email_address']) && !empty($request_data['from_email_address'])) ? $request_data['from_email_address'] : '';
	
	if(!empty($email_template_id) && !empty($email_campaign_id)){
		
		if(isset($_FILES['importCsv']['name']) && !empty($_FILES['importCsv']['name'])){
			
				$_FILES['importCsv']['name'] = time().'~'.$_FILES['importCsv']['name'];
				
				$file_name = $_FILES['importCsv']['name'];
				
				$ext = pathinfo($file_name, PATHINFO_EXTENSION);
				
				$allowedExt = array('csv');
				if(in_array($ext, $allowedExt)){
					
					if(is_uploaded_file($_FILES['importCsv']['tmp_name'])) {
						$sourcePath = $_FILES['importCsv']['tmp_name'];
						
						$targetPath = "upload/importCsv/".$_FILES['importCsv']['name'];
						
						if(move_uploaded_file($sourcePath,$targetPath)) {
							$csv_file = "upload/importCsv/".$_FILES['importCsv']['name'];
							$n = 1;
							$channel_id = 0;
							$is_csv_records = 0;
							if (($handle = fopen($csv_file, "r")) !== FALSE) {
								
								while (($row = fgetcsv($handle, 1000, ",")) !== FALSE) {
									
									if(isset($row[0]) && !empty($row[0]) && strtolower(strtoupper($row[0])) != "email"){
										
										if($n == 1){
											
											$is_csv_records = 1;
											
											$this->db->select(array('id','channel_name'));
											$this->db->where('template_id',$email_template_id);
											$channel_exit = $this->query_model->getBySpecific('tbl_bulk_email_channels','campaign_id',$email_campaign_id);
											
											/*if(!empty($channel_exit)){
												
											}else{*/
												
												$host_name = explode('.',$_SERVER['HTTP_HOST']);
												$host_name = (isset($host_name[0])) ? $host_name[0] : '';
												
												$channelDataArr = array();
												$channelDataArr['campaign_id'] = $email_campaign_id;
												$channelDataArr['template_id'] = $email_template_id;
												$channelDataArr['from_email_address'] = $from_email_address;
												$channelDataArr['file_name'] = $file_name;
												$channelDataArr['file_type'] = 'csv';
												$channelDataArr['channel_name'] = $host_name.'-channel'.'~'.$email_campaign_id.'.'.$email_template_id;
												$channelDataArr['created'] = date('Y-m-d h:i:s');
												$channelDataArr['updated'] = date('Y-m-d h:i:s');
												
												$this->query_model->insertData('tbl_bulk_email_channels', $channelDataArr);
												
												$channel_id = $this->db->insert_id();
											//}
										
										}
											
											/*$this->db->where("created",$importDataArr['created']);
											$this->db->where('is_imported',0);
											$existRecord = $this->query_model->getbySpecific('tbl_bulk_email_addresses','email',$importDataArr['email']);
											*/
											
											//if(empty($existRecord)){
												
												$importDataArr = array();
												$importDataArr['email'] = (isset($row[0]) && !empty($row[0])) ? $row[0] : '';
												$importDataArr['first_name'] = (isset($row[1]) && !empty($row[1])) ? $row[1] : '';
												$importDataArr['last_name'] = (isset($row[2]) && !empty($row[2])) ? $row[2] : '';
												$importDataArr['channel_id'] = $channel_id;
												$importDataArr['created'] = date('Y-m-d h:i:s');
												$importDataArr['last_updated_date'] = date('Y-m-d',strtotime('-1 day'));
												
												
												$this->query_model->insertData('tbl_bulk_email_addresses', $importDataArr);
											//}
											
											
										
										$n++;
									}
								}
								
								
								if($is_csv_records == 1){
									
									$requestData = array(
														'channel_id' => $channel_id
													);
									
									$this->load->model("elastic_mail_model");
									$request_result = $this->elastic_mail_model->requestSparkPostApi('send_campaign_bulk_emails',$requestData);
									
									
											
								/*	if(isset($request_result['response']) && $request_result['response'] == 1){
										
										if(isset($request_result['transaction_id']) && !empty($request_result['transaction_id'])){
											
											
											
										//	echo $channel_id; die;
										}
									}*/
								}
							}
						}
					}
				}
				
			}
		}
		
		
}


public function cron_get_sent_email_status($request_type = "",$email_campaign_id = ""){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$end_date = ($request_type == "view_campaign_page") ? '-1 day' : '-1 month';
	
	$this->db->order_by('id','desc');
	$this->db->select('id');
	//$this->db->where("DATE_FORMAT(last_cron_runned,'%Y-%m-%d') < ", date('Y-m-d'));
	if(!empty($email_campaign_id)){
		$this->db->where('id',$email_campaign_id);
	}
	$this->db->where("DATE_FORMAT(created,'%Y-%m-%d') >= ", date('Y-m-d', strtotime($end_date)));
	$all_campaigns = $this->query_model->getBySpecific('tbl_bulk_email_campaigns','published',1);
	
	if(!empty($all_campaigns)){
		foreach($all_campaigns as $campaign){
			
			$this->db->select(array('id','channel_name'));
			$channel_records = $this->query_model->getBySpecific('tbl_bulk_email_channels','campaign_id',$campaign->id);
			
			if(!empty($channel_records)){
				foreach($channel_records as $channel_record){
					
					$requestData = array('channel_name'=>$channel_record->channel_name,'channel_id'=>$channel_record->id);
					$this->elastic_mail_model->requestSparkPostApi('get_sent_email_status',$requestData);
					
					
					//echo '<br/> updated channel id=>'.$channel_record->id;
				}
			}
			
			
		}
	}
	
}


public function ajax_resend_multi_emails_popup(){
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		if(isset($_POST['action_type']) && $_POST['action_type'] == "resend_mails"){
			
			$action_type = $_POST['action_type'];
			$channel_id = isset($_POST['item_id']) ? $_POST['item_id'] : '';
			$selected_email_list = (isset($_POST['selected_email_list']) && !empty($_POST['selected_email_list'])) ? explode(',',$_POST['selected_email_list']) : '';
			
			$this->db->select(array('id','email'));
			$this->db->where_in('id',$selected_email_list);
			$mail_records = $this->query_model->getBySpecific('tbl_bulk_email_addresses','channel_id',$channel_id);
			
			$records = compact('action_type','channel_id','selected_email_list','mail_records');
			
			$this->load->view("admin/ajax_resend_multi_emails_popup", $records);
			
			
		}
	}
}


public function ajax_resend_bulk_mails(){
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		
		$result = array();
		$result['res'] = 0;
		
		if(isset($_POST['action']) && $_POST['action'] == "resend_multi_mail"){
			
			$this->load->model("elastic_mail_model");
			
			if(isset($_POST['formData']) && !empty($_POST['formData'])){
				parse_str($_POST['formData'], $searcharray);
				
				$email_address = (isset($searcharray['email_address']) && !empty($searcharray['email_address'])) ? $searcharray['email_address'] : '';
				$channel_id = (isset($searcharray['channel_id']) && !empty($searcharray['channel_id'])) ? $searcharray['channel_id'] : '';
			}else{
				$email_address_id = (isset($_POST['email_address_id']) && !empty($_POST['email_address_id'])) ? $_POST['email_address_id'] : '';
				$email_address_email = (isset($_POST['email_address']) && !empty($_POST['email_address'])) ? $_POST['email_address'] : '';
				$channel_id = (isset($_POST['channel_id']) && !empty($_POST['channel_id'])) ? $_POST['channel_id'] : '';
				
				$email_address = array($email_address_id=> $email_address_email);
			}
			if(!empty($email_address) && !empty($channel_id)){
				
				$requestData = array(
									'channel_id' => $channel_id,
									'email_address_ids' => $email_address
								);
				
				
				$request_result = $this->elastic_mail_model->requestSparkPostApi('resend_campaign_email',$requestData);
				
				$result['res'] = 1;
			}else{
				$result['res'] = 2;
			}
		}
		
		echo json_encode($result); die;
	}
}

}