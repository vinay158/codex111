<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Elastic_mail_model extends CI_Model{	
	
	public function requestSparkPostApi($action, $requestData){
		
		
		$elasticEmailDetail = $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		
		$request_result = array();
		
		if(!empty($elasticEmailDetail)){
			
			if($elasticEmailDetail[0]->type == 1 && !empty($elasticEmailDetail[0]->api_key)){
				
				if(!empty($requestData)){
					
					if($action == "send_email_by_template"){
						$request_result = $this->sendEmailByTemplateToElasticEmailApi($elasticEmailDetail, $requestData);
					}elseif($action == "metrics_templates"){
						$request_result = $this->metricsTemplateToElasticEmailApi($elasticEmailDetail, $requestData);
					}elseif($action == "send_campaign_bulk_emails"){
						$request_result = $this->sendBulkEmailByTemplateApi($elasticEmailDetail, $requestData);
					}elseif($action == "resend_campaign_email"){
						$request_result = $this->resendBulkCampaignMail($elasticEmailDetail, $requestData);
					}elseif($action == "campaign_metrics_records"){
						$request_result = $this->getElasticMailMetricsByChannelName($elasticEmailDetail, $requestData);
					}elseif($action == "get_sent_email_status"){
						$request_result = $this->getElasticSentMailStatus($elasticEmailDetail, $requestData);
					}elseif($action == "send_product_order_mail"){
						$request_result = $this->sendProductOrderEmailApi($elasticEmailDetail, $requestData);
					}
					
				}
				
			}
		}
		
		return $request_result;		
		
	}
			
	public function sendEmailByTemplateToElasticEmailApi($elasticEmailDetail,$requestData){
			
			require_once('vendor/elasticemail/autoload.php');
			 
			 $config = ElasticEmail\Configuration::getDefaultConfiguration()
            ->setApiKey('X-ElasticEmail-ApiKey', $elasticEmailDetail[0]->api_key);
			
			$apiInstance = new ElasticEmail\Api\EmailsApi(
				new GuzzleHttp\Client(),
				$config
			);
			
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
			
			$this->db->select(array('title'));
			$site_setting = $this->query_model->getbyTable('tblsite');
			$site_title = $site_setting[0]->title;
			
			$reply_to = $elasticEmailDetail[0]->reply_to_email;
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
			
			$this->db->select(array('fb','email','instagram','youtube','yelp','google_reviews','from_email','replyto_email'));
			$site_setting = $this->query_model->getbyTable("tblsite");
			//echo '<pre>site_setting'; print_r($site_setting); die;
			$school_facebook_url = $site_setting[0]->fb;
			$school_email_address = $site_setting[0]->email;
			
			$is_multi_social_icon = $this->query_model->getBySpecific('tblconfigcalendar','id',9);
			
			
			$sparkpost_user_id = (isset($requestData['sparkpost_user_id']) && !empty($requestData['sparkpost_user_id'])) ? $requestData['sparkpost_user_id'] : 0;
			
			$this->db->select(array('location_id'));
			$sparkpost_user_detail = $this->query_model->getBySpecific('tbl_sparkpost_mail_users','id',$sparkpost_user_id);
			$selected_location_id = (isset($sparkpost_user_detail[0]->location_id) && !empty($sparkpost_user_detail[0]->location_id)) ? $sparkpost_user_detail[0]->location_id : 0;
			//echo '<pre>selected_location_id'; print_r($selected_location_id); die;
			
			
		$return_path = $elasticEmailDetail[0]->from_email;
		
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
		
		
		
		$multi_elastic_result = $this->query_model->elasticEmailSingleOrMultiLocation($selected_location_id);
		$from_email_name = $site_title;
		$from_email_address = $elasticEmailDetail[0]->from_email;
		$replyto_email_address = $elasticEmailDetail[0]->reply_to_email;
		//echo 'selected_location_id=>'.$selected_location_id;
		//echo '<pre>multi_elastic_result'; print_r($multi_elastic_result); die;
		
		$is_multi_record_exit = 0;
		
		if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
			if(isset($multi_elastic_result['from_email']) && !empty($multi_elastic_result['from_email'])){
				
				$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','instagram','youtube','yelp','google_reviews','main_instructor','nylas_calendar_school_owner_name'));
				$location_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_elastic_result['location_id']);
				
				//$from_email_name = !empty($location_detail) ? $location_detail[0]->name : $from_email_name;
				$from_email_address = $multi_elastic_result['from_email'];
				$replyto_email_address = isset($multi_elastic_result['reply_to_email']) ? $multi_elastic_result['reply_to_email'] : '';
				if(!empty($location_detail)){
					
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
					$locationData['SCHOOL_OWNER_NAME'] = !empty($location_detail[0]->nylas_calendar_school_owner_name) ? $location_detail[0]->nylas_calendar_school_owner_name : $meta_varibles->meta_school_owner_name;
					
					if($is_multi_social_icon[0]->field_value == 1){
						
						//$locationData['SCHOOL_LOCATION_GOOGLE_REVIEWS_URL'] = $location_detail[0]->google_reviews;
						$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($location_detail[0]->fb) ? $location_detail[0]->fb : ' ';
						$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($location_detail[0]->instagram) ? $location_detail[0]->instagram : ' ';
						$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($location_detail[0]->youtube) ? $location_detail[0]->youtube : ' ';
						$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($location_detail[0]->yelp) ? $location_detail[0]->yelp : ' ';
						
					}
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
		
		//$replyto_email_address = $from_email_address;
		
		if($is_admin_mail == 1){
			/*$from_email_address = $site_setting[0]->from_email;
			$replyto_email_address = $site_setting[0]->replyto_email;*/
			
			$from_email_address = 'noreply@'.$_SERVER['HTTP_HOST'];
			$replyto_email_address = $from_email_address;
		}
		
		//echo '<pre>locationData'; print_r($locationData);
		
		$result = array();
		$result['response'] = 0;
		if($is_calendar_template != 1){
			
			
			 $email = new \ElasticEmail\Model\EmailMessageData(array(
				"recipients" => array(
					new \ElasticEmail\Model\EmailRecipient(array("name"=>$recipient_name,"email" => $recipient_email))
				),
				"content" => new \ElasticEmail\Model\EmailContent(array(
					"body" => array(
						new \ElasticEmail\Model\BodyPart(array(
							"content_type" => "HTML",
							"charset" => "utf-8",
							"content" => $html
						))
					),
					"from" => $from_email_name.'<'.$from_email_address.'>',
					"reply_to" => $from_email_name.'<'.$replyto_email_address.'>',
					"subject" => $subject,
					"merge" => array(
									'FIRSTNAME' => $user_first_name,
									'EMAIL'=>$recipient_email,
									'SITE_TITLE'=>$locationData['SITE_TITLE'],
									'SCHOOL_OWNER_NAME'=>$locationData['SCHOOL_OWNER_NAME'],
									'SCHOOL_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_MASTER_INSTRUCTOR'],
									'SCHOOL_URL'=>$locationData['SCHOOL_URL'],
									'SCHOOL_LOCATION_NAME'=>$locationData['SCHOOL_LOCATION_NAME'],
									'SCHOOL_LOCATION_PHONE_NUMBER'=>$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],
									'SCHOOL_LOCATION_EMAIL'=>$locationData['SCHOOL_LOCATION_EMAIL'],
									'SCHOOL_LOCATION_ADDRESS'=>$locationData['SCHOOL_LOCATION_ADDRESS'],
									'SCHOOL_LOCATION_SUITE'=>$locationData['SCHOOL_LOCATION_SUITE'],
									'SCHOOL_LOCATION_CITY'=>$locationData['SCHOOL_LOCATION_CITY'],
									'SCHOOL_LOCATION_STATE'=>$locationData['SCHOOL_LOCATION_STATE'],
									'SCHOOL_LOCATION_ZIP_CODE'=>$locationData['SCHOOL_LOCATION_ZIP_CODE'],
									'SCHOOL_LOCATION_FACEBOOK_URL'=>$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],
									'SCHOOL_LOCATION_INSTAGRAM_URL'=>$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],
									'SCHOOL_LOCATION_YOUTUBE_URL'=>$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],
									'SCHOOL_LOCATION_YELP_URL'=>$locationData['SCHOOL_LOCATION_YELP_URL'],
									'SCHOOL_LOCATION_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
									'MAIN_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
								),
				)),
				"options" => new \ElasticEmail\Model\Options([
					"channel_name" => $email_channel_name,
					"track_opens" => true,
					"track_clicks" => true
				])
			));
			 
			try {
				$response = $apiInstance->emailsPost($email);
				
				$result['response'] = 1;
				$result['transaction_id'] = isset($response['transaction_id']) ? $response['transaction_id'] : '';
				$result['email_id'] = isset($response['message_id']) ? $response['message_id'] : '';
				
				
			} catch (Exception $e) {
				//echo 'Exception when calling EE API: ', $e->getMessage(), PHP_EOL;
			}
		}else{
			
			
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
			
			$email = new \ElasticEmail\Model\EmailMessageData(array(
				"recipients" => array(
					new \ElasticEmail\Model\EmailRecipient(array("name"=>$recipient_name,"email" => $recipient_email))
				),
				"content" => new \ElasticEmail\Model\EmailContent(array(
					"body" => array(
						new \ElasticEmail\Model\BodyPart(array(
							"content_type" => "HTML",
							"charset" => "utf-8",
							"content" => $html
						))
					),
					"from" => $from_email_name.'<'.$from_email_address.'>',
					"reply_to" => $from_email_name.'<'.$replyto_email_address.'>',
					"subject" => $subject,
					
					
					
					"merge" => array(
									'SITE_TITLE'=>$locationData['SITE_TITLE'],
									'SCHOOL_OWNER_NAME'=>$locationData['SCHOOL_OWNER_NAME'],
									'SCHOOL_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_MASTER_INSTRUCTOR'],
									'SCHOOL_URL'=>$locationData['SCHOOL_URL'],
									'SCHOOL_LOCATION_NAME'=>$locationData['SCHOOL_LOCATION_NAME'],
									'SCHOOL_LOCATION_PHONE_NUMBER'=>$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],
									'SCHOOL_LOCATION_EMAIL'=>$locationData['SCHOOL_LOCATION_EMAIL'],
									'SCHOOL_LOCATION_ADDRESS'=>$locationData['SCHOOL_LOCATION_ADDRESS'],
									'SCHOOL_LOCATION_SUITE'=>$locationData['SCHOOL_LOCATION_SUITE'],
									'SCHOOL_LOCATION_CITY'=>$locationData['SCHOOL_LOCATION_CITY'],
									'SCHOOL_LOCATION_STATE'=>$locationData['SCHOOL_LOCATION_STATE'],
									'SCHOOL_LOCATION_ZIP_CODE'=>$locationData['SCHOOL_LOCATION_ZIP_CODE'],
									'SCHOOL_LOCATION_FACEBOOK_URL'=>$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],
									'SCHOOL_LOCATION_INSTAGRAM_URL'=>$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],
									'SCHOOL_LOCATION_YOUTUBE_URL'=>$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],
									'SCHOOL_LOCATION_YELP_URL'=>$locationData['SCHOOL_LOCATION_YELP_URL'],
									'SCHOOL_LOCATION_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
									'MAIN_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
								),
					"attachments" => array(
											array(
												"BinaryContent" => $fileData,
												"Name" => $fileName,
												"ContentType" => $fileType,
											)
										),
				)),
				"options" => new \ElasticEmail\Model\Options([
					"channel_name" => $email_channel_name,
					"track_opens" => true,
					"track_clicks" => true
				])
			));
			 
			try {
				$response = $apiInstance->emailsPost($email);
				
				$result['response'] = 1;
				$result['transaction_id'] = isset($response['transaction_id']) ? $response['transaction_id'] : '';
				$result['email_id'] = isset($response['message_id']) ? $response['message_id'] : '';
				
				
			} catch (Exception $e) {
				//echo 'Exception when calling EE API: ', $e->getMessage(), PHP_EOL;
			}
		}
		
		
			return $result;
			
		}
		
	public function metricsTemplateToElasticEmailApi($elasticEmailDetail,$requestData){
		
		require_once('vendor/elasticemail/autoload.php');
			 
		 $config = ElasticEmail\Configuration::getDefaultConfiguration()
		->setApiKey('X-ElasticEmail-ApiKey', $elasticEmailDetail[0]->api_key);
		
		
		$apiInstance = new ElasticEmail\Api\StatisticsApi(
			// If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
			// This is optional, `GuzzleHttp\Client` will be used as default.
			new GuzzleHttp\Client(),
			$config
		);

		$limit = 1000; // int | Maximum number of returned items.
		$offset = 0; // int | How many items should be returned ahead.
		$response = array();
		
		try {
			$response = $apiInstance->statisticsChannelsGet($limit, $offset);
			
			
			//print('<pre>' . print_r( $response, true) . '</pre>');
		} catch (Exception $e) {
			echo 'Exception when calling StatisticsApi->statisticsChannelsGet: ', $e->getMessage(), PHP_EOL;
		}
		
		return $response;
	}
	
	
	public function sendBulkEmailByTemplateApi($elasticEmailDetail,$requestData){
		
		$result = array();
		$result['response'] = 0;
		
		$channel_id = (isset($requestData['channel_id']) && !empty($requestData['channel_id'])) ? $requestData['channel_id'] : '';
		
		if(!empty($channel_id)){
			
			$channel_detail = $this->query_model->getBySpecific('tbl_bulk_email_channels','id',$channel_id);
			
			if(!empty($channel_detail)){
				
				$channel_detail = $channel_detail[0];
				
				$mail_template = $this->query_model->getBySpecific('tbl_bulk_email_templates','id',$channel_detail->template_id);
				
				if(!empty($mail_template)){
					
					$subject = $this->query_model->replaceSparkpostEmailVaribles($mail_template[0]->subject);
											
					$html = $this->query_model->replaceSparkpostEmailVaribles($mail_template[0]->description);
					
					$email_channel_name = $channel_detail->channel_name;
					
					//$reply_to = $elasticEmailDetail[0]->reply_to_email;
					//$return_path = $elasticEmailDetail[0]->from_email;
					
					$this->db->select(array('title'));
					$site_setting = $this->query_model->getbyTable('tblsite');
					$site_title = $site_setting[0]->title;
					
					
					$from_email_name = $site_title;
					$from_email_address = (isset($channel_detail->from_email_address) && !empty($channel_detail->from_email_address)) ? $channel_detail->from_email_address : $elasticEmailDetail[0]->from_email;
					
					
					$is_multi_record_exit = 0;
					$is_admin_mail = 0;
					
					
					require_once('vendor/elasticemail/autoload.php');
				 
					 $config = ElasticEmail\Configuration::getDefaultConfiguration()
					->setApiKey('X-ElasticEmail-ApiKey', $elasticEmailDetail[0]->api_key);
					
					$apiInstance = new ElasticEmail\Api\EmailsApi(
						new GuzzleHttp\Client(),
						$config
					);
					
					
					$metaVaribles = $this->query_model->getByTable('tblmetavariable');
					$meta_varibles = $metaVaribles[0];
					
					$site_url = !empty($meta_varibles->url) ? rtrim($meta_varibles->url,'/') : '';
					
					$this->db->select(array('fb','email','instagram','youtube','yelp','google_reviews','from_email','replyto_email'));
					$site_setting = $this->query_model->getbyTable("tblsite");
					$school_facebook_url = $site_setting[0]->fb;
					$school_email_address = $site_setting[0]->email;
					
					$is_multi_social_icon = $this->query_model->getBySpecific('tblconfigcalendar','id',9);
					
					
				
				
				$locationData = array();
				$locationData['SITE_TITLE'] = $site_title;
				$locationData['SCHOOL_OWNER_NAME'] = !empty($meta_varibles->meta_school_owner_name) ? $meta_varibles->meta_school_owner_name : ' ';
				$locationData['SCHOOL_URL'] = $site_url;
				$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($site_setting[0]->fb) ? $site_setting[0]->fb : ' ';
				$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($site_setting[0]->instagram) ? $site_setting[0]->instagram : ' ';
				$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($site_setting[0]->youtube) ? $site_setting[0]->youtube : ' ';
				$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($site_setting[0]->yelp) ? $site_setting[0]->yelp : ' ';
				$locationData['SCHOOL_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
				
				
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
				
				$replyto_email_address = $from_email_address;
				
				/*if($is_admin_mail == 1){
					$from_email_address = $site_setting[0]->from_email;
					$replyto_email_address = $site_setting[0]->replyto_email;
				}*/
				
				
				
				$result = array();
				$result['response'] = 0;
				
				$filePath = __DIR__.'/upload/importCsv/';
				if($_SERVER['HTTP_HOST'] == "localhost"){
					$filePath = str_replace('\application\models','',$filePath);
				}else{
					$filePath = str_replace('/application/models','',$filePath);
				}
				

				
				$fileName = $channel_detail->file_name;
				$fileType = mime_content_type($filePath.$fileName);
				$fileData = base64_encode(file_get_contents($filePath.$fileName));
				$fileSize = strlen($fileData);
				
				
					
					 $email = new \ElasticEmail\Model\MergeEmailPayload(array(
						"merge_file" => new \ElasticEmail\Model\MessageAttachment(array("binary_content"=>$fileData,"name" => $fileName,"content_type" => $fileType,"size" => $fileSize)
						),
						"content" => new \ElasticEmail\Model\EmailContent(array(
							"body" => array(
								new \ElasticEmail\Model\BodyPart(array(
									"content_type" => "HTML",
									"charset" => "utf-8",
									"content" => $html
								))
							),
							"from" => $from_email_name.'<'.$from_email_address.'>',
							"reply_to" => $from_email_name.'<'.$replyto_email_address.'>',
							"subject" => $subject,
							"merge" => array(
											//'FIRSTNAME' => $user_first_name,
											//'EMAIL'=>$recipient_email,
											'SITE_TITLE'=>$locationData['SITE_TITLE'],
											'SCHOOL_OWNER_NAME'=>$locationData['SCHOOL_OWNER_NAME'],
											'SCHOOL_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_MASTER_INSTRUCTOR'],
											'SCHOOL_URL'=>$locationData['SCHOOL_URL'],
											'SCHOOL_LOCATION_NAME'=>$locationData['SCHOOL_LOCATION_NAME'],
											'SCHOOL_LOCATION_PHONE_NUMBER'=>$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],
											'SCHOOL_LOCATION_EMAIL'=>$locationData['SCHOOL_LOCATION_EMAIL'],
											'SCHOOL_LOCATION_ADDRESS'=>$locationData['SCHOOL_LOCATION_ADDRESS'],
											'SCHOOL_LOCATION_SUITE'=>$locationData['SCHOOL_LOCATION_SUITE'],
											'SCHOOL_LOCATION_CITY'=>$locationData['SCHOOL_LOCATION_CITY'],
											'SCHOOL_LOCATION_STATE'=>$locationData['SCHOOL_LOCATION_STATE'],
											'SCHOOL_LOCATION_ZIP_CODE'=>$locationData['SCHOOL_LOCATION_ZIP_CODE'],
											'SCHOOL_LOCATION_FACEBOOK_URL'=>$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],
											'SCHOOL_LOCATION_INSTAGRAM_URL'=>$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],
											'SCHOOL_LOCATION_YOUTUBE_URL'=>$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],
											'SCHOOL_LOCATION_YELP_URL'=>$locationData['SCHOOL_LOCATION_YELP_URL'],
											'SCHOOL_LOCATION_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
											'MAIN_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
										),
						)),
						"options" => new \ElasticEmail\Model\Options([
							"channel_name" => $email_channel_name,
							"track_opens" => true,
							"track_clicks" => true
						])
					));
					 
					try {
						$response = $apiInstance->emailsMergefilePost($email);
						
						$result['response'] = 1;
						$result['transaction_id'] = isset($response['transaction_id']) ? $response['transaction_id'] : '';
						$result['email_id'] = isset($response['message_id']) ? $response['message_id'] : '';
						
						$updateChannelData = array();
						$updateChannelData['transaction_id'] = $result['transaction_id'];
						$updateChannelData['message_id'] = $result['email_id'];
						
						$this->query_model->updateData('tbl_bulk_email_channels','id',$channel_id, $updateChannelData);
					} catch (Exception $e) {
						//echo 'Exception when calling EE API: ', $e->getMessage(), PHP_EOL;
					}
					
					
					if(isset($result['response']) && $result['response'] == 1){
						sleep(3);
						$this->getChannelEmailsData($elasticEmailDetail[0]->api_key,$channel_id);
					}
					
					
					
				}
				
				
				
			}
				
		}
		
		return $result;
		
	}

