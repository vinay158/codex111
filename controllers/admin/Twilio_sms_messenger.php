<?php 
class Twilio_sms_messenger extends CI_Controller{
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		
		if($twilio_chat_api_is_active == 0){
			redirect('/admin');
		}
		
	}
	
	function index(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			$data['title'] = "SMS messenger";
			$data['link_type'] = "twilio_sms_messenger";
			
			$this->db->where('id',1);
			$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
			$data['allLocations'] = array();
			
					
			$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
			
			$calendar_flow_query = '';
			$location_query = ' and location_id = 0';
			$selected_location_slug = '';
			$selected_location_id = 0;
			$twilio_admin_phone_numbers = array();
			
			if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
				
				if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
					$this->db->where('sms_flow_type',$twilioChatApi[0]->twilio_sms_flow_type);
					$twilio_sms_flows = $this->query_model->getBySpecific('twilio_sms_flows','page_url','appointment_calendar_sms');
					
					$calendar_flow_query = !empty($twilio_sms_flows) ? ' and sms_flow_id != '. $twilio_sms_flows[0]->id : '';
					
				}
				
				if($twilioChatApi[0]->multi_twilio_check == 1 && $data['multi_location'][0]->field_value == 1){
					
					$my_mainLocation = $this->query_model->getMainLocation();
					
					
					$this->db->select(array('id','name','slug','twilio_admin_phone_number'));
					$this->db->where("published", 1);
					$this->db->where("location_type", 'regular_link');
					$this->db->order_by('pos', 'asc');
					$data['allLocations'] = $this->query_model->getbyTable("tblcontact");
					
					if($this->uri->segment(3) != ""){
						$this->db->select(array('id','name','slug'));
						$location_detail = $this->query_model->getBySpecific('tblcontact','slug',$this->uri->segment(3));
						
						if(!empty($location_detail)){
							$selected_location_slug = !empty($location_detail) ? $location_detail[0]->slug : '';
							$location_query = ' and location_id = '.$location_detail[0]->id;
							$selected_location_id = $location_detail[0]->id;
						}
						
					}else{
						if(isset($_GET['location_id']) && !empty($_GET['location_id'])){
							$this->db->select(array('id','name','slug'));
							$location_detail = $this->query_model->getBySpecific('tblcontact','id',$_GET['location_id']);
							
							if(!empty($location_detail)){
								$selected_location_slug = !empty($location_detail) ? $location_detail[0]->slug : '';
								$location_query = ' and location_id = '.$location_detail[0]->id;
								$selected_location_id = $location_detail[0]->id;
							}
						}else{
							$selected_location_slug = $my_mainLocation[0]->slug;
							$location_query = ' and location_id = '.$my_mainLocation[0]->id;
							$selected_location_id = $my_mainLocation[0]->id;
						}
						
					}
					
					if(!empty($data['allLocations'])){
						foreach($data['allLocations'] as $location_data){
							if(isset($location_data->twilio_admin_phone_number) && !empty($location_data->twilio_admin_phone_number)){
								$twilio_admin_phone_numbers[$location_data->twilio_admin_phone_number] = $location_data->twilio_admin_phone_number;
							}
							
						}
					}
				}else{
					$twilio_admin_phone_numbers[$twilioChatApi[0]->twilio_admin_phone_number] = $twilioChatApi[0]->twilio_admin_phone_number;
				}
			}
			
			$data['twilio_admin_phone_numbers'] = $twilio_admin_phone_numbers;
			$data['selected_location_slug'] = $selected_location_slug;
			$data['selected_location_id'] = $selected_location_id;
			//echo $location_query; die;
			
			$data['lead_users'] = $this->db->query("SELECT `id`,`name`,`phone`,`email`,`last_updated_date`,`location_id`, (select count(*) from twilio_sms_messenger where sms_users_id = twilio_sms_users.id and is_read_msg = 0  and sender_by = 'student' ) as total_msgs FROM `twilio_sms_users` WHERE is_deleted = 0 and  conversation_type != 'admin' ".$calendar_flow_query. $location_query." order by last_updated_date DESC")->result();
			
			//echo '<pre>'; print_r($data['lead_users']); die;
			
			/*date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
			if (date_default_timezone_get()) {
				echo 'date_default_timezone_set: ' . date_default_timezone_get() . '<br />';
			}*/
			
			$this->load->view('admin/twilio_sms_messenger',$data);
		
		}else{
			redirect("admin/login");
		}

	}
	
	public function get_twilio_user_msgs(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if(isset($_POST['action']) && $_POST['action'] == "get_user_msgs" ){
				
				$user_id = (isset($_POST['user_id']) && !empty($_POST['user_id'])) ? $_POST['user_id'] : '';
				$user_number = (isset($_POST['user_number']) && !empty($_POST['user_number'])) ? $_POST['user_number'] : '';
				
				if(!empty($user_id)){
					
					$is_mobile_and_tablet =  $this->query_model->detectUserAgentDevice('', 'only_mobile');  
					$is_tablet_device =  $this->query_model->detectUserAgentDevice('tablet', ''); 
					
					if($is_mobile_and_tablet == 1 || $is_tablet_device == 1){
						$right_side_redirect_url = array('right_side_redirect_url' => $user_number);
						$this->session->set_userdata($right_side_redirect_url);
					}
					
				
					$this->db->set('is_read_msg',1);
					$this->db->where('sms_users_id',$user_id);
					$this->db->update('twilio_sms_messenger');
					
					$this->db->select(array('id','name','email','phone','last_updated_date','chat_conversation_sid'));
					$this->db->order_by('last_updated_date','desc');
					$this->db->where('id',$user_id);
					$data['sms_user_detail'] = $this->query_model->getbySpecific('twilio_sms_users','is_deleted',0);
					
					
					$this->db->select(array('id','sender_by','message','created','chat_message_sid','template_msg_status'));
					$this->db->order_by('created','asc');
					$this->db->where('sms_users_id',$user_id);
					$data['messages'] = $this->query_model->getbySpecific('twilio_sms_messenger','is_deleted',0);
					//echo '<pre>data'; print_r($data); die;
					$this->load->view('admin/ajax_twilio_user_msgs', $data);
					
				}
			}
		}
	}
	
	
	
	public function print_pdf_twilio_user_msgs(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		//$_POST['action'] = 'get_user_msgs';
		//$_POST['user_id'] = 180;
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			//if(isset($_POST['action']) && $_POST['action'] == "get_user_msgs" ){
				
				$user_id = $this->uri->segment(4);
				
				if(!empty($user_id)){
					
					$this->db->select(array('id','name','email','phone','last_updated_date','chat_conversation_sid'));
					$this->db->order_by('last_updated_date','desc');
					$this->db->where('id',$user_id);
					$sms_user_detail = $this->query_model->getbySpecific('twilio_sms_users','is_deleted',0);
					
					
					$this->db->select(array('id','sender_by','message','created','chat_message_sid','template_msg_status'));
					$this->db->order_by('created','asc');
					$this->db->where('sms_users_id',$user_id);
					$messages = $this->query_model->getbySpecific('twilio_sms_messenger','is_deleted',0);
					
					//echo '<pre>messages'; print_r($messages); die;
					
					$pdf_contant = "";
					$pdf_contant .= '
					<html>
					<head>
						 <link rel="stylesheet" type="text/css" href="http://localhost/dojo_demov5/assets_admin/css/dojo-sms-messanger.css">
						</head>
						<body class="az-body az-body-sidebar " >
							 <div class="az-content-body-left  advanced_page custom_full_page twilio_sms_chat_page" >
								   <div class="row row-sm">
									  <div class="col-sm-12 col-xl-12"  >
										<div class="card pd-sm-20 chat-page">
											<div class="container">
											<div class="az-content az-content-app pd-b-0">
											  <div class="container">
												<div class="az-content-body az-content-body-chat right_sidebar_box">
												 <div id="" class="az-chat-body">';
					$pdf_contant .= ' <h3 class="username_heading">'.$sms_user_detail[0]->name.'</h3>
										<div class="content-inner ">';
					
							if(!empty($sms_user_detail)){
								if(!empty($messages)){
					
					
									$last_msg_date = '';
									foreach($messages as $msg){
										
									$msg_date = date('Y-m-d', strtotime($msg->created));
										
									if($last_msg_date != $msg_date){ 
									
										$last_msg_date = $msg_date;
										$date_time_ago  = $this->query_model->getTimeAgo($msg_date, 'day_format');
										
										$msg_sending_date = ($date_time_ago != "Today" && $date_time_ago != "Yesterday") ? '( '.date('l, M d, Y ',strtotime($msg_date)).' )' : '';
										$pdf_contant .= ' <div class="az-chat-time " style="width:100%; text-align:center;padding-top:20px"><span style="margin-top:10px;padding-top:10px;font-size: 9px;font-weight: bold;text-transform: uppercase;letter-spacing: 1px;">'.$date_time_ago.$msg_sending_date.' </span></div>';
									}
									
									
									
									$flex_row_reverse_cls = ($msg->sender_by == "admin") ? ' flex-row-reverse' : '';
									$user_img_exist_cls = (isset($user_image) && !empty($user_image)) ? "user_img_exist" : '';
									$user_name = !empty($sms_user_detail[0]->name) ? explode(' ',$sms_user_detail[0]->name) : '';
									$user_first_name = (isset($user_name[0]) && !empty($user_name[0])) ? $user_name[0] : '';
									$user_heading = ($msg->sender_by == "admin") ? 'From: Admin' : 'From User: '.ucfirst($user_first_name);
									$created_date = date('h:i a', strtotime($msg->created));
									$msg_margin_cls = ($msg->sender_by == "admin") ? 'margin-left:30%' : 'margin-right:30%';
									$username_position_cls = ($msg->sender_by == "admin") ? 'text-align:right' : 'text-align:left';
									
									$formData = array('name'=>$sms_user_detail[0]->name,'phone'=> $sms_user_detail[0]->phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
											$formData['twilio_msg_user_id'] = $sms_user_detail[0]->id;
										$message = nl2br($msg->message);
										
									$pdf_contant .= ' <div class="media no-page-break twilio_single_msg msg_'.$msg->chat_message_sid.' '.$flex_row_reverse_cls.' " style="'.$msg_margin_cls.'"><div class="az-img-user online  '.$user_img_exist_cls.' "></div><div class="media-body"><div class="chat_user_name" style="'.$username_position_cls.'"><p style="font-size: 10px;">'.$user_heading.'</p></div>
									  <div class="az-msg-wrapper"  style="font-size:10px">'.$this->query_model->replaceAutoResponderVaribles($message, $formData, '').'
									  </div>
									  <div style="'.$username_position_cls.'"><span style="font-size:9px;">'.$created_date.'</span>  
									  </div>
									</div>
								  </div>';
								  
								//}
							
							
								}
							}
						}
						
						$pdf_contant .= '</div>
											</div>
										</div>
									  </div>
									</div>
								</div>
							</div>
						 </div>
					</div>
				</div>
			</body></html>';	
										
						
					
					ob_end_clean();
					require 'vendor/mpdf/autoload.php';

					$mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8','autoLangToFont' => false]);
					
					$mpdf->debug = true;
				
					$mpdf->SetHTMLHeader('');

					$mpdf->SetHTMLFooter('');
					//$mpdf->SetImportUse();
					//$mpdf->setAutoTopMargin="pad";
					//$mpdf->setAutoBottomMargin="pad";
					//$mpdf->SetDirectionality('ltr');
					$mpdf->SetDisplayMode('fullpage');
					//$mpdf->SetAutoFont();
					
					$stylesheet  = '';
					
					$stylesheet .= $this->curl_get_file_contents(base_url().'assets_admin/css/dojo-sms-messanger.css');
					//echo $stylesheet; die;
					$mpdf->WriteHTML($stylesheet,1);
					$mpdf->WriteHTML($pdf_contant, 2);
					$user_name = isset($sms_user_detail[0]->name) ? $sms_user_detail[0]->name : '';
					
					$mpdf->Output(strtolower(str_replace(' ','-','Sms Messenger '.$user_name.'.pdf')), 'D');
					
					
					//$this->load->view('admin/print_pdf_twilio_user_msgs', $data);
					
				}
			//}
		}
	}
	
	
