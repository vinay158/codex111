<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');


class Custom_functions_model extends CI_Model{
	
	public function saveLeadTransferData($order_id = ""){
		
		if(!empty($order_id)){
			
			$this->db->where('id',1);
			$multi_location =  $this->query_model->getbyTable('tblconfigcalendar');
			
			$this->db->select('type_lead_transfer');
			$elastic_email_api = $this->query_model->getBySpecific('tbl_elastic_mail','id',1);
			
			if($multi_location[0]->field_value == 1){
				if(!empty($elastic_email_api) && $elastic_email_api[0]->type_lead_transfer == 1){
					
					$this->db->select('location_id');
					$order_location_detail = $this->query_model->getBySpecific('tblorders','id',$order_id);
					
					$selected_location_id = (isset($order_location_detail[0]->location_id) && !empty($order_location_detail[0]->location_id)) ? $order_location_detail[0]->location_id : '';
					
					if(!empty($selected_location_id) && !empty($order_location_detail)){
						
						$lead_transfer_url = $this->query_model->getBySpecific('tbl_lead_transfer_urls','location_id',$selected_location_id);
						
						if(!empty($lead_transfer_url) && !empty($lead_transfer_url[0]->location_site_url)){
							
							$this->sendLeadDataPostRequest($lead_transfer_url[0]->location_site_url, $order_id);
							
						}
					}
				}
			}
			
			
		}
		
		//die('passed record');
	}
	
	
	public function sendLeadDataPostRequest($location_site_url, $order_id){
		
		if(!empty($location_site_url) && !empty($order_id)){
			
			$order_detail = $this->query_model->getBySpecific('tblorders','id',$order_id);
			
			if(!empty($order_detail)){
				
				
				$program_name = "";
				if(isset($order_detail[0]->program_id) && !empty($order_detail[0]->program_id)){
					
					$this->db->select(array('id','program'));
					$program_detail = $this->query_model->getBySpecific('tblprogram','id',$order_detail[0]->program_id);
					
					if(!empty($program_detail) && !empty($program_detail[0]->program)){
						$program_name = trim($program_detail[0]->program);
					}
				}
				
				//unset order id for save new record
				unset($order_detail[0]->id);
				
				$order_detail[0]->location_id = NULL;
				$order_detail[0]->program_id = NULL;
				$order_detail[0]->program_name = $program_name;
				
				$jsonData = json_encode($order_detail[0]);
				
				$endpoint_url = rtrim($location_site_url, '/').'/webhook/save_transferd_lead';
				
				$curl = curl_init();
				
				curl_setopt_array($curl, array(
				  CURLOPT_URL => $endpoint_url,
				  CURLOPT_RETURNTRANSFER => true,
				  CURLOPT_ENCODING => '',
				  CURLOPT_MAXREDIRS => 10,
				  CURLOPT_TIMEOUT => 0,
				  CURLOPT_FOLLOWLOCATION => true,
				  CURLOPT_SSL_VERIFYHOST => FALSE,
				  CURLOPT_SSL_VERIFYPEER => FALSE,
				  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				  CURLOPT_CUSTOMREQUEST => 'POST',
				  CURLOPT_POSTFIELDS => $jsonData,
				  CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json'
				  ),
				));

				$response = curl_exec($curl);

				curl_close($curl);
				
				if(!empty($response)){
					//echo '<pre>response'; print_r(json_decode($response)); 
				}
				//die('sadfadsf');
			}
			
		}
	}
	
	
public function get_product_attribute_values($attribute_id = ""){
	$result = array();
	if(!empty($attribute_id)){
		
		$this->db->order_by('pos','ASC');
		$this->db->select(array('id','title'));
		$this->db->where('attribute_id',$attribute_id);
		$product_attributes_values = $this->query_model->getBySpecific('tbl_product_attribute_values','published',1); 
		
		
		if(!empty($product_attributes_values)){
			foreach($product_attributes_values as $product_attributes_value){
				$result[$product_attributes_value->id] = $product_attributes_value->title;
			}
		}
	}
	
	return $result;
}


public function get_product_main_image($product_id = ""){
	$image_url = "";
	if(!empty($product_id)){
		
		$this->db->select('image');
		$this->db->where('main_image',1);
		$product_image = $this->query_model->getBySpecific('tbl_product_images','product_id',$product_id);
		
		if(!empty($product_image)){
			$image_url = base_url().'upload/products/thumb/'.$product_image[0]->image;
		}
	}
	
	return $image_url;
}


public function get_total_products_by_cat_id($category_id = ""){
	$total_products = 0;
	
	if(!empty($category_id)){
		$this->db->where('category_id',$category_id);
		$this->db->where('published',1);
		$result = $this->db->get('tbl_products')->num_rows();
		
		$total_products = $result;
	}
	return $total_products;
}


public function getProductPriceHtml($product_id = ""){
	$result = array();
	$result['is_discount_appiled'] = 0;
	if(!empty($product_id)){
		
		$this->db->where('published',1);
		$this->db->select(array('id','is_varible_product','price','qty','tax','published','sku','discount_title','discount_percent'));
		
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		if(!empty($product)){
			
			$result['is_varible_product'] = $product[0]->is_varible_product;
			if($product[0]->is_varible_product == 0){
				
				$discount_setting = $this->custom_functions_model->getProductDiscountPercent();
				$discountedPriceResult = $this->custom_functions_model->getProductPriceDiscountAmount($discount_setting,$product[0],$product[0]->price);
				$sale_price = (isset($discountedPriceResult['sale_price']) && !empty($discountedPriceResult['sale_price'])) ? $discountedPriceResult['sale_price'] : $discountedPriceResult['original_price'];
				
				$result['price'] = $this->product_price_with_tax($sale_price,$product[0]->tax);
				$result['original_price'] = $this->product_price_with_tax($product[0]->price,$product[0]->tax);
				$result['is_discount_appiled'] = (isset($discountedPriceResult['is_discount_appiled']) && !empty($discountedPriceResult['is_discount_appiled'])) ? $discountedPriceResult['is_discount_appiled'] : 0;
			}elseif($product[0]->is_varible_product == 1){
				
				$this->db->where('price != ',0);
				$this->db->limit(1);
				//$this->db->select('price');
				$this->db->order_by('price','asc');
				$min_price = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
				
				if(!empty($min_price)){
					$discount_setting = $this->custom_functions_model->getProductDiscountPercent();
					$discountedPriceResult = $this->custom_functions_model->getProductPriceDiscountAmount($discount_setting,$product[0],$min_price[0]->price,$min_price[0]);
					
					$sale_price = (isset($discountedPriceResult['sale_price']) && !empty($discountedPriceResult['sale_price'])) ? $discountedPriceResult['sale_price'] : $discountedPriceResult['original_price'];
					
					$min_price_value = !empty($min_price) ? $this->product_price_with_tax($sale_price,$product[0]->tax) : '';
					
				}else{
					$min_price_value = !empty($min_price) ? $this->product_price_with_tax($min_price[0]->price,$product[0]->tax) : '';
				}
				
				$result['original_price'] =  !empty($min_price) ? $this->product_price_with_tax($min_price[0]->price,$product[0]->tax) : '';
				$result['is_discount_appiled'] = (isset($discountedPriceResult['is_discount_appiled']) && !empty($discountedPriceResult['is_discount_appiled'])) ? $discountedPriceResult['is_discount_appiled'] : 0;
				//$min_price_value = !empty($min_price) ? $this->product_price_with_tax($min_price[0]->price,$product[0]->tax) : '';
				
				$this->db->where('price != ',0);
				$this->db->limit(1);
				$this->db->select('price');
				$this->db->order_by('price','desc');
				$max_price = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
				
				$max_price_value = !empty($max_price) ? $this->product_price_with_tax($max_price[0]->price,$product[0]->tax) : '';
				
				
				
				if($min_price_value != $max_price_value){
					$result['min_price'] = $min_price_value;
					$result['max_price'] = $max_price_value;
				}else{
					$result['min_price'] = $min_price_value;
				}
			}
		}
		
		$price_html = "";
		if(isset($result['is_varible_product'])){
			if($result['is_varible_product'] == 1){
				/*if(isset($result['min_price']) && isset($result['max_price'])){
					$price_html = $this->query_model->getSiteCurrencyTypeForAdmin().$result['min_price'].' - '.$this->query_model->getSiteCurrencyTypeForAdmin().$result['max_price'];
				}else{
					$price_html = !empty($result['min_price']) ?  $this->query_model->getSiteCurrencyTypeForAdmin().$result['min_price'] : '';
				}*/
				
				if($result['is_discount_appiled'] == 1){
					$price_html = !empty($result['min_price']) ?  $this->query_model->getSiteCurrencyTypeForAdmin().$result['min_price'].'<span class="discount_price">'.$this->query_model->getSiteCurrencyTypeForAdmin().$result['original_price'].'</span>' : '';
				}else{
					$price_html = !empty($result['min_price']) ?  $this->query_model->getSiteCurrencyTypeForAdmin().$result['min_price'] : '';
				}
				
			}else{
				if($result['is_discount_appiled'] == 1){
					$price_html = !empty($result['price']) ? $this->query_model->getSiteCurrencyTypeForAdmin().$result['price'].'<span class="discount_price">'.$this->query_model->getSiteCurrencyTypeForAdmin().$result['original_price'].'</span>' : '';
				}else{
					$price_html = !empty($result['price']) ? $this->query_model->getSiteCurrencyTypeForAdmin().$result['price'] : '';
				}
			}
		}
		
		return $price_html;
	}
}



public function getProductDefaultPrice($product_id = ""){
	$result = array();
	
	if(!empty($product_id)){
		
		$this->db->where('published',1);
		$this->db->select(array('is_varible_product','price','tax'));
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		if(!empty($product)){
			
			$result['is_varible_product'] = $product[0]->is_varible_product;
			
			if($product[0]->is_varible_product == 0){
				$result['min_price'] = $this->product_price_with_tax($product[0]->price,$product[0]->tax);
			}elseif($product[0]->is_varible_product == 1){
				$this->db->where('price != ',0);
				$this->db->limit(1);
				$this->db->select(array('id','price'));
				$this->db->order_by('price','asc');
				$min_price = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
				
				$min_price_value = !empty($min_price) ? $this->product_price_with_tax($min_price[0]->price,$product[0]->tax) : '';
				
				$this->db->where('price != ',0);
				$this->db->limit(1);
				$this->db->select(array('id','price'));
				$this->db->order_by('price','desc');
				$max_price = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
				
				$max_price_value = !empty($max_price) ? $this->product_price_with_tax($max_price[0]->price,$product[0]->tax) : '';
				
				if($min_price_value != $max_price_value){
					$result['min_price'] = $min_price_value;
					$result['max_price'] = $max_price_value;
					$result['varinat_id'] = $min_price[0]->id;
				}else{
					$result['min_price'] = $min_price_value;
				}
			}
		}
		
		
		return $result;
	}
}

public function getProductAttributeNames($attributes = ""){
	
	$attributeNamesArr = array();
	if(!empty($attributes)){
		$attributes = json_decode($attributes, true);
		if(!empty($attributes)){
			foreach($attributes as $attribute_id){
				
				$this->db->select(array('id','title'));
				$this->db->where('published',1);
				$attribute_detail = $this->query_model->getBySpecific('tbl_product_attributes','id',$attribute_id);
				
				if(!empty($attribute_detail)){
					$attributeNamesArr[$attribute_detail[0]->id] = $attribute_detail[0]->title;
				}
				
			}
		}
	}
	
	return $attributeNamesArr;
}

public function get_varinat_name_to_ids($product_attributes = ""){
	$variantNameArr = array();
	if(!empty($product_attributes)){
		foreach($product_attributes as $attribute_id => $attribute_value_id){
			$this->db->select(array('title'));
			$this->db->where('published',1);
			$attribute_detail = $this->query_model->getBySpecific('tbl_product_attributes','id',$attribute_id);
			
			$this->db->select(array('title'));
			$this->db->where('published',1);
			$attribute_value_detail = $this->query_model->getBySpecific('tbl_product_attribute_values','id',$attribute_value_id);
			
			if(!empty($attribute_detail) && !empty($attribute_value_detail)){
				$variantNameArr[] = ucfirst($attribute_detail[0]->title).'-'.ucfirst($attribute_value_detail[0]->title);
			}
		}
	}
	
	$variant_name = !empty($variantNameArr) ? implode(', ',$variantNameArr) : '';
	
	return $variant_name;
}

public function getProductVariants($product_id = "",$variant_id = ""){
	
	if(!empty($variant_id)){
		$this->db->where('id',$variant_id);
	}
	$product_vaiants = $this->query_model->getBySpecific('tbl_product_variants','product_id',$product_id);
	
	return $product_vaiants;
}

public function product_price_with_tax($price,$tax){
	
	$this->db->select(array('is_tax_apply','tax_type'));
	$tax_method = $this->query_model->getBySpecific('tbl_product_shipping_taxes','id',1);
	
	$product_price = $price;
	if(!empty($tax_method) && !empty($tax)){
		if($tax_method[0]->is_tax_apply == 1 && $tax_method[0]->tax_type == "tax_on_per_product"){
			$product_tax = ($product_price * $tax) / 100;
			$product_price = $product_price + $product_tax;
		}
	}
	
	$product_price = $this->price_number_format($product_price);
	
	return $product_price;
}

public function price_number_format($price){
	
	//$price = is_float($price) ? number_format($price,2) : $price;
	$price = number_format($price,2);
	
	return $price;
}

public function get_product_name_by_id($product_id = ""){
	$product_name = "";
	if(!empty($product_id)){
		$this->db->select('title');
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		$product_name = !empty($product) ? ucfirst($product[0]->title) : '';
	}
	
	return $product_name;
}


public function get_product_slug_by_id($product_id = ""){
	$product_slug = "";
	
	if(!empty($product_id)){
		
		$this->db->select('slug');
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		$product_slug = !empty($product) ? base_url().'product/'.$product[0]->slug : '';
	}
	
	return $product_slug;
}
	
public function get_product_basic_fields($product_id = ""){
	$result = array();
	
	if(!empty($product_id)){
		
		$this->db->select(array('title','slug'));
		$product = $this->query_model->getBySpecific('tbl_products','id',$product_id);
		
		$result['title'] = !empty($product) ? ucfirst($product[0]->title) : '';
		$result['url'] = !empty($product) ?  base_url().'product/'.$product[0]->slug : '';
		$result['main_image'] = $this->get_product_main_image($product_id);
		
		
	}
	
	return $result;
}


public function explodeVarintNames($variant_name = ""){
	$variantNamesArr = array();
	if(!empty($variant_name)){
		$variant_name_datas = explode(',',$variant_name);
		
		if(!empty($variant_name_datas)){
			$i = 1;
			foreach($variant_name_datas as $variant_data){
				$variant_data = explode('-',$variant_data);
				
				$variantNamesArr[$i]['attribute_name'] = $variant_data[0];
				$variantNamesArr[$i]['attribute_value'] = $variant_data[1];
				
				$i++;
			}
		}
	}
	
	return $variantNamesArr;
}


public function getProductCouponCodeResult(){
	
	$result = array('status' => 0, 'discount' => '','coupon_id' =>'');
	$is_updated_cart = (isset($_POST['is_updated_cart']) && !empty($_POST['is_updated_cart'])) ? $_POST['is_updated_cart'] : 0;
	if(isset($_POST['coupon_code']) && !empty($_POST['coupon_code'])){
		
		$total_amount = (isset($_POST['total_amount']) && !empty($_POST['total_amount'])) ? $_POST['total_amount'] : 0;
		$subtotal_amount = (isset($_POST['subtotal_amount']) && !empty($_POST['subtotal_amount'])) ? $_POST['subtotal_amount'] : 0;
			
			$this->db->where('published',1);
			$coupon = $this->query_model->getbySpecific("tbl_product_coupons",'title',$_POST['coupon_code']);
			
			$currentDate = date('Y-m-d'); 
					
			if(!empty($coupon) && !empty($total_amount) && !empty($subtotal_amount)){
				
				$is_user_can_apply_coupon = 1;
				$minimum_cart_amount = 0;
				if(!empty($coupon[0]->minimum_cart_amount)){
					$minimum_cart_amount = $coupon[0]->minimum_cart_amount;
					if($coupon[0]->minimum_cart_amount <= $subtotal_amount){
						$is_user_can_apply_coupon = 1;
					}else{
						$is_user_can_apply_coupon = 0;
					}
				}
				
				
					
					if(!empty($coupon[0]->start_date) && $coupon[0]->start_date <= $currentDate && !empty($coupon[0]->end_date) && $coupon[0]->end_date >= $currentDate){
						
						
						$discountAmount = $coupon[0]->discount_amount;
						if($coupon[0]->discount_type == "percent"){
							
							$discountAmount = ($coupon[0]->discount_percent * $subtotal_amount) / 100;
							$discountAmount = number_format($discountAmount,2);
						}
						
						if($discountAmount <= $subtotal_amount){
							
							if($is_user_can_apply_coupon == 1){
								$result = array('status' => 1,'discount_type'=> $coupon[0]->discount_type,'discount_percent'=> $coupon[0]->discount_percent,  'discount' => $discountAmount,'coupon_id' =>$coupon[0]->id);
							}else{
								$result = array('status' => 4, 'discount' => '','coupon_id' =>$coupon[0]->id,'minimum_cart_amount'=>$minimum_cart_amount);
							}
						}else{
							
							$result = array('status' => 5, 'discount' => '','coupon_id' =>$coupon[0]->id,'minimum_cart_amount'=>$minimum_cart_amount);
						}
						
					}else{
						$result = array('status' => 2, 'discount' => '','coupon_id' =>$coupon[0]->id);
					}
				
			}
		
	}else{
		
		if($is_updated_cart == 1){
			$result = array('status' => 3, 'discount' => '','coupon_id' =>'');
		}
	}
	
	return $result;
}


public function get_state_name_by_id($state_id = ""){
	$state_name = "";
	if(!empty($state_id)){
		$this->db->select('name');
		$state = $this->query_model->getBySpecific('states_list','id',$state_id);
		
		$state_name = !empty($state) ? ucfirst($state[0]->name) : '';
	}
	
	return $state_name;
}

public function shopping_cart_is_active(){
	
	$this->db->select('is_shopping_cart');
	$shopping_cart = $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
	
	return !empty($shopping_cart) ? $shopping_cart[0]->is_shopping_cart : 0;
}

public function getUserFirstAndLastNameByUsername($username = ""){
	$username = "dojo dev new user";
	$result = array();
	$result['first_name'] = $username;
	$result['last_name'] = '';
	
	if(!empty($username)){
		$username = explode(' ',$username);
		
		$result['first_name'] = isset($username[0]) ? $username[0] : '';
		unset($username[0]);
		$result['last_name'] = trim(implode(' ',$username));
		
	}
	
	return $result;
}

public function checkAnyPaymentGatewayIsActive(){
	$result = 0;
	
	$paymentDetail = $this->query_model->getbySpecific('tbl_payments','id',1);
	
	if($paymentDetail[0]->authorize_net_payment == 1 || $paymentDetail[0]->braintree_payment == 1  || $paymentDetail[0]->stripe_payment == 1  || $paymentDetail[0]->stripe_ideal_payment == 1  || $paymentDetail[0]->paypal_payment == 1   || $paymentDetail[0]->gocardless_payment == 1 ) {
		
		$result = 1;
		
	}
	
	return $result;
}

public function getCountryCodeToCountryName($country_code = ""){
	$country_name = "";
	if(!empty($country_code)){
		$this->db->select('name');
		$country = $this->query_model->getBySpecific('countries_list','country_code',$country_code);
		
		$country_name = !empty($country) ? ucfirst($country[0]->name) : '';
	}
	
	return $country_name;
}

public function sendProductOrderSMS($order = "",$template_type=""){
	
	if(!empty($order->phone)){
		
		$this->send_order_user_sms($order,'user','user_order_confirmation');
	
	}
	
	$this->send_order_user_sms($order,'admin','admin_order_confirmation');
	
	
	
}