public function resendBulkCampaignMail($elasticEmailDetail,$requestData){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$result = array();
		$result['response'] = 0;
		
		$channel_id = (isset($requestData['channel_id']) && !empty($requestData['channel_id'])) ? $requestData['channel_id'] : '';
		$email_address_ids = (isset($requestData['email_address_ids']) && !empty($requestData['email_address_ids'])) ? $requestData['email_address_ids'] : '';
		
		if(!empty($channel_id) && !empty($email_address_ids)){
			
			
			$channel_detail = $this->query_model->getBySpecific('tbl_bulk_email_channels','id',$channel_id);
			
			if(!empty($channel_detail)){
				
				$channel_detail = $channel_detail[0];
				
				$mail_template = $this->query_model->getBySpecific('tbl_bulk_email_templates','id',$channel_detail->template_id);
				
				if(!empty($mail_template)){
					
					$subject = $this->query_model->replaceSparkpostEmailVaribles($mail_template[0]->subject);
											
					$html = $this->query_model->replaceSparkpostEmailVaribles($mail_template[0]->description);
					
					$email_channel_name = $channel_detail->channel_name;
					
					//$reply_to = $elasticEmailDetail[0]->reply_to_email;
					//$return_path = $elasticEmailDetail[0]->from_email;
					
					$this->db->select(array('title'));
					$site_setting = $this->query_model->getbyTable('tblsite');
					$site_title = $site_setting[0]->title;
					
					$from_email_name = $site_title;
					$from_email_address = (isset($channel_detail->from_email_address) && !empty($channel_detail->from_email_address)) ? $channel_detail->from_email_address : $elasticEmailDetail[0]->from_email;
					
					$is_multi_record_exit = 0;
					$is_admin_mail = 0;
					
					
					require_once('vendor/elasticemail/autoload.php');
				 
					 $config = ElasticEmail\Configuration::getDefaultConfiguration()
					->setApiKey('X-ElasticEmail-ApiKey', $elasticEmailDetail[0]->api_key);
					
					$apiInstance = new ElasticEmail\Api\EmailsApi(
						new GuzzleHttp\Client(),
						$config
					);
					
					
					$metaVaribles = $this->query_model->getByTable('tblmetavariable');
					$meta_varibles = $metaVaribles[0];
					
					$site_url = !empty($meta_varibles->url) ? rtrim($meta_varibles->url,'/') : '';
					
					$this->db->select(array('fb','email','instagram','youtube','yelp','google_reviews','from_email','replyto_email'));
					$site_setting = $this->query_model->getbyTable("tblsite");
					$school_facebook_url = $site_setting[0]->fb;
					$school_email_address = $site_setting[0]->email;
					
					$is_multi_social_icon = $this->query_model->getBySpecific('tblconfigcalendar','id',9);
					
					
				
				
				$locationData = array();
				$locationData['SITE_TITLE'] = $site_title;
				$locationData['SCHOOL_OWNER_NAME'] = !empty($meta_varibles->meta_school_owner_name) ? $meta_varibles->meta_school_owner_name : ' ';
				$locationData['SCHOOL_URL'] = $site_url;
				$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($site_setting[0]->fb) ? $site_setting[0]->fb : ' ';
				$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($site_setting[0]->instagram) ? $site_setting[0]->instagram : ' ';
				$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($site_setting[0]->youtube) ? $site_setting[0]->youtube : ' ';
				$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($site_setting[0]->yelp) ? $site_setting[0]->yelp : ' ';
				$locationData['SCHOOL_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
				
				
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
				
				$replyto_email_address = $from_email_address;
				
				/*if($is_admin_mail == 1){
					$from_email_address = $site_setting[0]->from_email;
					$replyto_email_address = $site_setting[0]->replyto_email;
				}*/
				
			
			
			foreach($email_address_ids as $email_id => $email_address){
				
				$this->db->select(array('email','first_name'));
				$email_address_detail = $this->query_model->getBySpecific('tbl_bulk_email_addresses','id',$email_id);
				
				if(!empty($email_address_detail)){
					
					$recipient_name = $email_address_detail[0]->first_name;
					$recipient_email = $email_address_detail[0]->email;
					
						$result = array();
						$result['response'] = 0;
						
						 $email = new \ElasticEmail\Model\EmailMessageData(array(
						"recipients" => array(
							new \ElasticEmail\Model\EmailRecipient(array("name"=>$recipient_name,"email" => $recipient_email))
						),
						"content" => new \ElasticEmail\Model\EmailContent(array(
							"body" => array(
								new \ElasticEmail\Model\BodyPart(array(
									"content_type" => "HTML",
									"charset" => "utf-8",
									"content" => $html
								))
							),
							"from" => $from_email_name.'<'.$from_email_address.'>',
							"reply_to" => $from_email_name.'<'.$replyto_email_address.'>',
							"subject" => $subject,
							"merge" => array(
											'FIRSTNAME' => $recipient_name,
											'EMAIL'=>$recipient_email,
											'SITE_TITLE'=>$locationData['SITE_TITLE'],
											'SCHOOL_OWNER_NAME'=>$locationData['SCHOOL_OWNER_NAME'],
											'SCHOOL_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_MASTER_INSTRUCTOR'],
											'SCHOOL_URL'=>$locationData['SCHOOL_URL'],
											'SCHOOL_LOCATION_NAME'=>$locationData['SCHOOL_LOCATION_NAME'],
											'SCHOOL_LOCATION_PHONE_NUMBER'=>$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],
											'SCHOOL_LOCATION_EMAIL'=>$locationData['SCHOOL_LOCATION_EMAIL'],
											'SCHOOL_LOCATION_ADDRESS'=>$locationData['SCHOOL_LOCATION_ADDRESS'],
											'SCHOOL_LOCATION_SUITE'=>$locationData['SCHOOL_LOCATION_SUITE'],
											'SCHOOL_LOCATION_CITY'=>$locationData['SCHOOL_LOCATION_CITY'],
											'SCHOOL_LOCATION_STATE'=>$locationData['SCHOOL_LOCATION_STATE'],
											'SCHOOL_LOCATION_ZIP_CODE'=>$locationData['SCHOOL_LOCATION_ZIP_CODE'],
											'SCHOOL_LOCATION_FACEBOOK_URL'=>$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],
											'SCHOOL_LOCATION_INSTAGRAM_URL'=>$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],
											'SCHOOL_LOCATION_YOUTUBE_URL'=>$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],
											'SCHOOL_LOCATION_YELP_URL'=>$locationData['SCHOOL_LOCATION_YELP_URL'],
											'SCHOOL_LOCATION_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
											'MAIN_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
										),
						)),
						"options" => new \ElasticEmail\Model\Options([
							"channel_name" => $email_channel_name,
							"track_opens" => true,
							"track_clicks" => true
						])
					));
					 
					try {
						$response = $apiInstance->emailsPost($email);
						
						$result['response'] = 1;
						$result['transaction_id'] = isset($response['transaction_id']) ? $response['transaction_id'] : '';
						$result['email_id'] = isset($response['message_id']) ? $response['message_id'] : '';
						
						if(!empty($result['email_id'])){
							$updateEmailAddressData = array();
							$updateEmailAddressData['transaction_id'] = $result['transaction_id'];
							$updateEmailAddressData['msg_id'] = $result['email_id'];
							$updateEmailAddressData['status'] = 'Sent';
							$updateEmailAddressData['status_name'] = 'Sent';
							$updateEmailAddressData['date_sent'] = date('Y-m-d h:i:s');
							
							$this->query_model->updateData('tbl_bulk_email_addresses','id',$email_id, $updateEmailAddressData);
						}
						
						
					} catch (Exception $e) {
						//echo 'Exception when calling EE API: ', $e->getMessage(), PHP_EOL;
					}
				}
				
					
			}
			
				
			
					
					
				}
				
				
				
			}
				
		}
		
		return $result;
		
	}

