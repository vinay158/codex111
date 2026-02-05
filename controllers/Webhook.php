<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Webhook extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		
		$this->load->model("nylas_calendar_model");
		
	}
	
	
	public function save_lead(){
		
		/*$_POST = array(
					'first_name' => 'vinay',
					'last_name' => 'sameer',
					'email' => 'vinayverma158@gmail.com',
					'phone' => '8233232572',
					'program' => 'adult martial arts',
					'location' => 'demo location1',
					'message' => 'hello sir i want to get some information about dojo',
					); */
		
		$resultArr['result'] = 0;
		$resultArr['message'] = 'An error occurred, please try again';
		if(isset($_POST['email']) && !empty($_POST['email'])){
			
			
			//$_POST['name'] = isset($_POST['first_name']) ? $_POST['first_name'] : '';
			
			//$checkHunneyPost = $this->webhookCheckHunneyPost($_POST);
			$checkHunneyPost = 0;
			if($checkHunneyPost == 0){
				
				$formData = $this->webhookSetFormDataValueInFormat($_POST);
				
				$saveResult  = $this->webhookSaveDataInContactLeads($formData);
				
				if($saveResult['result'] == 1){
					$resultArr['result'] = 1;
					$resultArr['response'] = $saveResult['response'];
					$resultArr['message'] = 'successfully saved';
				}else{
					$resultArr['result'] = 0;
					$resultArr['message'] = "data couldn't be saved please try again";
				}
				
			}
			
			echo json_encode($resultArr); exit();
			
		}
		
	}
	
	
	
	
	public function webhookSetFormDataValueInFormat($data){
		$result = array();
		
			$result['name'] = isset($data['name']) ? $data['name'] : '';
			$result['last_name'] = isset($data['last_name']) ? $data['last_name'] : '';
			$result['email'] = isset($data['email']) ? $data['email'] : '';
			$result['phone'] = isset($data['phone']) ? $data['phone'] : '';
			$result['program'] = isset($data['program']) ? $data['program'] : '';
			$result['location'] = isset($data['location']) ? $data['location'] : '';
			$result['message'] = isset($data['message']) ? $data['message'] : '';
		
		return $result;
	}
	
	
	
	
	
	public function webhookCheckHunneyPost($data){
		$error = 0;
			if(isset($data['name']) && !preg_match("/^[a-zA-Z ']+$/",$data['name'])) { 
				$error = 1;
			}
			if(isset($data['last_name']) && !preg_match("/^[a-zA-Z ']+$/",$data['last_name'])) { $error = 1; }
			
			if (strpos($_POST['name'], 'www') !== false || strpos($_POST['name'], '.com') !== false) {
				$error = 1;
			} 
			
			if (strpos($_POST['last_name'], 'www') !== false || strpos($_POST['last_name'], '.com') !== false) {
				$error = 1;
			} 
			
			if(isset($_POST['website']) && $_POST['website'] != ''){
				
				$error = 1;

			}
			
		return $error;
	}
	
	
	
	public function webhookSaveDataInContactLeads($formData){
				$data = array(
					'name' => $formData['name'],
					'last_name' => $formData['last_name'],
					'phone' => $formData['phone'],
					'email' => $formData['email'],
					'school' => $formData['location'],
					'message' => $formData['message'],
					'date_added' => date('Y-m-d H:i:s'),
				);
						
		$result = $this->insertDataWebhook('tblcontactusleads', $data);
		
		return $result;
	}
	
	
	public function insertDataWebhook($table_name, $data){
		$responseArr = array();
		
		$result = $this->db->insert($table_name,$data);
		$lastInsertedId  = $this->db->insert_id();
		$responseArr['result'] = $result;
		
		if($responseArr['result'] == 1 && $lastInsertedId > 0){
			$detail = $this->query_model->getbyId($table_name, $lastInsertedId);
			$responseArr['response'] = !empty($detail) ? $detail[0] : '';
		}
		
		return $responseArr;
	}
	
	/************ saving webhook unbounce data in dojo ***************/
	
	
	
	
	
	public function saveWhook(){
		
		
		$webhook_encrypt_value = md5('d0jwebH0k'.$_SERVER['HTTP_HOST']);
		$requested_encrypt_value = $this->uri->segment(2);
		
		if($requested_encrypt_value == $webhook_encrypt_value){
			
			$webhookApis = $this->query_model->getbySpecific('tbl_webhook_apis_incoming','published', 1);
			//echo '<pre>webhookApis'; print_r($webhookApis); die;
			if(!empty($webhookApis)){
				
				foreach($webhookApis as $webhook_api){
					$is_vaild_data = 0;
					
					/*$_POST = array();
					$_POST['firstName'] = "testing dojo";
					$_POST['lastName'] = "developer";
					$_POST['email'] = "dojodeveloper158@gmail.com";
					$_POST['mobile'] = "(787) 979-6589";
					$_POST['schoolName'] = "location 6";
					$_POST['program'] = "Summer Camp";*/
					
					if($webhook_api->type == 'unbounce'){
						
						// getting data from unbounce api
						$formDataArr = $this->getDataFromUnbounceApi($_POST,$webhook_api);
						
						//$is_vaild_data = 1;
						if(!empty($formDataArr)){
							if(!empty($formDataArr['name']) && !empty($formDataArr['email'])){
								$this->db->insert('tbl_webhook_leads',$formDataArr);
							}
						}

					}elseif($webhook_api->type == 'zenplanner'){
						
						$formDataArr = $this->getDataFromZenplannerApi($_POST,$webhook_api);

						//$is_vaild_data = 1;
						
						if(!empty($formDataArr)){
							if(!empty($formDataArr['name']) && !empty($formDataArr['email'])){
								$this->db->insert('tbl_webhook_leads',$formDataArr);
							}
						}
						
					}else{
						
						
						if($_SERVER['HTTP_HOST'] == "localhost"){
							
							$_POST = '{"created_date": "2023-10-13T11:49:53+0000", "email": "developertest085@gmail.com", "first_name": "dojo dev a", "form_id": "1295417844511518", "form_name": "Dojo~Slee_2023-Sept", "id": "711180047529466", "last_name": "developer", "location": "Dacula", "page_id": "269693653052767", "page_name": "Karate Atlanta", "phone": "(787) 979-7006", "tag": "Facebook Lead Children"}';
						
						}else{
							$_POST = file_get_contents('php://input');
						}
						
						$_POST = json_decode($_POST, true);
						
						
						$formDataArr = $this->getDataFromOtherWebhookApi($_POST,$webhook_api);
						
						$is_error = $this->webhookFacebookCheckHunneyPost($formDataArr);
						$is_vaild_data = ($is_error == 1) ? 0 : 1;
						
						
					}
					
					
					if($is_vaild_data == 1 && !empty($formDataArr)){
						
						if(!empty($formDataArr['name']) && !empty($formDataArr['email'])){
							
							
							
						//	$formDataArr['page_url'] = '/';
							$formDataArr['created'] = date('Y-m-d H:i:s');
							$formDataArr['updated_at'] = date('Y-m-d H:i:s');
							$formDataArr['lead_source'] = $webhook_api->type;
							$formDataArr['request_detail'] = (isset($_POST) && !empty($_POST)) ? serialize($_POST) : '';
							$formDataArr['kanban_status_id'] = 1;
							
							$unset_keys = array('school_name','program_name','page_name','page_id','form_id','form_name','tag');
							$extra_data = array();
							foreach($unset_keys as $key => $val){
								$extra_data[$val] = $formDataArr[$val];
								unset($formDataArr[$val]);
							}
							
							
							$this->db->insert('tblorders',$formDataArr);
							$order_id = $this->db->insert_id();
							
							//$this->load->model('custom_functions_model');
							$this->custom_functions_model->saveLeadTransferData($order_id);
							
							$webhook_tag = (isset($extra_data['tag']) && !empty($extra_data['tag'])) ?  strtolower(strtoupper($extra_data['tag'])) : '';
							
							$recived_webhook_tag = "";
							if (stripos($webhook_tag, 'adult') !== false) {
								$recived_webhook_tag = "adult";
							}elseif (stripos($webhook_tag, 'child') !== false) {
								$recived_webhook_tag = "child";
							}
							
							if(!empty($recived_webhook_tag)){
								
								$leadTypeArr = array('lead_type'=>'opt_in_form','lead_id'=>$order_id,'is_webhook_request' => 1,'recived_webhook_tag'=>$recived_webhook_tag);
								
								if(isset($formDataArr['email']) && !empty($formDataArr['email'])){
									$this->query_model->sendWebhookEmailFromSparkpostApi($formDataArr, $leadTypeArr);
									
									if($_SERVER['HTTP_HOST'] != "localhost"){
										$extraContentArr  = array();
										$this->load->model("local_mail_model");
										$this->local_mail_model->sendLocalServerMailToAdmin('fb_lead_admin_mail',$formDataArr,$extraContentArr);
										
									}
								}
								
								if(isset($formDataArr['phone']) && !empty($formDataArr['phone'])){
									$this->query_model->saveMsgFromTwilioChatApi($formDataArr, $leadTypeArr);
								}
								
								
							}
							
						}
					}
					
				}
				
			}
		}
		
		
		
		
		/* if(isset($form_data) && !empty($form_data)){
			foreach($form_data as $key => $value){
				if(!empty($value)){
					foreach($value as $k => $v){
						$formDataArr[$key] = $v;
					}
				}
			}
		} */
		
		
		// Grab the remaining page data...                                                
		/*$formDataArr['page_id'] = isset($_POST['page_id']) ? $_POST['page_id'] : '';
		$formDataArr['page_name'] = isset($_POST['page_name']) ? $_POST['page_name'] : '';
		$formDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
		$formDataArr['variant'] = isset($_POST['variant']) ? $_POST['variant'] : ''; */
		// Assemble the body of the email...   
		
		
		/*$result_data = !empty($formDataArr) ? serialize($formDataArr) : '';
		$message_body = $result_data;
		mail('vinayverma158@gmail.com',
			 'New Unbounce Form Submission!',
			 $message_body);*/
			 
		
	}
	
	
	public function webhookFacebookCheckHunneyPost($data){
		
		
		 $error_text = "";
		 $is_error = 0;
		 $error_records = array();
		 
		 
			if(isset($data['form_email_2'])){
				$data['email'] = $data['form_email_2'];
			}else{
				$data['email'] = $data['email'];
			} 
			
			
			if(isset($data['email']) && (empty($data['email']) || !preg_match("/^([a-zA-Z0-9_\.\-\+])+\@(([a-zA-Z0-9\-])+\.)+([a-zA-Z0-9]{2,4})+$/",$data['email']))) { 
				
				$error_text = $error_text.' 26'; 
				$is_error = 1;
				$error_records[26] = 'email is wrong';
				
			}else{
				$email_domain = explode("@",$data['email']);
				if(isset($email_domain[1]) && !empty($email_domain[1])){
					
					$email_sub_domain = explode(".",$email_domain[1]);
					
					unset($email_sub_domain[0]);
					$email_sub_domain = strtolower(implode('.',$email_sub_domain));
					
					//echo $email_sub_domain; die;
					
					$this->db->select('allowed_email_formats');
					$allowed_email_formats = $this->query_model->getBySpecific('tbl_chargify','id',1); 
					if(!empty($allowed_email_formats)){
						$allowed_formats = explode(',',$allowed_email_formats[0]->allowed_email_formats);
						$matched = array();
						foreach($allowed_formats as $key => $email_format){
							//$email_format = trim(strtolower(str_replace('.','',$email_format)));
							$email_format = strtolower(trim(ltrim(str_replace(' ','',$email_format),'.')));
							
							if($email_format == $email_sub_domain){
								
								$matched[$email_format] = $email_format;
							}
						}
						
						if(empty($matched)){
							$error_text = $error_text.' 61'; 
							$is_error = 1;
							$error_records[61] = 'email format is not valid';
						}
					}
				}else{
					$error_text = $error_text.' 62'; 
					$is_error = 1;
					$error_records[62] = 'email format is wrong';
				}
				
			}
			
			
			if(isset($data['name']) && !preg_match("/^[a-zA-Z ']+$/",$data['name'])) {
			    $is_error = 1;
				$error_text = $error_text.' 81';
				$error_records[81] = 'Full name is wrong';
			}elseif (isset($data['name']) && (empty($data['name']) || strpos($data['name'], 'www') !== false || strpos($data['name'], '.com') !== false)) {
				
				$is_error = 1;
				$error_text = $error_text.' 9';
				$error_records[9] = 'Full name is wrong';
			}
			
			if(isset($data['name']) && !empty($data['name'])){
				$first_name = explode(' ',trim($data['name']));
				
				if(!isset($first_name[1])){
					$is_error = 1;
					$error_text = $error_text.' 66';
					$error_records[66] = 'Full name format is wrong';
				}
			}
			
			if(isset($data['phone'])){
				if (preg_match('/[a-zA-Z]/', $data['phone'])) {
					$is_error = 1;
					$error_text = $error_text.' 67';
					$error_records[66] = 'Phone number is wrong';
				}
			}
		
		//echo '<pre>'; print_r($error_records); die;
		if(!empty($error_records) && $is_error == 1){
			
			$error_msg_type = '<ul>';
			$error_msg_type .= '<li>Source: FB Lead </li>';
			foreach($error_records as $error_key => $error_record){
				$error_msg_type .= '<li>Error '. $error_key.' - '.$error_record.'</li>';
			}
			
			$error_msg_type .= '</ul>';
			
			$insertDataArr = array();
			
			$formData = $data;
			//$ipAddress = $this->query_model->getCountryNameToIpAddress();
			$insertDataArr['name'] = isset($formData['name']) ? $formData['name'] : '';
			$insertDataArr['email'] = isset($formData['email']) ? $formData['email'] : '';
			$insertDataArr['phone'] = isset($formData['phone']) ? $formData['phone'] : '';
			$insertDataArr['program'] = isset($formData['program']) ? $formData['program'] : '';
			$insertDataArr['school'] = isset($formData['location']) ? $formData['location'] : '';
			
			
			$insertDataArr['message'] = isset($formData['message']) ? $error_msg_type.' Message : '.$formData['message'] : $error_msg_type;
			$insertDataArr['trial_name'] = isset($formData['trial_name']) ? $formData['trial_name'] : '';
			$insertDataArr['page_url'] = isset($_POST['page_url']) ? $_POST['page_url'] : '';
			//$insertDataArr['ip_address'] = isset($ipAddress['client_ip_address']) ? $ipAddress['client_ip_address'] : '';
			//$insertDataArr['country_name'] = isset($ipAddress['client_country_name']) ? $ipAddress['client_country_name'] : '';
			$insertDataArr['created_at'] = date('Y-m-d H:i:s');
			
			$this->query_model->insertData("tbl_sp_leads", $insertDataArr);
		}
		
		return $is_error;
	}
	
	
	function stripslashes_deep($value) {
	  $value = is_array($value) ?
		array_map('stripslashes_deep', $value) :
		stripslashes($value);
	  return $value;
	}
	
	
	public function getDataFromUnbounceApi($postData,$webhook_api){
		
		// First, grab the form data.  Some things to note:                               
		// 1.  PHP replaces the '.' in 'data.json' with an underscore.                    
		// 2.  Your fields names will appear in the JSON data in all lower-case,          
		//     with underscores for spaces.                                               
		// 3.  We need to handle the case where PHP's 'magic_quotes_gpc' option           
		//     is enabled and automatically escapes quotation marks.                      
		if (get_magic_quotes_gpc()) {
		  $unescaped_post_data = stripslashes_deep($postData);
		} else {
		  $unescaped_post_data = $postData;
		}
		$form_data = json_decode($unescaped_post_data['data_json']);
		// If your form data has an 'Email Address' field, here's how you extract it:     
	
		//echo '<pre>form_data1'; print_R($form_data); die;
		$formDataArr = array();
		
		$formDataArr['name'] = isset($form_data->name[0]) ? $form_data->name[0] : '';
		$formDataArr['last_name'] = isset($form_data->last_name[0]) ? $form_data->last_name[0] : '';
		$formDataArr['email'] = isset($form_data->email[0]) ? $form_data->email[0] : '';
		$formDataArr['phone_number'] = isset($form_data->phone_number[0]) ? $form_data->phone_number[0] : '';
		$formDataArr['current_website_url'] = isset($form_data->current_website_url[0]) ? $form_data->current_website_url[0] : '';
		$formDataArr['additional_comments'] = isset($form_data->preferred_time_to_be_contacted__additional_comments[0]) ? $form_data->preferred_time_to_be_contacted__additional_comments[0] : '';
		$formDataArr['ip_address'] = isset($form_data->ip_address[0]) ? $form_data->ip_address[0] : '';
		$formDataArr['page_name'] = isset($form_data->page_name[0]) ? $form_data->page_name[0] : '';
		$formDataArr['page_id'] = isset($form_data->page_uuid[0]) ? $form_data->page_uuid[0] : '';
		$formDataArr['page_url'] = isset($form_data->page_url[0]) ? $form_data->page_url[0] : '';
		$formDataArr['variant'] = isset($form_data->variant[0]) ? $form_data->variant[0] : '';
		$formDataArr['is_delete'] = 0;
		$formDataArr['webhook_incoming_api_id'] = $webhook_api->id;
		$formDataArr['created'] = date('Y-m-d H:i:s');
			 
		return $formDataArr;
	}
	
	public function getDataFromZenplannerApi($postData,$webhook_api){
		
		$formDataArr = array();
		
		$formDataArr['name'] = isset($postData[$webhook_api->name_key]) ? $postData[$webhook_api->name_key] : '';
		$formDataArr['last_name'] = isset($postData[$webhook_api->last_name_key]) ? $postData[$webhook_api->last_name_key] : '';
		$formDataArr['email'] = isset($postData[$webhook_api->email_key]) ? $postData[$webhook_api->email_key] : '';
		$formDataArr['phone_number'] = isset($postData[$webhook_api->phone_key]) ? $postData[$webhook_api->phone_key] : '';
		if(empty($formDataArr['phone_number'])){
			$formDataArr['phone_number'] = isset($postData['phone']) ? $postData['phone'] : '';
		}
		$formDataArr['current_website_url'] = isset($postData[$webhook_api->school_url_key]) ? $postData[$webhook_api->school_url_key] : '';
		$formDataArr['school_name'] = isset($postData[$webhook_api->school_name_key]) ? $postData[$webhook_api->school_name_key] : '';
		
		$formDataArr['inquiry_date'] = '';
		if(isset($postData[$webhook_api->inquiry_date_key]) && !empty($postData[$webhook_api->inquiry_date_key])){
			$inquiry_date = str_replace(array("{ts '","'}"),'',$postData[$webhook_api->inquiry_date_key]);
			$formDataArr['inquiry_date'] = date('Y-m-d H:i:s', strtotime($inquiry_date));
		}
		
		$formDataArr['last_updated'] = '';
		if(isset($postData[$webhook_api->last_updated_key]) && !empty($postData[$webhook_api->last_updated_key])){
			$last_updated = str_replace(array("{ts '","'}"),'',$postData[$webhook_api->last_updated_key]);
			$formDataArr['last_updated'] = date('Y-m-d H:i:s', strtotime($last_updated));
		}
		
		/*$formDataArr['inquiry_date'] = (isset($postData[$webhook_api->inquiry_date_key]) && !empty($postData[$webhook_api->inquiry_date_key])) ?  : date('Y-m-d H:i:s');
		$formDataArr['last_updated'] = (isset($postData[$webhook_api->last_updated_key]) && !empty($postData[$webhook_api->last_updated_key])) ? $postData[$webhook_api->last_updated_key] : date('Y-m-d H:i:s'); */
		
		
		$formDataArr['location'] = isset($postData[$webhook_api->location_key]) ? $postData[$webhook_api->location_key] : '';
		$formDataArr['program'] = isset($postData[$webhook_api->program_key]) ? $postData[$webhook_api->program_key] : '';
		
		$formDataArr['is_delete'] = 0;
		$formDataArr['webhook_incoming_api_id'] = $webhook_api->id;
		$formDataArr['created'] = date('Y-m-d H:i:s');
		
		return $formDataArr;
	}


	public function getDataFromOtherWebhookApi($postData,$webhook_api){
		
		$formDataArr = array();
		
		$name = isset($postData[$webhook_api->name_key]) ? $postData[$webhook_api->name_key] : '';
		$last_name = isset($postData[$webhook_api->last_name_key]) ? $postData[$webhook_api->last_name_key] : '';
		$formDataArr['name'] = $name.' '.$last_name;
		
		$formDataArr['email'] = isset($postData[$webhook_api->email_key]) ? $postData[$webhook_api->email_key] : '';
		$formDataArr['phone'] = isset($postData[$webhook_api->phone_key]) ? $postData[$webhook_api->phone_key] : '';
		if(empty($formDataArr['phone'])){
			$formDataArr['phone'] = isset($postData['phone']) ? $postData['phone'] : '';
		}
		
		
		$formDataArr['location_id'] = NULL;
		$formDataArr['program_id'] = NULL;
		
		$this->db->where('id',1);
		$multi_location =  $this->query_model->getbyTable('tblconfigcalendar');
		
		$school_name = isset($postData[$webhook_api->location_key]) ? $postData[$webhook_api->location_key] : '';
		//$location = isset($postData[$webhook_api->location_key]) ? $postData[$webhook_api->location_key] : '';
		$formDataArr['school_name'] = $school_name;
		if(!empty($school_name) && $multi_location[0]->field_value == 1){
			
			$this->db->select('id');
			$location_detail = $this->query_model->getbySpecific('tblcontact','name',trim($school_name));
			
			if(!empty($location_detail)){
				$location_id = $location_detail[0]->id;
			}else{
				$main_location = $this->query_model->getbySpecific('tblcontact','main_location',1);
				$location_id = $main_location[0]->id;
			}
			$formDataArr['location_id'] = $location_id;
		}
		
		$program_name = isset($postData[$webhook_api->program_key]) ? $postData[$webhook_api->program_key] : '';
		$formDataArr['program_name'] = $program_name;
		if(!empty($program_name)){
			$program_detail = $this->query_model->getBySpecific("tblprogram",'program', $program_name);
			$formDataArr['program_id'] = !empty($program_detail) ? $program_detail[0]->id : 0;
		}
		
		
		
		$formDataArr['created'] = '';
		if(isset($postData[$webhook_api->inquiry_date_key]) && !empty($postData[$webhook_api->inquiry_date_key])){
			$created_date = str_replace(array("{ts '","'}"),'',$postData[$webhook_api->inquiry_date_key]);
			$formDataArr['created'] = date('Y-m-d H:i:s', strtotime($created_date));
		}
		
		$formDataArr['page_name'] = isset($postData[$webhook_api->page_name_key]) ? $postData[$webhook_api->page_name_key] : '';
		$formDataArr['page_id'] = isset($postData[$webhook_api->page_id_key]) ? $postData[$webhook_api->page_id_key] : '';
		$formDataArr['form_id'] = isset($postData['form_id']) ? $postData['form_id'] : '';
		$formDataArr['form_name'] = isset($postData['form_name']) ? $postData['form_name'] : '';
		$formDataArr['tag'] = isset($postData['tag']) ? $postData['tag'] : '';
		
		//$formDataArr['current_website_url'] = isset($postData[$webhook_api->school_url_key]) ? $postData[$webhook_api->school_url_key] : '';
		/*$formDataArr['location_id'] = isset($postData[$webhook_api->school_name_key]) ? $postData[$webhook_api->school_name_key] : '';
		
		
		
		$formDataArr['last_updated'] = '';
		if(isset($postData[$webhook_api->last_updated_key]) && !empty($postData[$webhook_api->last_updated_key])){
			$last_updated = str_replace(array("{ts '","'}"),'',$postData[$webhook_api->last_updated_key]);
			$formDataArr['last_updated'] = date('Y-m-d H:i:s', strtotime($last_updated));
		}
		
		*/
		
		
		//$formDataArr['is_delete'] = 0;
		//$formDataArr['webhook_incoming_api_id'] = $webhook_api->id;
		
		//$formDataArr['created'] = date('Y-m-d H:i:s');
		
		return $formDataArr;
	}
	
	
