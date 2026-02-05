<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once 'vendor/sparkpost_autoload.php';

use SparkPost\SparkPost;
use GuzzleHttp\Client;
use Http\Adapter\Guzzle6\Client as GuzzleAdapter;

class Twilio_smsflow extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model("sparkpost_mail_model");
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		if($twilio_chat_api_is_active == 0){
			redirect('/admin');
		}
		
	}
	
	public function index(){
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');

		if(!empty($is_logged_in) && $is_logged_in == true){
				$data['title'] = 'SMS Flows';
				$data['link_type'] = 'twilio_smsflow';
				
				$this->db->select(array('twilio_sms_flow_type','multi_twilio_check','type'));
				$data['twilio_chat_api'] = $this->query_model->getByTable('tbl_twilio_chat_api');
				
				$this->db->where('id',1);
				$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
			
				
				$show_multi_flows = 1;
				$data['selected_location_id'] = (isset($_GET['location']) && !empty($_GET['location'])) ? $_GET['location'] : '';
				
				if($data['twilio_chat_api'][0]->type == 1){
					
					if($data['twilio_chat_api'][0]->multi_twilio_check == 1 && $data['multi_location'][0]->field_value == 1){
						
						$show_multi_flows = !empty($data['selected_location_id']) ? 1 : 0;
						
						$this->db->select(array('id','name','slug'));
						$this->db->where("published", 1);
						$this->db->where("location_type", 'regular_link');
						$this->db->order_by('pos', 'asc');
						$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
						
						if(!empty($data['allLocations'])){
							$this->db->where('page_url !=','appointment_calendar_sms');
							$this->db->where('sms_flow_type',$data['twilio_chat_api'][0]->twilio_sms_flow_type);
							$this->db->where('location_id',0);
							$main_twilio_sms_flows = $this->query_model->getByTable('twilio_sms_flows');
							
							if(!empty($main_twilio_sms_flows)){
								
								foreach($data['allLocations'] as $location){
									$record_exists = $this->query_model->getBySpecific('twilio_sms_flows','location_id',$location->id);
									
									if(empty($record_exists)){
										
										foreach($main_twilio_sms_flows as $main_twilio_sms_flow){
											$smsFlowArr = array();
											foreach($main_twilio_sms_flow as $key => $val){
												
												if($key == "id"){
													unset($key);
												}elseif($key == "location_id"){
													$smsFlowArr[$key] = $location->id;
												}elseif($key == "created"){
													$smsFlowArr[$key] = date('Y-m-d H:i:s');
												}else{
													$smsFlowArr[$key] = $val;
												}
											}
											
											$this->query_model->insertData('twilio_sms_flows', $smsFlowArr);
											$duplicate_sms_flow_id = $this->db->insert_id();
											
											$tables = array('tbl_twilio_sms_templates','twilio_sms_options_templates');
											foreach($tables as $table_name){
												
												/*if($table_name == "tbl_twilio_sms_templates"){
													$this->db->where('template_type !=','paid_trial_template');
													$this->db->where('template_type !=','free_trial_template');
													$this->db->where('template_type !=','admin_sms_template');
													$this->db->where('template_type !=','admin_trialoffer_sms_template');
												}*/
												
												$records = $this->query_model->getbySpecific($table_name,'sms_flow_id', $main_twilio_sms_flow->id);
												//echo '<pre>records'; print_r($records); die;
												if(!empty($records)){
													foreach($records as $record){
														$dataArr = array();
															
														foreach($record as $key => $val){
															if($key == "id"){
																unset($key);
															}elseif($key == "sms_flow_id"){
																$dataArr[$key] = $duplicate_sms_flow_id;
															}elseif($key == "location_id"){
																$dataArr[$key] = $location->id;
															}elseif($key == "created"){
																$dataArr[$key] = date('Y-m-d H:i:s');
															}else{
																$dataArr[$key] = $val;
															}
														}
														
														$this->query_model->insertData($table_name, $dataArr);
													}
													
												}
											}
											
										}
										
										
									}
									//die('passs');
								}
							}
							
						}
						//$this->load->view("admin/twilio_sms_flows", $data);
						
					}
					
					$data['show_multi_flows'] = $show_multi_flows;
					
						$data['template_types'] = array();
						$sms_template_limit = $this->query_model->getTwilioSmsTemplateLimit();
						for($i = 1; $i <= $sms_template_limit; $i++){
							$data['template_types']['day_'.$i] = 'Day '.$i;
						}
						$data['template_types']['paid_trial_template'] = 'Paid Trial Template';
						$data['template_types']['free_trial_template'] = 'Free Trial Template';
						$data['template_types']['admin_sms_template'] = 'Admin SMS Template';
						$data['template_types']['admin_trialoffer_sms_template'] = 'Admin Paid/Free SMS Template';
						
						
						$data['calendar_template_types'] = array('sent_immediately'=>'Sent Immediately','before_24_hours'=>'Before 24 Hours', 'before_1_hour' => 'Before 1 Hour', 'cancel_event' => 'Cancel Event', 'reschedule_event' => 'Reschedule Event');
						
						
						
						
						//$this->db->where('page_url !=','appointment_calendar_sms');
						if($data['twilio_chat_api'][0]->multi_twilio_check == 1 && $data['multi_location'][0]->field_value == 1 && $show_multi_flows == 1){
							$this->db->where('location_id',$data['selected_location_id']);
						}
						$this->db->where('sms_flow_type',$data['twilio_chat_api'][0]->twilio_sms_flow_type);
						$twilio_sms_flows = $this->query_model->getByTable('twilio_sms_flows');
						
						$data['twilio_sms_flows'] = array();
						if(!empty($twilio_sms_flows)){
							foreach($twilio_sms_flows as $twilio_sms_flow){
								if($twilio_sms_flow->page_url != "appointment_calendar_sms"){
									$data['twilio_sms_flows'][$twilio_sms_flow->id] = $twilio_sms_flow;
								}
							}
						}
						//echo '<pre>'; print_r($data['twilio_sms_flows']); die;
						

						
						if(!empty($data['twilio_sms_flows'])){
							foreach($data['twilio_sms_flows'] as $twilio_sms_flow){
								//echo '<pre>twilio_sms_flow'; print_r($twilio_sms_flow); die;
								$this->db->order_by('convert (SUBSTRING(template_type, POSITION("_" IN template_type ) + 1 , LENGTH(template_type)), signed) ASC');
								$this->db->select(array('id','title','sms_flow_id','status','pos','created','template_type','send_sms_time','calendar_template_type'));
								$this->db->where('template_type !=','paid_trial_template');
								$this->db->where('template_type !=','free_trial_template');
								$this->db->where('template_type !=','admin_trialoffer_sms_template');
								$this->db->where('template_type !=','admin_sms_template');
								$this->db->where('template_type !=','cancel_event');
								$this->db->where('template_type !=','reschedule_event');
								
								$data['twilio_sms_templates']['days_template'][$twilio_sms_flow->id] = $this->query_model->getbySpecific('tbl_twilio_sms_templates', 'sms_flow_id',$twilio_sms_flow->id);
								
								if($twilio_sms_flow->page_url == "all_forms" || $twilio_sms_flow->page_url == "appointment_calendar_sms" ){
									
									$this->db->order_by('pos','ASC');
									$this->db->select(array('id','title','sms_flow_id','status','pos','created','template_type','calendar_template_type'));
									$this->db->where('sms_flow_id',$twilio_sms_flow->id);
									for($i = 1; $i <= $sms_template_limit; $i++){
										$this->db->where('template_type !=','day_'.$i);
									}
								//	$this->db->where('template_type','paid_trial_template');
								//	$this->db->or_where('template_type','admin_sms_template');
								//	$this->db->or_where('template_type','free_trial_template');
								//	$this->db->or_where('template_type','admin_trialoffer_sms_template');
									$data['twilio_sms_templates']['other_templates'][$twilio_sms_flow->id] = $this->query_model->getbySpecific('tbl_twilio_sms_templates', 'sms_flow_id',$twilio_sms_flow->id);
									
									//echo '<pre>'; print_r($data['twilio_sms_templates']['other_templates'][$twilio_sms_flow->id]); die;
								}
								
								
							}
						}
						
						//echo '<pre>'; print_r($data['twilio_sms_templates']); die;
						
						$this->db->where_in('type', ['trial_forms','program_forms']);
						$data['form_types'] = $this->query_model->getByTable('tbl_form_types');
						$data['form_types_list'] = array();
						if(!empty($data['form_types'])){
							foreach($data['form_types'] as $form_type){
								
								$data['pages_list'][$form_type->type] = $this->query_model->getAllPagesListForSmsFlows($form_type->id);
								$data['form_types_list'][$form_type->type] = $form_type->name;
								/*
								$this->db->order_by('id','ASC');
								$this->db->select(array('id','name'));
								$data['form_modules'][$form_type->type] = $this->query_model->getbySpecific('tbl_form_modules', 'form_type_id',$form_type->id);*/
							}
						}
						
						//echo '<prE>data'; print_r($data); die;
					
						
					
					
					$this->load->view("admin/twilio_sms_flows", $data);
			}
			
		}
	}
	
	
	
	
	public function edit_template(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if( $this->uri->segment(4) != NULL ){
				
				$data['title'] = "Edit: Sms Template";
				
				$data['times'] = $this->get_hours_range();
				$data['details'] = $this->query_model->getbySpecific('tbl_twilio_sms_templates','id', $this->uri->segment(4));
				$data['details'] = $data['details'][0];
				
				$data['options_templates'] = $this->query_model->getbySpecific('twilio_sms_options_templates','sms_flow_id', $data['details']->sms_flow_id);
				//echo '<pre>'; print_r($data['options_templates']); die;
				
				$this->db->select('twilio_sms_flow_type');
				$data['twilio_chat_api'] = $this->query_model->getByTable('tbl_twilio_chat_api');
				
				$data['optionsTemplatesArr'] = array();
				if(!empty($data['options_templates'])){
					foreach($data['options_templates'] as $options_template){
						$data['optionsTemplatesArr'][$options_template->option_type]['option_key'] = $options_template->option_key;
						$data['optionsTemplatesArr'][$options_template->option_type]['value'] = $options_template->value;
						$data['optionsTemplatesArr'][$options_template->option_type]['template'] = $options_template->template;
					}
				}
				
				
				if($data['details']->template_type != "paid_trial_template" && $data['details']->template_type != "free_trial_template" && $data['details']->template_type != "admin_sms_template" && $data['details']->template_type != "admin_trialoffer_sms_template"){
					$data['template_types'] = array();
					
					
					$sms_template_limit = $this->query_model->getTwilioSmsTemplateLimit();
					
					for($i = 1; $i <= $sms_template_limit; $i++){
						$data['template_types']['day_'.$i] = 'Day '.$i;
					}
				}else{
					if($data['details']->template_type == "paid_trial_template"){
						$data['template_types']['paid_trial_template'] = 'Paid Trial Template';
					}elseif($data['details']->template_type == "free_trial_template"){
						$data['template_types']['free_trial_template'] = 'Free Trial Template';
					}elseif($data['details']->template_type == "admin_sms_template"){
						$data['template_types']['admin_sms_template'] = 'Admin SMS Template';
					}elseif($data['details']->template_type == "admin_trialoffer_sms_template"){
						$data['template_types']['admin_trialoffer_sms_template'] = 'Admin Paid/Free SMS Template';
					}
				}
				
				//echo '<prE>data'; print_r($data); die;
				
				
				if(isset($_POST['update'])):
					
						$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
						$postData['msg_template'] = isset($_POST['msg_template']) ? trim($_POST['msg_template']) : '';
						$postData['created'] = date('Y-m-d h:i:s');
						$postData['sms_flow_id'] = (isset($_POST['sms_flow_id']) && !empty($_POST['sms_flow_id'])) ? $_POST['sms_flow_id'] : 0;
						$postData['send_sms_time'] = (isset($_POST['send_sms_time']) && !empty($_POST['send_sms_time'])) ? $_POST['send_sms_time'] : 0;
						$postData['template_type'] = (isset($_POST['template_type']) && !empty($_POST['template_type'])) ? $_POST['template_type'] : '';
						$this->query_model->updateData('tbl_twilio_sms_templates','id',$this->uri->segment(4), $postData);
						
						if(isset($_POST['template_options']) && !empty($_POST['template_options'])){
							
							foreach($_POST['template_options'] as $key => $option){
								//echo '<pre>options'; print_r($options); die;
								$sms_flow_id = $postData['sms_flow_id'];
								$this->db->where('sms_flow_id',$sms_flow_id);
								$exit_option = $this->query_model->getBySpecific('twilio_sms_options_templates','option_type',$key);
								
								$optionData = array();
								$optionData['option_type'] = $key;
								$optionData['option_key'] = isset($option['option_key']) ? trim($option['option_key']) : '';
								$optionData['value'] = isset($option['value']) ? trim($option['value']) : '';
								$optionData['template'] = $option['template'];
								$optionData['sms_flow_id'] = $sms_flow_id;
								
								if(!empty($optionData['option_key'])){
									if(!empty($exit_option)){
										$this->query_model->updateData('twilio_sms_options_templates', 'id',$exit_option[0]->id, $optionData);
									}else{
										$this->query_model->insertData('twilio_sms_options_templates',$optionData);
									}
								}
								
							}
						}
						
						$is_redirect = $this->query_model->redirctTwilioSmsFlowMultiLoc($data['details']->location_id);
							
						if($is_redirect == 1){
							redirect("admin/twilio_smsflow?location=".$data['details']->location_id."#sms_flow_".$postData['sms_flow_id']);
						}else{
							redirect("admin/twilio_smsflow#sms_flow_".$postData['sms_flow_id']);
						}
				
						
				endif;		
				
				$this->load->view("admin/twilio_sms_edit_template", $data);
				
			}else{
				
				redirect($this->index());
			}
		}else{
		redirect("admin/login");
		}
	}
	