public function getChannelEmailsData($api_key, $channel_id = ""){
	
	if(!empty($api_key) && !empty($channel_id)){
		
		$this->db->select(array('id','channel_name'));
		$channel_detail = $this->query_model->getBySpecific('tbl_bulk_email_channels','id',$channel_id);
		
		if(!empty($channel_detail)){
			
			$channel_detail = $channel_detail[0];
			
			require_once('vendor/elasticemail/autoload.php');
			 
			 $config = ElasticEmail\Configuration::getDefaultConfiguration()
						->setApiKey('X-ElasticEmail-ApiKey', $api_key);
			
			$apiInstance = new ElasticEmail\Api\EventsApi(
				// If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
				// This is optional, `GuzzleHttp\Client` will be used as default.
				new GuzzleHttp\Client(),
				$config
			);
			
			//echo $channel_detail->channel_name;		
			try {
				
				
				$response = $apiInstance->eventsChannelsByNameGet($channel_detail->channel_name,array('Submission', 'FailedAttempt', 'Bounce', 'Sent', 'Open', 'Click', 'Unsubscribe', 'Complaint'));
				
				krsort($response);
				//echo '<pre>$response'; print_r($response);die;
				if(!empty($response)){
					foreach($response as $record){
						$email = $record['to'];
						
						$updateData = array();
						$updateData['transaction_id'] = $record['transaction_id'];
						$updateData['msg_id'] = $record['msg_id'];
						$updateData['msg_id'] = $record['msg_id'];
						$updateData['event_type'] = $record['event_type'];
						
						$this->db->where('email',$email);
						$this->db->where('channel_id',$channel_detail->id);
						$this->db->update('tbl_bulk_email_addresses',$updateData);
						
					}
					
					$updateChannelData = array();
					$updateChannelData['updated_email_msg_id'] = 1;
					$this->query_model->updateData('tbl_bulk_email_channels','id',$channel_detail->id, $updateChannelData);
											
				}
				
				
			} catch (Exception $e) {
				//echo 'Exception when calling StatisticsApi->statisticsGet: ', $e->getMessage(), PHP_EOL;
			}
			
			//die('asdfsdfdas');
		}
		
	}
}



