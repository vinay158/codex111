<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Dojo_AI extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
	}
	
	public function index()
	{
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$dojo_ai_api = $this->query_model->checkDojoAIApiIsActive();
		
		if($dojo_ai_api == 0){
			redirect('/admin');
		}else{
			if($data['user_level'] != 1){
				$userPermissions = $this->query_model->getUserPermission($this->session->userdata('userid'));
				if(!empty($userPermissions) && strstr($userPermissions[0]->slug, 'admin/dojo-AI')){
					
				}else{
					redirect('admin/dashboard');
				}
				
			}
		}
		
		
		
		$data = array();
		$data['title'] = 'Dojo A.I.';
		
		$ai_tabs = array(
						'general_copywriting'=>'General Copywriting',
						'blog_and_article_writing'=>'Blog & Article Writing',
						'advertising_copy'=>'Advertising Copy',
						'need_ideas'=>'Need Ideas?',
						'event_planner'=>'Event Planner'
					);
		$ai_features = array(
							'general_copywriting' => array(
									'title'=>'General Copywriting',
									'icon' => 'fa fa-bolt',
									'features' => array(
												'google_ads'=> array('title'=>'Google Ads Copy','icon'=>'typcn typcn-social-google-plus','desc'=>'Smart online marketing through Google Ads.','is_duplicate'=>0,'form_number'=>'form_1'),
												
												'facebook_ads'=> array('title'=>'Facebook Ads Copy','icon'=>'typcn typcn-social-facebook','desc'=>'Generate engaging and high converting sales copy.','is_duplicate'=>0,'form_number'=>'form_1'),
												
												'generate_email_newsletter'=> array('title'=>'Generate Email Newsletter Copy','icon'=>'fa fa-paper-plane','desc'=>'Use AI to come up with the copy for your newsletter to stay top of mind!','is_duplicate'=>0,'form_number'=>'form_2'),
												
												'generate_sales_email_script'=> array('title'=>'Generate Sales Email Script','icon'=>'fa fa-bullhorn','desc'=>'Need help developing your sales copy? Use this!','is_duplicate'=>0,'form_number'=>'form_1'),
												
												'generate_an_article'=> array('title'=>'Generate An Article','icon'=>'fa fa-paragraph','desc'=>'Need an article written? Get inspiration from AI.','is_duplicate'=>0,'form_number'=>'form_3'),
												
												'generate_video_script_for_tiktok'=> array('title'=>'Generate Video Script For TikTok','icon'=>'fa fa-play-circle','desc'=>'Generate fast-paced video scripts for TikTok & Instagram.','is_duplicate'=>0,'form_number'=>'form_4'),
												
										)
							),
							'blog_and_article_writing' => array(
									'title'=>'Blog & Article Writing',
									'icon' => 'fa fa-align-left',
									'features' => array(
												'generate_content_ideas'=> array('title'=>'Generate Content Ideas','icon'=>'fa fa-expand','desc'=>'Automate your content creation!','is_duplicate'=>0,'form_number'=>'form_5'),
												
												'generate_an_article'=> array('title'=>'Generate An Article','icon'=>'fa fa-paragraph','desc'=>'Need an article written? Get inspiration from AI.','is_duplicate'=>1,'form_number'=>'form_3'),
											)
							),
							'advertising_copy' => array(
									'title'=>'Advertising Copy',
									'icon' => 'typcn typcn-social-facebook',
									'features' => array(
												'google_ads'=> array('title'=>'Google Ads Copy','icon'=>'typcn typcn-social-google-plus','desc'=>'Smart online marketing through Google Ads.','is_duplicate'=>1,'form_number'=>'form_1'),
													
												'facebook_ads'=> array('title'=>'Facebook Ads Copy','icon'=>'typcn typcn-social-facebook','desc'=>'Generate engaging and high converting sales copy.','is_duplicate'=>1,'form_number'=>'form_1'),
												
												'generate_instagram_captions'=> array('title'=>'Generate Instagram Captions','icon'=>'typcn typcn-social-instagram','desc'=>'Instantly generate engaging captions','is_duplicate'=>0,'form_number'=>'form_6'),
												
												'twitter_tweet_ideas'=> array('title'=>'Twitter Tweet Ideas','icon'=>'typcn typcn-social-twitter','desc'=>'The perfect tweets to keep your timeline engaged!','is_duplicate'=>0,'form_number'=>'form_1'),
												
												'generate_video_script_for_tiktok'=> array('title'=>'Generate Video Script For TikTok','icon'=>'fa fa-play-circle','desc'=>'Generate fast-paced video scripts for TikTok & Instagram.','is_duplicate'=>1,'form_number'=>'form_4'),
											)
							),
							'need_ideas' => array(
									'title'=>'Need Ideas?',
									'icon' => 'fa fa-magic',
									'features' => array(
												'ask_question'=> array('title'=>'Ask Me A Question','icon'=>'fa fa-question-circle','desc'=>'Better than Google!','is_duplicate'=>0,'form_number'=>'form_7'),
											)
							),
							'event_planner' => array(
									'title'=>'Event Planner',
									'icon' => 'fa fa-coffee',
									'features' => array(
												'event_plan_creator'=> array('title'=>'Event Plan & Description Creator','icon'=>'fa fa-thumbs-up','desc'=>'Let AI plan your next event!','is_duplicate'=>0,'form_number'=>'form_8'),
											)
							)
						);
		
		
		
		
		$data['ai_tabs'] = $ai_tabs;
		$data['ai_features'] = $ai_features;
		
		//echo '<pre>ai_features'; print_r($data); die;
		$this->load->view('admin/dojo_ai', $data);
	}
	
	
