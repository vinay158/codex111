<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

require_once 'vendor/google_autoload.php';

class Dashboard extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		$this->load->model('user_model');
		$this->load->model('contact_model');
		//$this->load->model('sparkpost_mail_model');
		$this->load->model('marketing_tutorials_model');
		$this->load->model("nightwatch_trackr_model");
		
	}
	
	public function index()
	{
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
            $data['title'] = "Dashboard";
		
		$data['tutorialVideos'] = $this->marketing_tutorials_model->get_dashboard_tutorial_videos();
		
		/*$this->db->select(array('cat_id','cat_name','cat_slug'));
		$marketing_tutorial_cats = $this->query_model->getbySpecific('tblcategory','cat_type','marketing_tutorials');
		$tutorialVideos = array();
		if(!empty($marketing_tutorial_cats)){
			foreach($marketing_tutorial_cats as $category){
				
					$tutorialVideos[$category->cat_id]['category'] = $category;
					$this->db->select(array('id'));
					$this->db->order_by('pos','asc');
					$this->db->where('published',1);
					$albums = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "marketing_tutorial_cat", $category->cat_id);
					
					if(!empty($albums)){
						$albumIds = array();
						foreach($albums as $album){
							$albumIds[$album->id] = $album->id;
						}
						
						//$this->db->select(array('id'));
						$this->db->limit(6);
						$this->db->order_by('id','desc');
						$this->db->where_in('album',$albumIds);
						$tutorialVideos[$category->cat_id]['videos'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "published", 1);
						
					}
				
			}
		}*/
		
		
		//$data['tutorialVideos'] = $tutorialVideos;
		$data['config_multilocation'] = $this->query_model->getBySpecific("tblconfigcalendar",'id',1);
		
		$data['lead_types'] = array('email_opt_in'=>'Email Opt-in','free_trial'=>'Free Trial','paid_trial'=>'Paid Trial','upsell_trial'=>'Upsell Trial','contact_us'=>'Contact Us','dojocart'=>'Dojocart','birthday_parties'=>'Birthday Parties / Summer Camp');
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');
			
		$data['date_sort'] = (isset($_GET['date_sort']) && !empty($_GET['date_sort'])) ? $_GET['date_sort'] : 'last_30_days';
		$data['dateRanges'] = $this->getStartAndEndDate($data['date_sort']);
		
		$lead_status = (isset($_GET['lead_status']) && !empty($_GET['lead_status'])) ? $_GET['lead_status'] : '';
		$tags = (isset($_GET['tags']) && !empty($_GET['tags'])) ? $_GET['tags'] : '';
		
		
		
		$search_query = array(
							'kanban_status_id' => $lead_status,
							'tags' => $tags,
							);
		
		
		$data['start_date'] = $data['dateRanges']['start_date'];
		$data['end_date'] =  $data['dateRanges']['end_date'];
		
		$lead_type =  (isset($_GET['lead_type']) && !empty($_GET['lead_type'])) ? $_GET['lead_type'] : 'all';
		$location = (isset($_GET['location']) && !empty($_GET['location'])) ? $_GET['location'] : '';
		
		$data['leads'] = array();
		$data['filterd_leads'] = array();
		
		
		if($lead_type == "all" || $lead_type == "email_opt_in"){
			$data['leads']['email_opt_in_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'email_opt_in',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "free_trial"){
			$data['leads']['free_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'free_trial',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "paid_trial"){
			$data['leads']['paid_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'paid_trial',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "upsell_trial"){
			$data['leads']['upsell_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'upsell_trial',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "birthday_parties"){
			$data['leads']['birthday_parties_leads'] = $this->getBirthdayPartiesLeads($data['start_date'],$data['end_date'],$search_query);
		}
		
		/*if($lead_type == "all" || $lead_type == "contact_us"){
			$data['leads']['contact_us_leads'] = $this->getContactUsLeads($data['start_date'],$data['end_date'],$location,$search_query);
		}*/
		
		if($lead_type == "all" || $lead_type == "dojocart"){
			$data['leads']['dojocart_leads'] = $this->getDojocartLeads($data['start_date'],$data['end_date'],$location,$search_query);
		}
		
		$data['custom_filterd_leads'] = array();
		if(isset($data['leads']) && !empty($data['leads'])){
			
			foreach($data['leads'] as $key=> $lead_data){
				$a = 0;
				if(!empty($lead_data)){
					foreach($lead_data as  $lead){
						$lead_type = str_replace('_leads','',$key);
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$created = $lead->date_added;
						}else{
							$created = $lead->created;
						}
						
						$unique_id = $lead->id.'_'.$lead->kanban_status_id.'_'.$lead_type;
						
						$user_email = strtolower(strtoupper($lead->email));
						$lead->email = $user_email;
						
						$data['filterd_leads'][$lead->email][$unique_id] = $lead;
						$data['filterd_leads'][$lead->email][$unique_id]->lead_type = $lead_type;
						
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$data['filterd_leads'][$lead->email][$unique_id]->created = $lead->date_added;
							$data['filterd_leads'][$lead->email][$unique_id]->offer_type = "";
							$data['filterd_leads'][$lead->email][$unique_id]->trans_status = "";
							if($lead_type == "contact_us"){
								if(!empty($lead->school)){
									$this->db->select(array('id','name'));
									$locationDetail = $this->query_model->getBySpecific('tblcontact','name',$lead->school);
									if(!empty($locationDetail)){
										$data['filterd_leads'][$lead->email][$unique_id]->location_id = $locationDetail[0]->id;
									}
								}
								
							}
						}elseif($lead_type == "dojocart"){
							$data['filterd_leads'][$lead->email][$unique_id]->location_id = $lead->location;
						}
						
						$data['custom_filterd_leads'][$lead->email][$unique_id]['created'] = $created;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['email'] = $lead->email;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['unique_id'] = $unique_id;
					$a++;
					}
				}
				
			}
		}
		
		$orderLeadsSortEmail = array();
		$data['all_leads'] = array();
		$data['latest_leads'] = array();
		$data['total_unique_leads'] = 0;
		
		
		if(isset($data['custom_filterd_leads']) && !empty($data['custom_filterd_leads'])){
			foreach($data['custom_filterd_leads'] as $lead_data){
				
				$last_date = '';
				foreach($lead_data as $key => $lead){
					if(strtotime($lead['created']) > $last_date){
						$last_date = strtotime($lead['created']);
						$orderLeadsSortEmail[$lead['email']] = $lead;
					}
				}
				//echo '<prE>'; print_r($orderLeadsSortEmail); die;
			}
			
			//ksort($orderLeadsSortEmail);
			
			if(!empty($orderLeadsSortEmail)){
				foreach($orderLeadsSortEmail as $email => $newlead_data){
					$lead = array();
					$lead = isset($data['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']]) ? $data['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']] : '';
					
					if(!empty($lead)){
						$created_date = strtotime($lead->created);
						$data['all_leads'][$created_date] = $lead;
					}
					
				}
			}
			
			krsort($data['all_leads']);
			
			$data['total_unique_leads'] = count($data['all_leads']);
			$data['latest_leads'] = array_slice($data['all_leads'], 0, 10);
		}
		//echo '<pre>'; print_r($data['latest_leads']); die;
		
		$selected_date =  (isset($_GET['date_sort']) && !empty($_GET['date_sort'])) ? $_GET['date_sort'] : 'last_3_months';
		$data['selected_sort_date'] = $selected_date;
		$data['most_recent_leads'] = array();
		//$data['most_recent_leads'] = $this->get_most_recent_leads($selected_date);
		
		$data['leads_showing_number'] = ($_SERVER['HTTP_HOST'] == "localhost") ? 10 : 5;
		//$data['start_latest_leads_number'] = 2;
		//$data['middle_latest_leads_number'] = 4;
		//$data['end_latest_leads_number'] = 6;
		
		//echo '<pre>data'; print_r($data); die;
		//$data['website_leads'] = $this->query_model->getTotalWebsiteOptinLeads($data['start_date'],$data['end_date'],'total_count_with_record',$search_query);
		
		$data['website_leads'] = $this->query_model->getTotalWebsiteOptinLeads($data['start_date'],$data['end_date'],'only_total_count',$search_query);
		
		$data['free_paid_trial_leads'] = $this->getFreePaidTrialLeads($data['start_date'],$data['end_date'],$location,$search_query);
		
		
		$this->db->limit(3);
		$data['fb_reviews_result'] = $this->query_model->getByTable('tbl_fb_page_reviews');
		
		
		$social_reviews = array();
		if(!empty($data['fb_reviews_result'])){
			foreach($data['fb_reviews_result'] as $social_review){
				$social_reviews[strtotime($social_review->review_date)] = $social_review;
			}
			
			krsort($social_reviews);
		}
		$data['social_reviews'] = $social_reviews;
		
		$this->db->limit(3);
		$this->db->order_by('time','desc');
		$data['google_reviews'] = $this->query_model->getByTable('tbl_google_reviews');
		
		$data['rank_tracker_api'] = $this->query_model->getbySpecific('tbl_rank_trackr', 'id', 1);
		
		$result = $this->db->get("tblgoogleanaytics")->result();
		$data['analyticsDetail'] = $result[0];
		$graph_view_id = isset($result[0]->client_id) ? $result[0]->client_id : '';
		$credentials_file_path = isset($result[0]->client_secret) ? $result[0]->client_secret : '';
		$data['anaytics_report_type'] = $result[0]->report_type;
		
		if(!empty($graph_view_id)){
			if(!empty($credentials_file_path)){
				
				$data['graph_view_id'] = $graph_view_id;
				
				if($_SERVER['HTTP_HOST'] == "localhost"){
					$data['access_token'] = 'ya29.c.b0Aaekm1I1i5Z5xOLJetXBwG1cyP-MKgDUKrfx7lbv8-DaAxLxGpATsZaxwi1WRg8kaCNzv_hvfLV89tAqOsfJp2oYdQZ2jl21KKk7_ROcj6M-1QSKG8hBOa4-_Zf8Vt0eBQbDatSWhqtc01zPpyu0SMsRi0XsT2Dc-LAwp618Nntq8ZvwUMZ7bbdtNq9ChiI1Ff20HCl3bBlEfpjdTUfYNBu2E6J2YYHIVngcG7j-Ei04OCIzMfbt2CeeBifs0H4g-A7XugY5-9MO_eKqHmEx8ZYlsylIB1YnA2JzzoxzLaNw4ig3aHDeO_OXAcz4oKS75rWrIgFtH337CMOvVYa4XQQh0xb8XalM5I9sYMuep7Ubm6yF8gJIiUS0SclbBIXonxspjdfRr27d5fV7MoObaV40RpU8kIfie46FaBFV3jSJoYprn45j5stj8ks6lYZ3BvksvwaabdqjvrWIq5Mi4yS80gWanq5Jx23i9Z5Woyp31c2fgu93c0aqzQ7qSvicY6Xi2FmosjQXe0qkQ2ycWys8I9z6ckmovWqqeVfR7sO1k08g50OW_qvmsrsWYods55sVmS_5r2wcgFe6OMoqOF3nkiJ1dgUbFU_peaynOhu8tFZtZzJcokcnV1UJ7t5Jsd5fJFeVXxsQ8hMRSFYmuQSh6M4h-nufndUcUsVBcp43i86B_46JUcXiv4yImnmr19_U3Sf1600J8MjhuF5neheq7eiv1f629z1Yewlz07sxd_vQX0xkMflj0zcBBsWmFBb-Mg9rd0YQsl7sreO6njOZUMF73RO6qX6pBrcby1n-YsXYtYR8lu4RO6BMV6XhOj6suQc8sX0jpQUzywRYMSjoc56mi1qfg1t6iBQuBeM1pc3-FFrOb616kzShxhUwduFsXygv4ZdiBtxgI1QF8_0qSJFdvxbRsMz8spdWcdfeS1daWcpiJmw5fias0hp5324d7WMUw21FmsoiRjqOX9Bxo2g9ZdxSc28lFs53Q0eUShi7dmWcqQI';
				}else{
					$client = new Google_Client();
					$client->setScopes(array('https://www.googleapis.com/auth/analytics'));
					
					if($result[0]->report_type == "GA4"){
						$client->setScopes(array('https://www.googleapis.com/auth/analytics.readonly'));
					}
				
					// provide the service account JSON file.
					// which holds all required information (private key, email, etc)
					putenv('GOOGLE_APPLICATION_CREDENTIALS='.$credentials_file_path);
				 
					// apply the JSON file on the current client
					$client->useApplicationDefaultCredentials();
				 
					if ($client->isAccessTokenExpired()) {
					  $client->refreshTokenWithAssertion();
					}
				 
					// an array with information about access token
					$arrayInfo = $client->getAccessToken();
				 
					// access the access token directly
					$data['access_token'] = $arrayInfo['access_token'];
				}
		
			}
		}
		
	//	echo '<pre>data'; print_r($data); die;	
			/******************** OLD CODE *******************************************/
			// new code for update site setting email in main location when we are turning off multi location	
			$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
			$mainLocation = $this->query_model->getMainLocation("tblcontact");
			$site_setting =  $this->query_model->getbyTable("tblsite");
			//echo "<pre>site_setting"; print_r($site_setting); die;
			if($multiLocation[0]->field_value == 0){
				$site_setting_email = $site_setting[0]->email;
				$main_location_email = $mainLocation[0]->email;
				
				$site_setting_text_address = $site_setting[0]->text_address;
				$main_location_text_address = $mainLocation[0]->text_address;
				
				//echo $site_setting_email.'====>'.$main_location_email; 
				//echo $site_setting_text_address.'====>'.$main_location_text_address; die;
				if($site_setting_email != $main_location_email){
					$location_id = $mainLocation[0]->id;
					
					$sql = "UPDATE `tblcontact` SET `email` = '$site_setting_email' WHERE `id` = $location_id";
					$this->db->query($sql);	
				}
				
				if($site_setting_text_address != $main_location_text_address){
					
					$location_id = $mainLocation[0]->id;
					
					$sql = "UPDATE `tblcontact` SET `text_address` = '$site_setting_text_address' WHERE `id` = $location_id";
					$this->db->query($sql);	
				}
				
			} 
			
			/* --- Get Wordpress Blog Data --- */
			
			// vinay 05/2015
			
			 /*$filePath = base_url().'wp-blog.php';
			  $curl = curl_init();
				  curl_setopt_array($curl, array(
				  CURLOPT_URL => $filePath,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => "",
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 30,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_SSL_VERIFYHOST => 0,
				  CURLOPT_SSL_VERIFYPEER => 0,
				  CURLOPT_CUSTOMREQUEST => "GET",
				  CURLOPT_HTTPHEADER => array(
					"Postman-Token: 766cb339-f979-4a7d-88cc-9b6dabf41402",
					"cache-control: no-cache"
				  ),
				));

				$response = curl_exec($curl);
				$err = curl_error($curl);

				curl_close($curl);

				if ($err) {
				 // echo "cURL Error #:" . $err;
				} else {
				  $wp_blogs =  $response;
				}
			 //$wp_blogs = file_get_contents($filePath);
   			 $data['wp_categories'] = json_decode($wp_blogs);*/
			//echo '<pre>'; print_r($data['wp_categories']); die;
			/* ------- </code> ------------- */
			 
			 
			 
			/*$data['users'] = $this->db->get("tbladmin")->result();
			$data['gallery_count'] = $this->db->count_all_results("tblgalleryname");
			$this->db->where("type", 1);
			$this->db->from("tblmedia");
			$data['image_count'] = $this->db->count_all_results();
			$this->db->where("type", 2);
			$this->db->from("tblmedia");
			$data['video_count'] = $this->db->count_all_results();
			$data['staff_count'] = $this->db->count_all_results("tblstaff");
			$data['event_count'] = $this->db->count_all_results("tblcalendar");
			$this->db->order_by("id", "DESC"); 
			//$data['recent'] = $this->query_model->getbyTable("tblgalleryname");
			$this->db->order_by("pos", "ASC");
			$data['contact'] = $this->contact_model->getAll();
			$data['setting']=$this->db->query("select title from tblsite")->result();*/
			
			
			
			/************** seo rating by nightwatch api *************/
			/*$data['nightwatch_respose'] = 0;
			
			
			$group_type = (isset($_GET['url_type']) && !empty($_GET['url_type'])) ? $_GET['url_type'] :  'google';

			

			$searchData['url_type'] = $group_type;

			
			$searchData['keyword_id'] = (isset($_GET['keyword_id']) && !empty($_GET['keyword_id'])) ? $_GET['keyword_id'] :  '';

			$searchData['report_type'] = (isset($_GET['report_type']) && !empty($_GET['report_type'])) ? $_GET['report_type'] :  '';

			

			$data['searchData'] = $searchData;
			if(strtotime($data['dateRanges']['start_date']) != strtotime($data['dateRanges']['end_date'])){

				$searchData['start_date'] = $data['dateRanges']['start_date'];

				$searchData['end_date'] = $data['dateRanges']['end_date'];

			}else{

				$searchData['start_date'] = date('Y-m-d');

				$searchData['end_date'] =  date('Y-m-d');

			}
			
			

			$rankTrackerDetail = $this->query_model->getbySpecific('tbl_rank_trackr', 'id', 1);

			

			if(!empty($rankTrackerDetail)){

				

				$rankTrackerDetail = $rankTrackerDetail[0];
	

				if($rankTrackerDetail->type == 1 && !empty($rankTrackerDetail->email) && !empty($rankTrackerDetail->password)){

					$accessTokenRequestdata = array(

						'email'=> trim($rankTrackerDetail->email),

						'password'=> trim($rankTrackerDetail->password)

						);

						

					$tokenRequest  = $this->nightwatch_trackr_model->requestApi($rankTrackerDetail,'/api/v1/token','POST',$accessTokenRequestdata);

				
	
					if(isset($tokenRequest->access_token) && !empty($tokenRequest->access_token)){

						$data['nightwatch_respose'] = 1;

						

						$access_token = $tokenRequest->access_token;

						
						// request for search urls

						$search_url = 'http://'.$_SERVER['HTTP_HOST'];

						$search_url = '';

						$search_url_request_data = array(

													'access_token'=> $access_token,

													'search'=> $rankTrackerDetail->search_url,

													);

						$searchUrlRequest  = $this->nightwatch_trackr_model->requestApi($rankTrackerDetail,'/api/v1/urls','GET',$search_url_request_data);

					

						if(!empty($searchUrlRequest)){

							foreach($searchUrlRequest as $key => $val){

								// set group types in array

								
								$data['api_url_id'] = $val->id;

									$keywords_list_request_data = array(

																'access_token'=> $access_token,

																'sort' => 'best_position',
																//'sort' => 'engine',
																

																'direction' => 'desc',

																//'date_from'=>'2019-12-30',

																//'date_to'=>'2021-01-01',

																);

									if(!empty($searchData['start_date'])){

										$keywords_list_request_data['date_from'] = $searchData['start_date'];

									}

									

									if(!empty($searchData['end_date'])){

										$keywords_list_request_data['date_to'] = $searchData['end_date'];

									}

									
									$keywordsListRequest  = $this->nightwatch_trackr_model->requestApi($rankTrackerDetail,'/api/v1/urls/'.$val->id.'/keywords','GET',$keywords_list_request_data);

								

									if(!empty($keywordsListRequest)){

											$data['api_reponse_data']['keywords_list'] = $keywordsListRequest;

									}

							}

						}

						

					}

					

				}

				

			}
		
		
		$data['nightwatch_keyword_ranking'] = array();
		$data['nightwatch_total_keywords'] = 0;
		if(isset($data['nightwatch_respose']) && $data['nightwatch_respose'] == 1){
			if(isset($data['api_reponse_data']['keywords_list']) && !empty($data['api_reponse_data']['keywords_list'])){
				$n = 1;
				foreach($data['api_reponse_data']['keywords_list'] as $k => $keyword){
					if(isset($keyword->engine) && $keyword->engine == "google"){
						$position_number = 0;
						if(isset($keyword->position) && !empty($keyword->position)){
							if($keyword->position >= 4 && $keyword->position <= 10){
								$position_number = 1;
							}elseif($keyword->position > 10){
								$position_number = 2;
							}
							
							if($keyword->position > 0){
								$data['nightwatch_keyword_ranking'][$position_number][$n] = $keyword->position;
								$data['nightwatch_total_keywords'] += 1;
							}
							
						}
					}
					
					$n++;
				}
				
			}
		}
		
		
		if(!empty($data['nightwatch_keyword_ranking'])){
			ksort($data['nightwatch_keyword_ranking']);
		}*/
		
		
		$is_mobile_number_linked_twilio = 0;
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				$is_mobile_number_linked_twilio = 1;
			}
		}
		$data['is_mobile_number_linked_twilio'] = $is_mobile_number_linked_twilio;
		
		
			$this->load->view('admin/dashboard',$data);
		}else{
			redirect('admin/login');
		}
	}
	
