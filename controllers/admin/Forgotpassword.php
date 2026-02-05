<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Forgotpassword extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('user_model');
		$this->load->library('session');
	}
	
	public function index()
	{
	   
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
				//redirect('admin');
				redirect('admin/dashboard');
		}else{
			$data = array();
			$data['step'] = 'check-username';
			
			$forgot_password_response = $this->session->userdata("forgot_password_response");
			$data['forgot_password_response'] = !empty($forgot_password_response) ? $forgot_password_response : '';
			
			$this->session->unset_userdata('forgot_password_otp_tried'); 
			$this->session->unset_userdata('forgot_password_session'); 
			
			$this->load->view('admin/forgot_password',$data);
		}
	}
	
			
public function otp(){
	
	
	$data = array();
	$forgot_password_session_data = $this->session->userdata("forgot_password_session");
	$forgot_password_response = $this->session->userdata("forgot_password_response");
	
	if(isset($forgot_password_session_data['step']) && $forgot_password_session_data['step'] == "check-username"){
		$data['user_email'] = !empty($forgot_password_session_data) ? $forgot_password_session_data['user_info']->email : '';
		$data['forgot_password_response'] = !empty($forgot_password_response) ? $forgot_password_response : '';
		
		if(!empty($data['user_email'])){
			$data['step'] = 'check-otp';
			$data['masked_user_email'] = $this->get_masked_email_address($data['user_email']);
			$this->load->view('admin/forgot_password',$data);
		}else{
			redirect('admin/forgotpassword');
		}
	}else{
		redirect('admin/forgotpassword');
	}
}
	
	
	
public function update(){
	
	$data = array();
	$forgot_password_session_data = $this->session->userdata("forgot_password_session");
	$forgot_password_response = $this->session->userdata("forgot_password_response");
	
	$data['user_email'] = !empty($forgot_password_session_data) ? $forgot_password_session_data['user_info']->email : '';
	$data['forgot_password_response'] = !empty($forgot_password_response) ? $forgot_password_response : '';
	
	if(isset($forgot_password_session_data['step']) && $forgot_password_session_data['step'] == "check-otp"){
		if(!empty($data['user_email'])){
			$data['step'] = 'update-password';
			$data['masked_user_email'] = $this->get_masked_email_address($data['user_email']);
			
			$this->load->view('admin/forgot_password',$data);
		}else{
			redirect('admin/forgotpassword');
		}
	}else{
		redirect('admin/forgotpassword');
	}
}
	


public function check_username(){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	$forgot_password_code = rand(100000, 999999);
	
	$activeEmailApi = $this->checkActiveEmailApi();
	
	
	$user_name = (isset($_POST['user_name']) && !empty($_POST['user_name'])) ? $_POST['user_name'] : '';
	$result = array();
	$result['res'] = 0;
	$result['error'] = 'Something went wrong';
	
	if($action == "check_username" && !empty($user_name)){
		
		$this->db->select(array('id','user','email'));
		$this->db->where('user',$user_name);
		$user_detail =$this->query_model->getBySpecific('tbladmin','user_level',2);
		
		if(!empty($user_detail)){
			
			if($activeEmailApi['res'] == 1){
				$this->load->model("local_mail_model");
				$extraContentArr  = array();
				$extraContentArr['otp_code'] = $forgot_password_code;
				
				$this->local_mail_model->sendForgotPasswordMailToCustomer('send_forgot_password_mail','forgot_password_template',$user_detail[0]->id,$extraContentArr,$activeEmailApi['active_api']);
			}
			
			
			$result['res'] = 1;
			$result['error'] = 'Successfully sent 6-Digit OTP Code on your mail';
			$updateData = array();
			$updateData['forgot_password_code'] = $forgot_password_code;
			$updateData['otp_created'] = date('Y-m-d H:i:s');
			
			$this->query_model->updateData('tbladmin','id',$user_detail[0]->id, $updateData);
			
			$forgotPasswordSessionArr = array('session_start'=>date('Y-m-d H:i:s'), 'step'=>'check-username','user_info'=>$user_detail[0]);
			
			$forgot_password_session = array('forgot_password_session' => $forgotPasswordSessionArr);
			$this->session->set_userdata($forgot_password_session);
			
			$forgot_password_response = array('forgot_password_response' => $result);
			$this->session->set_userdata($forgot_password_response);
			
			redirect('admin/forgotpassword/otp');
		}else{
			
			$result['error'] = 'Username Mismatch – Please Try Again';
			
			$forgot_password_response = array('forgot_password_response' => $result);
			$this->session->set_userdata($forgot_password_response);
			
			redirect('admin/forgotpassword');
		}
	}else{
		redirect('admin/login');
	}
}




