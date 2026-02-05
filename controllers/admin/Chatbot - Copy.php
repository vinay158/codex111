<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Chatbot extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('pagination_model');
		$this->load->library('pagination');
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		
	}
	
	public function index()
	{
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$this->db->where('id',1);
			$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
			$is_multi_location = $multiLocation[0]->field_value;
			
			//$data['item_types'] = array('programs'=>'Programs','trial_offers'=>'Trial Offers','dojocarts'=>'dojocarts','location'=>'Locations','custom_contents'=>'Others');
			$data['item_types'] = array('program_cat'=>'Programs','location'=>'Locations','custom_contents'=>'Others');
			
			$data['records']['location'] = $this->get_locations($is_multi_location);
			$data['records']['program_cat'] = $this->get_program_categories();
			$data['records']['programs'] = $this->get_programs();
			$data['records']['dojocarts'] = $this->get_dojocarts();
			$data['records']['trial_offers'] = $this->get_trial_offer_categories();
			
			
			$data['records']['custom_contents'] = $this->get_other_custom_contents();
			
			$this->load->view("admin/chatbot/index", $data);
			
		}else{
			redirect("admin/login");
		}
		
	}
	
	
	

public function auto_generate_embedding(){
	
	$this->db->where('id',1);
	$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
	$is_multi_location = $multiLocation[0]->field_value;
	
	$this->custom_functions_model->get_program_cat_data_embedding();
	
	$this->custom_functions_model->get_programs_data_embedding();
	
	$this->custom_functions_model->get_trial_offer_data_embedding();
	
	$this->custom_functions_model->get_location_data_embedding($is_multi_location);
	
	$this->custom_functions_model->get_homepage_data_embedding();
	
	$this->custom_functions_model->get_aboutpage_data_embedding($is_multi_location);
	
	$this->custom_functions_model->get_website_info_data_embedding($is_multi_location);
	
}

	public function get_locations($is_multi_location, $location_id = ""){
		
		$site_email = "";
		
		$locationArr = array();
		if($is_multi_location == 1){
			$this->db->select(array('id','name','address','suite','city','state','zip','phone','email'));
			$this->db->where("published", 1);
			$this->db->where("location_type", 'regular_link');
			if(!empty($location_id)){
				$this->db->where("id", $location_id);
			}
			$locations = $this->query_model->getbyTable("tblcontact");
			
		}else{
			$this->db->select(array('id','name','address','suite','city','state','zip','phone','email'));
			
			$this->db->where("published", 1);
			$this->db->where("main_location", 1);
			$locations = $this->query_model->getbyTable("tblcontact");
			
			$this->db->select(array('email'));
			$site_setting = $this->query_model->getByTable('tblsite');
			
			$site_email = (isset($site_setting[0]->email) && !empty($site_setting[0]->email)) ?  $site_setting[0]->email : $locations[0]->email;
			
		}
		
		if(!empty($locations)){
			
			foreach($locations as $location){
				
					$contactTimesArr = array();
					
					$contactTimes = $this->query_model->getbySpecific('tblcontact_time', 'location_id', $location->id);
					if(!empty($contactTimes)){
						foreach($contactTimes as $contact_time){
							//echo '<pre>contact_time'; print_r($contact_time); die;
							$time_html = '';
							$time_html .= $contact_time->week_day.' ';
							if($contact_time->closed != 1 && $contact_time->custom_text_checkbox != 1){ 
								$start_time = $contact_time->start_hour.':'.$contact_time->start_min.' '.$contact_time->start_am_pm;
								
								$end_time = $contact_time->end_hour.':'.$contact_time->end_min.' '.$contact_time->end_am_pm;
								
								$time_html .=  $start_time.' - '.$end_time;
							} else{
								if($contact_time->custom_text_checkbox == 1){
									if(!empty($contact_time->custom_text)){ $time_html .= $contact_time->custom_text; } else{ $time_html .= $this->query_model->getStaticTextTranslation('closed'); }
								}else{
									$time_html .= $this->query_model->getStaticTextTranslation('closed');
								}
								
							}
							
							$contactTimesArr[$contact_time->week_day] = $time_html;
						}
					}
					
					$location->contact_time = $contactTimesArr;
					
					foreach($location as $k => $v){
						$locationArr[$location->id][$k] = $v;
					}
					
					if($is_multi_location == 0){
						$locationArr[$location->id]['email'] = $site_email;
					}
					
			}
			
		}
		
		return $locationArr;
	}



	public function get_program_categories(){
		
		$programCatArr = array();
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0]->slug;
	
		$this->db->order_by('pos','ASC');
		$this->db->where('published',1);
		$this->db->select(array('cat_id','cat_name','ages','cat_slug'));
		$program_categories = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
		
		if(!empty($program_categories)){
			foreach($program_categories as $category){
				$category_url = base_url().$program_slug.'/'.$category->cat_slug;
				
				$programCatArr[$category->cat_id]['id'] = $category->cat_id;
				$programCatArr[$category->cat_id]['name'] = $category->cat_name;
				$programCatArr[$category->cat_id]['ages'] = $category->ages;
				$programCatArr[$category->cat_id]['url'] = $category_url;
				$programCatArr[$category->cat_id]['child_key'] = 'programs';
				
				$this->db->order_by('pos','ASC');
				$this->db->where('published',1);
				$this->db->select(array('id','program','program_slug'));
				$programs = $this->query_model->getBySpecific('tblprogram','category',$category->cat_id);
				
				$programArr = array();
				if(!empty($programs)){
					foreach($programs as $program){
						
						$program_url = base_url().$program_slug.'/'.$category->cat_slug.'/'.$program->program_slug;
						
						$programArr[$program->id]['id'] = $program->id;
						$programArr[$program->id]['name'] = $program->program;
						$programArr[$program->id]['cat_id'] = $category->cat_id;
						$programArr[$program->id]['category'] = $category->cat_name;
						$programArr[$program->id]['url'] = $program_url;
						
						$programCatArr[$category->cat_id]['programs'] = $programArr;
					}
				}
				
			}
		}
		//echo '<pre>programCatArr'; print_r($programCatArr); die;
		return $programCatArr;
	}
	
	
	public function get_programs(){
		
		$programArr = array();
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0]->slug;
		
		$this->db->order_by('pos','ASC');
		$this->db->where('published',1);
		$this->db->select(array('cat_id','cat_name','cat_slug'));
		$program_categories = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
		
		if(!empty($program_categories)){
			foreach($program_categories as $program_category){
				
				
				$this->db->order_by('pos','ASC');
				$this->db->where('published',1);
				$this->db->select(array('id','program','program_slug'));
				$programs = $this->query_model->getBySpecific('tblprogram','category',$program_category->cat_id);
				
				if(!empty($programs)){
					foreach($programs as $program){
						
						$program_url = base_url().$program_slug.'/'.$program_category->cat_slug.'/'.$program->program_slug;
						
						$programArr[$program->id]['id'] = $program->id;
						$programArr[$program->id]['name'] = $program->program;
						$programArr[$program->id]['cat_id'] = $program_category->cat_id;
						$programArr[$program->id]['category'] = $program_category->cat_name;
						$programArr[$program->id]['url'] = $program_url;
					}
				}
			}
		}
		
		return $programArr;
	}
	
	
	

	public function get_dojocarts(){
		
		$dojocartsArr = array();
		
		$this->db->select(array('id','template','product_title','slug'));
		$dojocarts = $this->query_model->getBySpecific('tbl_dojocarts','published',1);
		
		if(!empty($dojocarts)){
			foreach($dojocarts as $dojocart){
				$dojocart_url = base_url().'promo/'.$dojocart->slug;
				
				$dojocartsArr[$dojocart->id]['id'] = $dojocart->id;
				$dojocartsArr[$dojocart->id]['name'] = $dojocart->product_title;
				$dojocartsArr[$dojocart->id]['template'] = $dojocart->template;
				$dojocartsArr[$dojocart->id]['url'] = $dojocart_url;
			}
		}
		
		return $dojocartsArr;
	}
	
	
	
	public function get_other_custom_contents(){
		$customContentArr = array();
		
		$this->db->select(array('record_id','title'));
		$custom_contents = $this->query_model->getBySpecific('chatbot_content','record_type','custom_contents');
		
		if(!empty($custom_contents)){
			foreach($custom_contents as $custom_content){
				
				$customContentArr[$custom_content->record_id]['id'] = $custom_content->record_id;
				$customContentArr[$custom_content->record_id]['name'] = $custom_content->title;
			}
		}
		
		return $customContentArr;
	}
	
	public function get_trial_offer_categories(){
		
		$trialOfferDataArr = array();
		
		$isUniqueTrial = $this->query_model->isTrialOfferUnique();
		$site_currency_type = $this->query_model->getSiteCurrencyType();
		
		$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$trial_offer_slug = $trial_offer_slug[0]->slug;
		
		$this->db->order_by('pos', 'asc');
		$this->db->where("published", 1);
		$this->db->select(array('id','name','heading','slug'));
		if($isUniqueTrial == "unique_"){
			$this->db->where("type", 'unique_trial_box');
		}
		$trial_categories = $this->query_model->getbyTable('tbl_'.$isUniqueTrial.'onlinespecial_categories');
		
		if(!empty($trial_categories)){
			foreach($trial_categories as $trial_cat){
				
				$trial_cat_url = base_url().$trial_offer_slug.'/'.$trial_cat->slug;
				$special_offer_table = ($isUniqueTrial == "unique_") ? '_unique_specialoffer' : 'specialoffer';
				
				$trialOfferDataArr[$trial_cat->id]['id'] = $trial_cat->id;
				$trialOfferDataArr[$trial_cat->id]['name'] = $trial_cat->name;
				$trialOfferDataArr[$trial_cat->id]['heading'] = $trial_cat->heading;
				$trialOfferDataArr[$trial_cat->id]['url'] = $trial_cat->slug;
				$trialOfferDataArr[$trial_cat->id]['child_key'] = 'trial_offers';
				
				
				$trial_offers = array();
				
				$this->db->select(array('id','cat_id','title','offer_title','trial','amount'));
				$this->db->where("display_trial", 1);
				$this->db->where("cat_id", $trial_cat->id);
				$offers = $this->query_model->getbyTable('tbl'.$special_offer_table);
				
				if(!empty($offers)){
					foreach($offers as $offer){
						$trial_offers[$offer->id]['id'] = $offer->id;
						$trial_offers[$offer->id]['name'] = $offer->title;
						$trial_offers[$offer->id]['offer_title'] = $offer->offer_title;
						$trial_offers[$offer->id]['cat_id'] = $offer->cat_id;
						$trial_offers[$offer->id]['cat_name'] = $trial_cat->name;
					}
				}
				
				$trialOfferDataArr[$trial_cat->id]['trial_offers'] = $trial_offers;
				
			}
		}
		
		return $trialOfferDataArr;
	}
	