public function ajax_ai_search_form(){
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$search_form_number = (isset($_POST['tool_form_number']) && !empty($_POST['tool_form_number'])) ? $_POST['tool_form_number'] : '';
			
			if(isset($_POST['action']) && $_POST['action'] == "ai_search_form_build" && !empty($search_form_number)){
				
				$form_fields = $this->form_fields_list();
				
				$data['search_form_fields'] = isset($form_fields[$search_form_number]) ? $form_fields[$search_form_number] : '';
				$data['search_form_number'] = $search_form_number;
				
				$data['ai_tab_key'] = (isset($_POST['ai_tab_key']) && !empty($_POST['ai_tab_key'])) ? $_POST['ai_tab_key'] : '';
				$data['tool_key'] = (isset($_POST['tool_key']) && !empty($_POST['tool_key'])) ? $_POST['tool_key'] : '';
				
				$this->load->view('admin/ajax_ai_search_form', $data);
			
		}
	}
}

public function ajax_get_ai_result(){
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		if(isset($_POST['action']) && $_POST['action'] == "ai_search_form" && isset($_POST['formData']) && !empty($_POST['formData'])){
			$result = array();
			$result['res'] = 0;
			$result['result'] = '';
			
			$formData = [];
			parse_str($_POST['formData'], $formData);
			
			$user_id = $this->session->userdata('userid');
			$user_level=$this->session->userdata['user_level'];
			$ai_tab_key = (isset($formData['ai_tab_key']) && !empty($formData['ai_tab_key'])) ? $formData['ai_tab_key'] : '';
			$tool_key = (isset($formData['tool_key']) && !empty($formData['tool_key'])) ? $formData['tool_key'] : '';
			
			$current_time = date('Y-m-d H:i:s');
			$start_date = date('Y-m-d H:i:s',strtotime('-1 days',strtotime($current_time)));
			
			$total_user_search = array();
			if($user_level != 1){
				$this->db->where('ai_tab_key',$ai_tab_key);
				$this->db->where('tool_key',$tool_key);
				$this->db->where('created_at >=',$start_date);
				$total_user_search = $this->query_model->getBySpecific('dojo_ai_searches','user_id',$user_id);
				
			}
			
			$search_limit = ($_SERVER['HTTP_HOST'] == "localhost") ? 20 : 5;
			if(!empty($total_user_search) && count($total_user_search) >= $search_limit){
				$result['result'] = "Sorry, we can't search. You've reached the maximum attempts allowed for this tool.";
			}else{
				
				$result['res'] = 1;
				$product_or_service_name = (isset($formData['input']['product_or_service_name']) && !empty($formData['input']['product_or_service_name'])) ? $formData['input']['product_or_service_name'] :'';
				$product_or_service_description = (isset($formData['input']['product_or_service_description']) && !empty($formData['input']['product_or_service_description'])) ? $formData['input']['product_or_service_description'] :'';
				$tone_of_voice = (isset($formData['input']['tone_of_voice']) && !empty($formData['input']['tone_of_voice'])) ? $formData['input']['tone_of_voice'] :'';
				$word_count = (isset($formData['input']['word_count']) && !empty($formData['input']['word_count'])) ? $formData['input']['word_count'] :'';
				$subject = (isset($formData['input']['subject']) && !empty($formData['input']['subject'])) ? $formData['input']['subject'] :'';
				$context = (isset($formData['input']['context']) && !empty($formData['input']['context'])) ? $formData['input']['context'] :'';
				$industry_type = (isset($formData['input']['industry_type']) && !empty($formData['input']['industry_type'])) ? $formData['input']['industry_type'] :'';
				$question = (isset($formData['input']['question']) && !empty($formData['input']['question'])) ? $formData['input']['question'] :'';
				$event_name = (isset($formData['input']['event_name']) && !empty($formData['input']['event_name'])) ? $formData['input']['event_name'] :'';
				$short_desctiption = (isset($formData['input']['short_desctiption']) && !empty($formData['input']['short_desctiption'])) ? $formData['input']['short_desctiption'] :'';
				$number_of_days = (isset($formData['input']['number_of_days']) && !empty($formData['input']['number_of_days'])) ? $formData['input']['number_of_days'] :'';
				$location = (isset($formData['input']['location']) && !empty($formData['input']['location'])) ? $formData['input']['location'] :'';
				
				
				$search_string = "";
				$search_heading = "";
				$max_length = 1750;
				//echo '<pre>formData'; print_r($formData); die;
				if($tool_key == "google_ads"){
					$search_heading = "Google Ad";
					/*$max_length = 80;
					$search_string = "create google ad for the following \n product or service: $product_or_service_name \n description: $product_or_service_description ";*/
					$max_length = 120;
					$search_string = "create google ad for the following \n product or service: $product_or_service_name \n description: $product_or_service_description  \n create 3 headlines maxlength 40 characters \n create 2 descriptions maxlength 100 characters";
					
				}elseif($tool_key == "facebook_ads"){
					$search_heading = "Facebook Ad";
					
					/*$max_length = 70;
					$search_string = "write facebook ad for the following \n product or service: $product_or_service_name \n description: $product_or_service_description \n  1 headline maxlength 40 characters \n 1 description maxlength 130 characters";*/
					
					$max_length = 130;
					$search_string = "create facebook ad for the following \n product or service: $product_or_service_name \n description: $product_or_service_description \n  1 description maxlength 120 characters \n 1 headline maxlength 40 characters  \n 1 text maxlength 30 characters without double quotes and asterisk symbol";
					
				}elseif($tool_key == "generate_email_newsletter"){
					$max_length = 250;
					$search_heading = "Newsletter Email";
					$search_string = "Write an Email in between 200-300 words based on the following \n Tone of Voice: $tone_of_voice \n name of product or service: $product_or_service_name \n product or service description: $product_or_service_description \n type: campaign strategy short email";
				
				}elseif($tool_key == "generate_sales_email_script"){
					$search_heading = "Sales Email Script";
					$max_length = 180;
					$search_string = "generate or write an sales outreach Email in between 70-125 words, based on the following  \n  name of product or service: $product_or_service_name  \n  product or service description: $product_or_service_description";
				
				}elseif($tool_key == "generate_an_article"){  /*** pending ***/
					$search_heading = "An Article";
					$max_length = 440;
					$search_string = "write short eassy based on the following \n subject of article: $subject \n product or service description: $product_or_service_description  \n word count: $word_count";
				
				}elseif($tool_key == "generate_video_script_for_tiktok"){
					$search_heading = "Video script for tiktok";
					$max_length = 200;
					$search_string = "create short video script in less than 200 words based on the following \n subject of article: $product_or_service_name \n product or service description: $product_or_service_description \n context: $context";
				
				}elseif($tool_key == "generate_content_ideas"){
					$search_heading = "Content ideas";
					$max_length = 200;
				   $search_string = "Give me some content marketing ideas based on the following industry: \n Industry: $industry_type";
				
				}elseif($tool_key == "generate_instagram_captions"){
					$search_heading = "Instagram Captions";
					$max_length = 60;
				  $search_string = "Write instagram caption based on the following \n tone of voice: $tone_of_voice \n context: $context  maxlength 150 characters";
				
				}elseif($tool_key == "twitter_tweet_ideas"){
					$search_heading = "Twitter tweet ideas";
					$max_length = 200;
				  $search_string = "Give me few short tweet ideas based on following \n name of product or service:    $product_or_service_name \n description: $product_or_service_description";
				
				}elseif($tool_key == "ask_question"){
					$search_heading = "Question - Answer";
					$max_length = 180;
				    $search_string = "write answer for the following question \n question: $question";
				
				}elseif($tool_key == "event_plan_creator"){
					$search_heading = "Event Plan";
					//$max_length = 180;
				    $search_string = "Act like an event planner for my travel plans based on following \n Name of Event: $event_name \n Short description: $short_desctiption \n Number Of Days: $number_of_days \n Location: $location \n Please give me an agenda for the event.";
				}
					
				//echo $search_string; die;
				//$search_string = "Generate Website & Funnel Copy for karate classes of dojo academy product.";
				$search_result = $this->getCurlAiResult($search_string,$max_length,$tool_key);
				
				$result['search_string'] =$search_string;
				$result['search_heading'] =$search_heading.':<br/>';
				$result['result'] = isset($search_result['text']) ? $search_result['text'] : '';
				$result['res'] = isset($search_result['res']) ? $search_result['res'] : 0;
				$result['error'] = isset($search_result['error']) ? $search_result['error'] : '';
				//$result['access_token'] = isset($search_result['access_token']) ? $search_result['access_token'] : '';
				
				$user_searches = !empty($total_user_search) ? count($total_user_search) + 1 : 1;
				$result['pending_limits'] = ($user_level != 1) ? $search_limit - $user_searches : "";
				
				if($search_result['res'] == 1){
					$insertData = array();
					$insertData['user_id'] = $user_id;
					$insertData['ai_tab_key'] = $ai_tab_key;
					$insertData['tool_key'] = $tool_key;
					$insertData['created_at'] = date('Y-m-d H:i:s');
					
					$this->query_model->insertData('dojo_ai_searches',$insertData);
				}
				
			}
		
			echo json_encode($result); die;
			
			
		}
	
	}
}