public function nylas(){
	
	$challenge_parameter = (isset($_GET["challenge"]) ? $_GET["challenge"] : null);

		if ($challenge_parameter) {
		
			$challenge_parameter = trim($challenge_parameter);
			
			header('Content-Type: text/plain');
			ob_clean(); 
			print trim($challenge_parameter); exit();
		
		}else{
			$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
			if($nylas_calendar_api[0]->type == 1){
			
				$webhook_reponse = $this->getNotification($nylas_calendar_api[0]->client_secret);
				
				$event_data = json_encode($webhook_reponse);
				
				$this->saveNylasEventWebhookData($event_data);
				
				/*$myfile = fopen("nylas_parameter.txt", "w") or die("Unable to open file!");
				fwrite($myfile, $event_data);
				fclose($myfile);*/
				
				header('Content-Type: text/plain');
				ob_clean(); 
				echo 200; exit();
			}
		}
   }
   
 public function reminders(){
     
	 $post_data = file_get_contents('php://input');
	 $myfile = fopen("nylas_parameter_reminders.txt", "w") or die("Unable to open file!");
	 fwrite($myfile, $post_data);
	 fclose($myfile);
	 
	 $bookingInfoData = !empty($post_data) ? json_decode($post_data) : '';
	
     $bookingInfo = array();
	 $bookingInfo['edit_hash'] = isset($bookingInfoData->booking->edit_hash) ? $bookingInfoData->booking->edit_hash : '';
	 $bookingInfo['event_id'] = isset($bookingInfoData->booking->calendar_event_id) ? $bookingInfoData->booking->calendar_event_id : '';
	 $bookingInfo['schedular_slug'] = isset($bookingInfoData->page->slug) ? $bookingInfoData->page->slug : '';
	 if(!empty($bookingInfo)){
		
		$event_id = $bookingInfo['event_id'];
		if (!file_exists('upload/nylas_event_ics_files/'.$event_id)) { 
			mkdir('upload/nylas_event_ics_files/'.$event_id, 0777, true);
		}
		
		$file_name = 'reminders.txt';
		$icsfile = fopen("upload/nylas_event_ics_files/$event_id/$file_name", "w") or die("Unable to open file!");
		fwrite($icsfile, json_encode($bookingInfo));
		fclose($icsfile);
		
	 }
	
 }
	

