<?php 
require 'vendor/autoload.php';

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Products extends CI_Controller {
	
	function __construct(){
		
		parent::__construct();
		
		$payment_gateway_is_active = $this->custom_functions_model->checkAnyPaymentGatewayIsActive();
		$shopping_cart_is_active = $this->custom_functions_model->shopping_cart_is_active();
		
		if($payment_gateway_is_active == 1 && $shopping_cart_is_active == 1){
			
		}else{
			redirect('/');
		}
		
	}
	
	public function index()
	{
	
		$this->db->order_by('pos','ASC');
		$this->db->select(array('id','title'));
		$data['product_categories'] = $this->query_model->getBySpecific('tbl_product_categories','published',1);
		
		/*$this->db->order_by('pos','ASC');
		$this->db->select(array('id','title','slug','category_id','is_varible_product','price'));
		$data['products'] = $this->query_model->getBySpecific('tbl_products','published',1);*/
		
		
		//$this->load->view('products/product_listing', $data);
		
		$front_layout_type = $this->query_model->site_front_layout_type();
		$data['front_layout_type'] = $front_layout_type;
		if($front_layout_type == "new_layout_v1"){
			$this->load->view('layouts/'.$front_layout_type.'/products/product_listing', $data);
		}else{
			$this->load->view('products/product_listing', $data);
		}
	}
	
	public function detail(){
		
		$slug = $this->uri->segment(2);
		
		if($slug != ""){
			
			$this->db->where('published',1);
			$product = $this->query_model->getBySpecific('tbl_products','slug',$slug);
			
			if(!empty($product)){
				$product = $product[0];
				$data['product'] = $product;
				
				$this->db->where('published',1);
				$this->db->select(array('id','title','slug'));
				$data['product_category'] = $this->query_model->getBySpecific('tbl_product_categories','id',$product->category_id);
				
				$this->db->where('main_image',1);
				$this->db->select('image');
				$product_main_image = $this->query_model->getBySpecific('tbl_product_images','product_id',$product->id);
				
				$this->db->select('image');
				$product_gallery_images = $this->query_model->getBySpecific('tbl_product_images','product_id',$product->id);
				
				$productImages = array();
				if(!empty($product_main_image)){
					$productImages[$product_main_image[0]->image] = $product_main_image[0]->image;
				}
				
				if(!empty($product_gallery_images)){
					foreach($product_gallery_images as $product_gallery_image){
						if(!isset($productImages[$product_gallery_image->image])){
							$productImages[$product_gallery_image->image] = $product_gallery_image->image;
						}
					}
				}
				
				$data['productImages'] = $productImages;
				
				$data['product_variants'] = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product->id);
				
				$data['shipping_detail'] = $this->query_model->getBySpecific('tbl_product_shipping_taxes','id',1);
		
				//$this->load->view('products/product_detail', $data);
				
				$front_layout_type = $this->query_model->site_front_layout_type();
				$data['front_layout_type'] = $front_layout_type;
				if($front_layout_type == "new_layout_v1"){
					$this->load->view('layouts/'.$front_layout_type.'/products/product_detail', $data);
				}else{
					$this->load->view('products/product_detail', $data);
				}
			
			}else{
				redirect('/products');
			}
			
		}else{
			redirect('/products');
		}
		
	}
	
	public function view_cart(){
		
		$data = array();
		$data['shipping_detail'] = $this->query_model->getBySpecific('tbl_product_shipping_taxes','id',1);
		
		//$this->load->view('products/view_cart', $data);
		
		$front_layout_type = $this->query_model->site_front_layout_type();
		$data['front_layout_type'] = $front_layout_type;
		if($front_layout_type == "new_layout_v1"){
			$this->load->view('layouts/'.$front_layout_type.'/products/view_cart', $data);
		}else{
			$this->load->view('products/view_cart', $data);
		}
		
	}
	
	
	
	public function ajax_request(){
		
		$result = array();
		$result['res'] = 0;
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		if($action == "show_products"){
			
			$category_id = (isset($_POST['cat_id']) && !empty($_POST['cat_id'])) ? $_POST['cat_id'] : '';
			$loaded_products =  (isset($_POST['loaded_products']) && !empty($_POST['loaded_products'])) ? $_POST['loaded_products'] : 0;
			$search_keyword =  (isset($_POST['search_keyword']) && !empty($_POST['search_keyword'])) ? $_POST['search_keyword'] : '';
			$limit =  (isset($_POST['load_product_limit']) && !empty($_POST['load_product_limit'])) ? $_POST['load_product_limit'] : 1;
			
			if($_SERVER['HTTP_HOST'] == "localhost"){
			 //$loaded_products = 0;
			 //$limit = 2;
			}
			
			$start = 0;
			$total_limit = $loaded_products + $limit;
			
			$this->db->order_by('pos','ASC');
			$this->db->limit($total_limit);
			$this->db->select(array('id','title','slug','category_id','is_varible_product','price'));
			if(!empty($search_keyword)){
				$this->db->like('title',$search_keyword, 'both');
			}else{
				if($category_id != "all" ){
					$this->db->where('category_id',$category_id);
				}
			}
			$data['products'] = $this->query_model->getBySpecific('tbl_products','published',1);
			
			
			$this->db->select(array('id'));
			if(!empty($search_keyword)){
				$this->db->like('title',$search_keyword, 'both');
			}else{
				if($category_id != "all" ){
					$this->db->where('category_id',$category_id);
				}
			}
			
			$total_products = $this->query_model->getBySpecific('tbl_products','published',1);
			
			$data['total_limit'] = $total_limit;
			$data['total_products'] = count($total_products);
			
			//$this->load->view('products/ajax_product_listing_load', $data);
			
			$front_layout_type = $this->query_model->site_front_layout_type();
			$data['front_layout_type'] = $front_layout_type;
			if($front_layout_type == "new_layout_v1"){
				$this->load->view('layouts/'.$front_layout_type.'/products/ajax_product_listing_load', $data);
			}else{
				$this->load->view('products/ajax_product_listing_load', $data);
			}
		
		}/*elseif($action == "get_product_price"){
			$product_id = (isset($_POST['product_id']) && !empty($_POST['product_id'])) ? $_POST['product_id'] : '';
			$varinat_id = (isset($_POST['varinat_id']) && !empty($_POST['varinat_id'])) ? $_POST['varinat_id'] : '';
			
			if(!empty($product_id) && !empty($varinat_id)){
				
				$this->db->where('product_id',$product_id);
				$product_vaiant_detail = $this->query_model->getBySpecific('tbl_product_variants','id',$varinat_id);
				
				if(!empty($product_vaiant_detail)){
					$result['res'] = 1;
					$result['price'] = $product_vaiant_detail[0]->price;
					$result['qty'] = $product_vaiant_detail[0]->qty;
				}
			}
			
			echo json_encode($result); die;
		}*/elseif($action == "get_product_price"){
			
			parse_str($_POST['formData'], $formData);
			
			$response_data = $this->getProductCartPrice($formData);
			
			echo json_encode($response_data); die;
			
		}elseif($action == "add_to_cart"){
			
			$json_result = array();
			$json_result['res'] = 0;
			
			parse_str($_POST['formData'], $formData);
			
			$response = $this->getProductCartPrice($formData);
			
			/*$qty_not_available = 0;
			if(isset($response['is_varible_product']) && $response['is_varible_product'] == 1){
				$available_qty = (isset($response['variant_qty']) && !empty($response['variant_qty'])) ? $response['variant_qty'] : 0;
				$cart_qty = $response['qty'];
				
				if($available_qty < $cart_qty){
					$qty_not_available = 1;
				}
			}*/
			
			
			if($response['res'] == 1){
				
				$product_key = (isset($response['variant_id']) && !empty($response['variant_id'])) ? $response['product_id'].'-'.$response['variant_id'] : $response['product_id'];
				
				$cart = array();
				$cart = $this->session->userdata('cart');
				
				if(isset($cart[$product_key]) && !empty($cart[$product_key])){
					
					$cart[$product_key]['qty'] = (isset($cart[$product_key]['qty']) && !empty($cart[$product_key]['qty'])) ? $cart[$product_key]['qty'] + $response['qty'] : 1;
					$cart[$product_key]['product_price'] = (isset($response['product_price']) && !empty($response['product_price'])) ? $response['product_price'] : '';
					
					$cart[$product_key]['total_price'] = $cart[$product_key]['product_price'] * $cart[$product_key]['qty'];
					
				}else{
					
					if(empty($cart)){
						$cart = array();
					}
					$cart[$product_key] = $response;
				}
				
				
				$this->session->set_userdata(array('cart' => $cart));
				
				$json_result['res'] = 1;
				$json_result['count_cart_items'] = !empty($cart) ? count($cart) : 0;
			}
			
			echo json_encode($json_result); die;
		
		}elseif($action == "remove_single_cart_item"){
			
			$json_result = array();
			$json_result['res'] = 0;
			
			$cart_id = (isset($_POST['cart_id']) && !empty($_POST['cart_id'])) ? $_POST['cart_id'] : '';
			
			if(!empty($cart_id)){
				$cart_items = $this->session->userdata('cart');
				
				if(isset($cart_items[$cart_id]) && !empty($cart_items[$cart_id])){
					unset($cart_items[$cart_id]);
				}
				
				$json_result['res'] = 1;
				$this->session->set_userdata(array('cart' => $cart_items));
			}
			
			echo json_encode($json_result); die;
			
		}elseif($action == "clear_cart_items"){
			
			$json_result = array();
			$json_result['res'] = 1;
			
			$this->session->unset_userdata('cart');
			
			echo json_encode($json_result); die;
		}elseif($action == "get_cities_by_state_id"){
			$data = array();
			$data['res'] = 0;
			$state_id = (isset($_POST['state_dropdown']) && !empty($_POST['state_dropdown'])) ? $_POST['state_dropdown'] : '';
			$country_id = (isset($_POST['country_id']) && !empty($_POST['country_id'])) ? $_POST['country_id'] : '';
			//echo $state_id.'===>'.$country_id; die;
			if(!empty($state_id)){
				
				if(!empty($country_id)){
					$this->db->where('country_id',$country_id);
				}
				//$this->db->where('is_city_empty',0);
				$this->db->select(array('id','name'));
				$cities_list = $this->query_model->getBySpecific('cities_list','state_id',$state_id);
				
				if(!empty($cities_list)){
					$data['res'] = 1;
					$data['cities_list'] = $cities_list;
				}
			}
			
			//$this->load->view('products/ajax_cities_list_dropdown', $data);
			
			$front_layout_type = $this->query_model->site_front_layout_type();
			$data['front_layout_type'] = $front_layout_type;
			if($front_layout_type == "new_layout_v1"){
				$this->load->view('layouts/'.$front_layout_type.'/products/ajax_cities_list_dropdown', $data);
			}else{
				$this->load->view('products/ajax_cities_list_dropdown', $data);
			}
		
		}
		
	}