public function getCurlAiResult($search_string, $max_length,$tool_key){
	
	
	
	$search_array = array();
	//$search_array['model'] = 'text-davinci-003';
	//$search_array['model'] = 'gpt-3.5-turbo';
	$search_array['model'] = 'gpt-4-turbo';
	//$search_array['prompt'] = $search_string;
	$search_array['messages'] = array(array('role'=>'user','content'=>$search_string));
	$search_array['temperature'] = 0.7;
	$search_array['max_tokens'] = $max_length;
	$search_array['top_p'] = 1;
	$search_array['frequency_penalty'] = 0;
	$search_array['presence_penalty'] = 0;

//echo '<pre>search_array'; print_r($search_array); die;
	$result = array();
	$result['res'] = 0;
	$result['error'] = '';
	
	$search_json = json_encode($search_array);
	//echo '<pre>search_json'; print_r($search_json); die;
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->type == 1 && !empty($dojoAIApi[0]->access_token)){
		
		$access_token = $dojoAIApi[0]->access_token;
		//$result['access_token'] = $access_token;
		$curl = curl_init();

		curl_setopt_array($curl, array(
		CURLOPT_URL => 'https://api.openai.com/v1/chat/completions',
		//CURLOPT_URL => 'https://api.openai.com/v1/completions',
		CURLOPT_RETURNTRANSFER => true,
		CURLOPT_ENCODING => '',
		CURLOPT_MAXREDIRS => 10,
		CURLOPT_TIMEOUT => 0,
		CURLOPT_FOLLOWLOCATION => true,
		CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		CURLOPT_CUSTOMREQUEST => 'POST',
		CURLOPT_POSTFIELDS =>$search_json,
		CURLOPT_HTTPHEADER => array(
		"Authorization: Bearer $access_token", //dojodeveloper3@gmail.com
		'Content-Type: application/json'
		),
		));

		$response = curl_exec($curl);

		curl_close($curl);

		if(!empty($response)){
			$response = json_decode($response,true);
			
			//$response =( isset($response['response']) && !empty($response['response'])) ? $response['response'] : '';
			//$result['response'] = $response;
			
			if(isset($response['id']) && !empty($response['id'])){
				if(isset($response['choices'][0]['message']['content']) && !empty($response['choices'][0]['message']['content'])){
					$result['res'] = 1;
					
					$result_text = $response['choices'][0]['message']['content'];
					
					if($tool_key == "facebook_ads"){
						
						$result_text = str_replace('Description:','Primary Text:',$result_text);
						$result_text = str_replace('Text:','Description:',$result_text);
						$result_text = str_replace('Primary Description:','Primary Text:',$result_text);
					}
					$result['text'] = $result_text;
				}
			}
			
			$error_msg = "";
			if(isset($response['error']) && !empty($response['error'])){
				if(isset($response['error']['message']) && !empty($response['error']['message'])){
					$error_msg .= $response['error']['message'];
				}
				
				if(isset($response['error']['code']) && !empty($response['error']['code'])){
					$error_msg .= '<br/>Error Code : '.$response['error']['code'];
				}
			}
			
			$result['error'] = $error_msg;
			/*if(isset($response['id']) && !empty($response['id'])){
				if(isset($response['choices'][0]['text']) && !empty($response['choices'][0]['text'])){
					$result['res'] = 1;
					
					$result_text = $response['choices'][0]['text'];
					
					if($tool_key == "facebook_ads"){
						
						$result_text = str_replace('Description:','Primary Text:',$result_text);
						$result_text = str_replace('Text:','Description:',$result_text);
						$result_text = str_replace('Primary Description:','Primary Text:',$result_text);
					}
					$result['text'] = $result_text;
				}
			}*/
		}
	}
	
	
	return $result;
}

