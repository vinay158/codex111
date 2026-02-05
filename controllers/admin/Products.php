<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Products extends CI_Controller {
	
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
	
	
	public function sortthis(){
	
		$menu = $_POST['menu'];
		for ($i = 0; $i < count($menu); $i++) {
	
			$this->db->query("UPDATE `tbl_products` SET `pos`=" . $i . " WHERE `id`='" . $menu[$i] . "'") or die(mysqli_error($this->db->conn_id));
		}
	}
	
	public function index(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		
		if(!empty($is_logged_in) && $is_logged_in == true)
		{ 
			$data['title'] = 'Products';
			$data['link_type'] = 'products';
			
			$category_id = (isset($_GET['category']) && !empty($_GET['category'])) ? $_GET['category'] : '';
			
			$this->db->order_by('pos asc, id desc');
			if(!empty($category_id)){
				$this->db->where('category_id',$category_id);
			}
			$data['products'] = $this->query_model->getbyTable('tbl_products');
			
			$this->db->order_by('pos asc, id desc');
			$data['product_categories'] = $this->query_model->getbyTable('tbl_product_categories');
			
			
			$this->load->view("admin/products/product_index", $data);
		
			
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
				
				$data['title'] = 'Product';
				$data['details'] = $this->query_model->getBySpecific('tbl_products','id',$this->uri->segment(4));
				
				$this->db->order_by('pos','ASC');
				$this->db->select(array('id','title'));
				$data['product_categories'] = $this->query_model->getBySpecific('tbl_product_categories','published',1);
				
				$this->db->order_by('id','desc');
				$data['selected_images'] = $this->query_model->getbySpecific('tbl_product_images', 'product_id', $this->uri->segment(4));
				
				//$this->db->order_by('pos','ASC');
				$this->db->select(array('id','title'));
				$data['product_attributes'] = $this->query_model->getBySpecific('tbl_product_attributes','published',1);
				
				$data['product_variants'] = $this->query_model->getBySpecific('tbl_product_variants','product_id',$this->uri->segment(4));
				
				$data['product_tax'] = $this->query_model->getBySpecific('tbl_product_shipping_taxes','id',1);
				
				
				$data['sales_report'] = $this->custom_functions_model->getSoldProductsRecord($data['details'], $data['product_variants']);
				//echo '<pre>'; print_r($data['product_variants']); die;
				
				if(isset($_POST['update'])):
				//echo '<pre>_POST'; print_r($_POST);  die;
					$updateData = array();
					$updateData['title']  = isset($_POST['title'])?$_POST['title']:'';
					$updateData['category_id']  = (isset($_POST['category_id']) && !empty($_POST['category_id']))?$_POST['category_id']: '';
					$updateData['published']  = (isset($_POST['publish']) && !empty($_POST['publish']))?$_POST['publish']: 0;
					$updateData['is_varible_product']  = (isset($_POST['is_varible_product']) && !empty($_POST['is_varible_product']))?$_POST['is_varible_product']: 0;
					$updateData['price']  = (isset($_POST['price']) && !empty($_POST['price']))?$_POST['price']: 0;
					$updateData['qty']  = (isset($_POST['qty']) && !empty($_POST['qty']))?$_POST['qty']: 0;
					$updateData['tax']  = (isset($_POST['tax']) && !empty($_POST['tax']))?$_POST['tax']: 0;
					$updateData['attributes']  = (isset($_POST['attributes']) && !empty($_POST['attributes']))?json_encode($_POST['attributes']): '';
					$updateData['description']  = (isset($_POST['description']) && !empty($_POST['description']))?$_POST['description']: '';
					$updateData['meta_title']  = (isset($_POST['meta_title']) && !empty($_POST['meta_title']))?$_POST['meta_title']: '';
					$updateData['meta_desc']  = (isset($_POST['meta_desc']) && !empty($_POST['meta_desc']))?$_POST['meta_desc']: '';
					$updateData['sku']  = (isset($_POST['sku']) && !empty($_POST['sku']))?$_POST['sku']: '';
					$updateData['discount_title']  = (isset($_POST['discount_title']) && !empty($_POST['discount_title']))?$_POST['discount_title']: '';
					$updateData['discount_percent']  = (isset($_POST['discount_percent']) && !empty($_POST['discount_percent']))?$_POST['discount_percent']: 0;
					
					
					
					$slug = (isset($_POST['slug']) && !empty($_POST['slug'])) ? $_POST['slug'] : $_POST['title'];
					$updateData['slug'] =  !empty($slug) ? slugify($slug) : '';
					
					$this->query_model->update('tbl_products', $this->uri->segment(4), $updateData);
					
					if(isset($_POST['product_combination']) && !empty($_POST['product_combination'])){
						$attributes = (isset($_POST['attributes']) && !empty($_POST['attributes']))? $_POST['attributes'] : '';
						
						$this->saveProductVariants($this->uri->segment(4),$attributes,$_POST['product_combination']);
					}
					
					if(isset($_POST['photo_gallery']) && !empty($_POST['photo_gallery'])){
						$product_main_image  = (isset($_POST['product_main_image']) && !empty($_POST['product_main_image']))?$_POST['product_main_image']: '';
						$this->saveProductImages($this->uri->segment(4),$_POST['photo_gallery'],$product_main_image);
					}
					
					redirect("admin/products");
				endif;
				
				$this->load->view("admin/products/product_edit", $data);
			}else{ 
				redirect("admin/products");
			}
		}else{ 
			redirect("admin/login");
		}
	}
	
	public function add(){
		
		$is_logged_in = $this->session->userdata('is_logged_in');
		$this->load->helper('form');
	
		if(!empty($is_logged_in) && $is_logged_in == true){
			
			$data['title'] = "Product";			
			
			$this->db->order_by('pos','ASC');
			$this->db->select(array('id','title'));
			$data['product_categories'] = $this->query_model->getBySpecific('tbl_product_categories','published',1);
			
			$this->db->select(array('id','title'));
			$data['product_attributes'] = $this->query_model->getBySpecific('tbl_product_attributes','published',1);
			
			$data['product_tax'] = $this->query_model->getBySpecific('tbl_product_shipping_taxes','id',1);
				
			if(isset($_POST['update'])):
				
					$insertData = array();
					$insertData['title']  = isset($_POST['title'])?$_POST['title']:'';
					$insertData['category_id']  = (isset($_POST['category_id']) && !empty($_POST['category_id']))?$_POST['category_id']: '';
					$insertData['published']  = (isset($_POST['publish']) && !empty($_POST['publish']))?$_POST['publish']: 0;
					$insertData['is_varible_product']  = (isset($_POST['is_varible_product']) && !empty($_POST['is_varible_product']))?$_POST['is_varible_product']: 0;
					$insertData['price']  = (isset($_POST['price']) && !empty($_POST['price']))?$_POST['price']: 0;
					$insertData['qty']  = (isset($_POST['qty']) && !empty($_POST['qty']))?$_POST['qty']: 0;
					$insertData['tax']  = (isset($_POST['tax']) && !empty($_POST['tax']))?$_POST['tax']: 0;
					$insertData['attributes']  = (isset($_POST['attributes']) && !empty($_POST['attributes']))?json_encode($_POST['attributes']): '';
					$insertData['description']  = (isset($_POST['description']) && !empty($_POST['description']))?$_POST['description']: '';
					$insertData['meta_title']  = (isset($_POST['meta_title']) && !empty($_POST['meta_title']))?$_POST['meta_title']: '';
					$insertData['meta_desc']  = (isset($_POST['meta_desc']) && !empty($_POST['meta_desc']))?$_POST['meta_desc']: '';
					$insertData['sku']  = (isset($_POST['sku']) && !empty($_POST['sku']))?$_POST['sku']: '';
					$insertData['discount_title']  = (isset($_POST['discount_title']) && !empty($_POST['discount_title']))?$_POST['discount_title']: '';
					$insertData['discount_percent']  = (isset($_POST['discount_percent']) && !empty($_POST['discount_percent']))?$_POST['discount_percent']: 0;
					
					
					$slug = (isset($_POST['title']) && !empty($_POST['title'])) ? $_POST['title'] : $_POST['title'];
					$insertData['slug'] =  !empty($slug) ? slugify($slug) : '';
					
					$this->query_model->insertData('tbl_products',$insertData);
					$product_id = $this->db->insert_id();
					
					if(isset($_POST['product_combination']) && !empty($_POST['product_combination'])){
						$attributes = (isset($_POST['attributes']) && !empty($_POST['attributes']))? $_POST['attributes'] : '';
						
						$this->saveProductVariants($product_id,$attributes,$_POST['product_combination']);
					}
					
					if(isset($_POST['photo_gallery']) && !empty($_POST['photo_gallery'])){
						$product_main_image  = (isset($_POST['product_main_image']) && !empty($_POST['product_main_image']))?$_POST['product_main_image']: '';
						$this->saveProductImages($product_id,$_POST['photo_gallery'],$product_main_image);
					}
				
				
				redirect("admin/products");
				
			endif;
			
			$this->load->view("admin/products/product_add", $data);	
		}else{
			redirect('admin/login');
		}
	
	}
	
	public function deleteitem(){
		$id = $_POST['delete-item-id'];
		$this->db->where("id", $id);
		if($this->db->delete("tbl_products"))
		{
			redirect($this->index());
		}
		else
		{
		echo "<script language='javascript'>alert('Unable to delete product');</script>";
			redirect($this->index());
		}
	}
	
	public function publish(){
		$id = $_POST['pub_id'];
		$pub = $_POST['publish_type'];
		//$id = 1;
		//$pub = 1;
		$this->db->where("id", $id);
		if($this->db->update("tbl_products", array("published" => $pub)))
		{	
			echo 1;
			
		}
	}
	
	
	
	
	public function ajax_request(){
		
		$action = (isset($_POST['action']) && !empty($_POST['action'])) ? $_POST['action'] : '';
		
		/*if($_SERVER['HTTP_HOST'] == "localhost"){
			$this->sendOrderStatusChangeMailAndSMS(42);
		}*/
		
		$response = array();
		$response['res'] = 0;
		if(!empty($action)){
			if($action == "delete_image"){
				
				$file_name = (isset($_POST['file_name']) && !empty($_POST['file_name'])) ? $_POST['file_name'] : '';
				$product_id = (isset($_POST['product_id']) && !empty($_POST['product_id'])) ? $_POST['product_id'] : '';
				
				if($product_id > 0 && !empty($file_name)){
					
					$this->db->where('product_id',$product_id);
					$record_exit = $this->query_model->getbySpecific('tbl_product_images', 'image', $file_name);
					
					if(!empty($record_exit)){
						
						$dir=pathinfo(BASEPATH);
						$main_img=$dir['dirname'].'/upload/products/'.$file_name;
						if(file_exists($main_img)){
							unlink($main_img);
						}
						
						
						$thumb_img=$dir['dirname'].'/upload/products/thumb/'.$file_name;	
						if(file_exists($thumb_img)){
							unlink($thumb_img);
						}
						
						$this->db->where("id", $record_exit[0]->id);
						$this->db->delete('tbl_product_images');
					}
					
				}
				$response['res'] = 1;
			}elseif($action == "upload_image"){
				
				$image_full_path = '';
				if(isset($_FILES['file']['name']) && !empty($_FILES['file']['name'])){
					
					  $file_name = $_FILES['file']['name'];
					  $file_size =$_FILES['file']['size'];
					  $file_tmp =$_FILES['file']['tmp_name'];
					  $file_type=$_FILES['file']['type'];
					  
					  $file_name = str_replace(' ', '-', $file_name);
					  $file_name = preg_replace('/[^A-Za-z0-9\-.]/', '', $file_name);
					  
					 
					  
					  if($file_size > 10485760){
						 $errors='File size must be excately 10 MB';
					  }
					
					  if(empty($errors)==true){
						  
						$dir_path = '';
						
						$folder_path = 'upload/products/';
						$upload_dir = $dir_path.$folder_path;
						
						$moved  = move_uploaded_file($file_tmp,$upload_dir.$file_name);
						
						if( $moved ) {
							 // echo "Successfully uploaded";   
							$image_full_path = $file_name;
							
							$imageType = str_replace('image/','',$file_type);
							if($imageType == 'png'){
								$this->query_model->resize_and_crop_png_staff($folder_path.$file_name, $folder_path.'/thumb/'.$file_name, 600, 600);
							}elseif($imageType == 'gif'){
								$this->query_model->resize_and_crop_gif_staff($folder_path.$file_name, $folder_path.'/thumb/'.$file_name, 600, 600);
							} else {
								$this->query_model->resize_and_crop_staff($folder_path.$file_name, $folder_path.'/thumb/'.$file_name, 600, 600);
							}
							
							$response['type'] = 'upload_img';
							$response['result'] = $image_full_path;
							$response['res'] = 1;
							
						} else {
							//$upload_max_size = ini_get('upload_max_filesize');
						  //echo $upload_max_size."=>Not uploaded because of error #".$_FILES["file"]["error"].'==>';
						}
					}else{
						$response['type'] = 'upload_img';
						$response['result'] = $errors;
						$response['res'] = 2;
					}
				  
				}
				
			}elseif($action == "delete_variant"){
				
				$variant_id = (isset($_POST['variant_id']) && !empty($_POST['variant_id'])) ? $_POST['variant_id'] : '';
				
				if(!empty($variant_id)){
					$this->db->where("id", $variant_id);
					$this->db->delete('tbl_product_variants');
					$response['res'] = 1;
				}
				
			}elseif($action  == "update_order_status"){
				
				$new_order_status = (isset($_POST['new_order_status']) && !empty($_POST['new_order_status'])) ? $_POST['new_order_status'] : '';
				$old_order_status = (isset($_POST['old_order_status']) && !empty($_POST['old_order_status'])) ? $_POST['old_order_status'] : '';
				$order_id = (isset($_POST['order_id']) && !empty($_POST['order_id'])) ? $_POST['order_id'] : '';
				
				if(!empty($order_id) && !empty($new_order_status) && !empty($old_order_status)){
					if($new_order_status != $old_order_status){
						
						$updateOrderData = array();
						$updateOrderData['status'] = $new_order_status;
						$updateOrderData['updated_at'] = date('Y-m-d H:i:s');
						
						$this->query_model->updateData('tbl_product_orders', 'id', $order_id, $updateOrderData);
						
						$this->sendOrderStatusChangeMailAndSMS($order_id);
						
						$response['res'] = 1;
					}
				}
				//echo '<pre>POST'; print_r($_POST); die;
			}
		}
		
		echo json_encode($response); die;
	}
	
	
