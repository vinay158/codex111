<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Local_mail_model extends CI_Model{	
	
	public function requestSparkPostApi($action, $requestData){
		
		$request_result = array();
		
		if(!empty($requestData)){
					
			if($action == "send_email_by_template"){
				$request_result = $this->sendEmailByTemplateToElasticEmailApi( $requestData);
			}
		}
		
		return $request_result;		
		
	}
			
	public function sendEmailByTemplateToElasticEmailApi($requestData){
		
			$this->db->select(array('title','from_email','replyto_email','fb','email','instagram','youtube','yelp','google_reviews'));
			$site_setting = $this->query_model->getbyTable('tblsite');
			$site_title = $site_setting[0]->title;
			
			$sparkpost_template_id = '';
			$result = array();
			$result['response'] = 0;
			//echo '<pre>requestData'; print_r($requestData); die;
			$subject = (isset($requestData['subject']) && !empty($requestData['subject'])) ? $requestData['subject'] : '';
			$html = (isset($requestData['mail_template']) && !empty($requestData['mail_template'])) ? $requestData['mail_template'] : '';
			$recipient_name = (isset($requestData['recipient_name']) && !empty($requestData['recipient_name'])) ? $requestData['recipient_name'] : '';
			$recipient_email = (isset($requestData['recipient_email']) && !empty($requestData['recipient_email'])) ? $requestData['recipient_email'] : '';
			$participant_email = (isset($requestData['participant_email']) && !empty($requestData['participant_email'])) ? $requestData['participant_email'] : '';
			$mail_template_id = (isset($requestData['mail_template_id']) && !empty($requestData['mail_template_id'])) ? $requestData['mail_template_id'] : ''; 
			$is_calendar_template = (isset($requestData['is_calendar_template']) && !empty($requestData['is_calendar_template'])) ? $requestData['is_calendar_template'] : 0;
			$is_admin_mail = (isset($requestData['is_admin_mail']) && !empty($requestData['is_admin_mail'])) ? $requestData['is_admin_mail'] : 0;
			
			
			$event_ics_file = (isset($requestData['event_ics_file']) && !empty($requestData['event_ics_file'])) ? $requestData['event_ics_file'] : '';
			$event_id = (isset($requestData['event_id']) && !empty($requestData['event_id'])) ? $requestData['event_id'] : '';
			
			$template_id = (isset($requestData['template_id']) && !empty($requestData['template_id'])) ? $requestData['template_id'] : 0;
			
			$this->db->select('email_channel_name');
			$template_detail = $this->query_model->getBySpecific('tbl_elastic_mail_templates','id',$template_id);
			$email_channel_name = (!empty($template_detail) && !empty($template_detail[0]->email_channel_name)) ? $template_detail[0]->email_channel_name : '';
			
			// Note: sandbox is true then mail from address is : info@sparkpostbox.com    // template id : 6962077433458241801 or 6961497415304991863  sandbox true ke case me to mail send ho rhi h 
			// sandbos is false then mail from address is : info@dojoonlinemarketing.com  //template id :  6961495113202512439
			// if we are sending mail by template id then only sandbox true is working. and mail from address will be info@sparkpostbox.com
			//info@spbounce.dojoonlinemarketing.com
			
			$user_first_name = explode(' ',$recipient_name);
			$user_first_name = (isset($user_first_name[0]) && !empty($user_first_name[0])) ? ucfirst($user_first_name[0]) : '';
			
			
			
			$metaVaribles = $this->query_model->getByTable('tblmetavariable');
			$meta_varibles = $metaVaribles[0];
			
			$site_url = !empty($meta_varibles->url) ? rtrim($meta_varibles->url,'/') : '';
			
			
			$school_facebook_url = $site_setting[0]->fb;
			$school_email_address = $site_setting[0]->email;
			
			$is_multi_social_icon = $this->query_model->getBySpecific('tblconfigcalendar','id',9);
			
			
			$sparkpost_user_id = (isset($requestData['sparkpost_user_id']) && !empty($requestData['sparkpost_user_id'])) ? $requestData['sparkpost_user_id'] : 0;
			
			$this->db->select(array('location_id'));
			$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','id',$sparkpost_user_id);
			$selected_location_id = (isset($sparkpost_user_detail[0]->location_id) && !empty($sparkpost_user_detail[0]->location_id)) ? $sparkpost_user_detail[0]->location_id : 0;
			//echo '<pre>selected_location_id'; print_r($selected_location_id); die;
			
			
		
		
		if($is_calendar_template == 1 && !empty($event_id)){
			
			$this->db->select(array('id','location_id'));
			$this->db->where('participant_email',$participant_email);
			$event_detail = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_id',$event_id);
			$selected_location_id = $event_detail[0]->location_id;
			
		}
		
		$locationData = array();
		$locationData['SITE_TITLE'] = $site_title;
		$locationData['SCHOOL_OWNER_NAME'] = !empty($meta_varibles->meta_school_owner_name) ? $meta_varibles->meta_school_owner_name : ' ';
		$locationData['SCHOOL_URL'] = $site_url;
		$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($site_setting[0]->fb) ? $site_setting[0]->fb : ' ';
		$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($site_setting[0]->instagram) ? $site_setting[0]->instagram : ' ';
		$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($site_setting[0]->youtube) ? $site_setting[0]->youtube : ' ';
		$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($site_setting[0]->yelp) ? $site_setting[0]->yelp : ' ';
		$locationData['SCHOOL_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
		
		
		
		$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($selected_location_id);
		
		$from_email_name = $site_title;
		
		
		
		if($is_admin_mail == 1){
			$from_email_address = $site_setting[0]->from_email;
			$reply_to = $site_setting[0]->replyto_email;
		}else{
			$from_email_address = $site_setting[0]->email;
			$reply_to = $site_setting[0]->email;
		}
		
		//$return_path = $site_setting[0]->from_email;
		
		
		
		$is_multi_record_exit = 0;
		
		if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
			
			$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','instagram','youtube','yelp','google_reviews','main_instructor','nylas_calendar_school_owner_name'));
			$location_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_nylas_result['location_id']);
			
			//$from_email_name = !empty($location_detail) ? $location_detail[0]->name : $from_email_name;
			//$from_email_address = $location_detail[0]->email;
			
			if(!empty($location_detail)){
				
				if($is_admin_mail == 0){
					$from_email_address = $location_detail[0]->email;
					$reply_to = $location_detail[0]->email;
				}
				
				$is_multi_record_exit = 1;
				
				$locationData['SCHOOL_LOCATION_NAME'] = !empty($location_detail[0]->name) ? $location_detail[0]->name : ' ';
				$locationData['SCHOOL_LOCATION_PHONE_NUMBER'] = !empty($location_detail[0]->phone) ? $location_detail[0]->phone : ' ';
				$locationData['SCHOOL_LOCATION_EMAIL'] = !empty($location_detail[0]->email) ? $location_detail[0]->email : ' ';
				$locationData['SCHOOL_LOCATION_ADDRESS'] = !empty($location_detail[0]->address) ? $location_detail[0]->address :' ';
				$locationData['SCHOOL_LOCATION_SUITE'] = !empty($location_detail[0]->suite) ? $location_detail[0]->suite : ' ';
				$locationData['SCHOOL_LOCATION_CITY'] = !empty($location_detail[0]->city) ? $location_detail[0]->city : ' ';
				$locationData['SCHOOL_LOCATION_STATE'] = !empty($location_detail[0]->state) ? $location_detail[0]->state : ' ';
				$locationData['SCHOOL_LOCATION_ZIP_CODE'] = !empty($location_detail[0]->zip) ? $location_detail[0]->zip : ' ';
				$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'] = !empty($location_detail[0]->main_instructor) ? $location_detail[0]->main_instructor : $meta_varibles->main_instructor;
				$locationData['SCHOOL_OWNER_NAME'] = !empty($location_detail[0]->nylas_calendar_school_owner_name) ? $location_detail[0]->main_instructor : $meta_varibles->meta_school_owner_name;
				
				if($is_multi_social_icon[0]->field_value == 1){
					
					//$locationData['SCHOOL_LOCATION_GOOGLE_REVIEWS_URL'] = $location_detail[0]->google_reviews;
					$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($location_detail[0]->fb) ? $location_detail[0]->fb : ' ';
					$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($location_detail[0]->instagram) ? $location_detail[0]->instagram : ' ';
					$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($location_detail[0]->youtube) ? $location_detail[0]->youtube : ' ';
					$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($location_detail[0]->yelp) ? $location_detail[0]->yelp : ' ';
					
				}
			}
		}
		
		if($is_multi_record_exit == 0){
			
			$locationData['SCHOOL_LOCATION_NAME'] = !empty($meta_varibles->meta_school_name) ? $meta_varibles->meta_school_name : ' ';
			$locationData['SCHOOL_LOCATION_PHONE_NUMBER'] = !empty($meta_varibles->phone) ? $meta_varibles->phone : ' ';
			$locationData['SCHOOL_LOCATION_EMAIL'] = $school_email_address;
			$locationData['SCHOOL_LOCATION_ADDRESS'] = ' ';
			$locationData['SCHOOL_LOCATION_SUITE'] = !empty($meta_varibles->suite) ? $meta_varibles->suite : ' ';
			$locationData['SCHOOL_LOCATION_CITY'] = !empty($meta_varibles->meta_city) ? $meta_varibles->meta_city : ' ';
			$locationData['SCHOOL_LOCATION_STATE'] = !empty($meta_varibles->meta_state) ? $meta_varibles->meta_state : ' ';
			$locationData['SCHOOL_LOCATION_ZIP_CODE'] = !empty($meta_varibles->zip) ? $meta_varibles->zip : ' ';
			$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
		}
		
		
		$html = $this->replaceEmailVaribles($locationData,$html);
		$subject = $this->replaceEmailVaribles($locationData,$subject);
		
		
		$result = array();
		$result['response'] = 0;
		
		if($is_calendar_template == 1){
			
			//echo 'event_id==>'.$event_id; die;
			$filePath = __DIR__.'/upload/nylas_event_ics_files/'.$event_id.'/';
			if($_SERVER['HTTP_HOST'] == "localhost"){
				$filePath = str_replace('\application\models','',$filePath);
			}else{
				$filePath = str_replace('/application/models','',$filePath);
			}
			
			$fileName = $event_ics_file;
			$fileType = mime_content_type($filePath.$fileName);
			$fileData = base64_encode(file_get_contents($filePath.$fileName));
			
			//echo $fileName.'==>'.$fileType.'==>'.$fileData.'==>'.$filePath.$fileName;
			
			$config['charset'] = 'UTF-8';
			$config['wordwrap'] = TRUE;
			$config['mailtype'] = "html";
			
			$this->email->initialize($config);

			$this->email->from($from_email_address,$from_email_name);

			$this->email->reply_to($reply_to, $site_title);

			$this->email->to($recipient_email,$recipient_name);	

			$this->email->subject($subject);

			$this->email->message($html);
			
			$this->email->attach($filePath.$fileName);
			
			$this->email->send();
			
			$result['response'] = 1;
			$result['transaction_id'] = '';
			$result['email_id'] = uniqid();
			
		}
		/*echo '<pre>recipient_email'; print_r($recipient_email);
		echo '<pre>from_email_address'; print_r($from_email_address);
		echo '<pre>reply_to'; print_r($reply_to);
		echo '<pre>requestData'; print_r($requestData);
		echo '<pre>multi_nylas_result'; print_r($multi_nylas_result);
		echo '<pre>locationData'; print_r($locationData);
		echo '<pre>html'; print_r($html);
		echo '<pre>subject'; print_r($subject); 
		die('passsss');*/
			return $result;
			
	}
	