public function curl_get_file_contents($URL){
    $c = curl_init();
    curl_setopt($c, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($c, CURLOPT_SSL_VERIFYHOST, FALSE);
    curl_setopt($c, CURLOPT_SSL_VERIFYPEER, FALSE);
    curl_setopt($c, CURLOPT_URL, $URL);
    $contents = curl_exec($c);
    curl_close($c);

    if ($contents) return $contents;
    else return FALSE;
}

	public function save_text_message(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		$admin_user_id = $this->session->userdata('userid');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
			
			if(isset($_POST['action']) && $_POST['action'] == "send_msg"){
				
				
				$user_id = (isset($_POST['user_id']) && !empty($_POST['user_id'])) ? $_POST['user_id'] : '';
				$location_id = (isset($_POST['location_id']) && !empty($_POST['location_id'])) ? $_POST['location_id'] : 0;
				$message = (isset($_POST['message']) && !empty($_POST['message'])) ? $_POST['message'] : '';
				
				if(!empty($user_id) && !empty($message)){
					
					$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($location_id);
					
					$insertData = array();
					$insertData['sender_by'] = 'admin';
					$insertData['admin_id'] = $admin_user_id;
					$insertData['sms_users_id'] = $user_id;
					$insertData['message'] = $message;
					$insertData['created'] = date('Y-m-d H:i:s');
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$insertData['location_id'] = $multi_twilio_result['location_id'];
					}
					
					$this->query_model->insertData('twilio_sms_messenger',$insertData);
					$twilio_sms_msg_id = $this->db->insert_id();
					
					
					$updateData = array();
					$updateData['last_updated_date']  =  date('Y-m-d H:i:s');
					$this->query_model->update('twilio_sms_users', $user_id, $updateData);
					//echo '<pre>insertData'; print_r($insertData); die;
					
					
					/**** code for send twilio msg ****/
					$this->db->select(array('id','phone','name','email'));
					$user_detail = $this->query_model->getBySpecific('twilio_sms_users','id',$user_id);
					$phone = (!empty($user_detail) && !empty($user_detail[0]->phone)) ? $user_detail[0]->phone : '';
					$author_name = 'Dojo Admin';
					
					$msgData = array('twilio_user_id' => $user_id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$message,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$user_detail[0]->name,'multi_twilio_result'=>$multi_twilio_result);
					
					//echo '<pre>msgData'; print_r($msgData); die;
					$this->query_model->sendMsgTwilioChatApi($msgData);
					
					
					 $this->db->select(array('image'));
					 $profile_img = $this->query_model->getBySpecific('tbl_lead_profile_img','email',$user_detail[0]->email);
					 
					 $user_image = !empty($profile_img) ? base_url().'upload/kanban_user_profiles/thumb/'.$profile_img[0]->image : base_url().'assets_admin/img/lead_blank_profile_img.png';
					// echo '<pre>user_image'; print_r($user_image); die;
					$responseData = array('message' => $message,'new_created'=> date('h:i a'),'user_image'=>$user_image);
					echo json_encode($responseData); die;
				}
				
			}
		}
	}
	