public function send_order_user_sms($order = "",$reciever_by = "user",$template_type){
	
	
	if(!empty($order)){
		
		$this->db->where('is_delete',0);
		$order = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order->order_unique_id);
		$order = $order[0];
		
		$this->db->where('published',1);
		$this->db->where('type','sms');
		$twilio_sms_template = $this->query_model->getBySpecific('tbl_product_order_templates','template_type',$template_type);
		
		
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1 && !empty($twilio_sms_template)){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				
				
				include_once './vendor/Twilio/autoload.php';
				include_once("./vendor/Twilio/Rest/Client.php");
				
				$sid    = $twilioChatApi[0]->sid; # test sid
				$token  = $twilioChatApi[0]->token;# test token
				
				$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
				
				$is_multi_location = $this->query_model->getBySpecific('tblconfigcalendar','id',1);
				
				$this->db->select('id');
				$mainLocationDetail = $this->query_model->getBySpecific('tblcontact','main_location',1);
				
				$selected_location_id = !empty($mainLocationDetail) ? $mainLocationDetail[0]->id : 0;
				$multi_twilio_result = $this->query_model->twilioSingleOrMultiLocation($selected_location_id);
				
				$phone_number = $order->phone;
				
				
				if($reciever_by == "admin"){
					
					$clientPhoneNumber = trim(str_replace(array("(",")"," ","-"),'',$multi_twilio_result['twilio_admin_phone_number']));
					
				}else{
					
					$clientPhoneNumber = trim(str_replace(array("(",")"," ","-"),'',$phone_number));
					
					$clientPhoneNumber = (substr($clientPhoneNumber, 0, 1) === '0') ? substr($clientPhoneNumber, 1) : $clientPhoneNumber;
					
					if($multi_twilio_result['is_multi_twilio'] == 1 && !empty($multi_twilio_result['location_id'])){
						$clientPhoneNumber = str_replace($multi_twilio_result['country_phone_code'],'',$clientPhoneNumber);
						$clientPhoneNumber = $multi_twilio_result['country_phone_code'].$clientPhoneNumber;
					}else{ 
						$clientPhoneNumber = str_replace($twilioChatApi[0]->country_phone_code,'',$clientPhoneNumber);
						$clientPhoneNumber = $twilioChatApi[0]->country_phone_code.$clientPhoneNumber;
					}
					
				}
				
				
				$extraContentArr = array();
				$msg_body = $this->custom_functions_model->replaceOrderInfoKeywords($twilio_sms_template[0]->description, $order,$extraContentArr);
				
				
				try{
					
					$result = $twilio->messages->create(
									// Where to send a text message (your cell phone?)
									$clientPhoneNumber,
									array(
										'from' => $twilioChatApi[0]->from_phone_number,
										'body' => $msg_body
									)
								);
								
					
					if(isset($result->sid) && !empty($result->sid)){
						
						$insertData = array();
						$insertData['order_id'] = $order->id;
						$insertData['sent_id'] = $result->sid;
						$insertData['transaction_id'] = '';
						$insertData['type'] = 'sms';
						$insertData['order_status'] = $order->status;
						$insertData['user_type'] = $reciever_by;
						$insertData['template_type'] = $template_type;
						$insertData['created'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData('tbl_product_order_emails', $insertData);
					}
					
				}catch (Exception $e) {
					//echo 'Caught exception: ',  $e->getMessage(), "\n"; die;
				}
				
				
		
			}
		}
			
	}
	
}


public function replaceOrderInfoKeywords($data, $order = ""){
	
	$content = $data;
	
	if(!empty($order)){
		
			$this->db->select(array('title','sitelogo'));
			$site_setting = $this->query_model->getbyTable('tblsite');
			$site_title = $site_setting[0]->title;
			$site_logo = '<img src="'.base_url().$site_setting[0]->sitelogo.'" style="width: 100px;">';
			
			$metaVaribles = $this->query_model->getByTable('tblmetavariable');
			$meta_varibles = $metaVaribles[0];
			
			$site_url = !empty($meta_varibles->url) ? rtrim($meta_varibles->url,'/') : '';
		
			$this->db->select(array('fb','email','instagram','youtube','yelp','google_reviews','from_email','replyto_email'));
			$site_setting = $this->query_model->getbyTable("tblsite");
			//echo '<pre>site_setting'; print_r($site_setting); die;
			$school_facebook_url = $site_setting[0]->fb;
			$school_email_address = $site_setting[0]->email;
			
			$is_multi_social_icon = $this->query_model->getBySpecific('tblconfigcalendar','id',9);
			$is_multi_location = $this->query_model->getBySpecific('tblconfigcalendar','id',1);
			
			$locationData = array();
			$locationData['SITE_TITLE'] = $site_title;
			$locationData['SCHOOL_OWNER_NAME'] = !empty($meta_varibles->meta_school_owner_name) ? $meta_varibles->meta_school_owner_name : ' ';
			$locationData['SCHOOL_URL'] = $site_url;
			$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($site_setting[0]->fb) ? $site_setting[0]->fb : ' ';
			$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($site_setting[0]->instagram) ? $site_setting[0]->instagram : ' ';
			$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($site_setting[0]->youtube) ? $site_setting[0]->youtube : ' ';
			$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($site_setting[0]->yelp) ? $site_setting[0]->yelp : ' ';
			$locationData['SCHOOL_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
			
			$this->db->select('id');
			$mainLocationDetail = $this->query_model->getBySpecific('tblcontact','main_location',1);
			
			$selected_location_id = !empty($mainLocationDetail) ? $mainLocationDetail[0]->id : 0;
			
			$is_multi_record_exit = 0;
			
			if($is_multi_location[0]->field_value == 1){
				
				$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','instagram','youtube','yelp','google_reviews','main_instructor','nylas_calendar_school_owner_name'));
				$location_detail = $this->query_model->getBySpecific('tblcontact','id',$selected_location_id);
				
				if(!empty($location_detail)){
					
					$is_multi_record_exit = 1;
					
					$locationData['SCHOOL_LOCATION_NAME'] = !empty($location_detail[0]->name) ? $location_detail[0]->name : ' ';
					$locationData['SCHOOL_LOCATION_PHONE_NUMBER'] = !empty($location_detail[0]->phone) ? $location_detail[0]->phone : ' ';
					$locationData['SCHOOL_LOCATION_EMAIL'] = !empty($location_detail[0]->email) ? $location_detail[0]->email : ' ';
					$locationData['SCHOOL_LOCATION_ADDRESS'] = !empty($location_detail[0]->address) ? $location_detail[0]->address :' ';
					$locationData['SCHOOL_LOCATION_SUITE'] = !empty($location_detail[0]->suite) ? $location_detail[0]->suite : ' ';
					$locationData['SCHOOL_LOCATION_CITY'] = !empty($location_detail[0]->city) ? $location_detail[0]->city : ' ';
					$locationData['SCHOOL_LOCATION_STATE'] = !empty($location_detail[0]->state) ? $location_detail[0]->state : ' ';
					$locationData['SCHOOL_LOCATION_ZIP_CODE'] = !empty($location_detail[0]->zip) ? $location_detail[0]->zip : ' ';
					$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'] = !empty($location_detail[0]->main_instructor) ? $location_detail[0]->main_instructor : $meta_varibles->main_instructor;
					$locationData['SCHOOL_OWNER_NAME'] = !empty($location_detail[0]->nylas_calendar_school_owner_name) ? $location_detail[0]->nylas_calendar_school_owner_name : $meta_varibles->meta_school_owner_name;
					
					if($is_multi_social_icon[0]->field_value == 1){
						
						//$locationData['SCHOOL_LOCATION_GOOGLE_REVIEWS_URL'] = $location_detail[0]->google_reviews;
						$locationData['SCHOOL_LOCATION_FACEBOOK_URL'] = !empty($location_detail[0]->fb) ? $location_detail[0]->fb : ' ';
						$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'] = !empty($location_detail[0]->instagram) ? $location_detail[0]->instagram : ' ';
						$locationData['SCHOOL_LOCATION_YOUTUBE_URL'] = !empty($location_detail[0]->youtube) ? $location_detail[0]->youtube : ' ';
						$locationData['SCHOOL_LOCATION_YELP_URL'] = !empty($location_detail[0]->yelp) ? $location_detail[0]->yelp : ' ';
						
					}
				}
			}
			
			if($is_multi_record_exit == 0){
				
				$locationData['SCHOOL_LOCATION_NAME'] = !empty($meta_varibles->meta_school_name) ? $meta_varibles->meta_school_name : ' ';
				$locationData['SCHOOL_LOCATION_PHONE_NUMBER'] = !empty($meta_varibles->phone) ? $meta_varibles->phone : ' ';
				$locationData['SCHOOL_LOCATION_EMAIL'] = $school_email_address;
				$locationData['SCHOOL_LOCATION_ADDRESS'] = ' ';
				$locationData['SCHOOL_LOCATION_SUITE'] = !empty($meta_varibles->suite) ? $meta_varibles->suite : ' ';
				$locationData['SCHOOL_LOCATION_CITY'] = !empty($meta_varibles->meta_city) ? $meta_varibles->meta_city : ' ';
				$locationData['SCHOOL_LOCATION_STATE'] = !empty($meta_varibles->meta_state) ? $meta_varibles->meta_state : ' ';
				$locationData['SCHOOL_LOCATION_ZIP_CODE'] = !empty($meta_varibles->zip) ? $meta_varibles->zip : ' ';
				$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'] = !empty($meta_varibles->main_instructor) ? $meta_varibles->main_instructor : ' ';
			}
			
			
		
			$order_date = date('m-d-Y H:i A', strtotime($order->created));
			
			$total_amount = $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount);
			
			$order_info_html = $this->getOrderInfoHtmlByOrderID($order);
			$country_name = $this->getCountryCodeToCountryName($order->country);
			$order_pdf_link = $this->custom_functions_model->getOrderInvoicePdfUrl($order->invoice_pdf_name);
			
			$user_first_name = explode(' ',$order->name);
			$user_first_name = (isset($user_first_name[0]) && !empty($user_first_name[0])) ? ucfirst($user_first_name[0]) : '';
			
			
			$product_name_text = "";
			$this->db->select(array('product_name'));
			$order_items = $this->query_model->getBySpecific('tbl_product_order_items','order_id',$order->id);
			if(!empty($order_items)){
				$total_item = count($order_items);
				$product_name_text .= $order_items[0]->product_name;
				$other_text = ($total_item > 2) ? 'products' : 'product';
				$product_name_text .= ($total_item > 1) ? ' (+ '.($total_item - 1).' '.$other_text.')' : '';
			}
			
			
			$content = str_replace(
							array('{FIRSTNAME}', '{FULL_NAME}', '{EMAIL}', '{PHONE}', '{ADDRESS}', '{CITY}', '{STATE}', '{ZIP_CODE}','{COUNTRY}','{ORDER_NUMBER}', '{ORDER_DATE}', '{ORDER_TOTAL}', '{ORDER_STATUS}', '{ORDER_PAYMENT_STATUS}', '{ORDER_INFO}', '{ORDER_PDF_LINK}','{SITE_TITLE}','{SCHOOL_OWNER_NAME}','{SCHOOL_MASTER_INSTRUCTOR}','{SCHOOL_URL}','{SCHOOL_LOCATION_NAME}','{SCHOOL_LOCATION_PHONE_NUMBER}','{SCHOOL_LOCATION_EMAIL}','{SCHOOL_LOCATION_ADDRESS}','{SCHOOL_LOCATION_SUITE}','{SCHOOL_LOCATION_CITY}','{SCHOOL_LOCATION_STATE}','{SCHOOL_LOCATION_ZIP_CODE}','{SCHOOL_LOCATION_FACEBOOK_URL}','{SCHOOL_LOCATION_INSTAGRAM_URL}','{SCHOOL_LOCATION_YOUTUBE_URL}','{SCHOOL_LOCATION_YELP_URL}','{SCHOOL_LOCATION_MASTER_INSTRUCTOR}','{MAIN_INSTRUCTOR}','#SITE_LOGO','#URL_SCHOOL','#FIRSTNAME', '#FULL_NAME', '#EMAIL', '#PHONE', '#ADDRESS', '#CITY', '#STATE', '#ZIP_CODE','#COUNTRY','#ORDER_NUMBER', '#ORDER_DATE', '#ORDER_TOTAL', '#ORDER_STATUS', '#ORDER_PAYMENT_STATUS', '#ORDER_INFO', '#ORDER_PDF_LINK','#SITE_TITLE','#SCHOOL_OWNER_NAME','#SCHOOL_MASTER_INSTRUCTOR','#SCHOOL_URL','#SCHOOL_LOCATION_NAME','#SCHOOL_LOCATION_PHONE_NUMBER','#SCHOOL_LOCATION_EMAIL','#SCHOOL_LOCATION_ADDRESS','#SCHOOL_LOCATION_SUITE','#SCHOOL_LOCATION_CITY','#SCHOOL_LOCATION_STATE','#SCHOOL_LOCATION_ZIP_CODE','#SCHOOL_LOCATION_FACEBOOK_URL','#SCHOOL_LOCATION_INSTAGRAM_URL','#SCHOOL_LOCATION_YOUTUBE_URL','#SCHOOL_LOCATION_YELP_URL','#SCHOOL_LOCATION_MASTER_INSTRUCTOR','#MAIN_INSTRUCTOR','#ORDER_PRODUCT_NAMES'),
							array($user_first_name,$order->name,$order->email,$order->phone,$order->address,$order->city,$order->state,$order->zip,$country_name,$order->order_unique_id,$order_date,$total_amount,ucfirst($order->status),ucfirst($order->trans_status),$order_info_html,$order_pdf_link,$locationData['SITE_TITLE'],$locationData['SCHOOL_OWNER_NAME'],$locationData['SCHOOL_MASTER_INSTRUCTOR'],$locationData['SCHOOL_URL'],$locationData['SCHOOL_LOCATION_NAME'],$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],$locationData['SCHOOL_LOCATION_EMAIL'],$locationData['SCHOOL_LOCATION_ADDRESS'],$locationData['SCHOOL_LOCATION_SUITE'],$locationData['SCHOOL_LOCATION_CITY'],$locationData['SCHOOL_LOCATION_STATE'],$locationData['SCHOOL_LOCATION_ZIP_CODE'],$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],$locationData['SCHOOL_LOCATION_YELP_URL'],$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],$site_logo,$site_url,$user_first_name,$order->name,$order->email,$order->phone,$order->address,$order->city,$order->state,$order->zip,$country_name,$order->order_unique_id,$order_date,$total_amount,ucfirst($order->status),ucfirst($order->trans_status),$order_info_html,$order_pdf_link,$locationData['SITE_TITLE'],$locationData['SCHOOL_OWNER_NAME'],$locationData['SCHOOL_MASTER_INSTRUCTOR'],$locationData['SCHOOL_URL'],$locationData['SCHOOL_LOCATION_NAME'],$locationData['SCHOOL_LOCATION_PHONE_NUMBER'],$locationData['SCHOOL_LOCATION_EMAIL'],$locationData['SCHOOL_LOCATION_ADDRESS'],$locationData['SCHOOL_LOCATION_SUITE'],$locationData['SCHOOL_LOCATION_CITY'],$locationData['SCHOOL_LOCATION_STATE'],$locationData['SCHOOL_LOCATION_ZIP_CODE'],$locationData['SCHOOL_LOCATION_FACEBOOK_URL'],$locationData['SCHOOL_LOCATION_INSTAGRAM_URL'],$locationData['SCHOOL_LOCATION_YOUTUBE_URL'],$locationData['SCHOOL_LOCATION_YELP_URL'],$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],$locationData['SCHOOL_LOCATION_MASTER_INSTRUCTOR'],$product_name_text), 
							$content
							);
		
		
		
		return $content;
		
	}
}

public function getOrderInfoHtmlByOrderID($order){
	
	$order_info_html = "";
			
		$order_items = $this->query_model->getBySpecific('tbl_product_order_items','order_id',$order->id);
		if(!empty($order_items)){
			
			$order_info_html .= '<table style="width: 100%;border-spacing: 0;">
				<thead style="background: #F9FAFC !important;">
					<tr style="text-transform: uppercase;">
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0;width: 120px;text-align: center;"></td>
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0;">Product</td>
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0;">Attributes</td>
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0; width: 80px;">Qty</td>
						<td style="padding: 15px 0; border-block:1px solid #D7DAE0; text-align: end; width: 120px;">Unit Price</td>
						<td style="padding: 15px 15px; border-block:1px solid #D7DAE0; text-align: end; width: 120px;">Amount</td>
					</tr>
				</thead>
				<tbody>';
				
			foreach($order_items as $product_key => $item){ 
			
				$productInfo = $this->custom_functions_model->get_product_basic_fields($item->product_id);
				
				$variantNameInfo = (isset($item->variant_name)) ? $this->custom_functions_model->explodeVarintNames($item->variant_name) : '';
				
				$order_info_html .= '<tr>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important;">
						<p style="font-weight: 700; color: #1A1C21;text-align: center;"><a href="'.$productInfo['url'].'" target="_blank" style="color:#1A1C21;text-decoration: none;"><img src="'.$productInfo['main_image'].'" alt="'.$productInfo['title'].'" style="width:80px"></a></p>
						</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important;">
						<p style="font-weight: 700; color: #1A1C21;"><a href="'.$productInfo['url'].'" target="_blank" style="color:#1A1C21;text-decoration: none;">'.$item->product_name.'</a></p>';
						
				if(!empty($item->sku)){
					$order_info_html .= '<p><span class="name">SKU : </span><span class="value">'.$item->sku.'</span></p>';
					
				}	

					$order_info_html .= '</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important;">';
					
					if(!empty($variantNameInfo)){ 
							//$order_info_html .= '<ul class="attribute_information" style="list-style:none; padding-left:10px">';
						 foreach($variantNameInfo as $key => $variant_info){
							$order_info_html .= '<p><b>'.$variant_info['attribute_name'].': </b>'.$variant_info['attribute_value'].'</p>';
						 }
						//$order_info_html .= '</ul>';
					 } 					
					
					$order_info_html .= '</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important;">
						<p style="font-weight: 700; color: #1A1C21;">'.$item->qty.'</p>
						</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important; text-align: end;">
						<p style="font-weight: 700; color: #1A1C21;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_price).'</p>
						</td>
						<td style="padding-block: 12px;border-bottom: 1px solid #D7DAE0 !important; text-align: end;">
						<p style="font-weight: 700; color: #1A1C21;padding-right: 15px;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_total_amount).'</p>
						</td>
					</tr>';
				}	
				
				$order_info_html .= '</tbody>
				<tfoot>
					<tr>
						<td style="padding: 12px 0;">&nbsp;</td>
						<td colspan="2" style="padding: 12px 0;">&nbsp;</td>
						<td colspan="3" style="">
						<table style="width: 100%;border-spacing: 0;">
							<tbody>';
							
				
				//$subtotal_amount = (!empty($order->tax_amount) && $order->tax_amount > 0) ? $order->product_amount+$order->tax_amount :  $order->product_amount;
				
				$order_info_html .= '<tr>
									<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Subtotal</th>
									<td style="padding: 12px 0;text-align: end; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->product_amount).'</td>
								</tr>';
								
				if(!empty($order->tax_amount) && $order->tax_amount > 0){ 
						$order_info_html .= '<tr>
							<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Tax ('.$this->custom_functions_model->get_order_tax_percent_value($order->tax_percent).'%)</th>
							<td style="padding: 12px 0;text-align: end; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->tax_amount).'</td>
						</tr>';
				}
					
						
						if(!empty($order->coupon_amount) && $order->coupon_amount > 0){
								$order_info_html .= '<tr>
									<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Coupon Discount</th>
									<td style="padding: 12px 0;text-align: end; color:#50C878;border-bottom: 1px solid #D7DAE0 !important;">-'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->coupon_amount).'</td>
								</tr>';
						}
						
						///if(!empty($order->shipping_amount) && $order->shipping_amount > 0){
							
						$shipping_amount = ($order->shipping_amount > 0) ? $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->shipping_amount) : 'Free';
						
							$order_info_html .= '<tr>
									<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Shipping</th>
									<td style="padding: 12px 0;text-align: end; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">'.$shipping_amount.'</td>
								</tr>';
						//}		
						
						if(!empty($order->credit_card_fees_amount)){
							$order_info_html .= '<tr>
									<th style="padding: 12px 0;text-align: start; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">Credit Card Fees</th>
									<td style="padding: 12px 0;text-align: end; color: #1A1C21;border-bottom: 1px solid #D7DAE0 !important;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->credit_card_fees_amount).'</td>
								</tr>';
						}
							
						$order_info_html .= '</tbody>
							<tfoot>
								<tr>
									<th style="padding: 12px 0 30px 0;text-align: start; color: #1A1C21;font-size: 20px;">Total</th>
									<th style="padding: 12px 0 30px 0;text-align: end; color: #1A1C21;font-size: 20px;"><b>'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount).'</b></th>
								</tr>
							</tfoot>
						</table>
						</td>
					</tr>
				</tfoot>
			</table>'; 
			
			
		}
		
	return $order_info_html;
}


public function getOrderInvoiceHtml($order_unique_id = ""){
	
	$order_html = "";
	
	$this->db->where('is_delete',0);
	//$this->db->select(array('id','order_unique_id','name','email','phone'));
	$order = $this->query_model->getBySpecific('tbl_product_orders','order_unique_id',$order_unique_id);
	
	if(!empty($order)){
		$order = $order[0];
		
		$order_item_table_html = $this->getOrderItemHtmlForPdf($order);
		
		$order_html_data ='<table width="100%">
		<tbody>
			<tr>
				<td width="40%">
					<p>#SITE_LOGO<p>
					
				</td>
				<td width="20%"></td>
				<td align="right" width="40%">
					<h3 style="font-weight:bold;">INVOICE</h4>
					<h4 style="">{SITE_TITLE}</h4>

					<p >{SCHOOL_LOCATION_EMAIL}</p>

					<p>{SCHOOL_LOCATION_PHONE_NUMBER}</p>
				</td>
			</tr>
		</tbody>
	</table>
	<br/>
	<br/>
	
	
	<table align="left">
	<tr >
	<td>
	<table align="left">
		<tbody>
			<tr>
				<td width="40%">
					<p style="font-weight:bold; font-size:16px">Billng To / Ship To</p>
					<p style="font-size:12px;text-transform:capitalize">{FULL_NAME}</p>
					<p style="font-size:11px">{ADDRESS},</p>
					<p style="font-size:11px">{CITY}, {STATE}, {ZIP_CODE}</p>
					<p style="font-size:11px">{COUNTRY}</p>
					<p style="font-size:11px">Tel No: {PHONE}</p>
					<p style="font-size:11px">Email: {EMAIL}</p>
				</td>
				
			</tr>
		</tbody>
	</table>
	</td>
	<td>
	<table align="right" style="font-size:12px">
		<tbody>
			<tr>
				<td align="left"  width="40%" style="font-weight:bold;padding-bottom:5px">Order No.</td>
				<td align="right"  width="60%" style="padding-bottom:5px">{ORDER_NUMBER}</td>
			</tr>
			<tr>
				<td align="left"  width="40%" style="font-weight:bold;padding-bottom:5px">Order date</td>
				<td align="right"  width="60%" style="padding-bottom:5px">{ORDER_DATE}</td>
			</tr>
		</tbody>
	</table>
	</td>
	</tr>
	</table>
	<br/><br/>
	';
	
	$order_html_data .= $order_item_table_html;
		
		$extraContentArr = array();
		$order_html = $this->custom_functions_model->replaceOrderInfoKeywords($order_html_data, $order,$extraContentArr);
		
		return $order_html;

		}
	}


