<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Appointment_calendar extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model("sparkpost_mail_model");
		$this->load->model("nylas_calendar_model");
		$this->load->model("elastic_mail_model");
		
	}
	
	public function index()
	{ 
		$is_logged_in = $this->session->userdata('is_logged_in');
			if(!empty($is_logged_in) && $is_logged_in == true)
			{ 
				$data['title'] = "Dojo Appointment Scheduler";
				$data['link_type'] = "appointment_calendar";
				$data['user_level']=$this->session->userdata['user_level'];
				
				
				$this->db->where('id',1);
				$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
				
				$appointment_calendar_api = $this->query_model->appointment_calendar_api();
				
				$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
				$dojo_calendar_api = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
				
				$allContacts = array();
				$show_multi_nylas = 1;
				$data['selected_location_id'] = (isset($_GET['location']) && !empty($_GET['location'])) ? $_GET['location'] : '';
				
				$data['nylas_calendar_api'] = $nylas_calendar_api[0];
				$data['dojo_calendar_api'] = $dojo_calendar_api[0];
				
				if($appointment_calendar_api['type'] == 1){
					
					if($appointment_calendar_api['multi_calendar_check'] == 1 && $data['multi_location'][0]->field_value == 1){
						
						$show_multi_nylas = !empty($data['selected_location_id']) ? 1 : 0;
						
						$allContacts = $this->query_model->getNylasMultiLocations();
						
						
					}
					
					$data['allContacts'] = $allContacts;
					
					//$data['nylas_embed_calendars'] = $this->query_model->getbyTable('tbl_nylas_embed_calendars');
					
					$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($data['selected_location_id']);
					$data['multi_nylas_result'] = $multi_nylas_result;
					
					$this->db->select(array('id','event_id','participant_name','participant_email','participant_phone','event_title','start_time','end_time','event_status','created','edit_hash'));
					$this->db->order_by('created','desc');
					if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
						$this->db->where('location_id',$multi_nylas_result['location_id']);
					}else{
						$this->db->where('location_id',0);
					}
					$this->db->where('calendar_api',$appointment_calendar_api['calendar_api']);
					$data['nylas_events'] = $this->query_model->getbySpecific('tbl_nylas_calendar_events','is_delete',0);
					
					
					
					$this->db->select(array('id','title','slug','location_id','created'));
					$this->db->order_by('created','desc');
					if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
						$this->db->where('location_id',$multi_nylas_result['location_id']);
					}else{
						$this->db->where('location_id',0);
					}
					$data['dojo_calendar_schedulers'] = $this->query_model->getbyTable('tbl_dojo_calendar_schedulers');
					
					
				}
				
				$data['show_multi_nylas'] = $show_multi_nylas;
				
				$this->db->select(array('country_code','timezone'));
				$data['site_setting'] = $this->query_model->getBySpecific('tblsite','id',1);
				//echo '<pre>'; print_r($data['site_setting']); die;
				
				
				$data['googleCalendarApi'] = $this->custom_functions_model->getGoogleCalendarCredentials();
				
				if($data['googleCalendarApi']['res'] == 1){
					$data['googleAuth'] = $this->google_oauth_login();
				}
				//echo '<pre>data'; print_R($data); die;
				$this->load->view('admin/appointment_calendar_index', $data);	
			}else{
				redirect("admin/login");
			}
	}


public function google_oauth_login(){
	
	require_once 'vendor/google_autoload.php';
	
	
	$calendarCredentials = $this->custom_functions_model->getGoogleCalendarCredentials();
	$CREDENTIALS_PATH = $calendarCredentials['credentials_file_path'];
	$TOKEN_PATH = $calendarCredentials['token_file_path'];
	$redirect_uri = $calendarCredentials['redirect_uri'];
	
	$result = array();
	$result['res'] = 0;
	$result['authorize_url'] = "";
	$result['response'] = "";
	
	// Create client
	$client = new Google_Client();
	$client->setAuthConfig($CREDENTIALS_PATH);
	$client->setRedirectUri($redirect_uri); // अपना callback यहाँ रखें
	$client->addScope(Google_Service_Calendar::CALENDAR);
	$client->addScope("https://www.googleapis.com/auth/userinfo.email");
	$client->addScope("https://www.googleapis.com/auth/userinfo.profile");
	$client->setAccessType('offline'); // refresh token पाने के लिए
	$client->setPrompt('consent');     // refresh token दोबारा मिले इसलिए consent ज़रूरी

	// Load previously saved token, अगर मौजूद हो तो सेट करें
	if (file_exists($TOKEN_PATH)  && filesize($TOKEN_PATH) > 0) {
		$accessToken = json_decode(file_get_contents($TOKEN_PATH), true);
		
		$client->setAccessToken($accessToken);
		$result['res'] = 1;
		
		// अगर expired हो तो refresh token से नया लें
		if ($client->isAccessTokenExpired()) {
			
			if ($client->getRefreshToken()) {
				$client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
				
				file_put_contents($TOKEN_PATH, json_encode($client->getAccessToken()));
				$result['response'] = 'logged_in';
			} else {
				
				$result['authorize_url'] =  filter_var($client->createAuthUrl(), FILTER_SANITIZE_URL);
				// refresh token नहीं है — फिर से authorize कराएँ
				//header('Location: ' . filter_var($client->createAuthUrl(), FILTER_SANITIZE_URL));
				//exit;
			}
		}else{
			$result['response'] = 'logged_in';
		}
		
		
	} else { 
		$result['res'] = 1;
		// no token yet -> redirect to consent screen
		$authUrl = $client->createAuthUrl();
		$result['authorize_url'] =  $authUrl;
		//echo "<a href='" . htmlspecialchars($authUrl) . "'>Connect your Google Calendar</a>";
		//exit;
	}
	//echo '<pre>result'; print_r($result); die;
	return $result;

}

public function google_calendar_login_response(){
	
	require_once 'vendor/google_autoload.php';
	
	
	$calendarCredentials = $this->custom_functions_model->getGoogleCalendarCredentials();
	$CREDENTIALS_PATH = $calendarCredentials['credentials_file_path'];
	$TOKEN_PATH = $calendarCredentials['token_file_path'];
	$redirect_uri = $calendarCredentials['redirect_uri'];

	$client = new Google_Client();
	$client->setAuthConfig($CREDENTIALS_PATH);
	$client->setRedirectUri($redirect_uri);
	//$client->addScope(Google_Service_Calendar::CALENDAR);
	$client->addScope(Google_Service_Calendar::CALENDAR);
	$client->addScope("https://www.googleapis.com/auth/userinfo.email");
	$client->addScope("https://www.googleapis.com/auth/userinfo.profile");

	$client->setAccessType('offline');
	$client->setPrompt('consent');
	$client->setApprovalPrompt('force');
	//echo '<pre>_GET'; print_r($_GET); die;
	if (!isset($_GET['code'])) {
		// no code - redirect to auth
		$authUrl = $client->createAuthUrl();
		/*echo filter_var($authUrl, FILTER_SANITIZE_URL); die;
		header('Location: ' . filter_var($authUrl, FILTER_SANITIZE_URL)); 
		exit;*/
		redirect(filter_var($authUrl, FILTER_SANITIZE_URL));
	} else {
		// exchange authorization code for tokens
		$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);
		//echo '<pre>token'; print_r($token);
		/*if (array_key_exists('error', $token)) {
			echo "Error fetching token: " . htmlspecialchars(json_encode($token));
			//exit;
		}*/
		
		if (isset($token['error']) && $token['error']) {
			echo "Error fetching token: " . htmlspecialchars(json_encode($token));
			exit;
		}
		
		
		// Save token to file (secure location, dono owner-only)
		//file_put_contents($TOKEN_PATH, json_encode($token));
		file_put_contents($TOKEN_PATH, json_encode($token));
		//echo '<pre>TOKEN_PATH'; print_r($TOKEN_PATH); 
		
		 $client->setAccessToken($token);

        // Fetch user email & profile
        $oauth2 = new Google_Service_Oauth2($client);
        $userInfo = $oauth2->userinfo->get();

        $userEmail = $userInfo->email;
		
		if($calendarCredentials['calendar_email_id'] != $userEmail){
			 $this->google_force_logout($TOKEN_PATH, base_url().'admin/appointment-calendar/index');
		}
		//die('asdf');
		// Redirect back to main page
		redirect("admin/appointment-calendar/index");
	}
}	

