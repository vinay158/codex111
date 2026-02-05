<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Product_attributes extends CI_Controller {
	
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
	
	
	public function index(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
		
			$records['title'] = 'Product Attributes';
			$records['link_type'] = 'product-attributes';
			
			$this->db->order_by("id", 'desc');
			$records['product_attributes'] = $this->query_model->getbyTable('tbl_product_attributes');
			//$records['product_attributes'] = array();
			
			$this->load->view("admin/products/attributes/attributes_index", $records);
					
			
		}else
		{
			redirect('admin/login');
		}
	}
	
	
	public function add_attribute(){
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			if(isset($_POST['update'])){
				$postData['title'] = $this->input->post('title');
				$postData['published'] = 1;
				$postData['created'] = date('Y-m-d');
				
				$this->query_model->insertData('tbl_product_attributes', $postData);
					
				redirect("admin/product-attributes");
			}
		}else{
			redirect('admin/login');
		}
	}
	
	public function edit_attribute(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{ 
			if(isset($_POST['update'])){
				$product_attribute_id = (isset($_POST['product_attribute_id']) && !empty($_POST['product_attribute_id'])) ? $_POST['product_attribute_id'] : '';
				
				if(!empty($product_attribute_id)){
				
					$postData['title'] = $this->input->post('title');
					$postData['published'] = (isset($_POST['published']) && !empty($_POST['published'])) ? $_POST['published'] : 0;
					$postData['created'] = date('Y-m-d');
					
					$this->query_model->updateData('tbl_product_attributes','id',$product_attribute_id, $postData);
						
					redirect("admin/product-attributes");
				}
			}
		}else{
			redirect('admin/login');
		}
	}
	
	
	
	public function update_attribute_title(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{ 
			$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
			$attribute_id = (isset($_POST['attribute_id']) && !empty($_POST['attribute_id'])) ? $_POST['attribute_id'] : '';
			$title = (isset($_POST['title']) && !empty($_POST['title'])) ? $_POST['title'] : '';
			//echo $action.'===>'.$attribute_id.'===>'.$title; die;
			if(!empty($action) && !empty($attribute_id) && !empty($title)){
				$updateData = array();
				$updateData['title'] = $title;
				$this->query_model->updateData('tbl_product_attributes','id',$attribute_id, $updateData);
			}
			
			echo 1;
		}else{
			redirect('admin/login');
		}
	}
	
	public function delete_attribute(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			if($this->uri->segment(4) != ""){
				
				$product_attribute_id = $this->uri->segment(4);
				
				$this->db->where("id", $product_attribute_id);
				if($this->db->delete("tbl_product_attributes"))
				{
					$this->db->where("attribute_id", $product_attribute_id);
					$this->db->delete("tbl_product_attribute_values");
					
					redirect("admin/product-attributes");
						
				}
			}
		}
		
	}
	
	
	
	public function ajax_product_attribute_value(){
		
		if(isset($_POST['action_type']) && !empty($_POST['action_type'])){
			$records = array();
			$records['detail'] = array();
			$records['action_type'] = $_POST['action_type'];
			$records['item_id'] = $_POST['item_id'];
			$records['table_name'] = $_POST['table_name'];
			$records['form_type'] = $_POST['form_type'];
			$records['product_attribute_id'] = $_POST['product_attribute_id'];
			
			if($records['action_type'] == "edit" && !empty($records['item_id'])){
				
				$this->db->where("id", $records['item_id']);
				$detail = $this->query_model->getbyTable($records['table_name']);
				if(!empty($detail)){
					$records['detail'] = $detail[0];
				}
			}
			
			$this->load->view("admin/ajax_product_attribute_value", $records);
		}
	}
	
	
	public function ajax_save_product_attribute_value(){
		
		parse_str($_POST['formData'], $searcharray);
		
		$result = array();
		$result['res'] = 0;
		if(isset($searcharray['update'])){
				//echo '<pre>searcharray'; print_r($searcharray); die;
				$item_id = isset($searcharray['item_id']) ? $searcharray['item_id'] : '';
				
				$data['title'] = isset($searcharray['title']) ? $searcharray['title'] : '';
				$data['attribute_id'] = isset($searcharray['product_attribute_id']) ? $searcharray['product_attribute_id'] : '';
				
				$product_attribute_title = "";
				if(!empty($data['attribute_id'])){
					$this->db->select("title");
					$product_attribute_detail = $this->query_model->getbySpecific('tbl_product_attributes','id',$data['attribute_id']);
					$product_attribute_title = !empty($product_attribute_detail) ? $product_attribute_detail[0]->title : '';
				}
				
			
				$table_name = isset($searcharray['table_name']) ? $searcharray['table_name'] : '';
				$form_type = isset($searcharray['form_type']) ? $searcharray['form_type'] : '';
				
				
				if(!empty($item_id)){
					
					$this->query_model->updateData($table_name,'id',$item_id, $data);
					$insert_id = $item_id;
					$result['form_action'] = 'edit';
				}else{
					$data['published'] = 1;
					$data['pos'] = 0;
					$this->query_model->insertData($table_name, $data);
					$insert_id = $this->db->insert_id();
					$result['form_action'] = 'add';
				}
					
				$result['res'] = 1;
				$result['id'] = $insert_id;
				$result['title'] = $data['title'];
				$result['attribute_id'] = $data['attribute_id'];
				$result['product_attribute_title'] = $product_attribute_title;
				$result['form_type'] = $form_type;
				$result['table_name'] = $table_name;
					
				
			}
		echo json_encode($result); 	
	}
	
	
	
}