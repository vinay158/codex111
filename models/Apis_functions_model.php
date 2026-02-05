<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Apis_functions_model extends CI_Model{
	
	public function apis_google_captcha(){
		
		$response = array();
		$response['title'] = "Google reCaptcha Api";
		
		$this->db->select(array('type'));
		$api_record = $this->query_model->getbySpecific('tbl_google_captcha', 'id', 1);
		
		$response['result'] = (!empty($api_record) && $api_record[0]->type == 1) ? 1 : 0;
		
		return $response;
	}

		
	public function apis_analytics(){
		
		$response = array();
		$response['title'] = "Google Analytics Report Api";
		$response['result'] = 0;
		
		$this->db->select(array('analytics_report_type'));
		$api_record =  $this->query_model->getbySpecific('tblgoogleanaytics', 'id', 1);
		
		if(!empty($api_record) && $api_record[0]->analytics_report_type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}

		
	public function apis_rank_trackr(){
		
		$response = array();
		$response['title'] = "Rank Trackr Api";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tbl_rank_trackr', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record);die;
		
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	public function apis_reviews(){  ///multiple location
		
		$response = array();
		$response['title'] = "Rank Trackr Api";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_social_reviews_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_review_api', 'id', 1);
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Rank Trackr Api For Each Location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_social_reviews_check == 1){
				
				$fields = array('embed_code','front_embed_code');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				$response['multi_location']['result'] = 1;
				
			}
		}
		
		return $response;
	}
	
	
	public function apis_mailchimp(){
		
		$response = array();
		$response['title'] = "Mailchimp Api";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tblmailchimp', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record);die;
		
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	public function apis_active_campaign(){
		
		$response = array();
		$response['title'] = "Active Campaign Api";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tbl_active_campaign', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record);die;
		
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	public function apis_sparkpost_mail(){
		
		$response = array();
		$response['title'] = "SparkPost Autoresponder API";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record);die;
		
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	public function apis_elastic_mail(){
		
		$response = array();
		$response['title'] = "Elastic Email Autoresponder API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_elastic_email_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Elastic Email for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_elastic_email_check == 1){
				
				
				$fields = array('elastic_from_email','elastic_reply_to_email');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	
	public function apis_bulk_emails(){
		
		$response = array();
		$response['title'] = "Bulk Emails";
		$response['result'] = 0;
		
		$this->db->select(array('send_bulk_mails'));
		$api_record =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		
		if(!empty($api_record) && $api_record[0]->send_bulk_mails == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	
	public function apis_rainmaker(){
		
		$response = array();
		$response['title'] = "Rainmaker API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_rainmaker_check'));
		$api_record =  $this->query_model->getbySpecific('tblrainmaker', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Rainmaker API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_rainmaker_check == 1){
				
				$fields = array('s_id','api_key');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	public function apis_mindbody(){
		
		$response = array();
		$response['title'] = "Mindbody API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_mindbody_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_mindbody', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Mindbody API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_mindbody_check == 1){
				
				$fields = array('mindbody_api_key','mindbody_site_id');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	
	public function apis_kicksite(){
		
		$response = array();
		$response['title'] = "Kicksite API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_kicksite_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_kicksite', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Kicksite API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_kicksite_check == 1){
				
				$fields = array('ks_url','ks_client_id','ks_client_secret');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	public function apis_velocify(){
		
		$response = array();
		$response['title'] = "Velocify API";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tbl_velocify', 'id', 1);
		
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	public function apis_perfectmind(){
		
		$response = array();
		$response['title'] = "Perfectmind API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_perfectmind_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_perfectmind_api', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Perfectmind API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_perfectmind_check == 1){
				
				$fields = array('perfectmind_access_key','perfectmind_client_number');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	public function apis_mystudio(){
		
		$response = array();
		$response['title'] = "MyStudio API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_mystudio_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_mystudio', 'id', 1);
		
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "MyStudio API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_mystudio_check == 1){
				
				$fields = array('ms_url');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	public function apis_mat(){
		
		$response = array();
		$response['title'] = "MAT API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_mat_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_mat_api', 'id', 1);
		
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "MAT API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_mat_check == 1){
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	
	public function apis_authorize_net_payment(){
		
		$response = array();
		$response['title'] = "Authorize.net Payment API";
		$response['result'] = 0;
		
		$this->db->select(array('authorize_net_payment'));
		$api_record =  $this->query_model->getbySpecific('tbl_payments', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); 
		if(!empty($api_record) && $api_record[0]->authorize_net_payment == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	public function apis_braintree_payment(){
		
		$response = array();
		$response['title'] = "Braintree Payment API";
		$response['result'] = 0;
		
		$this->db->select(array('braintree_payment'));
		$api_record =  $this->query_model->getbySpecific('tbl_payments', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->braintree_payment == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	public function apis_stripe_payment_gateway(){
		
		$response = array();
		$response['title'] = "Stripe Payment API";
		$response['result'] = 0;
		
		$this->db->select(array('stripe_payment','multi_stripe_check','stripe_sca_payment'));
		$api_record =  $this->query_model->getbySpecific('tbl_payments', 'id', 1);
		
		if(!empty($api_record) && $api_record[0]->stripe_payment == 1){
			
			$response['result'] = 1;
			if($api_record[0]->stripe_sca_payment == 1){
				$response['title'] = "Stripe (SCA) Payment API";
				$response['multi_location']['title'] = "Stripe (SCA) Payment API for each location";
			}else{
				$response['multi_location']['title'] = "Stripe Payment API for each location";
			}
			
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_stripe_check == 1){
				
				$fields = array('stripe_secret_key','stripe_publishable_key');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	public function apis_stripe_ideal_payment_gateway(){
		
		$response = array();
		$response['title'] = "Stripe With iDEAL Payment API";
		$response['result'] = 0;
		
		$this->db->select(array('stripe_ideal_payment'));
		$api_record =  $this->query_model->getbySpecific('tbl_payments', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->stripe_ideal_payment == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	
	public function apis_paypal_payment(){
		
		$response = array();
		$response['title'] = "Paypal Payment API";
		$response['result'] = 0;
		
		$this->db->select(array('paypal_payment'));
		$api_record =  $this->query_model->getbySpecific('tbl_payments', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->paypal_payment == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	
	
	public function apis_gocardless_payment(){
		
		$response = array();
		$response['title'] = "Gocardless Payment API";
		$response['result'] = 0;
		
		$this->db->select(array('gocardless_payment'));
		$api_record =  $this->query_model->getbySpecific('tbl_payments', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->gocardless_payment == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	
	
	public function apis_chargify(){
		
		$response = array();
		$response['title'] = "Chargify API";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tbl_chargify', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	
	public function apis_fb_messenger(){
		
		$response = array();
		$response['title'] = "Facebook Messenger API";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tbl_fb_messenger', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	public function apis_email_marketing(){
		
		$response = array();
		$response['title'] = "Email Marketing API";
		$response['result'] = 0;
		
		$this->db->select(array('email_marketing'));
		$api_record =  $this->query_model->getbySpecific('tblsite', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->email_marketing == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	
	
	public function apis_twilio_chat(){
		
		$response = array();
		$response['title'] = "Twilio Chat API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_twilio_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_twilio_chat_api', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Twilio Chat API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_twilio_check == 1){
				
				
				$fields = array('twilio_country_phone_code','twilio_admin_phone_number');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	
	public function apis_spamcheck(){
		
		$response = array();
		$response['title'] = "Spam Check API";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tbl_spam_api', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	
	
	public function apis_appointment_calendar(){
		
		$response = array();
		$response['title'] = "Nylas Calendar API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_calendar_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Nylas Calendar API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_calendar_check == 1){
				
				$fields = array('nylas_calendar_account_name','nylas_calendar_account_email');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	
	public function apis_dojo_appointment_calendar(){
		
		$response = array();
		$response['title'] = "Dojo Calendar API";
		$response['result'] = 0;
		
		$this->db->select(array('type','multi_calendar_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			$response['multi_location']['title'] = "Dojo Calendar API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_calendar_check == 1){
				
				$fields = array('nylas_calendar_account_name','nylas_calendar_account_email');
				$api_multilocation_response = $this->checkApiMultilocationValues($fields);
				$response['multi_location']['api_multilocation_response'] = $api_multilocation_response;
				
				$response['multi_location']['result'] = 1;
			}
		}
		
		return $response;
	}
	
	
	public function apis_fb_conversion(){
		
		$response = array();
		$response['title'] = "Facebook Conversion API";
		$response['result'] = 0;
		
		//$this->db->select(array('type','multi_fb_conversion_check'));
		$api_record =  $this->query_model->getbySpecific('tbl_fb_conversion', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			
			$response['result'] = 1;
			
			/*$response['multi_location']['title'] = "Facebook Conversion API for each location";
			$response['multi_location']['result'] = 0;
			if($api_record[0]->multi_fb_conversion_check == 1){
				$response['multi_location']['result'] = 1;
			}*/
		}
		
		return $response;
	}
	
	
	
	public function apis_dojo_ai(){
		
		$response = array();
		$response['title'] = "Dojo A.I.";
		$response['result'] = 0;
		
		$this->db->select(array('type'));
		$api_record =  $this->query_model->getbySpecific('tbl_dojo_ai_api', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
	
	
	public function apis_lead_transfer(){
		
		$response = array();
		$response['title'] = "Leads Transfer Manager";
		$response['result'] = 0;
		
		$this->db->select(array('type_lead_transfer'));
		$api_record =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
		//echo '<pre>api_record'; print_r($api_record); die;
		if(!empty($api_record) && $api_record[0]->type_lead_transfer == 1){
			$response['result'] = 1;
		}
		
		return $response;
	}
	
public function checkApiMultilocationValues($fields = array()){
	
	$result = array();
	$result['api_multilocation_empty_value'] = 0;
	if(!empty($fields)){
		$this->db->where('id',1);
		$multi_location =  $this->query_model->getbyTable('tblconfigcalendar');
		
		if($multi_location[0]->field_value == 1){
			
			$this->db->order_by('pos', 'asc');
			$this->db->where("published", 1);
			$this->db->where("location_type", 'regular_link');
			if(!empty($fields)){
				$filterd_fields = $fields;
				$filterd_fields[] = 'id';
				$filterd_fields[] = 'name';
				$this->db->select($filterd_fields);
			}
			$allLocations = $this->query_model->getbyTable("tblcontact");
			
			if(!empty($allLocations)){
				foreach($allLocations as $location){
					
					foreach($location as $key => $val){
						if(empty($val) && $key != "id" && $key != "name"){
							$result['api_multilocation_empty_value'] = 1;
							$result['empty_value_locations'][$location->id] = $location->name;
						}
					}
				}
			}
		}
		
	}
	
	return $result;
}
	
}