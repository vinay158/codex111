<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 

class Googlelogin extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		
	}
	
	public function index(){
		
		$apiKey = $this->query_model->getbySpecific('tblapikey','id', 1);
		$apiKey = $apiKey[0];
		
		if(!empty($apiKey->google_client_id) && !empty($apiKey->google_secret_id)){
			
			require_once 'vendor/google_autoload.php';
			
			$client_id = $apiKey->google_client_id;
			$client_secret = $apiKey->google_secret_id;
			
			$redirect_uri = base_url().'google-login-response';
			
			//Create Client Request to access Google API
			$client = new Google_Client();
			$client->setApplicationName("DojoGoogle");
			$client->setClientId($client_id);
			$client->setClientSecret($client_secret);
			$client->setRedirectUri($redirect_uri);
			$client->addScope("email");
			$client->addScope("profile");
			
			//Send Client Request
			$objOAuthService = new Google_Service_Oauth2($client);
			
			$authUrl = $client->createAuthUrl();
			//echo $authUrl; die;
			redirect($authUrl); 
		}else{
			redirect('admin/login');
		}
		
	}
	
	public function response(){
		
		$apiKey = $this->query_model->getbySpecific('tblapikey','id', 1);
		$apiKey = $apiKey[0];
		
		if(!empty($apiKey->google_client_id) && !empty($apiKey->google_secret_id)){
			
			require_once 'vendor/google_autoload.php';
			
			$client_id = $apiKey->google_client_id;
			$client_secret = $apiKey->google_secret_id;
			
			$redirect_uri = base_url().'google-login-response';

			//Create Client Request to access Google API
			$client = new Google_Client();
			$client->setApplicationName("Dojo Demov5 Google");
			$client->setClientId($client_id);
			$client->setClientSecret($client_secret);
			$client->setRedirectUri($redirect_uri);
			$client->addScope("email");
			$client->addScope("profile");

			//Send Client Request
			$service = new Google_Service_Oauth2($client);
			
			if(isset($_GET['code']) && !empty($_GET['code'])){
				$client->authenticate($_GET['code']);
				$_SESSION['access_token'] = $client->getAccessToken();
				$user = $service->userinfo->get(); //get user info 
				
				$google_email = (isset($user->email) && !empty($user->email)) ? $user->email : '';
				$google_fullname = (isset($user->name) && !empty($user->name)) ? $user->name : '';
				
				
				
			
				if(isset($google_email) && !empty($google_email)){
					$this->db->where('user_type','GoogleUser');
					$exitUserRecord = $this->query_model->getbySpecific('tbladmin','google_email',$google_email);
					
					
					if(count($exitUserRecord) == 1){
						foreach($exitUserRecord as $row){
							
							if(!empty($google_fullname)){
								$google_first_name = explode(' ',$google_fullname);
								$google_first_name = $google_first_name[0];
							}
							
							
							$data = array(
							'user' => $google_fullname,
							'fname' => ucfirst($google_first_name),
							'lname' => '',
							'email' => $google_email,
							'userid' => $row->id, 
							'user_level' => $row->user_level,
							'is_logged_in' => true,
							'user_type' => 'google'
							);
						}
						
						
						$this->session->set_userdata($data);	
						//echo '<pre>data'; print_r($data); die;
						redirect("admin/dashboard");
					} else{
						
						//$logoutUrl = $helper->getLogoutUrl($session,base_url().'admin/facebooklogin/login');
						$logoutUrl = base_url().'admin/logout';
						
						//echo '<pre>logoutUrl'; print_r($logoutUrl); die;
						
						 $this->session->set_flashdata('facebookError',  '<p class="facebookErrorText">Incorrect Google Login</p><p>The google login you entered does not have access to this CMS. </p><p>Please try using the google account we connected to your CMS.</p><p>Contact Website Dojo Support if you need assistance, <span class="emailAddress"><a href="mailto:support@websitedojo.com?Subject=Incorrect Google Login" class="button scroll">support@websitedojo.com</a><span>.</p><p class="logoutFBtext"><a href="'.$logoutUrl.'" TARGET = "_blank" class="facebookLogout">Try Again</a></p><p class="tryAgain" style="display:none;">Try Again</p>');
						
						
						
						redirect('admin/login?google_error=1&google_error_res='.$logoutUrl); 
						
					}
					
					/*echo "</br> User ID :".$user->id; 
					echo "</br> User Name :".$user->name;
					echo "</br> Gender :".$user->gender;
					echo "</br> User Email :".$user->email;
					echo "</br> User Link :".$user->link;    
					echo "</br><img src='$user->picture' height='200' width='200' > ";*/
					
					
				}
				
			}else{
				redirect('admin/login');
			}
			
		}else{
			redirect('admin/login');
		}
	}

}