public function getElasticMailMetricsByChannelName($elasticEmailDetail,$requestData){
		
		$result = array();
		$result['response'] = 0;
		
		$channel_name = (isset($requestData['channel_name']) && !empty($requestData['channel_name'])) ? $requestData['channel_name'] : '';
		$channel_id = (isset($requestData['channel_id']) && !empty($requestData['channel_id'])) ? $requestData['channel_id'] : '';
		
		if(!empty($channel_name) && !empty($channel_id)){
			
			require_once('vendor/elasticemail/autoload.php');
			 
			 $config = ElasticEmail\Configuration::getDefaultConfiguration()
			->setApiKey('X-ElasticEmail-ApiKey', $elasticEmailDetail[0]->api_key);
			
			
			$apiInstance = new ElasticEmail\Api\StatisticsApi(
				// If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
				// This is optional, `GuzzleHttp\Client` will be used as default.
				new GuzzleHttp\Client(),
				$config
			);
			
			try {
				$response = $apiInstance->statisticsChannelsByNameGet($channel_name);
				
				if(!empty($response)){
					
					$updateChannelData = array();
					$updateChannelData['recipients'] = $response['recipients'];
					$updateChannelData['email_total'] = $response['email_total'];
					$updateChannelData['delivered'] = $response['delivered'];
					$updateChannelData['bounced'] = $response['bounced'];
					$updateChannelData['in_progress'] = $response['in_progress'];
					$updateChannelData['opened'] = $response['opened'];
					$updateChannelData['clicked'] = $response['clicked'];
					$updateChannelData['unsubscribed'] = $response['unsubscribed'];
					$updateChannelData['complaints'] = $response['complaints'];
					$updateChannelData['inbound'] = $response['inbound'];
					$updateChannelData['manual_cancel'] = $response['manual_cancel'];
					$updateChannelData['not_delivered'] = $response['not_delivered'];
					
					$this->query_model->updateData('tbl_bulk_email_channels','id',$channel_id, $updateChannelData);
					
				}
			} catch (Exception $e) {
				//echo 'Exception when calling StatisticsApi->statisticsGet: ', $e->getMessage(), PHP_EOL;
			}

			//die('passssss');
		}
		
		return $result;
	}
	
	