public function getOrderItemHtmlForPdf($order){
	
	$order_info_html = "";
			
		$order_items = $this->query_model->getBySpecific('tbl_product_order_items','order_id',$order->id);
		if(!empty($order_items)){
			
			$order_info_html .= '<table width="100%" >
									<tbody><tr style="border:1px solid #eee;">
										<th width="100px" style="padding: 10px; background-color: #F9FAFC1F;"></th>
										<th width="200px"  style="padding: 10px; background-color: #F9FAFC1F;">Product</th>
										<th  width="200px" style="padding: 10px; background-color: #F9FAFC1F;">Attributes</th>
										<th align="center" width="100px" style="padding: 10px; background-color: #F9FAFC1F;">QTY</th>
										<th align="right" width="100px" style="padding: 10px; background-color: #F9FAFC1F;">Unit Price</th>
										<th align="right" width="100px" style="padding: 10px; background-color: #F9FAFC1F;">Total</th>
									</tr>';
				
			foreach($order_items as $product_key => $item){ 
			
				$productInfo = $this->custom_functions_model->get_product_basic_fields($item->product_id);
				
				$variantNameInfo = (isset($item->variant_name)) ? $this->custom_functions_model->explodeVarintNames($item->variant_name) : '';
				
				$order_info_html .= '<tr style="border:1px solid #eee">
								  <td style="padding: 5px 10px;"><a href="'.$productInfo['url'].'" target="_blank" style="color:#1A1C21;text-decoration: none;"><img src="'.$productInfo['main_image'].'" alt="'.$productInfo['title'].'" style="width:80px"></a></td>
								  <td style="padding: 5px 10px;"><a href="'.$productInfo['url'].'" target="_blank" style="color:#1A1C21;text-decoration: none;">'.$item->product_name.'</a>';
								  
				if(!empty($item->sku)){
					$order_info_html .= '<p style="list-style: none;"><span class="name">SKU : </span><span class="value">'.$item->sku.'</span></p>';
				}	
							
				$order_info_html .= '</td><td  style="padding: 5px 10px;">';
							
													
							if(!empty($variantNameInfo)){ 	  
								 
								$order_info_html .= '<ul style="list-style: none;">';
								
								foreach($variantNameInfo as $key => $variant_info){
									$order_info_html .= '<li style="list-style: none;"><span class="name">'.$variant_info['attribute_name'].' : </span><span class="value">'.$variant_info['attribute_value'].'</span></li>';
								}
								
								$order_info_html .= '</ul>';
							}
							
							$order_info_html .= '</td>
								  <td align="center" style="padding: 5px 10px;">'.$item->qty.'</td>
								  <td align="right" style="padding: 5px 10px;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_price).'</td>
								  <td align="right" style="padding: 5px 10px;">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($item->product_total_amount).'</td>
								</tr>';
					}				
					
					$order_info_html .= '<tr style="border:1px solid #eee">
											<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px; ">Subtotal:</td>
											<td align="right" style="padding: 10px;font-weight: bold; ">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->product_amount).'</td>
										</tr>';
										
					if(!empty($order->tax_amount) && $order->tax_amount > 0){ 
								$order_info_html .= '<tr style="border:1px solid #eee">
									<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px;">Tax ('.$this->custom_functions_model->get_order_tax_percent_value($order->tax_percent).'%):</td>
									<td  align="right" style="padding: 10px;font-weight: bold; ">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->tax_amount).'</td>
								</tr>';
					}

					//$subtotal_amount = (!empty($order->tax_amount) && $order->tax_amount > 0) ? $order->product_amount+$order->tax_amount :  $order->product_amount;
					
					
					if(!empty($order->coupon_amount) && $order->coupon_amount > 0){
								$order_info_html .= '<tr style="border:1px solid #eee">
									<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px; ">Coupon Discount:</td>
									<td  align="right" style="padding: 10px;font-weight: bold;color:#50C878; ">-'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->coupon_amount).'</td>
								</tr>';
					}
					
					//if(!empty($order->shipping_amount) && $order->shipping_amount > 0){
						
						$shipping_amount = ($order->shipping_amount > 0) ? $this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->shipping_amount) : 'Free';
						
								$order_info_html .= '<tr style="border:1px solid #eee">
									<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px; ">Shipping:</td>
									<td  align="right" style="padding: 10px;font-weight: bold; ">'.$shipping_amount.'</td>
								</tr>';
					//}
					
					if(!empty($order->credit_card_fees_amount)){
							$order_info_html .= '<tr style="border:1px solid #eee">
									<td align="right" colspan="5" style="font-weight: bold;padding: 10px 10px; ">Credit Card Fees:</td>
									<td  align="right" style="padding: 10px;font-weight: bold; ">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->credit_card_fees_amount).'</td>
								</tr>';
						} 
										
					$order_info_html .= '<tr style="border:1px solid #eee">
									<td align="right" colspan="5" style="font-weight: bold;padding:10px; font-size:16px ">Total:</td>
									<td align="right" style="padding:10px;font-weight: bold; font-size:16px">'.$this->query_model->getSiteCurrencyTypeForAdmin().$this->custom_functions_model->price_number_format($order->total_amount).'</td>
								</tr>
							</tbody></table>';
				
				
				
		}
		
	return $order_info_html;
}



public function getOrderInvoicePdfUrl($invoice_pdf_name = ""){
	$pdf_url = "";
	if(!empty($invoice_pdf_name)){
		$pdf_url = '<a href="'.base_url().'upload/invoices/'.$invoice_pdf_name.'.pdf'.'">Click here.</a>';
	}
	
	return $pdf_url;
}


public function get_order_tax_percent_value($tax_percent = ""){
	$tax_percent_value = $tax_percent;
	if(!empty($tax_percent)){
		if ($tax_percent == intval($tax_percent)) {
			$tax_percent_value =  intval($tax_percent); // Output: 10
		} else {
			$tax_percent_value =  number_format($tax_percent, 2); // Output: 10.00
		}
	}
	
	return $tax_percent_value; 
}



public function popup_builder_is_active(){
	
	$this->db->select('type');
	$popup_builder = $this->query_model->getbySpecific('tbl_popup_builder_api', 'id', 1);
	
	return !empty($popup_builder) ? $popup_builder[0]->type : 0;
}



public function is_cart_applied_on_student_section(){
	
	$this->db->select('cart_on_student_section');
	$shopping_cart = $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
	
	return !empty($shopping_cart) ? $shopping_cart[0]->cart_on_student_section : 0;
}


public function get_credit_card_fees_amount($total_amount = ""){
	$total_card_fees_amount = 0;
	if(!empty($total_amount)){
		$shipping_detail =  $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
		
		if(!empty($shipping_detail[0]->card_fees)){
			if($shipping_detail[0]->card_fees_type == "percent"){
				$total_card_fees_amount = ($total_amount * $shipping_detail[0]->card_fees) / 100;
			}else{
				$total_card_fees_amount = $shipping_detail[0]->card_fees;
			}
			
		
		}
		
	}
	return number_format($total_card_fees_amount, 2);
}



public function lower_case_text($text = ""){
	$result = $text;
	if(!empty($text)){
		//$result = strtolower($text);
	}
	
	return $result;
}


public function get_program_age($program_id = ""){
	
	$this->db->select(array('forms_programs_dropdown_ages'));
	$site_setting = $this->query_model->getbyTable('tblsite');
	$forms_programs_dropdown_ages = $site_setting[0]->forms_programs_dropdown_ages;
	
	$program_name = "";
	if(!empty($program_id)){
		
		$this->db->select(array('id','program','ages'));
		$program_detail = $this->query_model->getBySpecific('tblprogram','id',$program_id);
		
		if(!empty($program_detail)){
			$program_name = $program_detail[0]->program;
			
			if($forms_programs_dropdown_ages == 1){
				$program_name .= !empty($program_detail[0]->ages) ? ' (Ages: '.$program_detail[0]->ages.')' : '';
			}
		}
	}
	return $program_name;
}

public function updateProgramNameInOrder($order_id = ""){
	$this->db->select(array('forms_programs_dropdown_ages'));
	$site_setting = $this->query_model->getbyTable('tblsite');
	$forms_programs_dropdown_ages = $site_setting[0]->forms_programs_dropdown_ages;
	
	if(!empty($order_id)){
		
		$this->db->select(array('id','program_id'));
		$order_detail = $this->query_model->getBySpecific('tblorders','id',$order_id);
		
		if(!empty($order_detail)){
			if(!empty($order_detail[0]->program_id)){
				
				$this->db->select(array('id','program','ages'));
				$program_detail = $this->query_model->getBySpecific('tblprogram','id',$order_detail[0]->program_id);
				
				if(!empty($program_detail)){
					$updateData = array();
					$updateData['program_name'] = $program_detail[0]->program;
					$updateData['program_age'] = "";
					if($forms_programs_dropdown_ages == 1){
						$updateData['program_age'] =  $program_detail[0]->ages;
					}
					
					$this->query_model->update('tblorders', $order_id, $updateData);
				}
				
			}
		}
	}
}




public function send_twilio_contact_sms($requestData){
		
		$contact_ids = (isset($requestData['contact_ids']) && !empty($requestData['contact_ids'])) ? $requestData['contact_ids'] : '';
		$request_type = (isset($requestData['request_type']) && !empty($requestData['request_type'])) ? $requestData['request_type'] : '';
		$message_text = (isset($requestData['message']) && !empty($requestData['message'])) ? $requestData['message'] : '';
		$group_id = (isset($requestData['group_id']) && !empty($requestData['group_id'])) ? $requestData['group_id'] : '';
		$campaign_id = (isset($requestData['campaign_id']) && !empty($requestData['campaign_id'])) ? $requestData['campaign_id'] : '';
		$sender_by = (isset($requestData['sender_by']) && !empty($requestData['sender_by'])) ? $requestData['sender_by'] : 'admin';
		
		if(!empty($contact_ids) && !empty($message_text)){
			
			$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
		
				if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
					
					if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
						date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
									
						include_once './vendor/Twilio/autoload.php';
						include_once("./vendor/Twilio/Rest/Client.php");
						
						$sid    = $twilioChatApi[0]->sid; # test sid
						$token  = $twilioChatApi[0]->token;# test token
						$twilio_number  = $twilioChatApi[0]->from_phone_number;
						
						$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
						
						
						$contact_ids = json_decode($contact_ids, true);
						
						foreach($contact_ids as $contact_id){
							
							$this->db->select(array('first_name','last_name','email','phone'));
							$this->db->where('published',1);
							$contact_detail = $this->query_model->getBySpecific('bulk_sms_contacts','id',$contact_id);
							//echo '<pre>contact_detail'; print_r($contact_detail); die;
							if(!empty($contact_detail)){
								
								$formData = array();
								$formData['name'] = $contact_detail[0]->first_name;
								$formData['last_name'] = $contact_detail[0]->last_name;
								$formData['email'] = $contact_detail[0]->email;
								$formData['phone'] = $contact_detail[0]->phone;
								$formData['location'] = '';
								$formData['program'] = '';
								$formData['location'] = '';
								$formData['message'] = '';
								
								$message_text_content = $this->query_model->replaceAutoResponderVaribles($message_text, $formData, '');
								$clientPhoneNumber = $this->twilio_user_phone_number($contact_detail[0]->phone,$twilioChatApi[0]->country_phone_code);
								
								try{
									
									
									
									$sms_response =	$twilio->messages->create(
															$clientPhoneNumber,//reciver phone number
														array(
															'from' => $twilio_number,
															'body' => $message_text_content
														)
									);
									
									$message_sid = $sms_response->sid;
									
									
									$requestData = array(
												'contact_id' => $contact_id,
												'group_id' => $group_id,
												'campaign_id' => $campaign_id,
												'sender_by' => $sender_by,
												'msg_sid' => $message_sid,
												'message' => $message_text_content,
												'contact_phone_number' => $clientPhoneNumber,
												'contact_type' => $request_type,
												'scheduler_id' => 0,
												'msg_status' => 'success',
												'response_text' => ''
												);
							
									$this->insert_contact_sent_message_data($requestData);
									//echo '<pre>sms_response'; print_r($sms_response); die;
								}catch (Exception $e) {
									
									$error_msg = "Error: " . $e->getMessage();
									if (strpos($e->getMessage(), 'Invalid \'To\' Phone Number') !== false) {
										$error_msg =  "Invalid phone number";
									}
									
									$requestData = array(
												'contact_id' => $contact_id,
												'group_id' => $group_id,
												'campaign_id' => $campaign_id,
												'sender_by' => $sender_by,
												'msg_sid' => '',
												'message' => $message_text_content,
												'contact_phone_number' => $clientPhoneNumber,
												'contact_type' => $request_type,
												'scheduler_id' => 0,
												'msg_status' => 'failed',
												'response_text' => $error_msg
												);
							
									$this->insert_contact_sent_message_data($requestData);
									//echo 'Caught exception: ',  $e->getMessage(), "\n";
								}
								
							}
						}
					}
				}
			}
						
	}

/*************************************************************************************/
/****************************** Twilio SMS Campaign **********************************/
/*************************************************************************************/


public function sendCampaignMessages($campaign_id){
	
	$campaign_schedular = $this->get_campaign_schedular($campaign_id);
	
	if(!empty($campaign_schedular)){
		
		$contacts = $this->get_campaign_contact_lists($campaign_id);
		
		$this->send_campaign_twilio_bulk_sms($campaign_id,$contacts,$campaign_schedular);
	}
	
}

public function get_campaign_schedular($campaign_id){
	
	$schedular_record = array();
	
	if(!empty($campaign_id)){
		
		//$this->db->where('type !=','immediate');
		$this->db->where('is_scheduler_runned',0);
		$schedulars = $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','campaign_id',$campaign_id);
		
		if(!empty($schedulars)){
			
			date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
			
			$currentTime = date('Y-m-d H:i:s');
			//$currentTime = "2025-01-02 20:10:00";
			$before30min = date('Y-m-d H:i:s',strtotime($currentTime . '-30 minutes'));
			$after30min = date('Y-m-d H:i:s',strtotime($currentTime . '+30 minutes'));
			//echo $currentTime.'===>'.$before30min.'===>'.$after30min;  die;
			
			$filteredArray = array_filter($schedulars, function($scheduler) use ($currentTime, $before30min, $after30min) {
						// Condition 1: If the type is 'immediate'
						if ($scheduler->type == 'immediate') {
							return true;
						}

						// Condition 2: If the type is not 'immediate', check for scheduler time within +/- 30 minutes of current time
						$schedulerTime = date('Y-m-d H:i:s',strtotime($scheduler->scheduler_datetime));
						return $schedulerTime >= $before30min && $schedulerTime <= $after30min;
					});
			
			$filteredArray = array_values($filteredArray);
			$schedular_record = end($filteredArray);
			
		}
	}
	
	return $schedular_record;
}

public function send_campaign_twilio_bulk_sms($campaign_id,$contacts,$campaign_schedular){
	
	if(!empty($campaign_id) && !empty($contacts) && !empty($campaign_schedular)){
		
			
		$twilioChatApi = $this->query_model->getbySpecific('tbl_twilio_chat_api','id',1);
	
		if(!empty($twilioChatApi) && $twilioChatApi[0]->type == 1){
			
			if(!empty($twilioChatApi[0]->sid) && !empty($twilioChatApi[0]->token) ){
				date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
							
				include_once './vendor/Twilio/autoload.php';
				include_once("./vendor/Twilio/Rest/Client.php");
				
				$sid    = $twilioChatApi[0]->sid; # test sid
				$token  = $twilioChatApi[0]->token;# test token
				$twilio_number  = $twilioChatApi[0]->from_phone_number;
				
				$twilio = new Twilio\Rest\Client($sid, $token,$twilioChatApi[0]->api_server_url);
				
				
				$message_text = $campaign_schedular->message;
				$scheduler_id = $campaign_schedular->id;
				
				$last_scheduler_id = $this->custom_functions_model->get_campaign_last_scheduler($campaign_id);
				
				
				foreach($contacts as $contact){
					
					$this->db->select(array('first_name','last_name','email','phone'));
					$this->db->where('published',1);
					$contact_detail = $this->query_model->getBySpecific('bulk_sms_contacts','id',$contact['contact_id']);
					
					if(!empty($contact_detail)){
						
						$this->db->limit(1);
						$this->db->where('contact_type','campaign');
						$this->db->where('campaign_id',$campaign_id);
						$this->db->where('is_user_replied',1);
						$user_replied_exists = $this->query_model->getBySpecific('bulk_sms_sent_messages','contact_id',$contact['contact_id']);
					
						
						if(empty($user_replied_exists)){
							$formData = array();
							$formData['name'] = $contact_detail[0]->first_name;
							$formData['last_name'] = $contact_detail[0]->last_name;
							$formData['email'] = $contact_detail[0]->email;
							$formData['phone'] = $contact_detail[0]->phone;
							$formData['location'] = '';
							$formData['program'] = '';
							$formData['location'] = '';
							$formData['message'] = '';
							
							$message_text_content = $this->query_model->replaceAutoResponderVaribles($message_text, $formData, '');
							
							//echo '<pre>message_text'; print_r($message_text); die;
							$group_id =  (isset($contact['group_id']) && !empty($contact['group_id'])) ? $contact['group_id'] : 0;
							$request_type = 'campaign';
							$sender_by = 'admin';
							$clientPhoneNumber = $this->twilio_user_phone_number($contact_detail[0]->phone,$twilioChatApi[0]->country_phone_code);
							
							
							try{
								
								
								$sms_response =	$twilio->messages->create(
														$clientPhoneNumber,//reciver phone number
													array(
														'from' => $twilio_number,
														'body' => $message_text_content
													)
								);
								
								$message_sid = $sms_response->sid;
								//$message_sid = '43252435';
								
								$requestData = array(
													'contact_id' => $contact['contact_id'],
													'group_id' => $group_id,
													'campaign_id' => $campaign_id,
													'sender_by' => $sender_by,
													'msg_sid' => $message_sid,
													'message' => $message_text_content,
													'contact_phone_number' => $clientPhoneNumber,
													'contact_type' => $request_type,
													'scheduler_id' => $scheduler_id,
													'msg_status' => 'success',
													'response_text' => ''
													);
								
								$this->insert_contact_sent_message_data($requestData);
								
							}catch (Exception $e) {
								
								$error_msg = "Error: " . $e->getMessage();
								if (strpos($e->getMessage(), 'Invalid \'To\' Phone Number') !== false) {
									$error_msg =  "Invalid phone number";
								}
								
								$requestData = array(
													'contact_id' => $contact['contact_id'],
													'group_id' => $group_id,
													'campaign_id' => $campaign_id,
													'sender_by' => $sender_by,
													'msg_sid' => '',
													'message' => $message_text_content,
													'contact_phone_number' => $clientPhoneNumber,
													'contact_type' => $request_type,
													'scheduler_id' => $scheduler_id,
													'msg_status' => 'failed',
													'response_text' => $error_msg,
													);
													
								$this->insert_contact_sent_message_data($requestData);
								
								//echo 'Caught exception: ',  $e->getMessage(), "\n"; die;
							}
							
						}
					}
				}
				
				$updateSchedularData = array();
				$updateSchedularData['is_scheduler_runned'] = 1;
				$updateSchedularData['scheduler_runned_time'] = date('Y-m-d H:i:s');
				$this->query_model->update('bulk_sms_campaign_schedulers', $scheduler_id, $updateSchedularData);
				
				
				if($last_scheduler_id == $scheduler_id){
					
					$updateCampaignData = array();
					$updateCampaignData['campaign_status'] = 'all_sent';
					$this->query_model->update('bulk_sms_campaigns', $campaign_id, $updateCampaignData);
					
				}
			}
		}
		
	}
}

