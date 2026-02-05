<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Product_order_templates extends CI_Controller {
	
	function __construct(){
		parent::__construct();
		if (!$this->session->userdata('is_logged_in'))
        { 
            redirect('/admin/login');
        }
		
		$shopping_cart_is_active = $this->custom_functions_model->shopping_cart_is_active();
		
		if($shopping_cart_is_active == 0){
			redirect('/admin');
		}
		//$this->load->model('product_categories_model');
	}
	
	/*public function index()
	{
		redirect('admin/testimonials/view');
	}*/
	
	
	public function sortthis(){
	
		$menu = $_POST['menu'];
		for ($i = 0; $i < count($menu); $i++) {
	
			$this->db->query("UPDATE `tbl_product_order_templates` SET `pos`=" . $i . " WHERE `id`='" . $menu[$i] . "'") or die(mysqli_error($this->db->conn_id));
		}
	}
	
	public function index(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		if(!empty($is_logged_in) && $is_logged_in == true)
		{ 
			$data['title'] = 'Order Email Templates';
			$data['sms_title'] = 'Order SMS Templates';
			$data['link_type'] = 'product-order-templates';
			//$this->db->order_by("pos", "ASC");
			
			//$data['staff'] = $this->db->get("tblstaff")->result();
			
			$this->db->select(array('id','title','type'));
			$this->db->order_by('id asc');
			$this->db->where_in('template_type', array('user_order_confirmation','user_order_status_change'));
			$this->db->where('type','email');
			$data['order_email_templates'] = $this->query_model->getbyTable('tbl_product_order_templates');
			
			
			$this->db->select(array('id','title','type'));
			$this->db->order_by('id asc');
			$this->db->where_in('template_type', array('user_order_confirmation','user_order_status_change'));
			$this->db->where('type','sms');
			$data['order_sms_templates'] = $this->query_model->getbyTable('tbl_product_order_templates');
			
			$this->db->select(array('id','title','type'));
			$this->db->order_by('id asc');
			$this->db->where('template_type', 'admin_order_confirmation');
			$data['admin_order_templates'] = $this->query_model->getbyTable('tbl_product_order_templates');
			
			$this->load->view("admin/products/order-templates/template_index", $data);
		
			
		}else
		{
			redirect('admin/login');
		}
	}
	
	public function edit_email_template(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		$this->load->helper('form');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$email_template_id = $this->uri->segment(4);
		
			if($email_template_id != NULL){
				$data['title'] = "Edit - Email Template";
				$data['email_template_id']=$email_template_id;
				
				$this->db->where('type','email');
				$details = $this->query_model->getBySpecific('tbl_product_order_templates','id',$email_template_id);
				$data['details'] = !empty($details) ? $details[0] : array();
					
				if(isset($_POST['update'])):
					
					$updateData = array();
					$updateData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
					$updateData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
					$updateData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
					$updateData['updated'] = date('Y-m-d h:i:s');
					
					$this->query_model->update('tbl_product_order_templates', $email_template_id, $updateData);
					
					redirect("admin/product-order-templates");
				endif;
				
				$this->load->view("admin/products/order-templates/email_template_edit", $data);
			}else{ 
				redirect("admin/product-order-templates");
			}
		}else{ 
			redirect("admin/login");
		}
	}
	
	public function add_email_template(){ 
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		$this->load->helper('form');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['title'] = "Add : Email Template";			
				
			if(isset($_POST['update'])):
			
				$postData = array();
				$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
				$postData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
				$postData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
				$postData['created'] = date('Y-m-d h:i:s');
				$postData['updated'] = date('Y-m-d h:i:s');
				$postData['type'] = 'email';
				$postData['published'] = 1;
				
				
				$this->query_model->insertData('tbl_product_order_templates', $postData);
				
				redirect("admin/product-order-templates");
				//$this->testimonials_model->addTestimonials();
			endif;
			
			$this->load->view("admin/products/order-templates/email_template_add", $data);	
		}else{
			redirect('admin/login');
		}
	
	}
	
	
	
	public function edit_sms_template(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		$this->load->helper('form');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$email_template_id = $this->uri->segment(4);
		
			if($email_template_id != NULL){
				$data['title'] = "Edit - SMS Template";
				$data['email_template_id']=$email_template_id;
				
				$this->db->where('type','sms');
				$details = $this->query_model->getBySpecific('tbl_product_order_templates','id',$email_template_id);
				$data['details'] = !empty($details) ? $details[0] : array();
					
				if(isset($_POST['update'])):
					
					$updateData = array();
					$updateData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
					//$updateData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
					$updateData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
					$updateData['updated'] = date('Y-m-d h:i:s');
					
					$this->query_model->update('tbl_product_order_templates', $email_template_id, $updateData);
					
					redirect("admin/product-order-templates");
				endif;
				
				$this->load->view("admin/products/order-templates/sms_template_edit", $data);
			}else{ 
				redirect("admin/product-order-templates");
			}
		}else{ 
			redirect("admin/login");
		}
	}
	
	public function add_sms_template(){ 
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		$this->load->helper('form');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['title'] = "Add : SMS Template";			
				
			if(isset($_POST['update'])):
			
				$postData = array();
				$postData['title'] = isset($_POST['title']) ? trim($_POST['title']) : '';
				//$postData['subject'] = isset($_POST['subject']) ? trim($_POST['subject']) : '';
				$postData['description'] = isset($_POST['description']) ? trim($_POST['description']) : '';
				$postData['created'] = date('Y-m-d h:i:s');
				$postData['updated'] = date('Y-m-d h:i:s');
				$postData['type'] = 'sms';
				$postData['published'] = 1;
				
				
				$this->query_model->insertData('tbl_product_order_templates', $postData);
				
				redirect("admin/product-order-templates");
				//$this->testimonials_model->addTestimonials();
			endif;
			
			$this->load->view("admin/products/order-templates/sms_template_add", $data);	
		}else{
			redirect('admin/login');
		}
	
	}
	
	
	public function deleteitem(){
		$id = $_POST['delete-item-id'];
		$this->db->where("id", $id);
		if($this->db->delete("tbl_product_order_templates"))
		{
			redirect($this->index());
		}
		else
		{
		echo "<script language='javascript'>alert('Unable to delete product order templates');</script>";
			redirect($this->index());
		}
	}
	
	public function delete(){
		
		if(count($_POST)>0){			
						
			$id = $_POST['testimonials_id'];
			$this->db->where("id", $id);
			
			if($this->db->query("update tbltestimonials set photo='' where id=".$id.""))
			{	
				$dir=pathinfo(BASEPATH);
				$img=$dir['dirname'].'/'.$_POST['image_path'];				
				unlink($img);					
				echo 1;
			}
			else
			{
				echo 0;
			}
		}else{
				echo 0;
		}
	}
	
	public function publish(){
		$id = $_POST['pub_id'];
		$pub = $_POST['publish_type'];
		//$id = 1;
		//$pub = 1;
		$this->db->where("id", $id);
		if($this->db->update("tbl_product_order_templates", array("published" => $pub)))
		{	
			echo 1;
			
		}
	}
}