public function getNotification($client_secret): array
    {
        $data = file_get_contents('php://input');
        $code = $_SERVER['HTTP_X_NYLAS_SIGNATURE'] ?? '';
        $vrif = $this->xSignatureVerification($code, $data,$client_secret);

        // check if valid
        if (false === $vrif)
        {
           // throw new NylasException(null, 'not a valid nylas request');
        }

        // parse notification data
        return $this->parseNotification($data);
    }


public function xSignatureVerification(string $code, string $data, string $client_secret): bool
    {
        $conf = $client_secret; //$this->options->getClientSecret();

        $hash = hash_hmac('sha256', $data, $conf);

        return $code === $hash;
    }


 public function parseNotification(string $data): array
    {
        $data = json_decode($data, true, 512);
        $errs = JSON_ERROR_NONE !== json_last_error();

        // when not close the decode error
        /*if ($errs && $this->options->getAllOptions()['debug'])
        {
            $msg = 'Unable to parse response body into JSON: ';

            //throw new NylasException(null, $msg.\json_last_error());
        }*/

        // check deltas
        if (!isset($data['deltas']))
        {
           // throw new NylasException(null, 'invalid data');
        }

        return $data['deltas'];
    }
	
public function saveNylasEventWebhookData($eventdata = ''){
	
	if($_SERVER['HTTP_HOST'] == "localhost"){
		$eventdata = '';
		$myfile = fopen("nylas_parameter.txt", "r") or die("Unable to open file!");
		$eventdata =  fread($myfile,filesize("nylas_parameter.txt"));
		fclose($myfile);
	}
	
	
	$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
	if($nylas_calendar_api[0]->type == 1){
		
		if(!empty($eventdata)){
			$eventdata = json_decode($eventdata);
			//echo '<pre>eventdata'; print_r($eventdata); 
			if(isset($eventdata[0]) && !empty($eventdata[0])){ 
				$webhook_trigger = $eventdata[0]->object;
				$webhook_trigger_type = $eventdata[0]->type;
				$event_id = $eventdata[0]->object_data->id;
				$account_id = $eventdata[0]->object_data->account_id;
				
				if($_SERVER['HTTP_HOST'] == "localhost"){
					$account_id = '80rsb0w9x2jmwpy6zujgahb2z';
				}
				
				
				if($webhook_trigger == "event" && ( $webhook_trigger_type == "event.created" ||  $webhook_trigger_type == "event.updated" )&& !empty($event_id) && !empty($account_id)){
					
					if($nylas_calendar_api[0]->multi_calendar_check == 1){
						
						$this->db->select(array('id','name','nylas_calendar_access_token'));
						$contact_detail = $this->query_model->getbySpecific("tblcontact",'nylas_calendar_account_id',$account_id);
						
						$access_token = (isset($contact_detail[0]->nylas_calendar_access_token) && !empty($contact_detail[0]->nylas_calendar_access_token)) ? $contact_detail[0]->nylas_calendar_access_token : $nylas_calendar_api[0]->access_token;
						
					}else{
						$access_token = $nylas_calendar_api[0]->access_token;
					}
					
					$this->nylas_calendar_model->updateNylasEventByEventId($event_id,$account_id,$access_token); 
				}
				
			}
		}
	}
}