public function ajax_request(){
	
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');

	if(!empty($is_logged_in) && $is_logged_in == true){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		if($action == "chatbot_content_form"){
			
			$record_type = (isset($_POST['record_type']) && !empty($_POST['record_type'])) ? $_POST['record_type'] : '';
			$record_id = (isset($_POST['record_id']) && !empty($_POST['record_id'])) ? $_POST['record_id'] : '';
			
				
			$records = array();
			$records['custom_extra_prompt'] = "";
			
			$records['record_type'] = $record_type;
			$records['record_id'] = $record_id;
			
			$this->db->where("record_id", $record_id);
			$this->db->where("record_type", $record_type);
			$detail = $this->query_model->getbyTable('chatbot_content');
			$records['detail'] = !empty($detail) ? $detail[0] : '';
			
			if(empty($detail)){
				if($record_type == "locations" && !empty($record_id)){
					$contact_html = "";
					$this->db->where('id',1);
					$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
					$is_multi_location = $multiLocation[0]->field_value;
					
					$location = $this->get_locations($is_multi_location,$record_id);
					$location = !empty($location) ? $location[$record_id] : '';
					
					if(!empty($location)){
						
						$contact_html .= "Location Name: ".$location['name']."\n";
						$contact_html .= "Address: ".$location['address'].", ".$location['suite'].", ".$location['city'].", ".$location['state'].", ".$location['zip']."\n";
						$contact_html .= "Phone: ".$location['phone']."\n";
						$contact_html .= "Email: ".$location['email']."\n";
						
						$contact_html .= "Contact Hours:\n";
						$contact_time_data = (isset($location['contact_time']) && !empty($location['contact_time'])) ?  implode("\n",$location['contact_time']) : '';
						$contact_html .= $contact_time_data;
						
						$records['custom_extra_prompt'] = $contact_html;
					}
					
				}
			}else{
				$records['custom_extra_prompt'] = $records['detail']->extra_prompt;
			}
			
			$this->load->view("admin/chatbot/ajax_content_form", $records);
			
		}elseif($action == "save_content"){
			
			parse_str($_POST['formData'], $searcharray);
			
			$record_type = isset($searcharray['record_type']) ? $searcharray['record_type'] : '';
			
			$record_id = isset($searcharray['record_id']) ? $searcharray['record_id'] : '';
			$record_id = ($record_type == "custom_contents" && empty($record_id)) ? time() : $record_id;
			
			$id = isset($searcharray['id']) ? $searcharray['id'] : '';
			
			if(!empty($record_type) && !empty($record_id)){
				
				$updateData = array();
				$updateData['title'] = isset($searcharray['title']) ? $searcharray['title'] : '';
				$updateData['short_description'] = isset($searcharray['short_description']) ? $searcharray['short_description'] : '';
				$updateData['extra_prompt'] = isset($searcharray['extra_prompt']) ? $searcharray['extra_prompt'] : '';
				
				$this->db->where("record_id", $record_id);
				$this->db->where("record_type", $record_type);
				$record_exist = $this->query_model->getbyTable('chatbot_content');
				
				$result = array();
				$embedding_json = NULL;
				
				$content_html = "";
				$content_html .= "Title: ". $updateData['title']." \n";
				if(!empty($updateData['short_description'])){
					$content_html .= "Short Description: ". $updateData['short_description']."\n";
				}
				
				$content_html .= $updateData['extra_prompt']." \n";
				$updateData['content'] = $content_html;
				
			//	$embedding_data = $this->chabot_content_embedding($updateData['content']);
				//echo '<pre>embedding_data'; print_r($embedding_data); die;
				if (!empty($embedding_data)) {
					$embedding_json = json_encode($embedding_data);
				}
				
				$updateData['embedding'] = $embedding_json;
				
				if(!empty($record_exist)){
					
					$updateData['updated'] = date('Y-m-d H:i:s');
					$this->query_model->updateData('chatbot_content','id',$id, $updateData);
					$insert_id = $id;
					$result['form_action'] = 'edit';
				}else{
					
					
					$updateData['record_type'] = $record_type;
					$updateData['record_id'] = $record_id;
					$updateData['created'] = date('Y-m-d H:i:s');
					$updateData['updated'] = date('Y-m-d H:i:s');
					
					$this->query_model->insertData('chatbot_content', $updateData);
					$insert_id = $this->db->insert_id();
					$result['form_action'] = 'add';
					
					
				}
				
				$result['res'] = 1;
				$result['id'] = $insert_id;
				$result['record_type'] = $record_type;
				$result['record_id'] = $record_id;
				$result['title'] = $updateData['title'];
				
				echo json_encode($result); 	
			}
			
		}elseif($action == "delete_content"){
			
			$result = array();
			$result['res'] = 0;
			$record_type = (isset($_POST['record_type']) && !empty($_POST['record_type'])) ? $_POST['record_type'] : '';
			$record_id = (isset($_POST['record_id']) && !empty($_POST['record_id'])) ? $_POST['record_id'] : '';
			
			if($record_type == "custom_contents" && !empty($record_id)){
				
				$this->db->where("record_id", $record_id);
				$this->db->where("record_type", $record_type);
				$this->db->delete("chatbot_content");
				
				$result['res'] = 1;
			}
			
			echo json_encode($result); 	
		}
	}
}