public function getElasticSentMailStatus($elasticEmailDetail,$requestData){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$result = array();
	$result['response'] = 0;
	
	$channel_name = (isset($requestData['channel_name']) && !empty($requestData['channel_name'])) ? $requestData['channel_name'] : '';
	$channel_id = (isset($requestData['channel_id']) && !empty($requestData['channel_id'])) ? $requestData['channel_id'] : '';
	
	if(!empty($channel_name) && !empty($channel_id)){
		
		$this->db->select(array('id','email','msg_id','status'));
		$this->db->where("DATE_FORMAT(last_updated_date,'%Y-%m-%d') != ", date('Y-m-d'));
		$email_addresses = $this->query_model->getBySpecific('tbl_bulk_email_addresses','channel_id',$channel_id);
		//echo '<pre>email_addresses'; print_r($email_addresses); die;
		if(!empty($email_addresses)){
			require_once('vendor/elasticemail/autoload.php');
		 
			$config = ElasticEmail\Configuration::getDefaultConfiguration()
						->setApiKey('X-ElasticEmail-ApiKey', $elasticEmailDetail[0]->api_key);
			
			$apiInstance = new ElasticEmail\Api\EmailsApi(
				// If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
				// This is optional, `GuzzleHttp\Client` will be used as default.
				new GuzzleHttp\Client(),
				$config
			);
			
			foreach($email_addresses as $email_address){
				
				try {
					$response = $apiInstance->emailsByMsgidViewGet($email_address->msg_id);
					
					if(isset($response['status']) && !empty($response['status'])){
						
						$status_response = $response['status'];
						
						$updateEmailData = array();
						$updateEmailData['status'] = (isset($status_response['status']) && !empty($status_response['status'])) ? $status_response['status'] : '';
						$updateEmailData['status_name'] = (isset($status_response['status_name']) && !empty($status_response['status_name'])) ? $status_response['status_name'] : '';
						$updateEmailData['date_sent'] = (isset($status_response['date_sent']) && !empty($status_response['date_sent'])) ? $status_response['date_sent']->format('Y-m-d H:i:s') : NULL;
						$updateEmailData['date_opened'] = (isset($status_response['date_opened']) && !empty($status_response['date_opened'])) ? $status_response['date_opened']->format('Y-m-d H:i:s') : NULL;
						$updateEmailData['date_clicked'] = (isset($status_response['date_clicked']) && !empty($status_response['date_clicked'])) ? $status_response['date_clicked']->format('Y-m-d H:i:s') : NULL;
						$updateEmailData['error_message'] = (isset($status_response['error_message']) && !empty($status_response['error_message'])) ? $status_response['error_message'] : '';
						$updateEmailData['last_updated_date'] = date('Y-m-d');
						
						
						$this->query_model->updateData('tbl_bulk_email_addresses','id',$email_address->id, $updateEmailData);
						
					}
				} catch (Exception $e) {
					//echo 'Exception when calling StatisticsApi->statisticsGet: ', $e->getMessage(), PHP_EOL;
				}
				
			}
		}
	}
	
}