public function getallheaders_server() {
	$headers = [];
	foreach ($_SERVER as $name => $value) {
		if (substr($name, 0, 5) == 'HTTP_') {
			$headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
		}
	}
	return $headers;
}

public function gocardless(){
	
	$goCardlessDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
	$gocardless_payment = $goCardlessDetail[0]->gocardless_payment;
	$gocardless_webhook_secret = $goCardlessDetail[0]->gocardless_webhook_secret;
	
	
	
	if($gocardless_payment == 1 && !empty($gocardless_webhook_secret)){
		require 'vendor/gocardless/lib/loader.php';
		require 'vendor/gocardless/autoloader.php';
		
		
		// We recommend storing your webhook endpoint secret in an environment variable
		// for security
		//$webhook_endpoint_secret = ''; //GOCARDLESS_WEBHOOK_ENDPOINT_SECRET;
		
		$request_body = file_get_contents('php://input');

		$headers = $this->getallheaders_server();
		
		$signature_header = $headers["Webhook-Signature"];
		
		$html_str = '';
		$html_str .= $request_body;
		$html_str .= serialize($headers);
		$html_str .= 'signature_header - '. $signature_header;
		
		
		/*$myfile = fopen("gocardless_parameter.txt", "w") or die("Unable to open file!");
		fwrite($myfile, $html_str);
		fclose($myfile); die('passss');*/
		
		$payment_id = '';
		$payment_action = '';
				
		try {
			$events = \GoCardlessPro\Webhook::parse($request_body,
													$signature_header,
													$gocardless_webhook_secret);

			// Process the events...
			
			
			
			
			$order_unique_id = '';
			
			foreach ($events as $event) {
				
				$html_str .= 'event ID - '. $event->id;
				
					
				if(isset($event->links->billing_request_flow) &&  !empty($event->links->billing_request_flow) && isset($event->links->payment_request_payment)){
					
					$this->db->select(array('field','value','order_unique_id'));
					$this->db->where('field','billing_request_flow_id');
					$postFields = $this->query_model->getBySpecific('tbl_paypal_custom_fields','value',$event->links->billing_request_flow);
					
					$order_unique_id = !empty($postFields) ? $postFields[0]->order_unique_id : '';
					
					if(!empty($order_unique_id)){
						
						$this->db->select(array('field','value','order_unique_id'));
						$this->db->where('field','payment_id');
						$custom_payment_id = $this->query_model->getBySpecific('tbl_paypal_custom_fields','order_unique_id',$order_unique_id);
						
						if(empty($custom_payment_id)){
							$insertPostData = array();
							$insertPostData['order_unique_id'] = $order_unique_id;
							$insertPostData['field'] = 'payment_id';
							$insertPostData['value'] = $event->links->payment_request_payment;
							$this->query_model->insertData('tbl_paypal_custom_fields',$insertPostData);
							
							$payment_id = $event->links->payment_request_payment;
						}else{
							$payment_id = $custom_payment_id[0]->value;
							
						}
					}
					
				}
			}
			
			if(!empty($order_unique_id) && !empty($payment_id)){
				
				$client = new \GoCardlessPro\Client([
				  'access_token' => $goCardlessDetail[0]->gocardless_access_token,
				  'environment'  => ($goCardlessDetail[0]->gocardless_payment_mode == "sandbox") ?  \GoCardlessPro\Environment::SANDBOX :  \GoCardlessPro\Environment::LIVE
				]);
				
				try {
					// Use the 'get' method to retrieve payment details
					$payment = $client->payments()->get($payment_id);
					
					if(!empty($payment->status)){
						
						$this->db->select(array('id','field','value','order_unique_id'));
						$this->db->where('field','payment_action');
						$custom_payment_action = $this->query_model->getBySpecific('tbl_paypal_custom_fields','order_unique_id',$order_unique_id);
						
						if(empty($custom_payment_action)){
							
							$insertPostData = array();
							$insertPostData['order_unique_id'] = $order_unique_id;
							$insertPostData['field'] = 'payment_action';
							$insertPostData['value'] = $payment->status;
							$this->query_model->insertData('tbl_paypal_custom_fields',$insertPostData);
							
							$payment_action = $event->action;
						}else{
							
							$updatePostData = array();
							$insertPostData['value'] = $payment->status;
							$this->query_model->updateData('tbl_paypal_custom_fields','id', $custom_payment_action[0]->id, $insertPostData);
						}
					}
					
				} catch (\GoCardlessPro\Core\Exception\ApiException $e) {
					// Handle API errors
					//echo "Error: " . $e->getMessage() . "\n";
					//echo "HTTP status code: " . $e->getResponse()->getStatusCode() . "\n";
					//echo "Errors: " . print_r($e->getErrors(), true) . "\n";
				}
			
				/*
				foreach ($events as $event) {
					
					if(isset($event->links->payment) && isset($event->action) && $event->action != "created" && $event->action != "submitted"){
						
						$this->db->select(array('field','value','order_unique_id'));
						$this->db->where('field','payment_action');
						$custom_payment_action = $this->query_model->getBySpecific('tbl_paypal_custom_fields','order_unique_id',$order_unique_id);
						
						if(empty($custom_payment_action)){
							
							$insertPostData = array();
							$insertPostData['order_unique_id'] = $order_unique_id;
							$insertPostData['field'] = 'payment_action';
							$insertPostData['value'] = $event->action;
							$this->query_model->insertData('tbl_paypal_custom_fields',$insertPostData);
							
							$payment_action = $event->action;
						}
					}
				}*/
			}
			
			
			
			$html_str .= 'payment_id - '. $payment_id;
			$html_str .= 'payment_action - '. $payment_action;
			
			$myfile = fopen("gocardless_parameter.txt", "w") or die("Unable to open file!");
			fwrite($myfile, $html_str);
			fclose($myfile);

			header("HTTP/1.1 200 OK");
		} catch(\GoCardlessPro\Core\Exception\InvalidSignatureException $e) {
			header("HTTP/1.1 498 Invalid Token");
		}
	}
	
}


	public function save_transferd_lead(){
		
		
		/*$_POST = '';*/
		
		$result = array();
		$result['res'] = 0;
		
		$_POST = file_get_contents('php://input');
		
		$postData = json_decode($_POST, true);
		
		if ($postData === null && json_last_error() !== JSON_ERROR_NONE) {
			
		}else{
			//unset($postData['program_id']);
			
			if(isset($postData['program_name']) && !empty($postData['program_name'])){
				
				$this->db->limit(1);
				$this->db->select(array('id','program'));
				$program_detail = $this->query_model->getBySpecific('tblprogram','program',trim($postData['program_name']));
				if(!empty($program_detail)){
					$postData['program_id'] = $program_detail[0]->id;
				}
			}
			
			if(isset($postData['program_name'])){
				unset($postData['program_name']);
			}
			
			$postData['lead_source'] = (isset($postData['lead_source']) && $postData['lead_source'] == "facebook") ? 'Fb Lead (Hub)' : 'Hub';
			
			$this->db->insert('tblorders',$postData);
			
			$result['res'] = 1;
		}
		
		header('Content-Type: application/json');

		// Output the response as JSON
		echo json_encode($result);
	}
	