public function check_otp(){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	
	$otp_code = (isset($_POST['otp_code']) && !empty($_POST['otp_code'])) ? $_POST['otp_code'] : '';
	$result = array();
	$result['res'] = 0;
	
	if($action == "check_otp" && !empty($otp_code)){
		$forgot_password_session_data = $this->session->userdata("forgot_password_session");
		
		if(isset($forgot_password_session_data['step']) && $forgot_password_session_data['step'] == "check-username"){
			
			$total_otp_try = 3;
			$otp_tried = 0;
			$forgot_password_otp_tried = $this->session->userdata("forgot_password_otp_tried");
			
			if(!empty($forgot_password_otp_tried)){
				
				$otp_tried = (isset($forgot_password_otp_tried) && !empty($forgot_password_otp_tried)) ? $forgot_password_otp_tried : 0;
			}
			$otp_tried = (int)$otp_tried + 1;
			
			//$forgot_password_session_data = $this->session->userdata("forgot_password_session");
			$user_email = !empty($forgot_password_session_data) ? $forgot_password_session_data['user_info']->email : '';
			
			
			
			$this->db->select(array('id','user','email','otp_created'));
			$this->db->where('forgot_password_code',$otp_code);
			$this->db->where('email',$user_email);
			$user_detail = $this->query_model->getBySpecific('tbladmin','user_level',2);
			
			if(!empty($user_detail)){
				$current_date = date('Y-m-d H:i:s');
				$otp_expired_date = !empty($user_detail[0]->otp_created) ? date('Y-m-d H:i:s',strtotime($user_detail[0]->otp_created." + 15 minutes"))  :  date('Y-m-d H:i:s');
				//echo $current_date.'===>'.$user_detail[0]->otp_created.'====>'.$otp_expired_date;
				
				if($current_date <= $otp_expired_date){
					$forgot_password_code = rand(100000, 999999);
					$result['res'] = 1;
					$updateData = array();
					$updateData['forgot_password_code'] = $forgot_password_code;
					
					$this->query_model->updateData('tbladmin','id',$user_detail[0]->id, $updateData);
					
					$forgotPasswordSessionArr = array('session_start'=>date('Y-m-d H:i:s'), 'step'=>'check-otp','user_info'=>$user_detail[0]);
					
					$forgot_password_session = array('forgot_password_session' => $forgotPasswordSessionArr);
					$this->session->set_userdata($forgot_password_session);
				}else{
					$result['res'] = 0;
					$result['error'] = 'OTP Expired – Please Request a New One';
				}
				
				$forgot_password_response = array('forgot_password_response' => $result);
				$this->session->set_userdata($forgot_password_response);
				
				$forgot_password_otp_tried = array('forgot_password_otp_tried' => $otp_tried);
				$this->session->set_userdata($forgot_password_otp_tried);
				
				redirect('admin/forgotpassword/update');
				
			}else{
				
				
				$pending_otp = $total_otp_try - $otp_tried;
				//$result['error'] = 'OTP Mismatch – Only '.$pending_otp.' Attempts Remaining';
				$result['error'] = 'OTP Mismatch – Please Try Again';
				//$result['otp_tried'] = $otp_tried;
					
				$forgot_password_response = array('forgot_password_response' => $result);
				$this->session->set_userdata($forgot_password_response);
				
				$forgot_password_otp_tried = array('forgot_password_otp_tried' => $otp_tried);
				$this->session->set_userdata($forgot_password_otp_tried);
				
				redirect('admin/forgotpassword/otp');
			}
		}else{
			redirect('admin/forgotpassword');
		}
	}else{
		redirect('admin/forgotpassword');
	}
}

