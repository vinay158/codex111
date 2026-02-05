<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Product_categories extends CI_Controller {
	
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
	
			$this->db->query("UPDATE `tbl_product_categories` SET `pos`=" . $i . " WHERE `id`='" . $menu[$i] . "'") or die(mysqli_error($this->db->conn_id));
		}
	}
	
	public function index(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		if(!empty($is_logged_in) && $is_logged_in == true)
		{ 
			$data['title'] = 'Product categories';
			$data['link_type'] = 'product-categories';
			//$this->db->order_by("pos", "ASC");
			
			//$data['staff'] = $this->db->get("tblstaff")->result();
			
			$this->db->order_by('pos asc, id desc');
			$data['product_categories'] = $this->query_model->getbyTable('tbl_product_categories');
			
			$this->load->view("admin/products/categories/category_index", $data);
		
			
		}else
		{
			redirect('admin/login');
		}
	}
	
	public function edit(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		$this->load->helper('form');
		
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			if($this->uri->segment(4) != NULL){
				
				$data['title'] = 'Category';
				$data['details'] = $this->query_model->getBySpecific('tbl_product_categories','id',$this->uri->segment(4));
				
				
				if(isset($_POST['update'])):
				
					$updateData = array();
					$updateData['title']  = isset($_POST['title'])?$_POST['title']:'';
					$updateData['published']  = isset($_POST['publish'])?$_POST['publish']: 0;
					$slug = (isset($_POST['slug']) && !empty($_POST['slug'])) ? $_POST['slug'] : $_POST['title'];
					$updateData['slug'] =  !empty($slug) ? slugify($slug) : '';
					
					$this->query_model->update('tbl_product_categories', $this->uri->segment(4), $updateData);
					
					redirect("admin/product-categories");
				endif;
				
				$this->load->view("admin/products/categories/category_edit", $data);
			}else{ 
				redirect("admin/product-categories");
			}
		}else{ 
			redirect("admin/login");
		}
	}
	
	public function add(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		$this->load->helper('form');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['title'] = "Category";			
				
			if(isset($_POST['update'])):
				
				$insertData = array();
				$insertData['title']  = isset($_POST['title'])?$_POST['title']:'';
				$insertData['published']  = isset($_POST['publish'])?$_POST['publish']: 0;
				$insertData['created']  = date('Y-m-d H:i:s');
				
				$slug = (isset($_POST['slug']) && !empty($_POST['slug'])) ? $_POST['slug'] : $_POST['title'];
				$insertData['slug'] =  !empty($slug) ? slugify($slug) : '';
				
				$this->query_model->insertData('tbl_product_categories',$insertData);
				
				redirect("admin/product-categories");
				//$this->testimonials_model->addTestimonials();
			endif;
			
			$this->load->view("admin/products/categories/category_add", $data);	
		}else{
			redirect('admin/login');
		}
	
	}
	
	public function deleteitem(){
		$id = $_POST['delete-item-id'];
		$this->db->where("id", $id);
		if($this->db->delete("tbl_product_categories"))
		{
			redirect($this->index());
		}
		else
		{
		echo "<script language='javascript'>alert('Unable to delete product category');</script>";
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
		if($this->db->update("tbl_product_categories", array("published" => $pub)))
		{	
			echo 1;
			
		}
	}
}