public function getMultiElasticFromEmailAddresses(){
	
	$result = array();
	$result['multi_elastic_mail'] = 0;
	$result['from_email_addresses'] = array();
	
	$this->db->where('id',1);
	$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
	
	if($multiLocation[0]->field_value == 1){
		$this->db->select(array('type','multi_elastic_email_check'));
		$elastic_mail_api = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
		
		if($elastic_mail_api[0]->type == 1 && $elastic_mail_api[0]->multi_elastic_email_check == 1){
			$result['multi_elastic_mail'] = 1;
			
			$this->db->select('elastic_from_email');
			$this->db->group_by('elastic_from_email');
			$contacts = $this->query_model->getBySpecific('tblcontact','published',1);
			
			if(!empty($contacts)){
				foreach($contacts as $contact){
					if(!empty($contact->elastic_from_email)){
						$result['from_email_addresses'][] = $contact->elastic_from_email;
					}
				}
			}
			
		}
	}
	
	return $result;
}

/*public function getElasticMailMetricsRecords(){
	
	$requestData = array('search'=>'all channels', 'search_type'=>'date_wise','start_date'=>'2022-03-14T12:00:00+01:00','end_date'=>'2022-03-17T12:00:00+01:00');
	$metrics_result = $this->elastic_mail_model->requestSparkPostApi('campaign_metrics_records',$requestData);
	
}	


public function campaignMetricsRecords($elasticEmailDetail,$requestData){
	
		
		require_once('vendor/elasticemail/autoload.php');
			 
		 $config = ElasticEmail\Configuration::getDefaultConfiguration()
		->setApiKey('X-ElasticEmail-ApiKey', $elasticEmailDetail[0]->api_key);
		
		
		$apiInstance = new ElasticEmail\Api\StatisticsApi(
			// If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
			// This is optional, `GuzzleHttp\Client` will be used as default.
			new GuzzleHttp\Client(),
			$config
		);
		
		$from = "2022-03-14T12:00:00+01:00"; // \DateTime | Starting date for search in YYYY-MM-DDThh:mm:ss format.
$to = "2024-03-17T12:00:00+01:00"; // \DateTime | Ending date for search in YYYY-MM-DDThh:mm:ss format.

try {
    $response = $apiInstance->statisticsChannelsByNameGet('channel-1.1');
    print('<pre>date wise search==>' . print_r( $response, true) . '</pre>');
} catch (Exception $e) {
    echo 'Exception when calling StatisticsApi->statisticsGet: ', $e->getMessage(), PHP_EOL;
}

		$limit = 10000; // int | Maximum number of returned items.
		$offset = 0; // int | How many items should be returned ahead.
		$response = array();
		
		try {
			$response = $apiInstance->statisticsChannelsGet($limit, $offset);
			
			
			print('<pre>all channels==>' . print_r( $response, true) . '</pre>'); die;
		} catch (Exception $e) {
			echo 'Exception when calling StatisticsApi->statisticsChannelsGet: ', $e->getMessage(), PHP_EOL; die;
		}
		
		return $response;
	}*/
	
	