public function ajax_get_latest_leads(){
	
	$data['config_multilocation'] = $this->query_model->getBySpecific("tblconfigcalendar",'id',1);
	$data['leads_showing_number'] = ($_SERVER['HTTP_HOST'] == "localhost") ? 10 : 5;
	$is_mobile_number_linked_twilio = 0;
	$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
		if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
			$is_mobile_number_linked_twilio = 1;
		}
	}
	$data['is_mobile_number_linked_twilio'] = $is_mobile_number_linked_twilio;
	
	$selected_date =  (isset($_POST['date_sort']) && !empty($_POST['date_sort'])) ? $_POST['date_sort'] : 'last_3_months';
	$data['selected_sort_date'] = $selected_date;
	$data['most_recent_leads'] = $this->get_most_recent_leads($selected_date);
	
	
	$this->load->view('admin/ajax_dashboard_latest_leads',$data);
}

public function ajax_nightwatch_keyword_positions(){
		
			$data['nightwatch_respose'] = 0;
			
			
			$group_type =  'google';

			

			$searchData['url_type'] = $group_type;

			
			$searchData['keyword_id'] = '';

			$searchData['report_type'] = '';

			$data['date_sort'] = (isset($_POST['date_sort']) && !empty($_POST['date_sort'])) ? $_POST['date_sort'] : 'last_30_days';
			$data['dateRanges'] = $this->getStartAndEndDate($data['date_sort']);

			$data['searchData'] = $searchData;
			if(strtotime($data['dateRanges']['start_date']) != strtotime($data['dateRanges']['end_date'])){

				$searchData['start_date'] = $data['dateRanges']['start_date'];

				$searchData['end_date'] = $data['dateRanges']['end_date'];

			}else{

				$searchData['start_date'] = date('Y-m-d');

				$searchData['end_date'] =  date('Y-m-d');

			}
			
			

			$rankTrackerDetail = $this->query_model->getbySpecific('tbl_rank_trackr', 'id', 1);

			

			if(!empty($rankTrackerDetail)){

				

				$rankTrackerDetail = $rankTrackerDetail[0];
	

				if($rankTrackerDetail->type == 1 && !empty($rankTrackerDetail->email) && !empty($rankTrackerDetail->password)){

					$accessTokenRequestdata = array(

						'email'=> trim($rankTrackerDetail->email),

						'password'=> trim($rankTrackerDetail->password)

						);

						

					$tokenRequest  = $this->nightwatch_trackr_model->requestApi($rankTrackerDetail,'/api/v1/token','POST',$accessTokenRequestdata);

				
	
					if(isset($tokenRequest->access_token) && !empty($tokenRequest->access_token)){

						$data['nightwatch_respose'] = 1;

						

						$access_token = $tokenRequest->access_token;

						
						// request for search urls

						$search_url = 'http://'.$_SERVER['HTTP_HOST'];

						$search_url = '';

						$search_url_request_data = array(

													'access_token'=> $access_token,

													'search'=> $rankTrackerDetail->search_url,

													);

						$searchUrlRequest  = $this->nightwatch_trackr_model->requestApi($rankTrackerDetail,'/api/v1/urls','GET',$search_url_request_data);

					

						if(!empty($searchUrlRequest)){

							foreach($searchUrlRequest as $key => $val){

								// set group types in array

								
								$data['api_url_id'] = $val->id;

									$keywords_list_request_data = array(

																'access_token'=> $access_token,

																'sort' => 'best_position',
																//'sort' => 'engine',
																

																'direction' => 'desc',

																//'date_from'=>'2019-12-30',

																//'date_to'=>'2021-01-01',

																);

									if(!empty($searchData['start_date'])){

										$keywords_list_request_data['date_from'] = $searchData['start_date'];

									}

									

									if(!empty($searchData['end_date'])){

										$keywords_list_request_data['date_to'] = $searchData['end_date'];

									}

									
									$keywordsListRequest  = $this->nightwatch_trackr_model->requestApi($rankTrackerDetail,'/api/v1/urls/'.$val->id.'/keywords','GET',$keywords_list_request_data);

								

									if(!empty($keywordsListRequest)){

											$data['api_reponse_data']['keywords_list'] = $keywordsListRequest;

									}


							}

						}

						

					}

					

				}

				

			}
		
		
		$data['nightwatch_keyword_ranking'] = array();
		$data['nightwatch_total_keywords'] = 0;
		if(isset($data['nightwatch_respose']) && $data['nightwatch_respose'] == 1){
			if(isset($data['api_reponse_data']['keywords_list']) && !empty($data['api_reponse_data']['keywords_list'])){
				$n = 1;
				foreach($data['api_reponse_data']['keywords_list'] as $k => $keyword){
					if(isset($keyword->engine) && $keyword->engine == "google"){
						$position_number = 0;
						if(isset($keyword->position) && !empty($keyword->position)){
							if($keyword->position >= 4 && $keyword->position <= 10){
								$position_number = 1;
							}elseif($keyword->position > 10){
								$position_number = 2;
							}
							
							if($keyword->position > 0){
								$data['nightwatch_keyword_ranking'][$position_number][$n] = $keyword->position;
								$data['nightwatch_total_keywords'] += 1;
							}
							
						}
					}
					
					$n++;
				}
				
			}
		}
		
		
		if(!empty($data['nightwatch_keyword_ranking'])){
			ksort($data['nightwatch_keyword_ranking']);
		}
	//echo '<pre>'; print_r($data['nightwatch_keyword_ranking']); die;
	$this->load->view('admin/ajax_nightwatch_keyword_positions',$data);
	
}
	
	
public function getOrderLeads($start_date,$end_date,$lead_type,$location = '',$search_query){
	
	/**** records ****/
	$where = 'is_delete = 0 and ';
	if(isset($location) && !empty($location)){
		//$this->db->where('location_id',$location);
		$where .= 'location_id ='.$location.' and ';
	}
	
	$search_field = (isset($search_query['search_field']) && !empty($search_query['search_field'])) ? 'updated_at' : 'created';
	
	$where .= "DATE_FORMAT($search_field,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT($search_field,'%Y-%m-%d') <= '".$end_date."' and ";
	//echo $where; die;
	if($lead_type == "email_opt_in"){ 
		$where .= 'offer_type IS NULL';
	}elseif($lead_type == "free_trial"){
		$where .= 'offer_type = "Free"  and `last_order_id` = 0';
	}elseif($lead_type == "paid_trial"){
		$where .= 'offer_type = "Paid"  and `last_order_id` = 0';
	}elseif($lead_type == "upsell_trial"){
		$where .= 'last_order_id > 0';
	}
	
	$where .= $this->kanbanFilterSearchQuery($search_query,'trial_offer_lead');
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,last_order_id,offer_type,trans_status,is_unique_trial,trial_id,created,updated_at,is_delete,kanban_status_id,page_url from tblorders order by id desc) as orders where ".$where);
	$leads = $query->result();
	
	return $leads;
}
	
	
public function getBirthdayPartiesLeads($start_date,$end_date,$search_query){
	
	$where = 'is_delete = 0 and ';
	
	$search_field = (isset($search_query['search_field']) && !empty($search_query['search_field'])) ? 'updated_at' : 'date_added';
	
	$where .= "DATE_FORMAT($search_field,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT($search_field,'%Y-%m-%d') <= '".$end_date."'";
	
	$where .= $this->kanbanFilterSearchQuery($search_query,'birthday_party_lead');
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location_id,party_date,guests,date_added,updated_at,is_delete,kanban_status_id,program_id from tblbirthdayparty order by id desc) as orders where ".$where);
	$leads = $query->result();
	
	
	
	return $leads;
}
	
