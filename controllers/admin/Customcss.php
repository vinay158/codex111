<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Customcss extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		//$this->load->model("customcss_model");
		
	}
	
	public function index(){
		
	$data['user_level']=$this->session->userdata['user_level'];
	$is_logged_in = $this->session->userdata('is_logged_in');

	if(!empty($is_logged_in) && $is_logged_in == true){
		$data['title'] = "Custom Css";
		$data['setting'] = $this->query_model->getbyTable("tblsite");
		
		ini_set('display_errors', 'On');
		error_reporting(E_ALL);
		
		$css_file_name = "custom.css";
		$front_layout_type = $this->query_model->site_front_layout_type();
		$data['front_layout_type'] = $front_layout_type;
		
		if($front_layout_type == "new_layout_v1"){
			$css_file_name = "custom_layout_v1.css";
		}
		
		$data['css_file_name'] = $css_file_name;
		
		$filename = base_url().$css_file_name;
		
		
		//$data['content'] = file_get_contents($filename);
		 
		
		if(isset($_POST['update'])){
			
			 $file = fopen($css_file_name,"w");
			 fwrite($file,trim($_POST['content']));
			fclose($file);
			
			redirect('admin/customcss');
		}
		
		
			$this->load->view("admin/customcss_index", $data);
		}else{
			redirect('admin/login');
		}
	}
	
}