public function form_fields_list(){
	$form_fields = array(
					'form_1'=> array(
							'product_or_service_name' => "What's the name of your product or service?",
							'product_or_service_description' => "What does your product or service do? (Description)",
						),
					'form_2'=> array(
							'tone_of_voice' => "Tone of Voice (e.g Friendly, Professional, Witty, etc)",
							'product_or_service_name' => "What's the name of your product or service?",
							'product_or_service_description' => "What does your product or service do? (Description)",
						),
					'form_3'=> array(
							'subject' => "Subject of Article",
							'product_or_service_description' => "What does your product or service do? (Description)",
							'word_count' => "Word Count",
						),
					'form_4'=> array(
							'product_or_service_name' => "What's the name of your product or service?",
							'product_or_service_description' => "What does your product or service do? (Description)",
							'context'=>"What's the context? (business, motivational, travel, etc)"
						),
					'form_5'=> array(
							'industry_type' => "What Industry are you in?",
						),
					'form_6'=> array(
							'tone_of_voice' => "Tone of Voice (e.g Friendly, Professional, Witty, etc)",
							'context'=>"What's the context? (business, motivational, travel, etc)"
						),
					'form_7'=> array(
							'question' => "Question",
						),
					'form_8'=> array(
							'event_name' => "Name of Event",
							'short_desctiption' => "Short description",
							'number_of_days' => "Number Of Days",
							'location' => "Location",
						),
					);
					
	return $form_fields;
}
	
}