public function update_cart(){
	$action = (isset($_POST['update']) && !empty($_POST['update'])) ? $_POST['update'] : '';
	$json_result = array();
	$json_result['res'] = 0;
	if($action == "update_cart"){
		
		$cart = $this->session->userdata('cart');
		
		$postCartData = (isset($_POST['cart']) && !empty($_POST['cart'])) ? $_POST['cart'] : '';
		if(!empty($postCartData) && !empty($cart)){
			
			if(!empty($postCartData) && !empty($cart)){
				foreach($postCartData as $product_key => $post_cart){
					
					if(isset($cart[$product_key]) && !empty($cart[$product_key])){
						
						$new_qty = (isset($post_cart['qty']) && !empty($post_cart['qty'])) ? $post_cart['qty'] : 1;
						
						$cart[$product_key]['qty'] = $new_qty;
						$cart[$product_key]['product_price'] = (isset($cart[$product_key]['product_price']) && !empty($cart[$product_key]['product_price'])) ? $cart[$product_key]['product_price'] : '';
						
						$cart[$product_key]['total_price'] = $cart[$product_key]['product_price'] * $cart[$product_key]['qty'];
					}
				}
			}
			
			
			$this->session->set_userdata(array('cart' => $cart));
				
			/*$json_result['res'] = 1;
			$json_result['count_cart_items'] = !empty($cart) ? count($cart) : 0;
			echo json_encode($json_result); die;*/
			
			redirect('/cart');
		}
		
		
	}
}	
	
	public function getProductCartPrice($formData){
			
			
			$product_id = (isset($formData['product_id']) && !empty($formData['product_id'])) ? $formData['product_id'] : '';
			$is_varible_product = (isset($formData['is_varible_product']) && !empty($formData['is_varible_product'])) ? $formData['is_varible_product'] : 0;
			$qty = (isset($formData['qty']) && !empty($formData['qty'])) ? $formData['qty'] : 0;
			$product_variant_id = (isset($formData['product_variant_id']) && !empty($formData['product_variant_id'])) ? $formData['product_variant_id'] : '';
		
			$this->db->select(array('id','is_varible_product','price','qty','tax','published','sku','discount_title','discount_percent'));
			$product_detail = $this->query_model->getBySpecific('tbl_products','id',$product_id);
			
			$productCart = array();
			$productCart['res'] = 0;
			$productCart['error_msg'] = '';
			if(!empty($product_detail)){
				$product_detail = $product_detail[0];
				//echo $product_detail->id .'==>'. $product_id  .'==>'.  $product_detail->is_varible_product  .'==>'.  $is_varible_product  .'==>'.  $qty  .'==>'.  1; die;
				if($product_detail->id == $product_id && $product_detail->is_varible_product == $is_varible_product && $qty >= 1){
					$productCart['is_varible_product'] = $is_varible_product;
					$productCart['qty'] = $qty;
					$productCart['sku'] = $product_detail->sku;
					$productCart['product_id'] = $product_id;
					
					if($is_varible_product == 1){
						
						if(!empty($product_variant_id)){
							$product_variant = $this->custom_functions_model->getProductVariants($product_id,$product_variant_id);
							
							if(!empty($product_variant)){
								
								$discount_setting = $this->custom_functions_model->getProductDiscountPercent();
								$discountedPriceResult = $this->custom_functions_model->getProductPriceDiscountAmount($discount_setting,$product_detail,$product_variant[0]->price,$product_variant[0]);
								$sale_price = (isset($discountedPriceResult['sale_price']) && !empty($discountedPriceResult['sale_price'])) ? $discountedPriceResult['sale_price'] : $discountedPriceResult['original_price'];
						
								$productCart['product_price'] = $this->custom_functions_model->product_price_with_tax($sale_price,$product_detail->tax);
								$productCart['original_price'] = $this->custom_functions_model->product_price_with_tax($product_variant[0]->price,$product_detail->tax);
								$productCart['is_discount_appiled'] = (isset($discountedPriceResult['is_discount_appiled']) && !empty($discountedPriceResult['is_discount_appiled'])) ? $discountedPriceResult['is_discount_appiled'] : 0;
								$productCart['discount_title'] = (isset($discountedPriceResult['discount_title']) && !empty($discountedPriceResult['discount_title'])) ? $discountedPriceResult['discount_title'] : '';
								$productCart['discount_percent'] = (isset($discountedPriceResult['discount_percent']) && !empty($discountedPriceResult['discount_percent'])) ? $discountedPriceResult['discount_percent'] : '';
								
								//$productCart['product_price'] = $this->custom_functions_model->product_price_with_tax($product_variant[0]->price,$product_detail->tax);
								$productCart['total_price'] = $this->custom_functions_model->price_number_format($productCart['product_price'] * $qty);
								$productCart['variant_id'] = $product_variant_id;
								
								$product_attributes = !empty($product_variant[0]->attribute_value_ids) ? json_decode($product_variant[0]->attribute_value_ids, true) : '';
								
								$productCart['variant_name'] = $this->custom_functions_model->get_varinat_name_to_ids($product_attributes);
								$productCart['variant_qty'] = $product_variant[0]->qty;
								$productCart['sku'] = $product_variant[0]->sku;
								$productCart['res'] = 1;
								unset($productCart['error_msg']);
							}
						}else{
							$productCart['error_msg'] = 'Something went wrong 1';
						}
						
					}else{
						$productCart['res'] = 1;
						unset($productCart['error_msg']);
						
						$discount_setting = $this->custom_functions_model->getProductDiscountPercent();
						$discountedPriceResult = $this->custom_functions_model->getProductPriceDiscountAmount($discount_setting,$product_detail,$product_detail->price);
						
						$sale_price = (isset($discountedPriceResult['sale_price']) && !empty($discountedPriceResult['sale_price'])) ? $discountedPriceResult['sale_price'] : $discountedPriceResult['original_price'];
						
						$productCart['product_price'] = $this->custom_functions_model->product_price_with_tax($sale_price,$product_detail->tax);
						$productCart['original_price'] = $this->custom_functions_model->product_price_with_tax($product_detail->price,$product_detail->tax);
						$productCart['is_discount_appiled'] = (isset($discountedPriceResult['is_discount_appiled']) && !empty($discountedPriceResult['is_discount_appiled'])) ? $discountedPriceResult['is_discount_appiled'] : 0;
						$productCart['discount_title'] = (isset($discountedPriceResult['discount_title']) && !empty($discountedPriceResult['discount_title'])) ? $discountedPriceResult['discount_title'] : '';
						$productCart['discount_percent'] = (isset($discountedPriceResult['discount_percent']) && !empty($discountedPriceResult['discount_percent'])) ? $discountedPriceResult['discount_percent'] : '';
						
						$productCart['total_price'] = $this->custom_functions_model->price_number_format($productCart['product_price'] * $qty);
					}
					
				}else{
					$productCart['error_msg'] = 'Something went wrong 2';
				}
			}else{
				$productCart['error_msg'] = 'Something went wrong 3';
			}
			
			return $productCart;
	}
	

	
public function ajax_apply_coupon_code(){
	
	$result = $this->custom_functions_model->getProductCouponCodeResult($_POST);
	
	echo json_encode($result); exit();
}




}