private function google_force_logout($TOKEN_PATH, $redirect_uri)
{
    // Delete saved token
    if(file_exists($TOKEN_PATH)){
        unlink($TOKEN_PATH);
    }

    redirect($redirect_uri);
	
    exit;
}



public function embed_appointment_scheduler()
	{  
		$is_logged_in = $this->session->userdata('is_logged_in');
			if(!empty($is_logged_in) && $is_logged_in == true)
			{ 
				$data['title'] = "Embed Appointment Scheduler";
				$data['link_type'] = "appointment_calendar";
				$data['user_level']=$this->session->userdata['user_level'];
				
				$this->db->where('id',1);
				$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
				
				$appointment_calendar_api = $this->query_model->appointment_calendar_api();
				
				$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
				$dojo_calendar_api = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
				
				$allContacts = array();
				$show_multi_nylas = 1;
				$data['selected_location_id'] = (isset($_GET['location']) && !empty($_GET['location'])) ? $_GET['location'] : '';
				
				$access_tokens = array();
				//if(!empty($nylas_calendar_api)){
				
				$data['nylas_calendar_api'] = $nylas_calendar_api[0];
				$data['dojo_calendar_api'] = $dojo_calendar_api[0];
				
					if($appointment_calendar_api['type'] == 1){
						if($appointment_calendar_api['multi_calendar_check'] == 1){
							
							$show_multi_nylas = !empty($data['selected_location_id']) ? 1 : 0;
							
							$allContacts = $this->query_model->getNylasMultiLocations();
							
							if(!empty($allContacts) && $appointment_calendar_api['calendar_api'] == "nylas_calendar"){
								foreach($allContacts as $contact){ 
									$access_tokens[$contact->nylas_calendar_access_token] = $contact->name;
								}
							}
						}else{
							
							/*$this->db->select(array('id','nylas_calendar_calendar_id','name'));
							$allContacts = $this->query_model->getbySpecific("tblcontact",'main_location',1);*/
							
							if(!empty($nylas_calendar_api[0]->access_token) && $appointment_calendar_api['calendar_api'] == "nylas_calendar"){
								$access_tokens[$nylas_calendar_api[0]->access_token] = 'main_api'; 
							}
							
						}
						
						
						$schedulingPages = array();
						if(!empty($access_tokens) && $appointment_calendar_api['calendar_api'] == "nylas_calendar"){
							$scheduling_pages_data = $this->nylas_calendar_model->getNylasSchedulingPages($access_tokens,$nylas_calendar_api[0]);
							
							
							if(!empty($scheduling_pages_data)){
								foreach($scheduling_pages_data as $scheduling_pages){
									foreach($scheduling_pages as $scheduling_page){
										$schedulingPages[$scheduling_page['id']] = $scheduling_page;
									}
								}
							}
							
						}
						
						$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($data['selected_location_id']);
						
						if($appointment_calendar_api['calendar_api'] == "dojo_calendar"){
							
							//$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($data['selected_location_id']);
							
							$this->db->select(array('id','title','slug'));
							$this->db->order_by('created','desc');
							if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
								$this->db->where('location_id',$multi_nylas_result['location_id']);
							}else{
								$this->db->where('location_id',0);
							}
							$scheduling_pages_data = $this->query_model->getbyTable('tbl_dojo_calendar_schedulers');
							
							//$schedulingPages = array();
							if(!empty($scheduling_pages_data)){
								foreach($scheduling_pages_data as $scheduling_page){
									$schedulingPages[$scheduling_page->id]['id'] = $scheduling_page->id;
									$schedulingPages[$scheduling_page->id]['name'] = $scheduling_page->title;
									$schedulingPages[$scheduling_page->id]['slug'] = $scheduling_page->slug;
								}
							}
							
							//echo '<pre>scheduling_pages_data'; print_r($scheduling_pages_data); die;
						}
						
						$data['schedulingPages'] = $schedulingPages;
						//echo '<pre>'; print_r($data['schedulingPages']); die;
						
						$data['allContacts'] = $allContacts;
						$data['show_multi_nylas'] = $show_multi_nylas;
						
						
						
						if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
							$this->db->where('location_id',$multi_nylas_result['location_id']);
						}else{
							$this->db->where('location_id',0);
						}
						$this->db->where('calendar_api',$appointment_calendar_api['calendar_api']);
						$data['nylas_embed_calendars'] = $this->query_model->getbyTable('tbl_nylas_embed_calendars');
						
						/*$this->db->select(array('id','event_id','participant_name','participant_email','event_title','start_time','end_time','event_status','created'));
						$this->db->order_by('created','desc');
						$nylas_events = $this->query_model->getbySpecific('tbl_nylas_calendar_events','is_delete',0);
						
						$data['nylas_events'] = $nylas_events;*/
						
					}
				//}
				
				//$data['PagesLists'] =  $this->getAllTrailOfferPagesForAddCode();
				
				//echo '<pre>allContacts'; print_r($allContacts); die;
				$this->load->view('admin/appointment_embed_scheduler', $data);	
			}else{
				redirect("admin/login");
			}
	}
	
