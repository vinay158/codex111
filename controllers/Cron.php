<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once 'vendor/sparkpost_autoload.php';

use SparkPost\SparkPost;
use GuzzleHttp\Client;
use Http\Adapter\Guzzle6\Client as GuzzleAdapter;

class Cron extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		
		$this->load->model("elastic_mail_model");
		$this->load->model("sparkpost_mail_model");
		$this->load->model("nylas_calendar_model");
		
	}
	

	public function index(){
		
		$apiResponse = array();
		$apiResponse['sparkpost_api'] = 0;
		$apiResponse['elastic_email_api'] = 0;
		$apiResponse['twilio_chat_api'] = 0;
		$apiResponse['nylas_calendar_api'] = 0;
		$apiResponse['dojo_calendar_api'] = 0;
		
		//$this->remove_session_files();
		//$this->remove_spam_leads();
		
		//$this->cron_for_facebook_reviews();
		
		
		
	//	echo '<br/>***************** <b>Cron for Sparkpost Email Flow</b> ********************** <br/><br/>';
		
		$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
		
		if(!empty($sparkPostDetail)){
			
			if($sparkPostDetail[0]->type == 1 && !empty($sparkPostDetail[0]->api_key)){
				
				$apiResponse['sparkpost_api'] = 1;
				
				$this->cron_for_sparkpost_email_flow();
				
			}
		}
		
		$elasticEmailDetail = $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		
		if(!empty($elasticEmailDetail)){
			
			if($elasticEmailDetail[0]->type == 1 && !empty($elasticEmailDetail[0]->api_key)){
				
				$apiResponse['elastic_email_api'] = 1;
				
				$this->cron_for_sparkpost_email_flow();
				
			}
		}
		
		
		
		//echo '<br/><br/><br/>***************** <b>Cron for Twilio SMS Flow </b> ********************** <br/><br/>';
		
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
		
		if(!empty($twilioChatApi)){
			
			if($twilioChatApi[0]->type == 1 && !empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token)){
				
				$apiResponse['twilio_chat_api'] = 1;
				
				$this->cron_for_twilio_sms_flow_msgs();
				$this->cron_send_twilio_campaign_bulk_sms();
				
			}
		}
		
		/*$this->db->select(array('type'));
		$dojoCalendarDetail = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
		
		if(!empty($dojoCalendarDetail)){
			
			if($dojoCalendarDetail[0]->type == 1 ){
				
				$apiResponse['dojo_calendar_api'] = 1;
				
				//$this->cron_for_sparkpost_calendar_mail();
				//$this->cron_for_twilio_calendar_sms();
				
				$this->cron_for_dojo_calendar_appoitment_mail();
				$this->cron_for_dojo_calendar_appoitment_twilio_sms();
				
				
			}
		}
		
		$nylasCalendarDetail = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
		
		if(!empty($nylasCalendarDetail)){
			
			if($nylasCalendarDetail[0]->type == 1 && !empty($nylasCalendarDetail[0]->client_id) && !empty($nylasCalendarDetail[0]->client_secret)){
				
				$apiResponse['nylas_calendar_api'] = 1;
				
				//$this->cron_for_sparkpost_calendar_mail();
				//$this->cron_for_twilio_calendar_sms();
				
				$this->cron_for_dojo_calendar_appoitment_mail();
				$this->cron_for_dojo_calendar_appoitment_twilio_sms();
				
				$this->cron_for_update_nylas_scheduler_pages();
				
				//$this->save_nylas_calendar_event();
				
				$this->nylas_create_webhook();
				
			}
		}*/
		
		if($apiResponse['elastic_email_api'] == 0){
			echo 'Elastic Email Api is not active or configuration issue <br/>';
		}
		
		if($apiResponse['sparkpost_api'] == 0){
			echo 'SparkPost Email Api is not active or configuration issue <br/>';
		}
		
		if($apiResponse['twilio_chat_api'] == 0){
			echo 'Twilio chat Api is not active or configuration issue';
		}
		
		if($apiResponse['nylas_calendar_api'] == 0){
			echo 'Nylas calendar Api is not active or configuration issue';
		}
		
		if($apiResponse['dojo_calendar_api'] == 0){
			echo 'Dojo calendar Api is not active or configuration issue';
		}
		
	}
	
	