public function insert_contact_sent_message_data($requestData = array()){
	
	$contact_id = (isset($requestData['contact_id']) && !empty($requestData['contact_id'])) ? $requestData['contact_id'] : '';
	$group_id = (isset($requestData['group_id']) && !empty($requestData['group_id'])) ? $requestData['group_id'] : '';
	$campaign_id = (isset($requestData['campaign_id']) && !empty($requestData['campaign_id'])) ? $requestData['campaign_id'] : '';
	$scheduler_id = (isset($requestData['scheduler_id']) && !empty($requestData['scheduler_id'])) ? $requestData['scheduler_id'] : '';
	$sender_by = (isset($requestData['sender_by']) && !empty($requestData['sender_by'])) ? $requestData['sender_by'] : '';
	$message_sid = (isset($requestData['msg_sid']) && !empty($requestData['msg_sid'])) ? $requestData['msg_sid'] : '';
	$message_text = (isset($requestData['message']) && !empty($requestData['message'])) ? $requestData['message'] : '';
	$request_type = (isset($requestData['contact_type']) && !empty($requestData['contact_type'])) ? $requestData['contact_type'] : '';
	$msg_status = (isset($requestData['msg_status']) && !empty($requestData['msg_status'])) ? $requestData['msg_status'] : '';
	$response_text = (isset($requestData['response_text']) && !empty($requestData['response_text'])) ? $requestData['response_text'] : '';
	$contact_phone_number = (isset($requestData['contact_phone_number']) && !empty($requestData['contact_phone_number'])) ? $requestData['contact_phone_number'] : '';
	$is_user_replied = (isset($requestData['is_user_replied']) && !empty($requestData['is_user_replied'])) ? $requestData['is_user_replied'] : 0;
	
	$insertData = array();
	$insertData['contact_id'] = $contact_id;
	$insertData['msg_sid'] = $message_sid;
	$insertData['message'] = $message_text;
	$insertData['contact_type'] = $request_type;
	$insertData['group_id'] = $group_id;
	$insertData['campaign_id'] = $campaign_id;
	$insertData['scheduler_id'] = $scheduler_id;
	$insertData['sender_by'] = $sender_by;
	$insertData['msg_status'] = $msg_status;
	$insertData['contact_phone_number'] = $contact_phone_number;
	$insertData['response_text'] = $response_text;
	$insertData['is_user_replied'] = $is_user_replied;
	$insertData['created_at'] =  date('Y-m-d H:i:s');
	$insertData['updated_at'] =  date('Y-m-d H:i:s');
	//echo '<pre>insertData'; print_r($insertData); die;
	$this->query_model->insertData('bulk_sms_sent_messages', $insertData);
}

public function get_campaign_contact_lists($campaign_id){
	
	$contacts = array();
	
	if(!empty($campaign_id)){
		
		$campaign_detail = $this->query_model->getBySpecific('bulk_sms_campaigns','id',$campaign_id);
		if($campaign_detail[0]->is_start_campaign == 1){
			
			
			$this->db->select(array('id','type','contact_id','group_id'));
			$campaign_contacts = $this->query_model->getBySpecific('bulk_sms_campaign_contacts','campaign_id',$campaign_id);
			if(!empty($campaign_contacts)){
				foreach($campaign_contacts as $campaign_contact){
					
					if($campaign_contact->type == "contact"){
						$contact_key = $campaign_contact->contact_id;
						$contacts[$contact_key]['contact_id'] = $campaign_contact->contact_id;
						//$contacts[$contact_key]['type'] = $campaign_contact->type;
					}elseif($campaign_contact->type == "group"){
						$contact_key = $campaign_contact->type.'-'.$campaign_contact->group_id;
						
						$this->db->select('contact_id');
						$group_contacts = $this->query_model->getBySpecific('bulk_sms_group_contacts','group_id',$campaign_contact->group_id);
						if(!empty($group_contacts)){
							foreach($group_contacts as $group_contact){
								$contact_key = $group_contact->contact_id;
								$contacts[$contact_key]['contact_id'] = $group_contact->contact_id;
								//$contacts[$contact_key]['type'] = $campaign_contact->type;
								$contacts[$contact_key]['group_id'] = $campaign_contact->group_id;
								
							}
						}
					}
					
					
				}
			}
			
			
		}
	}
	
	return $contacts;
}

public function twilio_user_phone_number($clientPhoneNumber,$country_phone_code){
	
	$clientPhoneNumber = trim(str_replace(array("(",")"," ","-"),'',$clientPhoneNumber));
	$clientPhoneNumber = (substr($clientPhoneNumber, 0, 1) === '0') ? substr($clientPhoneNumber, 1) : $clientPhoneNumber;
	
	$clientPhoneNumber = str_replace($country_phone_code,'',$clientPhoneNumber);
	$clientPhoneNumber = $country_phone_code.$clientPhoneNumber;
	
	return $clientPhoneNumber;
}

public function getCampaignInfoByID($campaign_id){
	$this->db->select(array('title','last_scheduler_id'));
	$campaign_detail = $this->query_model->getBySpecific('bulk_sms_campaigns','id',$campaign_id);
	
	//$campaign_title = !empty($campaign_detail) ? $campaign_detail[0]->title : '';
	
	return $campaign_detail;
}

public function get_campaign_last_scheduler($campaign_id){
	$scheduler_id = 0;
	
	//$this->db->where_in('id',array(9));
	$this->db->select(array('id','type','scheduler_datetime'));
	$schedulars = $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','campaign_id',$campaign_id);
	//echo '<pre>schedulars'; print_r($schedulars);
	if(!empty($schedulars)){
		
		$lastSchedule = null;
		$lastImmediate = null;

		// Loop through the array to find the latest 'schedule'
		foreach ($schedulars as $schedular) {
			if ($schedular->type === 'schedule') {
				if ($lastSchedule === null || strtotime($schedular->scheduler_datetime) > strtotime($lastSchedule->scheduler_datetime)) {
					$lastSchedule = $schedular;
				}
			} elseif ($schedular->type === 'immediate') {
				if ($lastImmediate === null) {
					$lastImmediate = $schedular;
				}
			}
		}

		// If no schedule found, fall back to immediate
		$lastSchedular = $lastSchedule ?: $lastImmediate;
		
		$scheduler_id = isset($lastSchedular->id) ? $lastSchedular->id : 0;
	}
	
	return $scheduler_id;
	
}

public function get_campaign_first_scheduler($campaign_id){
    $scheduler_id = 0;

    $this->db->select(array('id','type','scheduler_datetime'));
    $schedulars = $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','campaign_id',$campaign_id);

    if(!empty($schedulars)){

        $firstImmediate = null;
        $firstSchedule  = null;

        foreach ($schedulars as $schedular) {

            if ($schedular->type === 'immediate') {
                // earliest immediate
                if ($firstImmediate === null || strtotime($schedular->scheduler_datetime) < strtotime($firstImmediate->scheduler_datetime)) {
                    $firstImmediate = $schedular;
                }

            } elseif ($schedular->type === 'schedule') {
                // earliest schedule
                if ($firstSchedule === null || strtotime($schedular->scheduler_datetime) < strtotime($firstSchedule->scheduler_datetime)) {
                    $firstSchedule = $schedular;
                }
            }
        }

        // PRIORITY: 1) immediate  2) schedule
        if ($firstImmediate !== null) {
            $firstSchedular = $firstImmediate;
        } else {
            $firstSchedular = $firstSchedule;
        }

        $scheduler_id = isset($firstSchedular->id) ? $firstSchedular->id : 0;
    }

    
    return $scheduler_id;
}


public function getfirstAndLastScheduler($campaign_id){
	$result = array();
	$result['res'] = 0;
	if(!empty($campaign_id)){
		$campaign = $this->query_model->getBySpecific('bulk_sms_campaigns','id',$campaign_id);
		if(!empty($campaign)){
			$campaign = $campaign[0];
			
			$first_scheduler_id = $campaign->first_scheduler_id;
			$last_scheduler_id = $campaign->last_scheduler_id;
			
			$this->db->select(array('id','scheduler_runned_time'));
			$this->db->where('is_scheduler_runned',1);
			$first_schedular_record =  $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','id',$first_scheduler_id);
			if(!empty($first_schedular_record)){
				//echo '<pre>first_schedular_record'; print_r($first_schedular_record); die;
				$result['first_schedular_date'] = $first_schedular_record[0]->scheduler_runned_time;
			}
			
			$this->db->select(array('id','scheduler_runned_time'));
			$this->db->where('is_scheduler_runned',1);
			$last_schedular_record =  $this->query_model->getBySpecific('bulk_sms_campaign_schedulers','id',$last_scheduler_id);
			if(!empty($last_schedular_record)){
				$result['last_schedular_date'] = $last_schedular_record[0]->scheduler_runned_time;
			}
		}
		
	}
	
	return $result; die;
}


public function get_hours_time_list(){
	$array = range(0, 23);

	// Adding leading zeros to each number
	$arrayWithLeadingZeros = array_map(function($num) {
		return str_pad($num, 2, '0', STR_PAD_LEFT);
	}, $array);
	
	return $arrayWithLeadingZeros;
}

public function get_minutes_time_list(){
	$array = range(0, 59);

	// Adding leading zeros to each number
	$arrayWithLeadingZeros = array_map(function($num) {
		return str_pad($num, 2, '0', STR_PAD_LEFT);
	}, $array);
	
	return $arrayWithLeadingZeros;
}



public function get_campaign_schedular_for_report($campaign_id){
    $schedular_record = array();
    
    if (!empty($campaign_id)) {
        
        
        $schedulars = $this->query_model->getBySpecific('bulk_sms_campaign_schedulers', 'campaign_id', $campaign_id);
       
        if (!empty($schedulars)) {
            
            date_default_timezone_set($this->query_model->getCurrentDateTimeZone());
            
			// Step 1: Separate immediate records
			$immediateSchedulers = array_filter($schedulars, function($scheduler) {
				return $scheduler->type == 'immediate';
			});

			// Step 2: Separate schedule records (excluding immediate ones)
			$scheduleSchedulers = array_filter($schedulars, function($scheduler) {
				return $scheduler->type == 'schedule';
			});

			// Step 3: Sort the schedule records by scheduler_datetime in ascending order
			usort($scheduleSchedulers, function($a, $b) {
				return strtotime($a->scheduler_datetime) - strtotime($b->scheduler_datetime);
			});

			// Step 4: Merge immediate schedulers first, followed by sorted schedule schedulers
			$result = array_merge($immediateSchedulers, $scheduleSchedulers);
        }
    }
    
    return $result;
}