public function add_template(){
		
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
		$data['title'] = "Add: Sms Template";
		$data['template_types'] = array();
		
		$data['times'] = $this->get_hours_range();
		
		$template_types_arr = array();
		
		$sms_template_limit = $this->query_model->getTwilioSmsTemplateLimit();
		
		for($i = 1; $i <= $sms_template_limit; $i++){
			$template_types_arr['day_'.$i] = 'Day '.$i;
		}
		//$template_types_arr['paid_trial_template'] = 'Paid Trial Template';
		//$template_types_arr['admin_sms_template'] = 'Admin SMS Template';
		
		$sparkpost_flow_id = $this->uri->segment(4);
		
		$this->db->where('template_type !=','');
		$this->db->select(array('template_type'));
		$template_type_groups = $this->query_model->getBySpecific('tbl_twilio_sms_templates','sms_flow_id',$sparkpost_flow_id);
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
			
				//echo '<pre>POST'; print_R($_POST); die;
				$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
				$postData['msg_template'] = isset($_POST['msg_template']) ? trim($_POST['msg_template']) : '';
				$postData['sms_flow_id'] = (isset($_POST['sms_flow_id']) && !empty($_POST['sms_flow_id'])) ? $_POST['sms_flow_id'] : 0;
				$postData['send_sms_time'] = (isset($_POST['send_sms_time']) && !empty($_POST['send_sms_time'])) ? $_POST['send_sms_time'] : 0;
				$postData['template_type'] = (isset($_POST['template_type']) && !empty($_POST['template_type'])) ? $_POST['template_type'] : '';
				$postData['created'] = date('Y-m-d h:i:s');
				$postData['status'] = 1;
				$postData['location_id'] = (isset($_GET['location']) && !empty($_GET['location'])) ? $_GET['location'] : 0;
				
				$this->query_model->insertData('tbl_twilio_sms_templates', $postData);
				$insert_template_id = $this->db->insert_id();
				
				//$this->addTemplateToSparkPostApi($insert_template_id);
				
				$is_redirect = $this->query_model->redirctTwilioSmsFlowMultiLoc($postData['location_id']);
					
				if($is_redirect == 1){
					redirect("admin/twilio_smsflow?location=".$postData['location_id']."#sms_flow_".$postData['sms_flow_id']);
				}else{
					redirect("admin/twilio_smsflow#sms_flow_".$postData['sms_flow_id']);
				}
				
			endif;
			$this->load->view("admin/twilio_sms_add_template", $data);
		
		}else{
		redirect("admin/login");
		}
	}
	
	public function ajax_update_flow_title(){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		$flow_id = (isset($_POST['flow_id']) && !empty($_POST['flow_id'])) ? $_POST['flow_id'] : '';
		$title = (isset($_POST['title']) && !empty($_POST['title'])) ? $_POST['title'] : '';
		
		if(!empty($action) && !empty($flow_id) && !empty($title)){
			$updateData = array();
			$updateData['title'] = $title;
			$this->query_model->updateData('twilio_sms_flows','id',$flow_id, $updateData);
		}
		
		echo 1;
	}
	
	
	public function ajax_update_flow_page_url(){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		$flow_id = (isset($_POST['flow_id']) && !empty($_POST['flow_id'])) ? $_POST['flow_id'] : '';
		$page_url = (isset($_POST['page_url']) && !empty($_POST['page_url'])) ? $_POST['page_url'] : '';
		
		if(!empty($action) && !empty($flow_id) && !empty($page_url)){
			
			$pageUrl = explode('~',$page_url);
			$action_id = '';
			if(isset($pageUrl[1]) && isset($pageUrl[2])){
				$newpage_url = $pageUrl[0].'~'.$pageUrl[1];
				$action_id = $pageUrl[2];
			}else{
				$newpage_url = $pageUrl[0];
			}
			
			
			$updateData = array();
			$updateData['page_url'] = $newpage_url;
			$updateData['action_id'] = $action_id;
			$this->query_model->updateData('twilio_sms_flows','id',$flow_id, $updateData);
		}
		
		echo 1;
	}
	
	public function duplicate_form(){
		
		parse_str($_POST['formData'], $searcharray);
		//echo '<prE>searcharray'; print_r($searcharray); die;
		$_POST = $searcharray;
		
		$item_id =  (isset($_POST['item_id']) && !empty($_POST['item_id'])) ? $_POST['item_id'] : '';
		$table_name =  (isset($_POST['table_name']) && !empty($_POST['table_name'])) ? $_POST['table_name'] : '';
		$action =  (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		if(isset($action) && $action == "duplicate_record"){
			
			if(isset($item_id) && !empty($item_id) ){
				
				$details = $this->query_model->getbySpecific($table_name,'id', $item_id);
				if(!empty($details)){
					
					$postData  = array();
					unset($details[0]->id);
					
					$title = (isset($_POST['title']) && !empty($_POST['title'])) ? $_POST['title'] : '';
					$title = !empty($title) ? $title : $details[0]->title;
					$postData['title'] = trim($title);
					//echo $title; die;
					foreach($details[0] as $key => $detail){
						if($key == "title"){
							if($detail == $title){
								$postData[$key] = $title .' Duplicate';
							}
						}elseif($key == "page_url"){
							if($title == "Appointment Calendar SMS"){
								$postData[$key] = 'appointment_calendar_sms';
							}
						}else{
							$postData[$key] = $detail;
						}
						
					}
					
					if($table_name == "tbl_twilio_sms_templates"){
						
						$this->db->where("sms_flow_id",$details[0]->sms_flow_id);
						$this->db->where("template_type !=","paid_trial_template");
						$this->db->where("template_type !=","free_trial_template");
						$this->db->where("template_type !=","admin_sms_template");
						$this->db->where("template_type !=","admin_trialoffer_sms_template");
						$this->db->order_by('convert (SUBSTRING(template_type, POSITION("_" IN template_type ) + 1 , LENGTH(template_type)), signed) DESC');
						$this->db->limit(1);
						$current_twilio_msg_template = $this->query_model->getByTable('tbl_twilio_sms_templates');
						
						if(!empty($current_twilio_msg_template)){
							$next_day = str_replace('day_','',$current_twilio_msg_template[0]->template_type);
							$next_day = $next_day + 1;
							$postData['template_type'] = 'day_'.$next_day;
						}
					}
				
					$this->query_model->insertData($table_name, $postData);
					$duplicate_id = $this->db->insert_id();
					
					if($table_name == "twilio_sms_flows"){
						
						
						// saving  code other tables
						$tables = array('tbl_twilio_sms_templates','twilio_sms_options_templates');
						foreach($tables as $table_name){
							if($table_name == "tbl_twilio_sms_templates"){
								$this->db->where('template_type !=','paid_trial_template');
								$this->db->where('template_type !=','free_trial_template');
								$this->db->where('template_type !=','admin_sms_template');
								$this->db->where('template_type !=','admin_trialoffer_sms_template');
							}
							$records = $this->query_model->getbySpecific($table_name,'sms_flow_id', $item_id);
							
							if(!empty($records)){
								foreach($records as $record){
									$dataArr = array();
										
									foreach($record as $key => $val){
										if($key == "id"){
											unset($key);
										}elseif($key == "sms_flow_id"){
											$dataArr[$key] = $duplicate_id;
										}else{
											$dataArr[$key] = $val;
										}
									}
									
									$this->query_model->insertData($table_name, $dataArr);
									$template_duplicate_id = $this->db->insert_id();
									
								}
								
							}
						}
						
					}
					
				}
				
			}
		}
		
		echo 1;
		//redirect("admin/".$this->controller_name);
		
	}
	
	
	public function addTemplateToSparkPostApi($template_duplicate_id){
		
									
		$template_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_templates','id',$template_duplicate_id);
		
		if(!empty($template_detail)){
			$flow_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_flows','id',$template_detail[0]->mail_flow_id);
			
			if(!empty($flow_detail)){
				
				$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($template_detail[0]->subject);
				$mail_template = $this->query_model->replaceSparkpostEmailVaribles($template_detail[0]->description);
								
				$requestData = array(
									'title'=>$flow_detail[0]->title.' ~ '. $template_detail[0]->title,
									'subject'=>$mail_subject,
									'description'=>$mail_template
								);
			
				
				$request_result = $this->sparkpost_mail_model->requestSparkPostApi('add_template',$requestData);
				
				if(isset($request_result['response']) && $request_result['response'] == 1){
					
					if(isset($request_result['template_id']) && !empty($request_result['template_id'])){
						$updateData = array();
						$updateData['template_id'] = $request_result['template_id'];
						
						$this->query_model->updateData('tbl_sparkpost_mail_templates','id',$template_duplicate_id, $updateData);
					}
				}
				
				
			}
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

public function ajax_update_sms_flow_type(){
	
	$twilio_sms_flow_type = (isset($_POST['twilio_sms_flow_type']) && !empty($_POST['twilio_sms_flow_type'])) ? $_POST['twilio_sms_flow_type'] : '';
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	
	if(!empty($twilio_sms_flow_type) && $action == "update_sms_flow_type"){
		
		$updateData = array();
		$updateData['twilio_sms_flow_type'] = $twilio_sms_flow_type;
		
		$this->query_model->updateData('tbl_twilio_chat_api','id',1, $updateData);
	}
	
	echo 1; exit();
	
}


public function edit_calendar_sms_template(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if( $this->uri->segment(4) != NULL ){
				
				$data['title'] = "Edit: Sms Template";
				
				//$data['times'] = $this->get_hours_range();
				$data['details'] = $this->query_model->getbySpecific('tbl_twilio_sms_templates','id', $this->uri->segment(4));
				$data['details'] = $data['details'][0];
				
				$this->db->select('twilio_sms_flow_type');
				$data['twilio_chat_api'] = $this->query_model->getByTable('tbl_twilio_chat_api');
				
				$data['template_types'] = array('sent_immediately'=>'Sent Immediately','before_24_hours'=>'Before 24 Hours', 'before_1_hour' => 'Before 1 Hour', 'cancel_event' => 'Cancel Event', 'reschedule_event' => 'Reschedule Event');
				
				
				if(isset($_POST['update'])):
					//echo '<pre>postData'; print_r($_POST); die;
						$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
						$postData['msg_template'] = isset($_POST['msg_template']) ? trim($_POST['msg_template']) : '';
						$postData['admin_msg_template'] = isset($_POST['admin_msg_template']) ? trim($_POST['admin_msg_template']) : '';
						$postData['created'] = date('Y-m-d h:i:s');
						$postData['sms_flow_id'] = (isset($_POST['sms_flow_id']) && !empty($_POST['sms_flow_id'])) ? $_POST['sms_flow_id'] : 0;
						$postData['send_sms_time'] = (isset($_POST['send_sms_time']) && !empty($_POST['send_sms_time'])) ? $_POST['send_sms_time'] : 0;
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
						
						$this->query_model->updateData('tbl_twilio_sms_templates','id',$this->uri->segment(4), $postData);
						
						redirect("admin/appointment-calendar/flows#sms_flow_".$postData['sms_flow_id']);
				endif;		
				
				$this->load->view("admin/twilio_calendar_sms_edit_template", $data);
				
			}else{
				redirect($this->index());
			}
		}else{
		redirect("admin/login");
		}
	}
	
}