public function cron_for_sparkpost_email_flow(){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$check_active_email_api = $this->query_model->checkActiveEmailApi();
	
	$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
		
	$template_table_name = (isset($check_active_email_api['template_table_name']) && !empty($check_active_email_api['template_table_name'])) ? $check_active_email_api['template_table_name'] : '';
	
	$active_api = (isset($check_active_email_api['active_api']) && !empty($check_active_email_api['active_api'])) ? $check_active_email_api['active_api'] : '';
	
	$sparkpost_calendar_flow = $this->query_model->getBySpecific($flow_table_name,'is_calendar_flow',1);
	
	$this->db->order_by('id','desc');
	if(!empty($sparkpost_calendar_flow)){
		$this->db->where('mail_flow_id !=',$sparkpost_calendar_flow[0]->id);
	}
	$this->db->where('email_api',$active_api);
	$sparkpost_users = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','is_stop_mail',0);
	//echo '<pre>'; print_r($sparkpost_users); die;
	if(!empty($sparkpost_users)){
		
		foreach($sparkpost_users as $sparkpost_user){
			
			if($sparkpost_user->email_flows_status == "pending" && $sparkpost_user->mail_template_type != "paid_trial_purchased" && $sparkpost_user->mail_template_type != "free_trial_purchased"){
				
				$last_mail_template_type = $sparkpost_user->mail_template_type;
				
				/*$current_mail_template_type = str_replace('day_','',$last_mail_template_type);
				$current_mail_template_type_number = $current_mail_template_type + 1;
				$current_mail_template_type = 'day_'.$current_mail_template_type_number;
				echo '<pre>current_mail_template_type'; print_r($current_mail_template_type); die;*/
				
				$this->db->where("mail_flow_id",$sparkpost_user->mail_flow_id);
				$this->db->where("status",1);
				$this->db->where("template_type !=","paid_trial_purchased");
				$this->db->where("template_type !=","free_trial_purchased");
				$this->db->where("template_type >",$last_mail_template_type);
				$this->db->order_by('template_type','asc');
				$this->db->limit(1);
				$current_sparkpost_mail_template = $this->query_model->getByTable($template_table_name);
				
				if(!empty($current_sparkpost_mail_template)){
					
					$current_mail_template_type_number = str_replace('day_','',$current_sparkpost_mail_template[0]->template_type);
					$current_mail_template_type = $current_sparkpost_mail_template[0]->template_type;
					
					if($current_mail_template_type_number <= 6){
					
						/*$this->db->where("mail_flow_id",$sparkpost_user->mail_flow_id);
						$this->db->where("template_type",$current_mail_template_type);
						$this->db->where("template_type !=","paid_trial_purchased");
						$current_sparkpost_mail_template = $this->query_model->getByTable('tbl_sparkpost_mail_templates');*/
						//echo '<pre>sparkpost_mail_templates'; print_r($current_sparkpost_mail_template); die;
						
						$this->db->select(array('id','mail_flow_id','template_type'));
						$this->db->where("status",1);
						$this->db->where("mail_flow_id",$sparkpost_user->mail_flow_id);
						$this->db->where("template_type !=","paid_trial_purchased");
						$this->db->where("template_type !=","free_trial_purchased");
						$this->db->order_by('template_type','desc');
						$this->db->limit(1);
						$last_email_flow = $this->query_model->getByTable($template_table_name);
						
						
						if(!empty($current_sparkpost_mail_template)){
							
							$next_day_number = $current_mail_template_type_number - 1;
							
							$next_msg_created_date = date('Y-m-d',strtotime($sparkpost_user->created. " + $next_day_number days"));
							$current_date = date('Y-m-d');
							
							$start_sms_time = $current_sparkpost_mail_template[0]->send_email_time;
							$end_sms_time = date('H:i', strtotime($current_sparkpost_mail_template[0]->send_email_time . "+ 1 hour"));
							$current_time = date("H:i");
							
							//echo $start_sms_time.'==>'.$end_sms_time.'==>'.$current_time; 
							//echo $next_msg_created_date.'==>'.$current_date; die;
							
							if($next_msg_created_date == $current_date && $start_sms_time <= $current_time &&  $end_sms_time >= $current_time ){
								
								
								$formData = array('name'=>$sparkpost_user->name,'email'=> $sparkpost_user->email,'location'=>'','last_name'=>'','phone'=>'','program'=>'','message'=>'');
								//echo '<pre>formData'; print_r($formData); die;
								
								$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($current_sparkpost_mail_template[0]->subject);
								$mail_template = $this->query_model->replaceSparkpostEmailVaribles($current_sparkpost_mail_template[0]->description);
								
								$requestData = array(
													'recipient_name' => $sparkpost_user->name,
													'recipient_email' => $sparkpost_user->email,
													'subject' => $mail_subject,
													'mail_template' => $mail_template,
													'mail_template_id' => $current_sparkpost_mail_template[0]->template_id,
													'template_id' => $current_sparkpost_mail_template[0]->id,
													'sparkpost_user_id' => $sparkpost_user->id,
													);
								//echo '<pre>requestData'; print_r($requestData); die;					
								if($check_active_email_api['active_api'] == "elastic_mail"){
									
									$request_result = $this->elastic_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
								}else{
									
									$request_result = $this->sparkpost_mail_model->requestSparkPostApi('send_email_by_template',$requestData);
								}
								
								
								//echo '<pre>request_result'; print_r($request_result); die;
								if(isset($request_result['response']) && $request_result['response'] == 1){
									
									if(isset($request_result['email_id']) && !empty($request_result['email_id'])){
										$insertData = array();
										$insertData['user_id'] = $sparkpost_user->id;
										$insertData['sent_email_id'] = $request_result['email_id'];
										$insertData['transaction_id'] = isset($request_result['transaction_id']) ? $request_result['transaction_id'] : '';
										$insertData['is_rejected_email'] = isset($request_result['is_rejected_email']) ? $request_result['is_rejected_email'] : 0;
										$insertData['is_accepted_email'] = isset($request_result['is_accepted_email']) ? $request_result['is_accepted_email'] : 1;
										$insertData['mail_flow_id'] = $sparkpost_user->mail_flow_id;
										$insertData['mail_template_type'] = $current_mail_template_type;
										$insertData['created'] = date('Y-m-d H:i:s');
										
										$this->query_model->insertData('tbl_sparkpost_sent_mails', $insertData);
									}
								}
								
								
								$updateData = array();
								if($current_sparkpost_mail_template[0]->template_type == $last_email_flow[0]->template_type){
									$updateData['email_flows_status']  = 'all_sent';
									$updateData['is_stop_mail']  = 1;
								}
								$updateData['mail_template_type']  = $current_mail_template_type;
								$updateData['last_updated_date']  = date('Y-m-d H:i:s');
								$this->query_model->update('tbl_sparkpost_mail_users', $sparkpost_user->id, $updateData);
								
								echo 'Successfully send email template for '.$current_sparkpost_mail_template[0]->title.' to user ID: '.$sparkpost_user->id.'<br/>';
								
							}
							//echo $next_msg_created_date.'===>'.$current_date; die;
						}
						//echo '<pre>sparkpost_mail_templates'; print_r($sparkpost_mail_templates); die;
						
					}
				}
				
				
				
				
			}
		}
		
		echo 'Successfully send email flows for users<br/>';
		
	}else{
		echo 'No any user record for send email flows. <br/>';
	}
	
} 
	
	
	
