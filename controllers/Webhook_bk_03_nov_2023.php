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
							
							//$order_id = 1468;
							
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
		
		
		$formDataArr['location_id'] = 0;
		$formDataArr['program_id'] = 0;
		
		$school_name = isset($postData[$webhook_api->location_key]) ? $postData[$webhook_api->location_key] : '';
		//$location = isset($postData[$webhook_api->location_key]) ? $postData[$webhook_api->location_key] : '';
		$formDataArr['school_name'] = $school_name;
		if(!empty($school_name)){
			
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

		$headers = getallheaders();
		
		$signature_header = $headers["Webhook-Signature"];
		
		$html_str = '';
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
						}
					}
					
				}
			}
			
			if(!empty($order_unique_id)){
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
				}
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

}