public function get_twilio_user_info(){
	
		$is_logged_in = $this->session->userdata('is_logged_in');
		$admin_user_id = $this->session->userdata('userid');
		
		$resultArr = array();
		$resultArr['response'] = 0;
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if(isset($_POST['action']) && $_POST['action'] == "get_user_info"){
				
				$user_id = (isset($_POST['user_id']) && !empty($_POST['user_id'])) ? $_POST['user_id'] : '';
				
				if(!empty($user_id)){
					
					$this->db->select(array('id','name','phone','last_updated_date'));
					$user_detail = $this->query_model->getBySpecific('twilio_sms_users','id',$user_id);
					
					if(!empty($user_detail)){
						$resultArr['response'] = 1;
						$resultArr['twilio_user_detail'] = $user_detail[0];
						$resultArr['last_updated_date']= $this->query_model->getTimeAgo($user_detail[0]->last_updated_date);
					}
				}
			}
		}
	
	//echo '<pre>resultArr'; print_r($resultArr); die;
	echo json_encode($resultArr); die;
}

public function testconv(){
	//$this->query_model->getAllTwilioUserConversations();
}

public function get_twilio_user_conversations(){
	
	if($_SERVER['HTTP_HOST'] != "localhost"){
		//$this->query_model->getAllTwilioUserConversations();
	}
	
	
	$lead_users = $this->db->query("SELECT `id`,`last_updated_date`,(select count(*) from twilio_sms_messenger where sms_users_id = twilio_sms_users.id and is_read_msg = 0  and sender_by = 'student' ) as total_msgs FROM `twilio_sms_users` WHERE is_deleted = 0 and  conversation_type != 'admin' order by last_updated_date DESC")->result();
	
	$result = array();
	$result['response'] = 0;
	if(!empty($lead_users)){
		
		foreach($lead_users as $lead_user){
			
			if($lead_user->total_msgs > 0){
				$result['record'][$lead_user->id]['id'] = $lead_user->id;
				$result['record'][$lead_user->id]['total_msgs'] = $lead_user->total_msgs;
				$result['record'][$lead_user->id]['last_updated_date'] = $this->query_model->getTimeAgo($lead_user->last_updated_date);
				
			}
		}
	}
	
	if(isset($result['record']) && !empty($result['record'])){
		$result['response'] = 1;
	
	}
	
	$current_user_id = (isset($_POST['current_user_id']) && !empty($_POST['current_user_id'])) ? $_POST['current_user_id'] : '';
	
	$this->db->select(array('id','last_updated_date'));
	$current_user_record = $this->query_model->getBySpecific('twilio_sms_users','id',$current_user_id);
	
	$result['current_user_last_updated_date'] = !empty($current_user_record) ? $current_user_record[0]->last_updated_date : '';
	
	echo json_encode($result); die;
	//echo json_encode($lead_users); die;
	
}


