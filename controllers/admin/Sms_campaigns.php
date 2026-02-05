<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Sms_campaigns extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('pagination_model');
		$this->load->library('pagination');
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model("elastic_mail_model");
		
		$is_active_bulk_sms_api = $this->query_model->is_active_bulk_sms_api();
		
		$data['user_level']=$this->session->userdata['user_level'];
		if($is_active_bulk_sms_api == 0){
			redirect('admin/dashboard');
		}else{
			if($data['user_level'] != 1){
				$userPermissions = $this->query_model->getUserPermission($this->session->userdata('userid'));
				if(!empty($userPermissions) && strstr($userPermissions[0]->slug, 'admin/sms-campaigns')){
					
				}else{
					redirect('admin/dashboard');
				}
				
			}
		}
		
		
	}
	
	public function index($page = 1)
	{
		
		$data['user_level']=$this->session->userdata['user_level'];
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		$twilio_chat_api_is_active = $this->query_model->checkTwilioApiIsActive();
		if($twilio_chat_api_is_active == 0){
			redirect('/admin');
		}
		
		
		$data = array();
		
		$data['title'] = "Bulk SMS - Templates";
		$data['link_type'] = "bulk-sms-templates";
		
		
		
		
		$this->load->view('admin/sms-campaigns/campaign_index', $data);
	}

}