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
		
		$dojo_chatbot_api = $this->query_model->checkDojoChatbotApiIsActive();
		
		if($dojo_chatbot_api == 0){
			redirect('/admin');
		}else{ 
			if($this->session->userdata['user_level'] != 1){
				$userPermissions = $this->query_model->getUserPermission($this->session->userdata('userid'));
				if(!empty($userPermissions) && strstr($userPermissions[0]->slug, 'admin/chatbot')){
					
				}else{ 
					redirect('admin/dashboard');
				}
			}
		}
		
		
	}
	
	public function index()
	{
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['item_types'] = array('custom_contents'=>'Others');
			//$data['record_types'] = array('custom-1'=>'Custom 1','custom-2'=>'Custom 2','custom-3'=>'Custom 3');
			$data['record_types'] = array('custom-1'=>'Questions Specific To Your School','custom-2'=>'Generic Questions');
			
			$records = array();
			foreach($data['record_types'] as $page_type => $record_type_name){
				$this->db->select(array('record_id','title'));
				$this->db->where('page_type',$page_type);
				$contents = $this->query_model->getBySpecific('chatbot_content','record_type','custom_contents');
				
				if(!empty($contents)){
					foreach($contents as $content){
						$records[$page_type][$content->record_id]['id'] = $content->record_id;
						$records[$page_type][$content->record_id]['name'] = $content->title;
					}
				}
				
			}
			
			$data['records'] = $records;
			$data['chatbot_api'] = $this->query_model->getbySpecific('tbl_dojo_ai_api', 'id', 1);
			
			$this->load->view("admin/chatbot/index", $data);
			
		}else{
			redirect("admin/login");
		}
		
	}
	
public function all_contents(){
	
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['item_types'] = array('program_cat'=>'Programs','trial_offer_cat'=>'Trial Offers','location'=>'Locations','custom_contents'=>'Others');
			
			foreach($data['item_types'] as $item_type => $item_name){
				
				$data['records'][$item_type] = $this->get_chatbot_all_contents($item_type);
				
			}
			
			$this->db->select('embedding');
			$this->db->where('page_type','homepage');
			$embedding_exists = $this->query_model->getBySpecific('chatbot_content','record_type','custom_contents');
			$data['is_embedding_exists'] = (isset($embedding_exists[0]->embedding) && !empty($embedding_exists[0]->embedding)) ? 1 : 0;
			
			$this->load->view("admin/chatbot/all_contents", $data);
			
		}else{
			redirect("admin/login");
		}
}


public function get_chatbot_all_contents($item_type){
	
		$customContentArr = array();
		
		$this->db->select(array('record_id','title'));
		if($item_type == "custom_contents"){
			$this->db->where_not_in('page_type', array('custom-1', 'custom-2', 'custom-3'));
		}
		$this->db->where('published',1);
		$contents = $this->query_model->getBySpecific('chatbot_content','record_type',$item_type);
		
		if(!empty($contents)){
			foreach($contents as $content){
				
				$customContentArr[$content->record_id]['id'] = $content->record_id;
				$customContentArr[$content->record_id]['name'] = $content->title;
				
				if($item_type == "program_cat"){
					
					$this->db->select(array('record_id','title'));
					$this->db->where('published',1);
					$this->db->where('cat_id',$content->record_id);
					$program_contents = $this->query_model->getBySpecific('chatbot_content','record_type','program');
					
					$programs = array();
					if(!empty($program_contents)){
						$customContentArr[$content->record_id]['child_key'] = 'program';
						foreach($program_contents as $program_content){
							$programs[$program_content->record_id]['id'] = $program_content->record_id;
							$programs[$program_content->record_id]['name'] = $program_content->title;
						}
					}
					$customContentArr[$content->record_id]['program'] = $programs;
				}
				
			}
		}
		
		return $customContentArr;
	}
	