public function cron_for_twilio_sms_flow_msgs(){
	
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	$appointment_calendar_flow_id = '';
	if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
		
		if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
			$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
			$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','appointment_calendar_sms');
			
			$appointment_calendar_flow_id = !empty($twilio_sms_flows) ? $twilio_sms_flows[0]->id : '';
		}
	}
	
	$this->db->order_by('id','desc');
	$this->db->select(array('id','name','phone','sms_flows_status','chat_conversation_sid','sms_flow_id','msg_template_type','lead_created','location_id'));
	$this->db->where('sms_flows_status','pending');
	$this->db->where('conversation_type','user');
	//$this->db->where('calendar_event_id',null);
	if(!empty($appointment_calendar_flow_id)){
		$this->db->where('sms_flow_id !=',$appointment_calendar_flow_id);
	}
	
	if($twilioChatApi[0]->type == 1  && $twilioChatApi[0]->multi_twilio_check == 1){
		$this->db->where('location_id >',0);
	}else{
		$this->db->where('location_id',0);
	}
	$this->db->where('sms_flow_id !=',0);
	$twilio_users = $this->query_model->getBySpecific('twilio_sms_users','is_msg_sent_by_phone',0);
	//echo '<pre>twilio_users'; print_r($twilio_users); die;
	if(!empty($twilio_users)){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		foreach($twilio_users as $twilio_user){
			//echo '<pre>twilio_users'; print_r($twilio_user); die;
			$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($twilio_user->location_id);
			//echo '<pre>multi_twilio_result'; print_r($multi_twilio_result); die;
			if($twilio_user->sms_flows_status == "pending" && !empty($twilio_user->msg_template_type)){
				
				$last_msg_template_type = $twilio_user->msg_template_type;
				
				$this->db->where("sms_flow_id",$twilio_user->sms_flow_id);
				$this->db->where("status",1);
				$this->db->where("template_type !=","paid_trial_template");
				$this->db->where("template_type !=","free_trial_template");
				$this->db->where("template_type !=","admin_sms_template");
				$this->db->where("template_type !=","admin_trialoffer_sms_template");
				$this->db->where("template_type >",$last_msg_template_type);
				if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
					$this->db->where('location_id',$multi_twilio_result['location_id']);
				}else{
					$this->db->where('location_id',0);
				}
				$this->db->order_by('convert (SUBSTRING(template_type, POSITION("_" IN template_type ) + 1 , LENGTH(template_type)), signed) ASC');
				$this->db->limit(1);
				$current_twilio_msg_template = $this->query_model->getByTable('tbl_twilio_sms_templates');
				//echo '<pre>current_twilio_msg_template'; print_r($current_twilio_msg_template); die;
			if(!empty($current_twilio_msg_template)){
				
				/*$current_msg_template_type = str_replace('day_','',$last_msg_template_type);
				$current_msg_template_type_number = $current_msg_template_type + 1;
				$current_msg_template_type = 'day_'.$current_msg_template_type_number;*/
				
				$current_msg_template_type_number = str_replace('day_','',$current_twilio_msg_template[0]->template_type);
				$current_msg_template_type = $current_twilio_msg_template[0]->template_type;
				
				$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
				
				$sms_template_limit = $this->query_model->getTwilioSmsTemplateLimit();
				
				//echo '<pre>current_twilio_msg_template'; print_r($current_twilio_msg_template);
				if($current_msg_template_type_number <= $sms_template_limit){
					
					/*$this->db->where("sms_flow_id",$twilio_user->sms_flow_id);
					$this->db->where("template_type",$current_msg_template_type);
					$this->db->where("template_type !=","paid_trial_template");
					$this->db->where("template_type !=","admin_sms_template");
					$this->db->where("template_type !=","admin_trialoffer_sms_template");
					$current_twilio_msg_template = $this->query_model->getByTable('tbl_twilio_sms_templates');*/
					
					
					$this->db->where("sms_flow_id",$twilio_user->sms_flow_id);
					$this->db->where("status",1);
					$this->db->where("template_type !=","paid_trial_template");
					$this->db->where("template_type !=","free_trial_template");
					$this->db->where("template_type !=","admin_sms_template");
					$this->db->where("template_type !=","admin_trialoffer_sms_template");
					if($twilioChatApi[0]->twilio_sms_flow_type == "sms_flow_automated"){
						$this->db->where_in("template_type",array('day_2','day_3'));
					}
					
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$this->db->where('location_id',$multi_twilio_result['location_id']);
					}else{
						$this->db->where('location_id',0);
					}
					$this->db->order_by('convert (SUBSTRING(template_type, POSITION("_" IN template_type ) + 1 , LENGTH(template_type)), signed) DESC');
					$this->db->limit(1);
					$last_sms_flow = $this->query_model->getByTable('tbl_twilio_sms_templates');
					
					
					//echo '<pre>last_sms_flow==>'; print_r($last_sms_flow); die;
					
					if(!empty($current_twilio_msg_template)){
						
						$next_day_number = $current_msg_template_type_number - 1;
						
						$next_msg_created_date = date('Y-m-d',strtotime($twilio_user->lead_created . " + $next_day_number days"));
						$current_date = date('Y-m-d');
						
						$start_sms_time = $current_twilio_msg_template[0]->send_sms_time;
						$end_sms_time = date('H:i', strtotime($current_twilio_msg_template[0]->send_sms_time . "+ 1 hour"));
						$current_time = date("H:i");
						
						//echo $next_msg_created_date.'=>'.$current_date.'=>'.$start_sms_time.'=>'.$current_time; die;
						
						if($next_msg_created_date == $current_date && $start_sms_time <= $current_time &&  $end_sms_time >= $current_time ){
							//die('new1 success');		
							$phone = (!empty($twilio_user->phone)) ? $twilio_user->phone : '';
							
							$form_username = '';
							if(!empty($twilio_user->name)){
								$form_username = explode(' ',$twilio_user->name);
								$form_username = $form_username[0];
							}
							
							$formData = array('name'=>$form_username,'phone'=> $phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
							$formData['multi_twilio_result'] = $multi_twilio_result;
							$msg_template = $this->query_model->replaceAutoResponderVaribles($current_twilio_msg_template[0]->msg_template, $formData, '');
							
							
							$insertSMSData = array();
							$insertSMSData['sender_by'] = 'admin';
							$insertSMSData['admin_id'] = 0;
							$insertSMSData['sms_users_id'] = $twilio_user->id;
							$insertSMSData['message'] = $msg_template;
							$insertSMSData['template_msg_type'] = $current_twilio_msg_template[0]->template_type;
							$insertSMSData['template_msg_status'] = "sent";
							$insertSMSData['created'] = date('Y-m-d H:i:s');
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
							}
				
							$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
							$twilio_sms_msg_id = $this->db->insert_id();
							
							$updateTwilioUserData = array();
							$updateTwilioUserData['msg_template_type'] = $current_twilio_msg_template[0]->template_type;
							$updateTwilioUserData['last_updated_date'] = date('Y-m-d H:i:s');
							$this->query_model->update('twilio_sms_users', $twilio_user->id, $updateTwilioUserData);
							
							$author_name = 'Dojo Admin';
							$newMsgData = array('twilio_user_id' => $twilio_user->id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$msg_template,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$twilio_user->name,'multi_twilio_result'=>$multi_twilio_result);
							
							
							$twilio_message_id = $this->query_model->sendMsgTwilioChatApi($newMsgData);
							
							
							if(!empty($last_sms_flow) && $last_sms_flow[0]->template_type == $current_twilio_msg_template[0]->template_type){
								
								$updateUserData = array('sms_flows_status'=>'all_sent');
								$this->query_model->update('twilio_sms_users', $twilio_user->id, $updateUserData);
								
							}
							
							//echo 'Twilio Message: '.$twilio_message_id.'<br/>'; die;
							
							echo 'Successfully send twilio sms flow to user ID: '.$twilio_user->id.' and twilio message ID is '.$twilio_message_id.'<br/>'; 
									
						}
					}
					
					
					//die('pass');
					
					}
				}
				
			}else{
				echo 'Error: msg_template_type is blank in twilio user ID:'.$twilio_user->id.'<br/>';
			}
		}
	}else{
		echo 'No any user record for send sms flows. <br/>';
	}
	
}


