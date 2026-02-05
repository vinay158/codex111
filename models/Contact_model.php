<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Contact_model extends CI_Model{
	
	var $table = 'tblcontact';
	
	
	function getAll(){
		return $this->query_model->getbyTable($this->table);
	}
	
	function addContact(){
		//echo '<pre>POST'; print_r($_POST); die;
		
			
		$name = $_POST['name'];
		
		if(preg_match('/\s/',$name)){
			$replce_slug = preg_replace("/[^A-Za-z0-9\ ]/", "", $_POST['name']);
			$slug = str_replace(' ', '-',strtolower($replce_slug));
			$slug = str_replace('--', '-',strtolower($slug));
		}else{
			$slug = strtolower($_POST['name']);
		}	
		
		$address = $_POST['address'];
		$suite=$_POST['suite'];	
		//echo $suite_new;exit;
		$city = $_POST['city'];
		$state = $_POST['state'];
		$zip = $_POST['zip'];
		$phone = $_POST['phone'];
		$seo_text = $_POST['seo_text'];
		//$fax = $_POST['fax'];
		
		// Vinay
		if(!isset($_POST['email'])){
			$mainContact = $this->query_model->getbyId('tblsite',1);
			$_POST['email'] = $mainContact[0]->email;
		}
		
		
		$email = $_POST['email'];
		$pub = $_POST['published'];
		$content = $_POST['content'];
		
		$metaVaribles = $this->query_model->getbyTable("tblmetavariable");
		$meta_title = !empty($_POST['meta_title']) ? $_POST['meta_title'] : 'Contact '.$metaVaribles[0]->meta_school_name.' | '.$_POST['city'].', '.$_POST['state'].' | '.$name;
		
		//$meta_title = $_POST['meta_title'];
		$meta_desc = $_POST['meta_desc'];
		//$featured = $_POST['featured'];
		$map_zoom_level = $_POST['map_zoom_level'];
		
		$type = isset($_POST['type'])?$_POST['type']:'';
		$s_id = isset($_POST['s_id'])?$_POST['s_id']:'';
		$api_key = isset($_POST['api_key'])?$_POST['api_key']:'';
		
		$perfectmind_access_key = isset($_POST['perfectmind_access_key'])?$_POST['perfectmind_access_key']:'';
		$perfectmind_client_number = isset($_POST['perfectmind_client_number'])?$_POST['perfectmind_client_number']:'';

		$ks_url = isset($_POST['ks_url'])?$_POST['ks_url']:'';
		$ks_token = isset($_POST['ks_token'])?$_POST['ks_token']:'';
		$ks_client_id = isset($_POST['ks_client_id'])?$_POST['ks_client_id']:'';
		$ks_client_secret = isset($_POST['ks_client_secret'])?$_POST['ks_client_secret']:'';
		
		
		$fb = $_POST['fb_url'];
		$twitter = $_POST['twitter_url'];
		$instagram = $_POST['instagram_url'];
		$gplus =  (isset($_POST['gplus']) && !empty($_POST['gplus']))? $_POST['gplus']:'';
		$youtube = $_POST['youtube_url'];
		$vimeo = $_POST['vimeo_url'];
		$yelp = $_POST['yelp_url'];
		$linkedIn = $_POST['linkedIn_url'];
		
		
		$location_type = isset($_POST['location_type'])?$_POST['location_type']:'';;
		if($location_type == 'external_link'){
			$name = $_POST['external_name'];
			$email = $_POST['external_email'];
		}
		$external_url = isset($_POST['external_url'])?$_POST['external_url']:'';
		
		
		
		
		
		/*$mon_to_fri = $_POST['mon_to_fri'];
		$saturday = $_POST['saturday'];
		$sunday = $_POST['sunday'];*/
		$single_map_zoom_level = $_POST['single_map_zoom_level']; 
		$text_address = isset($_POST['text_address']) ? $_POST['text_address'] : '';
		
		/*$current_city = $_POST['current_city'];
		$current_location = $_POST['current_location'];*/
		$google_reviews = (isset($_POST['google_reviews_url']) && !empty($_POST['google_reviews_url']))? $_POST['google_reviews_url']:'';
		$facebook_reviews = (isset($_POST['facebook_reviews_url']) && !empty($_POST['facebook_reviews_url']))?$_POST['facebook_reviews_url'] :'';
		$body_id = isset($_POST['body_id']) ? $_POST['body_id'] :'';
		
		$contact_location_type = isset($_POST['contact_location_type']) ? $_POST['contact_location_type'] : 'US';
		if($contact_location_type == "International"){
			$state = (isset($_POST['state_text']) && isset($_POST['state_text'])) ? $_POST['state_text'] : $city;
		}
		
		
		$AddressForLatitude = $address.' '.$city.' ' .$state.' '.$zip; // Google HQ
		$latitude = '';
		$longitude ='';
		
      	/*$url =file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($AddressForLatitude).'&key=AIzaSyAvsN6lxKatuxrNPlOguoReJkwgFX6DjKA');
		$output= json_decode($url);*/
		
		$output = $this->getLatLongByAddress($AddressForLatitude);
		if(!empty($output) && isset($output->results[0])){
			$latitude = $output->results[0]->geometry->location->lat;
			$longitude = $output->results[0]->geometry->location->lng;
		}
		//echo $latitude.'===>'.$longitude; die;
		$large_map_url = isset($_POST['large_map_url'])?$_POST['large_map_url']:'';
		$password = isset($_POST['password'])? md5($_POST['password']):'';
		$p_number = isset($_POST['password'])? $_POST['password']:'';
		$stripe_secret_key = isset($_POST['stripe_secret_key'])? $_POST['stripe_secret_key'] : '';
		$stripe_publishable_key = isset($_POST['stripe_publishable_key'])? $_POST['stripe_publishable_key'] : '';
		$ms_url = isset($_POST['ms_url'])? $_POST['ms_url'] : '';
		$twilio_cell_number = isset($_POST['twilio_cell_number'])? $_POST['twilio_cell_number'] : '';
		$school_location_type = (isset($_POST['school_location_type']) && !empty($_POST['school_location_type']))?$_POST['school_location_type']:'default';
		$turn_on_nested_location = (isset($_POST['turn_on_nested_location']) && !empty($_POST['turn_on_nested_location']))?$_POST['turn_on_nested_location']: 0;
		$parent_id = (isset($_POST['parent_id']) && !empty($_POST['parent_id']))?$_POST['parent_id']: 0;
	
		$photo = '';
		$image = isset($_FILES['userfile']['name']) ? $_FILES['userfile']['name'] : '';
		if(!empty($image)){
			$this->load->model('upload_model');
			$path = "upload/contacts/";
			$photo = $this->upload_model->upload_image($path);
		}
		
		$nylasCalendarField['account_name'] = isset($_POST['nylas_calendar_account_name'])? $_POST['nylas_calendar_account_name'] : '';
		$nylasCalendarField['account_email'] = isset($_POST['nylas_calendar_account_email'])? $_POST['nylas_calendar_account_email'] : '';
		$nylasCalendarField['school_owner_name'] = isset($_POST['nylas_calendar_school_owner_name'])? $_POST['nylas_calendar_school_owner_name'] : '';
		$nylas_calendar_school_owner_name = isset($_POST['nylas_calendar_school_owner_name'])? $_POST['nylas_calendar_school_owner_name'] : '';
		
		
		$mindbody_api_key = isset($_POST['mindbody_api_key'])?$_POST['mindbody_api_key']:'';
		$mindbody_site_id = isset($_POST['mindbody_site_id'])?$_POST['mindbody_site_id']:'';
		$embed_code = (isset($_POST['embed_code']) && !empty($_POST['embed_code']))? $_POST['embed_code']:NULL;
		$front_embed_code = (isset($_POST['front_embed_code']) && !empty($_POST['front_embed_code']))? $_POST['front_embed_code']:NULL;
		
		$twilio_api_server_url = (isset($_POST['twilio_api_server_url']) && !empty($_POST['twilio_api_server_url']))? $_POST['twilio_api_server_url']:'';
		$twilio_sid = (isset($_POST['twilio_sid']) && !empty($_POST['twilio_sid']))? $_POST['twilio_sid']:'';
		$twilio_token = (isset($_POST['twilio_token']) && !empty($_POST['twilio_token']))? $_POST['twilio_token']:'';
		$twilio_from_phone_number = (isset($_POST['twilio_from_phone_number']) && !empty($_POST['twilio_from_phone_number']))? $_POST['twilio_from_phone_number']:'';
		$twilio_admin_phone_number = (isset($_POST['twilio_admin_phone_number']) && !empty($_POST['twilio_admin_phone_number']))? $_POST['twilio_admin_phone_number']:'';
		$twilio_country_phone_code = (isset($_POST['twilio_country_phone_code']) && !empty($_POST['twilio_country_phone_code']))? $_POST['twilio_country_phone_code']:'';
		$elastic_from_email = (isset($_POST['elastic_from_email']) && !empty($_POST['elastic_from_email']))? $_POST['elastic_from_email']:'';
		$elastic_reply_to_email = (isset($_POST['elastic_reply_to_email']) && !empty($_POST['elastic_reply_to_email']))? $_POST['elastic_reply_to_email']:'';
		$main_instructor = (isset($_POST['main_instructor']) && !empty($_POST['main_instructor']))? $_POST['main_instructor']:'';
		
		
		$fb_conversion_pixel_id = (isset($_POST['fb_conversion_pixel_id']) && !empty($_POST['fb_conversion_pixel_id']))? $_POST['fb_conversion_pixel_id']:'';
		$fb_conversion_access_token = (isset($_POST['fb_conversion_access_token']) && !empty($_POST['fb_conversion_access_token']))? $_POST['fb_conversion_access_token']:'';
		
		$data = array("name" => $name, "slug" => $slug, "address" => $address,"suite"=>$suite, "city" => $city, "state" => $state, "zip" => $zip, "phone" => $phone, "email" => $email,"content" => $content,"published" => $pub, "meta_desc" => $meta_desc, "meta_title" => $meta_title,'latitude' => $latitude,'longitude'=>$longitude,'map_zoom_level'=>$map_zoom_level, 'single_map_zoom_level'=>$single_map_zoom_level,'seo_text'=>$seo_text,'text_address'=>$text_address,'type'=>$type,'s_id'=>$s_id,'api_key'=>$api_key,'ks_url'=>$ks_url,'ks_token'=>$ks_token,'fb'=>$fb,'twitter'=>$twitter,'instagram'=>$instagram,'gplus'=>$gplus,'youtube'=>$youtube,'vimeo'=>$vimeo,'yelp'=>$yelp,'linkedIn'=>$linkedIn,'external_url'=>$external_url,'location_type'=>$location_type,'google_reviews' =>$google_reviews,'facebook_reviews' => $facebook_reviews,'body_id' => $body_id,'photo' => $photo, 'large_map_url' => $large_map_url,'password'=>$password, 'p_number'=>$p_number,'contact_location_type'=>$contact_location_type,'perfectmind_access_key'=>$perfectmind_access_key,'perfectmind_client_number'=>$perfectmind_client_number,'stripe_secret_key'=>$stripe_secret_key,'stripe_publishable_key'=>$stripe_publishable_key,'ms_url'=>$ms_url,'twilio_cell_number'=>$twilio_cell_number,'school_location_type'=>$school_location_type,'turn_on_nested_location'=>$turn_on_nested_location,'parent_id'=>$parent_id,'mindbody_api_key'=>$mindbody_api_key,'mindbody_site_id'=>$mindbody_site_id,'embed_code'=>$embed_code,'front_embed_code'=>$front_embed_code,'twilio_admin_phone_number'=>$twilio_admin_phone_number,'twilio_country_phone_code'=>$twilio_country_phone_code,'elastic_from_email'=>$elastic_from_email,'elastic_reply_to_email'=>$elastic_reply_to_email,'main_instructor'=>$main_instructor,'nylas_calendar_school_owner_name'=>$nylas_calendar_school_owner_name,'ks_client_id'=>$ks_client_id,'ks_client_secret'=>$ks_client_secret,'fb_conversion_pixel_id'=>$fb_conversion_pixel_id,'fb_conversion_access_token'=>$fb_conversion_access_token,'twilio_from_phone_number'=>$twilio_from_phone_number);
		
		$this->query_model->insertData($this->table, $data);
		$contact_id = $this->db->insert_id();
		
		
		$this->db->select(array('twilio_sms_flow_type','multi_twilio_check','type'));
		$data['twilio_chat_api'] = $this->query_model->getByTable('tbl_twilio_chat_api');
		
		$this->db->where('id',1);
		$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
	
		if($data['twilio_chat_api'][0]->type == 1){
			
			if($data['twilio_chat_api'][0]->multi_twilio_check == 1 && $data['multi_location'][0]->field_value == 1){
				
				
				$this->db->select(array('id','name','slug'));
				$this->db->where("id", $contact_id);
				$data['current_location'] = $this->query_model->getbyTable("tblcontact");
				
				if(!empty($data['current_location'])){
					
					$this->db->where('page_url !=','appointment_calendar_sms');
					$this->db->where('sms_flow_type',$data['twilio_chat_api'][0]->twilio_sms_flow_type);
					$this->db->where('location_id',0);
					$main_twilio_sms_flows = $this->query_model->getByTable('twilio_sms_flows');
					
					if(!empty($main_twilio_sms_flows)){
						
						foreach($data['current_location'] as $location){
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
										
										$records = $this->query_model->getbySpecific($table_name,'sms_flow_id', $main_twilio_sms_flow->id);
										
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
						}
					}
					
				}
				
			}
		}
		
		$this->updateNylasCalendarInfo($contact_id,$nylasCalendarField);
		
			if(isset($_POST['ContactTime'])){
				foreach($_POST['ContactTime'] as $key => $contactTime){
				
				$this->db->order_by("id","desc");
				
				/*$time_data['week_day'] = (isset($contactTime[0]) && !empty($contactTime[0])) ? $contactTime[0] : ucfirst($key);
				$time_data['start_hour'] = isset($contactTime[1]) ? $contactTime[1] : '';
				$time_data['start_min'] =isset($contactTime[2]) ? $contactTime[2] : '';
				$time_data['start_am_pm'] = isset($contactTime[3]) ? $contactTime[3] : '';
				$time_data['end_hour'] = isset($contactTime[4]) ? $contactTime[4] : '';
				$time_data['end_min'] = isset($contactTime[5]) ? $contactTime[5] : '';
				$time_data['end_am_pm'] = isset($contactTime[6]) ? $contactTime[6] : '';
				$time_data['closed'] = isset($contactTime[7]) ? $contactTime[7] : '';*/
				
				$time_data['week_day'] = ucfirst($key);
				$time_data['start_hour'] = isset($contactTime['start_hour']) ? $contactTime['start_hour'] : '';
				$time_data['start_min'] =isset($contactTime['start_min']) ? $contactTime['start_min'] : '';
				$time_data['start_am_pm'] = isset($contactTime['start_am_pm']) ? $contactTime['start_am_pm'] : '';
				$time_data['end_hour'] = isset($contactTime['end_hour']) ? $contactTime['end_hour'] : '';
				$time_data['end_min'] = isset($contactTime['end_min']) ? $contactTime['end_min'] : '';
				$time_data['end_am_pm'] = isset($contactTime['end_am_pm']) ? $contactTime['end_am_pm'] : '';
				$time_data['closed'] = isset($contactTime['closed']) ? $contactTime['closed'] : 0;
				
				$time_data['location_id'] = $contact_id;
				
				if(isset($contactTime['custom_text_checkbox']) && !empty($contactTime['custom_text_checkbox'])){
						//echo '111<br>';
						$time_data['custom_text_checkbox'] = $contactTime['custom_text_checkbox'];
					}else{
						//echo '222<br>';
						$time_data['custom_text_checkbox'] = 0;
					}
					
					if(isset($contactTime['custom_text'])){
						$time_data['custom_text'] = $contactTime['custom_text'];
					} else{
						$time_data['custom_text'] = '';
					}
					
					
					
				$this->query_model->insertData('tblcontact_time', $time_data);
				}
			}
			
			
		$this->custom_functions_model->update_chatbot_single_content('location',$contact_id,'add');
		
		$this->autoGenerateTwilioSmsflows($contact_id);
		
		return $contact_id;
	
	}	
	
	
	function editContact(){
		//echo '<pre>'; print_r($_POST); die;
		$name = $_POST['name'];
		if(preg_match('/\s/',$name)){
			$replce_slug = preg_replace("/[^A-Za-z0-9\ ]/", "", $_POST['name']);
			$slug = str_replace(' ', '-',strtolower($replce_slug));
			$slug = str_replace('--', '-',strtolower($slug));
		}else{
			$slug = strtolower($_POST['name']);
		}	
		
		
		$address = $_POST['address'];
		$suite=$_POST['suite'];
		$city = $_POST['city'];
		$state = $_POST['state'];
		$zip = $_POST['zip'];
		$phone = $_POST['phone'];
		$seo_text = $_POST['seo_text'];
		//$fax = $_POST['fax'];
		if(!isset($_POST['email'])){
			$mainContact = $this->query_model->getbyId('tblsite',1);
			$_POST['email'] = $mainContact[0]->email;
		}
		$email = $_POST['email'];
		$pub = $_POST['published'];
		$content = $_POST['content'];
		
		$metaVaribles = $this->query_model->getbyTable("tblmetavariable");
		$meta_title = !empty($_POST['meta_title']) ? $_POST['meta_title'] : 'Contact '.$metaVaribles[0]->meta_school_name.' | '.$_POST['city'].', '.$_POST['state'].' | '.$name;
		//$meta_title = $_POST['meta_title'];
		$meta_desc = $_POST['meta_desc'];
		//$featured = $_POST['featured'];
		$map_zoom_level = $_POST['map_zoom_level'];
		$text_address = isset($_POST['text_address']) ? $_POST['text_address'] : '';
		
		$type = isset($_POST['type'])?$_POST['type']:'';
		$s_id = isset($_POST['s_id'])?$_POST['s_id']:'';
		$api_key = isset($_POST['api_key'])?$_POST['api_key']:'';
		
		$perfectmind_access_key = isset($_POST['perfectmind_access_key'])?$_POST['perfectmind_access_key']:'';
		$perfectmind_client_number = isset($_POST['perfectmind_client_number'])?$_POST['perfectmind_client_number']:'';

		$ks_url = isset($_POST['ks_url'])?$_POST['ks_url']:'';
		$ks_token = isset($_POST['ks_token'])?$_POST['ks_token']:'';
		$ks_client_id = isset($_POST['ks_client_id'])?$_POST['ks_client_id']:'';
		$ks_client_secret = isset($_POST['ks_client_secret'])?$_POST['ks_client_secret']:'';
		$twilio_cell_number = isset($_POST['twilio_cell_number'])?$_POST['twilio_cell_number']:'';
		$school_location_type = (isset($_POST['school_location_type']) && !empty($_POST['school_location_type']))?$_POST['school_location_type']:'default';
		$turn_on_nested_location = (isset($_POST['turn_on_nested_location']) && !empty($_POST['turn_on_nested_location']))?$_POST['turn_on_nested_location']: 0;
		
		$map_categories  = isset($_POST['mat_cats'])?serialize($_POST['mat_cats']):'';
		$default_cat_id  = (isset($_POST['default_cat_id']) && !empty($_POST['default_cat_id']))?$_POST['default_cat_id']:0;
		
		$parent_id = (isset($_POST['parent_id']) && !empty($_POST['parent_id']))?$_POST['parent_id']: 0;
		
		$fb = $_POST['fb_url'];
		$twitter = $_POST['twitter_url'];
		$instagram = $_POST['instagram_url'];
		$gplus =  (isset($_POST['gplus']) && !empty($_POST['gplus']))? $_POST['gplus']:'';
		$youtube = $_POST['youtube_url'];
		$vimeo = $_POST['vimeo_url'];
		$yelp = $_POST['yelp_url'];
		$linkedIn = $_POST['linkedIn_url'];
		
		$location_type = isset($_POST['location_type'])?$_POST['location_type']:'';;
		if($location_type == 'external_link'){
			$name = $_POST['external_name'];
			$email = $_POST['external_email'];
		}
		$external_url = isset($_POST['external_url'])?$_POST['external_url']:'';
		
		/*$current_city = $_POST['current_city'];
		$current_location = $_POST['current_location'];*/
		//echo $text_address; die;
		$single_map_zoom_level = '';
		if(isset($_POST['single_map_zoom_level'])){ 
			$single_map_zoom_level = $_POST['single_map_zoom_level']; 
		}
		
		$google_reviews = (isset($_POST['google_reviews_url']) && !empty($_POST['google_reviews_url']))? $_POST['google_reviews_url']:'';
		$facebook_reviews = (isset($_POST['facebook_reviews_url']) && !empty($_POST['facebook_reviews_url']))?$_POST['facebook_reviews_url'] :'';
		$body_id = isset($_POST['body_id']) ? $_POST['body_id'] :'';
		
		
		$contact_location_type = isset($_POST['contact_location_type']) ? $_POST['contact_location_type'] : 'US';
		if($contact_location_type == "International"){
			$state = (isset($_POST['state_text']) && isset($_POST['state_text'])) ? $_POST['state_text'] : $city;
		}
		
		/*$mon_to_fri = $_POST['mon_to_fri'];
		$saturday = $_POST['saturday'];
		$sunday = $_POST['sunday'];*/
		
		$contactDetail = $this->query_model->getById('tblcontact',$this->uri->segment(4));
		if($contactDetail[0]->address == $address && $contactDetail[0]->city == $city && $contactDetail[0]->state == $state && $contactDetail[0]->zip == $zip){
			if(!empty($contactDetail[0]->latitude) && !empty($contactDetail[0]->longitude)){
				$latitude = $contactDetail[0]->latitude;
				$longitude =$contactDetail[0]->longitude;
			}else{
				$latitude = '';
				$longitude ='';
				$AddressForLatitude = $address.' '.$city.' ' .$state.' '.$zip; // Google HQ
				/*$url =file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($AddressForLatitude).'&key=AIzaSyAvsN6lxKatuxrNPlOguoReJkwgFX6DjKA');
				$output= json_decode($url);*/
				
				$output = $this->getLatLongByAddress($AddressForLatitude);
				if(!empty($output) && isset($output->results[0])){
					$latitude = $output->results[0]->geometry->location->lat;
					$longitude = $output->results[0]->geometry->location->lng;
				}
			}
		}else {
			$latitude = '';
			$longitude ='';
			$AddressForLatitude = $address.' '.$city.' ' .$state.' '.$zip; // Google HQ
			
			/*$url =file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($AddressForLatitude).'&key=AIzaSyAvsN6lxKatuxrNPlOguoReJkwgFX6DjKA');
			$output= json_decode($url);*/
			
			$output = $this->getLatLongByAddress($AddressForLatitude);
			if(!empty($output) && isset($output->results[0])){
				$latitude = $output->results[0]->geometry->location->lat;
				$longitude = $output->results[0]->geometry->location->lng;
			}
		
		}
		
		//echo 'latitude23=>'.$latitude.'<br/>';
		//echo 'longitude=>'.$longitude.'<br/>'; die;
		
		$large_map_url = isset($_POST['large_map_url'])?$_POST['large_map_url']:'';
		$password = isset($_POST['password'])? md5($_POST['password']):'';
		$p_number = isset($_POST['password'])?$_POST['password']:'';
		$stripe_secret_key = isset($_POST['stripe_secret_key'])? $_POST['stripe_secret_key'] : '';
		$stripe_publishable_key = isset($_POST['stripe_publishable_key'])? $_POST['stripe_publishable_key'] : '';
		$ms_url = isset($_POST['ms_url'])? $_POST['ms_url'] : '';
	
		$photo = isset($_POST['last-photo']) ? $_POST['last-photo'] : '';
		$image = isset($_FILES['userfile']['name']) ? $_FILES['userfile']['name'] : '';
		if(!empty($image)){
			$this->load->model('upload_model');
			$path = "upload/contacts/";
			$photo = $this->upload_model->upload_image($path);
		}
		
		
		$nylasCalendarField['account_name'] = isset($_POST['nylas_calendar_account_name'])? $_POST['nylas_calendar_account_name'] : '';
		$nylasCalendarField['account_email'] = isset($_POST['nylas_calendar_account_email'])? $_POST['nylas_calendar_account_email'] : '';
		$nylasCalendarField['school_owner_name'] = isset($_POST['nylas_calendar_school_owner_name'])? $_POST['nylas_calendar_school_owner_name'] : '';
		$nylas_calendar_school_owner_name = isset($_POST['nylas_calendar_school_owner_name'])? $_POST['nylas_calendar_school_owner_name'] : '';
		
		$mindbody_api_key = isset($_POST['mindbody_api_key'])?$_POST['mindbody_api_key']:'';
		$mindbody_site_id = isset($_POST['mindbody_site_id'])?$_POST['mindbody_site_id']:'';
		
		$embed_code = (isset($_POST['embed_code']) && !empty($_POST['embed_code']))? $_POST['embed_code']: NULL;
		$front_embed_code = (isset($_POST['front_embed_code']) && !empty($_POST['front_embed_code']))? $_POST['front_embed_code']:NULL;
		
		$twilio_api_server_url = (isset($_POST['twilio_api_server_url']) && !empty($_POST['twilio_api_server_url']))? $_POST['twilio_api_server_url']:'';
		$twilio_sid = (isset($_POST['twilio_sid']) && !empty($_POST['twilio_sid']))? $_POST['twilio_sid']:'';
		$twilio_token = (isset($_POST['twilio_token']) && !empty($_POST['twilio_token']))? $_POST['twilio_token']:'';
		$twilio_from_phone_number = (isset($_POST['twilio_from_phone_number']) && !empty($_POST['twilio_from_phone_number']))? $_POST['twilio_from_phone_number']:'';
		$twilio_admin_phone_number = (isset($_POST['twilio_admin_phone_number']) && !empty($_POST['twilio_admin_phone_number']))? $_POST['twilio_admin_phone_number']:'';
		$twilio_country_phone_code = (isset($_POST['twilio_country_phone_code']) && !empty($_POST['twilio_country_phone_code']))? $_POST['twilio_country_phone_code']:'';
		$elastic_from_email = (isset($_POST['elastic_from_email']) && !empty($_POST['elastic_from_email']))? $_POST['elastic_from_email']:'';
		$elastic_reply_to_email = (isset($_POST['elastic_reply_to_email']) && !empty($_POST['elastic_reply_to_email']))? $_POST['elastic_reply_to_email']:'';
		$main_instructor = (isset($_POST['main_instructor']) && !empty($_POST['main_instructor']))? $_POST['main_instructor']:'';
		
		$fb_conversion_pixel_id = (isset($_POST['fb_conversion_pixel_id']) && !empty($_POST['fb_conversion_pixel_id']))? $_POST['fb_conversion_pixel_id']:'';
		$fb_conversion_access_token = (isset($_POST['fb_conversion_access_token']) && !empty($_POST['fb_conversion_access_token']))? $_POST['fb_conversion_access_token']:'';
		
		//echo '<pre>'; print_r($nylasCalendarField); die;
		
		$data = array("name" => $name,"slug" => $slug, "address" => $address,"suite"=>$suite, "city" => $city, "state" => $state, "zip" => $zip, "phone" => $phone, "email" => $email,"content" => $content, "published" => $pub, "meta_desc" => $meta_desc, "meta_title" => $meta_title,'latitude' => $latitude,'longitude'=>$longitude,'map_zoom_level'=>$map_zoom_level,'single_map_zoom_level'=>$single_map_zoom_level,'seo_text'=>$seo_text,'text_address'=>$text_address,'type'=>$type,'s_id'=>$s_id,'api_key'=>$api_key,'ks_url'=>$ks_url,'ks_token'=>$ks_token,'fb'=>$fb,'twitter'=>$twitter,'instagram'=>$instagram,'gplus'=>$gplus,'youtube'=>$youtube,'vimeo'=>$vimeo,'yelp'=>$yelp,'linkedIn'=>$linkedIn,'external_url'=>$external_url,'location_type'=>$location_type,'google_reviews' =>$google_reviews,'facebook_reviews' => $facebook_reviews,'body_id' => $body_id,'photo' => $photo, 'large_map_url' => $large_map_url,'password'=>$password, 'p_number'=>$p_number,'contact_location_type'=>$contact_location_type,'perfectmind_access_key'=>$perfectmind_access_key,'perfectmind_client_number'=>$perfectmind_client_number,'stripe_secret_key'=>$stripe_secret_key,'stripe_publishable_key'=>$stripe_publishable_key,'ms_url'=>$ms_url,'twilio_cell_number'=>$twilio_cell_number,'school_location_type'=>$school_location_type,'turn_on_nested_location'=>$turn_on_nested_location,'parent_id'=>$parent_id,'map_categories'=>$map_categories,'default_cat_id'=>$default_cat_id,'mindbody_api_key'=>$mindbody_api_key,'mindbody_site_id'=>$mindbody_site_id,'embed_code'=>$embed_code,'front_embed_code'=>$front_embed_code,'twilio_admin_phone_number'=>$twilio_admin_phone_number,'twilio_country_phone_code'=>$twilio_country_phone_code,'elastic_from_email'=>$elastic_from_email,'elastic_reply_to_email'=>$elastic_reply_to_email,'main_instructor'=>$main_instructor,'nylas_calendar_school_owner_name'=>$nylas_calendar_school_owner_name,'ks_client_id'=>$ks_client_id,'ks_client_secret'=>$ks_client_secret,'fb_conversion_pixel_id'=>$fb_conversion_pixel_id,'fb_conversion_access_token'=>$fb_conversion_access_token,'twilio_from_phone_number'=>$twilio_from_phone_number);
		
		if($this->query_model->update($this->table,$this->uri->segment(4), $data)):
			
			
			
			$this->updateNylasCalendarInfo($this->uri->segment(4),$nylasCalendarField);
			
			
			if($turn_on_nested_location == 0){
				
					$this->db->select(array('id'));
					$this->db->order_by("pos", "ASC");
					$this->db->where("school_location_type", 'nested');
					$this->db->where("parent_id", $this->uri->segment(4));
					$childLocations = $this->contact_model->getAll();
					if(!empty($childLocations)){
						
						foreach($childLocations as $child_location){
							
							$updateField['school_location_type'] = 'default'; 
							$updateField['turn_on_nested_location'] = 0; 
							$updateField['parent_id'] = 0; 
							
							$this->query_model->update($this->table,$child_location->id, $updateField);
						}
						
					}
			}
				
			
			if(isset($_POST['ContactTime'])){
				$this->query_model->deletebySpecific('tblcontact_time','location_id',$this->uri->segment(4));
				
				 
				foreach($_POST['ContactTime'] as $key => $contactTime){
				
					
					$this->db->order_by("id","desc");
					/*$time_data['week_day'] = (isset($contactTime[0]) && !empty($contactTime[0])) ? $contactTime[0] : ucfirst($key);
					$time_data['start_hour'] = isset($contactTime[1]) ? $contactTime[1] : '';
					$time_data['start_min'] =isset($contactTime[2]) ? $contactTime[2] : '';
					$time_data['start_am_pm'] = isset($contactTime[3]) ? $contactTime[3] : '';
					$time_data['end_hour'] = isset($contactTime[4]) ? $contactTime[4] : '';
					$time_data['end_min'] = isset($contactTime[5]) ? $contactTime[5] : '';
					$time_data['end_am_pm'] = isset($contactTime[6]) ? $contactTime[6] : '';
					$time_data['closed'] = isset($contactTime[7]) ? $contactTime[7] : '';*/
					
					$time_data['week_day'] = ucfirst($key);
					$time_data['start_hour'] = isset($contactTime['start_hour']) ? $contactTime['start_hour'] : '';
					$time_data['start_min'] =isset($contactTime['start_min']) ? $contactTime['start_min'] : '';
					$time_data['start_am_pm'] = isset($contactTime['start_am_pm']) ? $contactTime['start_am_pm'] : '';
					$time_data['end_hour'] = isset($contactTime['end_hour']) ? $contactTime['end_hour'] : '';
					$time_data['end_min'] = isset($contactTime['end_min']) ? $contactTime['end_min'] : '';
					$time_data['end_am_pm'] = isset($contactTime['end_am_pm']) ? $contactTime['end_am_pm'] : '';
					$time_data['closed'] = isset($contactTime['closed']) ? $contactTime['closed'] : 0;
					
					$time_data['location_id'] = $this->uri->segment(4);
					
					
					
					if(isset($contactTime['custom_text_checkbox']) && !empty($contactTime['custom_text_checkbox'])){
						//echo '111<br>';
						$time_data['custom_text_checkbox'] = $contactTime['custom_text_checkbox'];
					}else{
						//echo '222<br>';
						$time_data['custom_text_checkbox'] = 0;
					}
					
					if(isset($contactTime['custom_text'])){
						$time_data['custom_text'] = $contactTime['custom_text'];
					} else{
						$time_data['custom_text'] = '';
					}
					
					//echo '<pre>time_data'; print_r($time_data); die;
					$this->query_model->insertData('tblcontact_time', $time_data);
					
				}
			
			}
			
			$this->custom_functions_model->update_chatbot_single_content('location',$this->uri->segment(4),'update');
			
			redirect("admin/contact");
		endif;
	
	}


	public function getLatLongByAddress($AddressForLatitude = null){
		$response = array();
		
		if(!empty($AddressForLatitude)){
			
			$curl = curl_init();
			$url = "https://maps.googleapis.com/maps/api/geocode/json?address=".urlencode($AddressForLatitude)."&key=AIzaSyAvsN6lxKatuxrNPlOguoReJkwgFX6DjKA";
			curl_setopt_array($curl, array(
			  CURLOPT_URL => $url,
			  CURLOPT_RETURNTRANSFER => true,
			  CURLOPT_ENCODING => "",
			  CURLOPT_MAXREDIRS => 10,
			  CURLOPT_TIMEOUT => 30,
			  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			  CURLOPT_CUSTOMREQUEST => "GET",
			  CURLOPT_POSTFIELDS => "",
			  CURLOPT_SSL_VERIFYHOST => 0,
			  CURLOPT_SSL_VERIFYPEER => 0,
			  CURLOPT_HTTPHEADER => array(
				"cache-control: no-cache",
				"content-type: application/x-www-form-urlencoded",
			  ),
			));

			$response = curl_exec($curl);
			$err = curl_error($curl);

			curl_close($curl);

			if ($err) {
			  echo "cURL Error #:" . $err;
			} else {
				$response = json_decode($response);
				
			}
			
			return $response;
		}
		
	}
	
	public function updateNylasCalendarInfo($location_id,$nylasCalendarField){
		$this->load->model("nylas_calendar_model");
		$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
		$nylas_calendar_api = !empty($nylas_calendar_api) ? $nylas_calendar_api[0] : array();
		
		if(!empty($nylas_calendar_api) && $nylas_calendar_api->type == 1  && $nylas_calendar_api->multi_calendar_check == 1){
			
			$this->db->select(array('id','nylas_calendar_account_name','nylas_calendar_account_email','nylas_calendar_access_token','nylas_calendar_calendar_id','nylas_calendar_account_id','nylas_calendar_school_owner_name'));
			$recordExit = $this->query_model->getBySpecific($this->table,'nylas_calendar_account_email',$nylasCalendarField['account_email']);
			
			if(!empty($recordExit)){
				$nylasUpdate = array(
									'nylas_calendar_account_name' => $nylasCalendarField['account_name'],
									'nylas_calendar_account_email' => $nylasCalendarField['account_email'],
									//'nylas_calendar_school_owner_name' => $nylasCalendarField['school_owner_name'],
									'nylas_calendar_access_token' => $recordExit[0]->nylas_calendar_access_token,
									'nylas_calendar_calendar_id' => $recordExit[0]->nylas_calendar_calendar_id,
									'nylas_calendar_account_id' => $recordExit[0]->nylas_calendar_account_id,
									
									);
				
				
				$this->query_model->update($this->table,$location_id, $nylasUpdate);
			}else{
				if(isset($nylasCalendarField['account_name']) && !empty($nylasCalendarField['account_name']) && isset($nylasCalendarField['account_email']) && !empty($nylasCalendarField['account_email'])){
					
					$nylasUpdate = array('nylas_calendar_account_name' => $nylasCalendarField['account_name'],'nylas_calendar_account_email' => $nylasCalendarField['account_email']);
					
					$this->query_model->update($this->table,$location_id, $nylasUpdate);
					
					$this->db->select(array('id','nylas_calendar_account_name','nylas_calendar_account_email'));
					$location_detail = $this->query_model->getBySpecific($this->table,'id',$location_id);
					$location_detail = !empty($location_detail) ? $location_detail[0] : array();
					
					if(!empty($nylas_calendar_api->client_id) && !empty($nylas_calendar_api->client_secret) && !empty($location_detail->nylas_calendar_account_name) && !empty($location_detail->nylas_calendar_account_email)){
							
							$is_need_access_token = 1;
							if(!empty($location_detail->nylas_calendar_access_token) && !empty($location_detail->nylas_calendar_calendar_id)){
								if($location_detail->nylas_calendar_account_email == $nylasCalendarField['account_email']){
									$is_need_access_token = 0;
								}
							}
						//echo $is_need_access_token; die;	
							if($is_need_access_token == 1){
								$this->nylas_calendar_model->location_appointment_calendar($nylas_calendar_api,$location_detail);
							}
							
							
						}
				}
			}
			 
		}
	}


public function autoGenerateTwilioSmsflows($location_id){
	
	$data = array();
	
	$this->db->select(array('twilio_sms_flow_type','multi_twilio_check','type'));
	$data['twilio_chat_api'] = $this->query_model->getByTable('tbl_twilio_chat_api');
	
	$this->db->where('id',1);
	$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');

	
	
	$show_multi_flows = 1;
	
	if($data['twilio_chat_api'][0]->type == 1 && !empty($location_id)){
		
		if($data['twilio_chat_api'][0]->multi_twilio_check == 1 && $data['multi_location'][0]->field_value == 1){
			
			
				$this->db->where('page_url !=','appointment_calendar_sms');
				$this->db->where('sms_flow_type',$data['twilio_chat_api'][0]->twilio_sms_flow_type);
				$this->db->where('location_id',0);
				$main_twilio_sms_flows = $this->query_model->getByTable('twilio_sms_flows');
				
				if(!empty($main_twilio_sms_flows)){
					
					
						$record_exists = $this->query_model->getBySpecific('twilio_sms_flows','location_id',$location_id);
						
						if(empty($record_exists)){
							
							foreach($main_twilio_sms_flows as $main_twilio_sms_flow){
								$smsFlowArr = array();
								foreach($main_twilio_sms_flow as $key => $val){
									
									if($key == "id"){
										unset($key);
									}elseif($key == "location_id"){
										$smsFlowArr[$key] = $location_id;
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
													$dataArr[$key] = $location_id;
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
				}
				
			}
		}

	}
	
	
}