public function auto_generate_embedding(){
	
	$this->db->where('id',1);
	$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
	$is_multi_location = $multiLocation[0]->field_value;
	
	$this->custom_functions_model->get_program_cat_data_embedding(); //update automatically
	
	$this->custom_functions_model->get_programs_data_embedding(); //update automatically
	
	$this->custom_functions_model->get_trial_offer_data_embedding(); //update automatically
	
	$this->custom_functions_model->get_location_data_embedding($is_multi_location); //update automatically//
	
	$this->custom_functions_model->get_homepage_data_embedding(); //update automatically
	
	$this->custom_functions_model->get_aboutpage_data_embedding($is_multi_location);
	
	$this->custom_functions_model->get_website_info_data_embedding($is_multi_location); //update automatically
	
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
	
	
	
	/*public function get_other_custom_contents(){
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
	}*/
	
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
			$page_type = (isset($_POST['page_type']) && !empty($_POST['page_type'])) ? $_POST['page_type'] : '';
			
				
			$records = array();
			$records['custom_extra_prompt'] = "";
			
			$records['record_type'] = $record_type;
			$records['record_id'] = $record_id;
			$records['page_type'] = $page_type;
			
			$this->db->where("record_id", $record_id);
			$this->db->where("record_type", $record_type);
			if(!empty($page_type) && $record_type == "custom_contents"){
				$this->db->where("page_type", $page_type);
			}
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
			
			$page_type = (isset($searcharray['page_type']) && !empty($searcharray['page_type'])) ? $searcharray['page_type'] : '';
			$record_type = isset($searcharray['record_type']) ? $searcharray['record_type'] : '';
			
			$record_id = isset($searcharray['record_id']) ? $searcharray['record_id'] : '';
			$record_id = ($record_type == "custom_contents" && empty($record_id)) ? time() : $record_id;
			
			$id = isset($searcharray['id']) ? $searcharray['id'] : '';
			
			if(!empty($record_type) && !empty($record_id)){
				
				$updateData = array();
				$updateData['title'] = isset($searcharray['title']) ? $this->custom_functions_model->get_replaced_data($this->custom_functions_model->get_plain_text($searcharray['title'])) : '';
				$updateData['short_description'] = isset($searcharray['short_description']) ? $this->custom_functions_model->get_replaced_data($this->custom_functions_model->get_plain_text($searcharray['short_description'])) : '';
				$updateData['extra_prompt'] = isset($searcharray['extra_prompt']) ? $this->custom_functions_model->get_replaced_data($this->custom_functions_model->get_plain_text($searcharray['extra_prompt'])) : '';
				$updateData['page_type'] = $page_type;
				
				
				$this->db->where("record_id", $record_id);
				$this->db->where("record_type", $record_type);
				if(!empty($page_type) && $record_type == "custom_contents"){
					$this->db->where("page_type", $page_type);
				}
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
				
				/*$embedding_data = $this->chabot_content_embedding($updateData['content']);
				if (!empty($embedding_data)) {
					$embedding_json = json_encode($embedding_data);
				}*/
				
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
				
				$this->custom_functions_model->chabot_content_embedding($insert_id);
				
				$result['res'] = 1;
				$result['id'] = $insert_id;
				$result['record_type'] = $record_type;
				$result['record_id'] = $record_id;
				$result['title'] = $updateData['title'];
				$result['page_type'] = $page_type;
				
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

public function chats(){
	
	$data['chatbot_users'] = $this->db->query("SELECT cu.id, cu.email, cu.name, cu.ip_address, cum.latest_message_time, cum.unread_count AS unread_msgs FROM chatbot_users cu JOIN ( SELECT user_id, MAX(created) AS latest_message_time, COUNT(CASE WHEN is_read_msg = 0 THEN 1 END) AS unread_count FROM chatbot_user_messages GROUP BY user_id ) cum ON cu.id = cum.user_id ORDER BY cum.latest_message_time DESC ")->result();
	//echo '<pre>data'; print_r($data); die;
	$this->load->view('admin/chatbot/chats',$data);
}

public function get_single_user_chats(){
	
		
		$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if(isset($_POST['action']) && $_POST['action'] == "get_user_msgs" ){
				
				$user_id = (isset($_POST['user_id']) && !empty($_POST['user_id'])) ? $_POST['user_id'] : '';
				$user_number = (isset($_POST['user_number']) && !empty($_POST['user_number'])) ? $_POST['user_number'] : '';
				
				if(!empty($user_id)){
					
					$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
					$is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
					
					if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){
						//$right_side_redirect_url = array('right_side_redirect_url' => $user_number);
						//$this->session->set_userdata($right_side_redirect_url);
					}
					
				
					$this->db->set('is_read_msg',1);
					$this->db->where('user_id',$user_id);
					$this->db->update('chatbot_user_messages');
					
					$this->db->where("id", $user_id);
					$detail = $this->query_model->getbyTable('chatbot_users');
					if(!empty($detail)){
						$data['user_detail'] = $detail[0];
						
						$this->db->order_by('created','asc');
						$this->db->select(array('user_id','message','sender_by','created'));
						$data['messages'] = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$user_id);
						
					}
					
					$this->load->view('admin/chatbot/ajax_single_user_chats', $data);
					
				}
			}
		}
}