public function save_twilio_conversations(){
	
	//$this->updateTwilioConversactionTextFile($_POST);
	 
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1 && $twilioChatApi[0]->twilio_webhook_check == 1){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
			
				if($_SERVER['HTTP_HOST'] == "localhost"){
					//$responseData = '{"MessagingServiceSid":"MG3149a2baced5499c41b020a4bb1b517b","EventType":"onMessageAdded","Attributes":"{}","DateCreated":"2024-01-02T11:37:10.096Z","Index":"78","ChatServiceSid":"ISb435728b0a0d4ce28f149e71f8bec4d9","MessageSid":"IM3d07a23768ee4f958a89b1c25eb172d2","AccountSid":"ACa2b71717a199d02e574e2409769b2e5e","Source":"SMS","RetryCount":"0","Author":"+19548168779","ParticipantSid":"MB595a875f07ca410fa5dc776f01c67e66","Body":"1","ConversationSid":"CH01674dcd06b3417a81fae6209e060b11"}';
					
					//$response = json_decode($responseData);
					
				}else{
					$responseData = (isset($_POST) && !empty($_POST)) ? json_encode($_POST) : '';
					$response = json_decode($responseData);
				}
				
				
				if(isset($response) && !empty($response)){
					
					if(isset($response->ConversationSid) && !empty($response->ConversationSid)){
						if(isset($response->EventType) && ($response->EventType == "onMessageAdd" || $response->EventType == "onMessageAdded")){
							if(isset($response->MessageSid) && !empty($response->MessageSid)){
							
								$this->db->select(array('id'));
								$msg_exit = $this->query_model->getBySpecific('twilio_sms_messenger','chat_message_sid',$response->MessageSid);
								
								if(empty($msg_exit)){
									if(isset($response->Author)){
										if($response->Author != "Dojo Admin"){
											$this->getWebhookTwilioMessage($twilioChatApi,$response);
										}
									}
								}
								
								
							}
						}
					}
					
				}
			
		}
	}
	
}