public function getContactUsLeads($start_date,$end_date,$location = '',$search_query){
	
	$where = 'is_delete = 0 and ';
	if(isset($location) && !empty($location)){
		$this->db->select(array('id','name'));
		$locationDetail = $this->query_model->getBySpecific('tblcontact','id',$location);
		if(!empty($locationDetail)){
			$where .= 'school ="'.$locationDetail[0]->name.'" and '; 
		}
		
	}
	
	$search_field = (isset($search_query['search_field']) && !empty($search_query['search_field'])) ? 'updated_at' : 'date_added';
	
	$where .= "DATE_FORMAT($search_field,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT($search_field,'%Y-%m-%d') <= '".$end_date."'";
	
	
	$where .= $this->kanbanFilterSearchQuery($search_query,'contactus_lead');
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,school,message,date_added,updated_at,is_delete,kanban_status_id from tblcontactusleads order by id desc) as orders where ".$where);
	$leads = $query->result();
	
	
	
	return $leads;
}

public function getDojocartLeads($start_date,$end_date,$location = '',$search_query){
	
	$where = 'is_delete = 0 and ';
	if(isset($location) && !empty($location)){
		$where .= 'location ='.$location.' and ';
	}
	
	$search_field = (isset($search_query['search_field']) && !empty($search_query['search_field'])) ? 'updated_at' : 'created';
	
	$where .= "DATE_FORMAT($search_field,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT($search_field,'%Y-%m-%d') <= '".$end_date."'"; 
	
	$where .= $this->kanbanFilterSearchQuery($search_query,'dojocart_lead');
	
	
	$query = $this->db->query("select * from (select DISTINCT email,id,name,last_name,phone,location,product_id,offer_type,amount,trans_status,created,updated_at,is_delete,kanban_status_id from tbl_dojocart_orders order by id desc) as orders where ".$where);
	$leads = $query->result();
	
	
	return $leads;
}