public function saveProductImages($product_id = "",$photo_gallery = "",$product_main_image = ""){
	
	if(!empty($product_id) && !empty($photo_gallery)){
		$i = 1;
		
		foreach($photo_gallery as $key => $image){
			if(!empty($image)){
				$this->db->where('product_id',$product_id);
				$record_exit = $this->query_model->getbySpecific('tbl_product_images', 'image', $image);
				
				if(empty($record_exit)){
					$insertData = array();
					$insertData['product_id']  = $product_id;
					$insertData['image']  = $image;
					if(!empty($product_main_image)){
						$insertData['main_image']  = (!empty($product_main_image) && $product_main_image == $key) ? 1 : 0 ;
					}else{
						$insertData['main_image']  = ($i == 1) ? 1 : 0 ;
					}
					
					$this->query_model->insertData('tbl_product_images',$insertData);
				}else{
					$updateData = array();
					if(!empty($product_main_image)){
						$updateData['main_image']  = (!empty($product_main_image) && $product_main_image == $key) ? 1 : 0 ;
					}else{
						$updateData['main_image']  = ($i == 1) ? 1 : 0 ;
					}
					
					$this->query_model->update('tbl_product_images', $record_exit[0]->id, $updateData);
				}
			}
			$i++;
		}
	}
}

	
public function saveProductVariants($product_id = "",$selected_attributes = "",$product_combinations = ""){
	
	if(!empty($product_id) && !empty($product_combinations)){
		if(isset($product_combinations['custom_key'])){
			unset($product_combinations['custom_key']);
		}
		
		foreach($product_combinations as $product_variant){
			
			$variant_id = (isset($product_variant['id']) && !empty($product_variant['id'])) ? $product_variant['id'] : '';
			
			$attributes = array();
			if(isset($product_variant['attribute']) && !empty($product_variant['attribute']) && !empty($selected_attributes)){
				foreach($product_variant['attribute'] as $key => $attribute){
					if(!empty($attribute) && in_array($key,$selected_attributes)){
						$attributes[$key] = $attribute;
					}
				}
			}
			
			$varinatData = array();
			$varinatData['product_id']  = $product_id;
			$varinatData['attribute_value_ids']  = !empty($attributes) ? json_encode($attributes) : '';
			$varinatData['qty']  = (isset($product_variant['qty']) && !empty($product_variant['qty'])) ? $product_variant['qty'] : 0;
			$varinatData['price']  = (isset($product_variant['price']) && !empty($product_variant['price'])) ? $product_variant['price'] : 0;
			$varinatData['sku']  = (isset($product_variant['sku']) && !empty($product_variant['sku'])) ? $product_variant['sku'] : '';
			$varinatData['discount_title']  = (isset($product_variant['discount_title']) && !empty($product_variant['discount_title'])) ? $product_variant['discount_title'] : '';
			$varinatData['discount_percent']  = (isset($product_variant['discount_percent']) && !empty($product_variant['discount_percent'])) ? $product_variant['discount_percent'] : 0;
			
			if(!empty($variant_id)){
				$this->query_model->updateData('tbl_product_variants','id',$variant_id, $varinatData);
			}else{
				
				$this->query_model->insertData('tbl_product_variants',$varinatData);
			}
			
		}
	}
}