public function ajax_delete_twilio_msg(){
	
	$is_logged_in = $this->session->userdata('is_logged_in');
	$result = 0;
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if(isset($_POST['action']) && $_POST['action'] == "delete_msg"){
				
				$chat_conversation_sid = (isset($_POST['chat_conversation_sid']) && !empty($_POST['chat_conversation_sid'])) ? $_POST['chat_conversation_sid'] : '';
				$chat_message_sid = (isset($_POST['chat_message_sid']) && !empty($_POST['chat_message_sid'])) ? $_POST['chat_message_sid'] : '';
				$twilio_user_id = (isset($_POST['twilio_user_id']) && !empty($_POST['twilio_user_id'])) ? $_POST['twilio_user_id'] : '';
				$sender_by = (isset($_POST['sender_by']) && !empty($_POST['sender_by'])) ? $_POST['sender_by'] : 'admin';
				
				
				if(!empty($chat_conversation_sid) && !empty($chat_message_sid) && !empty($twilio_user_id)){
					
					$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
					if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
						
						if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
							
									
								require_once './vendor/Twilio/autoload.php';
								include("./vendor/Twilio/Rest/Client.php");
								
								$sid    = $twilioChatApi[0]->sid; # test sid
								$token  = $twilioChatApi[0]->token;# test token
								
								$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
								
								if($sender_by == "student"){
									
								}else{
									$delete_msg = $twilio->conversations->v1->conversations($chat_conversation_sid)
																	  ->messages($chat_message_sid)
																		  ->delete();
								}
								
								
								
								$this->db->where('sms_users_id', $twilio_user_id);
								$this->db->where('chat_message_sid', $chat_message_sid);
								$this->db->delete('twilio_sms_messenger');
				
								$result = 1;	
									
						}
					}
									
									
					
					
				}
			}
		}
		
		echo $result; die;
}