public function kanbanFilterSearchQuery($search_query,$lead_type){
	$where = '';
							
	$kanban_status_id = (isset($search_query['kanban_status_id']) && !empty($search_query['kanban_status_id'])) ? $search_query['kanban_status_id'] : '';
	
	$tags = (isset($search_query['tags']) && !empty($search_query['tags'])) ? $search_query['tags'] : '';
	
	if(!empty($kanban_status_id)){
		$where .= ' and kanban_status_id = "'.$kanban_status_id.'"';
	}
	
	
	if(!empty($tags)){
		$orderIds = array();
		
		$this->db->select('order_id');
		$this->db->where('lead_type',$lead_type);
		$order_ids = $this->query_model->getBySpecific('tbl_kanban_lead_tags','tag',$tags);
		
		if(!empty($order_ids)){
			foreach($order_ids as $order_id){
				$orderIds[$order_id->order_id] = $order_id->order_id;
			}
			
			if(!empty($orderIds)){
				
				$orderids = implode(',',$orderIds);
				$where .= " and id IN ($orderids)";
			}
		}else{
			$where .= " and id = 0";
		}
		
	}
	return $where;
}



	
		
public function getStartAndEndDate($sort){
	
	$result  =array();
	
	
	
	$currentlyArr = array(
						//'currently'=>'---Currently---',
						//'current_week'=>'This Week',
						'current_month'=>'This Month',
						//'current_year'=>'This Year',
						//'fixed'=>'---Fixed---',
						//'last_week'=>'Last week',
						//'last_2_weeks'=>'Last 2 weeks',
						'last_month'=>'Last month');
						
	$fixedDateArr = array(
						//'last_2_months'=>'Last 2 months',
						'last_3_months'=>'Last 3 months',
						'last_6_months'=>'Last 6 months',
						'last_12_months'=>'Last 12 months',
						//'last_year'=>'Last year',
						//'custom_range' =>'Custom Range'
						);
						
	$slidingDateArr = array(
						//'sliding'=>'---Sliding---',
						//'today' => 'Today',
						//'yesterday' => 'Last day',
						//'last_2_days' => 'Last 2 days',
						//'last_7_days' => 'Last 7 Days',
						//'last_14_days' => 'Last 14 Days',
						'last_30_days' => 'Last 30 Days',
						//'last_60_days' => 'Last 60 Days',
						//'last_90_days' => 'Last 90 Days',
						//'last_180_days' => 'Last 180 Days',
						//'last_365_days' => 'Last 365 Days'
						);
						
						
	$listArr = array_merge($slidingDateArr,$currentlyArr,$fixedDateArr);
	
	$start_date = '';
	$end_date = '';
	foreach($currentlyArr as $key => $val){
		
		if($key == "current_week" && $key == $sort){
			
			$monday = strtotime("last monday");
			$monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
			$sunday = strtotime(date("d-m-Y",$monday)." +6 days");
			$start_date = date("Y-m-d",$monday);
			$end_date = date("Y-m-d",$sunday);
			//echo "current_week from $start_date to $end_date <br/><br/>"; 
		
		}elseif($key == "current_month" && $key == $sort){
			//$monday = strtotime("last monday");
			//$monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
			$start_date = date("Y-m-01");
			$end_date = date('Y-m-d');
			//echo "current_month from $start_date to $end_date <br/><br/>"; 
			
		}elseif($key == "current_year" && $key == $sort){
			$monday = strtotime("last monday");
			$monday = date('w', $monday)==date('w') ? $monday+7*86400 : $monday;
			$start_date = date("Y-01-01",$monday);
			$end_date = date('Y-m-d');
			//echo "current_year from $start_date to $end_date <br/><br/>"; 
			
		}elseif($key == "last_week" && $key == $sort){
			$monday = strtotime("last monday");
			$monday = date('W', $monday)==date('W') ? $monday-7*86400 : $monday;
			 
			$sunday = strtotime(date("Y-m-d",$monday)." +6 days");
			$start_date = date("Y-m-d",$monday);
			$end_date = date("Y-m-d",$sunday);
			//echo "last_week from $start_date to $end_date <br/><br/>"; 
			
		}elseif($key == "last_2_weeks" && $key == $sort){
			$monday = strtotime("last monday");
			$start_date = date("Y-m-d", strtotime("-2 weeks",$monday));
			$monday = date('W', $monday)==date('W') ? $monday-7*86400 : $monday;
			$sunday = strtotime(date("Y-m-d",$monday)." +6 days");
			$end_date = date("Y-m-d",$sunday);
			//echo "last_2_weeks from $start_date to $end_date <br/><br/>"; 
			 
		}elseif($key == "last_month" && $key == $sort){
			
			$start_date = date('Y-m-d', strtotime('first day of last month'));
			$end_date = date('Y-m-d', strtotime('last day of last month'));
			//echo "last_month from $start_date to $end_date <br/><br/>"; 
			
		}
		
	}
	
	
	foreach($fixedDateArr as $key => $val){
		if($key == $sort){
			
			if($key == "last_year" && $key == $sort){
				$start_date = date("Y",strtotime("-1 year")).'-01-01';
				$end_date = date("Y",strtotime("-1 year")).'-12-31';
				//echo "last_year from $start_date to $end_date <br/><br/>";
			}else{
				$number = explode('_',$key);
				$number = isset($number[1]) ? $number[1] : '';
				$current_month = date('Y-m-01');
				$current_month = strtotime($current_month);
				$start_date = date("Y-m-d", strtotime("-".$number." months",$current_month));
				//$end_date = date('Y-m-d', strtotime('last day of last month'));
				$end_date = date('Y-m-d');
				
			}
			
			//echo "Last ".$number." months from $start_date to $end_date <br/><br/>";
		}
		 
	}
	
	foreach($slidingDateArr as $key => $val){
		if($key == $sort){
			$number = explode('_',$key);
			
			$number = isset($number[1]) ? $number[1] -1 : '';
			
			$yesterday_date = date('Y-m-d');
			$yesterday = strtotime($yesterday_date);
			
			if($sort == "today"){
				$start_date = date('Y-m-d');
				$end_date = date('Y-m-d');
			}elseif($sort == "yesterday"){
				$start_date = date("Y-m-d", strtotime("-1 day"));
				$end_date = date('Y-m-d',strtotime("-1 day"));
			}else{
				$start_date = date("Y-m-d", strtotime("-".$number." days",$yesterday));
				$end_date = date('Y-m-d');
			}
			
			//echo "Last ".$number." days from $start_date to $end_date <br/><br/>";
		}
	}
	
	if($sort != "custom_range"){
		$result['start_date'] = date('Y-m-d', strtotime($start_date));
		$result['end_date'] = date('Y-m-d', strtotime($end_date));
	}
	
	$result['sorting_list'] = $listArr;
	//echo '<pre>result'; print_r($result); die;
	return $result;
}
		
		