public function chabot_content_embedding($text){
	
	$result = array();
	
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->type == 1 && !empty($dojoAIApi[0]->access_token)){
		
		if($_SERVER['HTTP_HOST'] == "localhost"){
			$api_key = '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';
		}else{
			$api_key =  $dojoAIApi[0]->access_token;
		}
		
		$data = json_encode([
			"model" => "text-embedding-3-small",
			"input" => $text
		]);

		/*$opts = [
			"http" => [
				"method" => "POST",
				"header" => "Content-Type: application/json\r\nAuthorization: Bearer $api_key\r\n",
				"content" => $data
			]
		];

		$context = stream_context_create($opts);
		$result = file_get_contents("https://api.openai.com/v1/embeddings", false, $context);

		$response = json_decode($result, true);
		
		$result =  $response["data"][0]["embedding"] ?? null;*/
		
		 // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/embeddings");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer $api_key"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        // Execute cURL request and capture response
        $response = curl_exec($ch);

        // Error handling
        if(curl_errno($ch)){
            //echo 'cURL Error: ' . curl_error($ch);
            return null;  // Return null if there was an error
        }

        // Close cURL connection
        curl_close($ch);

        // Decode response
        $response_data = json_decode($response, true);

        // Check if response contains embeddings
        if (isset($response_data['data'][0]['embedding'])) {
            $result = $response_data['data'][0]['embedding'];  // Extract the embedding vector
        } else {
           return null;
        }
		
	}
	
	return $result;
	
}


}