public function cron_for_twilio_sms_flow_msgs(){
	
	$this->db->order_by('id','desc');
	$this->db->select(array('id','name','phone','sms_flows_status','chat_conversation_sid'));
	$this->db->where('conversation_type','user');
	$twilio_users = $this->query_model->getBySpecific('twilio_sms_users','is_msg_sent_by_phone',0);
	
	if(!empty($twilio_users)){
		
		date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
		
		$this->db->select(array('id','days','start_time','msg_type','msg_template'));
		$this->db->where("msg_type","second_sms_template");
		$twilio_sms_flows = $this->query_model->getByTable('tbl_twilio_sms_flows');
		
		foreach($twilio_users as $twilio_user){
			
			if($twilio_user->sms_flows_status == "pending"){
				
				
				/*$this->db->select(array('id','start_time','msg_type'));
				$this->db->where("msg_type","opt_in_form_template");
				$this->db->or_where("msg_type","trial_offer_template");
				$pending_twilio_sms_flows = $this->query_model->getByTable('tbl_twilio_sms_flows');
				
				if(!empty($pending_twilio_sms_flows)){
					foreach($pending_twilio_sms_flows as $pending_sms_flow){
						//echo '<pre>pending_sms_flow'; print_r($pending_sms_flow); die;
						$first_flow_start_time = $pending_sms_flow->start_time;
						$first_current_time = date("H:i"); 
						
						
						if($first_flow_start_time <= $first_current_time){
							
							$this->db->where('template_msg_type',$pending_sms_flow->msg_type);
							$this->db->where('template_msg_status','hold');
							$this->db->where('created <',date('Y-m-d'));
							$hold_template_1_msgs =  $this->query_model->getBySpecific('twilio_sms_messenger','sms_users_id',$twilio_user->id);
							
							if(!empty($hold_template_1_msgs)){
								
								foreach($hold_template_1_msgs as $hold_template_1_msg){
									
									$phone = (!empty($twilio_user->phone)) ? $twilio_user->phone : '';
									
									$msgData = array('twilio_user_id' => $twilio_user->id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$hold_template_1_msg->message,'twilio_sms_msg_id'=>$hold_template_1_msg->id);
									
									$this->query_model->sendMsgTwilioChatApi($msgData);
									
									$smsUpdateData['template_msg_status']  =  'sent';
									$this->query_model->update('twilio_sms_messenger', $hold_template_1_msg->id, $smsUpdateData);
							
								}
								//die('pass');
							}
						}else{
							//die('0');
						}
					}
				}*/
				
				
				//die('complete step 1');
				/******* sending other sms accoding  flow *********/
				
				if(!empty($twilio_sms_flows)){
					$i = 1;
					foreach($twilio_sms_flows as $twilio_sms_flow){
						
						
						//$twilio_user->id = 15;
						$this->db->limit(1);
						$this->db->select(array('id'));
						$this->db->where('template_msg_type',$twilio_sms_flow->msg_type);
						$pending_sms_flows =  $this->query_model->getBySpecific('twilio_sms_messenger','sms_users_id',$twilio_user->id);
						
						//echo '<pre>pending_sms_flows'; print_r($pending_sms_flows); die;
						
						/*$this->db->limit(1);
						$this->db->select(array('id'));
						$this->db->where('template_msg_type',"opt_in_form_template");
						$send_first_template =  $this->query_model->getBySpecific('twilio_sms_messenger','sms_users_id',$twilio_user->id);*/
						
						
						
						if(empty($pending_sms_flows)){
							
							/*$last_template_type = str_replace('template_','',$twilio_sms_flow->msg_type);
							$last_template_type = $last_template_type - 1;
							$last_template_type = 'template_'.$last_template_type;*/
						
							
							$this->db->limit(1);
							$this->db->order_by("id","DESC");
							//$this->db->where('template_msg_type',$last_template_type);
							$this->db->where("template_msg_type","opt_in_form_template");
							$this->db->or_where("template_msg_type","trial_offer_template");
							$this->db->select(array('id','template_msg_type','created'));
							$user_last_template_msg = $this->query_model->getBySpecific('twilio_sms_messenger','sms_users_id',$twilio_user->id);
							
							if(!empty($user_last_template_msg)){
								
								/*$next_days = $twilio_sms_flow->days;
								$next_msg_created_date = date('Y-m-d',strtotime($user_last_template_msg[0]->created. " + $next_days days"));
								$current_date = date('Y-m-d');
								
								$flow_start_time = $twilio_sms_flow->start_time;
								$current_time = date("H:i");
								
								
								if($next_msg_created_date == $current_date && $flow_start_time <= $current_time){*/
									
									$phone = (!empty($twilio_user->phone)) ? $twilio_user->phone : '';
									
									$form_username = '';
									if(!empty($twilio_user->name)){
										$form_username = explode(' ',$twilio_user->name);
										$form_username = $form_username[0];
									}
									
									$formData = array('name'=>$form_username,'phone'=> $phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
									$msg_template = $this->query_model->replaceAutoResponderVaribles($twilio_sms_flow->msg_template, $formData, '');
									
									
						
									$insertSMSData = array();
									$insertSMSData['sender_by'] = 'admin';
									$insertSMSData['admin_id'] = 0;
									$insertSMSData['sms_users_id'] = $twilio_user->id;
									$insertSMSData['message'] = $twilio_sms_flow->msg_template;
									$insertSMSData['template_msg_type'] = $twilio_sms_flow->msg_type;
									$insertSMSData['template_msg_status'] = "sent";
									$insertSMSData['created'] = date('Y-m-d H:i:s');
									
									$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
									$twilio_sms_msg_id = $this->db->insert_id();
									
						
									$newMsgData = array('twilio_user_id' => $twilio_user->id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$msg_template,'twilio_sms_msg_id'=>$twilio_sms_msg_id);
									
									$twilio_message_id = $this->query_model->sendMsgTwilioChatApi($newMsgData);
									
									
									if(count($twilio_sms_flows) == $i){
										
										$updateUserData = array('sms_flows_status'=>'all_sent');
										$this->query_model->update('twilio_sms_users', $twilio_user->id, $updateUserData);
										
									}
									
									echo 'Twilio Message: '.$twilio_message_id.'<br/>';
									
								//}
								
								
							}
							
						}
						
						$i++;
					}
				}
				
			}else{
				echo "Cron runned:  no any pending sms flows for User ID ".$twilio_user->id.".<br/>";
			}
		}
	}
	
}

public function ajax_delete_twilio_conversaction(){
	
		$is_logged_in = $this->session->userdata('is_logged_in');
	
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			$result = 0;
			parse_str($_POST['formData'], $searcharray);
		
			$twilio_user_id = isset($searcharray['delete-item-id']) ? $searcharray['delete-item-id'] : 0;
			
			if(!empty($twilio_user_id)){
				
				$this->db->where('conversation_type','user');
				$user_detail = $this->query_model->getBySpecific('twilio_sms_users','id',$twilio_user_id);
				if(!empty($user_detail)){
					if(!empty($user_detail[0]->chat_conversation_sid) && !empty($user_detail[0]->chat_participant_sid)){
						
						$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
						if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
							
							if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
								
										
									require_once './vendor/Twilio/autoload.php';
									include("./vendor/Twilio/Rest/Client.php");
									
									$sid    = $twilioChatApi[0]->sid; # test sid
									$token  = $twilioChatApi[0]->token;# test token
									
									$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
									
									try{
										$delete_participant = $twilio->conversations->v1
																		->conversations($user_detail[0]->chat_conversation_sid)
																		->participants($user_detail[0]->chat_participant_sid)
																		->delete();
									}catch (Exception $e) {
										//echo 'delete_participant Caught exception: ',  $e->getMessage(), "\n"; die;
									}
									
									try{
										$delete_conversation = $twilio->conversations->v1
																		->conversations($user_detail[0]->chat_conversation_sid)
																		->delete();
									}catch (Exception $e) {
										//echo 'delete_conversation Caught exception: ',  $e->getMessage(), "\n"; die;
									}
									
									
										
							}
						}
					}
					
					$this->db->where('sms_users_id', $twilio_user_id);
					$this->db->delete('twilio_sms_messenger');
					
					$this->db->where('id', $twilio_user_id);
					$this->db->delete('twilio_sms_users');
	
					$result = 1;
					
				}
			}
			
			echo $result; die;
			
		}else{
			redirect("admin/login");
		}
		
		
}