public function getFreePaidTrialLeads($start_date,$end_date,$location = '',$search_query){
	
	/**** records ****/
	$where = 'is_delete = 0 and ';
	if(isset($location) && !empty($location)){
		//$this->db->where('location_id',$location);
		$where .= 'location_id ='.$location.' and ';
	}
	
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') >= '".$start_date."' and ";
	$where .= "DATE_FORMAT(created,'%Y-%m-%d') <= '".$end_date."' and ";
	
	
	$where .= '(offer_type = "Free" OR offer_type = "Paid" )';
	//$where .= $this->kanbanFilterSearchQuery($search_query,'trial_offer_lead');
	
	
	$query = $this->db->query("select created from tblorders where ".$where);
	$leads = $query->result();
	
	$graphLeadRecord = array();
	if(!empty($leads)){
		foreach($leads as $lead){
			$created = date('Y-m-d', strtotime($lead->created));
			
			$this->db->select('count(*) as total_free_trial');
			$this->db->where("is_delete", 0);
			$this->db->where("DATE_FORMAT(created,'%Y-%m-%d')", $created);
			$graphLeadRecord[$created]['free_trials'] = $this->query_model->getBySpecific('tblorders','offer_type','Free');
			
			$this->db->select('count(*) as total_paid_trial');
			$this->db->where("is_delete", 0);
			$this->db->where("DATE_FORMAT(created,'%Y-%m-%d')", $created);
			$graphLeadRecord[$created]['paid_trials'] = $this->query_model->getBySpecific('tblorders','offer_type','Paid');
			
		}
		
	}
	//echo '<pre>graphLeadRecord'; print_r($graphLeadRecord); die;
	return $graphLeadRecord;
}
	
	

	// vinay 05/11
	public function getPostsByCategory(){
			if(count($_POST)> 0){
				
				 $category_id = $_POST['category_id'];
				 $filePath = base_url().'wp-blog.php?category_id='.$category_id;
				  $curl = curl_init();
				  curl_setopt_array($curl, array(
				  CURLOPT_URL => $filePath,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => "",
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 30,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_SSL_VERIFYHOST => 0,
				  CURLOPT_SSL_VERIFYPEER => 0,
				  CURLOPT_CUSTOMREQUEST => "GET",
				  CURLOPT_HTTPHEADER => array(
					"Postman-Token: 766cb339-f979-4a7d-88cc-9b6dabf41402",
					"cache-control: no-cache"
				  ),
				));

				$response = curl_exec($curl);
				$err = curl_error($curl);

				curl_close($curl);

				if ($err) {
				 // echo "cURL Error #:" . $err;
				} else {
				  $wp_blogs =  $response;
				}
				 //$wp_blogs = file_get_contents($filePath);
				 $data['wp_cat_blogs'] = json_decode($wp_blogs);
				 if(count( $data['wp_cat_blogs']) < 1){
				 	$data['wp_cat_blogs'] = array();
				 }
				
				 $this->load->view('admin/wp_cat_blogs',$data);
			}
	}
	
	
	// vinay 05/11
	public function getPostsDetail(){
			if(count($_POST)> 0){
				
				 $blog_id = $_POST['blog_id'];
				 $category_id = $_POST['category'];
				 $filePath = base_url().'wp-blog.php?blog_id='.$blog_id.'&&category='.$category_id;
				 //$wp_blogs = file_get_contents($filePath);
				  $curl = curl_init();
				  curl_setopt_array($curl, array(
				  CURLOPT_URL => $filePath,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => "",
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 30,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_SSL_VERIFYHOST => 0,
				  CURLOPT_SSL_VERIFYPEER => 0,
				  CURLOPT_CUSTOMREQUEST => "GET",
				  CURLOPT_HTTPHEADER => array(
					"Postman-Token: 766cb339-f979-4a7d-88cc-9b6dabf41402",
					"cache-control: no-cache"
				  ),
				));

				$response = curl_exec($curl);
				$err = curl_error($curl);

				curl_close($curl);

				if ($err) {
				 // echo "cURL Error #:" . $err;
				} else {
				  $wp_blogs =  $response;
				}
				 $data['wp_blog_detail'] = json_decode($wp_blogs);
				//echo '<pre>'; print_r($data['wp_blog_detail']); die;
				 $this->load->view('admin/wp_blog_detail',$data);
			}
	}
	
	
	public function ajax_publish_records(){
		$id = $_POST['pub_id'];
		$pub = $_POST['publish_type'];
		$table_name = $_POST['table_name'];
		
		$published_field = 'published';
		if($table_name == "tbl_static_pages"){
			$published_field = 'is_display';
		}elseif($table_name == "tbl_elastic_mail_templates"){
			$published_field = 'status';
		}elseif($table_name == "tbl_twilio_sms_templates"){
			$published_field = 'status';
		}
		
		$this->db->where("id", $id);
		if($this->db->update($table_name, array($published_field => $pub)))
		{	
			
			$this->custom_functions_model->update_chatbot_content_status($table_name,$id,$pub);
			
			echo 1;
		}
	}
	
	public function ajax_delete_record(){
		
		parse_str($_POST['formData'], $searcharray);
		
		$id = isset($searcharray['delete-item-id']) ? $searcharray['delete-item-id'] : 0;
		$table_name = isset($searcharray['table_name']) ? $searcharray['table_name'] : '';
		
		if(!empty($id) && !empty($table_name)){
			
			if($table_name == "tbl_sparkpost_mail_templates"){
				
				$this->load->model('sparkpost_mail_model');
				
				$this->db->select(array('template_id'));
				$sparkpost_template_detail = $this->query_model->getBySpecific($table_name,'id',$id);
				
				if(!empty($sparkpost_template_detail)){
					
					if(isset($sparkpost_template_detail[0]->template_id) && !empty($sparkpost_template_detail[0]->template_id)){
						
						$requestData = array('template_id'=>$sparkpost_template_detail[0]->template_id);
						
						$request_result = $this->sparkpost_mail_model->requestSparkPostApi('delete_template',$requestData);
						
					}
				}
				
			}elseif($table_name == "tbl_sparkpost_mail_flows"){
				
				$this->load->model('sparkpost_mail_model');
				
				$this->db->select(array('id','template_id'));
				$sparkpost_templates = $this->query_model->getBySpecific('tbl_sparkpost_mail_templates','mail_flow_id',$id);
				
				if(!empty($sparkpost_templates)){
					foreach($sparkpost_templates as $sparkpost_template){
						
						if(isset($sparkpost_template->template_id) && !empty($sparkpost_template->template_id)){
								
								$requestData = array('template_id'=>$sparkpost_template->template_id);
								
								$request_result = $this->sparkpost_mail_model->requestSparkPostApi('delete_template',$requestData);
								
								
							}
					}
				}
				
				$this->db->where("mail_flow_id", $id);
				$this->db->delete('tbl_sparkpost_mail_templates');
				
			}elseif($table_name == "tbl_elastic_mail_flows"){
				
				$this->db->where("mail_flow_id", $id);
				$this->db->delete('tbl_elastic_mail_templates');
				
			}elseif($table_name == "twilio_sms_flows"){
				
				$this->db->where("sms_flow_id", $id);
				$this->db->delete('tbl_twilio_sms_templates');
				
			}elseif($table_name == "tbl_bulk_email_campaigns"){
				
				$this->db->order_by('id','desc');
				$this->db->select(array('id'));
				$channels = $this->query_model->getBySpecific('tbl_bulk_email_channels','campaign_id',$id);
				
				if(!empty($channels)){
					foreach($channels as $channel){
						
						$this->db->where("channel_id", $channel->id);
						$this->db->delete('tbl_bulk_email_addresses');
						
						$this->db->where("id", $channel->id);
						$this->db->delete('tbl_bulk_email_channels');
					}
				}
				
				$this->db->where("id", $id);
				$this->db->delete('tbl_bulk_email_campaigns');
			}
			
			if($table_name == "tbl_product_orders"){
				$updateOrderData = array();
				$updateOrderData['is_delete'] = 1;
				$this->query_model->updateData('tbl_product_orders', 'id', $id, $updateOrderData);
				
				echo 1;
			}else{
				$this->db->where("id", $id);
				if($this->db->delete($table_name))
				{
					if($table_name == "tblcontact"){
						// check if multi location enabled
						$this->load->model('facility_model');
						$IsAllowMultiFacility = $this->facility_model->IsAllowMultiFacility();
						if($IsAllowMultiFacility){
							$this->db->where("location_id", $id);
							$this->db->delete("tblfacilities");
						}
					}
					
					
					echo 1;
				}
				else
				{
					echo 0;
				}
			}
		}
		
		$this->custom_functions_model->delete_chatbot_single_content($table_name,$id,'delete');
		
		exit();	
	}
	
	
	public function ajax_record_sort(){
		
		$device_type = isset($_POST['device_type']) ? $_POST['device_type'] : '';
		//$sortMenu = array();
		if($device_type == "mobile"){
			$responseData = isset($_POST['responseData']) ? $_POST['responseData'] : '';
			
			if(!empty($responseData)){
				
				$sortPositions = array();
				$menu = array();
				foreach($responseData as $sort_data){
					$position = trim(str_replace(')','',$sort_data['position']));
					$sortPositions[$position] = $sort_data;
				}
				
				ksort($sortPositions);
				
				$i = 0;
				foreach($sortPositions as $sort_position){
					$menu[$i] = $sort_position['record_id'];
				$i++;
				}
				
				//$sortMenu = 
			}
		}else{
			parse_str($_POST['serial'], $searcharray);
			$menu = isset($searcharray['menu']) ? $searcharray['menu'] : '';
		}
		
		
		$table_name = isset($_POST['table_name']) ? $_POST['table_name'] : '';
		
		$field_name = "id";
		if($table_name == "tblcategory"){
			$field_name = "cat_id";
		}
		
		$extra_field = (isset($_POST['extra_field']) && !empty($_POST['extra_field'])) ? $_POST['extra_field'] : '';
		$extra_value = (isset($_POST['extra_value']) && !empty($_POST['extra_value'])) ? $_POST['extra_value'] : '';
		
		if(!empty($table_name) && !empty($menu) ){
			for ($i = 0; $i < count($menu); $i++) {	
				if(!empty($extra_field) &&  !empty($extra_value)){
					
					$this->db->query("UPDATE $table_name SET `pos`=" . $i . " WHERE $field_name ='" . $menu[$i] . "'   AND $extra_field ='" . $extra_value . "'  ") or die(mysqli_error($this->db->conn_id));
				
				}else{
					
					$this->db->query("UPDATE $table_name SET `pos`=" . $i . " WHERE $field_name ='" . $menu[$i] . "' ") or die(mysqli_error($this->db->conn_id));
				}
				
			}
		}
		
		echo json_encode($menu); die;
	}
	
	
	public function ajax_update_lead_notification(){
		
		$email = (isset($_POST['lead_email']) && !empty($_POST['lead_email'])) ? $_POST['lead_email'] : '';
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		if(!empty($email) && $action == "update_lead_nofitcation"){
			
			$updateData = array('is_read_notification'=> 1);
			
			$this->query_model->updateData('tblorders', 'email', $email , $updateData);
			$this->query_model->updateData('tblbirthdayparty', 'email', $email , $updateData);
			$this->query_model->updateData('tblcontactusleads', 'email', $email , $updateData);
			$this->query_model->updateData('tbl_dojocart_orders', 'email', $email , $updateData);
			
		}
		
		echo 1; exit;
	}
	
	
	public function ajax_update_sms_notification(){
		$phone = (isset($_POST['lead_phone']) && !empty($_POST['lead_phone'])) ? $_POST['lead_phone'] : '';
		$location_id = (isset($_POST['location_id']) && !empty($_POST['location_id'])) ? $_POST['location_id'] : '';
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		if(!empty($phone) && $action == "update_lead_nofitcation"){
			
			
			
			$this->db->select(array('id','phone'));
			if(!empty($location_id)){
				$this->db->where('location_id',$location_id);
			}
			$twilio_user = $this->query_model->getBySpecific('twilio_sms_users','phone',$phone);
			if(!empty($twilio_user)){
				
				$updateData = array('is_read_msg'=> 1);
			
				$this->query_model->updateData('twilio_sms_messenger', 'sms_users_id', $twilio_user[0]->id , $updateData);
			}
			
		}
		
		echo 1; exit;
	}
	
	
	public function ajax_click_rightside_tab(){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		$view_url = (isset($_POST['view_url']) && !empty($_POST['view_url'])) ? $_POST['view_url'] : '';
		$session_type = (isset($_POST['session_type']) && !empty($_POST['session_type'])) ? $_POST['session_type'] : '';
		
		if($action == "create_session_left_side_tab"){
			
			if($session_type == "add_session"){
				$right_side_redirect_url = array('right_side_redirect_url' => $view_url);
				$this->session->set_userdata($right_side_redirect_url);
			}elseif($session_type == "delete_session"){
				$this->session->unset_userdata('right_side_redirect_url');
			}
			
		}
		
		echo 1; exit;
	}
	