public function cron_for_facebook_reviews(){
	
	$social_reviews_api = $this->query_model->getBySpecific('tbl_social_reviews_api','id',1);
	
	$is_cron_run = 0;
	if(!empty($social_reviews_api)){
		if($social_reviews_api[0]->type == 1 && !empty($social_reviews_api[0]->fb_page_id) && !empty($social_reviews_api[0]->fb_page_access_token)){
			$last_cron_runned = $social_reviews_api[0]->fb_cron_runned;
			$current_date = date('Y-m-d');
			if($_SERVER['HTTP_HOST'] == "localhost"){
				$next_cron_run =  date('Y-m-d');
			}else{
				$next_cron_run = !empty($last_cron_runned) ? date('Y-m-d', strtotime( "$last_cron_runned +7 day" ) ) : '';
			}
			
			
			if(empty($last_cron_runned)){
				$is_cron_run = 1;
			}else{
				if($next_cron_run == $current_date){
					$is_cron_run = 1;
				}
			}
			
		}
	}
	
	if($is_cron_run == 1){
		
			$page_id = $social_reviews_api[0]->fb_page_id;
			$page_access_token = $social_reviews_api[0]->fb_page_access_token;
			
			//$page_access_token = "EAAJgoiFcEp4BAFIsnveRZAsyNgpTtlUQXRZCVvBZBjhZANsYG3tqI8JuGP965XAiHgfZANcQAn4DZCRWyZA8IBWo7f6EGYnKNd2SyRXfv72mFdKUr2CXk8nF2AcZCk5ijyZAf1g8Y9Cgicv0ZBENvC4FlylVh71VVVqOiRUbVLYneBNtIkG8OWYRgBIj7c4BMnu8sZD";
			
			$request_url = "https://graph.facebook.com/v12.0/";
			$limit = 20;

			$fb_review_url =  $request_url . $page_id . "?access_token=" . $page_access_token . "&fields=ratings.fields(reviewer{id,name},created_time,rating,recommendation_type,review_text,open_graph_story{id}).limit(" . $limit . "),overall_star_rating,rating_count";

			//echo $fb_review_url; die;		
			$request = curl_init($fb_review_url); // initiate curl object
			curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
			curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)

			curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
			curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
			curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

			$response = (string)curl_exec($request); // execute curl post and store results in $response
			$error_msg = curl_error($request);
			curl_close($request); // close curl object

			$fb_reviews_result = array();
			if(!empty($response)){
				
				$response = json_decode($response, true);
				//echo '<pre>response'; print_r($response); die;
				if(isset($response['ratings']['data']) && !empty($response['ratings']['data'])){
					$fb_reviews_result['reviews']['data'] = $response['ratings']['data'];
					$fb_reviews_result['reviews']['overall_star_rating'] = (isset($response['overall_star_rating']) && !empty($response['overall_star_rating'])) ? $response['overall_star_rating'] : '';
					$fb_reviews_result['reviews']['rating_count'] = (isset($response['rating_count']) && !empty($response['rating_count'])) ? $response['rating_count'] : '';
				}
			}
			
			if(isset($fb_reviews_result['reviews']['data']) && !empty($fb_reviews_result['reviews']['data'])){
				foreach($fb_reviews_result['reviews']['data'] as $review){
					
					$fb_review_id  = (isset($review['open_graph_story']) && !empty($review['open_graph_story'])) ? $review['open_graph_story']['id'] : '';
					
					if(!empty($fb_review_id)){
						//echo $fb_review_id; die;
						$this->db->select(array('id','fb_review_id'));
						$review_exit = $this->query_model->getBySpecific('tbl_fb_page_reviews','fb_review_id',$fb_review_id);
						
						if(empty($review_exit)){
							
							$insertData = array();
							$insertData['review_text'] = (isset($review['review_text']) && !empty($review['review_text'])) ? $review['review_text'] : '';
							$insertData['fb_review_id'] = $fb_review_id;
							$insertData['recommendation_type'] = (isset($review['recommendation_type']) && !empty($review['recommendation_type'])) ? $review['recommendation_type'] : '';
							$insertData['review_date'] = (isset($review['created_time']) && !empty($review['created_time'])) ? date('Y-m-d H:i:s', strtotime($review['created_time'])) : '';
							$insertData['created'] = date('Y-m-d H:i:s');
							
							$this->query_model->insertData('tbl_fb_page_reviews',$insertData);
							
						}
					}
				}
				
				$updateData['fb_overall_star_rating'] = isset($fb_reviews_result['reviews']['overall_star_rating']) && !empty($fb_reviews_result['reviews']['overall_star_rating']);
				$updateData['fb_cron_runned'] = date('Y-m-d');
				
				$this->query_model->update('tbl_social_reviews_api', 1, $updateData);
				
				
				
			} 
	}
	
	
	//echo '<pre>reviews'; print_r($fb_reviews_result);
	die('pass facebook reviews');

}

public function cron_for_update_nylas_scheduler_pages(){
	
	$timezone = $this->query_model->getCurrentDateTimeZone();
	
	$this->db->where('id',1);
	$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	
	$this->db->select('title');
	$school_name = $this->query_model->getBySpecific('tblsite','id',1);
	$school_name = $school_name[0]->title;
	
	$allContacts = array();
	if(!empty($nylas_calendar_api)){
		
		$data['nylas_calendar_api'] = $nylas_calendar_api[0];
		
		$access_tokens = array();
		if($nylas_calendar_api[0]->type == 1){
			if($nylas_calendar_api[0]->multi_calendar_check == 1){
				
				/*$this->db->order_by("pos", "ASC");
				$this->db->select(array('id','name','nylas_calendar_access_token'));
				$this->db->where('nylas_calendar_access_token !=','');
				$allContacts = $this->query_model->getbySpecific("tblcontact",'published',1);*/
				
				$allContacts = $this->query_model->getNylasMultiLocations();
				
				if(!empty($allContacts)){
					foreach($allContacts as $contact){
						$access_tokens[$contact->nylas_calendar_access_token] = $contact->name;
					}
				}
			}else{
				
				if(!empty($nylas_calendar_api[0]->access_token)){
					$access_tokens[$nylas_calendar_api[0]->access_token] = 'main_api'; 
				}
			}
		}
		//echo '<pre>nylas_calendar_api'; print_r($nylas_calendar_api); die;
		if(!empty($access_tokens)){
			$scheduling_pages_data = $this->nylas_calendar_model->getNylasSchedulingPages($access_tokens,$data['nylas_calendar_api'],'update_schedule_page');
			
			$schedulingPages = array();
			if(!empty($scheduling_pages_data)){
				foreach($scheduling_pages_data as $scheduling_pages){
					
					foreach($scheduling_pages as $scheduling_page){
						//echo '<pre>scheduling_page'; print_r($scheduling_page); die;
						$updatedData = $scheduling_page;
						//$updatedData->config->timezone = $timezone;
						
						//$additional_fields = array('label'=>'Phone Number','name'=>'phone','order'=>1,'required'=>1,'type'=>'text');
						//$additional_fields = array((object)array('label'=>'Phone Number','name'=>'phone','order'=>1,'required'=>1,'type'=>'phone'),(object)array('label'=>'Serial Number','name'=>'serial_number','order'=>2,'required'=>1,'type'=>'text'));
						
						$additional_fields = array(
													(object)array('label'=>'Phone Number','name'=>'phone_number','order'=>1,'required'=>1,'type'=>'phone'),
													(object)array('label'=>'Location','name'=>'comment','order'=>2,'required'=>0,'type'=>'text')
												);
						
						
						//$updatedData->config->booking->additional_fields = array((object) $additional_fields);
						$updatedData->config->booking->additional_fields = $additional_fields;
						
						//$updatedData->config->booking->interval_minutes = 15; // interval minutes for booking
						$updatedData->config->booking->confirmation_emails_to_guests = 0; // hide confirmation guest auto first email 
						$updatedData->config->booking->confirmation_emails_to_host = 0; // hide confirmation host auto first email 
						$updatedData->config->booking->additional_guests_hidden = 1;  // hide additional guest field scheduler iframe
						$updatedData->config->appearance->show_timezone_options = 0; //hide timezone option from scheduler iframe
						$updatedData->config->appearance->show_week_view = 0; //hide view week option from scheduler iframe
						$updatedData->config->appearance->company_name = $school_name; //hide view week option from scheduler iframe
						$updatedData->config->appearance->thank_you_text = !empty($nylas_calendar_api[0]->thank_you_text) ? $nylas_calendar_api[0]->thank_you_text : 'Thank You'; //thankyou text msg
						$updatedData->config->appearance->thank_you_text_secondary = !empty($nylas_calendar_api[0]->thank_you_text_secondary) ? $nylas_calendar_api[0]->thank_you_text_secondary : 'Your Session Has Been Booked!';  //thankyou secondary text msg
						
						//$updatedData->config->appearance->thank_you_redirect = base_url().'Calendar/thankyou'; //add thank_you_redirect after submit from scheduler iframe
						$updatedData->config->appearance->thank_you_redirect = ''; //add thank_you_redirect after submit from scheduler iframe
						$updatedData->config->event->location = $school_name; //remove location name from calendar
						$updatedData->config->event->capacity = 150;
						
						$reminders = array(
											(object)array('delivery_method'=>'webhook','delivery_recipient'=>'both','time_before_event'=>5252600,'webhook_url'=> base_url().'webhook/reminders')
										);
						$updatedData->config->reminders = $reminders;
						
						
						/*$updatedData->config->booking->additional_fields[0]->label = 'Serial Number';
						$updatedData->config->booking->additional_fields[0]->name = 'serial_number';
						$updatedData->config->booking->additional_fields[0]->order = 1;
						$updatedData->config->booking->additional_fields[0]->required = 1;
						$updatedData->config->booking->additional_fields[0]->type = "text";*/
						
						unset($updatedData->access_tokens);
						unset($updatedData->app_client_id);
						unset($updatedData->app_organization_id);
						unset($updatedData->created_at);
						unset($updatedData->edit_token);
						unset($updatedData->modified_at);
						//echo '<pre>updatedData'; print_r($updatedData); die;
						$this->nylas_calendar_model->updateNylasSchedulingPage($updatedData,$data['nylas_calendar_api']);
						//die('passs');
					}
				}
			}
			
			
		}
		echo 1; die();
	}
	
}