public function ajax_full_alternate_popup(){
		
		if(isset($_POST['action_type']) && !empty($_POST['action_type'])){
			$selected_page_url = "";
			$records = array();
			$records['detail'] = array();
			$records['action_type'] = $_POST['action_type'];
			$records['item_id'] = $_POST['item_id'];
			$records['table_name'] = $_POST['table_name'];
			$records['form_type'] = $_POST['form_type'];
			
			if($records['action_type'] == "edit" && !empty($records['item_id'])){
				
				$this->db->where("id", $records['item_id']);
				$detail = $this->query_model->getbyTable($records['table_name']);
				if(!empty($detail)){
					
					$records['detail'] = $detail[0];
					$selected_page_url = trim($records['detail']->page_slug);
					
				}
			}
			
		
		
		$pagesLists = array();
		$pagesLists['ALL'] = 'ALL Thankyou Pages';
		$trial_pages = $this->getAllTrailOfferPagesForAddCode();
		
		if(!empty($trial_pages['pages'])){
			foreach($trial_pages['pages'] as $k => $val){
				$pagesLists[$k] = $val;
			}
		}
		
		
		
		//echo '<pre>pagesLists'; print_r($pagesLists);
		$this->db->where('id',1);
		$records['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
		$appointment_calendar_api = $this->query_model->appointment_calendar_api();
		
		
		if($appointment_calendar_api['type'] == 1){
			if($records['action_type'] == "add"){
				$used_pages = array();
				$app_selected_location_id = (isset($_POST['selected_location_id']) && !empty($_POST['selected_location_id'])) ? $_POST['selected_location_id'] : '';
				$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($app_selected_location_id);
				if($appointment_calendar_api['multi_calendar_check'] == 1 && $multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
					
					$this->db->select(array('id','page_slug'));
					$this->db->where('calendar_api',$appointment_calendar_api['calendar_api']);
					$used_pages = $this->query_model->getBySpecific('tbl_nylas_embed_calendars','location_id',$multi_nylas_result['location_id']);
					
				}else{
					$this->db->select(array('id','page_slug'));
					$this->db->where('calendar_api',$appointment_calendar_api['calendar_api']);
					$used_pages = $this->query_model->getBySpecific('tbl_nylas_embed_calendars','location_id',0);
				}
			
				
				if(!empty($used_pages)){
					foreach($used_pages as $used_page){
						if(array_key_exists($used_page->page_slug,$pagesLists)){
							unset($pagesLists[$used_page->page_slug]);
						}
					}
				}
				
			}elseif($records['action_type'] == "edit" && isset($records['detail']->page_slug) && !empty($records['detail']->page_slug)){
				foreach($pagesLists as $key => $pages_list){
					if($records['detail']->page_slug != $key){
						unset($pagesLists[$key]);
					}
				}
			}
		}
		
		
		
		$nylas_calendar_api = $this->query_model->getbySpecific('tbl_nylas_calendar_api', 'id', 1);
		$dojo_calendar_api = $this->query_model->getbySpecific('tbl_dojo_calendar_api', 'id', 1);
		
		$records['nylas_calendar_api'] = $nylas_calendar_api[0];
		$records['dojo_calendar_api'] = $dojo_calendar_api[0];
		
		
		
		$records['PagesLists'] =  $pagesLists;
		
		$allContacts = array();
		//if(!empty($nylas_calendar_api)){
			
			//$records['nylas_calendar_api'] = $nylas_calendar_api[0];
			
			$records['selected_location_id'] = (isset($_POST['selected_location_id']) && !empty($_POST['selected_location_id'])) ? $_POST['selected_location_id'] : '';
			
			$access_tokens = array();
			if($appointment_calendar_api['type'] == 1){
				if($appointment_calendar_api['multi_calendar_check'] == 1){
					
					/*$this->db->order_by("pos", "ASC");
					$this->db->select(array('id','name','nylas_calendar_access_token'));
					$this->db->where('nylas_calendar_access_token !=','');
					$allContacts = $this->query_model->getbySpecific("tblcontact",'published',1);*/
					
					$allContacts = $this->query_model->getNylasMultiLocations($records['selected_location_id']);
					
					if(!empty($allContacts)  && $appointment_calendar_api['calendar_api'] == "nylas_calendar"){
						foreach($allContacts as $contact){
							$access_tokens[$contact->nylas_calendar_access_token] = $contact->name;
						}
					}
				}else{
					
					if(!empty($nylas_calendar_api[0]->access_token) && $appointment_calendar_api['calendar_api'] == "nylas_calendar"){
						$access_tokens[$nylas_calendar_api[0]->access_token] = 'main_api'; 
					}
				}
			}
			
			$schedulingPages = array();
			
			if(!empty($access_tokens) && $appointment_calendar_api['calendar_api'] == "nylas_calendar"){
				
				$scheduling_pages_data = $this->nylas_calendar_model->getNylasSchedulingPages($access_tokens,$records['nylas_calendar_api']);
				
				if(!empty($scheduling_pages_data)){
					foreach($scheduling_pages_data as $scheduling_pages){
						foreach($scheduling_pages as $scheduling_page){
							$schedulingPages[$scheduling_page['id']] = $scheduling_page;
						}
					}
				}
				
				
			}
			
			
			$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($records['selected_location_id']);
			
			if($appointment_calendar_api['calendar_api'] == "dojo_calendar"){
				
				
				$this->db->select(array('id','title','slug'));
				$this->db->order_by('created','desc');
				if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
					$this->db->where('location_id',$multi_nylas_result['location_id']);
				}else{
					$this->db->where('location_id',0);
				}
				$scheduling_pages_data = $this->query_model->getbyTable('tbl_dojo_calendar_schedulers');
				
				//$schedulingPages = array();
				if(!empty($scheduling_pages_data)){
					foreach($scheduling_pages_data as $scheduling_page){
						$schedulingPages[$scheduling_page->id]['id'] = $scheduling_page->id;
						$schedulingPages[$scheduling_page->id]['name'] = $scheduling_page->title;
						$schedulingPages[$scheduling_page->id]['slug'] = $scheduling_page->slug;
					}
				}
				
				//echo '<pre>scheduling_pages_data'; print_r($scheduling_pages_data); die;
			}
			
			$records['schedulingPages'] = $schedulingPages;
			$records['appointment_calendar'] = $appointment_calendar_api;
			
			//echo '<pre>schedulingPages'; print_r($schedulingPages); die;
		//}
		
		
		$records['location_id'] = ($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])) ? $multi_nylas_result['location_id'] : 0;
		$programs = array();
		if(!empty($selected_page_url)){
			$selected_trial_offer_id = (isset($trial_pages['urls'][$selected_page_url]) && !empty($trial_pages['urls'][$selected_page_url])) ? $trial_pages['urls'][$selected_page_url] : '';
			
			$location_id = ($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])) ? $multi_nylas_result['location_id'] : 0;
			$programs = $this->get_program_list_by_filter($selected_trial_offer_id,$location_id,'edit');
		}
		
		$records['programsArr'] = $programs;
			
			/*$this->db->select(array('id','program','category'));
			$programs_list = $this->query_model->getbySpecific('tblprogram', 'published', 1);
			$programsArr = array();
			if(!empty($programs_list)){
				foreach($programs_list as $program){
					$category_id = $program->category;
					
					$this->db->select(array('cat_id','cat_name'));
					$cat_detail = $this->query_model->getbySpecific('tblcategory', 'cat_id', $category_id);
					
					$programsArr[$category_id]['cat_name'] = !empty($cat_detail) ? $cat_detail[0]->cat_name : '';
					$programsArr[$category_id]['program'][$program->id] = $program->program;
					
					
				}
			}
			$records['programsArr'] = $programsArr;*/
			
			$this->load->view("admin/ajax_nylas_embed_calendar_form", $records);
		}
	}
	

	public function ajax_save_full_alternate_row(){
		
		parse_str($_POST['formData'], $searcharray);
		
		$result = array();
		$result['res'] = 0;
		if(isset($searcharray['update'])){
			//echo '<pre>searcharray'; print_r($searcharray); die;
			$appointment_calendar_api = $this->query_model->appointment_calendar_api();
			
				
				$item_id = isset($searcharray['item_id']) ? $searcharray['item_id'] : '';
				$table_name = isset($searcharray['table_name']) ? $searcharray['table_name'] : '';
				$form_type = isset($searcharray['form_type']) ? $searcharray['form_type'] : '';
				
				$postData = array();
				$postData['title'] = (isset($searcharray['title']) && !empty($searcharray['title'])) ? $searcharray['title'] : '';
				$postData['page_slug'] = (isset($searcharray['page_slug']) && !empty($searcharray['page_slug'])) ? $searcharray['page_slug'] : '';
				$postData['multi_calendar_allowed'] = (isset($searcharray['multi_calendar_allowed']) && !empty($searcharray['multi_calendar_allowed'])) ? $searcharray['multi_calendar_allowed'] : 0;
				$postData['exclude_programs'] = (isset($searcharray['exclude_programs']) && !empty($searcharray['exclude_programs'])) ? json_encode($searcharray['exclude_programs']) : null;
				
				$scheduling_page_name_lists = array();
				if($postData['multi_calendar_allowed'] == 1){
					$schedular_info = (isset($searcharray['schedular_info']) && !empty($searcharray['schedular_info'])) ? $searcharray['schedular_info'] : '';
					$schedularDataArr = array();
					if(!empty($schedular_info)){
						foreach($schedular_info as $key => $schedular){
							$single_schedular = explode('~',$schedular);
							$schedularDataArr[$key]['scheduling_page_id'] = $key;
							$schedularDataArr[$key]['scheduling_page_name'] = (isset($single_schedular[1]) && !empty($single_schedular[1])) ? $single_schedular[1] : '';
							$schedularDataArr[$key]['scheduling_page_slug'] =  (isset($single_schedular[2]) && !empty($single_schedular[2])) ? $single_schedular[2] : '';
							
							$scheduling_page_name_lists[] = (isset($single_schedular[1]) && !empty($single_schedular[1])) ? $single_schedular[1] : '';
						}
					}
					$postData['schedular_data'] = (isset($schedularDataArr) && !empty($schedularDataArr)) ? json_encode($schedularDataArr) : '';
					
				}else{
					$postData['scheduling_page_id'] = (isset($searcharray['scheduling_page_id']) && !empty($searcharray['scheduling_page_id'])) ? $searcharray['scheduling_page_id'] : '';
					$postData['scheduling_page_name'] = (isset($searcharray['scheduling_page_name']) && !empty($searcharray['scheduling_page_name'])) ? $searcharray['scheduling_page_name'] : '';
					$postData['scheduling_page_slug'] = (isset($searcharray['scheduling_page_slug']) && !empty($searcharray['scheduling_page_slug'])) ? $searcharray['scheduling_page_slug'] : '';
				}	
				
				$postData['location_id'] = (isset($searcharray['selected_location_id']) && !empty($searcharray['selected_location_id'])) ? $searcharray['selected_location_id'] : 0;
				$postData['calendar_api'] = $appointment_calendar_api['calendar_api'];
				
				
				if(!empty($item_id)){
					
					$this->query_model->updateData($table_name,'id',$item_id, $postData);
					$insert_id = $item_id;
					$result['form_action'] = 'edit';
				}else{
					$this->query_model->insertData($table_name, $postData);
					$insert_id = $this->db->insert_id();
					$result['form_action'] = 'add';
				}
				
				
				$result['res'] = 1;
				$result['id'] = $insert_id;
				$result['title'] = $postData['title'];
				if($postData['multi_calendar_allowed'] == 1){
					$result['scheduling_page_name'] =  !empty($scheduling_page_name_lists) ? implode(', ',$scheduling_page_name_lists) : '';
				}else{
					$result['scheduling_page_name'] =  $postData['scheduling_page_name'];
				}
				$result['form_type'] = $form_type;
				$result['table_name'] = $table_name;
				$result['page_slug'] = $postData['page_slug'];
				$result['photo_side'] = '';
					
				
			}
		echo json_encode($result); 	
	}
	
	
	
	