public function get_chatbot_user_records(){
	
	$contacts = $this->db->query("SELECT cu.id, cu.email, cu.name, cu.ip_address, cum.latest_message_time, cum.unread_count AS unread_msgs FROM chatbot_users cu JOIN ( SELECT user_id, MAX(created) AS latest_message_time, COUNT(CASE WHEN is_read_msg = 0 THEN 1 END) AS unread_count FROM chatbot_user_messages GROUP BY user_id ) cum ON cu.id = cum.user_id ORDER BY cum.latest_message_time DESC ")->result();
	
	$result = array();
	$result['response'] = 0;
	if(!empty($contacts)){
		
		foreach($contacts as $contact){
			
			if($contact->unread_msgs > 0){
				$result['record'][$contact->id]['id'] = $contact->id;
				$result['record'][$contact->id]['total_msgs'] = $contact->unread_msgs;
				$result['record'][$contact->id]['last_updated_date'] = $this->query_model->getTimeAgo($contact->latest_message_time);
				
			}
		}
	}
	
	if(isset($result['record']) && !empty($result['record'])){
		$result['response'] = 1;
	
	}
	
	$current_user_id = (isset($_POST['current_user_id']) && !empty($_POST['current_user_id'])) ? $_POST['current_user_id'] : '';
	
	$this->db->limit(1);
	$this->db->order_by('created','desc');
	$this->db->select('created');
	$current_user_record = $this->query_model->getBySpecific('chatbot_user_messages','user_id',$current_user_id);
	
	$result['current_user_last_updated_date'] = !empty($current_user_record) ? $current_user_record[0]->created : '';
	
	echo json_encode($result); die;
	
}


public function ajax_delete_chatbot_user(){
	$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			$result = 0;
			parse_str($_POST['formData'], $searcharray);
		
			$user_id = isset($searcharray['delete-item-id']) ? $searcharray['delete-item-id'] : 0;
			
			if(!empty($user_id)){
				
				$this->db->select('id');
				$user_detail = $this->query_model->getBySpecific('chatbot_users','id',$user_id);
				
				if(!empty($user_detail)){
					
					$this->db->where('user_id', $user_id);
					$this->db->delete('chatbot_user_messages');
					
					$result = 1;
					
				}
			}
			
			echo $result; die;
			
		}else{
			redirect("admin/login");
		}
		
}


public function update_chatbot_typing_name(){
	if(isset($_POST['update'])){
			
			$updateData = array();
			$updateData['chatbot_name']  = isset($_POST['chatbot_name'])?$_POST['chatbot_name']:'';
		
			$this->query_model->update('tbl_dojo_ai_api', 1, $updateData);
			
			redirect('admin/chatbot');
		}
}

}