public function get_most_recent_leads($date_sort = ''){
	
		$data['lead_types'] = array('email_opt_in'=>'Email Opt-in','free_trial'=>'Free Trial','paid_trial'=>'Paid Trial','upsell_trial'=>'Upsell Trial','contact_us'=>'Contact Us','dojocart'=>'Dojocart','birthday_parties'=>'Birthday Parties / Summer Camp');
		
		$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m');
			
		$data['date_sort'] =  $date_sort;
		$data['dateRanges'] = $this->getStartAndEndDate($data['date_sort']);
		//echo '<pre>'; print_r($data['dateRanges']); die;
		$lead_status = '';
		$tags = '';
		
		$search_query = array(
							'kanban_status_id' => $lead_status,
							'tags' => $tags,
							//'search_field' => 'updated_at',
							);
		
		
		$data['start_date'] = $data['dateRanges']['start_date'];
		$data['end_date'] =  $data['dateRanges']['end_date'];
		
		$lead_type =  (isset($_GET['lead_type']) && !empty($_GET['lead_type'])) ? $_GET['lead_type'] : 'all';
		$location = (isset($_GET['location']) && !empty($_GET['location'])) ? $_GET['location'] : '';
		
		$data['leads'] = array();
		$data['filterd_leads'] = array();
		
		
		if($lead_type == "all" || $lead_type == "email_opt_in"){
			$data['leads']['email_opt_in_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'email_opt_in',$location,$search_query);
		}
		
		/*if($lead_type == "all" || $lead_type == "free_trial"){
			$data['leads']['free_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'free_trial',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "paid_trial"){
			$data['leads']['paid_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'paid_trial',$location,$search_query);
		}
		
		if($lead_type == "all" || $lead_type == "upsell_trial"){
			$data['leads']['upsell_trial_leads'] = $this->getOrderLeads($data['start_date'],$data['end_date'],'upsell_trial',$location,$search_query);
		}*/
		
		if($lead_type == "all" || $lead_type == "birthday_parties"){
			$data['leads']['birthday_parties_leads'] = $this->getBirthdayPartiesLeads($data['start_date'],$data['end_date'],$search_query);
		}
		
		/*if($lead_type == "all" || $lead_type == "contact_us"){
			$data['leads']['contact_us_leads'] = $this->getContactUsLeads($data['start_date'],$data['end_date'],$location,$search_query);
		}*/
		
		if($lead_type == "all" || $lead_type == "dojocart"){
			$data['leads']['dojocart_leads'] = $this->getDojocartLeads($data['start_date'],$data['end_date'],$location,$search_query);
		}
	
		$data['custom_filterd_leads'] = array();
		if(isset($data['leads']) && !empty($data['leads'])){
			
			foreach($data['leads'] as $key=> $lead_data){ 
				$a = 0;
				if(!empty($lead_data)){
					foreach($lead_data as  $lead){
						if($lead->kanban_status_id != 6){
							
						$lead_type = str_replace('_leads','',$key);
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$created = $lead->date_added;
						}else{
							$created = $lead->created;
						}
						
						$unique_id = $lead->id.'_'.$lead->kanban_status_id.'_'.$lead_type;
						
						$user_email = strtolower(strtoupper($lead->email));
						if(!empty($user_email)){
							$lead->email = $user_email;
						}else{
							$lead->email = $lead->phone;
						}
						
						
						$data['filterd_leads'][$lead->email][$unique_id] = $lead;
						$data['filterd_leads'][$lead->email][$unique_id]->lead_type = $lead_type;
						
						if($lead_type == "birthday_parties" || $lead_type == "contact_us" ){
							$data['filterd_leads'][$lead->email][$unique_id]->created = $lead->date_added;
							$data['filterd_leads'][$lead->email][$unique_id]->offer_type = "";
							$data['filterd_leads'][$lead->email][$unique_id]->trans_status = "";
							if($lead_type == "contact_us"){
								if(!empty($lead->school)){
									$this->db->select(array('id','name'));
									$locationDetail = $this->query_model->getBySpecific('tblcontact','name',$lead->school);
									if(!empty($locationDetail)){
										$data['filterd_leads'][$lead->email][$unique_id]->location_id = $locationDetail[0]->id;
									}
								}
								
							}
						}elseif($lead_type == "dojocart"){
							$data['filterd_leads'][$lead->email][$unique_id]->location_id = $lead->location;
						}
						
						$data['custom_filterd_leads'][$lead->email][$unique_id]['created'] = $created;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['email'] = $lead->email;
						$data['custom_filterd_leads'][$lead->email][$unique_id]['unique_id'] = $unique_id;
					$a++;
					}
				  }
				}
				
			}
		}
		
		$orderLeadsSortEmail = array();
		$data['all_leads'] = array();
		$data['latest_leads'] = array();
		//$data['total_unique_leads'] = 0;
		
		
		if(isset($data['custom_filterd_leads']) && !empty($data['custom_filterd_leads'])){
			foreach($data['custom_filterd_leads'] as $lead_data){
				
				$last_date = '';
				foreach($lead_data as $key => $lead){
					if(strtotime($lead['created']) > $last_date){
						$last_date = strtotime($lead['created']);
						$orderLeadsSortEmail[$lead['email']] = $lead;
					}
				}
				//echo '<prE>'; print_r($orderLeadsSortEmail); die;
			}
			//echo '<prE>'; print_r($orderLeadsSortEmail); die;
			//ksort($orderLeadsSortEmail);
			
			if(!empty($orderLeadsSortEmail)){
				foreach($orderLeadsSortEmail as $email => $newlead_data){
					$lead = array();
					$lead = isset($data['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']]) ? $data['filterd_leads'][$newlead_data['email']][$newlead_data['unique_id']] : '';
					
					if(!empty($lead)){
						$created_date = strtotime($lead->created);
						
						if($lead->lead_type == "email_opt_in" || $lead->lead_type == "birthday_parties"){
							
							
							$this->db->limit(1);
							$this->db->order_by('id','desc');
							$this->db->where('created >',$lead->created);
							$this->db->where('offer_type !=',NULL);
							$this->db->where('trans_status !=','failed');
							$this->db->select(array('id','kanban_status_id','offer_type','trans_status','created'));
							$nextLeadRecord = $this->query_model->getBySpecific('tblorders','email',$lead->email);
							//echo '<pre>nextLeadRecord'; print_r($nextLeadRecord); die;
							if(!empty($nextLeadRecord)){
								$intro_booked_status_id = $this->query_model->getKanbanIntroBookedStatusId();
								$updateData = array('kanban_status_id'=>$intro_booked_status_id);
								
								if($lead->lead_type == "birthday_parties"){
									$this->query_model->updateData('tblorders', 'id', $lead->id , $updateData);
								}else{
									$this->query_model->updateData('tblorders', 'id', $lead->id , $updateData);
								}
								
								
								$lead->kanban_status_id = $intro_booked_status_id;
							}
							//echo '<prE>lead'; print_r($lead); die;
							//echo '<pre>nextLeadRecord'; print_r($nextLeadRecord); die;
						}
						$data['all_leads'][$created_date] = $lead;
					}
					
				}
			}
			
			
			krsort($data['all_leads']);
			//echo '<pre>data'; print_r($data['all_leads']); die;
			//$data['total_unique_leads'] = count($data['all_leads']);
			$data['latest_leads'] = array_slice($data['all_leads'], 0, 15);
		}
		
		$result = array();
		
		$most_recent_leads = $data['latest_leads'];
		unset($data);
		
	//	echo '<prE>most_recent_leads'; print_r($most_recent_leads); die;
		return $most_recent_leads;
}	