public function getWebhookTwilioMessage($twilioChatApi, $response){
	
			if($_SERVER['HTTP_HOST'] == "localhost"){
				//$conversation_sid = "CHa412fc3ca1c94a8d976f27d51c26c582";
				//$conversation_sid = "CHbda1439c476f444a9b5aaa6422a5c67d";
				//$message_sid = "IM29f613744480472f8a2d9247be59fe46";
				//$message_sid = "IMeab26d118276453eb1e421b76fa82f0d";
			}else{
				$conversation_sid = $response->ConversationSid;
				$message_sid = $response->MessageSid;
			}
			
			
				
				$this->db->order_by('id','desc');
				$this->db->select(array('id','name','phone','chat_conversation_sid','conversation_type','sms_flow_id','msg_template_type','location_id'));
				$this->db->where('conversation_type !=','admin');
				$this->db->where_in('chat_conversation_sid',$conversation_sid);
				if($twilioChatApi[0]->type == 1  && $twilioChatApi[0]->multi_twilio_check == 1){
					$this->db->where('location_id >',0);
				}else{
					$this->db->where('location_id',0);
				}
				$twilio_user = $this->query_model->getBySpecific('twilio_sms_users','is_deleted',0);
				
				if(!empty($twilio_user)){
					
					$twilio_user = $twilio_user[0];
					
					date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
					include_once './vendor/Twilio/autoload.php';
					include_once("./vendor/Twilio/Rest/Client.php");
					
					$sid    = $twilioChatApi[0]->sid; # test sid
					$token  = $twilioChatApi[0]->token;# test token
					
					$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
					
					
					$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($twilio_user->location_id);
					
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$multi_twilio_result['twilio_admin_phone_number']));
					}else{
						$admin_phone_number = trim(str_replace(array("(",")"," ","-"),'',$twilioChatApi[0]->twilio_admin_phone_number));
					}
					$this->db->where('phone',$admin_phone_number);
					$adminUserRecord = $this->query_model->getBySpecific('twilio_sms_users','conversation_type','admin');
					
					if(!empty($twilio_user->chat_conversation_sid)){
						$twilio_user_id = $twilio_user->id;
						
						try{
							$msg = $twilio->conversations->v1->conversations($conversation_sid)
											 ->messages($message_sid)
											 ->fetch();
											 
							
							if(!empty($msg)){
								
								
								$date_object = $msg->dateCreated;
								$date_created = $date_object->format('Y-m-d H:i:s');
								
								$date_created = date('Y-m-d H:i:s');
								
								
								
								$twilio_user_id = $twilio_user->id;
								$twilio_user_name = $twilio_user->name;
								
								$insertSMSData = array();
								
								if($twilio_user->conversation_type == "admin"){
									if(!empty($msg->author)){
										$msg_user_id = explode('_',$msg->author);
										$msg_user_id = (isset($msg_user_id[1]) && !empty($msg_user_id[1])) ? $msg_user_id[1] : '';
										
										if(!empty($msg_user_id)){
											
											$this->db->select(array('id','name','phone','chat_conversation_sid','conversation_type'));
											$this->db->where('id',$msg_user_id);
											$user_detail = $this->query_model->getBySpecific('twilio_sms_users','is_deleted',0);
											
											if(!empty($user_detail)){
												$insertSMSData['sender_by'] = 'admin';
												$insertSMSData['admin_id'] = $twilio_user_id;
												$insertSMSData['sms_users_id'] = $user_detail[0]->id;
												$phone = $user_detail[0]->phone;
												$author_name = 'Dojo Admin';
												$reciever_by = 'student';
												$msg_type = 'admin_to_student';
												$twilio_user_name = $user_detail[0]->name;
												$twilio_user_id = $user_detail[0]->id;
											}
											
										}
									}
								}else{
									if($msg->author == "Dojo Admin"){
										$insertSMSData['sender_by'] = 'admin';
										$insertSMSData['admin_id'] = 0;
										
										$phone = (!empty($twilio_user) && !empty($twilio_user->phone)) ? $twilio_user->phone : '';
										$author_name = 'user_'.$twilio_user_id;
										$reciever_by = 'student';
										$msg_type = 'admin_to_student';
									}else{
										$insertSMSData['sender_by'] = 'student';
										$insertSMSData['admin_id'] = 0;
										
										$phone = $twilioChatApi[0]->twilio_admin_phone_number;
										$author_name = 'Dojo Admin';
										$reciever_by = 'admin';
										$msg_type = 'student_to_admin';
									}
									
									
									
									$insertSMSData['sms_users_id'] = $twilio_user_id;
								}
								
								
								$message = $msg->body;
								if($_SERVER['HTTP_HOST'] == "localhost"){
									$message = 1;
								}
								//$message = 1;
								$optionRepliesArr = array();
								$optionRepliesArr['res'] = 0;
								
								$admin_msg = !empty($message) ?  trim($message) : '';
								
								
								
								if($msg->author != "Dojo Admin"){  // $msg->author != "Dojo Admin"
									
									if(strlen($admin_msg) <= 3 && $twilioChatApi[0]->twilio_sms_flow_type == "sms_flow_automated"){
										$sms_template_options = $this->query_model->getBySpecific('twilio_sms_options_templates','sms_flow_id',$twilio_user->sms_flow_id);
										
										if(!empty($sms_template_options)){
											foreach($sms_template_options as $option){
												
												if (strpos($message, trim($option->option_key)) !== false) {
													
													$free_paid_template_types = array('free_trial_template','paid_trial_template');
													
													if(!empty($twilio_user->msg_template_type) && in_array($twilio_user->msg_template_type, $free_paid_template_types)){
														
														
													}else{
														$form_username = explode(' ',$twilio_user->name);
														$form_username = $form_username[0];
				
														$formData = array('name'=>$form_username,'phone'=> $twilio_user->phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
														$admin_msg_template = $this->query_model->replaceAutoResponderVaribles($option->value, $formData, '');
														
														
														$admin_msg = $admin_msg_template;
														
														$optionRepliesArr['res'] = 1;
														$optionRepliesArr['option'] = $option;
													}
												}
											}
										}
										
									}
									
									$message = $twilio_user->name.' sent you a message :- '. $admin_msg.'. To reply click :'.base_url().'admin/sms/chat/'.strtr(base64_encode($twilio_user->id), '+/', '-_');
								}
							
							
							
								//$insertSMSData['message'] = $msg->body;
								$insertSMSData['message'] = $admin_msg;
								$insertSMSData['created'] = $date_created;
								$insertSMSData['chat_message_sid'] = $msg->sid;
								
								if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
									$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
								}
								/*if($msg->author != "Dojo Admin"){
									echo '<pre>msg_exit'; print_r($msg);
									echo '<prE>insertSMSData'; print_r($insertSMSData); die;
								}*/
								
								
								
								$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
								$twilio_sms_msg_id = $this->db->insert_id();
								
								
								if($msg->author != "Dojo Admin"){
									$updateUserData = array();
									$updateUserData['is_msg_sent_by_phone'] = 1;
									$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateUserData);
								}
								
								/*if($msg->author != "Dojo Admin"){
									if( $twilioChatApi[0]->twilio_sms_flow_type == "sms_flow_automated"){
										//if(isset($optionRepliesArr['res']) && $optionRepliesArr['res'] == 1){
											$updateData['is_msg_sent_by_phone'] = 1;
										//}
									}else{
										$updateData['is_msg_sent_by_phone'] = 1;
									}
									
								}*/
								
								
								/*** convert twilio_user_id to admin user id ***/
								if($msg->author != "Dojo Admin"){
									$twilio_user_id = $adminUserRecord[0]->id;
								}
								$updateData = array();
								$updateData['chat_message_sid']  =  $msg->sid;
								$updateData['last_updated_date']  =  $date_created;
								
								$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateData);
								
								$msgData = array('twilio_user_id' => $twilio_user_id,'reciever_by'=>$reciever_by,'phone'=>$phone,'msg_type'=>$msg_type,'message'=>$message,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$twilio_user_name,'multi_twilio_result'=>$multi_twilio_result);
								
								
								
								//// delete msg before send again ////
								$chat_conversation_sid = $twilio_user->chat_conversation_sid;
								$chat_message_sid = $msg->sid;
								$delete_msg = $twilio->conversations->v1->conversations($chat_conversation_sid)
													  ->messages($chat_message_sid)
														  ->delete();
								
								// send again new msg admin or student ///
								$this->query_model->sendMsgTwilioChatApi($msgData);
								
								
								
								if(isset($optionRepliesArr['res']) && $optionRepliesArr['res'] == 1 &&  $twilioChatApi[0]->twilio_sms_flow_type == "sms_flow_automated"){
								
									$updateTwilioUserData = array();
									$updateTwilioUserData['lead_created'] = date('Y-m-d H:i:s');
									
									$this->query_model->update('twilio_sms_users', $twilio_user->id, $updateTwilioUserData);
									
									$template_msg_status = "sent";
									$form_username = explode(' ',$twilio_user->name);
									$form_username = $form_username[0];
									
									$formData = array('name'=>$form_username,'phone'=> $twilio_user->phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
								//	echo '<pre>formData'; print_r($formData); 
									$msg_template = $this->query_model->replaceAutoResponderVaribles($optionRepliesArr['option']->template, $formData, '');
								//	echo $msg_template; die;
									$insertSMSData = array();
									$insertSMSData['sender_by'] = 'admin';
									$insertSMSData['admin_id'] = 0;
									$insertSMSData['sms_users_id'] = $twilio_user->id;
									$insertSMSData['message'] = $msg_template;
									$insertSMSData['template_msg_type'] = '';
									$insertSMSData['template_msg_status'] = $template_msg_status;
									$insertSMSData['created'] = date('Y-m-d H:i:s');
									if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
										$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
									}
									
									$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
									$twilio_sms_msg_id = $this->db->insert_id();
									
									$phone = $twilio_user->phone;
									$author_name = 'Dojo Admin';
									//$msg_template = 'hello us1';
									
									$msgData = array('twilio_user_id' => $twilio_user->id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$msg_template,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$twilio_user->name,'twilio_returened_user_id'=>$twilio_user->id,'multi_twilio_result'=>$multi_twilio_result);
									
									$this->query_model->sendMsgTwilioChatApi($msgData);
									
								}
								
							}
						}catch (Exception $e) { 
							//echo 'messages Caught exception: ',  $e->getMessage(), "\n"; die;
						}
					}
					
					
					//die('passsss');
				}
											
			
			
				
				
			
}