public function getMenuTrialOfferPages($id, $menu_id,$slug){
			
	 $results = $this->db->query("select * from tblmenupages where parent_id = '".$id."' AND slug = '".$slug."' AND menu_id = '".$menu_id."' ORDER BY sort_order ASC")->result_array();
	
	return $results;
	
}


	
	
public  function getAllTrailOfferPagesForAddCode(){
		
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		
		$allLocations = $this->query_model->getbyTable("tblcontact");
		
		$mainLocation = $this->query_model->getMainLocation("tblcontact");
		
		$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$trial_offer_slug = $trial_offer_slug[0];
		
		$start_trial_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
		$start_trial_slug = $start_trial_slug[0];
                
       
		
		//echo '<pre>'; print_r($student_section_slug); die;
		$pages = array();
		$urls = array();
		
		$add_url = '/';
		
		//$pages[$add_url.$start_trial_slug->slug] = $start_trial_slug->page_label;
				
				$tbl_onlinespecial_categories = $this->query_model->getTrialOffersCategoryTableName();
				$isUniqueSpecialOffer = $this->query_model->isUniqueSpecialOffer();
				
				$this->db->select(array('id','name','slug'));
				$this->db->order_by('pos', 'asc');
				$this->db->where("published", 1);
				if($isUniqueSpecialOffer == 1){
					$this->db->where("type", "trial_offer");
				}
				$trial_categories = $this->query_model->getbyTable("$tbl_onlinespecial_categories");
				
				if(!empty($trial_categories)){
					foreach($trial_categories as $trial_category){
						$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
						$this->db->select(array('id','offer_title','trial'));
						$this->db->order_by('pos', 'asc');
						$this->db->where("display_trial", 1);
						$trial_offers = $this->query_model->getBySpecific("$tblspecialoffer",'cat_id',$trial_category->id);
						//echo '<pre>trial_categories'; print_r($trial_categories); die;
						//$trial_cat_page_url = $start_trial_slug->slug.'/'.$trial_category->slug;
						//$pages[$add_url.$trial_cat_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name;
						
						
						if(!empty($trial_offers)){
							
							foreach($trial_offers as $trial_offer){
								if($trial_offer->trial == 1){
									$payment = $this->query_model->getByTable('tbl_payments');
									if(!empty($payment)){
										
										if($payment[0]->authorize_net_payment == 1 || $payment[0]->braintree_payment == 1 || $payment[0]->stripe_payment == 1 || $payment[0]->stripe_ideal_payment == 1 || $payment[0]->paypal_payment == 1 || $payment[0]->gocardless_payment == 1){
											$authorized_payment_page_url = $start_trial_slug->slug.'/'.$trial_category->slug.'/Paid-'.$trial_offer->id.'/thank-you';
											
											$pages[$add_url.$authorized_payment_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') PAID Thankyou Page';
											
											$urls[$add_url.$authorized_payment_page_url] = $trial_category->id;
										}
										
										
									}
								}else{
									
									$free_trial_page_url = $start_trial_slug->slug.'/'.$trial_category->slug.'/Free-'.$trial_offer->id.'/thank-you';
									$pages[$add_url.$free_trial_page_url] = $trial_offer_slug->page_label.'- '.$trial_category->name.' ('.$this->query_model->getMetaDescReplace($trial_offer->offer_title).') FREE Thankyou Page';
									
									$urls[$add_url.$free_trial_page_url] = $trial_category->id;
								}
							}
						}
						
						
						
						
					}
					
					
					foreach($trial_categories as $trial_category){
						$tblspecialoffer = $this->query_model->getTrialSpecialOffersTableName();
						$this->db->order_by('pos', 'asc');
						$this->db->where("display_trial", 1);
						$this->db->where("upsale", 1);
						$this->db->select(array('id','offer_title','display_trial','upsale'));
						$trialOffers = $this->query_model->getbySpecific("$tblspecialoffer", 'cat_id', $trial_category->id);
						
					if(!empty($trialOffers)){
						foreach($trialOffers as $trialOffer){
							
							$payment = $this->query_model->getByTable('tbl_payments');
							if(!empty($payment)){
								if($payment[0]->authorize_net_payment == 1 || $payment[0]->braintree_payment == 1 || $payment[0]->stripe_payment == 1 || $payment[0]->stripe_ideal_payment == 1 || $payment[0]->paypal_payment == 1){
									
									$tbl_onlinespecial_upsales = $this->query_model->getTrialOffersUpsellsTableName();
									$upsellDetail = $this->query_model->getbySpecific("$tbl_onlinespecial_upsales",'trial_offer_id',$trialOffer->id);
								
									if(!empty($upsellDetail)){
										$upsell_payment_page_url = $start_trial_slug->slug.'/'.$trial_category->slug.'/Trial-'.$trialOffer->id.'/Upsell/thank-you';
											
										$pages[$add_url.$upsell_payment_page_url] = 'Trial Offer- '.$trial_category->name.' ~ '.$this->query_model->getMetaDescReplace($trialOffer->offer_title).'<br> Upsell: '.$this->query_model->getMetaDescReplace($upsellDetail[0]->up_title);
										
										$urls[$add_url.$upsell_payment_page_url] = $trial_category->id;
									}
									
								}
							}
								
							}
						}
					}
					
				}
		
		$result = array();
		$result['pages'] = $pages;
		$result['urls'] = $urls;
		
		return $result;
}

public function flows(){
	
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');

		if(!empty($is_logged_in) && $is_logged_in == true){
			$data['title'] = 'Appointment SMS/Email Flows';
			$data['link_type'] = 'twilio_smsflow';
			$data['email_link_type'] = 'sparkpost_mail';
			
			$active_local_email = $this->query_model->is_active_local_email_autoresponder();
			$data['active_local_email'] = $active_local_email;
			
			$check_active_email_api = $this->query_model->checkActiveEmailApi();
			
			if(isset($check_active_email_api['active_api']) && ($check_active_email_api['active_api'] == "elastic_mail" || $check_active_email_api['active_api'] == "local_email")){
				$data['email_link_type'] = 'elasticemail';
			}
			
			
			$data['template_types'] = array();
			$sms_template_limit = $this->query_model->getTwilioSmsTemplateLimit();
			for($i = 1; $i <= $sms_template_limit; $i++){
				$data['template_types']['day_'.$i] = 'Day '.$i;
			}
			
			$data['calendar_template_types'] = array('sent_immediately'=>'Sent Immediately','before_24_hours'=>'Before 24 Hours', 'before_1_hour' => 'Before 1 Hour', 'cancel_event' => 'Cancel Event', 'reschedule_event' => 'Reschedule Event');
			
			$this->db->select('twilio_sms_flow_type');
			$data['twilio_chat_api'] = $this->query_model->getByTable('tbl_twilio_chat_api');
			
			
			$this->db->where('page_url','appointment_calendar_sms');
			$this->db->where('sms_flow_type',$data['twilio_chat_api'][0]->twilio_sms_flow_type);
			$data['twilio_sms_flows'] = $this->query_model->getByTable('twilio_sms_flows');
			
			$this->db->select('twilio_sms_flow_type');
			$data['twilio_chat_api'] = $this->query_model->getByTable('tbl_twilio_chat_api');

			
			if(!empty($data['twilio_sms_flows'])){
				foreach($data['twilio_sms_flows'] as $twilio_sms_flow){
					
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
						
						$data['twilio_sms_templates']['other_templates'][$twilio_sms_flow->id] = $this->query_model->getbySpecific('tbl_twilio_sms_templates', 'sms_flow_id',$twilio_sms_flow->id);
						
						//echo '<pre>'; print_r($data['twilio_sms_templates']['other_templates'][$twilio_sms_flow->id]); die;
					}
					
					
				}
			}
			
			$sparkPostDetail = $this->query_model->getbySpecific('tbl_sparkpost_mail', 'id', 1);
			$elasticEmailDetail =  $this->query_model->getbySpecific('tbl_elastic_mail', 'id', 1);
			
			$flow_table_name = (isset($check_active_email_api['flow_table_name']) && !empty($check_active_email_api['flow_table_name'])) ? $check_active_email_api['flow_table_name'] : '';
			$template_table_name = (isset($check_active_email_api['template_table_name']) && !empty($check_active_email_api['template_table_name'])) ? $check_active_email_api['template_table_name'] : '';
			$data['active_api'] = (isset($check_active_email_api['active_api']) && !empty($check_active_email_api['active_api'])) ? $check_active_email_api['active_api'] : '';
			
			
			$data['flow_table_name'] = $flow_table_name;
			$data['template_table_name'] = $template_table_name;
			
			$this->db->where('is_calendar_flow',1);
			$data['sparkpost_mail_flows'] = $this->query_model->getByTable($flow_table_name);
			
			
			if(!empty($data['sparkpost_mail_flows'])){
				foreach($data['sparkpost_mail_flows'] as $sparkpost_flow){
					
					$this->db->order_by('template_type','ASC');
					$this->db->select(array('id','title','mail_flow_id','status','pos','created','template_id','template_type','send_email_time','calendar_template_type','email_channel_name'));
					$this->db->where('template_type !=','paid_trial_purchased');
					$this->db->where('template_type !=','free_trial_purchased');
					$this->db->where('template_type !=','cancel_event');
					$this->db->where('template_type !=','reschedule_event');
					$data['sparkpost_templates']['days_template'][$sparkpost_flow->id] = $this->query_model->getbySpecific($template_table_name, 'mail_flow_id',$sparkpost_flow->id);
					
					$this->db->order_by('pos','ASC');
					$this->db->select(array('id','title','mail_flow_id','status','pos','created','template_id','template_type','send_email_time','calendar_template_type','email_channel_name'));
					for($i = 1; $i<= 6; $i++){
						$this->db->where('template_type !=','day_'.$i);
					}
					//$this->db->where('template_type','paid_trial_purchased');
					//$this->db->or_where('template_type','free_trial_purchased');
					$data['sparkpost_templates']['paid_template'][$sparkpost_flow->id] = $this->query_model->getbySpecific($template_table_name, 'mail_flow_id',$sparkpost_flow->id);
					
				}
			}
			
			//echo '<pre>'; print_r($data); die;
			
			$this->db->select('id');
			$this->db->where('template_id','');
			$sparkpost_blank_templates = $this->query_model->getbyTable($template_table_name);
			
			if(!empty($sparkpost_blank_templates)){
				foreach($sparkpost_blank_templates as $sparkpost_blank_template){
					
					//$this->addTemplateToSparkPostApi($sparkpost_blank_template->id);
					
				}
			}
		
			if($sparkPostDetail[0]->type == 1){
				
				$requestData = array('search_url' =>'metrics/deliverability/template?from=2021-01-01T08:00&metrics=count_sent,count_unique_confirmed_opened,count_accepted,count_bounce,count_targeted,count_injected,count_rejected&limit=100&order_by=count_injected');
				$metrics_result = $this->sparkpost_mail_model->requestSparkPostApi('metrics_templates',$requestData);
				
				$data['metrics_records'] = array();
				if(isset($metrics_result['response']) && $metrics_result['response'] == 1){
					if(isset($metrics_result['records']) && !empty($metrics_result['records'])){
						foreach($metrics_result['records'] as $metrics){
							$data['metrics_records'][$metrics['template_id']] = $metrics;
						}
					}
				}
			}
			
			$data['trackingArr'] = array();
			if($elasticEmailDetail[0]->type == 1){
				$requestData = array('search'=>'all channels');
				$metrics_result = $this->elastic_mail_model->requestSparkPostApi('metrics_templates',$requestData);
				
				$trackingArr = array();
				if(!empty($metrics_result)){
					foreach($metrics_result as $result){
						$trackingArr[$result['channel_name']]['recipients'] = $result['recipients'];
						$trackingArr[$result['channel_name']]['email_total'] = $result['email_total'];
						$trackingArr[$result['channel_name']]['delivered'] = $result['delivered'];
						$trackingArr[$result['channel_name']]['bounced'] = $result['bounced'];
						$trackingArr[$result['channel_name']]['in_progress'] = $result['in_progress'];
						$trackingArr[$result['channel_name']]['opened'] = $result['opened'];
						$trackingArr[$result['channel_name']]['clicked'] = $result['clicked'];
						$trackingArr[$result['channel_name']]['not_delivered'] = $result['not_delivered'];
						
					}
				}
				$data['trackingArr'] = $trackingArr;
			}
			
		
			$this->load->view("admin/appointment_calendar_flows", $data);
		}
}

	public function ajax_request(){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');

		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
			
			if($action == "view_scheduler_form"){
				
				$this->db->select(array('title','country_code'));
				$site_setting_data = $this->query_model->getBySpecific('tblsite','id',1);
				$data['site_setting_data'] = $site_setting_data[0];
				$data['school_name'] = $site_setting_data[0]->title;
				
				$data['action_type'] = (isset($_POST['action_type']) && !empty($_POST['action_type'])) ? $_POST['action_type'] : 'add';
				$data['scheduler_id'] = (isset($_POST['scheduler_id']) && !empty($_POST['scheduler_id'])) ? $_POST['scheduler_id'] : 0;
				$data['location_id'] = (isset($_POST['location_id']) && !empty($_POST['location_id'])) ? $_POST['location_id'] : 0;
			
				
				$data['duration_types'] = array('minutes','hours');
				$data['durations_minutes'] = array(15,20,30,45,60,75,90);
				$data['durations_hours'] = range(1,23);
				
				
				$data['min_booking_notice_types'] =  array('hours','days');
				$data['min_booking_notice_hours'] =  range(0,23);
				$data['min_booking_notice_days'] =  range(0,30);
				
				$data['min_cancel_notice_types'] =  array('minutes','hours','days');
				$data['min_cancel_notice_minutes'] =  array(0,15,20,30,45,60,75,90);
				$data['min_cancel_notice_hours'] =  range(0,23);
				$data['min_cancel_notice_days'] =  range(0,30);
				
				$data['future_limit_types'] =  array('days','weeks','months');
				$data['future_limit_days'] =  range(1,30);
				$data['future_limit_weeks'] =  range(1,4);
				$data['future_limit_months'] =  range(1,2);
				
				$data['buffer_time_types'] =  array('minutes','hours');
				$data['buffer_time_minutes'] =  array(0,15,20,30,45,60,75,90);
				$data['buffer_time_hours'] =  range(0,23);
				
				$data['week_days'] = array('Sunday'=>'S','Monday'=>'M','Tuesday'=>'T','Wednesday'=>'W','Thursday'=>'T','Friday'=>'F','Saturday'=>'S');
				$data['working_days'] = array('Monday','Tuesday','Wednesday','Thursday','Friday');
				
				$data['countries'] =array("AU" => "Australia","GB" => "United Kingdom","US" => "United States","ES" => "Spain","IE" => "Ireland","CA" => "Canada","NL" => "Netherlands","SG" => "Singapore","FR" => "France","DE" => "Germany");
				if($_SERVER['HTTP_HOST'] == "localhost" || $_SERVER['HTTP_HOST'] == "dojoonlinemarketing.com"){
					$data['countries']['IN'] = "India";
				}
				
				$data['open_hours'] = array('1'=>'01','2'=>'02','3'=>'03','4'=>'04','5'=>'05','6'=>'06','7'=>'07','8'=>'08','9'=>'09','10'=>'10','11'=>'11','12'=>'12');
				$data['open_minutes'] = array('00','15','30','45');
				$data['open_times'] = array('AM','PM');
				
				$data['scheduler_detail'] = array();
				if($data['action_type'] == "edit" && !empty($data['scheduler_id'])){
					$scheduler_detail = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$data['scheduler_id']);
					$data['scheduler_detail'] = !empty($scheduler_detail) ? $scheduler_detail[0] : array();
					
					$data['scheduler_times'] = $this->query_model->getBySpecific('tbl_dojo_calendar_scheduler_times','scheduler_id',$data['scheduler_id']);
					
					$timezones = '';
					if(!empty($scheduler_detail)){
						$country_code = $scheduler_detail[0]->country_code;
						
						$timezones = DateTimeZone::listIdentifiers(DateTimeZone::PER_COUNTRY,$country_code);
						
					}
					
					$data['timezones'] = $timezones;
					
				}
				//echo '<pre>scheduler_detail'; print_r($data); die;
				$this->load->view("admin/ajax_dojo_scheduler_update_form", $data);
			
			
			}elseif($action == "view_schedulers"){
				$data['location_id'] = (isset($_POST['location_id']) && !empty($_POST['location_id'])) ? $_POST['location_id'] : 0;
				$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($data['location_id']);
				
				$this->db->select(array('id','title','slug','location_id','created','timezone','country_code','location','duration_type','duration'));
				$this->db->order_by('created','desc');
				if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
					$this->db->where('location_id',$multi_nylas_result['location_id']);
				}else{
					$this->db->where('location_id',0);
				}
				$data['dojo_calendar_schedulers'] = $this->query_model->getbyTable('tbl_dojo_calendar_schedulers');
			
				$this->load->view("admin/ajax_dojo_calendar_schedulers", $data);
			
			}elseif($action == "delete_schedular"){
				
				$scheduler_id = (isset($_POST['scheduler_id']) && !empty($_POST['scheduler_id'])) ? $_POST['scheduler_id'] : 0;
				if(!empty($scheduler_id)){
					$this->db->where("id", $scheduler_id);
					$this->db->delete("tbl_dojo_calendar_schedulers");
					
					$this->db->where("scheduler_id", $scheduler_id);
					$this->db->delete("tbl_dojo_calendar_scheduler_times");
				}
				
				$result['res'] = 1;
				echo json_encode($result); die;
				
			}elseif($action == "save_schedular"){
				
				$result = array();
				$result['res'] = 0;
				parse_str($_POST['formData'], $formData);
				
				$this->db->select(array('title','country_code','timezone'));
				$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
				
				$action_type = isset($formData['action_type']) ? $formData['action_type'] : 'add';
				$scheduler_id = isset($formData['scheduler_id']) ? $formData['scheduler_id'] : 0;
				
				$postData = array();
				$title =  (isset($formData['title']) && !empty($formData['title'])) ? $formData['title'] : 'Meeting with '.$site_setting[0]->title.' Appointment Scheduler';
				
				$postData['title'] = $title;
				
				$postData['country_code'] =  (isset($formData['country_code']) && !empty($formData['country_code'])) ? $formData['country_code'] : $site_setting[0]->country_code;
				$postData['timezone'] =  (isset($formData['timezone']) && !empty($formData['timezone'])) ? $formData['timezone'] : $site_setting[0]->timezone;
				
				
				$postData['location_id'] =  isset($formData['location_id']) ? $formData['location_id'] : 0;
				$postData['location_id'] =  isset($formData['location_id']) ? $formData['location_id'] : 0;
				$postData['location'] =  isset($formData['location']) ? $formData['location'] : '';
				$postData['duration_type'] =  isset($formData['duration_type']) ? $formData['duration_type'] : '';
				$postData['duration'] = ( isset($formData['duration'][$postData['duration_type']]) &&  !empty($formData['duration'][$postData['duration_type']])) ? $formData['duration'][$postData['duration_type']] : 0;
				
				$postData['min_booking_notice_type'] =  isset($formData['min_booking_notice_type']) ? $formData['min_booking_notice_type'] : '';
				$postData['min_booking_notice'] = ( isset($formData['min_booking_notice'][$postData['min_booking_notice_type']]) &&  !empty($formData['min_booking_notice'][$postData['min_booking_notice_type']])) ? $formData['min_booking_notice'][$postData['min_booking_notice_type']] : 0;
				
				$postData['min_cancel_notice_type'] =  isset($formData['min_cancel_notice_type']) ? $formData['min_cancel_notice_type'] : '';
				$postData['min_cancel_notice'] = ( isset($formData['min_cancel_notice'][$postData['min_cancel_notice_type']]) &&  !empty($formData['min_cancel_notice'][$postData['min_cancel_notice_type']])) ? $formData['min_cancel_notice'][$postData['min_cancel_notice_type']] : 0;
				
				$postData['future_limit_type'] =  isset($formData['future_limit_type']) ? $formData['future_limit_type'] : '';
				$postData['future_limit'] = ( isset($formData['future_limit'][$postData['future_limit_type']]) &&  !empty($formData['future_limit'][$postData['future_limit_type']])) ? $formData['future_limit'][$postData['future_limit_type']] : 0;
				
				$postData['buffer_time_type'] =  isset($formData['buffer_time_type']) ? $formData['buffer_time_type'] : '';
				$postData['buffer_time'] = ( isset($formData['buffer_time'][$postData['buffer_time_type']]) &&  !empty($formData['buffer_time'][$postData['buffer_time_type']])) ? $formData['buffer_time'][$postData['buffer_time_type']] : 0;
				
				$postData['cancellation_policy'] =  isset($formData['cancellation_policy']) ? $formData['cancellation_policy'] : '';
				$postData['attendee_capacity'] =  (isset($formData['attendee_capacity']) && $formData['attendee_capacity'] > 0) ? $formData['attendee_capacity'] : 1;
				
				$location_slug = '';
				$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($postData['location_id']);
				if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
					$this->db->select(array('id','name','slug'));
					$location_detail = $this->query_model->getBySpecific('tblcontact','id',$multi_nylas_result['location_id']);
					$location_slug = !empty($location_detail) ? '-'.slugify(trim($location_detail[0]->name)) : '';
				}
				
				$postData['slug'] = !empty($title) ? slugify($title.'-'.$postData['duration'].$postData['duration_type']).$location_slug : '';
				
				if($action_type == "add"){
					$postData['created'] = date('Y-m-d H:i:s');
					$postData['updated'] = date('Y-m-d H:i:s');
				}else{
					$postData['slug'] = (isset($formData['slug']) && !empty($formData['slug'])) ? $formData['slug'] : $postData['slug'];
				}
				
				
				if(!empty($postData['title'])){
					
					if($action_type == "edit"){
						
						$postData['updated'] = date('Y-m-d H:i:s');
						
						$this->query_model->update('tbl_dojo_calendar_schedulers', $scheduler_id, $postData);
						$result['res'] = 1;
						$result['action_type'] = $action_type;
					
					}elseif($action_type == "add"){
						
						$this->db->select('id');
						$this->db->where('location_id',$postData['location_id']);
						$slug_exit = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','slug',$postData['slug']);
						
						$postData['slug'] = !empty($slug_exit) ? $postData['slug'].'-'.substr(str_shuffle("0123456789"), 0, 3) : $postData['slug'];
						
						
						$this->query_model->insertData('tbl_dojo_calendar_schedulers',$postData);
						
						$scheduler_id = $this->db->insert_id();
						$result['res'] = 1;
						$result['action_type'] = $action_type;
					}
					
					if(isset($formData['opening_time']) && !empty($formData['opening_time'])){
						if($action_type == "edit"){
							$this->query_model->deletebySpecific('tbl_dojo_calendar_scheduler_times','scheduler_id',$scheduler_id);
						}
						foreach($formData['opening_time'] as $opening_time){
							
							$openingTimeArr = array();
							$openingTimeArr['days'] = (isset($opening_time['week_day']) && !empty($opening_time['week_day'])) ? serialize($opening_time['week_day']) : '';
							
							$start_time = $opening_time['start_time']['hours'].':'.$opening_time['start_time']['minutes'].' '.$opening_time['start_time']['type'];
							
							$openingTimeArr['start_time'] =  date('H:i',strtotime($start_time));
							
							$end_time = $opening_time['end_time']['hours'].':'.$opening_time['end_time']['minutes'].' '.$opening_time['end_time']['type'];
							
							$openingTimeArr['end_time'] =  date('H:i',strtotime($end_time));
							
							$openingTimeArr['scheduler_id'] = $scheduler_id;
							
							if(!empty($openingTimeArr['days'])){
								$this->query_model->insertData('tbl_dojo_calendar_scheduler_times',$openingTimeArr);
							}
						}
					}
					
					
					$schedular_data = $this->custom_functions_model->get_dojo_calendar_dates($scheduler_id);
					//echo '<pre>schedular_data'; print_r($schedular_data); die;
					$this->custom_functions_model->sync_schedular_slots_on_google_calendar($schedular_data);
					
				}else{
					$result['res'] = 0;
					$result['error'] = 'title_empty';
				}
				
				
				echo json_encode($result); die;
				
			}elseif($action == "check_overlapping_schedular_time"){
				$result = array();
				$result['res'] = 0;
				
				parse_str($_POST['formData'], $formData);
				
				date_default_timezone_set($formData['timezone']);
				
				if($formData['duration_type'] == "minutes"){ 
					$duration_minutes = $formData['duration'][$formData['duration_type']];
				}elseif($formData['duration_type'] == "hours"){
					$duration_minutes = $formData['duration'][$formData['duration_type']] * 60;
				}
				
				
				$week_days = array('Sunday'=>'S','Monday'=>'M','Tuesday'=>'T','Wednesday'=>'W','Thursday'=>'T','Friday'=>'F','Saturday'=>'S');
				$weekDaysArr = array();
				if(isset($formData['opening_time']) && !empty($formData['opening_time'])){
					$i = 0;
					foreach($formData['opening_time'] as $opening_time){
						if(isset($opening_time['week_day']) && !empty($opening_time['week_day'])){
							foreach($opening_time['week_day'] as $week_day){
								$weekDaysArr[$week_day][$i]['start_time'] = $opening_time['start_time']['hours'].':'.$opening_time['start_time']['minutes'].' '.$opening_time['start_time']['type'];;
								$weekDaysArr[$week_day][$i]['end_time'] = $opening_time['end_time']['hours'].':'.$opening_time['end_time']['minutes'].' '.$opening_time['end_time']['type'];
							}
							
						}
					$i++;
					}
					
					
					if(!empty($weekDaysArr) && !empty($duration_minutes)){
						$result['res'] = 1;
						$result['is_time_overlapping'] = 0;
						
						foreach($weekDaysArr as $key => $weekDay){
							if(count($weekDay) > 1){
								$schedularTimes = array();
								foreach($weekDay as $k => $week_time){
									$currentTimes = array();
									$range=range(strtotime($week_time['start_time']),strtotime($week_time['end_time']),$duration_minutes * 60);
									foreach($range as $time){
										
										$is_add_time = 1;
										$sch_time = date("H:i",$time);
										
										if(!empty($schedularTimes)){
											if(in_array($sch_time, $schedularTimes)){
												$result['is_time_overlapping'] = 1;
												$is_add_time = 0;
												break;
											}
										}
										if($is_add_time == 1){
											$schedularTimes[$sch_time] = $sch_time;
										}
										
									}
									
									
								}
							}
						}
					}
				}
				
				echo json_encode($result); die;
				
			}elseif($action == "get_programs_list"){
				
				$request_action = isset($_POST['request_action']) ? $_POST['request_action'] : '';
				$request_item_id = isset($_POST['request_item_id']) ? $_POST['request_item_id'] : '';
				$is_multi_calendar_allowed = isset($_POST['is_multi_calendar_allowed']) ? $_POST['is_multi_calendar_allowed'] : '';
				$selected_page_url = isset($_POST['schedular_page_slug']) ? trim($_POST['schedular_page_slug']) : '';
				$location_id = (isset($_POST['request_location_id']) && !empty($_POST['request_location_id'])) ? $_POST['request_location_id'] : 0;
				$scheduler_id = (isset($_POST['scheduler_id']) && !empty($_POST['scheduler_id'])) ? $_POST['scheduler_id'] : 0;
				
				$trial_pages = $this->getAllTrailOfferPagesForAddCode();
				
				$records = array();
				if($request_action == "edit" && !empty($request_item_id)){
				
					$this->db->where("id", $request_item_id);
					$detail = $this->query_model->getbyTable('tbl_nylas_embed_calendars');
					if(!empty($detail)){
						
						$records['detail'] = $detail[0];
					}
				}
				
				$multi_nylas_result = $this->query_model->nylasSingleOrMultiLocation($location_id);
				$programs = array();
				if(!empty($selected_page_url)){
					$selected_trial_offer_id = (isset($trial_pages['urls'][$selected_page_url]) && !empty($trial_pages['urls'][$selected_page_url])) ? $trial_pages['urls'][$selected_page_url] : '';
					
					$location_id = ($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])) ? $multi_nylas_result['location_id'] : 0;
					$programs = $this->get_program_list_by_filter($selected_trial_offer_id,$location_id,'change');
				}
				
				$records['programsArr'] = $programs;
				$records['is_multi_calendar_allowed'] = $is_multi_calendar_allowed;
				$records['scheduler_id'] = $scheduler_id;
				
				/*$records['appointment_calendar'] = $this->query_model->appointment_calendar_api();
				
				$schedulingPages = array();
				if($records['appointment_calendar']['calendar_api'] == "dojo_calendar"){
				
					
					$this->db->select(array('id','title','slug'));
					$this->db->order_by('created','desc');
					if($multi_nylas_result['is_multi_nylas'] == 1 && !empty($multi_nylas_result['location_id'])){
						$this->db->where('location_id',$multi_nylas_result['location_id']);
					}else{
						$this->db->where('location_id',0);
					}
					$scheduling_pages_data = $this->query_model->getbyTable('tbl_dojo_calendar_schedulers');
					
					if(!empty($scheduling_pages_data)){
						foreach($scheduling_pages_data as $scheduling_page){
							$schedulingPages[$scheduling_page->id]['id'] = $scheduling_page->id;
							$schedulingPages[$scheduling_page->id]['name'] = $scheduling_page->title;
							$schedulingPages[$scheduling_page->id]['slug'] = $scheduling_page->slug;
						}
					}
					
					//echo '<pre>scheduling_pages_data'; print_r($scheduling_pages_data); die;
				}
				$records['schedulingPages'] = $schedulingPages;*/
				//echo '<pre>records'; print_r($records); die;
				$this->load->view("admin/ajax_dojo_calendar_programs_list", $records);
				
			}elseif($action == "connect_with_google"){
				
				$result = array();
				$result['res'] = 0;
				
				$email_address = (isset($_POST['email']) && !empty($_POST['email'])) ? $_POST['email'] : '';
				
				if(!empty($email_address)){
					
					$this->db->where('id', 1);
					$this->db->update('tbl_dojo_calendar_api', ['google_email_address' => $email_address]);
					
					$result['res'] = 1;
				}
				
				
				echo json_encode($result); die;
				
			}
		}
	}
	
	

	public function get_program_list_by_filter($trial_offer_cat_id = "",$location_id = "",$action = "edit"){
		
		$this->db->where('id',1);
		$multi_location =  $this->query_model->getbyTable("tblconfigcalendar");
		$is_multi_location = $multi_location[0]->field_value;
		
		if($action == "change"){
			
		}
		$all_programs = array();
				
			if(isset($trial_offer_cat_id) && !empty($trial_offer_cat_id)){
				
					$allProgramsArr = array();
					$this->db->select("cat_id");
					$this->db->where('redirection_type',"trial_offer");
					$programCats = $this->query_model->getbySpecific('tblcategory', 'trial_offer_id', $trial_offer_cat_id);
					
					if(!empty($programCats)){
						foreach($programCats as $program_cat){
							
							$this->db->select(array("id",'buttonName','category','program','program_slug','redirection_type','trial_offer_id','connect_trial_offer_id','show_location_type','locations','ages'));
							$this->db->where('published',1);
							$programs = $this->query_model->getbySpecific('tblprogram', 'category', $program_cat->cat_id);
							
							if(!empty($programs)){
								foreach($programs as $program){
									$show_program = 0;
									
									if($program->connect_trial_offer_id == $trial_offer_cat_id){
											$show_program = 1;
									}
									
									if($show_program == 1){
										$allProgramsArr[$program->id] = $program;
									}
									
								}
							}
						}
					}
					
					
					$this->db->select(array("id",'program','trial_offer_id','show_location_type','locations'));
					$this->db->where('published',1);
					//$this->db->where('redirection_type',"trial_offer");
					$other_programs = $this->query_model->getbySpecific('tblprogram', 'connect_trial_offer_id', $trial_offer_cat_id);
					if(!empty($other_programs)){
						foreach($other_programs as $program){
							$allProgramsArr[$program->id] = $program;
						}
					}
				
				if(!empty($allProgramsArr) && $is_multi_location == 1 && !empty($location_id)){
					foreach($allProgramsArr as $program){
						
						if($program->show_location_type == "show_all"){
							$all_programs[$program->id]['id'] = $program->id;
							$all_programs[$program->id]['program'] = $program->program;
							//$all_programs[$program->id]['program'] = $this->custom_functions_model->get_program_age($program->id);
							//$all_programs[$program->id]['ages'] = $program->ages;
						}elseif($program->show_location_type == "select_location"){
							
							$selectedLocationsArr = !empty($program->locations) ? unserialize($program->locations) : array();
							
							if(!empty($selectedLocationsArr)){
								if(in_array($location_id,$selectedLocationsArr)){
									$all_programs[$program->id]['id'] = $program->id;
									$all_programs[$program->id]['program'] = $program->program;
									//$all_programs[$program->id]['program'] =  $this->custom_functions_model->get_program_age($program->id);
									//$all_programs[$program->id]['ages'] = $program->ages;
									
								}
							}
							
						}
					}
					
					$form_programs_list =  $this->query_model->getProgramsListInSortOrders($all_programs, 'array');
				}else{
					foreach($allProgramsArr as $program){
						$all_programs[$program->id]['id'] = $program->id;
						$all_programs[$program->id]['program'] = $program->program;
					}
					
					$form_programs_list =  $this->query_model->getProgramsListInSortOrders($all_programs, 'array');
				}
			}
		
		
		
		//echo '<pre>form_programs_list'; print_r($form_programs_list); die;
		
		
		$program_result = array();
		if(!empty($form_programs_list)){
			foreach($form_programs_list as $key => $form_program_data){
				$program_result[] = $form_program_data;
			}
		}
		
		
		return $program_result;
	}
	
	
public function sync_all_dojo_calendars(){
	
	$appointment_calendar_api = $this->query_model->appointment_calendar_api();
	
	if($appointment_calendar_api['type'] == 1){
		if($appointment_calendar_api['multi_calendar_check'] == 0){
			$this->db->order_by('created','desc');
			$this->db->select(array('id'));
			$this->db->where('is_synced_to_google',0);
			$dojo_calendar_schedulers = $this->query_model->getbySpecific('tbl_dojo_calendar_schedulers','location_id',0);
			
			if(!empty($dojo_calendar_schedulers)){
				foreach($dojo_calendar_schedulers as $scheduler){
					
					$scheduler_id = $scheduler->id; 
					$schedular_data = $this->custom_functions_model->get_dojo_calendar_dates($scheduler_id);
					//echo '<pre>schedular_data'; print_r($schedular_data); die;
					$this->custom_functions_model->sync_schedular_slots_on_google_calendar($schedular_data);
					
					$this->db->where('id', $scheduler_id);
					$this->db->update('tbl_dojo_calendar_schedulers', ['is_synced_to_google' => 1]);
					//die('passss');
				}
			}
		}
	}
	
}

	
}