public function ajax_send_twilio_new_sms_popup_form(){
	
		if(isset($_POST['action_type']) && !empty($_POST['action_type'])){
			
			$records = array();
			$records['detail'] = array();
			$records['action_type'] = $_POST['action_type'];
			$records['lead_type'] = $_POST['lead_type'];
			$records['lead_id'] = $_POST['lead_id'];
			$records['email'] = $_POST['email'];
			$records['phone'] = $_POST['phone'];
			$records['name'] = $_POST['name'];
			$records['form_type'] = $_POST['form_type'];
			$records['location_id'] = isset($_POST['location_id']) ? $_POST['location_id'] : 0;
			$records['table_name'] = 'twilio_sms_users'; 
			//$records['link_type'] = 'albums';
			
			/*$new_lead_type = $this->query_model->getKanbanLeadTypeToOrderType($records['lead_type']);
			$main_lead_detail =  $this->getMainLeadById($records['lead_id'],$records['lead_type']);
			
			if($new_lead_type == "trial_offer_lead"){
				if(isset($main_lead_detail['page_url']) && !empty($main_lead_detail['page_url'])){
					$PagesList = $this->query_model->getMenuMainPages(0,3);
					$pagesListing = array();
					foreach($PagesList as $pages){
						$pagesListing =  $this->query_model->getAllPagesForAddCode($pages['id'], $pages['slug']);
					}
					
					$page_name = isset($pagesListing[$data['main_lead_detail']['page_url']]) ? $pagesListing[$data['main_lead_detail']['page_url']] : '';
				}
			}*/
			
			$this->load->view("admin/ajax_send_twilio_new_sms_popup_form", $records);
			
			
		}
}