/********************** chatbot *************************/

	public function update_chatbot_single_content($record_type,$record_id,$action,$page_type = ""){
		//echo $record_type.'====>'.$record_id.'====>'.$action.'====>'.$page_type; die;
		$this->db->where('id',1);
		$multiLocation = $this->query_model->getbyTable("tblconfigcalendar");
		$is_multi_location = $multiLocation[0]->field_value;
		
		$extraContent = array('single_record_type'=>$record_type,'single_record_id'=>$record_id,'single_action'=>$action,'single_page_type'=>$page_type);
		
		
		if($record_type == "location"){
			
			$this->get_location_data_embedding($is_multi_location,$extraContent);
			
		}elseif($record_type == "program_cat"){
			
			$this->get_program_cat_data_embedding($extraContent);
			
		}elseif($record_type == "program"){
			
			$this->get_programs_data_embedding($extraContent);
			
		}elseif($record_type == "trial_offer_cat"){
			
			$this->get_trial_offer_data_embedding($extraContent);
			
		}elseif($record_type == "custom_contents"){
			
			if(!empty($page_type)){
				
				if($page_type == "homepage"){
					
					$this->get_homepage_data_embedding($extraContent);
					
				}elseif($page_type == "website_info"){
					
					$this->get_website_info_data_embedding($is_multi_location,$extraContent);
					
				}elseif($page_type == "about_us"){
					
					$this->get_aboutpage_data_embedding($is_multi_location,$extraContent);
				}
			}
			
		}
		
		
		
	}
	
	public function update_chatbot_content_status($table_name,$record_id,$published_status = 0){
		//echo $table_name.'===>'.$record_id.'====>'.$published_status; die;
		$record_types = $this->get_chatbot_record_types();
		
		if(isset($record_types[$table_name]) && !empty($record_types[$table_name])){
			$record_type = $record_types[$table_name];
			
			$page_type = explode('~',$record_type);
			$page_type = (isset($page_type[1]) && !empty($page_type[1])) ? $page_type[1] : '';
			
			
			$this->db->select('id');
			$this->db->where('record_id',$record_id);
			$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type',$record_type);
			
			if(!empty($page_type)){
				
				$this->update_chatbot_single_content('custom_contents',$record_id,'update',$page_type);
			}else{
				if(!empty($record_exist)){
				
					$updateData = array();
					$updateData['published'] = $published_status;
					$updateData['updated'] = date('Y-m-d H:i:s');
					$this->query_model->updateData('chatbot_content','id',$record_exist[0]->id, $updateData);
				}else{
					
					$this->update_chatbot_single_content($record_type,$record_id,'add');
				}
			}
			
		}
	}
	
	public function delete_chatbot_single_content($table_name,$record_id,$action = ""){
	
		if($action == "delete"){
			
			$record_types = $this->get_chatbot_record_types();
		
			if(isset($record_types[$table_name]) && !empty($record_types[$table_name])){
				
				$record_type = $record_types[$table_name];
				
				$page_type = explode('~',$record_type);
				$record_type = (isset($page_type[0]) && !empty($page_type[0])) ? $page_type[0] : '';
				$page_type = (isset($page_type[1]) && !empty($page_type[1])) ? $page_type[1] : '';
			
				
				if(!empty($page_type)){
					$this->update_chatbot_single_content('custom_contents',$record_id,'update',$page_type);
				}else{
					$this->db->where('record_type',$record_type);
					$this->db->where('record_id',$record_id);
					$this->db->delete("chatbot_content");
				}
				
			}
		}
	}
	
	public function get_chatbot_record_types(){
		
		$record_types = array('tblcontact'=>'location','tblcategory'=>'program_cat','tblprogram'=>'program','tbl_onlinespecial_categories'=>'trial_offer_cat','tblfeaturedprogram'=>'custom_contents~homepage','tblstaff'=>'custom_contents~about_us');
		
		return $record_types;
	}
	
	function chatbot_normalize_string($str) {
		// Trim whitespace from beginning and end
		$str = trim($str);
		// Convert all line endings to \n
		$str = preg_replace('/\r\n|\r/', "\n", $str);
		// Collapse multiple spaces
		$str = preg_replace('/[ \t]+/', ' ', $str);
		// Optionally, lowercase it
		// $str = strtolower($str);
		return $str;
	}

	

	public function get_location_data_embedding($is_multi_location,$extraContent = array()){
		
		$single_record_type = (isset($extraContent['single_record_type']) && !empty($extraContent['single_record_type'])) ? $extraContent['single_record_type'] : '';
		$single_record_id = (isset($extraContent['single_record_id']) && !empty($extraContent['single_record_id'])) ? $extraContent['single_record_id'] : '';
		$single_action = (isset($extraContent['single_action']) && !empty($extraContent['single_action'])) ? $extraContent['single_action'] : '';
		
		
		
		$locationArr = array();
		if($is_multi_location == 1){
			$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','twitter','instagram','gplus','youtube','vimeo','yelp','linkedIn'));
			$this->db->where("published", 1);
			if(!empty($single_record_id)){
				$this->db->where("id", $single_record_id);
			}
			$this->db->where("location_type", 'regular_link');
			$locations = $this->query_model->getbyTable("tblcontact");
			
		}else{
			$this->db->select(array('id','name','address','suite','city','state','zip','phone','email','fb','twitter','instagram','gplus','youtube','vimeo','yelp','linkedIn'));
			
			$this->db->where("published", 1);
			$this->db->where("main_location", 1);
			$locations = $this->query_model->getbyTable("tblcontact");
		}
		
		
		
		if(!empty($locations)){
			
			$this->db->where('id',9);
			$social_detail =$this->query_model->getbyTable("tblconfigcalendar");
			$is_multi_social_icon = $social_detail[0]->field_value;
			
			$this->db->select(array('fb','twitter','gplus','youtube','instagram','yelp','linkedIn','vimeo'));
			$site_setting = $this->query_model->getByTable('tblsite');
			$site_setting = $site_setting[0];
			
			
			foreach($locations as $location){
				
				if(!empty($single_record_id)){
					$this->db->select(array('id','content'));
				}else{
					$this->db->select(array('id'));
				}
				$this->db->where('record_id',$location->id);
				$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','location');
				
				$old_content = "";
				if(!empty($single_record_id)){
					$old_content = !empty($record_exist) ? $record_exist[0]->content : '';
					$record_exist = array();
				}
				
				if(empty($record_exist)){
					
					$contact_html = "";
					$contactTimesArr = array();
					
					$contactTimes = $this->query_model->getbySpecific('tblcontact_time', 'location_id', $location->id);
					
					if(!empty($contactTimes)){
						foreach($contactTimes as $contact_time){
							//echo '<pre>contact_time'; print_r($contact_time); die;
							$time_html = '';
							$time_html .= $contact_time->week_day.' ';
							if($contact_time->closed != 1 && $contact_time->custom_text_checkbox != 1){ 
								$start_time = $contact_time->start_hour.':'.$contact_time->start_min.' '.$contact_time->start_am_pm;
								
								$end_time = $contact_time->end_hour.':'.$contact_time->end_min.' '.$contact_time->end_am_pm;
								
								$time_html .=  $start_time.' - '.$end_time;
							} else{
								if($contact_time->custom_text_checkbox == 1){
									if(!empty($contact_time->custom_text)){ $time_html .= $contact_time->custom_text; } else{ $time_html .= $this->query_model->getStaticTextTranslation('closed'); }
								}else{
									$time_html .= $this->query_model->getStaticTextTranslation('closed');
								}
								
							}
							
							$contactTimesArr[$contact_time->week_day] = $time_html;
						}
					}
					
					

					$contact_time_data = !empty($contactTimesArr) ?  implode("\n",$contactTimesArr) : '';
					
					$contact_html .= "Location Name: {$location->name}\n";
					$contact_html .= "Address: {$location->address}, {$location->suite}, {$location->city}, {$location->state}, {$location->zip}\n";
					$contact_html .= "Phone: {$location->phone}\n";
					$contact_html .= "Email: {$location->email}\n";
					
					/*if (!$first) {
						$contact_html .= $socialString . "\n";
					}*/
					$contact_html .= "Contact Hours:\n";
					$contact_html .= $contact_time_data;
					
					$is_update_record = 1;
					if(!empty($single_record_id) && $single_action == "update"){
						
						$clean_old = $this->chatbot_normalize_string($old_content);
						$clean_new = $this->chatbot_normalize_string($contact_html);

						if ($clean_old === $clean_new) {
							$is_update_record = 0;
							//echo "✅ Content is the same.";
						} else {
							
							$this->db->where("record_id", $location->id);
							$this->db->where("record_type", 'location');
							$this->db->delete("chatbot_content");
							//echo "❌ Content is different.";
						}
					}
					
					if($is_update_record == 1){
						$insertData  = array();
						$insertData['request_type'] = 'automatically';
						$insertData['record_type'] = 'location';
						$insertData['record_id'] = $location->id;
						$insertData['title'] = $location->name;
						$insertData['extra_prompt'] = $contact_html;
						$insertData['content'] = $contact_html;
						$insertData['created'] = date('Y-m-d H:i:s');
						$insertData['updated'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData('chatbot_content', $insertData);
						
						$last_insert_id = $this->db->insert_id();
						$this->chabot_content_embedding($last_insert_id);
						
						if(empty($single_record_id)){
							echo "Location {$location->name} ✅\n";
						}
					}
				}
			
			}
		}
		
		
	}


public function get_program_cat_data_embedding($extraContent = array()){
		
		$single_record_type = (isset($extraContent['single_record_type']) && !empty($extraContent['single_record_type'])) ? $extraContent['single_record_type'] : '';
		$single_record_id = (isset($extraContent['single_record_id']) && !empty($extraContent['single_record_id'])) ? $extraContent['single_record_id'] : '';
		$single_action = (isset($extraContent['single_action']) && !empty($extraContent['single_action'])) ? $extraContent['single_action'] : '';
		
		
		$program_slug = $this->query_model->getbySpecific('tblmeta', 'id', 30);
		$program_slug = $program_slug[0]->slug;
	
		$this->db->order_by('pos','ASC');
		if(!empty($single_record_id)){
			$this->db->where("cat_id", $single_record_id);
		}else{
			$this->db->where('published',1);
		}
		$this->db->select(array('cat_id','cat_name','ages','cat_slug','published'));
		$program_categories = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
		
		if(!empty($program_categories)){
			foreach($program_categories as $category){
				$prorgam_cat_html = "";
				
				if(!empty($single_record_id)){
					$this->db->select(array('id','content'));
				}else{
					$this->db->select(array('id'));
				}
				$this->db->where('record_id',$category->cat_id);
				$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','program_cat');
				$record_exist_data = $record_exist;
				
				$old_content = "";
				if(!empty($single_record_id)){
					
					$old_content = !empty($record_exist) ? $record_exist[0]->content : '';
					$record_exist = array();
				}
				
				if(empty($record_exist)){
					
					$category_url = base_url().$program_slug.'/'.$category->cat_slug;
					
					$prorgam_cat_html = "Program Category: {$category->cat_name}\n";
					//$prorgam_cat_html .= "Ages: {$category->ages}\n";
					$prorgam_cat_html .= "Url: {$category_url}\n";
					$prorgam_cat_html .= "Programs:\n";


					$this->db->select(array('program','ages','program_cat_summary','landing_checkbox','landing_program','landing_page_url','program_slug'));
					$this->db->where('published',1);
					$programs = $this->query_model->getBySpecific('tblprogram','category',$category->cat_id);
					
					if(!empty($programs)){
						foreach ($programs as $program) {
							
							$prorgam_cat_html .= "- Program: {$program->program}\n";
							if (!empty($program->ages)) {
								$prorgam_cat_html .= "  Ages: {$program->ages}\n";
							}
							if (!empty(trim($program->program_cat_summary))) {
								$prorgam_cat_html .= "  Summary: " . $this->get_plain_text($program->program_cat_summary) . "\n";
							}
							
							$program_url = '';
							if($program->landing_checkbox == 1){
								if(!empty($program->landing_program)){
									$program_url = $program->landing_program;
								}elseif(!empty($program->landing_page_url)){
									$program_url = $program->landing_page_url;
								}
							}else{
								$program_url = base_url().$program_slug.'/'.$category->cat_slug.'/'.$program->program_slug;
							}
							
							$prorgam_cat_html .= "  Url: {$program_url}\n\n";
						}
					}
					
					$is_update_record = 1;
					if(!empty($single_record_id) && $single_action == "update"){
						
						$clean_old = $this->chatbot_normalize_string($old_content);
						$clean_new = $this->chatbot_normalize_string($prorgam_cat_html);

						if ($clean_old === $clean_new) {
							$is_update_record = 0;
							//echo "✅ Content is the same.";
						} else {
							if($category->published == 1){
								
								$this->db->where("record_id", $single_record_id);
								$this->db->where("record_type", $single_record_type);
								$this->db->delete("chatbot_content");
								//echo "❌ Content is different.";
								
							}else{
								$is_update_record = 0;
							}
							
						}
					}
					
					if($is_update_record == 1){
						$insertData  = array();
						$insertData['request_type'] = 'automatically';
						$insertData['record_type'] = 'program_cat';
						$insertData['record_id'] = $category->cat_id;
						$insertData['title'] = $category->cat_name;
						$insertData['extra_prompt'] = $prorgam_cat_html;
						$insertData['content'] = $prorgam_cat_html;
						$insertData['created'] = date('Y-m-d H:i:s');
						$insertData['updated'] = date('Y-m-d H:i:s');
						
						$this->query_model->insertData('chatbot_content', $insertData);
						
						$last_insert_id = $this->db->insert_id();
						$this->chabot_content_embedding($last_insert_id);
						
						if(empty($single_record_id)){
						 echo "Program Category {$category->cat_name} ✅\n";
						}
					}else{
						if(!empty($single_record_id) && $single_action == "update"){
							$chatbot_record_id = !empty($record_exist_data) ? $record_exist_data[0]->id : '';
							
							if($category->published == 0 && !empty($chatbot_record_id)){
								
								$updateData = array();
								$updateData['published'] = $category->published;
								$this->query_model->updateData('chatbot_content','id',$chatbot_record_id, $updateData);
							}
						}
					}
					
				}	
			}
		}
}


public function get_trial_offer_data_embedding($extraContent = array()){
	
	
	$single_record_type = (isset($extraContent['single_record_type']) && !empty($extraContent['single_record_type'])) ? $extraContent['single_record_type'] : '';
	$single_record_id = (isset($extraContent['single_record_id']) && !empty($extraContent['single_record_id'])) ? $extraContent['single_record_id'] : '';
	$single_action = (isset($extraContent['single_action']) && !empty($extraContent['single_action'])) ? $extraContent['single_action'] : '';
	
	
	$isUniqueTrial = $this->query_model->isTrialOfferUnique();
	$site_currency_type = $this->query_model->getSiteCurrencyType();
	
	$trial_offer_slug = $this->query_model->getbySpecific('tblmeta', 'id', 40);
	$trial_offer_slug = $trial_offer_slug[0]->slug;
	
	$this->db->order_by('pos', 'asc');
	$this->db->select(array('id','name','heading','slug','published'));
	if($isUniqueTrial == "unique_"){
		$this->db->where("type", 'unique_trial_box');
	}
	if(!empty($single_record_id)){
		$this->db->where("id", $single_record_id);
	}else{
		$this->db->where('published',1);
	}
	$trial_categories = $this->query_model->getbyTable('tbl_'.$isUniqueTrial.'onlinespecial_categories');
	
	
	if(!empty($trial_categories)){
		foreach($trial_categories as $trial_cat){
			
			if(!empty($single_record_id)){
				$this->db->select(array('id','content'));
			}else{
				$this->db->select(array('id'));
			}
			$this->db->where('record_id',$trial_cat->id);
			$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','trial_offer_cat');
			$record_exist_data = $record_exist;
			
			$old_content = "";
			if(!empty($single_record_id)){
				
				$old_content = !empty($record_exist) ? $record_exist[0]->content : '';
				$record_exist = array();
			}
			
			if(empty($record_exist)){
				
				$trial_offer_html = "";
				$trial_cat_url = base_url().$trial_offer_slug.'/'.$trial_cat->slug;
				
				$trial_offer_html .= "Trial Offer Category Name: {$trial_cat->name}\n";
				$trial_offer_html .= "Trial Offer Category Heading: {$trial_cat->heading}\n";
				
				
				if($isUniqueTrial == ""){
					
					$trial_offer_html .= "Trial Offer Category Url: {$trial_cat_url}\n";
					
					$special_offer_table = ($isUniqueTrial == "unique_") ? '_unique_specialoffer' : 'specialoffer';
					
					//$this->db->select(array('id','title','description','trial','offer_title','offer_description','features','large_offer_text','amount'));
					$this->db->where("display_trial", 1);
					$this->db->where("cat_id", $trial_cat->id);
					$offers = $this->query_model->getbyTable('tbl'.$special_offer_table);
					
					if(!empty($offers)){
						$trial_offer_html .= "Trial Offers:\n";
						foreach($offers as $offer){
							$trial_offer_html .= "- Trial Offer Name: {$offer->offer_title}\n";
							$trial_offer_html .= " Description: {$offer->large_offer_text}\n";
							if($offer->trial == 1){
								$trial_offer_html .= " Plan Type: Paid\n";
								$trial_offer_html .= " Amount: $site_currency_type {$offer->amount}\n";
							}else{
								$trial_offer_html .= " Plan Type: Free \n";
							}
							
							$features = !empty($offer->features) ?  implode(', ',unserialize($offer->features)) : '';
							if(!empty($features)){
								$trial_offer_html .= " Features: $features \n";
							}
						}
					}
				}
				
				
				
				$is_update_record = 1;
				if(!empty($single_record_id) && ($single_action == "update" || $single_action == "delete")){
					
					$old_content = ($single_action == "delete") ? '' : $old_content;
					
					$clean_old = $this->chatbot_normalize_string($old_content);
					$clean_new = $this->chatbot_normalize_string($trial_offer_html);

					if ($clean_old === $clean_new) {
						$is_update_record = 0;
						//echo "✅ Content is the same.";
					} else {
						if($trial_cat->published == 1){
							
							$this->db->where("record_id", $single_record_id);
							$this->db->where("record_type", $single_record_type);
							$this->db->delete("chatbot_content");
							//echo "❌ Content is different.";
							
						}else{
							$is_update_record = 0;
						}
						
					}
				}
				
				
				if($is_update_record == 1){
					$insertData  = array();
					$insertData['request_type'] = 'automatically';
					$insertData['record_type'] = 'trial_offer_cat';
					$insertData['record_id'] = $trial_cat->id;
					$insertData['title'] = $trial_cat->name;
					$insertData['extra_prompt'] = $trial_offer_html;
					$insertData['content'] = $trial_offer_html;
					$insertData['created'] = date('Y-m-d H:i:s');
					$insertData['updated'] = date('Y-m-d H:i:s');
					
					$this->query_model->insertData('chatbot_content', $insertData);
					
					$last_insert_id = $this->db->insert_id();
					$this->chabot_content_embedding($last_insert_id);
						
					echo "Program Category {$trial_cat->name} ✅\n";
				
				}else{
					
					if(!empty($single_record_id) && $single_action == "update"){
						$chatbot_record_id = !empty($record_exist_data) ? $record_exist_data[0]->id : '';
						
						if($trial_cat->published == 0 && !empty($chatbot_record_id)){
							
							$updateData = array();
							$updateData['published'] = $trial_cat->published;
							$this->query_model->updateData('chatbot_content','id',$chatbot_record_id, $updateData);
						}
					}
				}
			}
		}
	}
	
}


public function get_homepage_data_embedding($extraContent = array()){
	
	$single_record_type = (isset($extraContent['single_record_type']) && !empty($extraContent['single_record_type'])) ? $extraContent['single_record_type'] : '';
	$single_record_id = (isset($extraContent['single_record_id']) && !empty($extraContent['single_record_id'])) ? $extraContent['single_record_id'] : '';
	$single_action = (isset($extraContent['single_action']) && !empty($extraContent['single_action'])) ? $extraContent['single_action'] : '';
	$single_page_type = (isset($extraContent['single_page_type']) && !empty($extraContent['single_page_type'])) ? $extraContent['single_page_type'] : '';
	//echo $single_record_type.'===>'.$single_record_id.'===>'.$single_action.'===>'.$single_page_type; die;
	$homepage_html = "";
	
	if(!empty($single_record_id)){
		$this->db->select(array('id','content'));
	}else{
		$this->db->select(array('id'));
	}
	$this->db->where('page_type','homepage');
	$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','custom_contents');
	
	$old_content = "";
	if(!empty($single_record_id)){
		$old_content = !empty($record_exist) ? $record_exist[0]->content : '';
		$record_exist = array();
	}
	
	if(empty($record_exist)){
			
		/***** mission statement ****/
		$mission_statement_content = $this->query_model->getBySpecific('tbl_homepage_mission_statement','id',1);
		if(isset($mission_statement_content) && $mission_statement_content[0]->is_display == 1){
			
			$homepage_html .= "Mission Statment : ".$this->get_replaced_data($this->get_plain_text($mission_statement_content[0]->title)).'. '.$this->get_replaced_data($this->get_plain_text($mission_statement_content[0]->description))."\n";
			
		}
		
		/****** home page getting started ******/
		$this->db->select(array('headline','title_1','desc_1','title_2','desc_2','title_3','desc_3'));
		$homePageGettingStarted = $this->query_model->getbyTable("tbl_homepage_getting_started");
		$homePageGettingStarted = !empty($homePageGettingStarted) ? $homePageGettingStarted[0] : '';
		
		$homepage_html .= 'Mission '. $this->get_replaced_data($this->get_plain_text($homePageGettingStarted->headline)).":\n";
		$homepage_html .= "- ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->title_1))." : ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->desc_1))."\n";
		$homepage_html .= "- ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->title_2))." : ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->desc_2))."\n";
		$homepage_html .= "- ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->title_3))." : ".$this->get_replaced_data($this->get_plain_text($homePageGettingStarted->desc_3))."\n";
		
		
		/*********** featured programs **********/
		$this->db->select('f.*, p.program, c.cat_name');
		$this->db->from('tblfeaturedprogram f');
		$this->db->join('tblprogram p', 'p.id = f.program_id', 'left');
		$this->db->join('tblcategory c', 'c.cat_id = p.category', 'left');
		$this->db->order_by("f.pos", "ASC");		
		$this->db->where('f.published', 1);
		$query = $this->db->get();
		$featuredprograms = $query->result();
		//echo '<pre>featuredprograms'; print_r($featuredprograms); die;
		
		$homepage_html .= "Featured Programs:\n";
		
		foreach($featuredprograms as $featuredprogram){
			
				$base_url = base_url();
				$featured_pro_url = '';
				if($featuredprogram->custom_url_checkbox == 1){
					$featured_pro_url = $featuredprogram->custom_url;
				}else{
					if($featuredprogram->p_type == 'program'){	
						if($featuredprogram->program_id == 0)
							{
								$featured_pro_url = str_replace('http://','https://',$featuredprogram->program_category_url);
							} else{
								$featured_pro_url = str_replace('http://','https://',$featuredprogram->program_url);
							}
					} else{
						$featured_pro_url = $featuredprogram->url;
					}
				}
			
			$program_title = $this->get_replaced_data($this->get_plain_text($featuredprogram->program_title));
			$program_description = $this->get_replaced_data($this->get_plain_text($featuredprogram->program_description));
			$summary=str_ireplace('<p>','',$featuredprogram->summary);
			$summary=str_ireplace('</p>','',$summary); 
			$program_summery = $this->get_replaced_data($this->get_plain_text($summary));

			$homepage_html .= "- Program Name: {$program_title}\n";
			$homepage_html .= " Age : {$program_description}\n";
			$homepage_html .= " Summery : {$program_summery}\n";
			$homepage_html .= " Url : {$featured_pro_url}\n";
			
			
		}
		
		/************ About Main Instructor ********/
		$this->db->where("id", 1);
		$about_main_instructor = $this->db->get("tbltab")->row_array();
		
		$homepage_html .= "About Main Instructor:\n";
		$homepage_html .= "- ".$this->get_replaced_data($this->get_plain_text($about_main_instructor['headline'])).'\n '.$this->get_replaced_data($this->get_plain_text($about_main_instructor['content'])).'\n ';
		
		$is_update_record = 1;
		if(!empty($single_record_id) && $single_action == "update"){
			
			$clean_old = $this->chatbot_normalize_string($old_content);
			$clean_new = $this->chatbot_normalize_string($homepage_html);
			
			
			if ($clean_old === $clean_new) {
				$is_update_record = 0;
				//echo "✅ Content is the same.";
			} else {
				
				$this->db->where("record_type", 'custom_contents');
				$this->db->where("page_type", 'homepage');
				$this->db->delete("chatbot_content");
				//echo "❌ Content is different.";
			}
		}
		
		if($is_update_record == 1){
			
			$insertData  = array();
			$insertData['request_type'] = 'automatically';
			$insertData['record_type'] = 'custom_contents';
			$insertData['page_type'] = 'homepage';
			$insertData['record_id'] = mt_rand(100000, 999999);
			$insertData['title'] = 'Home Page';
			$insertData['extra_prompt'] = $homepage_html;
			$insertData['content'] = $homepage_html;
			$insertData['created'] = date('Y-m-d H:i:s');
			$insertData['updated'] = date('Y-m-d H:i:s');

			$this->query_model->insertData('chatbot_content', $insertData);
			
			$last_insert_id = $this->db->insert_id();
			$this->chabot_content_embedding($last_insert_id);
						
			if(empty($single_record_id)){
			 echo "Homepage ✅\n";
			}
		}
	}
		 
}


public function get_website_info_data_embedding($is_multi_location,$extraContent = array()){
	
	$single_record_type = (isset($extraContent['single_record_type']) && !empty($extraContent['single_record_type'])) ? $extraContent['single_record_type'] : '';
	$single_record_id = (isset($extraContent['single_record_id']) && !empty($extraContent['single_record_id'])) ? $extraContent['single_record_id'] : '';
	$single_action = (isset($extraContent['single_action']) && !empty($extraContent['single_action'])) ? $extraContent['single_action'] : '';
	$single_page_type = (isset($extraContent['single_page_type']) && !empty($extraContent['single_page_type'])) ? $extraContent['single_page_type'] : '';
	
	$this->db->select(array('title','h1_tag','top_bar_text','email'));
	$site_setting = $this->query_model->getBySpecific('tblsite','id',1);
	$site_setting = $site_setting[0];
	
	$meta_variables = $this->query_model->getByTable('tblmetavariable');
	$meta_variables = $meta_variables[0];
	
	$website_info_html = "";
	
	if(!empty($single_record_id)){
		$this->db->select(array('id','content'));
	}else{
		$this->db->select(array('id'));
	}
	$this->db->where('page_type','website_info');
	$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','custom_contents');
	
	$old_content = "";
	if(!empty($single_record_id)){
		$old_content = !empty($record_exist) ? $record_exist[0]->content : '';
		$record_exist = array();
	}
	
	if(empty($record_exist)){
		
		$website_info_html .= "Website Information : \n";
		$website_info_html .= "- School Name : {$site_setting->title}\n";
		$website_info_html .= "Total Locations : ".$this->get_replaced_data($this->get_plain_text($site_setting->top_bar_text))."\n";
		
		$website_info_html .= "Owner Name : {$meta_variables->meta_school_owner_name}\n";
		$website_info_html .= "Main Instructor : {$meta_variables->main_instructor}\n";
		$website_info_html .= "School Phone Number : {$meta_variables->phone}\n";
		
		if($is_multi_location == 0){
			
			$this->db->select(array('address','suite','city','state','zip','phone','email'));
			
			$this->db->where("published", 1);
			$this->db->where("main_location", 1);
			$locations = $this->query_model->getbyTable("tblcontact");
			$website_info_html .= "School Address : {$meta_variables->address}, {$meta_variables->suite}, {$meta_variables->city}, {$meta_variables->state}, {$meta_variables->zip}\n";
			
			$website_info_html .= "School Email : {$site_setting->email}\n";
		}
		
		$is_update_record = 1;
		if(!empty($single_record_id) && $single_action == "update"){
			
			$clean_old = $this->chatbot_normalize_string($old_content);
			$clean_new = $this->chatbot_normalize_string($website_info_html);
			
			
			if ($clean_old === $clean_new) {
				$is_update_record = 0;
				//echo "✅ Content is the same.";
			} else {
				
				$this->db->where("record_type", 'custom_contents');
				$this->db->where("page_type", 'website_info');
				$this->db->delete("chatbot_content");
				//echo "❌ Content is different.";
			}
		}
		
		if($is_update_record == 1){
		
			$insertData  = array();
			$insertData['request_type'] = 'automatically';
			$insertData['record_type'] = 'custom_contents';
			$insertData['page_type'] = 'website_info';
			$insertData['record_id'] = mt_rand(100000, 999999);
			$insertData['title'] = 'Website Info';
			$insertData['extra_prompt'] = $website_info_html;
			$insertData['content'] = $website_info_html;
			$insertData['created'] = date('Y-m-d H:i:s');
			$insertData['updated'] = date('Y-m-d H:i:s');

			$this->query_model->insertData('chatbot_content', $insertData);
			
			$last_insert_id = $this->db->insert_id();
			$this->chabot_content_embedding($last_insert_id);
						
			if(empty($single_record_id)){
				echo "Website Information ✅\n";
			}
		}
	}
}