public function replaceEmailVaribles($locationData = '',$data = ''){
		
		$content = str_replace(
							array(
								'{SITE_TITLE}',
								'{SCHOOL_OWNER_NAME}',
								'{SCHOOL_MASTER_INSTRUCTOR}',
								'{SCHOOL_URL}',
								'{SCHOOL_LOCATION_NAME}',
								'{SCHOOL_LOCATION_PHONE_NUMBER}',
								'{SCHOOL_LOCATION_EMAIL}',
								'{SCHOOL_LOCATION_ADDRESS}',
								'{SCHOOL_LOCATION_SUITE}',
								'{SCHOOL_LOCATION_CITY} ',
								'{SCHOOL_LOCATION_STATE}',
								'{SCHOOL_LOCATION_ZIP_CODE}',
								'{SCHOOL_LOCATION_FACEBOOK_URL}',
								'{SCHOOL_LOCATION_INSTAGRAM_URL}',
								'{SCHOOL_LOCATION_YOUTUBE_URL}',
								'{SCHOOL_LOCATION_YELP_URL}',
								'{SCHOOL_LOCATION_MASTER_INSTRUCTOR}'
								), 
								array(
									$locationData['SITE_TITLE'],
									$locationData['SCHOOL_OWNER_NAME'],
									$locationData['SCHOOL_MASTER_INSTRUCTOR'],
									$locationData['SCHOOL_URL'],
									$locationData['SCHOOL_LOCATION_NAME'],
									$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],
									$locationData['SCHOOL_LOCATION_EMAIL'],
									$locationData['SCHOOL_LOCATION_ADDRESS'],
									$locationData['SCHOOL_LOCATION_SUITE'],
									$locationData['SCHOOL_LOCATION_CITY'],
									$locationData['SCHOOL_LOCATION_STATE'],
									$locationData['SCHOOL_LOCATION_ZIP_CODE'],
									$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],
									$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],
									$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],
									$locationData['SCHOOL_LOCATION_YELP_URL'],
									$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
								), $data);
								
		return $content;
		
	
}
		
		
public function sendLocalServerMailToAdmin($email_type = "", $postData,$extraContentArr = array()){
	
	if($email_type == "fb_lead_admin_mail"){
		
		$this->db->where('title','FB Lead Notification');
		$mail_template_detail = $this->query_model->getBySpecific('tbl_form_autoresponders','type','admin');
		
		if(!empty($mail_template_detail)){
			
			$formData = $this->query_model->setFormDataValueInFormat($postData);
			
			$subject_content = $this->query_model->getMetaDescReplace($mail_template_detail[0]->subject);
			$description_content = $this->query_model->getMetaDescReplace($mail_template_detail[0]->description);
			
			$subject = $this->query_model->replaceAutoResponderVaribles($subject_content, $formData,$extraContentArr);
			$msg_body = $this->query_model->replaceAutoResponderVaribles($description_content, $formData,$extraContentArr);
			
			
			$this->db->select(array('title','email','from_email','replyto_email','cc_email'));
			$site_setting = $this->query_model->getbyTable('tblsite');
			
			$this->db->where('id',1);
			$is_multi_location = $this->query_model->getbyTable("tblconfigcalendar");
			
			$reciver_email_address = $site_setting[0]->email;
			$site_title = $site_setting[0]->title;
			$reply_to_email = $site_setting[0]->replyto_email;
			$from_email = $site_setting[0]->from_email;
			$cc_email = $site_setting[0]->cc_email;
			$email = $formData['email'];
			$username = $formData['name'];
			
			if($is_multi_location[0]->field_value == 1 && isset($postData['location_id']) && !empty($postData['location_id'])){
				
				$this->db->select(array('id','email'));
				$location_detail = $this->query_model->getBySpecific('tblcontact','id',$postData['location_id']);
				if(!empty($location_detail)){
					$reciver_email_address = $location_detail[0]->email;
				}
			}
			
			
			/*echo 'reciver_email_address==>'.$reciver_email_address.'<br/>';
			echo 'reciver_name==>'.$site_title.'<br/>';
			echo 'reply_to_email==>'.$reply_to_email.'<br/>';
			echo 'from_email==>'.$from_email.'<br/>';
			echo 'cc_email==>'.$cc_email.'<br/>';
			echo 'email==>'.$email.'<br/>';
			echo 'subject==>'.$subject.'<br/>';
			echo 'msg_body==>'.$msg_body.'<br/>';*/
		
			$config['charset'] = 'UTF-8';
			$config['wordwrap'] = TRUE;
			$config['mailtype'] = "html";
			$this->email->initialize($config);
			$this->email->to($reciver_email_address,$site_title);
			if(!empty($from_email)){
				$this->email->from($from_email,$site_title);
			}
			if(!empty($email)){
				$this->email->reply_to($email,$username);
			}
			if(!empty($cc_email)){
				$this->email->bcc($cc_email,$site_title);
			}
			
			$this->email->subject($subject);

			$this->email->message($msg_body);
			
			$this->email->send();
			
			
			
		}
	}
}


		
public function sendProductOrderMailToAdmin($email_type = "", $email_template_type, $order_id,$extraContentArr = array()){
	
	if($email_type == "send_product_order_mail"){
		
		$this->db->where('template_type',$email_template_type);
		$mail_template_detail = $this->query_model->getBySpecific('tbl_product_order_templates','type','email');
		
		if(!empty($mail_template_detail)){
			
			$this->db->where('is_delete',0);
			$order = $this->query_model->getBySpecific('tbl_product_orders','id',$order_id);
			$order = $order[0];
			
			//$formData = $this->query_model->setFormDataValueInFormat($postData);
			/*$formData = array(
							'name' => $order->name,
							'email' => $order->email,
							'phone' => $order->phone,
							'last_name' => $order->last_name,
							);*/
			
			$subject_content = $this->query_model->getMetaDescReplace($mail_template_detail[0]->subject);
			$description_content = $this->query_model->getMetaDescReplace($mail_template_detail[0]->description);
			
			//$subject = $this->query_model->replaceAutoResponderVaribles($subject_content, $formData,$extraContentArr);
			//$msg_body = $this->query_model->replaceAutoResponderVaribles($description_content, $formData,$extraContentArr);
			
			$subject = $this->custom_functions_model->replaceOrderInfoKeywords($subject_content, $order,$extraContentArr);
			$msg_body = $this->custom_functions_model->replaceOrderInfoKeywords($description_content, $order,$extraContentArr);
			
			
			
			$this->db->select(array('title','email','from_email','replyto_email','cc_email'));
			$site_setting = $this->query_model->getbyTable('tblsite');
			
			$this->db->where('id',1);
			$is_multi_location = $this->query_model->getbyTable("tblconfigcalendar");
			
			$reciver_email_address = $site_setting[0]->email;
			$site_title = $site_setting[0]->title;
			$reply_to_email = $site_setting[0]->replyto_email;
			$from_email = $site_setting[0]->from_email;
			$cc_email = $site_setting[0]->cc_email;
			$email = $order->email;
			$username = $order->name;
			
			$this->db->select(array('id','email'));
			$mainLocationDetail = $this->query_model->getBySpecific('tblcontact','main_location',1);
		
			if($is_multi_location[0]->field_value == 1){
				if(!empty($mainLocationDetail[0]->email)){
					$reciver_email_address = $mainLocationDetail[0]->email;
				}
			}
			
			if(!empty($reciver_email_address)){
				
				$config['charset'] = 'UTF-8';
				$config['wordwrap'] = TRUE;
				$config['mailtype'] = "html";
				$this->email->initialize($config);
				$this->email->to($reciver_email_address,$site_title);
				if(!empty($from_email)){
					$this->email->from($from_email,$site_title);
				}
				if(!empty($email)){
					$this->email->reply_to($email,$username);
				}
				if(!empty($cc_email)){
					$this->email->bcc($cc_email,$site_title);
				}
				
				$this->email->subject($subject);

				$this->email->message($msg_body);
				
				$this->email->send();
			}	
			
			
		}
	}
}


		
public function sendForgotPasswordMailToCustomer($email_type = "", $email_template_type, $user_id,$extraContentArr = array(),$active_api = "local_email"){

	if($email_type == "send_forgot_password_mail"){
		
		$this->db->where('mail_type',$email_template_type);
		$mail_template_detail = $this->query_model->getBySpecific('tbl_form_autoresponders','type','customer');
		
		if(!empty($mail_template_detail)){
			
			$this->db->select(array('fname','lname','email'));
			$this->db->where('id', $user_id);
			$user_detail =$this->query_model->getBySpecific('tbladmin','user_level',2);
			
			$postData = array(
							'name' => $user_detail[0]->fname,
							'email' => $user_detail[0]->email,
							'last_name' => $user_detail[0]->lname,
							);
			$formData = $this->query_model->setFormDataValueInFormat($postData);
			
			$subject_content = $this->query_model->getMetaDescReplace($mail_template_detail[0]->subject);
			$description_content = $this->query_model->getMetaDescReplace($mail_template_detail[0]->description);
			
			$subject = $this->query_model->replaceAutoResponderVaribles($subject_content, $formData,$extraContentArr);
			$msg_body = $this->query_model->replaceAutoResponderVaribles($description_content, $formData,$extraContentArr);
			
			
			
			$this->db->select(array('title','email','from_email','replyto_email','cc_email'));
			$site_setting = $this->query_model->getbyTable('tblsite');
			
			$this->db->where('id',1);
			$is_multi_location = $this->query_model->getbyTable("tblconfigcalendar");
			
			$reciver_email_address = $user_detail[0]->email;
			$site_title = $site_setting[0]->title;
			$reply_to_email = $site_setting[0]->replyto_email;
			$from_email = $site_setting[0]->from_email;
			$cc_email = $site_setting[0]->cc_email;
			//$email = $order->email;
			$username = $user_detail[0]->fname;
			
			
			if($active_api == "elastic_mail"){
				
				$elasticEmailDetail = $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
				
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
				
				require_once('vendor/elasticemail/autoload.php');
				
				
				 $config = ElasticEmail\Configuration::getDefaultConfiguration()
				->setApiKey('X-ElasticEmail-ApiKey', $elasticEmailDetail[0]->api_key);
				
				$apiInstance = new ElasticEmail\Api\EmailsApi(
					new GuzzleHttp\Client(),
					$config
				);
				
				
			
				$result = array();
				$result['response'] = 0;
				
				$email_channel_name = $email_template_type;
				
				$this->db->select(array('title'));
				$site_setting = $this->query_model->getbyTable('tblsite');
				$site_title = $site_setting[0]->title;
				$from_email_name = $site_title;
				
				$from_email_address = $elasticEmailDetail[0]->from_email;
				$replyto_email_address = $elasticEmailDetail[0]->reply_to_email;
				
				$this->db->select('id');
				$mainLocationDetail = $this->query_model->getBySpecific('tblcontact','main_location',1);
				
				$selected_location_id = !empty($mainLocationDetail) ? $mainLocationDetail[0]->id : 0;
				
				$multi_elastic_result = $this->query_model->elasticEmailSingleOrMultiLocation($selected_location_id);
				if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
					if(isset($multi_elastic_result['from_email']) && !empty($multi_elastic_result['from_email'])){
						$from_email_address = $multi_elastic_result['from_email'];
						$replyto_email_address = isset($multi_elastic_result['reply_to_email']) ? $multi_elastic_result['reply_to_email'] : '';
					}
				}
				
				
				 $email = new \ElasticEmail\Model\EmailMessageData(array(
					"recipients" => array(
						new \ElasticEmail\Model\EmailRecipient(array("name"=>$username,"email" => $reciver_email_address))
					),
					"content" => new \ElasticEmail\Model\EmailContent(array(
						"body" => array(
							new \ElasticEmail\Model\BodyPart(array(
								"content_type" => "HTML",
								"charset" => "utf-8",
								"content" => $msg_body
							))
						),
						"from" => $from_email_name.'<'.$from_email_address.'>',
						"reply_to" => $from_email_name.'<'.$replyto_email_address.'>',
						"subject" => $subject,
					)),
					"options" => new \ElasticEmail\Model\Options([
						"channel_name" => $email_channel_name,
						"track_opens" => true,
						"track_clicks" => true
					])
				));
				 
				try {
					$response = $apiInstance->emailsPost($email);
					
					/*$result['response'] = 1;
					$result['transaction_id'] = isset($response['transaction_id']) ? $response['transaction_id'] : '';
					$result['email_id'] = isset($response['message_id']) ? $response['message_id'] : '';*/
					
					
				} catch (Exception $e) {
					//echo 'Exception when calling EE API: ', $e->getMessage(), PHP_EOL;
				}
				//die('passs');
			
			}else{
				
				if(!empty($reciver_email_address)){
				
					$config['charset'] = 'UTF-8';
					$config['wordwrap'] = TRUE;
					$config['mailtype'] = "html";
					$this->email->initialize($config);
					$this->email->to($reciver_email_address,$username);
					if(!empty($from_email)){
						$this->email->from($from_email,$site_title);
					}
					if(!empty($reply_to_email)){
						$this->email->reply_to($reply_to_email,$site_title);
					}
					/*if(!empty($cc_email)){
						$this->email->bcc($cc_email,$site_title);
					}*/
					
					$this->email->subject($subject);

					$this->email->message($msg_body);
					
					$this->email->send();
				}
			}
			
		}
	}
}
	
	
	
}