public function save_nylas_calendar_event(){
	
	$timezone = $this->query_model->getCurrentDateTimeZone();
	
	$this->db->where('id',1);
	$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	
	if(!empty($nylas_calendar_api)){
		
		$data['nylas_calendar_api'] = $nylas_calendar_api[0];
		
		$calendar_ids = array();
		if($nylas_calendar_api[0]->type == 1){
			if($nylas_calendar_api[0]->multi_calendar_check == 1){
				
				/*$this->db->order_by("pos", "ASC");
				$this->db->select(array('id','name','nylas_calendar_calendar_id','nylas_calendar_access_token'));
				$this->db->where('nylas_calendar_calendar_id !=','');
				$this->db->where('nylas_calendar_access_token !=','');
				$allContacts = $this->query_model->getbySpecific("tblcontact",'published',1);*/
				
				$allContacts = $this->query_model->getNylasMultiLocations();
				//echo '<pre>allContacts'; print_r($allContacts); die;
				if(!empty($allContacts)){
					foreach($allContacts as $contact){
						$calendar_ids[$contact->nylas_calendar_access_token] = $contact->nylas_calendar_calendar_id;
					}
				}
			}else{
				
				if(!empty($nylas_calendar_api[0]->access_token) && !empty($nylas_calendar_api[0]->calendar_id) ){
					$calendar_ids[$nylas_calendar_api[0]->access_token] = $nylas_calendar_api[0]->calendar_id; 
				}
			}
		}
		
		if(!empty($calendar_ids)){
			$this->nylas_calendar_model->getNylasCalendarEvents($calendar_ids,$data['nylas_calendar_api']);
		}
	}
}

public function nylas_create_webhook(){
	
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	
	if(!empty($nylas_calendar_api)){
		
		$nylas_calendar_api = $nylas_calendar_api[0];
		
		if($nylas_calendar_api->type == 1 && $nylas_calendar_api->is_webhook_created == 0){
			
			$client_id = $nylas_calendar_api->client_id;
			$client_secret = $nylas_calendar_api->client_secret;
			$password = '';
			if($_SERVER['HTTP_HOST'] == "localhost"){
				$webhook_url = 'https://'.$_SERVER['HTTP_HOST'].'/dojo_demov5/webhook/nylas';
				
			}else{
				$webhook_url = 'https://'.$_SERVER['HTTP_HOST'].'/webhook/nylas';
			}
			
			
			$this->nylas_calendar_model->nylas_create_webhook($client_id,$client_secret,$webhook_url,$password);
			
			

		}
	}
}

public function cron_for_twilio_calendar_sms(){
	
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	
		if(!empty($twilioChatApi) && !empty($appointment_calendar_api)){
			
			if($twilioChatApi[0]->type == 1 && !empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) && $appointment_calendar_api['type'] == 1){
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				$this->db->select(array('id','event_id','calendar_id','participant_name','participant_phone','participant_email','lead_type','lead_id','start_time','end_time','sms_flow_id','msg_template_type','sms_flows_status','last_updated_date','created','event_status','location_id'));
				$this->db->order_by('id','desc');
				$this->db->where('is_delete',0);
				$this->db->where('event_status','confirmed');
				if($appointment_calendar_api['multi_calendar_check'] == 1){
					$this->db->where('location_id >',0);
				}else{
					$this->db->where('location_id',0);
				}
				$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i-%s') >=", date('Y-m-d H:i:s'));
				$calendar_event_users = $this->query_model->getBySpecific('tbl_nylas_calendar_events','sms_flows_status','pending');
				
				if(!empty($calendar_event_users)){
					foreach($calendar_event_users as $event_user){
						
						$msg_template_type = '';
						$calendar_template_type = '';
						$msg_sending_time = '';
						$event_start_time = $event_user->start_time;
						$event_created = $event_user->created;
						$diffence_days = strtotime($event_start_time) - strtotime($event_created);
						$diffence_days = round($diffence_days / 86400);
						if($diffence_days >= 2){
							$msg_sending_time = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($event_start_time)));
							$msg_template_type = 'day_2';
							$calendar_template_type = 'before_24_hours';
						}elseif($diffence_days < 2 && $diffence_days >= 0){
							$msg_sending_time = date('Y-m-d H:i:s', strtotime('-1 hour', strtotime($event_start_time)));
							$msg_template_type = 'day_3';
							$calendar_template_type = 'before_1_hour';
						}
						
						
						$this->db->where("sms_flow_id",$event_user->sms_flow_id);
						$this->db->where("status",1);
						$this->db->where("template_type",$msg_template_type);
						$this->db->limit(1);
						$current_msg_template = $this->query_model->getByTable('tbl_twilio_sms_templates');
						
						if(empty($current_msg_template)){
							$msg_template_type = '';
						}
						
						if(!empty($msg_template_type) && !empty($calendar_template_type) && !empty($msg_sending_time) && $diffence_days >= 0){
							
							$next_msg_created_date = date('Y-m-d',strtotime($msg_sending_time));
							$current_date = date('Y-m-d');
						
							$start_sms_time = date('H:i', strtotime($msg_sending_time . "-15 minutes"));;
							$end_sms_time = date('H:i', strtotime($msg_sending_time . "+15 minutes"));
							$current_time = date("H:i");
							
							//$resData = array('msg_template_type'=>$msg_template_type,'calendar_template_type'=>$calendar_template_type,'msg_sending_time'=>$msg_sending_time,'event_start_time'=>$event_start_time,'event_created'=>$event_created,'diffence_days'=>$diffence_days,'next_msg_created_date'=>$next_msg_created_date,'current_date'=>$current_date,'start_sms_time'=>$start_sms_time,'end_sms_time'=>$end_sms_time,'current_time'=>$current_time);
							
							if($next_msg_created_date == $current_date && $start_sms_time <= $current_time &&  $end_sms_time >= $current_time ){
								$this->nylas_calendar_model->sendTwilioMsgFromTwilioApi($event_user,$msg_template_type);
							}
							
							
						} 
						
					}
				}
				
			}
		}
	
}



