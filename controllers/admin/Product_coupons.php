<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Product_coupons extends CI_Controller {
	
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
	
	
	
	
	
	public function index(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
		
			$records['title'] = 'Coupon Codes';
			$records['link_type'] = 'product-coupons';
			
			$this->db->order_by("id", 'desc');
			$this->db->select(array('id','title','published','start_date','end_date'));
			$records['promo_codes'] = $this->query_model->getbyTable('tbl_product_coupons');
			
			$records['product_shipping'] =  $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
			
			$this->load->view("admin/products/coupons/coupons_index", $records);
					
			
		}else
		{
			redirect('admin/login');
		}
	}
	
	
	public function add_coupon(){
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			
				
			$records['title'] = 'Add Onlinespecial Row';
			$records['link_type'] = 'about';
			
			
			if(isset($_POST['update'])){
				//echo '<pre>'; print_r($_POST); die;
						$data['title'] = $this->input->post('title'); 
						$data['discount_amount'] = $this->input->post('discount_amount');
						//$data['connect_to_trials'] = isset($_POST['connect_to_trials']) ? $_POST['connect_to_trials'] : 'all_trials';
						$data['discount_type'] = isset($_POST['discount_type']) ? $_POST['discount_type'] : 'amount';
						$data['discount_percent'] = isset($_POST['discount_percent']) ? $_POST['discount_percent'] : '';
						//$data['trial_offers'] = isset($_POST['trial_offers']) ? serialize($_POST['trial_offers']) : '';
						$data['start_date'] = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-d');
						$data['end_date'] = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');
						$data['minimum_cart_amount'] = (isset($_POST['minimum_cart_amount']) && !empty($_POST['minimum_cart_amount'])) ? $_POST['minimum_cart_amount'] : '';
						$data['created'] = date('Y-m-d h:i:s');
							
						
					$this->query_model->insertData('tbl_product_coupons', $data);
					
						redirect("admin/product-coupons");
				
			}
		
			$this->load->view("admin/products/coupons/coupon_add", $records);
			
		}else
		{
			redirect('admin/login');
		}
	}
	
	
	
		
	public function edit_coupon(){
		$is_logged_in = $this->session->userdata('is_logged_in');
		if(!empty($is_logged_in) && $is_logged_in == true)
		{
			
			
			$records['title'] = 'Edit Onlinespecial Row';
			$records['link_type'] = 'onlinespecial';
			
			
			$this->db->where("id", $this->uri->segment(4));
			$records['pagedetails'] = $this->query_model->getbyTable('tbl_product_coupons');
			
			$this->db->select('id');
			$this->db->where('coupon_id',$this->uri->segment(4));
			$this->db->where('is_payment_response',1);
			$total_coupon_uses = $this->query_model->getbySpecific('tbl_product_orders','is_delete',0);
			
			$records['total_coupon_uses'] = !empty($total_coupon_uses) ? count($total_coupon_uses) : 0;
			
			if(isset($_POST['update'])){
				
					$data['title'] = $this->input->post('title'); 
						$data['discount_amount'] = $this->input->post('discount_amount');
						//$data['connect_to_trials'] = isset($_POST['connect_to_trials']) ? $_POST['connect_to_trials'] : 'all_trials';
						$data['discount_type'] = isset($_POST['discount_type']) ? $_POST['discount_type'] : 'amount';
						$data['discount_percent'] = isset($_POST['discount_percent']) ? $_POST['discount_percent'] : '';
						//$data['connect_to_trials'] = isset($_POST['connect_to_trials']) ? $_POST['connect_to_trials'] : 'all_trials';
						//$data['trial_offers'] = isset($_POST['trial_offers']) ? serialize($_POST['trial_offers']) : '';
						$data['start_date'] = isset($_POST['start_date']) ? $_POST['start_date'] : date('Y-m-d');
						$data['end_date'] = isset($_POST['end_date']) ? $_POST['end_date'] : date('Y-m-d');
						$data['minimum_cart_amount'] = (isset($_POST['minimum_cart_amount']) && !empty($_POST['minimum_cart_amount'])) ? $_POST['minimum_cart_amount'] : '';
						
					//echo '<pre>'; print_r($data); die;	
					$this->query_model->updateData('tbl_product_coupons','id',$this->uri->segment(4), $data);
					
						redirect("admin/product-coupons");
						
				
			}
		
			$this->load->view("admin/products/coupons/coupon_edit", $records);
			
		}else
		{
			redirect('admin/login');
		}
	}
	
	
	
	public function publishOnlinespecialPromoCodes(){
		$id = $_POST['pub_id'];
		$pub = $_POST['publish_type'];
	
		$this->db->where("id", $id);
		if($this->db->update("tbl_product_coupons", array("published" => $pub)))
		{	
			echo 1;
		}
	}
		
	
	
	public function delete_onlinespecial_promo_code(){
		
		$id = $_POST['delete-item-id'];
			$this->db->where("id", $id);
			if($this->db->delete("tbl_product_coupons"))
			{
				redirect("admin/product-coupons");
			}
			else
			{
				redirect("admin/product-coupons");
			}
	}
	
	
	public function update_product_shipping(){
		
		$product_shipping =  $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
		
			if(isset($_POST['update_shipping'])){
				
				$postData = array();
				$postData['is_shipping_apply'] = (isset($_POST['is_shipping_apply']) && !empty($_POST['is_shipping_apply'])) ? $_POST['is_shipping_apply'] : 0;
				$postData['shipping_type'] = (isset($_POST['shipping_type']) && !empty($_POST['shipping_type'])) ? $_POST['shipping_type'] : 'free';
				$postData['shipping_amount'] = (isset($_POST['shipping_amount']) && !empty($_POST['shipping_amount'])) ? $_POST['shipping_amount'] : 0;
				if(!empty($product_shipping)){
					$this->query_model->update('tbl_product_shipping_taxes', 1, $postData);
				}else{
					$this->query_model->insertData('tbl_product_shipping_taxes',$postData);
				}
				
				redirect("admin/product-coupons");
			}
		
	}
	
	
	
	
	public function update_product_tax(){
		
		$product_shipping =  $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
		
			if(isset($_POST['update_tax'])){
				
				$postData = array();
				$postData['is_tax_apply'] = (isset($_POST['is_tax_apply']) && !empty($_POST['is_tax_apply'])) ? $_POST['is_tax_apply'] : 0;
				$postData['tax_type'] = (isset($_POST['tax_type']) && !empty($_POST['tax_type'])) ? $_POST['tax_type'] : 'tax_on_cart';
				$postData['tax_percent'] = (isset($_POST['tax_percent']) && !empty($_POST['tax_percent'])) ? $_POST['tax_percent'] : 0;
				if(!empty($product_shipping)){
					$this->query_model->update('tbl_product_shipping_taxes', 1, $postData);
				}else{
					$this->query_model->insertData('tbl_product_shipping_taxes',$postData);
				}
				
				redirect("admin/product-coupons");
			}
		
	}
	
	
	
	
	
	public function update_product_discount(){
		
		$product_shipping =  $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
		
			if(isset($_POST['update_discount'])){
				
				$postData = array();
				$postData['is_product_discount_apply'] = (isset($_POST['is_product_discount_apply']) && !empty($_POST['is_product_discount_apply'])) ? $_POST['is_product_discount_apply'] : 0;
				$postData['product_discount_type'] = (isset($_POST['product_discount_type']) && !empty($_POST['product_discount_type'])) ? $_POST['product_discount_type'] : 'discount_on_all_products';
				$postData['discount_percent'] = (isset($_POST['discount_percent']) && !empty($_POST['discount_percent'])) ? $_POST['discount_percent'] : 0;
				$postData['discount_title'] = (isset($_POST['discount_title']) && !empty($_POST['discount_title'])) ? $_POST['discount_title'] : '';
				if(!empty($product_shipping)){
					$this->query_model->update('tbl_product_shipping_taxes', 1, $postData);
				}else{
					$this->query_model->insertData('tbl_product_shipping_taxes',$postData);
				}
				
				redirect("admin/product-coupons");
			}
		
	}
	
	
	
	
	public function update_credit_card_fees(){
		
		$product_shipping =  $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
		
			if(isset($_POST['update_credit_card'])){
				
				$postData = array();
				$postData['is_card_fees_apply'] = (isset($_POST['is_card_fees_apply']) && !empty($_POST['is_card_fees_apply'])) ? $_POST['is_card_fees_apply'] : 0;
				$postData['card_fees_type'] = (isset($_POST['card_fees_type']) && !empty($_POST['card_fees_type'])) ? $_POST['card_fees_type'] : 'flat_rate';
				$postData['card_fees'] = (isset($_POST['card_fees']) && !empty($_POST['card_fees'])) ? $_POST['card_fees'] : 0;
				if(!empty($product_shipping)){
					$this->query_model->update('tbl_product_shipping_taxes', 1, $postData);
				}else{
					$this->query_model->insertData('tbl_product_shipping_taxes',$postData);
				}
				
				redirect("admin/product-coupons");
			}
		
	}
	
	
	
	
}