public function ajax_get_video_detail(){
	
	
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['dojo_vimeo_domain_url'] = $this->marketing_tutorials_model->get_dojo_vimeo_domain_url();
				
			$result = $this->marketing_tutorials_model->get_video_detail($_POST);
			
			foreach($result as $key => $val){
				$data[$key] = $val;
			}
			
			if(!empty($data['current_video'])){
				$album_id = (isset($_POST['album_id']) && !empty($_POST['album_id'])) ? $_POST['album_id'] : '';
				$media_id =  (isset($_POST['media_id']) && !empty($_POST['media_id'])) ? $_POST['media_id'] : '';
				$action_type = (isset($_POST['action_type']) && !empty($_POST['action_type'])) ? $_POST['action_type'] : '';
				
				if($action_type == "checkbox"){
					$this->db->where('album_id',$album_id);
					$this->db->where('media_id',$media_id);
					$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
					
					if(empty($is_watched_video)){
						$insertData = array();
						$insertData['user_id'] = $this->session->userdata('userid');
						$insertData['album_id'] = $album_id;
						$insertData['media_id'] = $media_id;
						$insertData['created'] = date('Y-m-d H:i:s');
						$insertData['updated'] = date('Y-m-d H:i:s');
						$this->query_model->insertData('tbl_marketing_video_watched',$insertData);
					}
				}
			}
		//	echo '<pre>data'; print_r($data['current_video']); die;
			
		/*$album_id = (isset($_POST['album_id']) && !empty($_POST['album_id'])) ? $_POST['album_id'] : '';
		$media_id =  (isset($_POST['media_id']) && !empty($_POST['media_id'])) ? $_POST['media_id'] : '';
		$marketing_tutorial_cat =  (isset($_POST['marketing_tutorial_cat_id']) && !empty($_POST['marketing_tutorial_cat_id'])) ? $_POST['marketing_tutorial_cat_id'] : '';
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		$action_type = (isset($_POST['action_type']) && !empty($_POST['action_type'])) ? $_POST['action_type'] : '';
	
		if(!empty($album_id) && !empty($media_id) && $action == "get_detail"){
			
			$data = array();
			
			$data['marketing_tutorial_cat_id'] = $marketing_tutorial_cat;
			
			$this->db->select(array('cat_id','cat_name','cat_slug','cat_type'));
			$this->db->where('cat_type','marketing_tutorials');
			$data['cat_detail'] = $this->query_model->getBySpecific('tblcategory','cat_id',$marketing_tutorial_cat);
			
			$this->db->select(array('id','album','pos','parent_id'));
			$this->db->where('published',1);
			$current_album = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "id", $album_id);
			
			//$this->db->select(array('id','desc','pos'));
			$this->db->where('published',1);
			$this->db->where('id',$media_id);
			$current_video = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $album_id);
			
			if(!empty($current_video)){
				if($action_type == "checkbox"){
					$this->db->where('album_id',$album_id);
					$this->db->where('media_id',$media_id);
					$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
					
					if(empty($is_watched_video)){
						$insertData = array();
						$insertData['user_id'] = $this->session->userdata('userid');
						$insertData['album_id'] = $album_id;
						$insertData['media_id'] = $media_id;
						$insertData['created'] = date('Y-m-d H:i:s');
						$insertData['updated'] = date('Y-m-d H:i:s');
						$this->query_model->insertData('tbl_marketing_video_watched',$insertData);
					}
				}
				
				$this->db->select(array('id','desc','pos','album','video_id','video_type'));
				$this->db->limit(1);
				$this->db->order_by('pos','desc');
				$this->db->where('pos <',$current_video[0]->pos);
				$this->db->where('published',1);
				$this->db->where('id !=',$media_id);
				$prev_video = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $album_id);
				
				
				if(empty($prev_video) && !empty($current_album[0]->parent_id)){
					
					$this->db->select(array('id','album','pos'));
					$this->db->limit(1);
					$this->db->order_by('pos','desc');
					$this->db->where('pos <',$current_album[0]->pos);
					$this->db->where('published',1);
					$this->db->where('id !=',$album_id);
					$this->db->where('parent_id',$current_album[0]->parent_id);
					$prev_album = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "marketing_tutorial_cat", $marketing_tutorial_cat);
					
					if(!empty($prev_album)){
						
						$this->db->select(array('id','desc','pos','album','video_id','video_type'));
						$this->db->limit(1);
						$this->db->order_by('pos','asc');
						$this->db->where('published',1);
						$prev_video = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $prev_album[0]->id);
					}
				}
				
				$this->db->select(array('id','desc','pos','album','video_id','video_type'));
				$this->db->limit(1);
				$this->db->order_by('pos','asc');
				$this->db->where('pos >',$current_video[0]->pos);
				$this->db->where('published',1);
				$this->db->where('id !=',$media_id);
				$next_video = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $album_id);
				
				if(empty($next_video) && !empty($current_album[0]->parent_id)){
					$this->db->select(array('id','album','pos'));
					$this->db->limit(1);
					$this->db->order_by('pos','asc');
					$this->db->where('pos >',$current_album[0]->pos);
					$this->db->where('published',1);
					$this->db->where('id !=',$album_id);
					$this->db->where('parent_id',$current_album[0]->parent_id);
					$next_album = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "marketing_tutorial_cat", $marketing_tutorial_cat);
					//echo '<pre>next_album'; print_r($next_album); die;
					if(!empty($next_album)){
						
						$this->db->select(array('id','desc','pos','album','video_id','video_type'));
						$this->db->limit(1);
						$this->db->order_by('pos','asc');
						$this->db->where('published',1);
						$next_video = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $next_album[0]->id);
					}
				}
				
			}
			
			$data['current_video'] = !empty($current_video) ? $current_video : '';
			$data['current_album'] = !empty($current_album) ? $current_album : '';
			$data['prev_video'] = !empty($prev_video) ? $prev_video : '';
			$data['next_video'] = !empty($next_video) ? $next_video : '';
			
			$data['main_album_id'] = (isset($_POST['main_album_id']) && !empty($_POST['main_album_id'])) ? $_POST['main_album_id'] : '';
			$data['main_media_id'] =  (isset($_POST['main_media_id']) && !empty($_POST['main_media_id'])) ? $_POST['main_media_id'] : '';
			$data['main_video_type'] =  (isset($_POST['main_video_type']) && !empty($_POST['main_video_type'])) ? $_POST['main_video_type'] : '';
			$data['main_video_id'] =  (isset($_POST['main_video_id']) && !empty($_POST['main_video_id'])) ? $_POST['main_video_id'] : '';
			$data['main_marketing_tutorial_cat_id'] =  (isset($_POST['main_marketing_tutorial_cat_id']) && !empty($_POST['main_marketing_tutorial_cat_id'])) ? $_POST['main_marketing_tutorial_cat_id'] : '';
			
			
		}*/
		
		$this->load->view('admin/ajax_get_video_detail',$data);
		
	}
	
}