public function get_aboutpage_data_embedding($is_multi_location = 0,$extraContent = array()){
	
	$single_record_type = (isset($extraContent['single_record_type']) && !empty($extraContent['single_record_type'])) ? $extraContent['single_record_type'] : '';
	$single_record_id = (isset($extraContent['single_record_id']) && !empty($extraContent['single_record_id'])) ? $extraContent['single_record_id'] : '';
	$single_action = (isset($extraContent['single_action']) && !empty($extraContent['single_action'])) ? $extraContent['single_action'] : '';
	$single_page_type = (isset($extraContent['single_page_type']) && !empty($extraContent['single_page_type'])) ? $extraContent['single_page_type'] : '';
	
	$this->db->where('id',2);
	$multiAbout = $this->query_model->getbyTable("tblconfigcalendar");
	$is_multi_about = $multiAbout[0]->field_value;
	
	$this->db->where("id", 3);
	$multiStaff = $this->query_model->getbyTable("tblconfigcalendar");
	$is_multi_staff = $multiStaff[0]->field_value;
	
	$this->db->select(array('id','name'));
	$this->db->where('main_location', 1);
	$mainLocation = $this->query_model->getbyTable("tblcontact");
	
	$main_location_id = isset($mainLocation[0]) ? $mainLocation[0]->id : ''; 
	$main_location_name = isset($mainLocation[0]) ? $mainLocation[0]->name : ''; 
	
	$locationIds = array();
	$locationIds[$main_location_id] = $main_location_name;
	if($is_multi_location == 1 && $is_multi_about == 1){
		
		$this->db->select(array('id','name'));
		$this->db->where("published", 1);
		$this->db->where("location_type", 'regular_link');
		$locations = $this->query_model->getbyTable("tblcontact");
		
		if(!empty($locations)){
			foreach($locations as $location){
				$locationIds[$location->id] = $location->name;
			}
		}
	}
	
	
	$aboutus_html = "";
	
	if(!empty($locationIds)){
		foreach($locationIds as $location_id => $location_name){
			
			if(!empty($single_record_id)){
				$this->db->select(array('id','content'));
			}else{
				$this->db->select(array('id'));
			}
			$this->db->where('record_id',$location_id);
			$this->db->where('page_type','about_us');
			$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','custom_contents');
			
			$old_content = "";
			if(!empty($single_record_id)){
				$old_content = !empty($record_exist) ? $record_exist[0]->content : '';
				$record_exist = array();
			}
			
			if(empty($record_exist)){
					
				$this->db->select(array('title','sub_title','description'));
				$this->db->where("location_id", $location_id);
				$about_main_instructor = $this->query_model->getbyTable("tbl_about_us");
				
				$this->db->select(array('title','sub_title','content'));
				$this->db->where("location_id", $location_id);
				$aboutContent = $this->query_model->getbyTable("tblaboutourschool");
				
				if($is_multi_staff == 0){
					$this->db->where("location_id", $main_location_id);
				} else {
					$this->db->where("location_id", $location_id);
				}
				$this->db->select(array('name','belt','position','experience','content'));
				$this->db->where("published", 1);
				$this->db->order_by('pos asc, id desc');
				$our_staffs = $this->query_model->getbyTable("tblstaff");
				
				$this->db->select(array('title','box_1_text','box_2_text','box_3_text','full_box_title','full_box_1_text','full_box_2_text','full_box_3_text'));
				$this->db->where("location_id", $location_id);
				$aboutTheAta = $this->query_model->getbyTable("tbl_about_the_ata");
				
				$this->db->select(array('title','mission_statement','mission_statement_description'));
				$this->db->where("location_id", $location_id);
				$aboutHeaderContent = $this->query_model->getbyTable("tblaboutheader");
				
				
				if($is_multi_location == 1 && $is_multi_about == 1){
					$aboutus_html .= "$location_name - About Us: \n";
				}else{
					$aboutus_html .= "About Us: \n";
				}
				
				if(isset($about_main_instructor) && !empty($about_main_instructor)){
					$aboutus_html .= "- Main Instructor ". $this->get_replaced_data($this->get_plain_text($about_main_instructor[0]->title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($about_main_instructor[0]->sub_title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($about_main_instructor[0]->description))." \n ";
				}
				
				if(isset($aboutHeaderContent) && !empty($aboutHeaderContent)){
					$aboutus_html .= "- What we do :". $this->get_replaced_data($this->get_plain_text($aboutHeaderContent[0]->title))." \n ";
					if($aboutHeaderContent[0]->mission_statement == 1){
						$aboutus_html .= "- Our Mission : ".$this->get_replaced_data($this->get_plain_text($aboutHeaderContent[0]->mission_statement_description))." \n ";
					}
				}
				
				if(isset($aboutContent) && !empty($aboutContent)){
					$aboutus_html .= "- ". $this->get_replaced_data($this->get_plain_text($aboutContent[0]->title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutContent[0]->sub_title))." \n ";
				}
				
				
				
				if(isset($aboutTheAta) && !empty($aboutTheAta)){
					$aboutus_html .= "- ". $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->box_1_text))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->box_2_text))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->box_3_text))." \n ";
					
					$aboutus_html .= "- ". $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->full_box_title))." \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->full_box_1_text)).", \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->full_box_2_text)).", \n ";
					$aboutus_html .= $this->get_replaced_data($this->get_plain_text($aboutTheAta[0]->full_box_3_text)).", \n ";
				}
				
				if(isset($our_staffs) && !empty($our_staffs)){
					$aboutus_html .= " - Instructors: \n";
					
					foreach($our_staffs as $staff){
						$aboutus_html .= " - Instructor Name: {$staff->name} \n";
						$aboutus_html .= " Rank: {$staff->belt} \n";
						$aboutus_html .= " Position: {$staff->position} \n";
						if(!empty($staff->experience) && $staff->experience != 0){
						$aboutus_html .= " Experience: {$staff->experience} \n";
						}
						if(!empty($staff->content)){
						$aboutus_html .= " information: ".$this->get_replaced_data($this->get_plain_text($staff->content))." \n";
						}
					}
				}
				
				
				$is_update_record = 1;
				if(!empty($single_record_id) && $single_action == "update"){
					
					$clean_old = $this->chatbot_normalize_string($old_content);
					$clean_new = $this->chatbot_normalize_string($aboutus_html);
					
					
					if ($clean_old === $clean_new) {
						$is_update_record = 0;
						//echo "✅ Content is the same.";
					} else {
						
						$this->db->where("record_type", 'custom_contents');
						$this->db->where("page_type", 'about_us');
						$this->db->delete("chatbot_content");
						//echo "❌ Content is different.";
					}
				}
				
				if($is_update_record == 1){
					
					$insertData  = array();
					$insertData['request_type'] = 'automatically';
					$insertData['record_type'] = 'custom_contents';
					$insertData['page_type'] = 'about_us';
					//$insertData['record_id'] = mt_rand(100000, 999999);
					$insertData['record_id'] = $location_id;
					if($is_multi_location == 1 && $is_multi_about == 1){
						$insertData['title'] = 'About Us : '.$location_name;
					}else{
						$insertData['title'] = 'About Us';
					}
					$insertData['extra_prompt'] = $aboutus_html;
					$insertData['content'] = $aboutus_html;
					$insertData['created'] = date('Y-m-d H:i:s');
					$insertData['updated'] = date('Y-m-d H:i:s');
					
					$this->query_model->insertData('chatbot_content', $insertData);
					
					$last_insert_id = $this->db->insert_id();
					$this->chabot_content_embedding($last_insert_id);
						
					if(empty($single_record_id)){
					 echo "About Us {$location_name} ✅\n";
					}
				}
			}	 
		}
		
		//echo $aboutus_html;die;
	}
}


public function get_programs_data_embedding($extraContent = array()){
	
	$single_record_type = (isset($extraContent['single_record_type']) && !empty($extraContent['single_record_type'])) ? $extraContent['single_record_type'] : '';
	$single_record_id = (isset($extraContent['single_record_id']) && !empty($extraContent['single_record_id'])) ? $extraContent['single_record_id'] : '';
	$single_action = (isset($extraContent['single_action']) && !empty($extraContent['single_action'])) ? $extraContent['single_action'] : '';
	
	$this->db->order_by('pos','ASC');
	$this->db->where('published',1);
	$this->db->select(array('cat_id','cat_name'));
	$program_categories = $this->query_model->getBySpecific('tblcategory','cat_type','programs');
	
	if(!empty($program_categories)){
		foreach($program_categories as $program_category){
			
			
			$this->db->order_by('pos','ASC');
			$this->db->where('published',1);
			if(!empty($single_record_id)){
				$this->db->where("id", $single_record_id);
			}
			$this->db->select(array('id','program','body_title','body_desc','benefits_title','benefits_headline_1','benefits_headline_2','benefits_headline_3','headling_title','headling_desc','headling_headline_1','headling_headline_2','headling_headline_3','benefits_2_title','benefits_2_headline_1','benefits_2_headline_2','benefits_2_headline_3','white_stripe2_desc','faq_ids'));
			$programs = $this->query_model->getBySpecific('tblprogram','category',$program_category->cat_id);
			
			
			if(!empty($programs)){
				foreach($programs as $program){
					
					if(!empty($single_record_id)){
						$this->db->select(array('id','content'));
					}else{
						$this->db->select(array('id'));
					}
					$this->db->where('record_id',$program->id);
					$record_exist = $this->query_model->getBySpecific('chatbot_content','record_type','program');
					
					$old_content = "";
					if(!empty($single_record_id)){
						$old_content = !empty($record_exist) ? $record_exist[0]->content : '';
						$record_exist = array();
					}
					
					if(empty($record_exist)){
						
						$program_html = "";
						$program_html .= "Program : ".$this->get_replaced_data($this->get_plain_text($program->program))." \n";
						$program_html .= "Title : ".$this->get_replaced_data($this->get_plain_text($program->body_title))." \n";
						$program_html .= "Category : ".$this->get_replaced_data($this->get_plain_text($program_category->cat_name))." \n";
						
						$program_html .= "- Description : ".$this->get_replaced_data($this->get_plain_text($program->body_desc))." \n";
						
						$program_html .= "- Benefits Heading :  ".$this->get_replaced_data($this->get_plain_text($program->benefits_title))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_headline_1))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_headline_2))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_headline_3))." \n";
						
						$program_html .= "- ".$this->get_replaced_data($this->get_plain_text($program->headling_title))." : \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->headling_headline_1))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->headling_headline_2))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->headling_headline_3))." \n";
						
						$program_html .= "- ".$this->get_replaced_data($this->get_plain_text($program->benefits_2_title))." : \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_2_headline_1))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_2_headline_2))." \n";
						$program_html .= $this->get_replaced_data($this->get_plain_text($program->benefits_2_headline_3))." \n";
						
						$this->db->where("published", 1);
						$this->db->where("program_id", $program->id);
						$this->db->order_by("pos","asc");
						$this->db->select(array('title','description'));
						$allProgramRows = $this->query_model->getbyTable("tbl_program_rows");
						if(!empty($allProgramRows)){
							$program_html .= "- Mission statement : \n";
							foreach($allProgramRows as $program_row){
								$program_html .= $this->get_replaced_data($this->get_plain_text($program_row->title)).". ";
								$program_html .= $this->get_replaced_data($this->get_plain_text($program_row->description))." \n";
							}
						}
						
						$this->db->where("published", 1);
						$this->db->where("program_id", $program->id);
						$this->db->order_by("pos","asc");
						$this->db->select(array('title','description'));
						$allLittleProgramRows = $this->query_model->getbyTable("tbl_program_little_rows");
						
						if(!empty($allLittleProgramRows)){
							$program_html .= "- ".$this->get_replaced_data($this->get_plain_text($program->white_stripe2_desc))." : \n";
							foreach($allLittleProgramRows as $program_row){
								$program_html .=  $this->get_replaced_data($this->get_plain_text($program_row->title)).". ";
								$program_html .= $this->get_replaced_data($this->get_plain_text($program_row->description))." \n";
							}
						}
						
						
						$allProgramFaqs = array();
						$selectedFaqs = !empty($program->faq_ids) ?  unserialize($program->faq_ids) : '';
						if(!empty($selectedFaqs)){
							$this->db->order_by("pos","asc");
							$this->db->where_in('id', $selectedFaqs);
							$this->db->where('published',1);
							$allProgramFaqs = $this->query_model->getbyTable("tbl_program_faqs");
							
							if(!empty($allProgramFaqs)){
								$program_html .= "- Frequently Asked Questions : \n";
								foreach($allProgramFaqs as $faq){
									$program_html .= $this->get_replaced_data($this->get_plain_text($faq->title)).' '.$this->get_replaced_data($this->get_plain_text($faq->description))." \n";
									$program_html .= $this->get_replaced_data($this->get_plain_text($faq->title_2)).' '.$this->get_replaced_data($this->get_plain_text($faq->description_2))." \n";
								}
							}
						}
						
						$is_update_record = 1;
						
						if(!empty($single_record_id) && $single_action == "update"){
							
							$clean_old = $this->chatbot_normalize_string($old_content);
							$clean_new = $this->chatbot_normalize_string($program_html);

							if ($clean_old === $clean_new) {
								$is_update_record = 0;
								//echo "✅ Content is the same.";
							} else {
								
								$this->db->where("record_id", $single_record_id);
								$this->db->where("record_type", $single_record_type);
								$this->db->delete("chatbot_content");
								//echo "❌ Content is different.";
							}
						}
						
						if($is_update_record == 1){
							$insertData  = array();
							$insertData['request_type'] = 'automatically';
							$insertData['record_type'] = 'program';
							$insertData['record_id'] = $program->id;
							$insertData['title'] = $program->program;
							$insertData['extra_prompt'] = $program_html;
							$insertData['content'] = $program_html;
							$insertData['cat_id'] = $program_category->cat_id;
							$insertData['created'] = date('Y-m-d H:i:s');
							$insertData['updated'] = date('Y-m-d H:i:s');
							
							$this->query_model->insertData('chatbot_content', $insertData);
							
							$last_insert_id = $this->db->insert_id();
							$this->chabot_content_embedding($last_insert_id);
						
							if(empty($single_record_id)){
							 echo "Program  {$program->program} ✅\n";
							}
						}
					}
				}
			}
			
		}
	}
	
}

public function get_plain_text($text){
	
	if(!empty($text)){
		$text = html_entity_decode(strip_tags(trim($text)));
	}
	
	return $text;
}

public function get_replaced_data($content){
	
	$content = $this->query_model->getDescReplace($content,'','','return-request');
	
	return $content;
}

public function chabot_content_embedding($content_id = ""){
	
	$result = array();
	
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->dojo_chatbot_type == 1 && !empty($dojoAIApi[0]->access_token) && !empty($content_id)){
		
		$this->db->select(array('content'));
		$chatbot_content = $this->query_model->getBySpecific('chatbot_content','id',$content_id);
		
		$text = !empty($chatbot_content) ? $chatbot_content[0]->content : '';
		
		$embedding_json = $this->curl_chatbot_embedding($text);
		
		if(!empty($embedding_json)){
			$updateData = array();
			$updateData['embedding'] = $embedding_json;
			
			$this->query_model->updateData('chatbot_content','id',$content_id, $updateData);
		}else {
           return null;
        }
		
	}
	
	//return $result;
	
}

public function curl_chatbot_embedding($text = ""){
	
	
	$result = array();
	
	/*$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->dojo_chatbot_type == 1 && !empty($dojoAIApi[0]->access_token) && !empty($text)){
		
		
		if($_SERVER['HTTP_HOST'] == "localhost"){
			$api_key = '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';
		}else{
			$api_key =  $dojoAIApi[0]->access_token;
		}
		
		$data = json_encode([
			"model" => "text-embedding-3-small",
			"input" => $text
		]);

		
		
		 // Initialize cURL
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, "https://api.openai.com/v1/embeddings");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Authorization: Bearer $api_key"
        ]);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        // Execute cURL request and capture response
        $response = curl_exec($ch);

        // Error handling
        if(curl_errno($ch)){
            //echo 'cURL Error: ' . curl_error($ch);
            return null;  // Return null if there was an error
        }

        // Close cURL connection
        curl_close($ch);

        // Decode response
        $response_data = json_decode($response, true);

        // Check if response contains embeddings
        if (isset($response_data['data'][0]['embedding'])) {
			
			$embedding_data = (isset($response_data['data'][0]['embedding']) && !empty($response_data['data'][0]['embedding'])) ? $response_data['data'][0]['embedding'] : '';
            if(!empty($embedding_data)){
				
				$embedding_json = json_encode($embedding_data);
				
				return $embedding_json;
			}
        } else {
           return null;
        }
		
	}*/
	
	$knowledgeText = "";
	$file_name = "knowledge.txt";
	$this->db->select(array('content'));
	$chatbot_contents = $this->query_model->getBySpecific('chatbot_content','published',1);
	if(!empty($chatbot_contents)){
		foreach($chatbot_contents as $chatbot_content){
			
			 $knowledgeText .= $chatbot_content->content . "\n\n===========================\n\n";
		}
	}
	//file_put_contents($file_name, $knowledgeText, FILE_APPEND);
	file_put_contents($file_name, $knowledgeText);
	
	$this->uploadKnowledgeFile($file_name);
	//die('passsssss');
	return $result;
}


public function uploadKnowledgeFile($file_name = ""){
	
	$dojoAIApi = $this->query_model->getBySpecific('tbl_dojo_ai_api','id',1);
	
	if(!empty($dojoAIApi) && $dojoAIApi[0]->dojo_chatbot_type == 1 && !empty($dojoAIApi[0]->access_token)){
		
		if($_SERVER['HTTP_HOST'] == "localhost"){
			$api_key = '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';
		}else{
			$api_key =  $dojoAIApi[0]->access_token;
		}
		
		$file_path = realpath($file_name);
	
        if (!$file_path || !file_exists($file_path)) {
            die("❌ File not found: " . $file_name);
        }
		
		
		 $curl = curl_init();
			curl_setopt_array($curl, [
				CURLOPT_URL => "https://api.openai.com/v1/files",
				CURLOPT_POST => true,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_HTTPHEADER => [
					"Authorization: Bearer $api_key",
					"Content-Type: multipart/form-data"
				],
				CURLOPT_POSTFIELDS => [
					"purpose" => "assistants",
					"file" => curl_file_create($file_path)
				]
			]);

			$response = json_decode(curl_exec($curl), true);
			curl_close($curl);
			
			$file_id = "";
			
			if (isset($response['id'])) {
				//echo "✅ File uploaded to OpenAI. File ID: " . $response['id'] . "<br>";
				$file_id = $response['id'];
			} else {
				//echo "❌ Upload failed: " . json_encode($response) . "<br>";
				//return null;
			}
		
		
		if (!empty($file_id)) {
			$assistantPayload = [
				"model" => "gpt-4o",
				"name" => "DojoAI Assistant",
				//"instructions" => $dojoAIApi[0]->chatbot_prompt,
				"temperature" => 0.7,
				"tools" => [
					["type" => "file_search"]
				],
				"tool_resources" => [
					"file_search" => [
						"vector_stores" => [
							[
								"file_ids" => [$file_id]
							]
						]
					]
				],
				//"tool_choice" => "auto", 
				"response_format"=> [
				  "type"=> "json_object"
				]
			];

			$ch = curl_init("https://api.openai.com/v1/assistants");
			curl_setopt_array($ch, [
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_POST => true,
				CURLOPT_HTTPHEADER => [
					"Content-Type: application/json",
					"Authorization: Bearer $api_key",
					"OpenAI-Beta: assistants=v2"
				],
				CURLOPT_POSTFIELDS => json_encode($assistantPayload)
			]);
			$assistantResponse = json_decode(curl_exec($ch), true);
			curl_close($ch);

			if (isset($assistantResponse['id'])) {
				file_put_contents("assistant_id.txt", $assistantResponse['id']);
			} else {
				//echo "❌ Assistant creation failed: " . json_encode($assistantResponse);
			}
			//echo '<pre>assistantResponse'; print_r($assistantResponse);
		}

	//die('tee');
		
	}
}



/********* chatbot code end here ***************/



	
public function getProductDiscountPercent(){
	
	$productDiscountDetail =  $this->query_model->getbySpecific('tbl_product_shipping_taxes', 'id', 1);
	$discountArr = array();
	$discountArr['res'] = 0;
	if(!empty($productDiscountDetail)){
		$productDiscountDetail = $productDiscountDetail[0];
		if($productDiscountDetail->is_product_discount_apply == 1){
			$discountArr['res'] = 1;
			$discountArr['product_discount_type'] = $productDiscountDetail->product_discount_type;
			$discountArr['discount_title'] = $productDiscountDetail->discount_title;
			$discountArr['discount_percent'] =  $productDiscountDetail->discount_percent;
			
		}
	}
	
	
	return $discountArr;
}

public function getProductPriceDiscountAmount($discount_setting, $product_detail,$product_price = 0, $product_varint = array()){
	
	/*echo '<pre>discount_setting'; print_r($discount_setting);
	echo '<pre>product_detail'; print_r($product_detail);
	echo '<pre>product_price'; print_r($product_price);
	echo '<pre>product_varint'; print_r($product_varint);*/
	
	$result = array();
	$result['original_price'] = $product_price;
	$result['sale_price'] = $product_price;
	$result['is_discount_appiled'] = 0;
	$result['discount_title'] = '';
	if($discount_setting['res'] == 1){
		if($discount_setting['product_discount_type'] == "discount_on_all_products"){
			if(!empty($discount_setting['discount_percent'])){
				$result['discount_title'] = $discount_setting['discount_title'];
				$result['discount_percent'] = $discount_setting['discount_percent'];
				$result['sale_price'] = $product_price - (($product_price * $discount_setting['discount_percent']) / 100);
				$result['is_discount_appiled'] = 1;
			}
			
		}elseif($discount_setting['product_discount_type'] == "discount_on_per_product"){
			
			if($product_detail->is_varible_product == 1){
				if(!empty($product_varint) && !empty($product_varint->discount_percent)){
					$result['discount_title'] = $product_varint->discount_title;
					$result['discount_percent'] = $product_varint->discount_percent;
					$result['sale_price'] = $product_price - (($product_price * $product_varint->discount_percent) / 100);
					$result['is_discount_appiled'] = 1;
				}
			}else{
				if(!empty($product_detail->discount_percent)){
					$result['discount_title'] = $product_detail->discount_title;
					$result['discount_percent'] = $product_detail->discount_percent;
					$result['sale_price'] = $product_price - (($product_price * $product_detail->discount_percent) / 100);
					$result['is_discount_appiled'] = 1;
				}
			}
		}
	}
	//echo '<pre>result'; print_r($result); die;
	return $result;
}


public function getSoldProductsRecord($product, $product_variant = array()){
	//echo '<pre>product'; print_r($product); die;
	$result = array();
	$result['is_varible_product'] = 0;
	$result['total_sale'] = 0;
	if(!empty($product)){
		$product = $product[0];
		$product_id = $product->id;
		if($product->is_varible_product == 1){
			$result['is_varible_product'] = 1;
			if(!empty($product_variant)){
				foreach($product_variant as $variant){
					$variant_id  = $variant->id;
					
					/*$this->db->select('tbl_product_order_items.id,tbl_product_order_items.order_id,tbl_product_order_items.variant_id,tbl_product_order_items.product_id,tbl_product_order_items.qty, tbl_product_orders.status, tbl_product_orders.trans_status');
					$this->db->from('tbl_product_order_items');
					$this->db->join('tbl_product_orders', 'tbl_product_orders.id = tbl_product_order_items.order_id');
					$this->db->where('tbl_product_orders.status', 'confirmed');
					$this->db->where('tbl_product_order_items.product_id', $product_id);
					$this->db->where('tbl_product_order_items.variant_id', $variant_id);
					$this->db->where('tbl_product_order_items.is_varible_product', 1);
					$query = $this->db->get();

					$result = $query->result();

					echo '<pre>order_items'; print_r($result); die;*/
					
					$this->db->select_sum('tbl_product_order_items.qty', 'total_qty');
					$this->db->from('tbl_product_order_items');
					$this->db->join('tbl_product_orders', 'tbl_product_orders.id = tbl_product_order_items.order_id');
					$this->db->where('tbl_product_orders.status', 'confirmed');
					$this->db->where('tbl_product_order_items.product_id', $product_id);
					$this->db->where('tbl_product_order_items.variant_id', $variant_id);
					$this->db->where('tbl_product_order_items.is_varible_product', 1);

					$query = $this->db->get();
					$order_result = $query->row(); // single row
					$total_qty = $order_result->total_qty;
					
					$result['variant_solds'][$variant_id] = $total_qty;
					
					
				}
			}
			
			//echo '<pre>result';  print_r($result); die;
		}else{
			
			/*$this->db->select('tbl_product_order_items.id,tbl_product_order_items.order_id,tbl_product_order_items.product_id,tbl_product_order_items.qty, tbl_product_orders.status, tbl_product_orders.trans_status');
			$this->db->from('tbl_product_order_items');
			$this->db->join('tbl_product_orders', 'tbl_product_orders.id = tbl_product_order_items.order_id');
			$this->db->where('tbl_product_orders.status', 'confirmed');
			$this->db->where('tbl_product_order_items.product_id', $product_id);
			$this->db->where('tbl_product_order_items.is_varible_product', 0);
			$query = $this->db->get();

			$result = $query->result();

			echo '<pre>order_items'; print_r($result); */
			
			$this->db->select_sum('tbl_product_order_items.qty', 'total_qty');
			$this->db->from('tbl_product_order_items');
			$this->db->join('tbl_product_orders', 'tbl_product_orders.id = tbl_product_order_items.order_id');
			$this->db->where('tbl_product_orders.status', 'confirmed');
			$this->db->where('tbl_product_order_items.product_id', $product_id);
			$this->db->where('tbl_product_order_items.is_varible_product', 0);

			$query = $this->db->get();
			$order_result = $query->row(); // single row
			$total_qty = $order_result->total_qty;
			
			$result['total_sale'] = $total_qty;
		}
	}
	return $result;
}