public function updateTwilioConversactionTextFile($post_data = array()){
	
	$filePath = 'twilio_conversations.txt';
	
	// Open the file for reading
	$file = fopen($filePath, 'r');

	// Check if the file is successfully opened
	if ($file) {
		// Read the content of the file
		$currentContent = fread($file, filesize($filePath));

		// Close the file
		fclose($file);
		
		$newContent = $currentContent.'\n';
		$newContent .= "\n ".date('Y-m-d H:i:s').'\n';
		$newContent .= isset($post_data) ? json_encode($post_data) : '';

		// Open the file for writing (truncate the file)
		$file = fopen($filePath, 'w');

		// Check if the file is successfully opened for writing
		if ($file) {
			// Write the new content to the file
			fwrite($file, $newContent);

			// Close the file
			fclose($file);

			//echo "File updated successfully with new content.\n";
		} else {
			//echo "Error opening the file for writing.\n";
		}
	}	
		
	//echo 'connected'; die;
		
}



public function twilio_programable_sms(){ 

	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
			
				if($_SERVER['HTTP_HOST'] == "localhost"){
					$responseData = '{"ToCountry":"US","ToState":"NY","SmsMessageSid":"SM738d81387dab85b6ee6a14c5aa290dab","NumMedia":"0","ToCity":"NEW YORK","FromZip":"","SmsSid":"SM738d81387dab85b6ee6a14c5aa290dab","FromState":"","SmsStatus":"received","FromCity":"","Body":"Again messaging for detailed test to check response","FromCountry":"US","To":"+13472270477","MessagingServiceSid":"MG269906dcb0b74d9aae2ab1d587de19fc","ToZip":"10011","NumSegments":"1","MessageSid":"SM738d81387dab85b6ee6a14c5aa290dab","AccountSid":"ACa2b71717a199d02e574e2409769b2e5e","From":"+18888763656","ApiVersion":"2010-04-01"}';
					
					$response = json_decode($responseData);
					
					
				}else{
					$responseData = (isset($_POST) && !empty($_POST)) ? json_encode($_POST) : '';
					$response = json_decode($responseData);
				}
				
				
				if(isset($response) && !empty($response)){
					
					if(isset($response->SmsStatus) && $response->SmsStatus == "received"){
							if(isset($response->MessageSid) && !empty($response->MessageSid)){
								
								$this->db->select(array('id'));
								$msg_exit = $this->query_model->getBySpecific('bulk_sms_sent_messages','msg_sid',$response->MessageSid);
								
								if(empty($msg_exit)){
									$group_id = 0;
									$campaign_id = 0;
									
									
									$this->db->select('contact_id');
									$user_detail = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_phone_number',$response->From);
									if(!empty($user_detail)){
										
										$requestData = array(
												'contact_id' => $user_detail[0]->contact_id,
												'group_id' => $group_id,
												'campaign_id' => $campaign_id,
												'sender_by' => 'user',
												'msg_sid' => $response->MessageSid,
												'message' => $response->Body,
												'contact_phone_number' => $response->From,
												'contact_type' => 'reply',
												'scheduler_id' => 0,
												'msg_status' => 'success',
												'response_text' => '',
												'is_user_replied' => 1
												);
										
										
										$this->custom_functions_model->insert_contact_sent_message_data($requestData); 
										
										$updateSchedulerData = array();
										$updateSchedulerData['is_user_replied'] = 1;

										// Use query builder with where conditions for both 'contact_id' and 'contact_type'
										$this->db->where('contact_id', $user_detail[0]->contact_id);
										$this->db->where('contact_type', 'campaign');
										$this->db->update('bulk_sms_sent_messages', $updateSchedulerData);

									}
									
								}
								
								
							}
						}
					
				}
			
		}
	}
}


}