public function orders_list(){
	
	$data['title'] = 'Orders';
	$data['link_type'] = 'orders';
	$data['user_level']=$this->session->userdata['user_level'];
	
	$this->db->order_by('id','desc');
	$this->db->select(array('id','order_unique_id','name','email','phone','total_amount','status','trans_status','created'));
	$data['orders'] = $this->query_model->getBySpecific('tbl_product_orders','is_delete',0);
	
	$this->load->view("admin/products/orders/orders_list", $data);
	
}


public function view_order_detail(){
	//echo $this->uri->segment(3); die;
	
	if($this->uri->segment(3) != ""){
		
		$this->db->where('is_delete',0);
		$order = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$this->uri->segment(3));
		
		if(!empty($order)){
			$order = $order[0];
			
			$order_items = $this->query_model->getBySpecific('tbl_product_order_items','order_id',$order->id);
			
			$data['title'] = 'Order';
			$data['link_type'] = 'view-order';
			$data['order'] = $order;
			$data['order_items'] = $order_items;
			
			$this->load->view("admin/products/orders/view_order_detail", $data);
		}else{
			redirect('admin/orders');
		}
		
	}else{
		redirect('admin/orders');
	}
}


public function sendOrderStatusChangeMailAndSMS($order_id){
	
	if(!empty($order_id)){
		
		$this->db->where('is_delete',0);
		$this->db->select(array('id','order_unique_id','name','email','phone'));
		$order = $this->query_model->getBySpecific('tbl_product_orders','id',$order_id);
		
		if(!empty($order)){
			$order = $order[0];
			
			/**** SEND EMAIL *****/
			if(!empty($order->email)){
				
				$this->load->model("elastic_mail_model");
				
				/**** sending client email ****/
				$requestData = array(
									'order_id' => $order->id,
									'order_unique_id' => $order->order_unique_id,
									'template_type' => 'user_order_status_change'
								);
				
				
				$request_result = $this->elastic_mail_model->requestSparkPostApi('send_product_order_mail',$requestData);
				
				
			}
			
			/**** SEND SMS *****/
			if(!empty($order->phone)){
				$this->custom_functions_model->send_order_user_sms($order,'user','user_order_status_change');
			}
			
		}
	}
}



	
	public function multi_orders_delete(){
		parse_str($_POST['formData'], $searcharray);
		
		$order_ids = (isset($searcharray['order_ids']) && !empty($searcharray['order_ids'])) ? $searcharray['order_ids'] : '';
		$action = (isset($searcharray['action']) && !empty($searcharray['action'])) ? $searcharray['action'] : '';
		
		if($action == "delete_multi_orders" && !empty($order_ids)){
			foreach($order_ids as $order_id){
				
				$updateOrderData = array();
				$updateOrderData['is_delete'] = 1;
				$this->query_model->updateData('tbl_product_orders', 'order_unique_id', $order_id, $updateOrderData);
				
			}
			
			echo 1; die;
		}else{
			echo 0; die;
		}
		
		
	}
	
	
	public function delete_single_order(){
		
	}
	
	public function deleteAllOrders(){
		echo '<pre>POST'; print_R($_POST); die;
		if(isset($_POST['lead_ids']) && !empty($_POST['lead_ids'])){
			if(isset($_POST['table_name']) && !empty($_POST['table_name'])){
				foreach($_POST['lead_ids'] as $lead_id){
					$this->db->query("update ".$_POST['table_name']." set is_delete='1' where id=".$lead_id."");
				}
			}
		}
		$redirect_url = isset($_POST['redirect_url']) ? $_POST['redirect_url']  : 'admin/dashboard';
		redirect($redirect_url);
		
	}


	
}