/**************** appointment google calendar ****************/

public function get_dojo_calendar_dates($scheduler_id = ''){
	
	$data = array();
	
	
	$scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$scheduler_id);
	
	if(!empty($scheduler_id) && !empty($scheduler)){
		
		$scheduler = $scheduler[0];
		
		$schedule_page_slug = $scheduler->slug;
		
		date_default_timezone_set($scheduler->timezone);
			
		$start_date = date('Y-m-d');
		if($scheduler->min_booking_notice_type == "days"){
			
			$min_booking_notice_days = $scheduler->min_booking_notice;
			$start_date = date('Y-m-d',strtotime("+$min_booking_notice_days days"));
			
		}
		
		if($scheduler->future_limit_type == "days"){ 
			$furture_limit_days = $scheduler->future_limit - 1;
			$end_date = date('Y-m-d', strtotime("+ $furture_limit_days days"));
		}elseif($scheduler->future_limit_type == "weeks"){
			$end_date = date('Y-m-d', strtotime("+ ".$scheduler->future_limit." weeks"));
		}elseif($scheduler->future_limit_type == "months"){
			$end_date = date('Y-m-d', strtotime("+ ".$scheduler->future_limit." months"));
		}
		
		
		$schedule_times =  $this->query_model->getBySpecific('tbl_dojo_calendar_scheduler_times','scheduler_id',$scheduler->id);
		$weekDays = array();
		if(!empty($schedule_times)){
			foreach($schedule_times as $schedule_time){
				$week_days = !empty($schedule_time->days) ? unserialize($schedule_time->days) : '';
				if(!empty($week_days)){
					foreach($week_days as $week_day){
						$week_day = trim($week_day);
						$weekDays[$week_day] = $week_day;
					}
				}
			}
		}
		
		
		$scheduler_dates = array();
		
		$begin = new DateTime($start_date);
		$end = new DateTime($end_date);

		$interval = DateInterval::createFromDateString('1 day');
		$period = new DatePeriod($begin, $interval, $end);
		
		foreach ($period as $dt) {
			if(!empty($weekDays) && in_array($dt->format("l"),$weekDays)){
				$slot_date = $dt->format("Y-m-d");
				$scheduler_dates[$slot_date]['date'] = $slot_date;
				
				$scheduler_dates[$slot_date]['slots'] = $this->available_schedular_times_slots($scheduler_id,$slot_date);
				
			}
			
		}
		//echo '<pre>scheduler_dates'; print_r($scheduler_dates); die;
		
		$data['scheduler_dates'] = $scheduler_dates;
		$data['scheduler_week_days'] = $weekDays;
		$data['scheduler'] = $scheduler;
		
		//echo '<pre>data'; print_r($data); die;
		
		$this->db->where('id',1);
		$data['multi_location'] =  $this->query_model->getbyTable('tblconfigcalendar');
		$appointment_calendar_api = $this->query_model->appointment_calendar_api();
		
		//$allContacts = array();
		$this->db->select(array('id','name'));
		$location = $this->query_model->getBySpecific('tblcontact','main_location',1);
		
		$data['is_multi_calendar'] = 0;
		if($appointment_calendar_api['type'] == 1){
				
			if($appointment_calendar_api['multi_calendar_check'] == 1 && $data['multi_location'][0]->field_value == 1){
				
				//$allContacts = $this->query_model->getNylasMultiLocations();
				$this->db->select(array('id','name'));
				$location = $this->query_model->getBySpecific('tblcontact','id',$scheduler->location_id);
				
				$data['is_multi_calendar'] = 1;
			}
		}
		$data['contact_location_name'] = !empty($location) ?  $location[0]->name : '';
		
		
		//echo '<pre>data'; print_r($data); die;
		
		return $data;
		
	}
} 


public function available_schedular_times_slots($schedular_id = "", $schedular_date = ""){
	
		
		//$schedular_id = (isset($_POST['schedular_id']) && !empty($_POST['schedular_id'])) ? $_POST['schedular_id'] : 0;
		//$schedular_date = (isset($_POST['schedular_date']) && !empty($_POST['schedular_date'])) ? $_POST['schedular_date'] : '';
		if(!empty($schedular_id) && !empty($schedular_date)){
			
			
			$result = array();
			//$result['res'] = 0;
			$scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$schedular_id);
			
			if(!empty($scheduler)){
				
				$scheduler = $scheduler[0];
				
				date_default_timezone_set($scheduler->timezone);
				
				if($scheduler->duration_type == "minutes"){ 
					$duration_minutes = $scheduler->duration;
				}elseif($scheduler->duration_type == "hours"){
					$duration_minutes = $scheduler->duration * 60;
				}
				
				
				$schedular_week_day = date('l', strtotime($schedular_date));
				$schedule_times =  $this->query_model->getBySpecific('tbl_dojo_calendar_scheduler_times','scheduler_id',$schedular_id);
				
				$available_schedulars = array();
				$schedularTimes = array();
				if(!empty($schedule_times)){
					$i = 0;
					foreach($schedule_times as $schedule_time){
						$week_days = !empty($schedule_time->days) ? unserialize($schedule_time->days) : '';
						if(!empty($week_days)){
							foreach($week_days as $week_day){
								$week_day = trim($week_day);
								if($schedular_week_day == $week_day){
									//$available_schedulars[$week_day][$i] = $schedule_time;
									
									$start_date = $schedule_time->start_time;
									$end_time = $schedule_time->end_time;
									$new_end_time = date('H:i:s', strtotime($end_time. " -$duration_minutes minutes"));
									
									$range=range(strtotime($start_date),strtotime($new_end_time),$duration_minutes * 60);
									
									foreach($range as $time){
										$sch_time = date("H:i",$time);
										$schedularTimes[$schedule_time->id][$sch_time] = date("h:i A",$time);
									}
									
									
								}
							
							}
						}
					$i++;
					}
				}
				
				
				$current_date = date('Y-m-d');
				$schedular_date = date('Y-m-d',strtotime($schedular_date));
				$seelcetd_current_date = 0;
				
				if($current_date == $schedular_date){
					if($scheduler->min_booking_notice_type == "hours"){ 
						$min_booking_minutes = $scheduler->min_booking_notice * 60;
						$current_time = date('H:i');
						$minmum_booking_time = date('H:i',strtotime("+$min_booking_minutes minutes"));
						
						$seelcetd_current_date = 1;
					}
					
				}
				
				$avaiableTimes = array();
				
				if(!empty($schedularTimes)){
					
					$this->db->select(array('id','start_time'));
					$this->db->where('location_id',$scheduler->location_id);
					$this->db->where('schedular_id',$schedular_id);
					$this->db->where("DATE_FORMAT(start_time,'%Y-%m-%d') = ", $schedular_date);
					$booked_appointments = $this->query_model->getBySpecific('tbl_nylas_calendar_events','event_status','confirmed');
					
					$booked_appointments = array();
					
					$bookedTimes = array();
					$bufferTimes = array();
					$schedular_buffer_minutes = 0;
					$schedular_buffer_minutes = 0;
					if($scheduler->buffer_time_type == "minutes"){
						$schedular_buffer_minutes = $scheduler->buffer_time;
					}elseif($scheduler->buffer_time_type == "hours"){
						$schedular_buffer_minutes = $scheduler->buffer_time * 60;
					}
					
					if(!empty($booked_appointments)){
						foreach($booked_appointments as $booked_appointment){
							$appointment_time = date('H:i',strtotime($booked_appointment->start_time));
							$bookedTimes[$appointment_time][$booked_appointment->id] = $appointment_time;
							
							if(!empty($schedular_buffer_minutes) && $schedular_buffer_minutes > 0){
								if($duration_minutes >= $schedular_buffer_minutes){
									$before_time = date('H:i',strtotime("-$duration_minutes minutes",strtotime($appointment_time)));
									$after_time = date('H:i',strtotime("+$duration_minutes minutes",strtotime($appointment_time)));
									
									$bufferTimes[$before_time] = $before_time;
									$bufferTimes[$after_time] = $after_time;
								}else{
									$repeat_duration_minutes = $schedular_buffer_minutes / $duration_minutes;
									$avg_repeat = floor($repeat_duration_minutes);
									$repeatations_time = ($repeat_duration_minutes > $avg_repeat) ? $avg_repeat + 1 : $avg_repeat;
									
								
									
									for($i = 1; $i <= $repeatations_time; $i++){
										
										$buffer_duration_minutes = $duration_minutes * $i;
											
										$before_time = date('H:i',strtotime("-$buffer_duration_minutes minutes",strtotime($appointment_time)));
										$after_time = date('H:i',strtotime("+$buffer_duration_minutes minutes",strtotime($appointment_time)));
										
										$bufferTimes[$before_time] = $before_time;
										$bufferTimes[$after_time] = $after_time;
									}
									
								}
							}
							//echo $scheduler->buffer_time_type.'===>'.$scheduler->buffer_time; die;
						}
					}
					//echo '<pre>bufferTimes'; print_r($bufferTimes); die;
					//$result['res'] = 1;
					foreach($schedularTimes as $schedular_time){
						if(!empty($schedular_time)){
							foreach($schedular_time as $key => $time){
								$show_time = 1;
								
								if(isset($bookedTimes[$key]) && !empty($bookedTimes[$key]) && count($bookedTimes[$key]) >= $scheduler->attendee_capacity){
									$show_time = 0;
								}elseif($seelcetd_current_date == 1){
									$event_time = date('H:i',strtotime($time));
									$show_time = ($event_time > $minmum_booking_time) ? 1 : 0;
								}
								
								if(!empty($bufferTimes) && $show_time == 1){
									$show_time = (!in_array($key,$bufferTimes)) ? 1 : 0;
								}
								
								if($show_time == 1){
									$avaiableTimes[$key] = $time;
								}
								
							}
						}
					}
					
					ksort($avaiableTimes);
				}
				
				$result['avaiable_times'] = $avaiableTimes;
				
				//$result['schedular_date'] = $schedular_date;
				//$result['scheduler'] = $scheduler;
				//echo '<pre>result===>'; print_r($result); die;
			}
			
		}
	return $result;	
}

public function getGoogleCalendarCredentials(){
	$result = array();
	/*$result['credentials_file_path'] = 'D:\xampp\htdocs\dojo_demov5\charismatic-sum-477114-d2-4510af5c90e0.json';
	*/
	$googleCalendarApi = $this->query_model->getBySpecific('tbl_dojo_calendar_api','id',1);
	
	$result = array();
	$result['res'] = 0;
	$result['credentials_file_path'] = '';
	$result['token_file_path'] = '';
	$result['redirect_uri'] = base_url().'google-calendar-login';
	$result['calendar_email_id'] =  '';
	
	if($googleCalendarApi[0]->is_google_calendar_sync == 1 && !empty($googleCalendarApi[0]->credentials_file_path)){
		
		$result['res'] = 1;
		if($_SERVER['HTTP_HOST'] == "localhost"){
			$result['credentials_file_path'] = $googleCalendarApi[0]->credentials_file_path;
			$result['token_file_path'] = dirname(__DIR__, 2).'/calendar_token.json';
			$result['redirect_uri'] = base_url().'google-calendar-login';
			$result['calendar_email_id'] =  $googleCalendarApi[0]->google_email_address;
		}else{
			$result['credentials_file_path'] = $googleCalendarApi[0]->credentials_file_path;
			//$result['token_file_path'] = dirname(__DIR__, 2).'\calendar_token.json';
			$result['token_file_path'] = dirname(__DIR__, 2).'/calendar_token.json';
			$result['redirect_uri'] = base_url().'google-calendar-login';
			$result['calendar_email_id'] =  $googleCalendarApi[0]->google_email_address;
		}
	}
	
	return $result;
}

public function sync_schedular_slots_on_google_calendar($schedular_data)
{
	/*require_once 'vendor/google_autoload.php';
	$calendarCredentials = $this->getGoogleCalendarCredentials();
	// ✅ Path to service account credentials JSON
	$credentials_file_path = $calendarCredentials['credentials_file_path'];
	putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentials_file_path);

	$client = new Google_Client();
	$client->useApplicationDefaultCredentials();
	$client->setScopes(['https://www.googleapis.com/auth/calendar']);

	if ($client->isAccessTokenExpired()) {
		$client->refreshTokenWithAssertion();
	}*/
	
	$googleCalendarApi = $this->custom_functions_model->getGoogleCalendarCredentials();
	if($googleCalendarApi['res'] == 0){
		return;
	}
	
	require_once 'vendor/google_autoload.php';

	$calendarCredentials = $this->getGoogleCalendarCredentials();
	$CREDENTIALS_PATH = $calendarCredentials['credentials_file_path'];
	$TOKEN_PATH = $calendarCredentials['token_file_path'];
	$redirect_uri = $calendarCredentials['redirect_uri'];

	$client = new Google_Client();
	$client->setAuthConfig($CREDENTIALS_PATH);
	$client->addScope(Google_Service_Calendar::CALENDAR);
	$client->setAccessType('offline');

	if (!file_exists($TOKEN_PATH) || filesize($TOKEN_PATH) == 0) {
		//echo json_encode(['status' => 0, 'msg' => 'Google not connected']); die;
		return;
	}

	$accessToken = json_decode(file_get_contents($TOKEN_PATH), true);
	$client->setAccessToken($accessToken);

	if ($client->isAccessTokenExpired()) {
		if ($client->getRefreshToken()) {
			$client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
			file_put_contents($TOKEN_PATH, json_encode($client->getAccessToken()));
		} else {
			//echo json_encode(['status' => 0, 'msg' => 'Authorization expired. Please reconnect Google Calendar.']);
			return;
		}
	}

	$service = new Google_Service_Calendar($client);

	// ✅ Google Calendar ID (share calendar with your service account email)
	$calendarId = $calendarCredentials['calendar_email_id'];

	// ✅ Pull scheduler data
	$scheduler = $schedular_data['scheduler']; // stdClass
	$durationMinutes = (int)$scheduler->duration; 
	$bufferMinutes = (int)$scheduler->buffer_time;
	$tz = !empty($scheduler->timezone) ? $scheduler->timezone : 'UTC';
	$title = $scheduler->title ?? 'Scheduled Slot';
	$event_location = $scheduler->location ?? '';
	$locationName = $schedular_data['contact_location_name'] ?? '';
	
	/*echo '<pre>scheduler'; print_r($scheduler);
	echo '<pre>durationMinutes'; print_r($durationMinutes);
	echo '<pre>bufferMinutes'; print_r($bufferMinutes);
	echo '<pre>tz'; print_r($tz);
	echo '<pre>title'; print_r($title);
	echo '<pre>locationName'; print_r($locationName); die;*/
	if(isset($schedular_data['scheduler_dates']) && !empty($schedular_data['scheduler_dates'])){
		// ✅ Loop through all scheduler dates
		foreach ($schedular_data['scheduler_dates'] as $dateKey => $dateInfo) {
			$slotDate = $dateInfo['date']; // e.g. "2025-11-05"
			$availableTimes = $dateInfo['slots']['avaiable_times'] ?? [];

			if (empty($availableTimes)) continue; // skip if no times
			/*echo '<pre>slotDate'; print_r($slotDate);
			echo '<pre>availableTimes'; print_r($availableTimes); die;*/
			foreach ($availableTimes as $timeKey => $displayTime) {
				// Start time
				$startStr = "{$slotDate} {$timeKey}";
				//echo $timeKey.'===>'.$displayTime.'===>'.$startStr; die;
				$startDt = new DateTime($startStr, new DateTimeZone($tz));
				$endDt = clone $startDt;
				$endDt->modify("+{$durationMinutes} minutes");

				// RFC3339 time format for Google Calendar
				$startRfc = $startDt->format(DateTime::RFC3339);
				$endRfc = $endDt->format(DateTime::RFC3339);

				// ✅ Create event data
				$summary = "{$title} - {$event_location}";
				$description = "School Name: {$locationName}\n"
					. "Duration: {$durationMinutes} minutes\n"
					. "Buffer: {$bufferMinutes} minutes\n"
					. "Auto-created from Dojo Scheduler \n";
				
				/*echo '<pre>summary'; print_r($summary);
				echo '<pre>description'; print_r($description); 
				echo $slotDate.'===>'.$timeKey;
				die;*/
				// ✅ Check if slot already exists in DB
				
				$this->db->limit(1);
				$this->db->where('slot_date', $slotDate);
				$this->db->where('slot_time', $timeKey);
				$existing = $this->query_model->getBySpecific('tbl_dojo_calendar_time_slots','scheduler_id',$scheduler->id);
				
				/*echo '<pre>'; print_R([
					'summary' => $summary,
					'description' => $description,
					'start' => [
						'dateTime' => $startRfc,
						'timeZone' => $tz,
					],
					'end' => [
						'dateTime' => $endRfc,
						'timeZone' => $tz,
					],
					'location' => $locationName,
					'transparency' => 'opaque',
				]); die;*/
				
				// ✅ Google Event Object
				$event = new Google_Service_Calendar_Event([
					'summary' => $summary,
					'description' => $description,
					'start' => [
						'dateTime' => $startRfc,
						'timeZone' => $tz,
					],
					'end' => [
						'dateTime' => $endRfc,
						'timeZone' => $tz,
					],
					'location' => $event_location,
					'transparency' => 'opaque',
					/*'attendees' => [
						['email' => 'dojodeveloper111@gmail.com', 'displayName' => 'dojodeveloper1'],
					],
					'reminders' => [
						'useDefault' => false,
						'overrides' => [
							['method' => 'email', 'minutes' => 60],
							['method' => 'popup', 'minutes' => 10],
						],
					]*/
				]);
				
				if(!empty($existing)){
					$existing = $existing[0];
					
				}
				
				try {
					
					if (!empty($existing) && !empty($existing->google_event_id)) {
						if($existing->status != "unavailable"){
							// ✅ Update if event already exists
							try {
								$updatedEvent = $service->events->update($calendarId, $existing->google_event_id, $event, array('sendUpdates' => 'none'));
								$this->db->where('id', $existing->id)->update('tbl_dojo_calendar_time_slots', [
									'slot_start' => $startDt->format('Y-m-d H:i:s'),
									'slot_end' => $endDt->format('Y-m-d H:i:s'),
									'status' => 'available',
									//'updated_at' => date('Y-m-d H:i:s'),
								]);
								//echo "✅ Updated slot {$slotDate} {$timeKey}\n";
							} catch (Exception $eUpdate) {
								// If event deleted on Google, re-create
								$createdEvent = $service->events->insert($calendarId, $event, array('sendUpdates' => 'none'));
								$newId = $createdEvent->getId();
								$this->db->where('id', $existing->id)->update('tbl_dojo_calendar_time_slots', [
									'google_event_id' => $newId,
									'slot_start' => $startDt->format('Y-m-d H:i:s'),
									'slot_end' => $endDt->format('Y-m-d H:i:s'),
									'scheduler_id' => $scheduler->id,
									'status' => 'available',
									//'updated_at' => date('Y-m-d H:i:s'),
								]);
								//echo "♻️ Re-created missing Google event for {$slotDate} {$timeKey}\n";
							}
						}
					} else {
						// ✅ Create new event
						$createdEvent = $service->events->insert($calendarId, $event, array('sendUpdates' => 'none'));
						$googleEventId = $createdEvent->getId();

						$insertData = [
							'slot_date' => $slotDate,
							'slot_time' => $timeKey,
							'slot_start' => $startDt->format('Y-m-d H:i:s'),
							'slot_end' => $endDt->format('Y-m-d H:i:s'),
							'google_event_id' => $googleEventId,
							'scheduler_id' => $scheduler->id,
							'status' => 'available',
							//'created_at' => date('Y-m-d H:i:s'),
							//'updated_at' => date('Y-m-d H:i:s'),
						];
						$this->db->insert('tbl_dojo_calendar_time_slots', $insertData);

						//echo "✅ Created slot {$slotDate} {$timeKey} → Google ID: {$googleEventId}\n"; die;
					}
				} catch (Exception $e) {
					//echo "❌ Error syncing slot {$slotDate} {$timeKey}: " . $e->getMessage() . "\n";
				}
				
				//die('passs');
			}
		}
		
		$this->db->where('id', $scheduler->id);
		$this->db->update('tbl_dojo_calendar_schedulers', ['is_synced_to_google' => 1]);
		
	}
	
	return true;
	//echo "🎯 Google Calendar sync complete.";
}