public function ajax_dashboard_video_popup(){
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		$result['dojo_vimeo_domain_url'] = $this->marketing_tutorials_model->get_dojo_vimeo_domain_url();
				
		$data['current_video'] = $this->marketing_tutorials_model->dashboard_video_popup($_POST);
		
		/*$album_id = (isset($_POST['album_id']) && !empty($_POST['album_id'])) ? $_POST['album_id'] : '';
		$media_id =  (isset($_POST['media_id']) && !empty($_POST['media_id'])) ? $_POST['media_id'] : '';
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		$data = array();
		if(!empty($album_id) && !empty($media_id) && $action == "dashboard_video_popup"){
			
			$this->db->select(array('id','desc','pos','album','video_id','video_type'));
			$this->db->limit(1);
			$this->db->order_by('pos','asc');
			$this->db->where('published',1);
			$this->db->where('id',$media_id);
			$data['current_video'] = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $album_id);
			
		}*/
	}
	
	$this->load->view('admin/ajax_dashboard_video_popup',$data);
}
public function ajax_save_watched_videos(){
	$is_logged_in = $this->session->userdata('is_logged_in');
	if(!empty($is_logged_in) && $is_logged_in == true){
	
		$album_id = (isset($_POST['album_id']) && !empty($_POST['album_id'])) ? $_POST['album_id'] : '';
		$media_id =  (isset($_POST['media_id']) && !empty($_POST['media_id'])) ? $_POST['media_id'] : '';
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		$result = array();
		$result['res'] = 0;
		
		if(!empty($album_id) && !empty($media_id) && $action == "save_watched_videos"){
			$this->db->where('album_id',$album_id);
			$this->db->where('media_id',$media_id);
			$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
			
			if(empty($is_watched_video)){
				
				$insertData = array();
				$insertData['user_id'] = $this->session->userdata('userid');
				$insertData['album_id'] = $album_id;
				$insertData['media_id'] = $media_id;
				$insertData['created'] = date('Y-m-d H:i:s');
				$insertData['updated'] = date('Y-m-d H:i:s');
				$this->query_model->insertData('tbl_marketing_video_watched',$insertData);
				
				$result['res'] = 1;
			}
		}
		
		echo json_encode($result); die;
	}
}

public function ajax_watched_album_videos(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
		
		$result['dojo_vimeo_domain_url'] = $this->marketing_tutorials_model->get_dojo_vimeo_domain_url();
				
		$records = $this->marketing_tutorials_model->watched_album_videos($_POST);
		
		foreach($records as $key => $val){
			$result[$key] = $val;
		}
		
		if(isset($result['media_records']) && !empty($result['media_records'])){
			foreach($result['media_records'] as $media_record){
				
				$this->db->where('album_id',$media_record->album_id);
				$this->db->where('media_id',$media_record->media_id);
				
				$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
				
				if(empty($is_watched_video)){
					$insertData = array();
					$insertData['user_id'] = $this->session->userdata('userid');
					$insertData['album_id'] = $media_record->album_id;
					$insertData['media_id'] = $media_record->media_id;
					$insertData['created'] = date('Y-m-d H:i:s');
					$insertData['updated'] = date('Y-m-d H:i:s');
					$this->query_model->insertData('tbl_marketing_video_watched',$insertData);
				}
			}
		}
		
		
			
		/*$album_id = (isset($_POST['album_id']) && !empty($_POST['album_id'])) ? $_POST['album_id'] : '';
		$media_id =  (isset($_POST['media_id']) && !empty($_POST['media_id'])) ? $_POST['media_id'] : '';
		$marketing_tutorial_cat =  (isset($_POST['marketing_tutorial_cat_id']) && !empty($_POST['marketing_tutorial_cat_id'])) ? $_POST['marketing_tutorial_cat_id'] : '';
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		$result = array();
		$result['res'] = 0;
		$album_ids = array();
		if(!empty($album_id) && !empty($media_id) && $action == "update_viewed_video"){
			
			$this->db->select(array('id','album','type','parent_id'));
			$album_detail = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "id", $album_id);
			
			if(!empty($album_detail) && !empty($album_detail[0]->parent_id)){
				
				$this->db->select(array('id','album','type'));
				$this->db->order_by('pos','asc');
				$this->db->where('published',1);
				$courseLessons = $this->query_model->getbySpecific("tbl_marketing_tutorial_galleryname", "parent_id", $album_detail[0]->parent_id);
				
				if(!empty($courseLessons)){
					foreach($courseLessons as $course_lesson){
						$album_ids[$course_lesson->id] = $course_lesson->id;
					}
				}else{
					$album_ids[$album_id] = $album_id; 
				}
			}else{
				$album_ids[$album_id] = $album_id; 
			}
			
			if(!empty($album_ids)){
				
				foreach($album_ids as $album_id){
					
					$this->db->select(array('id'));
					$this->db->order_by('pos','asc');
					$this->db->where('published',1);
					$album_videos = $this->query_model->getbySpecific("tbl_marketing_tutorial_media", "album", $album_id);
					
					if(!empty($album_videos)){
						$result['res'] = 1;
						foreach($album_videos as $media){
							$result['media_ids'][$media->id] = $media->id;
							
							$this->db->where('album_id',$album_id);
							$this->db->where('media_id',$media->id);
							$is_watched_video = $this->query_model->getBySpecific('tbl_marketing_video_watched','user_id',$this->session->userdata('userid'));
							
							if(empty($is_watched_video)){
								$insertData = array();
								$insertData['user_id'] = $this->session->userdata('userid');
								$insertData['album_id'] = $album_id;
								$insertData['media_id'] = $media->id;
								$insertData['created'] = date('Y-m-d H:i:s');
								$insertData['updated'] = date('Y-m-d H:i:s');
								$this->query_model->insertData('tbl_marketing_video_watched',$insertData);
							}
							
						}
					}
				}
			}
			
		}*/
		
		echo json_encode($result); die;
	}
}
	
}