public function cron_for_sparkpost_calendar_mail(){
	
	$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
	$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
	$active_local_email = $this->query_model->is_active_local_email_autoresponder();
	
	$is_email_api_active = 0;
	if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
		$is_email_api_active = 1;
	}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
		$is_email_api_active = 1;
	}
	
	if($active_local_email == 1){
		$is_email_api_active = 1;
	}
	
	
	$check_active_email_api = $this->query_model->checkActiveEmailApi();
	
	$template_table_name = (isset($check_active_email_api['template_table_name']) && !empty($check_active_email_api['template_table_name'])) ? $check_active_email_api['template_table_name'] : '';
	
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
		if(!empty($appointment_calendar_api) && $appointment_calendar_api['type'] == 1){
			
			if($is_email_api_active == 1){
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				$this->db->order_by('id','desc');
				$this->db->select(array('id','event_id','calendar_id','account_id','participant_name','participant_email','lead_type','lead_id','start_time','end_time','email_flow_id','email_template_type','email_flows_status','email_last_updated_date','created','event_status','is_delete','location_id'));
				$this->db->where('event_status','confirmed');
				$this->db->where('is_delete',0);
				if($appointment_calendar_api['multi_calendar_check'] == 1){
					$this->db->where('location_id >',0);
				}else{
					$this->db->where('location_id',0);
				}
				$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i-%s') >=", date('Y-m-d H:i:s'));
				$calendar_event_users = $this->query_model->getBySpecific('tbl_nylas_calendar_events','email_flows_status','pending');
				
				if(!empty($calendar_event_users)){
					foreach($calendar_event_users as $event_user){
						
						$msg_template_type = '';
						$calendar_template_type = '';
						$msg_sending_time = '';
						$event_start_time = $event_user->start_time;
						$event_created = $event_user->created;
						$diffence_days = strtotime($event_start_time) - strtotime($event_created);
						$diffence_days = round($diffence_days / 86400);
						if($diffence_days >= 2){
							$msg_sending_time = date('Y-m-d H:i:s', strtotime('-1 day', strtotime($event_start_time)));
							$msg_template_type = 'day_2';
							$calendar_template_type = 'before_24_hours';
						}elseif($diffence_days < 2 && $diffence_days >= 0){
							$msg_sending_time = date('Y-m-d H:i:s', strtotime('-1 hour', strtotime($event_start_time)));
							$msg_template_type = 'day_3';
							$calendar_template_type = 'before_1_hour';
						}
						
						$this->db->where("mail_flow_id",$event_user->email_flow_id);
						$this->db->where("status",1);
						$this->db->where("template_type",$msg_template_type);
						$this->db->limit(1);
						$current_sparkpost_mail_template = $this->query_model->getByTable($template_table_name);
						if(empty($current_sparkpost_mail_template)){
							$msg_template_type = '';
						}
						
						
						if(!empty($msg_template_type)  && !empty($calendar_template_type) && !empty($msg_sending_time) && $diffence_days >= 0){
							
							$next_msg_created_date = date('Y-m-d',strtotime($msg_sending_time));
							$current_date = date('Y-m-d');
						
							$start_sms_time = date('H:i', strtotime($msg_sending_time . "-15 minutes"));;
							$end_sms_time = date('H:i', strtotime($msg_sending_time . "+15 minutes"));
							$current_time = date("H:i");
							
							//$resData = array('msg_template_type'=>$msg_template_type,'calendar_template_type'=>$calendar_template_type,'msg_sending_time'=>$msg_sending_time,'event_start_time'=>$event_start_time,'event_created'=>$event_created,'diffence_days'=>$diffence_days,'next_msg_created_date'=>$next_msg_created_date,'current_date'=>$current_date,'start_sms_time'=>$start_sms_time,'end_sms_time'=>$end_sms_time,'current_time'=>$current_time);
							//echo '<pre>resData'; print_r($resData); die;
							
							if($next_msg_created_date == $current_date && $start_sms_time <= $current_time &&  $end_sms_time >= $current_time ){
								if($appointment_calendar_api['calendar_api'] == "nylas_calendar"){
									if($nylas_calendar_api[0]->type == 1){
										//$nylas_calendar_api[0]->multi_calendar_check = 1;
										if($nylas_calendar_api[0]->multi_calendar_check == 1){
								
											/*$this->db->select(array('id','name','nylas_calendar_access_token'));
											$contact_detail = $this->query_model->getbySpecific("tblcontact",'nylas_calendar_account_id',$event_user->account_id);*/
											
											$contact_detail = $this->query_model->getNylasMultiLocations($event_user->location_id);
											
											$access_token = (isset($contact_detail[0]->nylas_calendar_access_token) && !empty($contact_detail[0]->nylas_calendar_access_token)) ? $contact_detail[0]->nylas_calendar_access_token : '';
											
										}else{
											$access_token = $nylas_calendar_api[0]->access_token;
										}
									}
								}elseif($appointment_calendar_api['calendar_api'] == "dojo_calendar"){
									$access_token = "";
								}
								
								
								$this->nylas_calendar_model->sendEventEmailToSparkpostApi($event_user,$msg_template_type,$event_user->event_id,$access_token);
								
								
							}
							
							
						}
						
					}
				}
				
			}
		}
	
}


public function twilio_messages(){
	
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
	
	if(!empty($twilioChatApi)){
		
		if($twilioChatApi[0]->type == 1 && !empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) && $twilioChatApi[0]->twilio_webhook_check == 0){
			
			$this->query_model->getAllTwilioUserConversations();
			
		}
	}
	
}



/**** this cron for once in every week ****/

public function cron_for_weekly(){
	
	$this->remove_session_files();
	$this->remove_spam_leads();
	
}


/**** this cron for every 30 min per hour ****/