public function syncBookingOnGoogleCalender($event_record = array(), $event_id = ""){
	
	$googleCalendarApi = $this->custom_functions_model->getGoogleCalendarCredentials();
	if($googleCalendarApi['res'] == 0){
		return;
	}
	
	if(!empty($event_record) && !empty($event_id)){
		
		//$event_record = $event_record[0];
		
		$start_date = date('Y-m-d',strtotime($event_record->start_time));
		$start_time = date('H:i:s',strtotime($event_record->start_time));
		$this->db->where('slot_date',$start_date);
		$this->db->where('slot_time',$start_time);
		$schedular_slot_detail = $this->query_model->getBySpecific('tbl_dojo_calendar_time_slots','scheduler_id',$event_record->schedular_id);
	//	echo '<pre>schedular_slot_detail'; print_R($schedular_slot_detail);die;
		if(!empty($schedular_slot_detail)){
			$schedular_slot_detail = $schedular_slot_detail[0];
			
			/*require_once 'vendor/google_autoload.php';
			$calendarCredentials = $this->getGoogleCalendarCredentials();
			// ✅ Path to service account credentials JSON
			$credentials_file_path = $calendarCredentials['credentials_file_path'];
			putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentials_file_path);

			$client = new Google_Client();
			$client->useApplicationDefaultCredentials();
			$client->setScopes(['https://www.googleapis.com/auth/calendar']);

			if ($client->isAccessTokenExpired()) {
				$client->refreshTokenWithAssertion();
			}

			$service = new Google_Service_Calendar($client);*/
			
			require_once 'vendor/google_autoload.php';

			$calendarCredentials = $this->getGoogleCalendarCredentials();
			$CREDENTIALS_PATH = $calendarCredentials['credentials_file_path'];
			$TOKEN_PATH = $calendarCredentials['token_file_path'];
			$redirect_uri = $calendarCredentials['redirect_uri'];

			$client = new Google_Client();
			$client->setAuthConfig($CREDENTIALS_PATH);
			$client->addScope(Google_Service_Calendar::CALENDAR);
			$client->setAccessType('offline');

			if (!file_exists($TOKEN_PATH)  || filesize($TOKEN_PATH) == 0) {
				//echo json_encode(['status' => 0, 'msg' => 'Google not connected']);
				return;
			}
		

			$accessToken = json_decode(file_get_contents($TOKEN_PATH), true);
			$client->setAccessToken($accessToken);

			if ($client->isAccessTokenExpired()) {
				if ($client->getRefreshToken()) {
					$client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
					file_put_contents($TOKEN_PATH, json_encode($client->getAccessToken()));
				} else {
					//echo json_encode(['status' => 0, 'msg' => 'Authorization expired. Please reconnect Google Calendar.']);
					return;
				}
			}

			$service = new Google_Service_Calendar($client);

			// ✅ Google Calendar ID (share calendar with your service account email)
			$calendarId = $calendarCredentials['calendar_email_id'];
			$googleEventId = $schedular_slot_detail->google_event_id;
		//	echo '<pre>accessToken'; print_r($accessToken); die;
			try {
				// 🔹 1. Fetch existing event
				$event = $service->events->get($calendarId, $googleEventId);
				
				// 🔹 2. Get current attendees (if any)
				$attendees = $event->getAttendees();
				
				if (!is_array($attendees)) $attendees = [];

				// 🔹 3. Add new attendee if not already there
				$newAttendeeEmail = strtolower(trim($event_record->participant_email));
				$alreadyExists = false;
				foreach ($attendees as $a) {
					if (isset($a['email']) && strtolower($a['email']) === $newAttendeeEmail) {
						$alreadyExists = true;
						break;
					}
				}

				if (!$alreadyExists) {
					$attendees[] = [
						'email' => $event_record->participant_email,
						'displayName' => $event_record->participant_name ?? '',
						'responseStatus' => 'accepted'
					];
				}
				//echo '<pre>attendees'; print_r($attendees); die;
				// 🔹 4. Update event description with attendee details (optional)
				/*$desc = $event->getDescription();
				$desc .= "\n\n--- New Booking ---\n"
					  . "Name: {$event_record->participant_name}\n"
					  . "Email: {$event_record->participant_name}\n"
					  . "Phone: {$event_record->participant_phone}\n";

				$event->setDescription($desc);*/
				
				/*echo '<pre>calendarId'; print_R($calendarId);
				echo '<pre>googleEventId'; print_R($googleEventId);
				echo '<pre>event'; print_R($event); die;*/
				
				// 🔹 5. Update on Google Calendar
				
				$event->setAttendees($attendees);
				$updatedEvent = $service->events->update($calendarId, $googleEventId, $event, array('sendUpdates' => 'none'));
				
				
				// ✅ After adding attendee, disable adjacent slots
				$this->disableAdjacentCalendarSlots($event_record);

				// 🔹 6. Save updated attendee info in DB (optional)
				/*$this->db->where('id', $booking['id'])->update('tbl_dojo_bookings', [
					'attendee_email' => $booking['attendee_email'],
					'attendee_name' => $booking['attendee_name'],
					'google_event_id' => $googleEventId,
					'updated_at' => date('Y-m-d H:i:s')
				]);*/

				//echo "✅ Attendee added to existing Google Calendar event."; die;

				return true;

			} catch (Exception $e) {
				//echo "❌ Error updating event attendees: " . $e->getMessage(); die;
				return false;
			}

			
		}
		
	}
}

public function cancelBookingOnGoogleCalender($event_record = array(), $event_id = "")
{
	$googleCalendarApi = $this->custom_functions_model->getGoogleCalendarCredentials();
	if($googleCalendarApi['res'] == 0){
		return;
	}
	
    if (empty($event_record) || empty($event_id)) return false;
		
		// 1. Locate scheduler slot
		$start_date = date('Y-m-d', strtotime($event_record->start_time));
		$start_time = date('H:i:s', strtotime($event_record->start_time));

		$this->db->where('slot_date', $start_date);
		$this->db->where('slot_time', $start_time);
		$slot_detail = $this->query_model->getBySpecific('tbl_dojo_calendar_time_slots', 'scheduler_id', $event_record->schedular_id);
		
		if (empty($slot_detail)) return false;

		$slot_detail = $slot_detail[0];
		$googleEventId = $slot_detail->google_event_id;
		
		require_once 'vendor/google_autoload.php';

		// 2. Load Google credentials
		$calendarCredentials = $this->getGoogleCalendarCredentials();
		$CREDENTIALS_PATH = $calendarCredentials['credentials_file_path'];
		$TOKEN_PATH = $calendarCredentials['token_file_path'];

		// 3. Setup Google Client
		$client = new Google_Client();
		$client->setAuthConfig($CREDENTIALS_PATH);
		$client->addScope(Google_Service_Calendar::CALENDAR);
		$client->setAccessType('offline');

		if (!file_exists($TOKEN_PATH)  || filesize($TOKEN_PATH) == 0) {
			//echo json_encode(['status' => 0, 'msg' => 'Google not connected']);
			return;
		}

		$accessToken = json_decode(file_get_contents($TOKEN_PATH), true);
		$client->setAccessToken($accessToken);

		if ($client->isAccessTokenExpired()) {
			if ($client->getRefreshToken()) {
				$client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
				file_put_contents($TOKEN_PATH, json_encode($client->getAccessToken()));
			} else {
				return false;
			}
		}

		$service = new Google_Service_Calendar($client);
		$calendarId = $calendarCredentials['calendar_email_id'];

		try {
			// 4. Fetch existing event
			$event = $service->events->get($calendarId, $googleEventId);

			$attendees = $event->getAttendees();
			if (!is_array($attendees)) $attendees = [];

			// 5. Remove attendee
			$emailToRemove = strtolower(trim($event_record->participant_email));
			$newAttendees = [];

			foreach ($attendees as $a) {
				if (isset($a['email']) && strtolower($a['email']) === $emailToRemove) {
					// skip this attendee (remove)
					continue;
				}
				$newAttendees[] = $a;
			}
			
			// 6. Update event with remaining attendees
			$event->setAttendees($newAttendees);

			$updatedEvent = $service->events->update($calendarId, $googleEventId, $event, array('sendUpdates' => 'none'));

			// ✅ Optionally re-enable adjacent slots if needed
			if(empty($newAttendees)){
				$this->enableAdjacentCalendarSlots($event_record);
			}
			

			return true;

		} catch (Exception $e) {
			//error_log("Error removing attendee: " . $e->getMessage());
			return false;
		}
	}



public function disableAdjacentCalendarSlots($event_record) {
	
    // Get scheduler info (for slot duration)
    $scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers', 'id', $event_record->schedular_id);
    if (empty($scheduler)) return;
    
    $slotDuration = (int)$scheduler[0]->duration; // e.g. 30 minutes
    $bufferMinutes = (int)$scheduler[0]->buffer_time; // e.g. 15 minutes

    // Calculate start & end of the current booking
    $currentStart = new DateTime($event_record->start_time);
    $prevSlot = clone $currentStart;
    $prevSlot->modify("-{$slotDuration} minutes");

    $nextSlot = clone $currentStart;
    $nextSlot->modify("+{$slotDuration} minutes");
	/*echo '<pre>prev slot'; print_r($prevSlot->format('Y-m-d').'==>'.$prevSlot->format('H:i:s')); 
	echo '<pre>next slot'; print_r($nextSlot->format('Y-m-d').'==>'.$nextSlot->format('H:i:s')); 
	echo '<pre>event_record'; print_r($event_record); 
	die;*/
    // ✅ Disable previous slot in DB
	//echo $prevSlot->format('Y-m-d').'===>'.$prevSlot->format('H:i:s'); die;
    $this->db->where('slot_date', $prevSlot->format('Y-m-d'));
    $this->db->where('slot_time', $prevSlot->format('H:i:s'));
    $this->db->where('scheduler_id', $event_record->schedular_id);
    $this->db->update('tbl_dojo_calendar_time_slots', ['status' => 'unavailable']);

    // ✅ Disable next slot in DB
    $this->db->where('slot_date', $nextSlot->format('Y-m-d'));
    $this->db->where('slot_time', $nextSlot->format('H:i:s'));
	$this->db->where('scheduler_id', $event_record->schedular_id);
    $this->db->update('tbl_dojo_calendar_time_slots', ['status' => 'unavailable']);

    // ✅ Also disable on Google Calendar
	
    $this->disableGoogleCalendarEvent($prevSlot, $event_record->schedular_id);
    $this->disableGoogleCalendarEvent($nextSlot, $event_record->schedular_id);
}


public function disableGoogleCalendarEvent($slotDateTime, $schedular_id) {
	
    // Load Google Client
    require_once 'vendor/google_autoload.php';
    $calendarCredentials = $this->getGoogleCalendarCredentials();

    $CREDENTIALS_PATH = $calendarCredentials['credentials_file_path'];
    $TOKEN_PATH = $calendarCredentials['token_file_path'];
    $calendarId = $calendarCredentials['calendar_email_id'];

    $client = new Google_Client();
    $client->setAuthConfig($CREDENTIALS_PATH);
    $client->addScope(Google_Service_Calendar::CALENDAR);
    $client->setAccessType('offline');

    if (!file_exists($TOKEN_PATH)) return;
    $accessToken = json_decode(file_get_contents($TOKEN_PATH), true);
    $client->setAccessToken($accessToken);

    if ($client->isAccessTokenExpired()) {
        if ($client->getRefreshToken()) {
            $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
            file_put_contents($TOKEN_PATH, json_encode($client->getAccessToken()));
        } else {
            return;
        }
    }

    $service = new Google_Service_Calendar($client);

    // Find Google event id of this slot from DB
    $slotDate = $slotDateTime->format('Y-m-d');
    $slotTime = $slotDateTime->format('H:i:s');

    $this->db->where('slot_date', $slotDate);
    $this->db->where('slot_time', $slotTime);
    $this->db->where('scheduler_id', $schedular_id);
    $slot = $this->db->get('tbl_dojo_calendar_time_slots')->row();
	
    if (!empty($slot) && !empty($slot->google_event_id)) {
        try {
            $event = $service->events->get($calendarId, $slot->google_event_id);
            $event->setSummary("⛔ Unavailable Slot");
            $event->setColorId("11"); // grey/red (optional)
            $event->setDescription("This slot is unavailable due to booking buffer.");
            $event->setStatus("cancelled"); // or use "confirmed" but rename it

            $service->events->update($calendarId, $slot->google_event_id, $event);

            // Optional: also mark in DB that event disabled on Google
            /*$this->db->where('id', $slot->id);
            $this->db->update('tbl_dojo_calendar_time_slots', ['google_event_status' => 'cancelled']);*/

        } catch (Exception $e) {
          //  error_log("Failed to disable event: " . $e->getMessage());
        }
    }
}

public function enableAdjacentCalendarSlots($event_record)
{
    // Get scheduler info (for slot duration)
    $scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers', 'id', $event_record->schedular_id);
    if (empty($scheduler)) return;

    $slotDuration = (int)$scheduler[0]->duration;   // e.g. 30 minutes

    // Calculate adjacent slots
    $currentStart = new DateTime($event_record->start_time);

    $prevSlot = clone $currentStart;
    $prevSlot->modify("-{$slotDuration} minutes");

    $nextSlot = clone $currentStart;
    $nextSlot->modify("+{$slotDuration} minutes");
//echo $prevSlot->format('H:i:s').'===>'.$nextSlot->format('H:i:s'); die;
    // -------------------------------------------
    // 1️⃣ ENABLE PREVIOUS SLOT IN DATABASE
    // -------------------------------------------
    $this->db->where('slot_date', $prevSlot->format('Y-m-d'));
    $this->db->where('slot_time', $prevSlot->format('H:i:s'));
    $this->db->where('scheduler_id', $event_record->schedular_id);
    $this->db->update('tbl_dojo_calendar_time_slots', ['status' => 'available']);

    // -------------------------------------------
    // 2️⃣ ENABLE NEXT SLOT IN DATABASE
    // -------------------------------------------
    $this->db->where('slot_date', $nextSlot->format('Y-m-d'));
    $this->db->where('slot_time', $nextSlot->format('H:i:s'));
    $this->db->where('scheduler_id', $event_record->schedular_id);
    $this->db->update('tbl_dojo_calendar_time_slots', ['status' => 'available']);

    // -------------------------------------------
    // 3️⃣ ENABLE BOTH SLOTS ON GOOGLE CALENDAR
    // -------------------------------------------
    $this->enableGoogleCalendarEvent($prevSlot, $event_record->schedular_id);
    $this->enableGoogleCalendarEvent($nextSlot, $event_record->schedular_id);
}

public function enableGoogleCalendarEvent($slotDateTime, $schedular_id)
{
	
    require_once 'vendor/google_autoload.php';
	
	$scheduler = $this->query_model->getBySpecific('tbl_dojo_calendar_schedulers','id',$schedular_id);
	
	if(!empty($scheduler)){
		
		$scheduler = $scheduler[0];
		
		$durationMinutes = (int)$scheduler->duration; 
		$bufferMinutes = (int)$scheduler->buffer_time;
		$tz = !empty($scheduler->timezone) ? $scheduler->timezone : 'UTC';
		$title = $scheduler->title ?? 'Scheduled Slot';
		$event_location = $scheduler->location ?? '';
		$locationName = $schedular_data['contact_location_name'] ?? '';
		
		$calendarCredentials = $this->getGoogleCalendarCredentials();
		$CREDENTIALS_PATH = $calendarCredentials['credentials_file_path'];
		$TOKEN_PATH = $calendarCredentials['token_file_path'];
		$calendarId = $calendarCredentials['calendar_email_id'];

		$client = new Google_Client();
		$client->setAuthConfig($CREDENTIALS_PATH);
		$client->addScope(Google_Service_Calendar::CALENDAR);
		$client->setAccessType('offline');

		if (!file_exists($TOKEN_PATH)) return;

		$accessToken = json_decode(file_get_contents($TOKEN_PATH), true);
		$client->setAccessToken($accessToken);

		if ($client->isAccessTokenExpired()) {
			if ($client->getRefreshToken()) {
				$client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
				file_put_contents($TOKEN_PATH, json_encode($client->getAccessToken()));
			} else {
				return;
			}
		}

		$service = new Google_Service_Calendar($client);

		// Lookup event ID for this slot
		$slotDate = $slotDateTime->format('Y-m-d');
		$slotTime = $slotDateTime->format('H:i:s');

		$this->db->where('slot_date', $slotDate);
		$this->db->where('slot_time', $slotTime);
		$this->db->where('scheduler_id', $schedular_id);
		$slot = $this->db->get('tbl_dojo_calendar_time_slots')->row();

		if (!empty($slot) && !empty($slot->google_event_id)) {
			try {
				$event = $service->events->get($calendarId, $slot->google_event_id);
				
				$summary = "{$title} - {$event_location}";
				$description = "Duration: {$durationMinutes} minutes\n"
					. "Buffer: {$bufferMinutes} minutes\n"
					. "Auto-created from Dojo Scheduler \n";
					
				// Restore available slot
				$event->setSummary($summary);
				$event->setDescription($description);
				$event->setColorId(null);
				$event->setStatus("confirmed");

				$service->events->update($calendarId, $slot->google_event_id, $event);

			} catch (Exception $e) {
				// Log errors silently
			}
		}
	}
}


public function syncBookingOnGoogleCalenderOLDFUNTION($event_record = array(), $event_id = ""){
	
	if(!empty($event_record) && !empty($event_id)){
		
		$event_record = $event_record[0];
		
		$start_date = date('Y-m-d',strtotime($event_record->start_time));
		$start_time = date('H:i:s',strtotime($event_record->start_time));
		$this->db->where('slot_date',$start_date);
		$this->db->where('slot_time',$start_time);
		$schedular_slot_detail = $this->query_model->getBySpecific('tbl_dojo_calendar_time_slots','scheduler_id',$event_record->schedular_id);
		
		if(!empty($schedular_slot_detail)){
			$schedular_slot_detail = $schedular_slot_detail[0];
			
			require_once 'vendor/google_autoload.php';
			$calendarCredentials = $this->getGoogleCalendarCredentials();
			// ✅ Path to service account credentials JSON
			$credentials_file_path = $calendarCredentials['credentials_file_path'];
			putenv('GOOGLE_APPLICATION_CREDENTIALS=' . $credentials_file_path);

			$client = new Google_Client();
			$client->useApplicationDefaultCredentials();
			$client->setScopes(['https://www.googleapis.com/auth/calendar']);

			if ($client->isAccessTokenExpired()) {
				$client->refreshTokenWithAssertion();
			}

			$service = new Google_Service_Calendar($client);

			// ✅ Google Calendar ID (share calendar with your service account email)
			$calendarId = $calendarCredentials['calendar_email_id'];
			$googleEventId = $schedular_slot_detail->google_event_id;
			
			try {
				// 🔹 1. Fetch existing event
				$event = $service->events->get($calendarId, $googleEventId);
				
				// 🔹 2. Get current attendees (if any)
				$attendees = $event->getAttendees();
				
				if (!is_array($attendees)) $attendees = [];

				// 🔹 3. Add new attendee if not already there
				$newAttendeeEmail = strtolower(trim($event_record->participant_email));
				$alreadyExists = false;
				foreach ($attendees as $a) {
					if (isset($a['email']) && strtolower($a['email']) === $newAttendeeEmail) {
						$alreadyExists = true;
						break;
					}
				}

				if (!$alreadyExists) {
					$attendees[] = [
						'email' => $event_record->participant_email,
						'displayName' => $event_record->participant_name ?? '',
						'responseStatus' => 'accepted'
					];
				}

				// 🔹 4. Update event description with attendee details (optional)
				$desc = $event->getDescription();
				$desc .= "\n\n--- New Booking ---\n"
					  . "Name: {$event_record->participant_name}\n"
					  . "Email: {$event_record->participant_name}\n"
					  . "Phone: {$event_record->participant_phone}\n";

				$event->setDescription($desc);
				$event->setAttendees($attendees);
				/*echo '<pre>calendarId'; print_R($calendarId);
				echo '<pre>googleEventId'; print_R($googleEventId);
				echo '<pre>event'; print_R($event); die;*/
				// 🔹 5. Update on Google Calendar
				$updatedEvent = $service->events->update($calendarId, $googleEventId, $event);

				// 🔹 6. Save updated attendee info in DB (optional)
				/*$this->db->where('id', $booking['id'])->update('tbl_dojo_bookings', [
					'attendee_email' => $booking['attendee_email'],
					'attendee_name' => $booking['attendee_name'],
					'google_event_id' => $googleEventId,
					'updated_at' => date('Y-m-d H:i:s')
				]);*/

				echo "✅ Attendee added to existing Google Calendar event."; die;

				return true;

			} catch (Exception $e) {
				echo "❌ Error updating event attendees: " . $e->getMessage(); die;
				return false;
			}
			
		}
		
	}
}


}