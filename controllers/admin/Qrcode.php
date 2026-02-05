<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Qrcode extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		$this->load->model('pagination_model');
		$this->load->library('pagination');
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$this->load->model('blog_model');
	}
	
	public function index()
	{
		redirect("admin/qrcode/view");
	}
	
	public function add(){ 
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
			$data['title'] = "Qr Code";
			$data['link_type'] = "qrcode";
			$data['pages'] = $this->query_model->getAllPagesWithLinks();
			
			if(isset($_POST['update'])) {
				
				$title = !empty($_POST['title']) ? trim($_POST['title']) : '';
				$url = !empty($_POST['url']) ? trim($_POST['url']) : '';
				$custom_url = !empty($_POST['custom_url']) ? trim($_POST['custom_url']) : '';
				$full_url  = base_url().$url;
				
				if(!empty($custom_url)){
					$url = "";
					$full_url = $custom_url;
				}
				
				
				$qrcode_response = $this->generate_qr_code($url,$full_url,$custom_url);
				
				$qr_code_img = ($qrcode_response['res'] == 1 && isset($qrcode_response['qr_code_img']) && !empty($qrcode_response['qr_code_img'])) ? $qrcode_response['qr_code_img'] : '';
				
				$data = array(
							'title' => $title,
							'url' => $url,
							'custom_url' => $custom_url,
							'qr_code_img' => $qr_code_img,
							'published' => 0,
							'created' => date('Y-m-d H:i:s')
							);
				
				
				if($this->query_model->insertData("tbl_qr_codes", $data)):
					redirect("admin/qrcode/view");
				endif;
			}
			
			$this->load->view("admin/qr_code_add", $data);
		}
		else{
			redirect("admin/login");
		}
	}
	
	public function edit(){
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
		$this->db->where("id",$this->uri->segment(4));
		$data['title'] = 'Qr code';
		$data['detail'] = $this->db->get("tbl_qr_codes")->result();
		$data['pages'] = $this->query_model->getAllPagesWithLinks();
			
		
		
			if(isset($_POST['update'])) {
				
				$title = !empty($_POST['title']) ? trim($_POST['title']) : '';
				$url = !empty($_POST['url']) ? trim($_POST['url']) : '';
				$custom_url = !empty($_POST['custom_url']) ? trim($_POST['custom_url']) : '';
				$full_url  = base_url().$url;
				
				if(!empty($custom_url)){
					$url = "";
					$full_url = $custom_url;
				}
				
				$qrcode_response = $this->generate_qr_code($url,$full_url,$custom_url);
				$qr_code_img = ($qrcode_response['res'] == 1 && isset($qrcode_response['qr_code_img']) && !empty($qrcode_response['qr_code_img'])) ? $qrcode_response['qr_code_img'] : '';
				
				$data = array(
							'title' => $title,
							'url' => $url,
							'custom_url' => $custom_url,
							'qr_code_img' => $qr_code_img,
							);
				
				
				if($this->query_model->update("tbl_qr_codes",$this->uri->segment(4),$data)):
					redirect("admin/qrcode/view");
				endif;
			}
			
			
		$this->load->view("admin/qr_code_edit", $data);
		
		
		
		}else
		{
			redirect('admin/login');
		}
	}
	
	public function view($page = 1){
		
	ob_start();
	$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true){
			$data['title'] = "Qr codes";
			$data['link_type'] = "qrcode";
			
			//** Pagination ** //
		
		$config = array();
	
		$config['per_page']= 15;
		$config['page']= $page;
		$config['uri_segment'] = 4;
		$config['use_page_numbers'] = TRUE;

		$config['next_link'] = 'Next';
		$config['prev_link'] = 'Prev';
		$config['base_url']= base_url().'admin/qrcode/view/'; 
		
		
		$config['total_rows'] = $this->pagination_model->record_count('tbl_qr_codes');
		$offset = ($page  == 1) ? 0 : ($page * $config['per_page']) - $config['per_page'];
		$this->db->order_by('id', 'desc');
		$this->db->select(array('id','title','published','qr_code_img'));
		$data['staff'] = $this->pagination_model->fetch_data('tbl_qr_codes',$config["per_page"], $offset, $config['total_rows']);
		$this->pagination->initialize($config);
		//echo '<pre>'; print_r($data['staff']); die;
		$data['paginglinks'] = $this->pagination->create_links();
		$data['config'] = $config;
		//echo '<pre>';print_r($data); die;
		$this->load->view('admin/qr_code_index',$data);			
			// ** </code> ** //
			
		}
		else{
		redirect("admin/login");
		}
	}
	
	public function publish(){
	$id = $_POST['pub_id'];
	$pub = $_POST['publish_type'];
	//$id = 1;
	//$pub = 1;
	$this->db->where("id", $id);
	if($this->db->update("tbl_qr_codes", array("is_display" => $pub)))
	{	
		echo 1;
		
	}
	}
	
	
	
	public function deleteitem(){
	$id = $_POST['delete-item-id'];
	$this->db->where("id", $id);
	if($this->db->delete("tbl_qr_codes"))
	{
	redirect($this->index());
	}
	else
	{
	echo "<script language='javascript'>alert('Unable to delete page');</script>";
	redirect($this->index());
	}
	}
	
	
	
	
	function get_unique_slug($slug, $id=''){
		
		$this->load->helper('string');
		
		$query = $this->db->get_where('tbl_qr_codes', array('slug' => $slug));
		
		if($query->num_rows() > 0){			
			$row = $query->row_object();
			if($id)
				$slug = $slug.'-'.$id;
			else{
				$rand = random_string('numeric', 3);
				$slug = $slug.'-'.$rand;					
			}
			return $slug;
		}else{
			return $slug;
		}		
	}
  	
	
	public function generate_qr_code($slug = "",$full_url = "",$custom_url = ""){
		$result = array();
		$result['res'] = 0;
		
		if(!empty($custom_url)){
			$slug = uniqid();
		}
		
		if(!empty($slug)){
			
			//$slug  = $slug;
			
			$domain_url = base_url().'Qrcode';
			
			if($_SERVER['HTTP_HOST'] == "localhost"){
				$domain_url = "http://localhost/dojo_demov5/Qrcode";
			}
			$url = $domain_url.'/index.php?slug='.$slug.'&full_url='.$full_url;
			//echo $url; die;
			$request = curl_init($url); // initiate curl object
			curl_setopt($request, CURLOPT_HEADER, 0); // set to 0 to eliminate header info from response
			curl_setopt($request, CURLOPT_RETURNTRANSFER, 1); // Returns response data instead of TRUE(1)

			curl_setopt($request, CURLOPT_SSL_VERIFYHOST, FALSE); 
			curl_setopt($request, CURLOPT_SSL_VERIFYPEER, FALSE); // uncomment if you get no gateway response and are using HTTPS
			curl_setopt($request, CURLOPT_FOLLOWLOCATION, true);

			$response = (string)curl_exec($request); // execute curl post and store results in $response
			$error_msg = curl_error($request);
			curl_close($request); // close curl object

			
			if(!empty($response)){
				$response = json_decode($response, true);
				$result['res'] = 1;
				$result['response'] = $response;
				
			}
		}
		
		return $response;
	}
	
	public function download_qr_code(){
		
		$id = (isset($_GET['id']) && !empty($_GET['id'])) ? $_GET['id'] : '';
		if(!empty($id)){
			$qr_code = $this->query_model->getBySpecific('tbl_qr_codes','id',$id);
			
			if(isset($qr_code[0]->qr_code_img) && !empty($qr_code[0]->qr_code_img)){
				$image_name = $qr_code[0]->qr_code_img;
				
				$image_path = base_url() . "Qrcode/images/$image_name";
				//echo $image_name.'===>'; 
				//echo $image_path; die;
				header('Content-Type: application/octet-stream');
				header("Content-Disposition: attachment; filename=$image_name");
				ob_clean();
				flush();
				readfile($image_path);
			}
			
		}
	}
	
}