public function cron_for_appointment_flows(){
	
	$apiResponse = array();
	$apiResponse['nylas_calendar_api'] = 0;
	$apiResponse['dojo_calendar_api'] = 0;
	
	$this->db->select(array('type'));
	$dojoCalendarDetail = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
	
		if(!empty($dojoCalendarDetail)){
			
			if($dojoCalendarDetail[0]->type == 1 ){
				
				$apiResponse['dojo_calendar_api'] = 1;
				
				//$this->cron_for_sparkpost_calendar_mail();
				//$this->cron_for_twilio_calendar_sms();
				
				$this->cron_for_dojo_calendar_appoitment_mail();
				$this->cron_for_dojo_calendar_appoitment_twilio_sms();
				
				
			}
		}
		
		$nylasCalendarDetail = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
		
		if(!empty($nylasCalendarDetail)){
			
			if($nylasCalendarDetail[0]->type == 1 && !empty($nylasCalendarDetail[0]->client_id) && !empty($nylasCalendarDetail[0]->client_secret)){
				
				$apiResponse['nylas_calendar_api'] = 1;
				
				//$this->cron_for_sparkpost_calendar_mail();
				//$this->cron_for_twilio_calendar_sms();
				
				$this->cron_for_dojo_calendar_appoitment_mail();
				$this->cron_for_dojo_calendar_appoitment_twilio_sms();
				
				$this->cron_for_update_nylas_scheduler_pages();
				
				//$this->save_nylas_calendar_event();
				
				$this->nylas_create_webhook();
				
			}
		}
		
	if($apiResponse['nylas_calendar_api'] == 0){
		echo 'Nylas calendar Api is not active or configuration issue';
	}
	
	if($apiResponse['dojo_calendar_api'] == 0){
		echo 'Dojo calendar Api is not active or configuration issue';
	}
		
}

/**** this cron for once in every day  ****/
public function cron_for_everyday(){
	
	$is_active_bulk_email_api = $this->query_model->is_active_bulk_email_api();
	
	if($is_active_bulk_email_api == 1){
		
		$this->cron_get_channel_data();
		
		$this->cron_get_sent_email_status();
	}
	
	
}