public function update_password(){
	
	date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
	
	$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
	$result = array();
	$result['res'] = 0;
	$error = 0;
	if($action == "update_password"){
		$forgot_password_session_data = $this->session->userdata("forgot_password_session");
		
		if(isset($forgot_password_session_data['step']) && $forgot_password_session_data['step'] == "check-otp"){
			
			$new_password = (isset($_POST['new_password']) && !empty($_POST['new_password'])) ? $_POST['new_password'] : '';
			$confirm_password = (isset($_POST['confirm_password']) && !empty($_POST['confirm_password'])) ? $_POST['confirm_password'] : '';
			if(!empty($new_password) && !empty($confirm_password)){
				if(strlen($new_password) < 7) {
					// Handle the error: Password is too short
					$result['error'] = "Password must be at least 6 characters long.";
					$error = 1;
				}

				// Check if new password and confirm password match
				if($new_password !== $confirm_password) {
					// Handle the error: Passwords don't match
					$result['error'] = "Passwords do not match.";
					$error = 1;
				}
				
				if($error == 0){
					$password_strength = $this->check_password_strength($new_password);
					if(!empty($password_strength)){
						$result['error'] = "Passwords is not strong";
						$error = 1;
					}
				}
				
				if($error == 1){
					$forgot_password_response = array('forgot_password_response' => $result);
					$this->session->set_userdata($forgot_password_response);
					redirect('admin/forgotpassword/update');
				}else{
					$user_id = isset($forgot_password_session_data['user_info']->id) ? $forgot_password_session_data['user_info']->id : '';
					
					$this->db->select(array('id'));
					$this->db->where('id', $user_id);
					$exitUser =$this->query_model->getBySpecific('tbladmin','user_level',2);
					
					if(!empty($exitUser)){
						
						$updateData = array();
						$updateData['password'] = sha1($new_password);
						$this->query_model->updateData('tbladmin','id',$exitUser[0]->id, $updateData);
						
						$forgotPasswordSessionArr = array('res'=> 1, 'session_start'=>date('Y-m-d H:i:s'), 'step'=>'password-updated','user_info'=>$exitUser[0]);
					
						$forgot_password_session = array('forgot_password_session' => $forgotPasswordSessionArr);
						$this->session->set_userdata($forgot_password_session);
						
						redirect('admin/forgotpassword/response');
					}
				}
				
			}
		}else{
			redirect('admin/forgotpassword');
		}
	}else{
		redirect('admin/forgotpassword');
	}
}

	
public function response(){
	
	$data = array();
	$forgot_password_session_data = $this->session->userdata("forgot_password_session");
	
	if(isset($forgot_password_session_data['step']) && $forgot_password_session_data['step'] == "password-updated"){
		
		$data['step'] = 'update-password-response';
		$data['forgot_password_session_data'] = $forgot_password_session_data;
		
		$this->load->view('admin/forgot_password',$data);
	}else{
		
		redirect('admin/forgotpassword');
	}
}

public function get_masked_email_address($email = ""){
	// Get the first 3 characters of the email
	$first_part = substr($email, 0, 3);

	// Get the part after the '@'
	$domain_part = strstr($email, '@'); // this gets everything after '@'

	// Calculate the length of the part to mask (everything between the first 3 characters and '@')
	$middle_part_length = strpos($email, '@') - 3;

	// Create the masked email by concatenating the first 3 characters, asterisks, and the domain
	$masked_email = $first_part . str_repeat('*', $middle_part_length) . $domain_part;

	// Display the masked email
	return $masked_email;
}

public function check_password_strength($new_password){
	
	$result = array();
	
	 if (!preg_match('/[A-Z]/', $new_password)) {
        $result['error'][] = "Password must contain at least one uppercase letter.";
    }

    if (!preg_match('/[a-z]/', $new_password)) {
        $result['error'][] = "Password must contain at least one lowercase letter.";
    }

    if (!preg_match('/[\W_]/', $new_password)) { // \W matches non-word characters (including special characters)
        $result['error'][] = "Password must contain at least one special character.";
    }

    if (!preg_match('/[0-9]/', $new_password)) {
        $result['error'][] = "Password must contain at least one number.";
    }
	
	return $result;
}


public function checkActiveEmailApi(){
	
	$result = array();
	$result['res'] = 0;
	
	
	$this->db->select(array('type'));
	$elasticEmailApi = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
	
	if(!empty($elasticEmailApi)){
		if($elasticEmailApi[0]->type == 1){
			$result['res'] = 1;
			$result['active_api'] = 'elastic_mail';
		}
	}
	
	$this->db->select(array('type'));
	$sparkpostMailApi = $this->query_model->getBySpecific('tbl_sparkpost_mail','id',1);
	
	if(!empty($sparkpostMailApi)){
		if($sparkpostMailApi[0]->type == 1){
			$result['res'] = 1;
			$result['active_api'] = 'sparkpost_mail';
		}
	}
	
	
	
	if($result['res'] == 0){
		$result['res'] = 1;
		$result['active_api'] = 'local_email';
	}
	
	return $result;
}

}