public function ajax_send_twilio_new_sms(){
	
	parse_str($_POST['formData'], $searcharray);
		
		$result = array();
		$result['res'] = 0;
		if(isset($searcharray['update'])){
					
				$name = isset($searcharray['name']) ? trim($searcharray['name']) : '';
				$phone = isset($searcharray['lead_phone']) ? trim($searcharray['lead_phone']) : '';
				$message = isset($searcharray['message']) ? trim($searcharray['message']) : '';
				$lead_type = isset($searcharray['lead_type']) ? $searcharray['lead_type'] : '';
				$lead_id = isset($searcharray['lead_id']) ? trim($searcharray['lead_id']) : '';
				$lead_email = isset($searcharray['lead_email']) ? trim($searcharray['lead_email']) : '';
				$location_id = isset($searcharray['location_id']) ? trim($searcharray['location_id']) : '';
				
				if(!empty($phone) && !empty($message)){
					
					$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($location_id);
					
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$this->db->where('location_id',$multi_twilio_result['location_id']);
					}else{
						$this->db->where('location_id',0);
					}
					$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$phone);
					//echo '<pre>twilio_user_detail'; print_r($twilio_user_detail); die;
					
					if(empty($twilio_user_detail)){
						
						
						
						$leadTypes = array('dojocart_lead'=>'tbl_dojocart_orders','birthday_party_lead'=>'tblbirthdayparty','trial_offer_lead'=>'tblorders');
						$new_lead_type = $this->query_model->getKanbanLeadTypeToOrderType($lead_type);
						$lead_table_name = isset($leadTypes[$new_lead_type]) ? $leadTypes[$new_lead_type] : '';
						
						$twilio_user_lead_type = 'custom_lead';
						$twilio_sms_template = 'custom_message';
						
						$orderDetail = $this->query_model->getBySpecific($lead_table_name,'id',$lead_id);
						if(!empty($orderDetail)){
							if($lead_table_name == "tblorders"){
								if($orderDetail[0]->offer_type == "Paid"){
									$twilio_user_lead_type = 'trial_forms';
									$twilio_sms_template = 'paid_trial_template';
								}elseif($orderDetail[0]->offer_type == "Free"){
									$twilio_user_lead_type = 'trial_forms';
									$twilio_sms_template = 'free_trial_template';
								}else{
									$twilio_user_lead_type = 'opt_in_form';
									$twilio_sms_template = 'day_1';
								}
							}elseif($lead_table_name == "tblbirthdayparty"){
								$twilio_user_lead_type = 'opt_in_form';
								$twilio_sms_template = 'day_1';
							}
						}
						
						//echo $twilio_user_lead_type.'==>'.$twilio_sms_template; die;
						$twilioUserArr = array();
						$twilioUserArr['name'] = $name;
						$twilioUserArr['phone'] = $phone;
						$twilioUserArr['email'] = $lead_email;
						$twilioUserArr['conversation_type'] = 'user';
						$twilioUserArr['lead_type'] = $twilio_user_lead_type;
						$twilioUserArr['lead_id'] = $lead_id;
						$twilioUserArr['last_updated_date'] = date('Y-m-d H:i:s');
						$twilioUserArr['sms_flow_id'] = 0;
						$twilioUserArr['msg_template_type'] = $twilio_sms_template;
						$twilioUserArr['lead_created'] = date('Y-m-d H:i:s');
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
							$twilioUserArr['location_id'] = $multi_twilio_result['location_id'];
						}
						
						$this->query_model->insertData('twilio_sms_users',$twilioUserArr);
						$twilio_user_id = $this->db->insert_id();
						
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								
							$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
							$this->db->where('location_id',0);
							$main_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
							
							$this->db->select(array('id','chat_service_sid','chat_conversation_sid','chat_participant_sid'));
							$this->db->where('location_id',$multi_twilio_result['location_id']);
							$current_twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$twilioUserArr['phone']);
							
							
							if(!empty($main_twilio_user_detail) && !empty($main_twilio_user_detail[0]->chat_conversation_sid) && !empty($current_twilio_user_detail) && empty($current_twilio_user_detail[0]->chat_conversation_sid)){
								$updateTwilioUserData = array();
								$updateTwilioUserData['chat_service_sid'] = $main_twilio_user_detail[0]->chat_service_sid;
								$updateTwilioUserData['chat_conversation_sid'] = $main_twilio_user_detail[0]->chat_conversation_sid;
								$updateTwilioUserData['chat_participant_sid'] = $main_twilio_user_detail[0]->chat_participant_sid;
								
								$this->query_model->update('twilio_sms_users', $twilio_user_id, $updateTwilioUserData);
							}
							
						}
						
						
						$this->db->select(array('id','name','phone'));
						if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
							$this->db->where('location_id',$multi_twilio_result['location_id']);
						}else{
							$this->db->where('location_id',0);
						}
						$twilio_user_detail = $this->query_model->getBySpecific('twilio_sms_users','phone',$phone);
						
					//	echo '<pre>twilio_user_detail'; print_r($twilio_user_detail); die;
						if(!empty($twilio_user_detail)){
						
							$template_msg_status = "sent";
								
							//$msg_template = $this->query_model->replaceAutoResponderVaribles($message, $formData, '');
							
							$form_username = '';
							if(!empty($twilio_user_detail[0]->name)){
								$form_username = explode(' ',$twilio_user_detail[0]->name);
								$form_username = $form_username[0];
							}
							
							$formData = array('name'=>$form_username,'phone'=> $twilio_user_detail[0]->phone,'location'=>'','last_name'=>'','email'=>'','program'=>'','message'=>'');
							$msg_template = $this->query_model->replaceAutoResponderVaribles($message, $formData, '');
							
							$insertSMSData = array();
							$insertSMSData['sender_by'] = 'admin';
							$insertSMSData['admin_id'] = 0;
							$insertSMSData['sms_users_id'] = $twilio_user_id;
							$insertSMSData['message'] = $message;
							$insertSMSData['template_msg_type'] = $twilio_sms_template;
							$insertSMSData['template_msg_status'] = $template_msg_status;
							$insertSMSData['created'] = date('Y-m-d H:i:s');
							if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
								$insertSMSData['location_id'] = $multi_twilio_result['location_id'];
							}
							$this->query_model->insertData('twilio_sms_messenger',$insertSMSData);
							$twilio_sms_msg_id = $this->db->insert_id();
							
							$phone = $twilio_user_detail[0]->phone;
							$author_name = 'Dojo Admin';
							//$msg_template = 'hello us1';
							$msgData = array('twilio_user_id' => $twilio_user_id,'reciever_by'=>'student','phone'=>$phone,'msg_type'=>'admin_to_student','message'=>$msg_template,'twilio_sms_msg_id'=>$twilio_sms_msg_id,'author_name'=>$author_name,'twilio_user_name'=>$twilio_user_detail[0]->name,'multi_twilio_result'=>$multi_twilio_result);
							
							//echo '<prE>msgData'; print_r($msgData); die;
							$this->query_model->sendMsgTwilioChatApi($msgData);
							
							$result['res'] = 1;
							
						}
					}else{
						$result['res'] = 2;
					}
					
					
					$result['lead_type'] = $lead_type;
					$result['lead_id'] = $lead_id;
					$result['phone'] = $phone;
					
				}
				
				
					
				
			}
		echo json_encode($result); 
		
}

/*
public function twilio_msgs(){
		
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				
						
						include_once './vendor/Twilio/autoload.php';
						include_once("./vendor/Twilio/Rest/Client.php");
						
						$sid    = $twilioChatApi[0]->sid; # test sid
						$token  = $twilioChatApi[0]->token;# test token
						
						$twilio = new Twilio\Rest\Client($sid, $token);
						
						$messages = $twilio->conversations->v1->conversations('CHa004302ab6664830892f677dd0bca921')
                                      ->messages
                                      ->read(2000);
									  
						echo '<pre>client_messages'; print_r($messages);
						
						$admin_messages = $twilio->conversations->v1->conversations('CH4473e8caa9bc401db749882ea2b97684')
                                      ->messages
                                      ->read(2000);
									  
						echo '<pre>admin_messages'; print_r($admin_messages); die;
						
						
			}
		}
}*/

}