public function cron_get_channel_data(){
	
	$this->db->order_by('id','desc');
	$this->db->select(array('id','channel_name','transaction_id'));
	$this->db->where("DATE_FORMAT(created,'%Y-%m-%d') >= ", date('Y-m-d', strtotime('-5 days')));
	$channels = $this->query_model->getBySpecific('tbl_bulk_email_channels','updated_email_msg_id',0);
	
	
	if(!empty($channels)){
		
		$elasticEmailApi = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
		
		$this->load->model("elastic_mail_model");
		
		foreach($channels as $channel){
			if(!empty($channel->transaction_id)){
				$this->elastic_mail_model->getChannelEmailsData($elasticEmailApi[0]->api_key,$channel->id);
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
		
		$this->load->model("elastic_mail_model");
		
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





public function cron_for_dojo_calendar_appoitment_mail(){
	
	$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
	$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
	$active_local_email = $this->query_model->is_active_local_email_autoresponder();
	
	$is_email_api_active = 0;
	if(!empty($sparkPostDetail) && $sparkPostDetail[0]->type == 1 ){
		$is_email_api_active = 1;
	}elseif(!empty($elasticEmailDetail) && $elasticEmailDetail[0]->type == 1 ){
		$is_email_api_active = 1;
	}
	
	if($active_local_email == 1){
		$is_email_api_active = 1;
	}
	
	
	$check_active_email_api = $this->query_model->checkActiveEmailApi();
	
	$template_table_name = (isset($check_active_email_api['template_table_name']) && !empty($check_active_email_api['template_table_name'])) ? $check_active_email_api['template_table_name'] : '';
	
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	
		if(!empty($appointment_calendar_api) && $appointment_calendar_api['type'] == 1){
			
			if($is_email_api_active == 1){
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				$calendar_event_users = array();
				$calendar_event_users['before_24_hours_event_users'] = $this->getMailUsersBeforeOneDayEvent($appointment_calendar_api);
				$calendar_event_users['before_1_hour_event_users'] = $this->getMailUsersBeforeOneHourEvent($appointment_calendar_api);
				
				if(!empty($calendar_event_users)){
					foreach($calendar_event_users as $record_type=> $event_users){
						if(isset($event_users) && !empty($event_users)){
							foreach($event_users as $event_user){
								
								$msg_template_type = "";
								$calendar_template_type = "";
								if($record_type == "before_24_hours_event_users"){
									$msg_template_type = 'day_2';
									$calendar_template_type = 'before_24_hours';
								}elseif($record_type == "before_1_hour_event_users"){
									$msg_template_type = 'day_3';
									$calendar_template_type = 'before_1_hour';
								}
								
								$this->db->where("mail_flow_id",$event_user->email_flow_id);
								$this->db->where("status",1);
								$this->db->where("template_type",$msg_template_type);
								$this->db->limit(1);
								$current_sparkpost_mail_template = $this->query_model->getByTable($template_table_name);
								
								if(!empty($current_sparkpost_mail_template) && !empty($msg_template_type)){
									
									if($appointment_calendar_api['calendar_api'] == "nylas_calendar"){
										if($nylas_calendar_api[0]->type == 1){
											//$nylas_calendar_api[0]->multi_calendar_check = 1;
											if($nylas_calendar_api[0]->multi_calendar_check == 1){
									
												/*$this->db->select(array('id','name','nylas_calendar_access_token'));
												$contact_detail = $this->query_model->getbySpecific("tblcontact",'nylas_calendar_account_id',$event_user->account_id);*/
												
												$contact_detail = $this->query_model->getNylasMultiLocations($event_user->location_id);
												
												$access_token = (isset($contact_detail[0]->nylas_calendar_access_token) && !empty($contact_detail[0]->nylas_calendar_access_token)) ? $contact_detail[0]->nylas_calendar_access_token : '';
												
											}else{
												$access_token = $nylas_calendar_api[0]->access_token;
											}
										}
									}elseif($appointment_calendar_api['calendar_api'] == "dojo_calendar"){
										$access_token = "";
									}
									
									
									$this->nylas_calendar_model->sendEventEmailToSparkpostApi($event_user,$msg_template_type,$event_user->event_id,$access_token); 
								}
								
								
							}
						}
						
					}
				}
				
				
			}
		}
	//die('exicuted');
}


public function getMailUsersBeforeOneDayEvent($appointment_calendar_api){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$current_time = date('Y-m-d H:i', strtotime('+24 hours'));
	$end_time = date('Y-m-d H:i', strtotime('+25 hours'));
	//echo '<br/>'.date('Y-m-d H:i').'===>'.$current_time.'===>'.$end_time; 
	$this->db->order_by('id','desc');
	$this->db->select(array('id','event_id','calendar_id','account_id','participant_name','participant_email','lead_type','lead_id','start_time','end_time','email_flow_id','email_template_type','email_flows_status','email_last_updated_date','created','event_status','is_delete','location_id'));
	$this->db->where('event_status','confirmed');
	$this->db->where('email_template_type','day_1');
	$this->db->where('is_delete',0);
	if($appointment_calendar_api['multi_calendar_check'] == 1){
		$this->db->where('location_id >',0);
	}else{
		$this->db->where('location_id',0);
	}
	
	$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i') >=", $current_time);
	$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i') <=", $end_time);
	$calendar_event_users = $this->query_model->getBySpecific('tbl_nylas_calendar_events','email_flows_status','pending');
	
	//echo '<pre>calendar_event_users'; print_r($calendar_event_users); die;
	return $calendar_event_users;
}

public function getMailUsersBeforeOneHourEvent($appointment_calendar_api){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$current_time = date('Y-m-d H:i', strtotime('+60 minutes'));
	$end_time = date('Y-m-d H:i', strtotime('+90 minutes'));
	//echo '<br/>'.date('Y-m-d H:i').'===>'.$current_time.'===>'.$end_time; 
	
		$this->db->order_by('id','desc');
		$this->db->select(array('id','event_id','calendar_id','account_id','participant_name','participant_email','lead_type','lead_id','start_time','end_time','email_flow_id','email_template_type','email_flows_status','email_last_updated_date','created','event_status','is_delete','location_id'));
		$this->db->where('event_status','confirmed');
		$this->db->where_in('email_template_type',array('day_1','day_2'));
		$this->db->where('is_delete',0);
		if($appointment_calendar_api['multi_calendar_check'] == 1){
			$this->db->where('location_id >',0);
		}else{
			$this->db->where('location_id',0);
		}
		
		$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i') >=", $current_time);
		$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i') <=", $end_time);
		$calendar_event_users = $this->query_model->getBySpecific('tbl_nylas_calendar_events','email_flows_status','pending');
		
		return $calendar_event_users;
}



public function cron_for_dojo_calendar_appoitment_twilio_sms(){
	
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	
		if(!empty($twilioChatApi) && !empty($appointment_calendar_api)){
			
			if($twilioChatApi[0]->type == 1 && !empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) && $appointment_calendar_api['type'] == 1){
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				$calendar_event_users = array();
				$calendar_event_users['before_24_hours_event_users'] = $this->getTwilioSmsUsersBeforeOneDayEvent($appointment_calendar_api);
				$calendar_event_users['before_1_hour_event_users'] = $this->getTwilioSmsUsersBeforeOneHourEvent($appointment_calendar_api);
				//echo '<pre>calendar_event_users'; print_r($calendar_event_users); die;
				if(!empty($calendar_event_users)){
					foreach($calendar_event_users as $record_type=> $event_users){
						if(isset($event_users) && !empty($event_users)){
							foreach($event_users as $event_user){
								
								$msg_template_type = "";
								$calendar_template_type = "";
								if($record_type == "before_24_hours_event_users"){
									$msg_template_type = 'day_2';
									$calendar_template_type = 'before_24_hours';
								}elseif($record_type == "before_1_hour_event_users"){
									$msg_template_type = 'day_3';
									$calendar_template_type = 'before_1_hour';
								}
								
								$this->db->where("sms_flow_id",$event_user->sms_flow_id);
								$this->db->where("status",1);
								$this->db->where("template_type",$msg_template_type);
								$this->db->limit(1);
								$current_msg_template = $this->query_model->getByTable('tbl_twilio_sms_templates');
								
								if(!empty($current_msg_template) && !empty($msg_template_type)){
									$this->nylas_calendar_model->sendTwilioMsgFromTwilioApi($event_user,$msg_template_type);
								}
								
							}
						}
					}
				}
				
				
			}
		}
	
}



public function getTwilioSmsUsersBeforeOneDayEvent($appointment_calendar_api){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$current_time = date('Y-m-d H:i', strtotime('+24 hours'));
	$end_time = date('Y-m-d H:i', strtotime('+25 hours'));
	//echo '<br/>'.date('Y-m-d H:i').'===>'.$current_time.'===>'.$end_time; 
	
	$this->db->select(array('id','event_id','calendar_id','participant_name','participant_phone','participant_email','lead_type','lead_id','start_time','end_time','sms_flow_id','msg_template_type','sms_flows_status','last_updated_date','created','event_status','location_id'));
	$this->db->order_by('id','desc');
	$this->db->where('is_delete',0);
	$this->db->where('msg_template_type','day_1');
	$this->db->where('event_status','confirmed');
	if($appointment_calendar_api['multi_calendar_check'] == 1){
		$this->db->where('location_id >',0);
	}else{
		$this->db->where('location_id',0);
	}
	$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i') >=", $current_time);
	$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i') <=", $end_time);
	
	$calendar_event_users = $this->query_model->getBySpecific('tbl_nylas_calendar_events','sms_flows_status','pending');
	
	return $calendar_event_users;
}

public function getTwilioSmsUsersBeforeOneHourEvent($appointment_calendar_api){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$current_time = date('Y-m-d H:i', strtotime('+60 minutes'));
	$end_time = date('Y-m-d H:i', strtotime('+90 minutes'));
	//echo '<br/>'.date('Y-m-d H:i').'===>'.$current_time.'===>'.$end_time; 
	
	$this->db->select(array('id','event_id','calendar_id','participant_name','participant_phone','participant_email','lead_type','lead_id','start_time','end_time','sms_flow_id','msg_template_type','sms_flows_status','last_updated_date','created','event_status','location_id'));
	$this->db->order_by('id','desc');
	$this->db->where('is_delete',0);
	$this->db->where_in('msg_template_type',array('day_1','day_2'));
	$this->db->where('event_status','confirmed');
	if($appointment_calendar_api['multi_calendar_check'] == 1){
		$this->db->where('location_id >',0);
	}else{
		$this->db->where('location_id',0);
	}
	$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i') >=", $current_time);
	$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d %H:%i') <=", $end_time);
	$calendar_event_users = $this->query_model->getBySpecific('tbl_nylas_calendar_events','sms_flows_status','pending');
	
	return $calendar_event_users;
}
	

public function remove_session_files(){
	
	$x = 172800;  // 48 hours - 48*60*60
	$current_time = time();
	
	$dir_path = dirname(__FILE__);

	if($_SERVER['HTTP_HOST'] == "localhost"){
		$dir_path = str_replace('\application\controllers','',$dir_path);
	}else{
		$dir_path = str_replace('/application/controllers','',$dir_path);
	}
	
	
	$path = $dir_path.'/sessions/';

	$files = glob($path.'*');
	
	foreach($files as $file) {
	 $file_creation_time = filemtime($file);
	 $difference = $current_time - $file_creation_time;
	  if(is_file($file)) {
		if ($difference >= $x) {
			unlink($file); 
		}
	  }
	} 
}

public function remove_spam_leads(){
	
	$current_date = date('Y-m-d');
	$last_date = date('Y-m-d', strtotime('-120 days'));
	
	$tables = array('tbl_sp_leads');
	
	foreach($tables as $table){
		
		$this->db->order_by("id", "desc");
		$this->db->select(array('id'));
		$this->db->where("DATE_FORMAT(created_at,'%Y-%m-%d') < ", $last_date);
		$this->db->delete($table);
	}
	
}


public function cron_send_twilio_campaign_bulk_sms(){
	
	$this->db->select(array('id','campaign_status'));
	$campaigns = $this->query_model->getBySpecific('bulk_sms_campaigns','campaign_status','pending');
	
	if(!empty($campaigns)){
		foreach($campaigns as $campaign){
			
			$campaign_id = $campaign->id;
			$this->custom_functions_model->sendCampaignMessages($campaign_id);
		}
	}
}
	
	
}

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
