<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Blacklist_ips extends CI_Controller {
	
		
	function __construct(){
		parent::__construct();
		$this->load->model('pagination_model');
		$this->load->library('pagination');
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }		
	}
	
	
public function index(){
	
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');
	
	if(!empty($is_logged_in) && $is_logged_in == true){
		$data['title'] = "Blacklists";
		
		$this->db->order_by('id','desc');
		$this->db->select(array('type','blacklist_value'));
		$data['records'] = $this->query_model->getByTable('tbl_blacklist_ips');
		
		$this->load->view("admin/blacklist_ips", $data);
		
	}
}

public function save_blacklist_ip_address(){
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');
	
	if(!empty($is_logged_in) && $is_logged_in == true){
		
		if(isset($_POST['update']) && !empty($_POST['update'])){
			$blacklist_value = (isset($_POST['blacklist_value']) && !empty($_POST['blacklist_value'])) ? $_POST['blacklist_value'] : '';
			$type = (isset($_POST['type']) && !empty($_POST['type'])) ? $_POST['type'] : '';
			
			if(!empty($blacklist_value)){
				$exits_record = $this->query_model->getBySpecific('tbl_blacklist_ips','blacklist_value',$blacklist_value);
				
				if(empty($exits_record)){
					$insertData = array();
					$insertData['blacklist_value'] = $blacklist_value;
					$insertData['type'] = $type;
					$insertData['created'] = date('Y-m-d H:i:s');
					$this->query_model->insertData('tbl_blacklist_ips',$insertData);
				}
			}
			
			redirect('admin/blacklist-ips');
		}
	}else{
		redirect('admin/login');
	}
}


}