public function sendProductOrderEmailApi($elasticEmailDetail,$requestData){
			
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
			
			$order_id = (isset($requestData['order_id']) && !empty($requestData['order_id'])) ? $requestData['order_id'] : '';
			$order_unique_id = (isset($requestData['order_unique_id']) && !empty($requestData['order_unique_id'])) ? $requestData['order_unique_id'] : '';
			$template_type = (isset($requestData['template_type']) && !empty($requestData['template_type'])) ? $requestData['template_type'] : '';
			
				$this->db->where('is_delete',0);
				$order = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
				$order = $order[0];
				
				$this->db->where('published',1);
				$this->db->where('type','email');
				$sparkpost_mail_template = $this->query_model->getBySpecific('tbl_product_order_templates','template_type',$template_type);
				
				
			
				//$mail_subject = $this->custom_functions_model->replaceOrderInfoKeywords($sparkpost_mail_template[0]->subject);
				$mail_subject = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->subject);
										
				$mail_template = $this->query_model->replaceSparkpostEmailVaribles($sparkpost_mail_template[0]->description);
				
				$recipient_name = $order->name;
				$recipient_email = $order->email;
				$email_channel_name = 'product_orders';
				$reply_to = $elasticEmailDetail[0]->reply_to_email;
				
				$user_first_name = explode(' ',$recipient_name);
				$user_first_name = (isset($user_first_name[0]) && !empty($user_first_name[0])) ? ucfirst($user_first_name[0]) : '';
			
			//$subject = (isset($requestData['subject']) && !empty($requestData['subject'])) ? $requestData['subject'] : '';
			//$html = (isset($requestData['mail_template']) && !empty($requestData['mail_template'])) ? $requestData['mail_template'] : '';
			
			
			
			$this->db->select(array('title'));
			$site_setting = $this->query_model->getbyTable('tblsite');
			$site_title = $site_setting[0]->title;
			
			$metaVaribles = $this->query_model->getByTable('tblmetavariable');
			$meta_varibles = $metaVaribles[0];
			
			$site_url = !empty($meta_varibles->url) ? rtrim($meta_varibles->url,'/') : '';
			
			// Note: sandbox is true then mail from address is : info@sparkpostbox.com    // template id : 6962077433458241801 or 6961497415304991863  sandbox true ke case me to mail send ho rhi h 
			// sandbos is false then mail from address is : info@dojoonlinemarketing.com  //template id :  6961495113202512439
			// if we are sending mail by template id then only sandbox true is working. and mail from address will be info@sparkpostbox.com
			//info@spbounce.dojoonlinemarketing.com
			
			
			
			$this->db->select(array('fb','email','instagram','youtube','yelp','google_reviews','from_email','replyto_email'));
			$site_setting = $this->query_model->getbyTable("tblsite");
			//echo '<pre>site_setting'; print_r($site_setting); die;
			$school_facebook_url = $site_setting[0]->fb;
			$school_email_address = $site_setting[0]->email;
			
			$is_multi_social_icon = $this->query_model->getBySpecific('tblconfigcalendar','id',9);
			
			
		$return_path = $elasticEmailDetail[0]->from_email;
		
		
		
		$locationData = array();
		$locationData['SITE_TITLE'] = $site_title;
		$locationData['SCHOOL_OWNER_NAME'] = !empty($meta_varibles->meta_school_owner_name) ? $meta_varibles->meta_school_owner_name : ' ';
		$locationData['SCHOOL_URL'] = $site_url;
		$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($site_setting[0]->fb) ? $site_setting[0]->fb : ' ';
		$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($site_setting[0]->instagram) ? $site_setting[0]->instagram : ' ';
		$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($site_setting[0]->youtube) ? $site_setting[0]->youtube : ' ';
		$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($site_setting[0]->yelp) ? $site_setting[0]->yelp : ' ';
		$locationData['SCHOOL_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
		
		$this->db->select('id');
		$mainLocationDetail = $this->query_model->getBySpecific('tblcontact','main_location',1);
		
		$selected_location_id = !empty($mainLocationDetail) ? $mainLocationDetail[0]->id : 0;
		$multi_elastic_result = $this->query_model->elasticEmailSingleOrMultiLocation($selected_location_id);
		$from_email_name = $site_title;
		$from_email_address = $elasticEmailDetail[0]->from_email;
		$replyto_email_address = $elasticEmailDetail[0]->reply_to_email;
		//echo 'selected_location_id=>'.$selected_location_id;
		//echo '<pre>multi_elastic_result'; print_r($multi_elastic_result); die;
		
		$is_multi_record_exit = 0;
		
		if($multi_elastic_result['is_multi_elastic_email'] == 1 && !empty($multi_elastic_result['location_id'])){
			if(isset($multi_elastic_result['from_email']) && !empty($multi_elastic_result['from_email'])){
				
				$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','instagram','youtube','yelp','google_reviews','main_instructor','nylas_calendar_school_owner_name'));
				$location_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_elastic_result['location_id']);
				
				//$from_email_name = !empty($location_detail) ? $location_detail[0]->name : $from_email_name;
				$from_email_address = $multi_elastic_result['from_email'];
				$replyto_email_address = isset($multi_elastic_result['reply_to_email']) ? $multi_elastic_result['reply_to_email'] : '';
				if(!empty($location_detail)){
					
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
					$locationData['SCHOOL_OWNER_NAME'] = !empty($location_detail[0]->nylas_calendar_school_owner_name) ? $location_detail[0]->nylas_calendar_school_owner_name : $meta_varibles->meta_school_owner_name;
					
					if($is_multi_social_icon[0]->field_value == 1){
						
						//$locationData['SCHOOL_LOCATION_GOOGLE_REVIEWS_URL'] = $location_detail[0]->google_reviews;
						$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($location_detail[0]->fb) ? $location_detail[0]->fb : ' ';
						$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($location_detail[0]->instagram) ? $location_detail[0]->instagram : ' ';
						$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($location_detail[0]->youtube) ? $location_detail[0]->youtube : ' ';
						$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($location_detail[0]->yelp) ? $location_detail[0]->yelp : ' ';
						
					}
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
		
		$order_date = date('m-d-Y H:i A', strtotime($order->created));
		$total_amount = $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount);
		
		$order_info_html = $this->custom_functions_model->getOrderInfoHtmlByOrderID($order);
		//echo $order_info_html; die;
		$country_name = $this->custom_functions_model->getCountryCodeToCountryName($order->country);
		$order_pdf_link = $this->custom_functions_model->getOrderInvoicePdfUrl($order->invoice_pdf_name);
		
		$result = array();
		$result['response'] = 0;
		
			
			 $email = new \ElasticEmail\Model\EmailMessageData(array(
				"recipients" => array(
					new \ElasticEmail\Model\EmailRecipient(array("name"=>$recipient_name,"email" => $recipient_email))
				),
				"content" => new \ElasticEmail\Model\EmailContent(array(
					"body" => array(
						new \ElasticEmail\Model\BodyPart(array(
							"content_type" => "HTML",
							"charset" => "utf-8",
							"content" => $mail_template
						))
					),
					"from" => $from_email_name.'<'.$from_email_address.'>',
					"reply_to" => $from_email_name.'<'.$replyto_email_address.'>',
					"subject" => $mail_subject,
					"merge" => array(
									
									'SITE_TITLE'=>$locationData['SITE_TITLE'],
									'SCHOOL_OWNER_NAME'=>$locationData['SCHOOL_OWNER_NAME'],
									'SCHOOL_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_MASTER_INSTRUCTOR'],
									'SCHOOL_URL'=>$locationData['SCHOOL_URL'],
									'SCHOOL_LOCATION_NAME'=>$locationData['SCHOOL_LOCATION_NAME'],
									'SCHOOL_LOCATION_PHONE_NUMBER'=>$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],
									'SCHOOL_LOCATION_EMAIL'=>$locationData['SCHOOL_LOCATION_EMAIL'],
									'SCHOOL_LOCATION_ADDRESS'=>$locationData['SCHOOL_LOCATION_ADDRESS'],
									'SCHOOL_LOCATION_SUITE'=>$locationData['SCHOOL_LOCATION_SUITE'],
									'SCHOOL_LOCATION_CITY'=>$locationData['SCHOOL_LOCATION_CITY'],
									'SCHOOL_LOCATION_STATE'=>$locationData['SCHOOL_LOCATION_STATE'],
									'SCHOOL_LOCATION_ZIP_CODE'=>$locationData['SCHOOL_LOCATION_ZIP_CODE'],
									'SCHOOL_LOCATION_FACEBOOK_URL'=>$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],
									'SCHOOL_LOCATION_INSTAGRAM_URL'=>$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],
									'SCHOOL_LOCATION_YOUTUBE_URL'=>$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],
									'SCHOOL_LOCATION_YELP_URL'=>$locationData['SCHOOL_LOCATION_YELP_URL'],
									'SCHOOL_LOCATION_MASTER_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
									'MAIN_INSTRUCTOR'=>$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],
									'FIRSTNAME' => $user_first_name,
									'FULL_NAME' => $recipient_name,
									'EMAIL'=>$recipient_email,
									'PHONE'=>$order->phone,
									'ADDRESS'=>$order->address,
									'CITY'=>$order->city,
									'STATE'=>$order->state,
									'ZIP_CODE'=>$order->zip,
									'COUNTRY'=>$country_name,
									'ORDER_NUMBER'=>$order->order_unique_id,
									'ORDER_DATE'=>$order_date,
									'ORDER_TOTAL'=>$total_amount,
									'ORDER_STATUS'=>ucfirst($order->status),
									'ORDER_PAYMENT_STATUS'=>ucfirst($order->trans_status),
									'ORDER_INFO'=>$order_info_html,
									'ORDER_PDF_LINK'=>$order_pdf_link,
								),
				)),
				"options" => new \ElasticEmail\Model\Options([
					"channel_name" => $email_channel_name,
					"track_opens" => true,
					"track_clicks" => true
				])
			));
			 
			try {
				$response = $apiInstance->emailsPost($email);
				
				$result['response'] = 1;
				$result['transaction_id'] = isset($response['transaction_id']) ? $response['transaction_id'] : '';
				$result['email_id'] = isset($response['message_id']) ? $response['message_id'] : '';
				
				
			} catch (Exception $e) {
				//echo 'Exception when calling EE API: ', $e->getMessage(), PHP_EOL;
			}
		
		
		if(isset($result['response']) && $result['response'] == 1){
										
			if(isset($result['email_id']) && !empty($result['email_id'])){
				$insertData = array();
				$insertData['order_id'] = $order->id;
				$insertData['sent_id'] = $result['email_id'];
				$insertData['transaction_id'] = isset($result['transaction_id']) ? $result['transaction_id'] : '';
				$insertData['type'] = 'email';
				$insertData['user_type'] = 'user';
				$insertData['order_status'] = $order->status;
				$insertData['template_type'] = $template_type;
				$insertData['created'] = date('Y-m-d H:i:s');
				
				$this->query_model->insertData('tbl_product_order_emails', $insertData);
			}
		}
		//echo '<pre>result'; print_r($result); die;
			return $result;
			
		}	

}